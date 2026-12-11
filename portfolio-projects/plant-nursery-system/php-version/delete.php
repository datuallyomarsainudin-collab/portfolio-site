<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$method = $_SERVER['REQUEST_METHOD'];
$rawId = $method === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM plants WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

if ($record && $method === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM plants WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete - Plant Nursery Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Delete Plant Entry</h1>
    <p>Are you sure you want to delete this record? This cannot be undone.</p>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?= e($record['id']) ?></td></tr>
        <tr><th align="left">Plant Name</th><td><?= e($record['plant_name']) ?></td></tr>
        <tr><th align="left">Growing Area</th><td><?= e($record['growing_area']) ?></td></tr>
    </table>
    <form method="post" action="delete.php?id=<?= (int)$record['id'] ?>">
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <p><button type="submit">Confirm Delete</button> <a href="index.php">Cancel</a></p>
    </form>
<?php endif; ?>
</body>
</html>
