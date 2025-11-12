<?php include('db_connect.php'); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['recipe_title']);
    $author = mysqli_real_escape_string($conn, $_POST['author_name']);
    $ingredients = mysqli_real_escape_string($conn, $_POST['ingredients']);
    $instructions = mysqli_real_escape_string($conn, $_POST['instructions']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $youtube_url = mysqli_real_escape_string($conn, $_POST['youtube_url']);

    $image = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $image = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    // Insert into database (include image + YouTube)
    $sql = "INSERT INTO recipes (recipe_title, author_name, ingredients, instructions, category, image, youtube_url)
            VALUES ('$title', '$author', '$ingredients', '$instructions', '$category', '$image', '$youtube_url')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Recipe added successfully!'); window.location='index.php';</script>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | Add Recipe</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #fffaf3;
      color: #333;
      line-height: 1.6;
    }

    /* Navbar */
    nav {
      background: linear-gradient(90deg, #e67e22, #f39c12);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    nav .logo {
      color: white;
      font-size: 22px;
      font-weight: bold;
    }

    .logo img {
      height: 70px;   /* Adjust logo height here */
      width: auto;    /* Keeps proportions */
      display: block; /* Avoids spacing issues */
      cursor: pointer;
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

    /* Form Container */
    .container {
      max-width: 700px;
      margin: 50px auto;
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      animation: fadeIn 1s ease-in-out;
    }

    h2 {
      color: #e67e22;
      text-align: center;
      margin-bottom: 25px;
    }

    label {
      font-weight: bold;
      color: #555;
      display: block;
      margin-bottom: 8px;
    }

    input[type="text"],
    input[type="url"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
      font-size: 15px;
      transition: border 0.3s;
    }

    input:focus,
    textarea:focus {
      border: 1px solid #e67e22;
      outline: none;
    }

    textarea {
      height: 120px;
      resize: none;
    }

    button {
      background: #e67e22;
      color: white;
      font-size: 16px;
      font-weight: bold;
      padding: 12px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      transition: background 0.3s;
    }

    button:hover {
      background: #cf6d17;
    }

    /* Back button */
    .back-btn {
      display: inline-block;
      margin-top: 20px;
      background: #7f8c8d;
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      border-radius: 6px;
      font-weight: bold;
      text-align: center;
    }

    .back-btn:hover {
      background: #636e72;
    }

    footer {
      text-align: center;
      background: #e67e22;
      color: white;
      padding: 15px;
      font-size: 14px;
      margin-top: 50px;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav>
  <div class="logo">
    <a href="index.php">
   <img src="logo.jpg" alt="Restaurant Logo" class="logo">

  </div>
  <div>
    <a href="index.php">Home</a>
    <a href="faqs.php">FAQs</a>
    <a href="about.php">About Us</a>
    <a href="add_recipe.php">Add Recipe</a>
  </div>
</nav>

<!-- Form -->
<div class="container">
  <h2>➕ Add New Recipe</h2>
  <form method="post" enctype="multipart/form-data">

    <label>Recipe Title:</label>
    <input type="text" name="recipe_title" placeholder="Enter recipe name..." required>

    <label>Image:</label>
    <input type="file" name="image" accept="image/*">

    <label>Author Name:</label>
    <input type="text" name="author_name" placeholder="Your name..." required>

    <label>Ingredients:</label>
    <textarea name="ingredients" placeholder="List ingredients..." required></textarea>

    <label>Instructions:</label>
    <textarea name="instructions" placeholder="Step-by-step instructions..." required></textarea>

    <label>Category:</label>
    <input type="text" name="category" placeholder="e.g. Dessert, Main Course...">
 <label for="youtube_url" class="form-label">YouTube Video URL (optional)</label>
  <input type="text" class="form-control" id="youtube_url" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." />

    <button type="submit">💾 Save Recipe</button>

  </form>

  <a href="index.php" class="back-btn">⬅ Back to Home</a>
</div>

<!-- Footer -->
<footer>
  &copy; <?php echo date("Y"); ?> Recipe Sharing | Built with ❤️ by Students
</footer>

</body>
</html>
