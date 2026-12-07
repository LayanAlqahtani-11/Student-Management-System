
<?php
include 'db.php';

// Update Student
if (isset($_POST['update'])) {

    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $age = (int) $_POST['age'];
    $status = (int) $_POST['status'];

    $stmt = $conn->prepare(
        "UPDATE students SET name=?, age=?, status=? WHERE id=?"
    );

    $stmt->bind_param("siii", $name, $age, $status, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// Delete Student
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM students WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// Toggle Status
if (isset($_GET['toggle'])) {

    $id = (int) $_GET['toggle'];

    $stmt = $conn->prepare(
        "UPDATE students SET status = IF(status=0,1,0) WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// Get Students
$result = $conn->query("SELECT * FROM students");

// Get Student for Editing
$student = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM students WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editResult = $stmt->get_result();
    $student = $editResult->fetch_assoc();

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Students Management System</title>
</head>

<body>

<h1>Students Management System</h1>

<h2>Students List</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>

    <td><?php echo htmlspecialchars($row['name']); ?></td>

    <td><?php echo $row['age']; ?></td>

    <td><?php echo $row['status']; ?></td>

    <td>
        <a href="?edit=<?php echo $row['id']; ?>">Edit</a> |

        <a href="?toggle=<?php echo $row['id']; ?>">Toggle</a> |

        <a href="?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure?')">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

<hr>

<h2>Add New Student</h2>

<form method="POST" action="add.php">

    Name:
    <input type="text" name="name" required>

    <br><br>

    Age:
    <input type="number" name="age" min="1" required>

    <br><br>

    <button type="submit">Add Student</button>

</form>

<?php if ($student) { ?>

<hr>

<h2>Edit Student</h2>

<form method="POST" action="index.php">

    <input type="hidden" name="id"
           value="<?php echo $student['id']; ?>">

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($student['name']); ?>"
           required>

    <br><br>

    Age:
    <input type="number" name="age"
           value="<?php echo $student['age']; ?>"
           min="1" required>

    <br><br>

    Status:

    <select name="status">
        <option value="0"
            <?php echo $student['status'] == 0 ? 'selected' : ''; ?>>
            0
        </option>

        <option value="1"
            <?php echo $student['status'] == 1 ? 'selected' : ''; ?>>
            1
        </option>
    </select>

    <br><br>

    <button type="submit" name="update">
        Update Student
    </button>

</form>

<?php } ?>

</body>
</html>

<?php
$conn->close();
?>

