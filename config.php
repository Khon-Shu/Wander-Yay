<?php

$db_user = "root";
$db_pass = "";
$db_name = "wanderyay_useraccounts";

try {
   
    $db = new PDO('mysql:host=localhost;port=3306;dbname='.$db_name.';charset=utf8', $db_user, $db_pass);
    

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    
    error_log("Database connection failed: " . $e->getMessage());
    echo "Connection failed. Please try again later.". $e->getMessage();
}
?>
