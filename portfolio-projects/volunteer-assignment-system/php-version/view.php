<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM assignments WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View - Volunteer Assignment Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>View Assignment</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?= e($record['id']) ?></td></tr>
        <tr><th align="left">Volunteer Number</th><td><?= e($record['volunteer_number']) ?></td></tr>
        <tr><th align="left">Volunteer Name</th><td><?= e($record['volunteer_name']) ?></td></tr>
        <tr><th align="left">Assignment Name</th><td><?= e($record['assignment_name']) ?></td></tr>
        <tr><th align="left">Service Period</th><td><?= e($record['service_period']) ?></td></tr>
        <tr><th align="left">Status</th><td><?= e($record['status']) ?></td></tr>
    </table>
    <p><a href="index.php">Back</a></p>
<?php endif; ?>
</body>
</html>
