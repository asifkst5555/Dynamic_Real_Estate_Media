<?php

declare(strict_types=1);

function envValue(string $key, ?string $default = null): ?string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        foreach (file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || !str_contains($line, '=')) {
                continue;
            }
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            if ($value !== '' && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
                $value = substr($value, 1, -1);
            }
            $vars[$name] = $value;
        }
    }

    return $vars[$key] ?? $default;
}

$host = envValue('DB_HOST', '127.0.0.1');
$port = envValue('DB_PORT', '3306');
$database = envValue('DB_DATABASE');
$username = envValue('DB_USERNAME');
$password = envValue('DB_PASSWORD', '');

if ($database === null || $username === null) {
    fwrite(STDERR, "Missing database credentials in .env\n");
    exit(1);
}

$dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $database);
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
]);

$timestamp = date('Y-m-d_H-i-s');
$outputDir = __DIR__ . '/database_exports';
if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
    throw new RuntimeException('Unable to create export directory.');
}

$outputFile = $outputDir . '/dynamic_real_estate_media_demo_' . $timestamp . '.sql';
$fh = fopen($outputFile, 'wb');
if ($fh === false) {
    throw new RuntimeException('Unable to open export file for writing.');
}

fwrite($fh, "-- Dynamic Real Estate Media demo export\n");
fwrite($fh, "-- Generated: " . date('c') . "\n");
fwrite($fh, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
fwrite($fh, "SET time_zone = \"+00:00\";\n");
fwrite($fh, "SET NAMES utf8mb4;\n");
fwrite($fh, "SET FOREIGN_KEY_CHECKS=0;\n\n");

$tables = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"')->fetchAll(PDO::FETCH_NUM);
$tableNames = array_map(static fn(array $row): string => (string) $row[0], $tables);

foreach ($tableNames as $table) {
    $createRow = $pdo->query('SHOW CREATE TABLE `' . str_replace('`', '``', $table) . '`')->fetch(PDO::FETCH_ASSOC);
    $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? null;
    if ($createSql === null) {
        continue;
    }

    fwrite($fh, "--\n-- Table structure for table `{$table}`\n--\n\n");
    fwrite($fh, "DROP TABLE IF EXISTS `{$table}`;\n");
    fwrite($fh, $createSql . ";\n\n");

    $rows = $pdo->query('SELECT * FROM `' . str_replace('`', '``', $table) . '`');
    $batch = [];
    $columns = null;
    $rowCount = 0;

    while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
        if ($columns === null) {
            $columns = array_keys($row);
        }
        $values = [];
        foreach ($row as $value) {
            if ($value === null) {
                $values[] = 'NULL';
            } elseif (is_bool($value)) {
                $values[] = $value ? '1' : '0';
            } elseif (is_int($value) || is_float($value)) {
                $values[] = (string) $value;
            } elseif (is_numeric($value) && !preg_match('/^0\d+/', (string) $value)) {
                $values[] = (string) $value;
            } else {
                $values[] = $pdo->quote((string) $value);
            }
        }
        $batch[] = '(' . implode(', ', $values) . ')';
        $rowCount++;

        if (count($batch) >= 100) {
            $quotedColumns = array_map(static fn(string $column): string => '`' . str_replace('`', '``', $column) . '`', $columns);
            fwrite($fh, 'INSERT INTO `' . $table . '` (' . implode(', ', $quotedColumns) . ") VALUES\n" . implode(",\n", $batch) . ";\n");
            $batch = [];
        }
    }

    if ($batch !== []) {
        $quotedColumns = array_map(static fn(string $column): string => '`' . str_replace('`', '``', $column) . '`', $columns ?? []);
        fwrite($fh, 'INSERT INTO `' . $table . '` (' . implode(', ', $quotedColumns) . ") VALUES\n" . implode(",\n", $batch) . ";\n");
    }

    if ($rowCount > 0) {
        fwrite($fh, "\n");
    }
}

fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
fclose($fh);

echo $outputFile . PHP_EOL;
