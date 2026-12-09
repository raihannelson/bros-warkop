<?php
date_default_timezone_set('Asia/Jakarta');

/**
 * Membangun koneksi PDO PostgreSQL untuk Neon (via DATABASE_URL) atau fallback lokal.
 */
function create_pg_connection(): PDO
{
    $databaseUrl = getenv('DATABASE_URL') ?: ($_ENV['DATABASE_URL'] ?? ($_SERVER['DATABASE_URL'] ?? ''));

    if (!empty($databaseUrl)) {
        $parts = parse_url($databaseUrl);
        if ($parts === false || empty($parts['host']) || empty($parts['path'])) {
            die("Konfigurasi DATABASE_URL tidak valid.");
        }

        $host = $parts['host'];
        $port = $parts['port'] ?? 5432;
        $db   = ltrim($parts['path'], '/');
        $user = isset($parts['user']) ? urldecode($parts['user']) : '';
        $pass = isset($parts['pass']) ? urldecode($parts['pass']) : '';

        $query = [];
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }
        $sslmode = $query['sslmode'] ?? (($host === 'localhost' || $host === '127.0.0.1') ? 'prefer' : 'require');

        $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$sslmode}";
    } else {
        $host    = getenv('PGHOST') ?: 'localhost';
        $port    = getenv('PGPORT') ?: '5432';
        $db      = getenv('PGDATABASE') ?: 'bros_warkop';
        $user    = getenv('PGUSER') ?: 'postgres';
        $pass    = getenv('PGPASSWORD') ?: '';
        $sslmode = getenv('PGSSLMODE') ?: (($host === 'localhost' || $host === '127.0.0.1') ? 'prefer' : 'require');

        $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$sslmode}";
    }

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");
        return $pdo;
    } catch (PDOException $e) {
        error_log("Koneksi PostgreSQL gagal: " . $e->getMessage());
        die("Koneksi ke database gagal. Pastikan DATABASE_URL Neon sudah dikonfigurasi dengan benar.");
    }
}

$pdo = create_pg_connection();
$conn = $pdo;
