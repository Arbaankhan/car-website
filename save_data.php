<?php
// Database configuration
$servername = "localhost"; 
$username = "root";  
$password = "";            
$dbname = "universitydb";    
// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $pass = hash('sha256', $pass);

    // // // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (name, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $user, $pass);

    if ($stmt->execute()) {
        echo "Data stored successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // $stmt = $conn->prepare("SELECT * FROM users WHERE name = ? AND password = ? ");
    // $stmt->bind_param("ss", $user, $pass);
    // if ($stmt->execute()) {
        
    //     $result = $stmt->get_result();
    //     if ($result->num_rows > 0) {
    //         session_start();
    //         echo "Login successful! Welcome to my Website";
    //     } else {
    //         echo "Incorrect username or password!";
    //     }
    // }
        
    $stmt->close();
}

$conn->close();
?>
