<?php

//// Functions.php
/// 
//

$con=mysqli_connect("127.0.0.1","root","");

  if($con)
    echo  "Connection successful<br>";
    else
      echo "Failed to connect<br>";


if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];

     switch($action){
        case "login":


            echo "login";
            break;


    }

}
  
?>
