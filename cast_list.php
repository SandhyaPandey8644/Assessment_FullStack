<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
include 'includes/header.php';

// Fetch all cast
$stmt = $pdo->query("SELECT * FROM cast_members ORDER BY id DESC");
$cast_members = $stmt->fetchAll();
?>

<div class="flex-between mb-2">
    <h2>Manage Cast</h2>
    <a href="cast_add.php" class="btn">Add New Cast Member</a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Bio</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($cast_members) > 0): ?>
            <?php foreach ($cast_members as $person): ?>
            <tr>
                <td><?php echo h($person['id']); ?></td>
                <td><?php echo h($person['name']); ?></td>
                <td><?php echo h(substr($person['bio'], 0, 50)) . '...'; ?></td>
                <td>
                    <a href="cast_edit.php?id=<?php echo $person['id']; ?>" class="btn btn-secondary">Edit</a>
                    <a href="cast_delete.php?id=<?php echo $person['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No cast members found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
