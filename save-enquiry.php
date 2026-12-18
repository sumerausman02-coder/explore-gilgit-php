
<?php

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "explore_gilgit";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Receive form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$travel_date = $_POST['travel_date'] ?? '';
$place = $_POST['place'] ?? '';
$group_size = (int) ($_POST['group_size'] ?? 0);
$message = trim($_POST['message'] ?? '');

// Validate required fields
if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $phone === '' ||
    $travel_date === '' ||
    $place === '' ||
    $group_size < 1
) {
    die("Please complete all required fields correctly.");
}

// Save enquiry
$sql = "INSERT INTO enquiries
(name, email, phone, travel_date, place, group_size, message)
VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssis",
    $name,
    $email,
    $phone,
    $travel_date,
    $place,
    $group_size,
    $message
);
if ($stmt->execute()) {
    header("Location: thank-you.php");
    exit();
} else {
    echo "Error saving enquiry: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>
