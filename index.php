<?php
require_once 'config.php';

$records = $pdo->query('SELECT * FROM services ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Information System</title>
</head>
<body>
    <h1>Service Information System</h1>
    <p><a href="create.php">Add New</a></p>

    <?php if (!$records): ?>
        <p>No records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Service Name</th>
                    <th>Category</th>
                    <th>Fee</th>
                    <th>Available Slots</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['id']) ?></td>
                        <td><?= e($record['service_name']) ?></td>
                        <td><?= e($record['category']) ?></td>
                        <td><?= number_format((float) $record['fee'], 2) ?></td>
                        <td><?= e($record['available_slots']) ?></td>
                        <td>
                            <a href="view.php?id=<?= e($record['id']) ?>">View</a>
                            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
