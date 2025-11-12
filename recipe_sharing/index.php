<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | Home</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #fffaf3;
      color: #333;
      line-height: 1.6;
      transition: background 0.3s, color 0.3s;
    }

    /* Navigation */
    nav {
      background: linear-gradient(90deg, #e67e22, #f39c12);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      flex-wrap: wrap;
      .logo img {
  /* Adjust these values to fit your nav bar */
  height: 70px; /* Set a specific height */
  width: auto;  /* Maintain the aspect ratio */
  display: block; /* Ensures it behaves nicely in the layout */
}
    }

    nav .logo {
      font-weight: bold;
      color: white;
      font-size: 22px;
      letter-spacing: 1px;
    }

    nav a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #ffeaa7;
    }

    /* 🌙 Dark Mode Button */
    .dark-toggle {
      background: transparent;
      border: 2px solid white;
      color: white;
      border-radius: 20px;
      padding: 5px 10px;
      font-size: 14px;
      cursor: pointer;
      margin-left: 15px;
      transition: background 0.3s, color 0.3s;
    }

    .dark-toggle:hover {
      background: white;
      color: #e67e22;
    }

    /* Hero Section */
    .hero {
      background: url('https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      color: white;
      text-align: center;
      position: relative;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.4);
    }

    .hero h1, .hero p {
      position: relative;
      z-index: 1;
    }

    .hero h1 {
      font-size: 50px;
      margin-bottom: 10px;
    }

    .hero p {
      font-size: 20px;
    }

    /* Container */
    .container {
      max-width: 1100px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h1.section-title {
      color: #e67e22;
      margin-bottom: 20px;
      text-align: center;
      font-size: 28px;
    }

    /* Recipe Cards */
    .recipe-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }

    .card {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform 0.2s, background 0.3s, color 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    img.recipe-img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .btn {
      display: inline-block;
      margin-top: 8px;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 6px;
      font-size: 14px;
      transition: 0.3s;
    }

    .btn-primary { background: #3498db; color: white; }
    .btn-warning { background: #f39c12; color: white; }
    .btn-danger { background: #e74c3c; color: white; }

    .btn:hover { opacity: 0.8; }

    /* ❤️ Like Button */
    .like-box { margin-top: 10px; }
    .like-btn {
      background: #fff;
      border: 2px solid #e67e22;
      color: #e67e22;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .like-btn:hover {
      background: #e67e22;
      color: white;
    }
    .like-btn.liked {
      background: #e67e22;
      color: white;
      pointer-events: none;
    }

    /* YouTube Section */
    .video-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .video-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 15px;
      text-align: center;
      transition: background 0.3s, color 0.3s;
    }

    iframe {
      border-radius: 10px;
      width: 100%;
      height: 180px;
    }

    footer {
      text-align: center;
      background: #e67e22;
      color: white;
      padding: 15px;
      font-size: 14px;
      margin-top: 40px;
    }

    /* 🌙 Dark Mode Theme */
    body.dark { background: #1e1e1e; color: #f1f1f1; }
    body.dark nav { background: linear-gradient(90deg, #3b3b3b, #555); }
    body.dark .card { background: #2c2c2c; color: #f1f1f1; }
    body.dark .video-card { background: #2c2c2c; color: #f1f1f1; }
    body.dark a { color: #f1f1f1; }
  </style>
</head>
<body>

<!-- Navigation -->
<nav>
  <div class="logo">
    <a href="index.php">
   <img src="logo.jpg" alt="Restaurant Logo" class="logo">

  </div>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="faqs.php">FAQs</a>
    <a href="about.php">About Us</a>
    <a href="add_recipe.php">Add Recipe</a>
    <button id="darkModeToggle" class="dark-toggle">🌙 Dark Mode</button>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <h1>Welcome to Recipe Sharing</h1>
  <p>Discover, create, and share your favorite recipes today!</p>
</section>

<!-- Recipe Section -->
<div class="container">
  <h1 class="section-title">🍲 Latest Recipes</h1>
  <div class="recipe-grid">
    <?php
    $sql = "SELECT * FROM recipes ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h2>" . htmlspecialchars($row['recipe_title']) . "</h2>";

        if (!empty($row['image'])) {
          echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='Recipe Image' class='recipe-img'>";
        } else {
          echo "<p><i>No image available</i></p>";
        }

        echo "<p><b>Category:</b> " . htmlspecialchars($row['category']) . "</p>";
        echo "<a href='view_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-primary'>👀 View</a> ";
        echo "<a href='edit_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-warning'>✏️ Edit</a> ";
        echo "<a href='api/delete_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this recipe?\");'>🗑️ Delete</a>";

        // ❤️ Like Button
        echo "<div class='like-box'>";
        echo "<button class='like-btn' data-id='" . $row['recipe_id'] . "'>❤️ Like</button> ";
        echo "<span id='like-count-" . $row['recipe_id'] . "'>" . $row['likes'] . " likes</span>";
        echo "</div>";

        echo "</div>";
      }
    } else {
      echo "<p>No recipes yet. Be the first to <a href='add_recipe.php'>add one!</a></p>";
    }
    ?>
  </div>
</div>
<!-- Most Liked Recipes Section -->
<div class="container">
  <h1 class="section-title">🔥 Most Liked Recipes</h1>
  <div class="recipe-grid">
    <?php
    // Select recipes with at least 1 like, ordered by likes descending
    $popular = $conn->query("SELECT * FROM recipes WHERE likes > 0 ORDER BY likes DESC LIMIT 4");
    if ($popular->num_rows > 0) {
        while ($row = $popular->fetch_assoc()) {
            echo "<div class='card'>";
            echo "<h2>" . htmlspecialchars($row['recipe_title']) . "</h2>";

            if (!empty($row['image'])) {
                echo "<img src='uploads/" . htmlspecialchars($row['image']) . "' alt='Recipe Image' class='recipe-img'>";
            } else {
                echo "<p><i>No image available</i></p>";
            }

            echo "<p><b>Category:</b> " . htmlspecialchars($row['category']) . "</p>";
            echo "<p><b>❤️ Likes:</b> <span id='like-count-" . $row['recipe_id'] . "'>" . $row['likes'] . "</span></p>";
            echo "<a href='view_recipe.php?id=" . $row['recipe_id'] . "' class='btn btn-primary'>👀 View Recipe</a>";

            // Like button
            echo "<div class='like-box'>";
            echo "<button class='like-btn' data-id='" . $row['recipe_id'] . "'>❤️ Like</button>";
            echo "</div>";

            echo "</div>";
        }
    } else {
        echo "<p>No liked recipes yet. Be the first to like your favorite recipes!</p>";
    }
    ?>
  </div>
</div>

<!-- YouTube API Section -->
<div class="container">
  <h1 class="section-title">🎥 YouTube Cooking Tutorials</h1>
  <div class="video-container">
    <?php
    $apiKey = "AIzaSyCiJWjxeS-FdC3jQStyR_QAzgp0QFmOB0M";
    $channelId = "UCVbA86KX-xaa2v9mSIfPcuQ";
    $maxResults = 4;

    $apiUrl = "https://www.googleapis.com/youtube/v3/search?order=date&part=snippet&type=video&channelId={$channelId}&maxResults={$maxResults}&key={$apiKey}";
    $response = file_get_contents($apiUrl);
    $videos = json_decode($response, true);

    if (!empty($videos['items'])) {
      foreach ($videos['items'] as $video) {
        $videoId = $video['id']['videoId'];
        $title = htmlspecialchars($video['snippet']['title']);
        echo "<div class='video-card'>";
        echo "<iframe src='https://www.youtube.com/embed/{$videoId}' allowfullscreen></iframe>";
        echo "<p><b>$title</b></p>";
        echo "</div>";
      }
    } else {
      echo "<p>No videos found or API error.</p>";
    }
    ?>
  </div>
</div>

<!-- Footer -->
<footer>
  &copy; <?php echo date("Y"); ?> Cook Together, Share Forever. | From Your Heart to the Plate ❤️ 
</footer>

<!-- 🌙 Dark Mode Script -->
<script>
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

// ❤️ Like system
document.querySelectorAll('.like-btn').forEach(button => {
  const recipeId = button.getAttribute('data-id');
  if (localStorage.getItem('liked_' + recipeId)) {
    button.classList.add('liked');
    button.textContent = "❤️ Liked";
  }

  button.addEventListener('click', function() {
    if (localStorage.getItem('liked_' + recipeId)) return;

    fetch('api/like_recipe.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'recipe_id=' + recipeId
    })
    .then(response => response.text())
    .then(data => {
      if (data !== 'error') {
        document.getElementById('like-count-' + recipeId).textContent = data + " likes";
        button.classList.add('liked');
        button.textContent = "❤️ Liked";
        localStorage.setItem('liked_' + recipeId, true);

        // ✅ Optional: refresh Most Liked Recipes section
        setTimeout(() => { location.reload(); }, 500); 
      }
    });
  });
});

</script>

</body>
</html>
