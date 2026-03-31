<?php
// Database connection settings
$host     = "localhost";
$dbname   = "db_website";
$username = "root"; 
$password = "";

try 
{
    // Try to connect to the database
    $connection = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Show errors if something goes wrong
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Only run this code if the form was submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        // Get the values that were filled in on the form
        $firstname  = $_POST['naam'];
        $lastname   = $_POST['achternaam'];
        $email      = $_POST['Email'];
        $address    = $_POST['adres'];
        $city       = $_POST['woonplaats'];

        // The SQL query to insert a new customer into the database
        $sql = "INSERT INTO gebruikers (naam, achternaam, email, adress, woonplaats) 
                VALUES (:firstname, :lastname, :email, :address, :city)";
        
        // Prepare the query so it is safe to run
        $stmt = $connection->prepare($sql);

        // Fill in the values in the query
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':city', $city);

        // Run the query and go back to index.php if it worked
        if ($stmt->execute()) 
        {
            header('Location: index.php');
            exit;
        }
    }
}
catch (PDOException $e) 
{
    // Show an error message if the connection or query failed
    echo "Connection failed: " . $e->getMessage();
}
?>