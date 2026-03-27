<?php
include 'connect.php';

$name = $_POST['name'];
$email = $_POST['email'];
$institution = $_POST['institution'];
$idea_title = $_POST['idea_title'];
$idea_description = $_POST['idea_description'];

$sql = "INSERT INTO applicants (full_name, email, institution, idea_title, idea_description)
VALUES ('$name', '$email', '$institution', '$idea_title', '$idea_description')";

if ($conn->query($sql) === TRUE) {
    echo "Application submitted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>