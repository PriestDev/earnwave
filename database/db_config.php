<?php
    $server_name = 'localhost';
    $username = 'mainnetc_earnroyal';
    $password = 'lP1Ih(nX8F%gG^70';
    $db_name = 'mainnetc_earnroyal';

    $conn = new mysqli($server_name, $username,$password, $db_name); 

    if ($conn) {
        //echo "successful";
         } else {
            die("ERROR: Could not connect. " . mysqli_connect_error());
    }
 ?>