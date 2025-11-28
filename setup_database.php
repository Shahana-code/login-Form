<?php
$host = 'localhost';
$username = 'root'; // Default XAMPP username
$password = ''; // Default XAMPP password

try {
    // Connect to MySQL server (not a specific DB yet)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // Read the SQL file
    $sql = file_get_contents('database.sql');

    // Execute the SQL commands
    $pdo->exec($sql);

    echo "Database and tables created successfully!<br>";
    echo "You can now <a href='index.php'>Go to Home</a>";

} catch (PDOException $e) {
    die("DB Setup Failed: " . $e->getMessage() . "<br>Please ensure your MySQL server (XAMPP/WAMP) is running and the credentials in setup_database.php are correct.");
}
?>
