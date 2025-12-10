<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Students Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Students List</h2>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <a href="add.php" class="btn">Add New Students</a>

    <form method="GET" style="display: flex; align-items: center; gap: 8px;">
        <input type="text" name="search" placeholder="Search Students..." 
               value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" />
        <button type="submit" class="btn">Search</button>
        <a href="index.php" class="btn" style="background: gray;">Reset</a>
    </form>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Birthdate</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Course</th>
    <th>Course</th>
    <th>Year Level</th>
    <th>Address</th>
    <th>Contact Number</th>
    <th>Actions</th>
</tr>

<?php
$where = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $where = "WHERE full_name_gilua LIKE '%$search%' OR students_ID_gilua LIKE '%$search%' OR course_gilua LIKE '%$search%'";
}

$result = $conn->query("SELECT * FROM students_gilua $where ORDER BY students_ID_gilua DESC");

if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
?>
<tr>
    <td><?= $row['students_ID_gilua']; ?></td>
    <td><?= $row['full_name_gilua']; ?></td>
    <td><?= $row['birthdate_gilua']; ?></td>
    <td><?= $row['age_gilua']; ?></td>
    <td><?= $row['gender_gilua']; ?></td>
    <td><?= $row['course_gilua']; ?></td>
    <td><?= $row['course_gilua']; ?></td>
    <td><?= $row['year_level_gilua']; ?></td>
    <td><?= $row['address_gilua']; ?></td>
    <td><?= $row['contact_number_gilua']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['students_ID_gilua']; ?>">✏️ Edit</a> | 
        <a href="?delete=<?= $row['students_ID_gilua']; ?>" 
           onclick="return confirm('Delete this record?')">🗑 Delete</a>
    </td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="11">No records found.</td></tr>
<?php endif; ?>
</table>

<?php
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students_gilua WHERE students_ID_gilua='$id'");
    header("Location: index.php");
}
?>
</body>
</html>
