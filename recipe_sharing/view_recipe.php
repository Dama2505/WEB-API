<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Recipe</title>
  <style>
    body { font-family: Arial; background: #fafafa; margin: 0; transition: background 0.3s, color 0.3s; }
    .container { padding: 40px; max-width: 800px; margin: auto; }
    .card { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); transition: background 0.3s, color 0.3s; }
    h1 { color: #e67e22; }
    img { width: 100%; border-radius: 10px; margin-top: 15px; }
    .btn { text-decoration: none; padding: 10px 15px; border-radius: 5px; font-weight: bold; margin-right: 10px; }
    .btn-primary { background: #3498db; color: white; }
    .btn-warning { background: #f39c12; color: white; }
    .btn-danger { background: #e74c3c; color: white; }
    .btn-back { background: #7f8c8d; color: white; }
    .comment-box { background: #f8f8f8; padding: 15px; border-radius: 8px; margin-top: 25px; }
    .top-buttons { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .print-btn { background: #e67e22; color: white; border: none; padding: 8px 14px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    .print-btn:hover { background: #cf6d17; }
    .dark-toggle { background: transparent; border: 2px solid #e67e22; color: #e67e22; border-radius: 20px; padding: 5px 12px; font-weight: bold; cursor: pointer; transition: background 0.3s, color 0.3s; }
    .dark-toggle:hover { background: #e67e22; color: white; }
    body.dark { background: #1e1e1e; color: #f1f1f1; }
    body.dark .card { background: #2c2c2c; color: #f1f1f1; }
    body.dark .comment-box { background: #333; }
    body.dark .btn-back { background: #555; }
    body.dark .btn-warning { background: #f39c12; }
    body.dark .btn-danger { background: #e74c3c; }
    body.dark .btn-primary { background: #3498db; }
    @media print {
      .print-btn, .dark-toggle { display: none !important; }
      body { background: white; color: black; }
      .card { box-shadow: none; border: none; }
    }
  </style>
</head>
<body>

<div class="container">

  <div class="top-buttons">
    <button onclick="printRecipe()" class="print-btn">🖨️ Print Recipe</button>
    <button id="darkModeToggle" class="dark-toggle">🌙 Dark Mode</button>
  </div>

<?php
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM recipes WHERE recipe_id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<div class='card'>";
        echo "<h1>" . htmlspecialchars($row['recipe_title']) . "</h1>";

        // Image
        if (!empty($row['image'])) {
            echo "<img src='" . htmlspecialchars($row['image']) . "' alt='Recipe Image'>";
        }

        // Category
        echo "<p><b>Category:</b> " . htmlspecialchars($row['category']) . "</p>";

        // Ingredients
        echo "<h3>Ingredients</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row['ingredients'])) . "</p>";

        // Instructions
        echo "<h3>Instructions</h3>";
        echo "<p>" . nl2br(htmlspecialchars($row['instructions'])) . "</p>";

        // YouTube video
        if (!empty($row['youtube_url'])) {
            $videoUrl = htmlspecialchars($row['youtube_url']);
            if (strpos($videoUrl, 'watch?v=') !== false) {
                $embedUrl = str_replace('watch?v=', 'embed/', $videoUrl);
            } elseif (strpos($videoUrl, 'youtu.be/') !== false) {
                $embedUrl = str_replace('youtu.be/', 'youtube.com/embed/', $videoUrl);
            } else {
                $embedUrl = $videoUrl;
            }
            echo "<h3>🎥 Video Tutorial</h3>";
            echo '<iframe width="560" height="315" src="' . $embedUrl . '" frameborder="0" allowfullscreen></iframe>';
        }

        // Action buttons
        echo "<div style='margin-top: 20px;'>";
        echo "<a href='edit_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-warning'>✏️ Edit</a>";
        echo "<a href='api/delete_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this recipe?\");'>🗑️ Delete</a>";
        echo "<a href='index.php' class='btn btn-back'>⬅ Back to Home</a>";
        echo "</div>";

        // Comments
        echo "<div class='comment-box'>";
        echo "<h3>💬 Comments</h3>";

      // Comments
$recipe_title = mysqli_real_escape_string($conn, $row['recipe_title']);
$comments = $conn->query("SELECT * FROM comments WHERE recipe_title='$recipe_title'");

if (!$comments) {
    echo "<p>SQL Error: " . $conn->error . "</p>";
} elseif ($comments->num_rows > 0) {
    while ($c = $comments->fetch_assoc()) {
        echo "<p><b>" . htmlspecialchars($c['guest_name']) . ":</b> " . htmlspecialchars($c['comment_text']) . "</p>";
    }
} else {
    echo "<p>No comments yet. Be the first to share your thoughts!</p>";
}

        echo "<a href='add_comment.php?recipe_id=" . $row['recipe_id'] . "' class='btn btn-primary'>➕ Add Comment</a>";
        echo "</div>"; // comment box
        echo "</div>"; // card
    } else {
        echo "<p>Recipe not found.</p>";
    }
} else {
    echo "<p>Invalid request.</p>";
}
?>

</div>

<script>
function printRecipe() {
    window.print();
}

const toggle = document.getElementById("darkModeToggle");
const body = document.body;

if (localStorage.getItem("darkMode") === "true") {
    body.classList.add("dark");
    toggle.textContent = "☀️ Light Mode";
}

toggle.addEventListener("click", () => {
    body.classList.toggle("dark");
    const isDark = body.classList.contains("dark");
    toggle.textContent = isDark ? "☀️ Light Mode" : "🌙 Dark Mode";
    localStorage.setItem("darkMode", isDark);
});
</script>

</body>
</html>
