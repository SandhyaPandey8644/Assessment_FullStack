<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect_to('cast_list.php');
}

$id = $_GET['id'];
$error = '';

// Fetch existing
$stmt = $pdo->prepare("SELECT * FROM cast_members WHERE id = ?");
$stmt->execute([$id]);
$person = $stmt->fetch();

if (!$person) {
    redirect_to('cast_list.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $bio = trim($_POST['bio']);

    if (empty($name)) {
        $error = "Name is required.";
    } else {
        $stmt = $pdo->prepare("UPDATE cast_members SET name = ?, bio = ? WHERE id = ?");
        if ($stmt->execute([$name, $bio, $id])) {
            redirect_to('cast_list.php');
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<h2>Edit Cast Member</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" value="<?php echo h($person['name']); ?>" required>
    </div>
    <div class="form-group">
        <label for="bio">Bio</label>
        <textarea name="bio" id="bio" rows="5"><?php echo h($person['bio']); ?></textarea>
    </div>
    <button type="submit" class="btn">Update Cast Member</button>
    <a href="cast_list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
