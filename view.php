<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Club Member Information System</title></head><body>
<h1>Club Member Information System Details</h1><p><strong>ID:</strong> <?= e($r['id']) ?></p><p><strong>Member Number:</strong> <?= e($r['member_number']) ?></p><p><strong>Full Name:</strong> <?= e($r['full_name']) ?></p><p><strong>Email:</strong> <?= e($r['email']) ?></p><p><strong>Interest Group:</strong> <?= e($r['interest_group']) ?></p><p><strong>Membership Level:</strong> <?= e($r['membership_level']) ?></p>
<p><a href="index.php">Back</a></p></body></html>
