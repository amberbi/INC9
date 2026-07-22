<?php
require_once "db.php";

$message = "";

if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $emp_name = $_POST['emp_name'];
    $job_name = $_POST['job_name'];
    $salary   = $_POST['salary'];

    $stmt = $conn->prepare("INSERT INTO employees (emp_name, job_name, salary) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $emp_name, $job_name, $salary);

    if ($stmt->execute()) {
        $message = "Employee created successfully with ID: " . $stmt->insert_id;
    } else {
        $message = "Error creating record: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $emp_id   = $_POST['emp_id'];
    $job_name = $_POST['job_name'];
    $salary   = $_POST['salary'];

    $stmt = $conn->prepare("UPDATE employees SET job_name = ?, salary = ? WHERE emp_id = ?");
    $stmt->bind_param("sdi", $job_name, $salary, $emp_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows === 1) {
            $message = "Employee ID " . htmlspecialchars($emp_id) . " updated successfully.";
        } else {
            $message = "No record updated. Please verify Employee ID.";
        }
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

if (isset($_GET['delete_id'])) {
    $emp_id = $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = ?");
    $stmt->bind_param("i", $emp_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows === 1) {
            $message = "Employee ID " . htmlspecialchars($emp_id) . " deleted successfully.";
        } else {
            $message = "No record deleted. Verify Employee ID.";
        }
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

$result = $conn->query("SELECT * FROM employees ORDER BY emp_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inclass-09 Employee Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Employee Management Hub</h1>

    <?php if (!empty($message)): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- FORM 1: CREATE -->
    <h2>Add New Employee</h2>
    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="create">
        <div>
            <label>Name:</label>
            <input type="text" name="emp_name" required>
        </div>
        <div>
            <label>Job Title:</label>
            <input type="text" name="job_name" required>
        </div>
        <div>
            <label>Salary:</label>
            <input type="number" step="0.01" name="salary" required>
        </div>
        <button type="submit">Add Employee</button>
    </form>

    <!-- FORM 2: UPDATE -->
    <h2>Update Employee Salary / Title</h2>
    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="update">
        <div>
            <label>Employee ID:</label>
            <input type="number" name="emp_id" required>
        </div>
        <div>
            <label>New Job Title:</label>
            <input type="text" name="job_name" required>
        </div>
        <div>
            <label>New Salary:</label>
            <input type="number" step="0.01" name="salary" required>
        </div>
        <button type="submit">Update Employee</button>
    </form>

    <!-- TABLE: READ -->
    <h2>Employee Records</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Job Title</th>
                <th>Salary</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['emp_id']); ?></td>
                        <td><?php echo htmlspecialchars($row['emp_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['job_name']); ?></td>
                        <td>$<?php echo htmlspecialchars(number_format($row['salary'], 2)); ?></td>
                        <td>
                            <a href="index.php?delete_id=<?php echo $row['emp_id']; ?>" 
                               onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No employees found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>