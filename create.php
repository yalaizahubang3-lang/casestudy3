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
    $membership_level = (string)($_POST['membership_level'] ?? '');

    $errors = validate_member([
        'member_number' => $member_number,
        'full_name' => $full_name,
        'email' => $email,
        'interest_group' => $interest_group,
        'membership_level' => $membership_level
    ]);

    if (!$errors) {
        $stmt = $pdo->prepare(
            "INSERT INTO members
             (member_number, full_name, email, interest_group, membership_level)
             VALUES (:member_number, :full_name, :email, :interest_group, :membership_level)"
        );
        $stmt->execute([
            ':member_number' => $member_number,
            ':full_name' => $full_name,
            ':email' => $email,
            ':interest_group' => $interest_group,
            ':membership_level' => (int)$membership_level
        ]);

        header('Location: index.php');
        exit;
    }
}

page_header('Add New Member');
?>
<h1>Add New Member</h1>
<p>Enter the member's contact and membership information.</p>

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

<form method="POST" action="create.php">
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

    <button class="button" type="submit">Save Member</button>
    <a class="button secondary" href="index.php">Cancel</a>
</form>

<?php page_footer(); ?>