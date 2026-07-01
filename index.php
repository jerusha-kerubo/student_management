 <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_management_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle form submit - only run if form was posted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['full_name'])) {
  $full_name = $_POST['full_name'];
  $admission_no = $_POST['admission_no'];
  $email = $_POST['email'];
  $course = $_POST['course'];
  
  $sql = "INSERT INTO students (full_name, admission_no, email, course) VALUES ('$full_name', '$admission_no', '$email', '$course')";
  if ($conn->query($sql) === TRUE) {
    echo "<p style='color:green;'>Student added!</p>";
  } else {
    echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
  }
}

// Get all students
$result = $conn->query("SELECT * FROM students");
?>

<h1>Student Management System</h1>

<h3>Add New Student</h3>
<form method="POST">
  Full Name: <input type="text" name="full_name" required><br><br>
  Admission No: <input type="text" name="admission_no" required><br><br>
  Email: <input type="email" name="email" required><br><br>
  Course: <input type="text" name="course" required><br><br>
  <button type="submit">Add Student</button>
</form>

<h3>All Students</h3>
<table border="1" cellpadding="5">
  <tr><th>ID</th><th>Full Name</th><th>Admission No</th><th>Email</th><th>Course</th><th>Added On</th></tr>
  <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['full_name']; ?></td>
      <td><?php echo $row['admission_no']; ?></td>
      <td><?php echo $row['email']; ?></td>
      <td><?php echo $row['course']; ?></td>
      <td><?php echo $row['created_at']; ?></td>
    </tr>
  <?php } ?>
</table>

<?php $conn->close(); ?>