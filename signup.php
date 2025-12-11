<?php
include __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get Form Data
    $name  = $_POST['name'] ?? '';
    $student_id = $_POST['phone'] ?? ''; // Using phone input as student ID
    $email = $_POST['email'] ?? '';
    $pass  = $_POST['password'] ?? '';

    // Required Field Validation
    if (empty($name) || empty($student_id) || empty($email) || empty($pass)) {
        die("All fields are required.");
    }

    // Hash Password
    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    // INSERT using correct column names
    $query = "INSERT INTO users (full_name, student_id, email, password)
              VALUES ('$name', '$student_id', '$email', '$hashed')";

    if (mysqli_query($conn, $query)) {
        echo "Signup successful!";
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }
}
?>
