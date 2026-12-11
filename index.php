<?php
require 'config.php';

$stmt = $pdo->query("SELECT id, member_number, full_name, email, interest_group, membership_level FROM members ORDER BY id ASC");
$members = $stmt->fetchAll();

page_header('Club Member Information System');
?>
<h1>Club Member Information System</h1>
<p>Manage club member contact details, interest groups, and membership levels.</p>

<a class="top-link" href="create.php">+ Add New Member</a>

<?php if (count($members) > 0): ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Member Number</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Interest Group</th>
            <th>Membership Level</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($members as $member): ?>
        <tr>
            <td><?= h($member['id']) ?></td>
            <td><?= h($member['member_number']) ?></td>
            <td><?= h($member['full_name']) ?></td>
            <td><?= h($member['email']) ?></td>
            <td><?= h($member['interest_group']) ?></td>
            <td><?= h($member['membership_level']) ?></td>
            <td class="actions">
                <a href="view.php?id=<?= h($member['id']) ?>">View</a>
                <a href="edit.php?id=<?= h($member['id']) ?>">Edit</a>
                <a href="delete.php?id=<?= h($member['id']) ?>">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No club members found. Click "Add New Member" to add a record.</p>
<?php endif; ?>

<?php page_footer(); ?>