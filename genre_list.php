<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch all genres
$stmt = $pdo->query("SELECT * FROM genres ORDER BY id DESC");
$genres = $stmt->fetchAll();
?>

<div class="flex-between mb-2">
    <h2>Manage Genres</h2>
    <a href="genre_add.php" class="btn">Add New Genre</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($genres) > 0): ?>
            <?php foreach ($genres as $genre): ?>
            <tr>
                <td><?php echo h($genre['id']); ?></td>
                <td><?php echo h($genre['name']); ?></td>
                <td>
                    <a href="genre_edit.php?id=<?php echo $genre['id']; ?>" class="btn btn-secondary">Edit</a>
                    <a href="genre_delete.php?id=<?php echo $genre['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">No genres found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
