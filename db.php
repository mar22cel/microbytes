<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entername    = htmlspecialchars($_POST['entername']);
    $enterphone   = htmlspecialchars($_POST['enterphone']);
    $enteremail   = htmlspecialchars($_POST['enteremail']);
    $course       = htmlspecialchars($_POST['course']);
    $entermessage = htmlspecialchars($_POST['entermessage']);

    // Database connection
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "microbytes";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Insert data
    $sql = "INSERT INTO Formdata (Name, PhoneNo, Email, Course, Message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $entername, $enterphone, $enteremail, $course, $entermessage);

    if ($stmt->execute()) {
        echo "<p> Thank You, we've received your response!</p>";
    } else {
        echo "<p> Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>
