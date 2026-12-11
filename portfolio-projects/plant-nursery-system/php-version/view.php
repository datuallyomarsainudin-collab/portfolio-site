<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM plants WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View - Plant Nursery Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>View Plant Entry</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?= e($record['id']) ?></td></tr>
        <tr><th align="left">Plant Name</th><td><?= e($record['plant_name']) ?></td></tr>
        <tr><th align="left">Variety</th><td><?= e($record['variety']) ?></td></tr>
        <tr><th align="left">Growing Area</th><td><?= e($record['growing_area']) ?></td></tr>
        <tr><th align="left">Quantity</th><td><?= e($record['quantity']) ?></td></tr>
    </table>
    <p><a href="index.php">Back</a></p>
<?php endif; ?>
</body>
</html>
