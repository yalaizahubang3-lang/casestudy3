<?php
require 'config.php';
$rows = $pdo->query("SELECT id, member_number, full_name, email, interest_group, membership_level FROM members ORDER BY id")->fetchAll();
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Club Member Information System</title></head><body>
<h1>Club Member Information System</h1><p><a href="create.php">Add New</a></p>
<?php if ($rows): ?><table border="1" cellpadding="8">
<tr><th>ID</th><th>Member Number</th><th>Full Name</th><th>Email</th><th>Interest Group</th><th>Membership Level</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['id']) ?></td><td><?= e($r['member_number']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['interest_group']) ?></td><td><?= e($r['membership_level']) ?></td>
<td><a href="view.php?id=<?= e($r['id']) ?>">View</a> |
<a href="edit.php?id=<?= e($r['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= e($r['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php else: ?><p>No records found.</p><?php endif; ?>
</body></html>
