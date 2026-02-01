<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (empty($name)) {
        $error = "Genre name is required.";
    } else {
        // Check if exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM genres WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->fetchColumn() > 0) {
            $error = "Genre already exists.";
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (?)");
            if ($stmt->execute([$name])) {
                redirect_to('genre_list.php');
            } else {
                $error = "Something went wrong.";
            }
        }
    }
}
?>

<h2>Add Genre</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="name">Genre Name</label>
        <input type="text" name="name" id="name" required>
    </div>
    <button type="submit" class="btn">Save Genre</button>
    <a href="genre_list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
