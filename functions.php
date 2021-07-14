<?php

//// Functions.php
/// 
//

include "user.php";



if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];

     switch($action){
        case "login":
            
    $u=new User();
    $u->initConnection();   // 8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918
    $u->login($_REQUEST["uname"],$_REQUEST["pswd"]);

           // echo "login";
            break;


    }

}
  
?>
