
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $age = $_POST['age'];

    $stmt = $conn->prepare(
        "INSERT INTO students (name, age) VALUES (?, ?)"
    );

    $stmt->bind_param("si", $name, $age);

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
