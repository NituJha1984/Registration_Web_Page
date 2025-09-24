<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    //$address = $_POST['address'];
    $department = $_POST['department'];

    $sql = "INSERT INTO employees (name, email, phone,  department)
            VALUES ('$name', '$email', '$phone',  '$department')";

    if ($conn->query($sql) === TRUE) {
        echo "New employee registered successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>