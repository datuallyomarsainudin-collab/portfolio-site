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
    $stmt = $pdo->prepare('SELECT * FROM members WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

$errors = [];
$values = [
    'member_number' => '',
    'full_name' => '',
    'email' => '',
    'interest_group' => '',
    'membership_level' => ''
];

if ($record) {
    if ($method === 'POST') {
        foreach (array_keys($values) as $key) {
            $raw = $_POST[$key] ?? '';
            $values[$key] = is_string($raw) ? trim($raw) : '';
        }

        $labels = [
            'member_number' => 'Member Number',
            'full_name' => 'Full Name',
            'email' => 'Email',
            'interest_group' => 'Interest Group',
            'membership_level' => 'Membership Level'
        ];
        $maxLengths = [
            'member_number' => 30,
            'full_name' => 100,
            'email' => 100,
            'interest_group' => 100
        ];

        foreach ($labels as $key => $label) {
            if ($values[$key] === '') {
                $errors[] = $label . ' is required.';
            } elseif (isset($maxLengths[$key]) && text_length($values[$key]) > $maxLengths[$key]) {
                $errors[] = $label . ' must not exceed ' . $maxLengths[$key] . ' characters.';
            }
        }

        if ($values['email'] !== '' && filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Email must be a valid email address.';
        }

        $allowedLevels = ['1', '2', '3', '4'];
        if ($values['membership_level'] !== '' && !in_array($values['membership_level'], $allowedLevels, true)) {
            $errors[] = 'Membership Level must be 1, 2, 3, or 4.';
        }

        if (count($errors) === 0) {
            $stmt = $pdo->prepare(
                'UPDATE members SET member_number = :member_number, full_name = :full_name, email = :email, interest_group = :interest_group, membership_level = :membership_level WHERE id = :id'
            );
            $stmt->execute([
                ':id' => $id,
                ':member_number' => $values['member_number'],
                ':full_name' => $values['full_name'],
                ':email' => $values['email'],
                ':interest_group' => $values['interest_group'],
                ':membership_level' => $values['membership_level']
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
    <title>Edit - Club Member Information System</title>
</head>
<body>
<?php if (!$record): ?>
    <h1>Record not found</h1>
    <p>Record not found. The ID is missing, invalid, or does not exist.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <h1>Edit Member #<?= (int)$record['id'] ?></h1>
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
            <label for="member_number">Member Number</label><br>
            <input type="text" id="member_number" name="member_number" maxlength="30" value="<?= e($values['member_number']) ?>" required>
        </p>
        <p>
            <label for="full_name">Full Name</label><br>
            <input type="text" id="full_name" name="full_name" maxlength="100" value="<?= e($values['full_name']) ?>" required>
        </p>
        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" maxlength="100" value="<?= e($values['email']) ?>" required>
        </p>
        <p>
            <label for="interest_group">Interest Group</label><br>
            <input type="text" id="interest_group" name="interest_group" maxlength="100" value="<?= e($values['interest_group']) ?>" required>
        </p>
        <p>
            <label for="membership_level">Membership Level</label><br>
            <select id="membership_level" name="membership_level" required>
            <option value="">-- Select --</option>
            <option value="1"<?= $values['membership_level'] === '1' ? ' selected' : '' ?>>1</option>
            <option value="2"<?= $values['membership_level'] === '2' ? ' selected' : '' ?>>2</option>
            <option value="3"<?= $values['membership_level'] === '3' ? ' selected' : '' ?>>3</option>
            <option value="4"<?= $values['membership_level'] === '4' ? ' selected' : '' ?>>4</option>
        </select>
        </p>
        <p><button type="submit">Update</button> <a href="index.php">Cancel</a></p>
    </form>
<?php endif; ?>
</body>
</html>
