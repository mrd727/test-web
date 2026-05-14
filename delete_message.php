<?php
include 'db.php';
session_start();

// Admin Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Message එක Delete කිරීම
    $sql = "DELETE FROM contact_messages WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php"); // ආයේ Admin panel එකට යවන්න
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>