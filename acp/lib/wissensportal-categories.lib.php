<?php
$sql = "SELECT * FROM wissensportal_categories";
$stmt = $connection->prepare($sql);
$stmt->execute();
$category = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php
if (isset($_POST['name'])) {
    $name = trim($_POST['name']);
    $value = trim($_POST['value']);

    $sql = "INSERT INTO wissensportal_categories (name, value) VALUES (:name, :value)";
    $stmt = $connection->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':value', $value);
    $stmt->execute();

    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}
?><?php
