<?php
function getCategories(PDO $connection): array
{
    $sql = "SELECT * FROM app_categories ORDER BY id ASC";
    $stmt = $connection->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function appBoxesNormalizeSlug(string $value): string
{
    $value = trim(mb_strtolower($value, 'UTF-8'));
    $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
    if ($transliterated !== false) {
        $value = $transliterated;
    }

    $value = preg_replace('/[^a-z0-9]+/i', '_', $value) ?? '';
    $value = trim($value, '_');

    if ($value === '') {
        return 'default';
    }

    return $value;
}

function appBoxesBuildTableName(string $categoryName, string $boxName): string
{
    $categorySlug = appBoxesNormalizeSlug($categoryName);
    $boxSlug = appBoxesNormalizeSlug($boxName);

    return 'sidebar_' . $categorySlug . '_' . $boxSlug;
}

function appBoxesEnsureTable(PDO $connection, string $tableName): void
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    $sql = "
        CREATE TABLE IF NOT EXISTS `{$tableName}` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `link_name` VARCHAR(255) NOT NULL,
            `link_url` VARCHAR(255) NOT NULL,
            `sort_order` INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";

    $connection->exec($sql);
}

function appBoxesTableExists(PDO $connection, string $tableName): bool
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        return false;
    }

    $stmt = $connection->prepare(
        "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table_name LIMIT 1"
    );
    $stmt->execute([':table_name' => $tableName]);

    return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
}

function appBoxesSanitizeLinkUrl(string $url): string
{
    $url = trim($url);
    if ($url === '') {
        return '/';
    }

    if ($url[0] !== '/') {
        $url = '/' . $url;
    }

    return $url;
}

function appBoxesInsertLink(PDO $connection, string $tableName, string $linkName, string $linkUrl, int $sortOrder): void
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    $sql = "INSERT INTO `{$tableName}` (link_name, link_url, sort_order) VALUES (:link_name, :link_url, :sort_order)";
    $stmt = $connection->prepare($sql);
    $stmt->execute([
        ':link_name' => trim($linkName),
        ':link_url' => appBoxesSanitizeLinkUrl($linkUrl),
        ':sort_order' => $sortOrder,
    ]);
}

function appBoxesGetSectionsByCategory(PDO $connection, string $categoryName): array
{
    $categorySlug = appBoxesNormalizeSlug($categoryName);
    $tablePrefix = 'sidebar_' . $categorySlug . '_';

    $tablesStmt = $connection->prepare(
        "
            SELECT TABLE_NAME
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME LIKE :table_prefix
            ORDER BY TABLE_NAME ASC
        "
    );
    $tablesStmt->execute([':table_prefix' => $tablePrefix . '%']);
    $tableNames = $tablesStmt->fetchAll(PDO::FETCH_COLUMN);

    $sections = [];
    foreach ($tableNames as $tableName) {
        if (!is_string($tableName) || !preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
            continue;
        }

        $boxSlug = substr($tableName, strlen($tablePrefix));
        if ($boxSlug === false || $boxSlug === '') {
            continue;
        }

        $linksStmt = $connection->query(
            "SELECT id, link_name, link_url FROM `{$tableName}` ORDER BY sort_order ASC, id ASC"
        );
        $links = $linksStmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($links)) {
            continue;
        }

        $sections[] = [
            'title' => mb_convert_case(str_replace('_', ' ', $boxSlug), MB_CASE_TITLE, 'UTF-8'),
            'links' => $links,
        ];
    }

    return $sections;
}

function appBoxesGetAllBoxTables(PDO $connection): array
{
    $stmt = $connection->query(
        "
            SELECT TABLE_NAME
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME LIKE 'sidebar\\_%' ESCAPE '\\\\'
            ORDER BY TABLE_NAME ASC
        "
    );

    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    return array_values(array_filter($tables, static function ($tableName): bool {
        return is_string($tableName) && (bool)preg_match('/^sidebar_[a-z0-9_]+$/', $tableName);
    }));
}

function appBoxesSlugToTitle(string $slug): string
{
    return mb_convert_case(str_replace('_', ' ', $slug), MB_CASE_TITLE, 'UTF-8');
}

function appBoxesSplitTableName(string $tableName): array
{
    if (!preg_match('/^sidebar_([a-z0-9]+(?:_[a-z0-9]+)*)_([a-z0-9]+(?:_[a-z0-9]+)*)$/', $tableName, $matches)) {
        return [
            'category_slug' => '',
            'box_slug' => '',
        ];
    }

    return [
        'category_slug' => $matches[1],
        'box_slug' => $matches[2],
    ];
}

function appBoxesGetLinksForTable(PDO $connection, string $tableName): array
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        return [];
    }

    $stmt = $connection->query("SELECT id, link_name, link_url, sort_order FROM `{$tableName}` ORDER BY sort_order ASC, id ASC");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function appBoxesUpdateLink(PDO $connection, string $tableName, int $linkId, string $linkName, string $linkUrl): void
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    $stmt = $connection->prepare("UPDATE `{$tableName}` SET link_name = :link_name, link_url = :link_url WHERE id = :id");
    $stmt->execute([
        ':link_name' => trim($linkName),
        ':link_url' => appBoxesSanitizeLinkUrl($linkUrl),
        ':id' => $linkId,
    ]);
}

