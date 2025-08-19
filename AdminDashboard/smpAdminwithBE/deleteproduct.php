<?php
include 'db.php'; // make sure this connects to your DB

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize input

    // delete query
    $sql = "DELETE FROM products WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // success - redirect with message
        header("Location: inventory.php?msg=deleted");
        exit();
    } else {
        // fail - redirect with error
        header("Location: inventory.php?msg=error");
        exit();
    }
} else {
    // no id provided
    header("Location: inventory.php");
    exit();
}
?>
