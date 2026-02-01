<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $bio = trim($_POST['bio']);

    if (empty($name)) {
        $error = "Name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO cast_members (name, bio) VALUES (?, ?)");
        if ($stmt->execute([$name, $bio])) {
            redirect_to('cast_list.php');
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<h2>Add Cast Member</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" required>
    </div>
    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea name="bio" id="bio" rows="5"></textarea>
    </div>
    <button type="submit" class="btn">Save Cast Member</button>
    <a href="cast_list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
