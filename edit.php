<?php
require 'config.php';

$id = get_valid_id($_GET['id'] ?? $_POST['id'] ?? '');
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

$member_number = $member['member_number'];
$full_name = $member['full_name'];
$email = $member['email'];
$interest_group = $member['interest_group'];
$membership_level = (string)$member['membership_level'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_number = trim($_POST['member_number'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $interest_group = trim($_POST['interest_group'] ?? '');
    $membership_level = (string)($_POST['membership_level'] ?? '');

    $errors = validate_member([
        'member_number' => $member_number,
        'full_name' => $full_name,
        'email' => $email,
        'interest_group' => $interest_group,
        'membership_level' => $membership_level
    ]);

    if (!$errors) {
        $update = $pdo->prepare(
            "UPDATE members
             SET member_number = :member_number,
                 full_name = :full_name,
                 email = :email,
                 interest_group = :interest_group,
                 membership_level = :membership_level
             WHERE id = :id"
        );
        $update->execute([
            ':member_number' => $member_number,
            ':full_name' => $full_name,
            ':email' => $email,
            ':interest_group' => $interest_group,
            ':membership_level' => (int)$membership_level,
            ':id' => $id
        ]);

        header('Location: view.php?id=' . $id);
        exit;
    }
}

page_header('Edit Member');
?>
<h1>Edit Member</h1>
<p>Update the member's information. The existing member ID will remain the same.</p>

<?php if ($errors): ?>
<div class="error">
    <strong>Please correct the following:</strong>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= h($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST" action="edit.php">
    <input type="hidden" name="id" value="<?= h($id) ?>">

    <div class="form-group">
        <label for="member_number">Member Number</label>
        <input type="text" id="member_number" name="member_number" maxlength="30"
               value="<?= h($member_number) ?>" required>
    </div>

    <div class="form-group">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" maxlength="100"
               value="<?= h($full_name) ?>" required>
    </div>

    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" maxlength="100"
               value="<?= h($email) ?>" required>
    </div>

    <div class="form-group">
        <label for="interest_group">Interest Group</label>
        <input type="text" id="interest_group" name="interest_group" maxlength="100"
               value="<?= h($interest_group) ?>" required>
    </div>

    <div class="form-group">
        <label for="membership_level">Membership Level</label>
        <select id="membership_level" name="membership_level" required>
            <option value="">Select membership level</option>
            <?php for ($level = 1; $level <= 4; $level++): ?>
                <option value="<?= $level ?>" <?= $membership_level === (string)$level ? 'selected' : '' ?>>
                    <?= $level ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <button class="button" type="submit">Update Member</button>
    <a class="button secondary" href="view.php?id=<?= h($id) ?>">Cancel</a>
</form>

<?php page_footer(); ?>