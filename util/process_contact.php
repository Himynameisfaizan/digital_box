<?php
// Include database connection
include_once "../config/connect.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = mysqli_real_escape_string($conn, trim($_POST['fname']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject']));
    $message = mysqli_real_escape_string($conn, trim($_POST['message']));
    $created_at = date('Y-m-d H:i:s');
    $status = 'unread'; // default status

    // Basic validation
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }

    // if (empty($subject)) {
    //     $errors[] = "Subject is required.";
    // }

    if (empty($message)) {
        $errors[] = "Message is required.";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $sql = "INSERT INTO inquiries (name, email, phone, subject, message, created_at, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssss", $name, $email, $phone, $subject, $message, $created_at, $status);

            if (mysqli_stmt_execute($stmt)) {
                // Success - redirect back with success message
                header("Location: " . $site . "contact.php?success=1");
                exit();
            } else {
                $errors[] = "Database error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Database preparation error.";
        }
    }

    // If there are errors, redirect back with error messages
    if (!empty($errors)) {
        $error_string = implode("|", $errors);
        header("Location: " . $site . "contact.php?error=" . urlencode($error_string));
        exit();
    }
} else {
    // If not POST request, redirect to contact page
    header("Location: " . $site . "contact.php");
    exit();
}

mysqli_close($conn);
?>