<?php
require_once 'config.php';

$values = [
    'service_name' => '',
    'category' => '',
    'fee' => '',
    'available_slots' => ''
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $values['service_name'] = input('service_name');
    $values['category'] = input('category');
    $values['fee'] = input('fee');
    $values['available_slots'] = input('available_slots');

    $errors = validateInput($values);

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO services (service_name, category, fee, available_slots) VALUES (:service_name, :category, :fee, :available_slots)');
        $stmt->execute($values);
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Record | Service Information System</title>
</head>
<body>
    <h1>Create Record</h1>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
        <p>
            <label for="service_name">Service Name</label><br>
            <input id="service_name" name="service_name" type="text" maxlength="100" required
                value="<?= e($values['service_name']) ?>">
        </p>

        <p>
            <label for="category">Category</label><br>
            <input id="category" name="category" type="text" maxlength="50" required
                value="<?= e($values['category']) ?>">
        </p>

        <p>
            <label for="fee">Fee</label><br>
            <input id="fee" name="fee" type="number" min="0" max="99999999.99" step="0.01" required
                value="<?= e($values['fee']) ?>">
        </p>

        <p>
            <label for="available_slots">Available Slots</label><br>
            <input id="available_slots" name="available_slots" type="number" min="0" max="2147483647" step="1" required
                value="<?= e($values['available_slots']) ?>">
        </p>

        <button type="submit">Create Record</button>
    </form>

    <p><a href="index.php">Cancel</a></p>
</body>
</html>
