<?php
// Database connection settings
$host     = "localhost";    // The server where the database is running
$dbname   = "db_website";  // The name of the database
$username = "root";         // The database username
$password = "";             // The database password

try 
{
    // Try to connect to the database
    $connection = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Show errors if something goes wrong
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) 
{
    // Stop the page and show the error if the connection fails
    die("Verbinding mislukt: " . $e->getMessage());
}