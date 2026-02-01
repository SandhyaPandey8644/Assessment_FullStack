<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch Genres for dropdown
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $year = (int)$_POST['year'];
    $rating = (float)$_POST['rating'];
    $genre_id = !empty($_POST['genre_id']) ? $_POST['genre_id'] : null;
    $description = trim($_POST['description']);
    
    // Handle File Upload
    $poster_image = null;
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $filetype = $_FILES['poster']['type'];
        $filesize = $_FILES['poster']['size'];
        
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
             // Create uploads dir if not exists
             if (!is_dir('assets/uploads')) {
                 mkdir('assets/uploads', 0777, true);
             }
             $new_filename = uniqid() . '.' . $ext;
             move_uploaded_file($_FILES['poster']['tmp_name'], 'assets/uploads/' . $new_filename);
             $poster_image = $new_filename;
        } else {
            $error = "Invalid file type.";
        }
    }

    if (empty($title)) {
        $error = "Title is required.";
    } elseif (!$error) {
        $stmt = $pdo->prepare("INSERT INTO movies (title, release_year, rating, genre_id, description, poster_image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $year, $rating, $genre_id, $description, $poster_image])) {
            redirect_to('index.php');
        } else {
            $error = "Database error.";
        }
    }
}
?>

<h2>Add Movie</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" required>
    </div>
    
    <div class="form-group">
        <label for="year">Release Year</label>
        <input type="number" name="year" id="year" min="1900" max="2100" value="<?php echo date('Y'); ?>">
    </div>
    
    <div class="form-group">
        <label for="rating">Rating (0-10)</label>
        <input type="text" name="rating" id="rating" value="0.0">
    </div>
    
    <div class="form-group">
        <label for="genre_id">Genre</label>
        <select name="genre_id" id="genre_id">
            <option value="">Select Genre</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?php echo $g['id']; ?>"><?php echo h($g['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4"></textarea>
    </div>
    
    <div class="form-group">
        <label for="poster">Poster Image</label>
        <input type="file" name="poster" id="poster" accept="image/*">
    </div>
    
    <button type="submit" class="btn">Save Movie</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
