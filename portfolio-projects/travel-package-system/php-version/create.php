<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function text_length($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

$errors = [];
$values = [
    'package_name' => '',
    'category' => '',
    'price' => '',
    'available_seats' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $key) {
        $raw = $_POST[$key] ?? '';
        $values[$key] = is_string($raw) ? trim($raw) : '';
    }

    $labels = [
        'package_name' => 'Package Name',
        'category' => 'Category',
        'price' => 'Price',
        'available_seats' => 'Available Seats'
    ];
    $maxLengths = [
        'package_name' => 100,
        'category' => 50
    ];

    foreach ($labels as $key => $label) {
        if ($values[$key] === '') {
            $errors[] = $label . ' is required.';
        } elseif (isset($maxLengths[$key]) && text_length($values[$key]) > $maxLengths[$key]) {
            $errors[] = $label . ' must not exceed ' . $maxLengths[$key] . ' characters.';
        }
    }

    if ($values['price'] !== '' && !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['price'])) {
        $errors[] = 'Price must be a number greater than or equal to 0 with at most two decimal places.';
    }

    if ($values['available_seats'] !== '' && !preg_match('/^[0-9]{1,9}$/', $values['available_seats'])) {
        $errors[] = 'Available Seats must be a whole number greater than or equal to 0.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO packages (package_name, category, price, available_seats) VALUES (:package_name, :category, :price, :available_seats)'
        );
        $stmt->execute([
            ':package_name' => $values['package_name'],
            ':category' => $values['category'],
            ':price' => $values['price'],
            ':available_seats' => $values['available_seats']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New - Travel Package Information System</title>
</head>
<body>
    <h1>Add New Package</h1>
<?php if (count($errors) > 0): ?>
    <ul>
<?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
    <form method="post" action="create.php">
        <p>
            <label for="package_name">Package Name</label><br>
            <input type="text" id="package_name" name="package_name" maxlength="100" value="<?= e($values['package_name']) ?>" required>
        </p>
        <p>
            <label for="category">Category</label><br>
            <input type="text" id="category" name="category" maxlength="50" value="<?= e($values['category']) ?>" required>
        </p>
        <p>
            <label for="price">Price</label><br>
            <input type="number" id="price" name="price" min="0" step="0.01" value="<?= e($values['price']) ?>" required>
        </p>
        <p>
            <label for="available_seats">Available Seats</label><br>
            <input type="number" id="available_seats" name="available_seats" min="0" step="1" value="<?= e($values['available_seats']) ?>" required>
        </p>
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
