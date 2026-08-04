<?php
require_once __DIR__ . '/config.php';

function montenegro_verify_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $databases = array_unique([
        montenegro_verify_db_name(),
        'e_visa',
        'visaguro_e_visa',
        'evisa'
    ]);

    $lastErr = null;
    $fallbackConn = null;

    foreach ($databases as $dbname) {
        if (empty($dbname)) continue;
        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                montenegro_verify_db_host(),
                montenegro_verify_db_port(),
                $dbname
            );
            $conn = new PDO($dsn, montenegro_verify_db_user(), montenegro_verify_db_pass(), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);

            // Save first successful connection as fallback
            if ($fallbackConn === null) {
                $fallbackConn = $conn;
            }

            // Check if this database actually contains montenegro_visas table
            $targetTable = montenegro_verify_db_table();
            $tables = [$targetTable, 'montenegro_visas', 'MontenegroVisa'];

            foreach ($tables as $tbl) {
                $check = $conn->query("SHOW TABLES LIKE " . $conn->quote($tbl))->fetch();
                if ($check) {
                    $pdo = $conn;
                    return $pdo;
                }
            }
        } catch (Throwable $e) {
            $lastErr = $e;
        }
    }

    if ($fallbackConn instanceof PDO) {
        $pdo = $fallbackConn;
        return $pdo;
    }

    throw $lastErr ?: new RuntimeException('Unable to connect to database');
}

function montenegro_verify_base_path(): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $scriptDir = $scriptDir === '.' ? '/' : $scriptDir;
    return $scriptDir === '/' ? '' : rtrim($scriptDir, '/');
}

function montenegro_h(mixed $val): string
{
    return htmlspecialchars(trim((string)$val), ENT_QUOTES, 'UTF-8');
}

function montenegro_verify_search(string $keyword = '', string $passport = '', string $dob = '', string $nationality = ''): ?array
{
    $keyword     = trim($keyword);
    $passport    = trim($passport);
    $dob         = trim($dob);
    $nationality = trim($nationality);

    // Any query parameter passed can serve as the search target
    $searchTerm = $passport !== '' ? $passport : ($keyword !== '' ? $keyword : '');

    $pdo = montenegro_verify_db();
    $tables = [montenegro_verify_db_table(), 'montenegro_visas', 'MontenegroVisa', 'visas'];

    foreach (array_unique($tables) as $tbl) {
        try {
            $checkTable = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($tbl))->fetch();
            if (!$checkTable) {
                continue;
            }

            if ($searchTerm !== '') {
                // Primary search: exact match (case-insensitive & trimmed) on passport_number, visa_grant_number, application_id or LIKE full_name
                $sql = "SELECT * FROM `{$tbl}` WHERE 
                        LOWER(TRIM(passport_number)) = LOWER(:term) 
                     OR LOWER(TRIM(visa_grant_number)) = LOWER(:term) 
                     OR LOWER(TRIM(application_id)) = LOWER(:term) 
                     OR full_name LIKE :term_like 
                     ORDER BY id DESC LIMIT 1";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':term'      => $searchTerm,
                    ':term_like' => '%' . $searchTerm . '%',
                ]);

                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            }

            // Fallback if dob or nationality provided
            if ($dob !== '' || $nationality !== '') {
                $sql = "SELECT * FROM `{$tbl}` WHERE 1=1";
                $params = [];
                if ($dob !== '') {
                    $sql .= " AND (date_of_birth = :dob OR date_of_birth LIKE :dob_like)";
                    $params[':dob'] = $dob;
                    $params[':dob_like'] = '%' . $dob . '%';
                }
                if ($nationality !== '') {
                    $sql .= " AND nationality = :nat";
                    $params[':nat'] = $nationality;
                }
                $sql .= " ORDER BY id DESC LIMIT 1";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $row = $stmt->fetch();
                if (is_array($row)) {
                    return $row;
                }
            }
        } catch (Throwable $e) {
            continue;
        }
    }

    return null;
}

function montenegro_verify_find_by_id(int $id): ?array
{
    if ($id <= 0) return null;

    $pdo = montenegro_verify_db();
    $tables = [montenegro_verify_db_table(), 'montenegro_visas', 'MontenegroVisa', 'visas'];

    foreach (array_unique($tables) as $tbl) {
        try {
            $checkTable = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($tbl))->fetch();
            if (!$checkTable) continue;

            $stmt = $pdo->prepare("SELECT * FROM `{$tbl}` WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            if (is_array($row)) return $row;
        } catch (Throwable $e) {
            continue;
        }
    }

    return null;
}

function montenegro_verify_find_latest(): ?array
{
    $pdo = montenegro_verify_db();
    $tables = [montenegro_verify_db_table(), 'montenegro_visas', 'MontenegroVisa'];

    foreach (array_unique($tables) as $tbl) {
        try {
            $checkTable = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($tbl))->fetch();
            if (!$checkTable) continue;

            $stmt = $pdo->query("SELECT * FROM `{$tbl}` ORDER BY id DESC LIMIT 1");
            $row = $stmt->fetch();
            if (is_array($row)) return $row;
        } catch (Throwable $e) {
            continue;
        }
    }

    return null;
}
