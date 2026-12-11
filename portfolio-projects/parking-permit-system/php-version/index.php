<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, owner_name, vehicle_plate, valid_from, valid_until FROM permits ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Records - Parking Permit Information System</title>
</head>
<body>
    <h1>Parking Permit Information System</h1>
    <p><a href="create.php">Add New</a></p>

<?php if (count($records) === 0): ?>
    <p>No records found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Owner Name</th>
                <th>Vehicle Plate</th>
                <th>Valid From</th>
                <th>Valid Until</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['owner_name']) ?></td>
                <td><?= e($record['vehicle_plate']) ?></td>
                <td><?= e($record['valid_from']) ?></td>
                <td><?= e($record['valid_until']) ?></td>
                <td>
                    <a href="view.php?id=<?= (int)$record['id'] ?>">View</a> |
                    <a href="edit.php?id=<?= (int)$record['id'] ?>">Edit</a> |
                    <a href="delete.php?id=<?= (int)$record['id'] ?>">Delete</a>
                </td>
            </tr>
<?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>
