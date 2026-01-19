<?php
    define('Hostname', 'localhost');
    define('Username', 'root');
    define('Password', '');
    define('DatabaseName', 'web');

    $connection = mysqli_Connect(Hostname, Username, Password, DatabaseName);
    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
    

?>