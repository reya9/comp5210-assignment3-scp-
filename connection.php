<?php
    $connection = new mysqli("localhost", "a30114313_admin", "Paknsave123!", "a30114313_database");
    
    if($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }
    
    $records = $connection->prepare("select * from scp");
    
    if(!$records) {
        die("Query failed: " . $connection->error);
    }
    
    $records->execute();
    $result = $records->get_result();
    $result = $result->fetch_all(MYSQLI_ASSOC);
?>