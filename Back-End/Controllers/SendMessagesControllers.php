<?php

session_start();

require_once "../Config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {

        $_SESSION["error"] = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $_SESSION["error"] = "Please enter a valid email.";

    } else {

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES
                (:name, :email, :subject, :message)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":subject" => $subject,
            ":message" => $message
        ]);

        $_SESSION["success"] = "Your message has been sent successfully!";
    }

    header("Location: ../../Front-End/Pages/contact.php");
    exit();
}

?>