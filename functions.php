<?php
include "user.php";

if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];
//sleep(2);
 switch($action){
    case "saveitempromo":
      $str=getParams();
      $u=new User();
      $u->initConnection();
      $con=$u->getConnection();
      $rs=mysqli_query($con,"INSERT INTO item_promotion VALUES$str");
       if($rs)
       echo '{"success":true,"message":"Promotion added successfully!"}'; 
        else
      echo '{"success":false,"message":"' . mysqli_error($con) . '"}'; 
      $u->closeConnection();
      break;

      case "savereceiptpromo":
         $str=getParams();
         $u=new User();
         $u->initConnection();
         $con=$u->getConnection();
         $rs=mysqli_query($con,"INSERT INTO receipt_promotion VALUES$str");
          if($rs)
          echo '{"success":true,"message":"Promotion added successfully!"}'; 
           else
         echo '{"success":false,"message":"' . mysqli_error($con) . '"}'; 
         $u->closeConnection();
         break;
    case "itemlistname":
         $key= $_REQUEST["key"];
         $u=new User();
         $u->initConnection();
        // mysqli_select_db($u->getConnection(),"test");
        $rs= $u->query("SELECT * from items where name LIKE '$key%';");
        echo '{"values":'. $rs .'}';
        $u->closeConnection();
      break;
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
      echo $u->getAllItems();
      $u->closeConnection();
      break;
      case "getallaccounts":
         $u=new User();
         $u->initConnection();
         $con=$u->getConnection();
         echo $u->getAllAccounts();
         $u->closeConnection();
      break;

      case "getallitempromotions":
         $u=new User();
         $u->initConnection();
         echo $u->getAllItemPromotions();
         $u->closeConnection();
         break;

         case "getallreceiptpromotions":
            $u=new User();
            $u->initConnection();
            echo $u->getAllReceiptPromotions();
            $u->closeConnection();
            break;

    case "deleteitem":
      $u=new User();
      $u->initConnection();
      $con=$u->getConnection();
     // mysqli_select_db($con,"test");
      $rs= mysqli_query($con,"DELETE FROM items WHERE id = ". $_REQUEST["id"] .";");
      if($rs)
         echo '{"success":true,"message":"Item deleted successfuly!"}';
      else
         echo '{"success":false,"message":"Error!"}';
      
       $u->closeConnection();

      break;
    case "saveitem":
        $u=new User();
        $u->initConnection();
        $con=$u->getConnection();
       // mysqli_select_db($con,"test");
       /*
        $itemName = $_REQUEST["name"]; 
        $alias = $_REQUEST["alias"];
        $printName = $_REQUEST["printName"];
        $description = $_REQUEST["description"];
        $unit = $_REQUEST["unit"];
        $openingStockQuantity = $_REQUEST["openingStockQuantity"];
        $openingStockValue = $_REQUEST["openingStockValue"];
        $salesPrice = $_REQUEST["salesPrice"];
        $purchasePrice = $_REQUEST["purchasePrice"];
        $mrp = $_REQUEST["mrp"];
        $minSalesPrice = $_REQUEST["minSalesPrice"];
        $selfValuePrice = $_REQUEST["selfValuePrice"];
        $minStockLevel = $_REQUEST["minStockLevel"];
        $minReorderLevel = $_REQUEST["minReorderLevel"];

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
          ,'$minSalesPrice'
          ,'$selfValuePrice'
          ,'$minStockLevel'
          ,'$minReorderLevel'
             ) ";
       */
        //$rs=mysqli_query($con,"$q");
        $vals=getParams();
        $rs=mysqli_query($con,"INSERT INTO items values $vals");
          //mysqli_error($con)
       if($rs)
        echo '{"success":true,"message":"Data entered successfuly!"}';
        else
        echo '{"success":false,"message":"Unknown Error!"}';
        
         $u->closeConnection();
            
       break;
         case "dashboardinfo":
            $u=new User();
            $u->initConnection();
            $con=$u->getConnection();
            mysqli_select_db($con,"test");
            $rs=mysqli_query($con,"SELECT 1 from items");
             if($rs){
                $ct=mysqli_num_rows($rs);
                  echo '{"products":"'.$ct.'"}';

             }
             else{
                echo "{}";
             }  

             mysqli_close($con);
            break;

       case "updateitem":

         $id = $_REQUEST["id"];     
         $itemName = $_REQUEST["name"]; 
         $alias = $_REQUEST["alias"];
         $printName = $_REQUEST["printName"];
         $description = $_REQUEST["description"];
         $unit = $_REQUEST["unit"];
         $openingStockQuantity = $_REQUEST["openingStockQuantity"];
         $openingStockValue = $_REQUEST["openingStockValue"];
         $salesPrice = $_REQUEST["salesPrice"];
         $purchasePrice = $_REQUEST["purchasePrice"];
         $mrp = $_REQUEST["mrp"];
         $minSalesPrice = $_REQUEST["minSalesPrice"];
         $selfValuePrice = $_REQUEST["selfValuePrice"];
         $minStockLevel = $_REQUEST["minStockLevel"];
         $minReorderLevel = $_REQUEST["minReorderLevel"];

         $q="UPDATE items SET 
            name= '$itemName' 
            , alias= '$alias' 
            , printName= '$printName' 
            , description= '$description'
            , unitId = '$unit' 
            , openingStockQuantity= '$openingStockQuantity' 
            , openingStockValue= '$openingStockValue'
            , salesPrice= '$salesPrice'
            , purchasePrice= '$purchasePrice'
            , mrp = '$mrp' 
            , minSalesPrice= '$minSalesPrice'
            , selfValuePrice= '$selfValuePrice'
            , minStockLevel= '$minStockLevel'
            , minReorderLevel = '$minReorderLevel'
                 WHERE id =  $id";
            $u=new User();
            $u->initConnection();
            $con=$u->getConnection();
            mysqli_select_db($con,"test");  
            $rs=mysqli_query($con,"SELECT 1 FROM items WHERE name LIKE '$itemName' AND id != $id;");
            if(mysqli_num_rows($rs)>0){
               echo '{"success":false,"message":"An item with the same name already exists!"}';
            }
            else{
               $rs=mysqli_query($con,"$q");
               if($rs)
                echo '{"success":true,"message":"Item updated successfuly!"}';
               else {
                  $err=mysqli_error($con);
               echo "{'success':false,'message':'$err'}";
                }
         }
          
           $u->closeConnection();  

       break; 
       case "updatesettings":

         $id = $_REQUEST["id"]; 
         $value = $_REQUEST["value"];
         $q="UPDATE SETTINGS SET 
            value=$value
            WHERE id =  $id";
            $u=new User();
            $u->initConnection();
            $con=$u->getConnection();
            mysqli_select_db($con,"test");  
            $rs=mysqli_query($con,"$q");
            if($rs)
                echo '{"success":true,"message":"Settings updated successfuly!"}';
            else 
            {
               $err=mysqli_error($con);
               echo "{'success':false,'message':'$err'}";
            }
            $u->closeConnection();  
       break; 

       case "saveaccount":
        
       $str=getParams();
      $u=new User();
      $u->initConnection();
      $con=$u->getConnection();
      $rs=mysqli_query($con,"INSERT INTO accounts VALUES$str");
       if($rs)
       echo '{"success":true,"message":"Account added successfully!"}'; 
        else
      echo '{"success":false,"message":"' . mysqli_error($con) . '"}'; 
      $u->closeConnection();

         break;

    }


}


function getParams(){
   $str="(";
   $ct=0;
   foreach($_REQUEST as $key => $val){
      if($key!="action"){
           if($val=='')
             $val='NULL';
             else
             $val="'$val'"; 
         if($ct==0)
            $str = $str . "" . $val . "";
         else 
            $str = $str . "," . $val . "";
         $ct++;
      }
  }

 $str =$str . ");";
 return $str;
 }
  
?>
