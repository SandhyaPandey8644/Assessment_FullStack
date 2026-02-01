<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect_to('index.php');
}

$id = $_GET['id'];
$error = '';

// Fetch existing movie
$stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->execute([$id]);
$movie = $stmt->fetch();

if (!$movie) {
    redirect_to('index.php');
}

// Fetch Genres
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $year = (int)$_POST['year'];
    $rating = (float)$_POST['rating'];
    $genre_id = !empty($_POST['genre_id']) ? $_POST['genre_id'] : null;
    $description = trim($_POST['description']);
    $poster_image = $movie['poster_image']; // Default to existing

    // Handle File Upload
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['poster']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
             if (!is_dir('assets/uploads')) {
                 mkdir('assets/uploads', 0777, true);
             }
             // Delete old image if exists
             if ($poster_image && file_exists('assets/uploads/' . $poster_image)) {
                 unlink('assets/uploads/' . $poster_image);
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
        $stmt = $pdo->prepare("UPDATE movies SET title=?, release_year=?, rating=?, genre_id=?, description=?, poster_image=? WHERE id=?");
        if ($stmt->execute([$title, $year, $rating, $genre_id, $description, $poster_image, $id])) {
            redirect_to('index.php');
        } else {
            $error = "Database error.";
        }
    }
}
?>

<h2>Edit Movie</h2>

<?php if ($error): ?>
    <div class="alert"><?php echo h($error); ?></div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" name="title" id="title" value="<?php echo h($movie['title']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="year">Release Year</label>
        <input type="number" name="year" id="year" value="<?php echo h($movie['release_year']); ?>">
    </div>
    
    <div class="form-group">
        <label for="rating">Rating (0-10)</label>
        <input type="text" name="rating" id="rating" value="<?php echo h($movie['rating']); ?>">
    </div>
    
    <div class="form-group">
        <label for="genre_id">Genre</label>
        <select name="genre_id" id="genre_id">
            <option value="">Select Genre</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?php echo $g['id']; ?>" <?php if($g['id'] == $movie['genre_id']) echo 'selected'; ?>>
                    <?php echo h($g['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" id="description" rows="4"><?php echo h($movie['description']); ?></textarea>
    </div>
    
    <div class="form-group">
        <label>Current Poster</label><br>
        <?php if ($movie['poster_image']): ?>
            <img src="assets/uploads/<?php echo h($movie['poster_image']); ?>" style="height: 100px;">
        <?php else: ?>
            <p>No image</p>
        <?php endif; ?>
    </div>
    
    <div class="form-group">
        <label for="poster">Change Poster Image (Leave empty to keep current)</label>
        <input type="file" name="poster" id="poster" accept="image/*">
    </div>
    
    <button type="submit" class="btn">Update Movie</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>

<?php include 'includes/footer.php'; ?>
