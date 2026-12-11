<?php
require 'config.php';

$id = get_valid_id($_GET['id'] ?? '');
if ($id === false) {
    http_response_code(400);
    exit('Invalid member ID. <a href="index.php">Back to list</a>');
}

$stmt = $pdo->prepare("SELECT * FROM members WHERE id = :id");
$stmt->execute([':id' => $id]);
$member = $stmt->fetch();

if (!$member) {
    http_response_code(404);
    exit('Member record not found. <a href="index.php">Back to list</a>');
}

page_header('View Member Details');
?>
<h1>Member Details</h1>

<div class="details">
    <strong>ID:</strong><span><?= h($member['id']) ?></span>
    <strong>Member Number:</strong><span><?= h($member['member_number']) ?></span>
    <strong>Full Name:</strong><span><?= h($member['full_name']) ?></span>
    <strong>Email:</strong><span><?= h($member['email']) ?></span>
    <strong>Interest Group:</strong><span><?= h($member['interest_group']) ?></span>
    <strong>Membership Level:</strong><span><?= h($member['membership_level']) ?></span>
</div>

<p>
    <a class="button secondary" href="index.php">Back to List</a>
    <a class="button" href="edit.php?id=<?= h($member['id']) ?>">Edit Member</a>
</p>

<?php page_footer(); ?>