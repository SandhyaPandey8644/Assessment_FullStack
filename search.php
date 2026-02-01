<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch Genres for filter
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

$results = [];
$search_performed = false;

// Handle Standard Search Form Submission
if ($_GET) {
    $conditions = [];
    $params = [];
    $search_performed = true;
    
    if (!empty($_GET['q'])) {
        $conditions[] = "(title LIKE ? OR description LIKE ?)";
        $params[] = "%".$_GET['q']."%";
        $params[] = "%".$_GET['q']."%";
    }
    
    if (!empty($_GET['genre_id'])) {
        $conditions[] = "genre_id = ?";
        $params[] = $_GET['genre_id'];
    }
    
    if (!empty($_GET['year'])) {
        $conditions[] = "release_year = ?";
        $params[] = $_GET['year'];
    }
    
    if (!empty($_GET['min_rating'])) {
        $conditions[] = "rating >= ?";
        $params[] = $_GET['min_rating'];
    }

    $sql = "SELECT movies.*, genres.name as genre_name FROM movies 
            LEFT JOIN genres ON movies.genre_id = genres.id";
            
    if (count($conditions) > 0) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $sql .= " ORDER BY movies.created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
}
?>

<h2>Search Movies</h2>

<div style="position: relative;">
    <form method="GET" action="" class="mb-2" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div class="form-group">
            <label for="search-box">Keyword</label>
            <input type="text" name="q" id="search-box" placeholder="Start typing to search..." autocomplete="off" value="<?php echo isset($_GET['q']) ? h($_GET['q']) : ''; ?>">
            <div id="autocomplete-results" style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid #ddd; z-index: 1000; display: none;"></div>
        </div>
        
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1;">
                <label>Genre</label>
                <select name="genre_id">
                    <option value="">Any Genre</option>
                    <?php foreach ($genres as $g): ?>
                        <option value="<?php echo $g['id']; ?>" <?php if(isset($_GET['genre_id']) && $_GET['genre_id'] == $g['id']) echo 'selected'; ?>>
                            <?php echo h($g['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Year</label>
                <input type="number" name="year" placeholder="e.g. 2010" value="<?php echo isset($_GET['year']) ? h($_GET['year']) : ''; ?>">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Min Rating</label>
                <input type="number" name="min_rating" step="0.1" placeholder="e.g. 8.0" value="<?php echo isset($_GET['min_rating']) ? h($_GET['min_rating']) : ''; ?>">
            </div>
        </div>
        
        <button type="submit" class="btn">Search</button>
        <a href="search.php" class="btn btn-secondary">Reset</a>
    </form>
</div>

<?php if ($search_performed): ?>
    <h3>Results</h3>
    <div class="movie-grid">
        <?php if(count($results) > 0): ?>
            <?php foreach ($results as $movie): ?>
                <div class="movie-card">
                    <?php if ($movie['poster_image']): ?>
                        <img src="assets/uploads/<?php echo h($movie['poster_image']); ?>" alt="<?php echo h($movie['title']); ?>">
                    <?php else: ?>
                        <div style="height: 300px; background: #eee; display: flex; align-items: center; justify-content: center;">No Image</div>
                    <?php endif; ?>
                    
                    <div class="movie-info">
                        <h3><?php echo h($movie['title']); ?> (<?php echo h($movie['release_year']); ?>)</h3>
                        <p><strong>Genre:</strong> <?php echo h($movie['genre_name']); ?></p>
                        <p class="mb-2"><span class="rating">★ <?php echo h($movie['rating']); ?></span></p>
                        <a href="movie_edit.php?id=<?php echo $movie['id']; ?>" class="btn btn-secondary">Edit</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No results found for your criteria.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
