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
    'volunteer_number' => '',
    'volunteer_name' => '',
    'assignment_name' => '',
    'service_period' => '',
    'status' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
            'INSERT INTO assignments (volunteer_number, volunteer_name, assignment_name, service_period, status) VALUES (:volunteer_number, :volunteer_name, :assignment_name, :service_period, :status)'
        );
        $stmt->execute([
            ':volunteer_number' => $values['volunteer_number'],
            ':volunteer_name' => $values['volunteer_name'],
            ':assignment_name' => $values['assignment_name'],
            ':service_period' => $values['service_period'],
            ':status' => $values['status']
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
    <title>Add New - Volunteer Assignment Information System</title>
</head>
<body>
    <h1>Add New Assignment</h1>
<?php if (count($errors) > 0): ?>
    <ul>
<?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
    <form method="post" action="create.php">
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
        <p><button type="submit">Save</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
