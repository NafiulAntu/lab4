<?php
$servername = "localhost";
$username = "root";  // Default for XAMPP
$password = "";
$dbname = "lab_database";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Display data
if ($result->num_rows > 0) {
    echo "<h3>Product List:</h3>";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. 
             " - User: " . $row["user"]. 
             " - Product: " . $row["product_name"]. 
             " - Price: $" . $row["product_price"]. 
             " - Date: " . $row["created_at"]. "<br>";
    }
} else {
    echo "0 results";
}

$conn->close();
?>
