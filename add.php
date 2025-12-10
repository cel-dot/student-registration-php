<?php include 'db.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $students_ID = $_POST['students_ID_gilua'];
    $full_name = $_POST['full_name_gilua'];
    $birthdate = $_POST['birthdate_gilua'];
    $age = $_POST['age_gilua'];
    $gender = $_POST['gender_gilua'];
    $email = $_POST['email_gilua'];
    $course = $_POST['course_gilua'];
    $year_level = $_POST['year_level_gilua'];
    $address = $_POST['address_gilua'];
    $contact_number = $_POST['contact_number_gilua'];

    $sql = "INSERT INTO students_gilua 
        (students_ID_gilua, full_name_gilua, birthdate_gilua, age_gilua, gender_gilua, 
         email_gilua, course_gilua, year_level_gilua, address_gilua, contact_number_gilua)
        VALUES 
        ('$students_ID', '$full_name', '$birthdate', '$age', '$gender', '$email', '$course', 
        '$year_level', '$address', '$contact_number')";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2>Add Student</h2>
    <form method="POST">
        <input type="text" name="students_ID_gilua" placeholder="Student ID" required>
        <input type="text" name="full_name_gilua" placeholder="Full Name" required>
        <input type="date" name="birthdate_gilua" required>
        <input type="number" name="age_gilua" placeholder="Age" required min="1" max="150">

        <select name="gender_gilua" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <input type="email" name="email_gilua" placeholder="Email" required>
        <input type="text" name="course_gilua" placeholder="Course" required>

        <select name="year_level_gilua" required>
            <option value="">Select Year Level</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
        </select>

        <input type="text" name="address_gilua" placeholder="Address" required>
        <input type="text" name="contact_number_gilua" placeholder="Contact Number" required>

        <button type="submit" name="submit">Save</button>
        <a href="index.php" class="btn cancel">Cancel</a>
    </form>
</div>
</body>
</html>
