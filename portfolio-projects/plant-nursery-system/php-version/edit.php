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

$method = $_SERVER['REQUEST_METHOD'];
$rawId = $method === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM plants WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$values = [
    'plant_name' => '',
    'variety' => '',
    'growing_area' => '',
    'quantity' => ''
];

if ($record) {
    if ($method === 'POST') {
        foreach (array_keys($values) as $key) {
            $raw = $_POST[$key] ?? '';
            $values[$key] = is_string($raw) ? trim($raw) : '';
        }

        $labels = [
            'plant_name' => 'Plant Name',
            'variety' => 'Variety',
            'growing_area' => 'Growing Area',
            'quantity' => 'Quantity'
        ];
        $maxLengths = [
            'plant_name' => 150,
            'variety' => 100,
            'growing_area' => 50
        ];

        foreach ($labels as $key => $label) {
            if ($values[$key] === '') {
                $errors[] = $label . ' is required.';
            } elseif (isset($maxLengths[$key]) && text_length($values[$key]) > $maxLengths[$key]) {
                $errors[] = $label . ' must not exceed ' . $maxLengths[$key] . ' characters.';
            }
        }

        if ($values['quantity'] !== '' && !preg_match('/^[0-9]{1,9}$/', $values['quantity'])) {
            $errors[] = 'Quantity must be a whole number greater than or equal to 0.';
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                'UPDATE plants SET plant_name = :plant_name, variety = :variety, growing_area = :growing_area, quantity = :quantity WHERE id = :id'
            );
            $stmt->execute([
                ':id' => $id,
                ':plant_name' => $values['plant_name'],
                ':variety' => $values['variety'],
                ':growing_area' => $values['growing_area'],
                ':quantity' => $values['quantity']
            ]);
            header('Location: index.php');
            exit;
        }
    } else {
        foreach (array_keys($values) as $key) {
            $values[$key] = (string)$record[$key];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit - Plant Nursery Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Plant Entry #<?= (int)$record['id'] ?></h1>
<?php if (count($errors) > 0): ?>
    <ul>
<?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
    <form method="post" action="edit.php?id=<?= (int)$record['id'] ?>">
        <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">
        <p>
            <label for="plant_name">Plant Name</label><br>
            <input type="text" id="plant_name" name="plant_name" maxlength="150" value="<?= e($values['plant_name']) ?>" required>
        </p>
        <p>
            <label for="variety">Variety</label><br>
            <input type="text" id="variety" name="variety" maxlength="100" value="<?= e($values['variety']) ?>" required>
        </p>
        <p>
            <label for="growing_area">Growing Area</label><br>
            <input type="text" id="growing_area" name="growing_area" maxlength="50" value="<?= e($values['growing_area']) ?>" required>
        </p>
        <p>
            <label for="quantity">Quantity</label><br>
            <input type="number" id="quantity" name="quantity" min="0" step="1" value="<?= e($values['quantity']) ?>" required>
        </p>
        <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
    </form>
<?php endif; ?>
</body>
</html>
