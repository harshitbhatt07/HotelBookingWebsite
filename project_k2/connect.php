<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hotel_booking";

// DB connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$checkinDate = $_POST['checkinDate'];
$checkoutDate = $_POST['checkoutDate'];
$guests = $_POST['guests'];
$bed = $_POST['bed'];
$specialRequests = $_POST['specialRequests'];

// Insert data
$sql = "INSERT INTO reservations (checkinDate, checkoutDate, guests, bed, specialRequests)
        VALUES ('$checkinDate', '$checkoutDate', '$guests', '$bed', '$specialRequests')";

// Success check + Redirect
if ($conn->query($sql) === TRUE) {
    header("Location: booking_confirm.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
