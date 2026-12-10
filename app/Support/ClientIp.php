<?php

namespace App\Support;

/**
 * Alamat IP pengunjung yang tidak bisa dipalsukan lewat header.
 *
 * Header CF-Connecting-IP hanya dipercaya bila koneksi benar-benar datang dari jaringan
 * Cloudflare (REMOTE_ADDR berada di rentang IP resmi Cloudflare). Tanpa cek ini, siapa pun
 * bisa mengirim header palsu untuk mengelabui rate limit.
 */
class ClientIp
{
    /** Rentang IP resmi Cloudflare (https://www.cloudflare.com/ips/). */
    private const CLOUDFLARE = [
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
        '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
        '162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
        '2a06:98c0::/29', '2c0f:f248::/32',
    ];

    public static function resolve(): string
    {
        $remote = (string) filter_var($_SERVER['REMOTE_ADDR'] ?? '', FILTER_VALIDATE_IP);
        $proxy  = (string) filter_var($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '', FILTER_VALIDATE_IP);
        $ranges = (array) apply_filters('fds_trusted_proxy_ranges', self::CLOUDFLARE);

        if ($proxy !== '' && $remote !== '' && self::inRanges($remote, $ranges)) {
            return $proxy;
        }

        return $remote !== '' ? $remote : '127.0.0.1';
    }

    /**
     * Kunci pengelompokan untuk rate limit: IPv6 per blok /64, karena satu pelanggan
     * internet biasanya memegang satu blok /64 penuh dan bisa berganti alamat sesukanya.
     */
    public static function bucket(string $ip): string
    {
        $bin = @inet_pton($ip);
        if ($bin !== false && strlen($bin) === 16) {
            return inet_ntop(substr($bin, 0, 8) . str_repeat("\0", 8)) . '/64';
        }

        return $ip;
    }

    /**
     * @param string[] $cidrs
     */
    public static function inRanges(string $ip, array $cidrs): bool
    {
        foreach ($cidrs as $cidr) {
            if (self::inCidr($ip, (string) $cidr)) {
                return true;
            }
        }

        return false;
    }

    private static function inCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = array_pad(explode('/', $cidr, 2), 2, '');
        $ipBin  = @inet_pton($ip);
        $netBin = @inet_pton($subnet);
        if ($ipBin === false || $netBin === false || strlen($ipBin) !== strlen($netBin) || $bits === '') {
            return false;
        }

        $bits  = (int) $bits;
        $bytes = intdiv($bits, 8);
        if (strncmp($ipBin, $netBin, $bytes) !== 0) {
            return false;
        }
        $rest = $bits % 8;
        if ($rest === 0) {
            return true;
        }
        $mask = (0xFF << (8 - $rest)) & 0xFF;

        return (ord($ipBin[$bytes]) & $mask) === (ord($netBin[$bytes]) & $mask);
    }
}
