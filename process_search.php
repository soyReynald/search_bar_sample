<?php
    $user = "root";
    $server = "localhost";
    $password = "";
    $db = "fire_fighters_db_sample";

    $db_conexion = new mysqli($server, $user, $password, $db);

    if($db_conexion->connect_error) {
        die("The conexion has failed: ". $db_conexion->connect_error);
    } else {
        echo "test conexion success";
    }

    if(!$db_conexion->connect_error) {
        if ($db_conexion->set_charset("utf8")) {
            echo "<br/> Printing using the UTF-8, named as: ". $db_conexion->character_set_name();
        } else {
            print("Error charging UTF-8 charset ". $db_conexion->error);
            exit();
        }
    }

    /*Search functionality */
    $search_value = mysqli_real_escape_string($db_conexion, $_POST['search_term']);

    $sql = "SELECT * FROM scenes WHERE name_of_whom_vinculated_the_call LIKE '%".$search_value."%' ";
    // Execute the SQL query
    $result = $db_conexion->query($sql);

    // Process the result set
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            header("Location: index.php?data=".$row["on_base_at"]);
        } 
    }else {
        echo "0 results";
    }

    $db_conexion->close();
?>