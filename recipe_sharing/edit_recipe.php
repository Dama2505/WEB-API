<?php
include 'db_connect.php';

// Get the recipe ID from the URL
if (!isset($_GET['id'])) {
    die("Recipe ID not provided.");
}

$recipe_id = intval($_GET['id']);

// Fetch recipe details
$stmt = $conn->prepare("SELECT * FROM recipes WHERE recipe_id = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Recipe not found.");
}

$row = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Recipe</title>
<style>
    body { font-family: Arial; background-color: #fafafa; padding: 40px; }
    form { background: #fff; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    label { display: block; margin-top: 10px; }
    input, textarea, select { width: 100%; padding: 10px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
    button { background-color: #e67e22; color: #fff; border: none; padding: 10px 15px; margin-top: 15px; border-radius: 5px; cursor: pointer; }
    button:hover { background-color: #cf711f; }
</style>
</head>
<body>

<h2>Edit Recipe</h2>
<form action="api/update_recipe.php" method="POST">
    <input type="hidden" name="recipe_id" value="<?php echo $row['recipe_id']; ?>">

    <label>Recipe Title</label>
    <input type="text" name="recipe_title" value="<?php echo htmlspecialchars($row['recipe_title']); ?>" required>

    <label>Author Name</label>
    <input type="text" name="author_name" value="<?php echo htmlspecialchars($row['author_name']); ?>" required>

    <label>Ingredients</label>
    <textarea name="ingredients" rows="4" required><?php echo htmlspecialchars($row['ingredients']); ?></textarea>

    <label>Instructions</label>
    <textarea name="instructions" rows="4" required><?php echo htmlspecialchars($row['instructions']); ?></textarea>

    <label>Category</label>
    <input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>">

    <button type="submit">💾 Save Changes</button>
</form>

</body>
</html>
