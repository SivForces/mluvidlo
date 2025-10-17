<?php
require_once 'include/dbConnection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete the word from the database
    $query = "DELETE FROM words WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Redirect to a success page or back to the form
    header("Location: success.php");
    exit();
} else {
    // Redirect to an error page if no ID is provided
    header("Location: error.php");
    exit();
}
?>
