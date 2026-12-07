
<?php
include 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $stmt = $conn->prepare(
        "UPDATE students
         SET status = IF(status = 0, 1, 0)
         WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
