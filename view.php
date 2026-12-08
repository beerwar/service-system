<?php
require_once 'config.php';

$id = validId($_GET['id'] ?? null);

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Details | Service Information System</title>
</head>
<body>
    <h1>Record Details</h1>
    <dl>
        <dt>ID</dt>
        <dd><?= e($record['id']) ?></dd>
        <dt>Service Name</dt>
        <dd><?= e($record['service_name']) ?></dd>
        <dt>Category</dt>
        <dd><?= e($record['category']) ?></dd>
        <dt>Fee</dt>
        <dd><?= number_format((float) $record['fee'], 2) ?></dd>
        <dt>Available Slots</dt>
        <dd><?= e($record['available_slots']) ?></dd>
    </dl>
    <p><a href="index.php">Back</a></p>
</body>
</html>
