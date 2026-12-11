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

function is_valid_date($value)
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false
        && $date->format('Y-m-d') === $value
        && (int)$date->format('Y') >= 1000;
}

$method = $_SERVER['REQUEST_METHOD'];
$rawId = $method === 'POST' ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM permits WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$values = [
    'owner_name' => '',
    'vehicle_plate' => '',
    'valid_from' => '',
    'valid_until' => ''
];

if ($record) {
    if ($method === 'POST') {
        foreach (array_keys($values) as $key) {
            $raw = $_POST[$key] ?? '';
            $values[$key] = is_string($raw) ? trim($raw) : '';
        }

        $labels = [
            'owner_name' => 'Owner Name',
            'vehicle_plate' => 'Vehicle Plate',
            'valid_from' => 'Valid From',
            'valid_until' => 'Valid Until'
        ];
        $maxLengths = [
            'owner_name' => 100,
            'vehicle_plate' => 20
        ];

        foreach ($labels as $key => $label) {
            if ($values[$key] === '') {
                $errors[] = $label . ' is required.';
            } elseif (isset($maxLengths[$key]) && text_length($values[$key]) > $maxLengths[$key]) {
                $errors[] = $label . ' must not exceed ' . $maxLengths[$key] . ' characters.';
            }
        }

        $validDates = [];
        $dateLabels = ['valid_from' => 'Validity start date', 'valid_until' => 'Validity end date'];

        foreach ($dateLabels as $key => $label) {
            if ($values[$key] !== '') {
                if (is_valid_date($values[$key])) {
                    $validDates[$key] = true;
                } else {
                    $errors[] = $label . ' must be a valid date in YYYY-MM-DD format.';
                }
            }
        }

        if (isset($validDates['valid_from'], $validDates['valid_until']) && $values['valid_until'] <= $values['valid_from']) {
            $errors[] = 'Validity end date must be later than the validity start date.';
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                'UPDATE permits SET owner_name = :owner_name, vehicle_plate = :vehicle_plate, valid_from = :valid_from, valid_until = :valid_until WHERE id = :id'
            );
            $stmt->execute([
                ':id' => $id,
                ':owner_name' => $values['owner_name'],
                ':vehicle_plate' => $values['vehicle_plate'],
                ':valid_from' => $values['valid_from'],
                ':valid_until' => $values['valid_until']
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
    <title>Edit - Parking Permit Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Permit #<?= (int)$record['id'] ?></h1>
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
            <label for="owner_name">Owner Name</label><br>
            <input type="text" id="owner_name" name="owner_name" maxlength="100" value="<?= e($values['owner_name']) ?>" required>
        </p>
        <p>
            <label for="vehicle_plate">Vehicle Plate</label><br>
            <input type="text" id="vehicle_plate" name="vehicle_plate" maxlength="20" value="<?= e($values['vehicle_plate']) ?>" required>
        </p>
        <p>
            <label for="valid_from">Valid From</label><br>
            <input type="date" id="valid_from" name="valid_from" value="<?= e($values['valid_from']) ?>" required>
        </p>
        <p>
            <label for="valid_until">Valid Until</label><br>
            <input type="date" id="valid_until" name="valid_until" value="<?= e($values['valid_until']) ?>" required>
        </p>
        <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
    </form>
<?php endif; ?>
</body>
</html>
