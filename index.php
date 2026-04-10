<?php
include 'db.php';

$result = $conn->query("SELECT * FROM recipes ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe & Cookbook Manager</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>🍳 Recipe & Cookbook Manager</h1>
            <p>Save your favorite recipes in one beautiful place.</p>
            <a class="btn" href="add.php">+ Add New Recipe</a>
        </div>

        <div class="recipe-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <?php if (!empty($row['image_url']) && file_exists($row['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Recipe Image">
                        <?php else: ?>
                            <div class="placeholder">No Image</div>
                        <?php endif; ?>

                        <div class="card-content">
                            <h2><?php echo htmlspecialchars($row['name']); ?></h2>

                            <h3>Ingredients</h3>
                            <p><?php echo nl2br(htmlspecialchars($row['ingredients'])); ?></p>

                            <h3>Instructions</h3>
                            <p><?php echo nl2br(htmlspecialchars($row['instructions'])); ?></p>

                            <div class="card-actions">
                                <a class="edit-btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                                <a class="delete-btn" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this recipe?');">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="empty">No recipes found. Add your first recipe!</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>