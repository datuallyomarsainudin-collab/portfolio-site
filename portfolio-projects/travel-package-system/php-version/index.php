<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, package_name, category, price, available_seats FROM packages ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Records - Travel Package Information System</title>
</head>
<body>
    <h1>Travel Package Information System</h1>
    <p><a href="create.php">Add New</a></p>

<?php if (count($records) === 0): ?>
    <p>No records found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Package Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Available Seats</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
<?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['package_name']) ?></td>
                <td><?= e($record['category']) ?></td>
                <td><?= e(number_format((float)$record['price'], 2)) ?></td>
                <td><?= e($record['available_seats']) ?></td>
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
