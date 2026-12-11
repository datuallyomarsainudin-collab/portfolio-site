<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View - Club Member Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>View Member</h1>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?= e($record['id']) ?></td></tr>
        <tr><th align="left">Member Number</th><td><?= e($record['member_number']) ?></td></tr>
        <tr><th align="left">Full Name</th><td><?= e($record['full_name']) ?></td></tr>
        <tr><th align="left">Email</th><td><?= e($record['email']) ?></td></tr>
        <tr><th align="left">Interest Group</th><td><?= e($record['interest_group']) ?></td></tr>
        <tr><th align="left">Membership Level</th><td><?= e($record['membership_level']) ?></td></tr>
    </table>
    <p><a href="index.php">Back</a></p>
<?php endif; ?>
</body>
</html>
