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
    $stmt = $pdo->prepare('SELECT * FROM assignments WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$values = [
    'volunteer_number' => '',
    'volunteer_name' => '',
    'assignment_name' => '',
    'service_period' => '',
    'status' => ''
];

if ($record) {
    if ($method === 'POST') {
        foreach (array_keys($values) as $key) {
            $raw = $_POST[$key] ?? '';
            $values[$key] = is_string($raw) ? trim($raw) : '';
        }

        $labels = [
            'volunteer_number' => 'Volunteer Number',
            'volunteer_name' => 'Volunteer Name',
            'assignment_name' => 'Assignment Name',
            'service_period' => 'Service Period',
            'status' => 'Status'
        ];
        $maxLengths = [
            'volunteer_number' => 30,
            'volunteer_name' => 100,
            'assignment_name' => 100,
            'service_period' => 50
        ];

        foreach ($labels as $key => $label) {
            if ($values[$key] === '') {
                $errors[] = $label . ' is required.';
            } elseif (isset($maxLengths[$key]) && text_length($values[$key]) > $maxLengths[$key]) {
                $errors[] = $label . ' must not exceed ' . $maxLengths[$key] . ' characters.';
            }
        }

        $allowedStatuses = ['Assigned', 'Released'];
        if ($values['status'] !== '' && !in_array($values['status'], $allowedStatuses, true)) {
            $errors[] = 'Status must be either Assigned or Released.';
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                'UPDATE assignments SET volunteer_number = :volunteer_number, volunteer_name = :volunteer_name, assignment_name = :assignment_name, service_period = :service_period, status = :status WHERE id = :id'
            );
            $stmt->execute([
                ':id' => $id,
                ':volunteer_number' => $values['volunteer_number'],
                ':volunteer_name' => $values['volunteer_name'],
                ':assignment_name' => $values['assignment_name'],
                ':service_period' => $values['service_period'],
                ':status' => $values['status']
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
    <title>Edit - Volunteer Assignment Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Assignment #<?= (int)$record['id'] ?></h1>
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
            <label for="volunteer_number">Volunteer Number</label><br>
            <input type="text" id="volunteer_number" name="volunteer_number" maxlength="30" value="<?= e($values['volunteer_number']) ?>" required>
        </p>
        <p>
            <label for="volunteer_name">Volunteer Name</label><br>
            <input type="text" id="volunteer_name" name="volunteer_name" maxlength="100" value="<?= e($values['volunteer_name']) ?>" required>
        </p>
        <p>
            <label for="assignment_name">Assignment Name</label><br>
            <input type="text" id="assignment_name" name="assignment_name" maxlength="100" value="<?= e($values['assignment_name']) ?>" required>
        </p>
        <p>
            <label for="service_period">Service Period</label><br>
            <input type="text" id="service_period" name="service_period" maxlength="50" value="<?= e($values['service_period']) ?>" required>
        </p>
        <p>
            <label for="status">Status</label><br>
            <select id="status" name="status" required>
            <option value="">-- Select --</option>
            <option value="Assigned"<?= $values['status'] === 'Assigned' ? ' selected' : '' ?>>Assigned</option>
            <option value="Released"<?= $values['status'] === 'Released' ? ' selected' : '' ?>>Released</option>
        </select>
        </p>
        <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
    </form>
<?php endif; ?>
</body>
</html>
