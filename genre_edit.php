<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect_to('genre_list.php');
}

$id = $_GET['id'];
$error = '';

// Fetch existing
$stmt = $pdo->prepare("SELECT * FROM genres WHERE id = ?");
$stmt->execute([$id]);
$genre = $stmt->fetch();

if (!$genre) {
    redirect_to('genre_list.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);

    if (empty($name)) {
        $error = "Genre name is required.";
    } else {
        // Update
        $stmt = $pdo->prepare("UPDATE genres SET name = ? WHERE id = ?");
        if ($stmt->execute([$name, $id])) {
            redirect_to('genre_list.php');
        } else {
            $error = "Something went wrong.";
        }
    }
}
?>

<h2>Edit Genre</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="">
    <div class="form-group">
        <label for="name">Genre Name</label>
        <input type="text" name="name" id="name" value="<?php echo h($genre['name']); ?>" required>
    </div>
    <button type="submit" class="btn">Update Genre</button>
    <a href="genre_list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
