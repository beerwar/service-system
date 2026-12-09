<?php
require_once 'config.php';

$id = validId($_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null));

if ($id === false) {
    notFound();
}

$stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    notFound();
}

$values = [
    'service_name' => (string) $record['service_name'],
    'category' => (string) $record['category'],
    'fee' => (string) $record['fee'],
    'available_slots' => (string) $record['available_slots']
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
        $values['id'] = $id;
        $stmt = $pdo->prepare('UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id = :id');
        $stmt->execute($values);
        $_SESSION['notice'] = 'Record updated.';
        redirectToList();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Service Information System</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=portfolio-20261209">
    <script src="js/main.js" defer></script>
</head>
<body>
    <header class="topbar">
        <div class="shell">
            <a class="brand" href="https://2450121.techxp.me/"><span>AB.</span> Web Systems Archive</a>
            <nav aria-label="System navigation">
                <a href="https://2450121.techxp.me/#case-studies">All case studies</a>
                <a href="index.php">Records</a>
                <a href="create.php">Add record</a>
            </nav>
        </div>
    </header>

    <main class="shell">
        <p class="eyebrow">Service Information System</p>
        <div class="page-heading">
            <h1>Edit Record</h1>
        </div>
        <div class="form-panel">

            <?php if ($errors): ?>
                <ul class="errors" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p class="hint">Enter a nonnegative fee with up to two decimals and a whole-number slot count.</p>
            <form method="post" action="edit.php">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="id" value="<?= e($id) ?>">
                <p>
                    <label class="form-label" for="service_name">Service Name</label>
                    <input class="form-control" id="service_name" name="service_name" type="text" maxlength="100" required
                        value="<?= e($values['service_name']) ?>">
                </p>

                <p>
                    <label class="form-label" for="category">Category</label>
                    <input class="form-control" id="category" name="category" type="text" maxlength="50" required
                        value="<?= e($values['category']) ?>">
                </p>

                <p>
                    <label class="form-label" for="fee">Fee</label>
                    <input class="form-control" id="fee" name="fee" type="number" min="0" max="99999999.99" step="0.01" required
                        value="<?= e($values['fee']) ?>">
                </p>

                <p>
                    <label class="form-label" for="available_slots">Available Slots</label>
                    <input class="form-control" id="available_slots" name="available_slots" type="number" min="0" max="2147483647" step="1" required
                        value="<?= e($values['available_slots']) ?>">
                </p>

                <button class="btn" type="submit">Save Changes</button>
            </form>

            <p><a class="btn btn-outline-secondary" href="index.php">Cancel</a></p>
        </div>
        <details class="switcher">
            <summary>Switch case study</summary>
            <ul>
                <li><a href="https://2450121.techxp.me/case-studies/equipment-system/index.php">Equipment</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/activity-registration-system/index.php">Activities</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/employee-system/index.php">Employees</a></li>
                <li><a href="https://2450121.techxp.me/case-studies/vehicle-rental-system/index.php">Vehicle rentals</a></li>
                <li><span aria-current="page">Services</span></li>
            </ul>
        </details>
    </main>

    <footer>
        <div class="shell">Coursework demo &middot; <a href="https://2450121.techxp.me/">My website</a> &middot; <a href="https://github.com/beerwar/service-system">Source repository</a> &middot; <a href="https://github.com/beerwar">GitHub profile</a></div>
    </footer>
</body>
</html>
