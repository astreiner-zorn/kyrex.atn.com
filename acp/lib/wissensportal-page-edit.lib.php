<?php

$sql = "SELECT * FROM wissensportal_pages WHERE id = :id";
$stmt = $connection->prepare($sql);
$stmt->execute([':id' => $_GET['id']]);
$page = $stmt->fetch(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM wissensportal_categories ORDER BY name ASC";
$stmt = $connection->prepare($sql);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

$id = $page['id'];
?>


<?php
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['snippet_1_title']) || empty($_POST['snippet_1'])) {
        $error = 'Bitte füllen Sie mindestens den Namen und den Inhalt des ersten Abschnitts aus!';
    } elseif (empty($_POST['category'])) {
        $error = 'Bitte wählen Sie eine Kategorie aus!';
    } else {
        $stmt = $connection->prepare("
            UPDATE wissensportal_pages SET
                title = :title,
                url = :url,
                content = :content,
                snippet_1_title = :snippet_1_title,
                snippet_1 = :snippet_1,
                snippet_2_title = :snippet_2_title,
                snippet_2 = :snippet_2,
                snippet_3_title = :snippet_3_title,
                snippet_3 = :snippet_3,
                snippet_4_title = :snippet_4_title,
                snippet_4 = :snippet_4,
                snippet_5_title = :snippet_5_title,
                snippet_5 = :snippet_5,
                category = :category
            WHERE id = :id
        ");
        $stmt->execute([
            ':id' => $id,
            ':title' => $_POST['name'],
            ':url' => $_POST['url'],
            ':content' => $_POST['content'] ?? '',
            ':snippet_1_title' => $_POST['snippet_1_title'] ?? '',
            ':snippet_1' => $_POST['snippet_1'] ?? '',
            ':snippet_2_title' => $_POST['snippet_2_title'] ?? '',
            ':snippet_2' => $_POST['snippet_2'] ?? '',
            ':snippet_3_title' => $_POST['snippet_3_title'] ?? '',
            ':snippet_3' => $_POST['snippet_3'] ?? '',
            ':snippet_4_title' => $_POST['snippet_4_title'] ?? '',
            ':snippet_4' => $_POST['snippet_4'] ?? '',
            ':snippet_5_title' => $_POST['snippet_5_title'] ?? '',
            ':snippet_5' => $_POST['snippet_5'] ?? '',
            ':category' => (int) $_POST['category'],
        ]);
        header('Location: /acp/index.php?page=wissensportal-pages');
        exit;
    }
}
?>