function appBoxesDeleteLink(PDO $connection, string $tableName, int $linkId): void
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    $stmt = $connection->prepare("DELETE FROM `{$tableName}` WHERE id = :id");
    $stmt->execute([':id' => $linkId]);
}

function appBoxesGetNextSortOrder(PDO $connection, string $tableName): int
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    $stmt = $connection->query("SELECT COALESCE(MAX(sort_order), -1) + 1 AS next_sort_order FROM `{$tableName}`");
    $value = $stmt->fetchColumn();

    return (int)$value;
}

function appBoxesAddLink(PDO $connection, string $tableName, string $linkName, string $linkUrl): void
{
    $nextSortOrder = appBoxesGetNextSortOrder($connection, $tableName);
    appBoxesInsertLink($connection, $tableName, $linkName, $linkUrl, $nextSortOrder);
}

function appBoxesRenameTable(PDO $connection, string $sourceTableName, string $targetTableName): void
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $sourceTableName) || !preg_match('/^sidebar_[a-z0-9_]+$/', $targetTableName)) {
        throw new InvalidArgumentException('Ungültiger Tabellenname.');
    }

    if ($sourceTableName === $targetTableName) {
        return;
    }

    if (!appBoxesTableExists($connection, $sourceTableName)) {
        throw new RuntimeException('Quelltabelle der Box wurde nicht gefunden.');
    }

    if (appBoxesTableExists($connection, $targetTableName)) {
        throw new RuntimeException('Eine Box mit diesem Namen in der Kategorie existiert bereits.');
    }

    $connection->exec("RENAME TABLE `{$sourceTableName}` TO `{$targetTableName}`");
}

function appBoxesParseTableNameWithCategories(string $tableName, array $categories): array
{
    if (!preg_match('/^sidebar_[a-z0-9_]+$/', $tableName)) {
        return [
            'category_slug' => '',
            'box_slug' => '',
            'category_name' => '',
            'category_id' => null,
        ];
    }

    $remainder = substr($tableName, strlen('sidebar_'));
    if ($remainder === false || $remainder === '') {
        return [
            'category_slug' => '',
            'box_slug' => '',
            'category_name' => '',
            'category_id' => null,
        ];
    }

    $candidates = [];
    foreach ($categories as $category) {
        $categoryName = (string)($category['name'] ?? '');
        $categorySlug = appBoxesNormalizeSlug($categoryName);
        if ($categorySlug === '') {
            continue;
        }

        $prefix = $categorySlug . '_';
        if (str_starts_with($remainder, $prefix)) {
            $candidates[] = [
                'slug' => $categorySlug,
                'name' => $categoryName,
                'id' => (int)($category['id'] ?? 0),
            ];
        }
    }

    usort($candidates, static function (array $left, array $right): int {
        return strlen($right['slug']) <=> strlen($left['slug']);
    });

    if (!empty($candidates)) {
        $selected = $candidates[0];
        $boxSlug = substr($remainder, strlen($selected['slug']) + 1);
        if ($boxSlug === false || $boxSlug === '') {
            $boxSlug = 'default';
        }

        return [
            'category_slug' => $selected['slug'],
            'box_slug' => $boxSlug,
            'category_name' => $selected['name'],
            'category_id' => $selected['id'] > 0 ? $selected['id'] : null,
        ];
    }

    $firstDelimiter = strpos($remainder, '_');
    if ($firstDelimiter === false) {
        return [
            'category_slug' => $remainder,
            'box_slug' => 'default',
            'category_name' => appBoxesSlugToTitle($remainder),
            'category_id' => null,
        ];
    }

    $categorySlug = substr($remainder, 0, $firstDelimiter);
    $boxSlug = substr($remainder, $firstDelimiter + 1);

    return [
        'category_slug' => $categorySlug,
        'box_slug' => $boxSlug !== '' ? $boxSlug : 'default',
        'category_name' => appBoxesSlugToTitle($categorySlug),
        'category_id' => null,
    ];
}

function appBoxesGetAllBoxes(PDO $connection): array
{
    $categories = getCategories($connection);

    $boxes = [];
    foreach (appBoxesGetAllBoxTables($connection) as $tableName) {
        $parts = appBoxesParseTableNameWithCategories($tableName, $categories);
        if ($parts['category_slug'] === '' || $parts['box_slug'] === '') {
            continue;
        }

        $links = appBoxesGetLinksForTable($connection, $tableName);

        $boxes[] = [
            'table_name' => $tableName,
            'category_slug' => $parts['category_slug'],
            'box_slug' => $parts['box_slug'],
            'category_id' => $parts['category_id'],
            'category_name' => $parts['category_name'] !== '' ? $parts['category_name'] : appBoxesSlugToTitle($parts['category_slug']),
            'box_name' => appBoxesSlugToTitle($parts['box_slug']),
            'links' => $links,
        ];
    }

    return $boxes;
}
?>