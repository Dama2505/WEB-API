<?php
include('../db_connect.php');

if (isset($_POST['recipe_id'])) {
    $id = intval($_POST['recipe_id']);
    $sql = "UPDATE recipes SET likes = likes + 1 WHERE recipe_id = $id";
    if ($conn->query($sql) === TRUE) {
        $res = $conn->query("SELECT likes FROM recipes WHERE recipe_id = $id");
        $row = $res->fetch_assoc();
        echo $row['likes']; // Return new likes count
    } else {
        echo "error";
    }
}
?>
