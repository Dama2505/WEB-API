<?php
include 'common.php';

// Example: get recipe by ID
$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo "<h2>" . htmlspecialchars($row['recipe_title']) . "</h2>";
    echo "<p><b>By:</b> " . htmlspecialchars($row['author_name']) . "</p>";
    echo "<p><b>Ingredients:</b> <br>" . nl2br(htmlspecialchars($row['ingredients'])) . "</p>";
    echo "<p><b>Instructions:</b> <br>" . nl2br(htmlspecialchars($row['instructions'])) . "</p>";
    echo "<p><b>Category:</b> " . htmlspecialchars($row['category']) . "</p>";

    // ✅ Display the uploaded image (if exists)
    if (!empty($row['image'])) {
        echo '<img src="uploads/' . htmlspecialchars($row['image']) . '" alt="Recipe Image" width="400"><br><br>';
    }

    // ✅ Display YouTube video (if exists)
    if (!empty($row['youtube_url'])) {
        echo '<iframe width="560" height="315" src="' .
             str_replace("watch?v=", "embed/", htmlspecialchars($row['youtube_url'])) .
             '" frameborder="0" allowfullscreen></iframe>';
    }

} else {
    echo "❌ Recipe not found.";
}

$stmt->close();
$conn->close();
?>
