<?php include('db_connect.php'); ?>

<?php
$title = $_GET['title'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $recipe_title = $_POST['recipe_title'];
    $guest_name = $_POST['guest_name'];
    $guest_email = $_POST['guest_email'];
    $comment_text = $_POST['comment_text'];

    $sql = "INSERT INTO comments (recipe_title, guest_name, guest_email, comment_text)
            VALUES ('$recipe_title', '$guest_name', '$guest_email', '$comment_text')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Comment added!');window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
  <h2>Add Comment for "<?php echo htmlspecialchars($title); ?>"</h2>
  <input type="hidden" name="recipe_title" value="<?php echo htmlspecialchars($title); ?>">
  <label>Your Name:</label><br><input type="text" name="guest_name" required><br>
  <label>Your Email:</label><br><input type="email" name="guest_email"><br>
  <label>Comment:</label><br><textarea name="comment_text" required></textarea><br><br>
  <button type="submit">Post Comment</button>
</form>
