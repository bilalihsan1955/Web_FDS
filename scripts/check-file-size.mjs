#!/usr/bin/env node
/**
 * Pemeriksa batas jumlah baris per file (ratchet).
 *
 * - File baru wajib di bawah batas jenisnya.
 * - File lama yang sudah melebihi batas dicatat di file-size-baseline.json dan
 *   TIDAK boleh bertambah panjang. Saat dipecah/dikecilkan, jalankan
 *   `npm run check:size -- --update-baseline` agar baseline ikut turun.
 *
 * Pemakaian:
 *   npm run check:size                       # cek (exit 1 bila melanggar)
 *   npm run check:size -- --update-baseline  # tulis ulang baseline dari kondisi sekarang
 */
import { readFileSync, readdirSync, statSync, writeFileSync, existsSync } from 'node:fs';
import { join, relative, sep, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');
const BASELINE_FILE = join(ROOT, 'scripts', 'file-size-baseline.json');

/** Batas baris per jenis file (urutan = prioritas pencocokan). */
const RULES = [
  { label: 'Komponen Blade', dir: 'resources/views/components', ext: '.blade.php', max: 150 },
  { label: 'View Blade', dir: 'resources/views', ext: '.blade.php', max: 300 },
  { label: 'PHP tema', dir: 'app', ext: '.php', max: 400 },
  { label: 'JavaScript', dir: 'resources/js', ext: '.js', max: 400 },
  { label: 'CSS', dir: 'resources/css', ext: '.css', max: 600 },
  { label: 'Bootstrap', dir: '.', ext: 'functions.php', max: 150, single: 'functions.php' },
];

const toPosix = (p) => p.split(sep).join('/');

function walk(dir) {
  const abs = join(ROOT, dir);
  if (!existsSync(abs)) return [];
  return readdirSync(abs).flatMap((name) => {
    const full = join(abs, name);
    return statSync(full).isDirectory() ? walk(join(dir, name)) : [toPosix(relative(ROOT, full))];
  });
}

function countLines(path) {
  const text = readFileSync(join(ROOT, path), 'utf8');
  if (text === '') return 0;
  const lines = text.split(/\r?\n/);
  return lines[lines.length - 1] === '' ? lines.length - 1 : lines.length;
}

function collect() {
  const seen = new Map();
  for (const rule of RULES) {
    const files = rule.single ? [rule.single] : walk(rule.dir).filter((f) => f.endsWith(rule.ext));
    for (const file of files) {
      if (!seen.has(file) && existsSync(join(ROOT, file))) {
        seen.set(file, { rule, lines: countLines(file) });
      }
    }
  }
  return seen;
}

const files = collect();
const baseline = existsSync(BASELINE_FILE) ? JSON.parse(readFileSync(BASELINE_FILE, 'utf8')) : {};

if (process.argv.includes('--update-baseline')) {
  const next = {};
  for (const [file, { rule, lines }] of [...files].sort()) {
    if (lines > rule.max) next[file] = lines;
  }
  writeFileSync(BASELINE_FILE, `${JSON.stringify(next, null, 2)}\n`);
  console.log(`Baseline diperbarui: ${Object.keys(next).length} file masih di atas batas.`);
  process.exit(0);
}

const failures = [];
const debt = [];
const fixed = [];

for (const [file, { rule, lines }] of files) {
  const allowed = baseline[file];
  if (lines <= rule.max) {
    if (allowed !== undefined) fixed.push(`${file} (${lines}/${rule.max})`);
    continue;
  }
  if (allowed === undefined) {
    failures.push(`BARU melebihi batas  ${file}: ${lines} baris (maks ${rule.max}, ${rule.label})`);
  } else if (lines > allowed) {
    failures.push(`BERTAMBAH           ${file}: ${lines} baris (baseline ${allowed}, maks ${rule.max})`);
  } else {
    debt.push({ file, lines, max: rule.max });
  }
}

debt.sort((a, b) => b.lines - a.lines);
console.log(`Diperiksa ${files.size} file. Utang ukuran (baseline): ${debt.length} file.`);
for (const d of debt.slice(0, 10)) {
  console.log(`  - ${d.file}: ${d.lines} baris (maks ${d.max})`);
}
if (debt.length > 10) console.log(`  … dan ${debt.length - 10} file lain`);
if (fixed.length) {
  console.log('\nSudah di bawah batas, hapus dari baseline dengan --update-baseline:');
  fixed.forEach((f) => console.log(`  ✓ ${f}`));
}
if (failures.length) {
  console.error('\nGAGAL:');
  failures.forEach((f) => console.error(`  ✗ ${f}`));
  process.exit(1);
}
console.log('\nOK: tidak ada file baru yang melebihi batas dan tidak ada file lama yang bertambah panjang.');
