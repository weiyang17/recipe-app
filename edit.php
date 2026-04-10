<?php
include 'db.php';
include 'upload.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid recipe ID.");
}

$id = (int) $_GET['id'];
$message = "";

$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();
$stmt->close();

if (!$recipe) {
    die("Recipe not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $imageUrl = $recipe['image_url'];

    $newImage = uploadImage($_FILES['image']);
    if ($newImage) {
        if (!empty($recipe['image_url']) && file_exists($recipe['image_url'])) {
            unlink($recipe['image_url']);
        }
        $imageUrl = $newImage;
    }

    if (!empty($name) && !empty($ingredients) && !empty($instructions)) {
        $stmt = $conn->prepare("UPDATE recipes SET name = ?, ingredients = ?, instructions = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $ingredients, $instructions, $imageUrl, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Failed to update recipe.";
        }

        $stmt->close();
    } else {
        $message = "Please fill in all required fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Edit Recipe</h1>

        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Recipe Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($recipe['name']); ?>" required>

            <label>Ingredients</label>
            <textarea name="ingredients" rows="6" required><?php echo htmlspecialchars($recipe['ingredients']); ?></textarea>

            <label>Instructions</label>
            <textarea name="instructions" rows="8" required><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>

            <label>Replace Image</label>
            <input type="file" name="image" accept="image/*">

            <?php if (!empty($recipe['image_url']) && file_exists($recipe['image_url'])): ?>
                <div class="preview">
                    <img src="<?php echo htmlspecialchars($recipe['image_url']); ?>" alt="Current Image">
                </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn">Update Recipe</button>
                <a href="index.php" class="btn secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>