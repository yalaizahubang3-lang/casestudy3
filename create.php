<?php
require 'config.php';
$member_number = '';
$full_name = '';
$email = '';
$interest_group = '';
$membership_level = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_number = trim($_POST['member_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest_group = trim($_POST['interest_group'] ?? '');
    $membership_level = trim($_POST['membership_level'] ?? '');
    if ($member_number === '' || strlen($member_number) > 30) $errors[] = 'Member number is required (maximum 30 characters).';
    if ($full_name === '' || strlen($full_name) > 100) $errors[] = 'Full name is required (maximum 100 characters).';
    if ($email === '' || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address (maximum 100 characters).';
    if ($interest_group === '' || strlen($interest_group) > 100) $errors[] = 'Interest group is required (maximum 100 characters).';
    if (!in_array($membership_level, ['1','2','3','4'], true)) $errors[] = 'Membership level must be 1, 2, 3, or 4.';

    if (!$errors) {
        $s = $pdo->prepare("INSERT INTO members (member_number, full_name, email, interest_group, membership_level) VALUES (?, ?, ?, ?, ?)");
        $s->execute([$member_number, $full_name, $email, $interest_group, $membership_level]);
        header('Location: index.php'); exit;
    }
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Add Club Member Information System</title></head><body>
<h1>Add Club Member Information System</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" action="create.php"><p><label>Member Number: <input type="text" name="member_number" required maxlength="30" value="<?= e($member_number) ?>"></label></p>
<p><label>Full Name: <input type="text" name="full_name" required maxlength="100" value="<?= e($full_name) ?>"></label></p>
<p><label>Email: <input type="email" name="email" required maxlength="100" value="<?= e($email) ?>"></label></p>
<p><label>Interest Group: <input type="text" name="interest_group" required maxlength="100" value="<?= e($interest_group) ?>"></label></p>
<p><label>Membership Level: <select name="membership_level" required><option value="">Choose...</option><option value="1" <?= $membership_level === '1' ? 'selected' : '' ?>>1</option><option value="2" <?= $membership_level === '2' ? 'selected' : '' ?>>2</option><option value="3" <?= $membership_level === '3' ? 'selected' : '' ?>>3</option><option value="4" <?= $membership_level === '4' ? 'selected' : '' ?>>4</option></select></label></p>
<button type="submit">Save</button></form>
<p><a href="index.php">Cancel / Back</a></p></body></html>
