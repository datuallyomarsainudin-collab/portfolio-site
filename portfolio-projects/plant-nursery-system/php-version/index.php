<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, plant_name, variety, growing_area, quantity FROM plants ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Records - Plant Nursery Information System</title>
</head>
<body>
    <h1>Plant Nursery Information System</h1>
    <p><a href="create.php">Add New</a></p>

<?php if (count($records) === 0): ?>
    <p>No records found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plant Name</th>
                <th>Variety</th>
                <th>Growing Area</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['plant_name']) ?></td>
                <td><?= e($record['variety']) ?></td>
                <td><?= e($record['growing_area']) ?></td>
                <td><?= e($record['quantity']) ?></td>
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
