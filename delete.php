<?php
require 'config.php';

$id = get_valid_id($_GET['id'] ?? $_POST['id'] ?? '');
if ($id === false) {
    http_response_code(400);
    exit('Invalid member ID. <a href="index.php">Back to list</a>');
}

$stmt = $pdo->prepare("SELECT id, member_number, full_name FROM members WHERE id = :id");
$stmt->execute([':id' => $id]);
$member = $stmt->fetch();

if (!$member) {
    http_response_code(404);
    exit('Member record not found. <a href="index.php">Back to list</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm'] ?? '') === 'yes') {
    $delete = $pdo->prepare("DELETE FROM members WHERE id = :id");
    $delete->execute([':id' => $id]);

    header('Location: index.php');
    exit;
}

page_header('Delete Member');
?>
<h1>Delete Member</h1>
<p>Are you sure you want to delete this member record?</p>

<p><strong>Member Number:</strong> <?= h($member['member_number']) ?></p>
<p><strong>Full Name:</strong> <?= h($member['full_name']) ?></p>

<form method="POST" action="delete.php">
    <input type="hidden" name="id" value="<?= h($member['id']) ?>">
    <button class="button danger" type="submit" name="confirm" value="yes">Yes, Delete</button>
    <a class="button secondary" href="index.php">Cancel</a>
</form>

<?php page_footer(); ?>