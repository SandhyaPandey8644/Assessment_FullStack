<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch movies with genre name
$query = "SELECT movies.*, genres.name AS genre_name 
          FROM movies 
          LEFT JOIN genres ON movies.genre_id = genres.id 
          ORDER BY movies.created_at DESC";
$stmt = $pdo->query($query);
$movies = $stmt->fetchAll();
?>

<div class="flex-between mb-2">
    <h2>Movies</h2>
    <a href="movie_add.php" class="btn">Add New Movie</a>
</div>

<div class="movie-grid">
    <?php if(count($movies) > 0): ?>
        <?php foreach ($movies as $movie): ?>
            <div class="movie-card">
                <div class="card-image">
                    <?php if ($movie['poster_image']): ?>
                        <img src="assets/uploads/<?php echo h($movie['poster_image']); ?>" alt="<?php echo h($movie['title']); ?>">
                    <?php else: ?>
                        <div class="no-image">No Image</div>
                    <?php endif; ?>
                </div>
                
                <div class="movie-info">
                    <div class="info-top">
                        <h3><?php echo h($movie['title']); ?></h3>
                        <span class="year"><?php echo h($movie['release_year']); ?></span>
                    </div>
                    
                    <div class="info-meta">
                        <span class="genre"><?php echo h($movie['genre_name']); ?></span>
                        <span class="rating">★ <?php echo h($movie['rating']); ?></span>
                    </div>
                    
                    <div class="actions">
                        <a href="movie_edit.php?id=<?php echo $movie['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <a href="movie_delete.php?id=<?php echo $movie['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this movie?');">Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No movies found. Add one now!</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
