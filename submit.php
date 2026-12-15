<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "student_feedback";

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed : " . $conn->connect_error);
}

// Get Form Data
$student_name = $_POST['student_name'];
$course = $_POST['course'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$feedback_for = $_POST['feedback_for'];

$trainer_name = isset($_POST['trainer_name']) ? $_POST['trainer_name'] : "";
$counselor_name = isset($_POST['counselor_name']) ? $_POST['counselor_name'] : "";
$hr_name = isset($_POST['hr_name']) ? $_POST['hr_name'] : "";

$feedback = $_POST['feedback'];

// Prepared Statement

$stmt = $conn->prepare("INSERT INTO feedback
(student_name,course,email,contact,feedback_for,trainer_name,counselor_name,hr_name,feedback)
VALUES (?,?,?,?,?,?,?,?,?)");

$stmt->bind_param(
"sssssssss",
$student_name,
$course,
$email,
$contact,
$feedback_for,
$trainer_name,
$counselor_name,
$hr_name,
$feedback
);

if($stmt->execute())
{
    echo "<h2 style='color:green;text-align:center;'>Feedback Submitted Successfully.</h2>";
}
else
{
    echo "Error : ".$stmt->error;
}

$stmt->close();
$conn->close();

?>
