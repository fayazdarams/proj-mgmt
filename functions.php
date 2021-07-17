<?php
include "user.php";

if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];

 switch($action){

    case "login":
        $u=new User();
        $u->initConnection();   // 8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918
        $msg = $u->loginWithUsernamePassword($_REQUEST["uname"],$_REQUEST["pswd"]);
        $u->closeConnection();
        echo $msg;
       break;
    case "verifyusername":
        $uname=$_REQUEST["uname"];
        $u=new User();
        $u->initConnection();  
        $msg= $u->userNameExists($uname);
        $u->closeConnection();
        echo $msg;
       break;

    case "getallitems":
      $u=new User();
      $u->initConnection();
      $con=$u->getConnection();
      mysqli_select_db($con,"test");
      echo $u->getAllItems();
      $u->closeConnection();
      break;

    case "saveitem":
        $u=new User();
        $u->initConnection();
        $con=$u->getConnection();
        mysqli_select_db($con,"test");
        $itemName = $_REQUEST["itemDetails_itemName"]; 
        $alias = $_REQUEST["itemDetails_alias"];
        $printName = $_REQUEST["itemDetails_printName"];
        $description = $_REQUEST["itemDetails_description"];
        $unit = $_REQUEST["itemDetails_unit"];
        $openingStockQuantity = $_REQUEST["itemDetails_openingStockQuantity"];
        $openingStockValue = $_REQUEST["itemDetails_openingStockValue"];
        $salesPrice = $_REQUEST["itemDetails_salesPrice"];
        $purchasePrice = $_REQUEST["itemDetails_purchasePrice"];
        $mrp = $_REQUEST["itemDetails_mrp"];
        $minimumSalesPrice = $_REQUEST["itemDetails_minimumSalesPrice"];
        $selfValuePrice = $_REQUEST["itemDetails_selfValuePrice"];
        $minStockLevel = $_REQUEST["itemDetails_minStockLevel"];
        $minReorderLevel = $_REQUEST["itemDetails_minReorderLevel"];

       $q="INSERT INTO items values( 
          ''
          ,'$itemName'
          ,'$alias'
          ,'$printName'
          ,'$description'
          ,'$unit'
          ,'$openingStockQuantity'
          ,'$openingStockValue'
          ,'$salesPrice'
          ,'$purchasePrice'
          ,'$mrp'
          ,'$minimumSalesPrice'
          ,'$selfValuePrice'
          ,'$minStockLevel'
          ,'$minReorderLevel'
             ) ";
       
        $rs=mysqli_query($con,"$q");

        if($rs)
        echo '{"success":true,"message":"Data entered successfuly!"}';
        else
        echo '{"success":false,"message":"Unknown Error!"}';   //mysqli_error($con)
      
        
         $u->closeConnection();
            
       
       break;

    }

}
   
  
?>
