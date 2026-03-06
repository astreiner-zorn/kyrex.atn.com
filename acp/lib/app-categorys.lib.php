<?php
/**
 * @var PDO $connection
 * @noinspection SqlDialectInspection
 */

function appCategoryNormalize(string $name): string
{
    return mb_strtolower(trim($name), 'UTF-8');
}

function appCategoryGetAll(PDO $connection): array
{
    $sql = "SELECT * FROM app_categories ORDER BY id ASC";
    $stmt = $connection->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function appCategoryExistsByName(PDO $connection, string $name, ?int $ignoreId = null): bool
{
    $sql = "SELECT id FROM app_categories WHERE name = :name";
    $params = [':name' => $name];

    if ($ignoreId !== null) {
        $sql .= " AND id <> :ignore_id";
        $params[':ignore_id'] = $ignoreId;
    }

    $sql .= " LIMIT 1";
    $stmt = $connection->prepare($sql);
    $stmt->execute($params);

    return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
}

$appCategoryError = '';

if (isset($_POST['createCategory'])) {
    $name = appCategoryNormalize((string)($_POST['name'] ?? ''));

    if ($name === '') {
        $appCategoryError = 'Bitte einen Kategorienamen eingeben.';
    } elseif (appCategoryExistsByName($connection, $name)) {
        $appCategoryError = 'Diese Kategorie existiert bereits.';
    } else {
        $sql = "INSERT INTO app_categories (name) VALUES (:name)";
        $stmt = $connection->prepare($sql);
        $stmt->execute([':name' => $name]);

        header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . "?saved=1");
        exit;
    }
}

if (isset($_POST['updateCategory'])) {
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $name = appCategoryNormalize((string)($_POST['name'] ?? ''));

    if ($categoryId <= 0 || $name === '') {
        $appCategoryError = 'Kategorie konnte nicht aktualisiert werden.';
    } elseif (appCategoryExistsByName($connection, $name, $categoryId)) {
        $appCategoryError = 'Eine andere Kategorie mit diesem Namen existiert bereits.';
    } else {
        $stmt = $connection->prepare("UPDATE app_categories SET name = :name WHERE id = :id");
        $stmt->execute([
            ':name' => $name,
            ':id' => $categoryId,
        ]);

        header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . "?updated=1");
        exit;
    }
}

$category = appCategoryGetAll($connection);
?>