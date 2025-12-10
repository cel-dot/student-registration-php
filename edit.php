<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students_gilua WHERE students_ID_gilua='$id'");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Student</h2>

<form method="POST">

    <input type="text" name="full_name_gilua" value="<?= $row['full_name_gilua']; ?>" required>
    <input type="date" name="birthdate_gilua" value="<?= $row['birthdate_gilua']; ?>" required>
    <input type="text" name="age_gilua" value="<?= $row['age_gilua']; ?>" required>

    <select name="gender_gilua" required>
        <option value="Male" <?= $row['gender_gilua']=='Male'?'selected':''; ?>>Male</option>
        <option value="Female" <?= $row['gender_gilua']=='Female'?'selected':''; ?>>Female</option>
        <option value="Other" <?= $row['gender_gilua']=='Other'?'selected':''; ?>>Other</option>
    </select>

    <input type="email" name="email_gilua" value="<?= $row['email_gilua']; ?>" required>
    <input type="text" name="course_gilua" value="<?= $row['course_gilua']; ?>" required>

    <select name="year_level_gilua" required>
        <option value="1st Year" <?= $row['year_level_gilua']=='1st Year'?'selected':''; ?>>1st Year</option>
        <option value="2nd Year" <?= $row['year_level_gilua']=='2nd Year'?'selected':''; ?>>2nd Year</option>
        <option value="3rd Year" <?= $row['year_level_gilua']=='3rd Year'?'selected':''; ?>>3rd Year</option>
        <option value="4th Year" <?= $row['year_level_gilua']=='4th Year'?'selected':''; ?>>4th Year</option>
    </select>

    <input type="text" name="address_gilua" value="<?= $row['address_gilua']; ?>" required>
    <input type="text" name="contact_number_gilua" value="<?= $row['contact_number_gilua']; ?>" required>

    <button type="submit" name="update">Update</button>
</form>

<a href="index.php">Back</a>

<?php
if (isset($_POST['update'])) {

    $full_name = $_POST['full_name_gilua'];
    $birthdate = $_POST['birthdate_gilua'];
    $age = $_POST['age_gilua'];
    $gender = $_POST['gender_gilua'];
    $email = $_POST['email_gilua'];
    $course = $_POST['course_gilua'];
    $year_level = $_POST['year_level_gilua'];
    $address = $_POST['address_gilua'];
    $contact_number = $_POST['contact_number_gilua'];

    $sql = "UPDATE students_gilua SET
        full_name_gilua='$full_name',
        birthdate_gilua='$birthdate',
        age_gilua='$age',
        gender_gilua='$gender',
        email_gilua='$email',
        course_gilua='$course',
        year_level_gilua='$year_level',
        address_gilua='$address',
        contact_number_gilua='$contact_number'
        WHERE students_ID_gilua='$id'";

    $conn->query($sql);
    header("Location: index.php");
}
?>
</body>
</html>
