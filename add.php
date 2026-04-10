<?php
include 'db.php';
include 'upload.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    $imageUrl = uploadImage($_FILES['image']);

    if (!empty($name) && !empty($ingredients) && !empty($instructions)) {
        $stmt = $conn->prepare("INSERT INTO recipes (name, ingredients, instructions, image_url) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $ingredients, $instructions, $imageUrl);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Failed to add recipe.";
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
    <title>Add Recipe</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Add Recipe</h1>

        <?php if (!empty($message)): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Recipe Name</label>
            <input type="text" name="name" required>

            <label>Ingredients</label>
            <textarea name="ingredients" rows="6" required></textarea>

            <label>Instructions</label>
            <textarea name="instructions" rows="8" required></textarea>

            <label>Recipe Image</label>
            <input type="file" name="image" accept="image/*">

            <div class="form-actions">
                <button type="submit" class="btn">Save Recipe</button>
                <a href="index.php" class="btn secondary">Back</a>
            </div>
        </form>
    </div>
</body>
</html>