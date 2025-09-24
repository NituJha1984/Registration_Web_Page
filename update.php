<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM employees WHERE id = $id";
    $result = $conn->query($sql);
    $employee = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
   // $address = $_POST['address'];
    $department = $_POST['department'];

    $sql = "UPDATE employees SET name='$name', email='$email', phone='$phone',  department='$department' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
</head>
<body>
    <h2>Update Employee Details</h2>
    <form action="update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $employee['id']; ?>">

        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo $employee['name']; ?>" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo $employee['email']; ?>" required><br><br>

        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone" value="<?php echo $employee['phone']; ?>"><br><br>

       <!-- <label for="address">Address:</label><br>
        <input type="text" id="address" name="address" value="<?php echo $employee['address']; ?>"><br><br> -->

        <label for="department">Department:</label><br>
        <input type="text" id="department" name="department" value="<?php echo $employee['department']; ?>"><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
