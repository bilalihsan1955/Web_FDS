<?php

namespace App\View;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;

/**
 * Directive @inline('nama.view'): sisipkan isi partial Blade saat KOMPILASI, bukan saat render.
 *
 * Hasil kompilasinya sama persis dengan menulis isi partial langsung di view induk, jadi
 * file sumber tetap kecil & tertata tanpa biaya @include per request (membuat View baru,
 * event composer, extract semua variabel; ±1,5 ms per partial di server lokal). Partial
 * berbagi scope variabel dengan view induk, sama seperti kode inline.
 *
 * Pakai @inline untuk potongan layout/halaman yang dirender sekali per request.
 * Tetap pakai @include atau komponen <x-...> untuk partial yang butuh scope terpisah
 * atau dirender berulang di dalam loop.
 *
 * Cache: saat view induk dikompilasi, daftar partial yang disisipkan dicatat di
 * `inline-partials.json` (folder cache view). Sebelum view induk dirender, file
 * kompilasinya dihapus bila ada partial yang lebih baru, sehingga Blade mengompilasi ulang.
 */
class InlinePartials
{
    // Satu @inline per baris; lookahead \r? agar cocok di file berakhiran baris CRLF maupun LF.
    private const PATTERN = '/^[ \t]*@inline\(\'([\w.\-]+)\'\)[ \t]*(?=\r?$)/m';
    private const MAX_DEPTH = 5;
    private const MANIFEST = 'inline-partials.json';

    /** @var array<string, string[]>|null */
    private static ?array $manifest = null;

    public static function register(): void
    {
        Blade::prepareStringsForCompilationUsing(static fn (string $source): string => self::compile($source));
        View::creator('*', static function ($view): void {
            self::refreshIfStale((string) $view->getPath());
        });
    }

    /**
     * Expand semua @inline di sumber view yang sedang dikompilasi dan catat dependensinya.
     */
    private static function compile(string $source): string
    {
        if (strpos($source, '@inline(') === false) {
            return $source;
        }

        $deps     = [];
        $expanded = self::expand($source, $deps, 0);

        $parent = (string) Blade::getPath();
        if ($parent !== '' && $deps !== []) {
            self::remember(self::normalize($parent), array_values(array_unique($deps)));
        }

        return $expanded;
    }

    /**
     * @param string[] $deps
     */
    private static function expand(string $source, array &$deps, int $depth): string
    {
        return (string) preg_replace_callback(self::PATTERN, static function (array $m) use (&$deps, $depth): string {
            if ($depth >= self::MAX_DEPTH) {
                throw new \RuntimeException("@inline('{$m[1]}'): kedalaman sisipan melebihi " . self::MAX_DEPTH . ' (cek sisipan melingkar).');
            }
            $path   = View::getFinder()->find($m[1]);
            $deps[] = self::normalize($path);

            return self::expand(rtrim((string) file_get_contents($path), "\r\n"), $deps, $depth + 1);
        }, $source);
    }

    /**
     * Hapus file kompilasi view induk bila salah satu partial yang disisipkan sudah berubah.
     */
    private static function refreshIfStale(string $path): void
    {
        if ($path === '') {
            return;
        }
        $deps = self::manifest()[self::normalize($path)] ?? null;
        if ($deps === null) {
            return;
        }

        $compiled = Blade::getCompiledPath($path);
        $builtAt  = @filemtime($compiled);
        if ($builtAt === false) {
            return;
        }
        foreach ($deps as $dep) {
            $changedAt = @filemtime($dep);
            if ($changedAt === false || $changedAt >= $builtAt) {
                @unlink($compiled);

                return;
            }
        }
    }

    /**
     * @return array<string, string[]>
     */
    private static function manifest(): array
    {
        if (self::$manifest === null) {
            $raw            = @file_get_contents(self::manifestPath());
            $decoded        = is_string($raw) ? json_decode($raw, true) : null;
            self::$manifest = is_array($decoded) ? $decoded : [];
        }

        return self::$manifest;
    }

    /**
     * @param string[] $deps
     */
    private static function remember(string $parent, array $deps): void
    {
        $manifest = self::manifest();
        if (($manifest[$parent] ?? null) === $deps) {
            return;
        }
        $manifest[$parent] = $deps;
        self::$manifest    = $manifest;
        @file_put_contents(self::manifestPath(), (string) json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX);
    }

    private static function manifestPath(): string
    {
        return dirname(Blade::getCompiledPath(__FILE__)) . DIRECTORY_SEPARATOR . self::MANIFEST;
    }

    private static function normalize(string $path): string
    {
        return str_replace('\\', '/', $path);
    }
}
