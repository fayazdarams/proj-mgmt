<?php

//// Functions.php
/// 
//

include "user.php";


 $u=new User();
 $u->initConnection();


if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];

     switch($action){
        case "login":


            echo "login";
            break;


    }

}
  
?>
