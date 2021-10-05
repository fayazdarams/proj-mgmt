<?php
include "user.php";
date_default_timezone_set("Asia/Kolkata");
if(isset($_REQUEST["action"])){
    $action=$_REQUEST["action"];
//sleep(2);
$action=$_REQUEST["action"];

$u=new User(false);
if($action=="login" || $action=="logout" || $action=="newuser" || $action=="forgotpassword" || $action=="verifypin" || $action=="resetpassword")
   $u->initConnection();
else if(!($u->initUserConnection())){   // request from an unauth user
   header("HTTP/1.0 404 Not Found");
   //echo "PHP continues.\n";
      die();
}
 switch($action){
    case "test":
       //  echo  getUpdateQuery("accounts",$_REQUEST,array("action"),"id=5");
      break;

///////////////////////////////////////////////////////  F O R G O T   P A S S W O R D /////////////////////////////////
case "forgotpassword":   /// Request
    $userName=$_REQUEST['userName'];
    $response=[
       "success" => false,
       "message" => "",
       "pn"=>"",
       "un"=>""
    ];

    $q="select email,usernameEnc from auth where usernameEnc='".hash("sha256",$userName)."';";

     if($res=$u->rawQuery($q)){
        if(mysqli_num_rows($res)==1){
           $row=mysqli_fetch_array($res,MYSQLI_ASSOC);
           $pin="5690";   //rand(111111,999999); //"5690";             // Generate a random pin

           $header = "From:admin@billsoft.xyz \r\n";
          // $header .= "Cc:fayaz.dar.ams@gmail.com \r\n";
           $header .= "MIME-Version: 1.0\r\n";
           $header .= "Content-type: text\r\n";
            $message="PIN: ".$pin;             /// 
       //  mail($row['email'],"PASSWORD PIN",$message,$header);
         $response["pn"]=hash("sha256",$pin . "mySalt");     /// u may add date instead of salt
         $response["un"]=$row['usernameEnc'];  
         $response["success"]=true;     
         $response["message"]="Enter the verification code sent to your Email address.";  //$row['email'];  
        }
        else{
         $response["message"]="Username not found!";  
        }

     }
     else
     $response["message"]=$u->error();  

    echo json_encode($response);
 break;

//////////////////////////////// V E R I F Y    P A S S W O R D //////////////////////////
case "verifypin":
   $response=[
      "success" => false,
      "message" => "Error!"
   ];
  

  $pn=$_REQUEST['pn'];  // hashed pin
  $un=$_REQUEST['usernameEnc'];   // encrypted uname
  $verificationCode=$_REQUEST['verificationCode']; 
  $verificationCode=hash("sha256",$verificationCode . "mySalt");
   if(strcmp($verificationCode,$pn)==0){
      $q="select 1 from auth where usernameEnc='".$un."';";
      if($res=$u->rawQuery($q)){
         if(mysqli_num_rows($res)){
         $response["success"]=true;
        
       } 
         else {
         $response["success"]=false; 
        // $response["message"]="Error"; 
       }
      }
      else
      $response["success"]=false; 
     
   }
   else {
      $response["message"]="Invalid PIN"; 
   }

   echo json_encode($response);
  break;
  //////////////////////////////////////////////////////////////////////////////////////////
  case "resetpassword":
  $un=$_REQUEST['usernameEnc'];   // encrypted uname
  $newPassword=$_REQUEST['newPassword'];
  $confirmNewPassword=$_REQUEST['confirmNewPassword'];
  $response=[
            "success" => false,
            "message" => "Error!"
         ];

  $newPassword=hash("sha256",$newPassword);
  $confirmNewPassword=hash("sha256",$confirmNewPassword);
  if(strcmp($newPassword,$confirmNewPassword)==0){
   $res=$u->rawQuery("SELECT 1 from auth where usernameEnc= '".$un."';");
     if($res && mysqli_num_rows($res)>0){
      $q="update auth set password= '". $newPassword."' where usernameEnc= '".$un."';";
            if($res=$u->rawQuery($q)){
               $response["success"]=true;
               $response["message"]="Passwords changed successfully!"; 
               }
               else {
                  $response["success"]=false; 
               }
     }
     else{
      $response["message"]="Err invalid session"; //  usernameEnc key changed
     }
    
     
   }
   else {
      $response["message"]="Passwords must be same!"; 
   }

   echo json_encode($response);
  break;
  
  



////////////////////////////////////////////////////////////////////////



case "newsaledetails":
   $vno=getNewSaleNumber($u);
   echo '{"voucherNo":"' . $vno . '","date":"'. date("d/m/Y",time()).' '.date("H:i",time()).'"}';
  
    break;
    case "newpurchasedetails":
      $vno= getNewPurchaseNumber($u);
      echo '{"voucherNo":"' . $vno . '","date":"'. date("d/m/Y",time()).' '.date("H:i",time()).'"}';
   
        break;



//////////////////////////////////////////////

/*
    case "newsaledetails":
     // $u->initConnection();
       $rs=$u->rawQuery("SELECT concat(date_format(CURRENT_DATE,'%Y%m%d'),IFNULL(MAX(SUBSTR(id,9)),0)+1) from sales  where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
         if($rs && mysqli_num_rows($rs)>0){
            $row = mysqli_fetch_array($rs);
             
                $vno=$row[0];
               
         }
         $rs=$u->rawQuery("SELECT DATE_FORMAT(CURRENT_TIMESTAMP,'%d/%m/%Y %h:%i') from dual");
         if($rs && mysqli_num_rows($rs)>0){
            $row = mysqli_fetch_array($rs);
                $currentTime=$row[0];
         }
          echo '{"voucherNo":"' . $vno . '","date":"' . $currentTime . '"}';
        //select MAX(ID)  from sales where DATE_FORMAT(DATETIMESTAMP, '%Y%m%d') = CURRENT_DATE
        
      break;
      case "newpurchasedetails":
         // $u->initConnection();
           // $u->initConnection();
       $rs=$u->rawQuery("SELECT concat(date_format(CURRENT_DATE,'%Y%m%d'),IFNULL(MAX(SUBSTR(id,9)),0)+1) from purchase  where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
       if($rs && mysqli_num_rows($rs)>0){
          $row = mysqli_fetch_array($rs);
           
              $vno=$row[0];
             
       }
       $rs=$u->rawQuery("SELECT DATE_FORMAT(CURRENT_TIMESTAMP,'%d/%m/%Y %h:%i') from dual");
       if($rs && mysqli_num_rows($rs)>0){
          $row = mysqli_fetch_array($rs);
           
              $currentTime=$row[0];
       }
        echo '{"voucherNo":"' . $vno . '","date":"' . $currentTime . '"}';
*/
/*
           $rs=$u->rawQuery("select MAX(id) from purchase where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
             if($rs && mysqli_num_rows($rs)>0){
                $row = mysqli_fetch_array($rs);
                 if($row && $row[0]>0){
                    $vno=$row[0];
                    $vno=substr($vno,8);
                    $vno++;  
                 }
             }
       
            if(!isSet($vno))
              $vno=date("Ymd",time()) . "1";
             else 
             $vno=date("Ymd",time()) . $vno;
              echo '{"voucherNo":"' . $vno . '","date":"'. date("Y-m-d",time()).'T'.date("H:i",time()).'"}';
            //select MAX(ID)  from sales where DATE_FORMAT(DATETIMESTAMP, '%Y%m%d') = CURRENT_DATE
            */
          break;


    case "savesales":
      $vno=getNewSaleNumber($u);
      $sales=json_decode($_POST['sales']);
      $sales->id= $vno;
      $salesDetails= json_decode($_POST['salesDetails']);
      $salesSundry= json_decode($_POST['salesSundry']);
      $sales->dateTimestamp= date("Y-m-d H:i:s");
      $err=false;
      $q1="INSERT INTO sales VALUES";
      $q1.=getParams( $sales) . ";";
     // $q.=";";
      $q2="INSERT INTO sales_detail VALUES";

        $response=[
           "status"=>false,
           "message"=>"",
           "vno"=>$vno
        ];
      $index=0;
      $str="";
     foreach ($salesDetails as $row){
         $row->transactionId=$vno;
         if($index>0)
          $str.=",";
          $str.= getParams($row); 
          $index++;             
     }
     $q2.=$str . ";";
   
   $str="INSERT INTO sales_sundry VALUES";
      $index=0;
     foreach ($salesSundry  as $row){
      $row->transactionId=$vno;
         if($index>0)
          $str.=",";
          $str.= getParams($row); 
          $index++;             
     }
     if($index>0)
      $q3=$str . "; ";
    
       $u->autocommit(FALSE); 
       try{
         $u->beginTransaction(); 
         if (! $u->rawQuery($q1) ) 
               throw new Exception("Failed" . $u->error());
         if ( ! $u->rawQuery($q2) ) 
               throw new Exception("Failed" . $u->error());
           if(isset($q3))
           $u->rawQuery($q3);
         $u->commit();
         $response["status"]=true;
         $response["message"]="Done!";
         echo json_encode($response);
       }
       catch(Exception $exception){
         $u->rollback();
         $response["message"]=$exception->getMessage();  // EXCe
         echo json_encode($response);
       }

       break;
     
  
     case "updatesales":
      $sales=json_decode($_POST['sales']);
      $salesDetails= json_decode($_POST['salesDetails']);
      $salesSundry= json_decode($_POST['salesSundry']);
      $err=false;
    
      $index=0;
      $salesDetailsDeleted=json_decode($_POST['salesDetailsDeleted']);
      $salesDetailsDeletedCount=count((array)$salesDetailsDeleted);
       if($salesDetailsDeletedCount>0)
         $salesDetailsDeleted="DELETE  FROM `sales_detail` WHERE serialNumber IN " . getParams( $salesDetailsDeleted) .";";
  
      $str="";
     foreach ($salesDetails as $row){
         if($index>0)
          $str.=",";
          $str.= getParams($row); 
          $index++;             
     }
     $q= "
          INSERT into `sales_detail` 
               VALUES
               $str
            ON DUPLICATE KEY UPDATE
         transactionId= VALUES(transactionId),
         type = VALUES(type), 
         itemId = VALUES(itemId),
         promoId=  VALUES(promoId),
         quantity =VALUES(quantity),
         price = VALUES(price),
         overridenAmount = VALUES(overridenAmount)

         ;
     ";
     if($index>0)
       $res= $u->rawQuery($q);
      else
      $res=true;

     if($res){
      $index=0;
      $str="";
     foreach ($salesSundry as $row){
         if($index>0)
          $str.=",";
          $str.= getParams($row); 
          $index++;             
            }  
     $q= "
            INSERT into `sales_sundry` 
                  VALUES
                  $str
            ON DUPLICATE KEY UPDATE
            transactionId= VALUES(transactionId),
            type = VALUES(type), 
            value = VALUES(value)
            
            ;
         ";
         if($index>0)
         $res= $u->rawQuery($q);
        else
        $res=true;
        

     }
        if($res && $salesDetailsDeletedCount>0)
            $res=$u->rawQuery($salesDetailsDeleted);
      if($res)
        echo '{"success":true,"message":"Changes made successfully!"}';  //$str;
        else
            echo '{"success":false,"message":"'. $u->error().'"}';
    
      break;


      case "transfersale":
         
         $transactionId=$_REQUEST["vno"];
         $accountId=$_REQUEST["accountId"];
         $q="update sales set accountId= '". $accountId."'  WHERE id ='". $transactionId ."';";
         $success= $u->rawQuery($q);
         if(!$success)
         {
                     echo '{"success":false,"message":Bill Transfer failed"'. $u->error().'"}';  
                     return;
         }
         /*if (  ($ct=mysqli_affected_rows($u->getConnection()) ) )
                       echo '{"success":true,"message":"Bill Transfer successfull"}';  
         else
                       echo '{"success":false,"message":"Bill Transfer failed" }';  
         */
         echo '{"success":true,"message":"Bill Transfer successfull"}';  
         break;
      
   case "deletesale":
      $rs= $u->rawQuery("DELETE FROM sales WHERE id = ". $_REQUEST["id"] .";");
      if($rs)
         echo '{"success":true,"message":"Deleted successfuly!"}';
      else
         echo '{"success":false,"message":"'. $u->error().'"}';
      break;

  case "deletesaledetail":
     $rs= $u->rawQuery("DELETE FROM sales_detail WHERE serialNumber = ". $_REQUEST["serialNumber"] .";");
    if($rs)
     echo '{"success":true,"message":"Deleted successfuly!"}';
      else
     echo '{"success":false,"message":"'. $u->error().'"}';
break;  
      


    case "saveitempromo":
      $str=getParams($_REQUEST);
     
     // $u->initConnection();
      $con=$u->getConnection();
      $rs=mysqli_query($con,"INSERT INTO item_promotion VALUES$str");
       if($rs)
       echo '{"success":true,"message":"Promotion added successfully!"}'; 
        else
      echo '{"success":false,"message":"' . mysqli_error($con) . '"}'; 
     // $u->closeConnection();
      break;

      case "savereceiptpromo":
         $str=getParams($_REQUEST);
       
        // $u->initConnection();
         $con=$u->getConnection();
         $rs=mysqli_query($con,"INSERT INTO receipt_promotion VALUES$str");
          if($rs)
          echo '{"success":true,"message":"Promotion added successfully!"}'; 
           else
         echo '{"success":false,"message":"' . mysqli_error($con) . '"}'; 
        // $u->closeConnection();
         break;
    case "itemlistname":
         $key= $_REQUEST["key"];
        // $rs= $u->query("SELECT * from items where name LIKE '%$key%' ORDER BY name LIMIT 50;");
        
        $rs= $u->query("SELECT  items.openingStockQuantity + IFNULL(CEIL(SUM(item_ledger.quantityin)),0)  - IFNULL(CEIL(SUM(item_ledger.quantityout)),0) stockBalance, 
         items.* FROM items LEFT JOIN   item_ledger 
         ON items.id = item_ledger.itemId
         where items.name LIKE  '%$key%' GROUP BY items.id ORDER BY items.name LIMIT 10;");
        echo '{"values":'. $rs .'}';
        
      break;

      case "getsale":
           $vno= $_REQUEST["vno"];  
         // DATE_FORMAT(b.dateTimestamp, '%d-%m-%Y')
         // $party=$u->query("SELECT * FROM accounts WHERE ");
         $sale=$u->rawQuery("SELECT  DATE_FORMAT(sales.dateTimestamp, '%d-%m-%Y') as date, sales.* FROM sales WHERE id=$vno");
            if($sale && $sale=mysqli_fetch_array($sale,MYSQLI_ASSOC)){
               $accountId=$sale["accountId"];
               $party=$u->rawQuery("
                  SELECT 
                  IFNULL(CEIL(SUM(account_ledger.debit)),0) AS 'debit', 
                  IFNULL(CEIL(SUM(account_ledger.credit)),0) AS 'credit',
                  IFNULL(MAX(lastpayment.amount),0) AS 'lastPayment', 
                  accounts.* FROM accounts
                  LEFT JOIN 
                  account_ledger 
                  ON accounts.id = account_ledger.accountId
                  LEFT JOIN 
                  lastpayment
                  ON accounts.id=lastpayment.accountId    
                  WHERE 
                  accounts.id=$accountId");
               if($party && mysqli_num_rows($party)>0)
                   $party=mysqli_fetch_array($party,MYSQLI_ASSOC); 
               $salesDetail=$u->query("
                             
                              SELECT units.unit as unitName,
                              items.unitId as unit,
                              items.name as name,
                              items.printName as printName,
                              sales_detail.quantity *  sales_detail.price as amount, 
                              sales_detail.* 
                              FROM sales_detail,items,units
                               WHERE sales_detail.transactionId=$vno
                               AND items.id=sales_detail.itemId AND items.unitId=units.id
                              ;");
            
               $salesSundry=$u->query("SELECT * FROM sales_sundry WHERE transactionId=$vno");
            
                  echo '{
                      "party": '. json_encode($party) .',
                      "sale": '. json_encode($sale) .',
                      "salesDetail": '. $salesDetail .',
                      "salesSundry": '. $salesSundry .'        

                  }';
              // echo  var_dump($party);
            }
     
        break;

      case "saleslist":
         $fromDate=$_REQUEST["from"];
        $toDate=$_REQUEST["to"];
         $rs= $u->query("
        select  
        c.name 'Account Name',
        DATE_FORMAT(a.dateTimestamp, '%d-%m-%Y') Date,
        a.Id 'Vch/Bill No', 
        b.quantity, b.overridenAmount,
        ifnull(d.name,'?')'Item Name'
        from 
        sales a 
        LEFT JOIN  sales_detail b
        on a.id = b.transactionId
        LEFT JOIN  accounts c 
        on a.accountId=c.id
        LEFT JOIN  items d
        on b.itemid=d.id
        where   DATE_FORMAT(a.dateTimestamp,'%Y-%m-%d')  between  '$fromDate'
        and   '$toDate' 
        order by a.dateTimestamp desc, c.name, b.serialNumber;
        ;");
        echo  $rs;  // Array of objects
      break;  



/////////////////////////////////////////////////// P U R C H A S E //////////////////////////////////////////////////  

case "savepurchase":
   $purchase=json_decode($_POST['purchase']);
   $purchaseDetails= json_decode($_POST['purchaseDetails']);
   $purchaseSundry= json_decode($_POST['purchaseSundry']);
   $purchase->dateTimestamp= date("Y-m-d H:i:s");;
   $err=false;
   $q1="INSERT INTO purchase VALUES";
   $q1.=getParams($purchase) . ";";
  // $q.=";";
   $q2="INSERT INTO purchase_detail VALUES";
   $index=0;
   $str="";
  foreach ($purchaseDetails as $row){
      if($index>0)
       $str.=",";
       $str.= getParams($row); 
       $index++;             
  }
  $q2.=$str . ";";

$str="INSERT INTO purchase_sundry VALUES";
   $index=0;
  foreach ($purchaseSundry  as $row){
      if($index>0)
       $str.=",";
       $str.= getParams($row); 
       $index++;             
  }
  if($index>0)
   $q3=$str . "; ";
 
   $u->autocommit(FALSE); 
   try{
     $u->beginTransaction(); 
     if (! $u->rawQuery($q1) ) 
           throw new Exception("Failed" . $u->error());
     if ( ! $u->rawQuery($q2) ) 
           throw new Exception("Failed" . $u->error());
       if(isset($q3))
       $u->rawQuery($q3);
     $u->commit();
     echo json_encode('{"status":"true", "message":"Done!"}');
   }
   catch(Exception $exception){
     $u->rollback();
     echo json_encode('{"status":false, "message":"' . $exception->getMessage(). '"}'); 
   }

  

break;


case "updatepurchase":
$purchase=json_decode($_POST['purchase']);
$purchaseDetails= json_decode($_POST['purchaseDetails']);
$purchaseSundry= json_decode($_POST['purchaseSundry']);
$err=false;

$purchaseDetailsDeleted=json_decode($_POST['purchaseDetailsDeleted']);
$purchaseDetailsDeletedCount=count((array)$purchaseDetailsDeleted);
 if($purchaseDetailsDeletedCount>0)
   $purchaseDetailsDeleted="DELETE  FROM `purchase_detail` WHERE serialNumber IN " . getParams( $purchaseDetailsDeleted) .";";

$index=0;
$str="";
foreach ($purchaseDetails as $row){
   if($index>0)
    $str.=",";
    $str.= getParams($row); 
    $index++;             
}
$q= "
    INSERT into `purchase_detail` 
         VALUES
         $str
      ON DUPLICATE KEY UPDATE
   transactionId= VALUES(transactionId),
   type = VALUES(type), 
   itemId = VALUES(itemId),
   promoId=  VALUES(promoId),
   quantity =VALUES(quantity),
   price = VALUES(price),
   overridenAmount = VALUES(overridenAmount)

   ;
";
if($index>0)
 $res= $u->rawQuery($q);
else
$res=true;

if($res){
$index=0;
$str="";
foreach ($purchaseSundry as $row){
   if($index>0)
    $str.=",";
    $str.= getParams($row); 
    $index++;             
      }  
$q= "
      INSERT into `purchase_sundry` 
            VALUES
            $str
      ON DUPLICATE KEY UPDATE
      transactionId= VALUES(transactionId),
      type = VALUES(type), 
      value = VALUES(value)
      
      ;
   ";
   if($index>0)
   $res= $u->rawQuery($q);
  else
  $res=true;
  

}
  if($res && $purchaseDetailsDeletedCount>0)
     $res=$u->rawQuery($purchaseDetailsDeleted);
if($res)
  echo '{"success":true,"message":"Changes made successfully!"}';  //$str;
  else
  echo '{"success":false,"message":"'.$u->error() . $q . '"}';  

break;

case "getpurchase":
   $vno= $_REQUEST["vno"];  
 // DATE_FORMAT(b.dateTimestamp, '%d-%m-%Y')
 // $party=$u->query("SELECT * FROM accounts WHERE ");
 $purchase=$u->rawQuery("SELECT  DATE_FORMAT(purchase.dateTimestamp, '%d-%m-%Y') as date, purchase.* FROM purchase WHERE id=$vno");
    if($purchase && $purchase=mysqli_fetch_array($purchase,MYSQLI_ASSOC)){
       $accountId=$purchase["accountId"];
       $party=$u->rawQuery("SELECT * FROM accounts WHERE id=$accountId");
       if($party && mysqli_num_rows($party)>0)
           $party=mysqli_fetch_array($party,MYSQLI_ASSOC); 
       $purchaseDetail=$u->query("
                     
                      SELECT units.unit as unitName,
                      items.unitId as unit,
                      items.name as name,
                      purchase_detail.quantity *  purchase_detail.price as amount, 
                      purchase_detail.* 
                      FROM purchase_detail,items,units
                       WHERE purchase_detail.transactionId=$vno
                       AND items.id=purchase_detail.itemId AND items.unitId=units.id
                      ;");
    
       $purchaseSundry=$u->query("SELECT * FROM purchase_sundry WHERE transactionId=$vno");
    
          echo '{
              "party": '. json_encode($party) .',
              "purchase": '. json_encode($purchase) .',
              "purchaseDetail": '. $purchaseDetail .',
              "purchaseSundry": '. $purchaseSundry .'        

          }';
      // echo  var_dump($party);
    }

   break;
   case "deletepurchase":
      $rs= $u->rawQuery("DELETE FROM purchase WHERE id = ". $_REQUEST["id"] .";");
      if($rs)
         echo '{"success":true,"message":"Deleted successfuly!"}';
      else
         echo '{"success":false,"message":"'. $u->error().'"}';
      break;

   case "deletepurchasedetail":
     $rs= $u->rawQuery("DELETE FROM purchase_detail WHERE serialNumber = ". $_REQUEST["serialNumber"] .";");
    if($rs)
     echo '{"success":true,"message":"Deleted successfuly!"}';
      else
     echo '{"success":false,"message":"'. $u->error().'"}';
   break; 

   case "purchaselist":
      $fromDate=$_REQUEST["from"];
      $toDate=$_REQUEST["to"];
      $q="
      select  
      c.name 'Account Name',
      DATE_FORMAT(a.dateTimestamp, '%d-%m-%Y') Date,
      a.Id 'Vch/Bill No', 
      b.quantity, b.price,
      ifnull(d.name,'?')'Item Name'
      from 
      purchase a 
      LEFT JOIN  purchase_detail b
      on a.id = b.transactionId
      LEFT JOIN  accounts c 
      on a.accountId=c.id
      LEFT JOIN  items d
      on b.itemid=d.id
      where   DATE_FORMAT(a.dateTimestamp,'%Y-%m-%d') between  '$fromDate'
      and   '$toDate'
      order by a.dateTimestamp desc, c.name,b.serialNumber;";
      $rs= $u->query($q);
      echo  $rs;  // Array of objects
      break;  


///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
     
case "accountdetails":

   $rs= $u->query("SELECT * FROM accounts WHERE id=" . $_REQUEST["id"]); 
   echo  $rs;
   break; 


  case "accountlistname":
         $key= $_REQUEST["key"];       // SALE 6  , PURCHASE 7
        
       //  if(!isSet($_REQUEST["type"]))
         $q="SELECT 
         IFNULL(CEIL(SUM(account_ledger.debit)),0) AS 'debit', 
         IFNULL(CEIL(SUM(account_ledger.credit)),0) AS 'credit',
         IFNULL(MAX(lastpayment.amount),0) AS 'lastPayment', 
         accounts.* FROM accounts
         LEFT JOIN 
         account_ledger 
         ON accounts.id = account_ledger.accountId
         LEFT JOIN 
         lastpayment
         ON accounts.id=lastpayment.accountId    
         WHERE accounts.name LIKE '%$key%' GROUP BY id ORDER BY accounts.name LIMIT 10";
         $rs= $u->query($q); 
        // $rs= $u->query("SELECT * from accounts where name LIKE '%$key%' ORDER BY name LIMIT 10;"); 
        echo '{"values":'. $rs .'}';
      break;

    case "login":
      //  $u->initConnection();   // 8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918
        $msg = $u->loginWithUsernamePassword($_REQUEST['uname'],$_REQUEST['pswd']);
        echo $msg;
       break;
     case "logout":
           echo $u->logout();
       break;   
    case "verifyusername":
      //  $uname=$_REQUEST["uname"];      
     //   $msg= $u->userNameExists($uname);
     //   echo $msg;
       break;

       case "newuser":
         $data=$_REQUEST['data'];
         $data["masterPassword"]=hash("sha256","master1");
         $data["validUpTo"]=date('Y-m-d H:i:s', strtotime("+30 days"));
        // $data["storeNumber"]=("select IFNULL(max(storeNumber+1), 50000) AS storeNumber from auth where storeNumber >=50000");
         $data["databaseUser"]=getenv("DEFAULT_DATABASE_USER");
         $data["databasePassword"]=getenv("DEFAULT_DATABASE_PASSWORD");
         $data["databaseName"]="demo";
         $data["databaseHost"]=getenv("DEFAULT_DATABASE_HOST");
         $data["password"]= hash("sha256",$data["password"]);
         $data["usernameEnc"]= hash("sha256",$data["userName"]);

          //  echo var_dump($data);

        //  $rs="";  
          if($rs=$u->rawQuery("select IFNULL ( (max(storeNumber) + 1 ) , 50000) AS storeNumber from auth where storeNumber >=50000;")){
             if(mysqli_num_rows($rs)>0){
                $row=mysqli_fetch_array($rs,MYSQLI_ASSOC);
                $data["storeNumber"]=$row["storeNumber"];
             }
          }
         $vals= getParams($data);  
         $response=[
            "success"=>false,
            "message"=>""
         ];   
         if($u->rawQuery("INSERT INTO auth VALUES" . $vals .";")){
            $response["success"]=true;
            $response["message"]="Account created successfully!";
         }
         else
         {
            if ( $u->errno() == 1062 )   //Duplicate Entry 
            {
               $response["success"]=false;
               $response["message"]="User already exists!!";
            }
            else
            {
                  $response["success"]=false;
                  $response["message"]=$u->error();
            }
         }
         echo json_encode($response);

 
          
      break;                  


   case  'updatepassword':
     // $id=$_COOKIE['usr_i'];
      $masterpassword=$_REQUEST["masterPswd"];
      $oldPassword=$_REQUEST["oldPswd"];
      $newPassword=$_REQUEST["newPswd"];
      $confirmPassword=$_REQUEST["confirmPswd"];
      echo $u->updatePassword( $masterpassword, $oldPassword, $newPassword,$confirmPassword);
   
     break;
     case 'updatecontact':
      $storeName=$_REQUEST["storeName"];
      $email=$_REQUEST["email"];
      $contact=$_REQUEST["contact"];
      $whatsApp=$_REQUEST["whatsApp"];
      $response=[
         "success"=>false,
         "message"=>""
      ]; 
      $id=$_COOKIE['usr_i'];
      $id=User::decrypt($id);
      $q="UPDATE auth SET 
        storeName='$storeName' , 
        email='$email' ,
        mobile='$contact' ,
        whatsApp='$whatsApp' WHERE id='$id'; ";
         if($res=$u->rawQuery($q)){
            $response["success"]=true;
            $response["message"]="Contacts updated successfully!"; 
            }
            else {
               $response["success"]=false; 
               $response["message"]=$u->error();
            }
         echo json_encode($response);   
      break;
  case "backupslist":
    echo  $u->query("SELECT * FROM backups ORDER BY date DESC;");

   break;
   case "downloadfile":
      $path= $_REQUEST["link"];  //"backups/my.zip";
      $fileName=basename($path);
      header("Content-Type: application/octet-stream");
      header("Content-Transfer-Encoding: Binary");
      header('Content-disposition: attachment; filename="file.gzip"'); 
      header("fileName:$fileName"); 
     // echo "path:" . $path;
      echo readfile($path);

   break;

    case "getallitems":
         echo $u->getAllItems();
        break;
    
   case "itemdetails":

         $rs= $u->query("SELECT * FROM items WHERE id=" . $_REQUEST["id"]); 
         echo  $rs;
   break;   
      

///////////////////////////////////////////////// R E C E I P T /////////////////////////////////////////////////////
       

case "savereceipt":
   $receipt=json_decode($_POST['receiptData']);
   // echo  $salesDetails[0]->;
   $str="";
   $next=0;
      
   foreach ($receipt as $row) //Preparing In Clause Here
   {
         if ($next)
            $str .= ",";
         if  ( strtotime($row->receiptDate) != strtotime(date("Y-m-d",time())))
         {
               $str .= " concat($row->accountId,DATE_FORMAT('$row->receiptDate','%d/%m/%Y')) ";
               $next=1;
         }
   }
   $err=false;
   $index=0;
  $rs=[];

   if ( strlen($str))
   {
         $select= "select a.accountid accountId,  a.date date
         from 
         (select accountId, max(receiptdate) date from receipts";
         $where=" where concat(accountid,DATE_FORMAT(receiptdate, '%d/%m/%Y') )";
         $in = " in( " . $str . ")";
         $groupby= "  group by accountId,DATE_FORMAT(receiptdate, '%d/%m/%Y') ) a ";
         $orderby= "order by a.accountId,a.date;";
         $q = $select . $where .$in .$groupby . $orderby ; 
         $rs= json_decode($u->query($q)); // We have no mechanisim for now to check if the query failed.
   
   }
  // echo var_dump($q);
  
   
   
   $str="";
   $found=false;
   $prevaccountId=-1;
   $prevreceiptDate=-1;
   $addsecondsintoday=0;
   $addsecondsinmaxdate=0;
   foreach ($receipt as $row) //Read All receipts 
   {
         $accountId=$row->accountId;
         $receiptDate= strtotime($row->receiptDate);
         if  ( $receiptDate == strtotime(date("Y-m-d",time()))) //The payment is received and recorded on the same day (i.e today) -- There is no time in $row->receiptDate
         {
               $addsecondsinmaxdate=0; // Reset $addsecondsinmaxdate
               if($accountId != $prevaccountId )
               {
                     $prevaccountId = $accountId ;
                     $addsecondsintoday=0;
               }
               $addsecondsintoday++;
               $row->receiptDate=date("Y-m-d H:i:s",time()+$addsecondsintoday);
      
         }
         else // //The receipt was received earlier but is recorded today -- There is no time in $row->receiptDate
         {
            
            $addsecondsintoday=0;  // Reset $addsecondsintoday
            foreach($rs as $r) // Is there  an entry of this account with same date
               {
                     $maxDate= strtotime(explode(" ",$r->date)[0]);
                     
                     if($r->accountId==$accountId && $maxDate==$receiptDate)
                     {
                           if ($prevaccountId !=  $accountId)
                           {                
                                 $addsecondsinmaxdate=0;
                                 $prevaccountId =  $accountId;
                           }
                           else if (($prevreceiptDate !=  $receiptDate))
                           {
                              $addsecondsinmaxdate=0;
                              $prevreceiptDate =  $receiptDate   ;
                              
                           }
                           $addsecondsinmaxdate++;
                           $row->receiptDate=date("Y-m-d H:i:s",strtotime($r->date)+$addsecondsinmaxdate);
                           $found=true;
                           // Break the loop here
                     }
               }
               if(!$found) // No entry is found in the receipts table for this customer on this date
               {
                     
                     if ($prevaccountId !=  $accountId)
                     {                
                           $addsecondsinmaxdate=0;
                           $prevaccountId =  $accountId;
                           $prevreceiptDate =  $receiptDate   ;
                     }
                     else if (($prevreceiptDate !=  $receiptDate))
                     {
                        $addsecondsinmaxdate=0;
                        $prevreceiptDate =  $receiptDate   ;
                     }
                     $addsecondsinmaxdate++;   
                     $row->receiptDate= date("Y-m-d H:i:s",strtotime($row->receiptDate)+(22*60*60)+$addsecondsinmaxdate);  
               }
         }
         $found=false;
         if($index>0)
               $str.=",";
         $str.= getParams($row); 
         $index++;    
   } // All receipts are read and time added
  $response=[
      "success" => false,
      "message" => ""
  ];
 
  if(!$u->rawQuery("INSERT INTO receipts VALUES$str;")) {
  $response["success"]=false;
  $response["message"]=$u->error();
 }
    else{
      $response["success"]=true;
      $response["message"]="Done..!";
    }
    echo json_encode($response);

break;




case "getreceipt":
   //getreceipt&vno
    echo $u->query("SELECT accounts.name accountName,receipts.* FROM receipts,accounts WHERE accounts.id=receipts.accountId AND  vchrNo=". $_REQUEST["vchrNo"]);
break;  

case "updatereceipt":
   $receipt=json_decode($_POST['receiptData']);
   $vchrNo = $receipt->vchrNo;     
   $q=  getUpdateQuery("receipts",(array)$receipt,array("vchrNo","accountId"),"vchrNo=$vchrNo");
  
   $rs=$u->rawQuery("$q");
   if(!$rs)
      echo json_encode('{"success":false, "message":"' . $u->error() . '"}');
   else 
         echo json_encode('{"success":true, "message":"Done!"}');

   break;

      case "getreceipts":
         $accountId= $_REQUEST["accountId"];  
         // DATE_FORMAT(b.dateTimestamp, '%d-%m-%Y')
         $receipt=$u->query(" select DATE_FORMAT(a.entryDate, '%d/%m/%Y') 'entryDate' , DATE_FORMAT(a.receiptDate, '%d/%m/%Y') 'receiptDate',
         case  when a.mode = 0 then 'Cash'   when a.mode = 1 then 'Bank' when a.mode = 2 then 'Cheque'  end as 'mode', amount 'amount', remarks 'remarks' 
         from  receipts a  WHERE accountId =$accountId");
            if($receipt )
            {
               $party=$u->rawQuery("SELECT printName,address,mobile FROM accounts WHERE id=$accountId");
               if($party && mysqli_num_rows($party)>0)
                      $party=mysqli_fetch_array($party,MYSQLI_ASSOC); 
               echo '{
                      "party": '. json_encode($party) .',
                      "receipt": '. $receipt .'
                     }';
              
            }
        break;

        case "deletereceipt":
         $response=[
            "success" => false,
            "message" => ""
         ];
          if($u->rawQuery("DELETE FROM receipts WHERE vchrNo   = ". $_REQUEST["vchrNo"] .";")){
             $response["success"]=true;
             $response["message"]="Receipt deleted successfuly!";
          }
          else{
            $response["success"]=false;
            $response["message"]=$u->error();

          }
            echo json_encode($response);  
         break;

        case "receiptsingleentrylist":
         $fromDate=$_REQUEST["from"];
         $toDate=$_REQUEST["to"];

         $rs= $u->query("
         select  a.vchrNo 'vchrNo',a.accountId 'accountId', b.name 'Name',  DATE_FORMAT(a.receiptDate, '%d/%m/%Y') 'receiptDate',
         case  when a.mode = 0 then 'Cash'   when a.mode = 1 then 'Bank' when a.mode = 2 then 'Cheque' when a.mode = 3 then 'Waive off' end as 'mode', amount 'amount', remarks 'remarks' 
         from  receipts a 
         left join accounts b 
         ON a.accountid = b.id
         where  DATE_FORMAT(a.receiptDate, '%Y-%m-%d')   between  '$fromDate'
         and   '$toDate' 
         order by a.receiptDate desc,a.accountid ;");
        echo  $rs;  // Array of objects
      break;  
      






///////////////////////////////////////// P A Y M E N T S //////////////////////////////////////////////         
         case "getpayment":
             echo $u->query("SELECT accounts.name accountName,payments.* FROM payments,accounts WHERE accounts.id=payments.accountId AND  vchrNo=". $_REQUEST["vchrNo"]);
         break;  


         case "getpayments":
            $accountId= $_REQUEST["accountId"];  
            // DATE_FORMAT(b.dateTimestamp, '%d-%m-%Y')
            $payment=$u->query(" select DATE_FORMAT(a.entryDate, '%d/%m/%Y') 'entryDate' , DATE_FORMAT(a.paymentdate, '%d/%m/%Y') 'paymentDate',
            case  when a.mode = 0 then 'Cash'   when a.mode = 1 then 'Bank' when a.mode = 2 then 'Cheque' when a.mode = 3 then 'Waive off' end as 'mode', amount 'amount', remarks 'remarks' 
            from  payments a  WHERE accountId =$accountId");
               if($payment ){
                  $party=$u->rawQuery("SELECT printName,address,mobile FROM accounts WHERE id=$accountId");
                  if($party && mysqli_num_rows($party)>0)
                         $party=mysqli_fetch_array($party,MYSQLI_ASSOC); 
                  echo '{
                         "party": '. json_encode($party) .',
                         "payment": '. $payment .'
                        }';
                 
               }
           break;
   
           case "paymentsingleentrylist":
            $fromDate=$_REQUEST["from"];
            $toDate=$_REQUEST["to"];
            
            $rs= $u->query("
            select  a.vchrNo 'vchrNo',a.accountId 'accountId', b.name 'Name',  DATE_FORMAT(a.paymentDate, '%d/%m/%Y') 'paymentDate',
            case  when a.mode = 0 then 'Cash'   when a.mode = 1 then 'Bank' when a.mode = 2 then 'Cheque'  end as 'mode', amount 'amount', remarks 'remarks' 
            from  payments a 
            left join  accounts  b
            ON a.accountId=b.id
            where   DATE_FORMAT(a.paymentDate, '%Y-%m-%d')  between  '$fromDate' 
            and   '$toDate' 
            order by a.paymentDate desc,a.accountid ;
           ");
           echo  $rs;  // Array of objects
         break;  
         
   
         
         case "deletepayment":       
               $response=[
                  "success" => false,
                  "message" => ""
               ];
                if($u->rawQuery("DELETE FROM payments WHERE vchrNo   = ". $_REQUEST["vchrNo"] .";")){
                   $response["success"]=true;
                   $response["message"]="Payment deleted successfuly!";
                }
                else{
                  $response["success"]=false;
                  $response["message"]=$u->error();
      
                }
                  echo json_encode($response);  

            break;
   
/////////////////////////////////// A C C O U N T //////////////////////////////////////////////////////////
        case "saveaccount":
            $data=$_REQUEST['data'];
             $str=getParams($data); 
             $rs=$u->rawQuery("INSERT INTO accounts VALUES$str");
               if($rs)
               echo '{"success":true,"message":"Account added successfully!"}'; 
                else
              echo '{"success":false,"message":"' . $u->error() . '"}'; 
        break;
              
    case "deleteaccount":
          $rs= $u->rawQuery("DELETE FROM accounts WHERE id = ". $_REQUEST["id"] .";");
           if($rs)
            echo '{"success":true,"message":"Account deleted successfuly!"}';
            else
           echo '{"success":false,"message":"'. $u->error().'"}';
        break;
        
    case "updateaccount":
               $data=$_REQUEST['data'];
               $id = $data["id"];     
                $name = $data["name"]; 
               $q=  getUpdateQuery("accounts",$data,array("action","id"),"id=$id");
              
                    $rs=$u->rawQuery("SELECT 1 FROM accounts WHERE name LIKE '$name' AND id != $id;");
                    if(mysqli_num_rows($rs)>0){
                       echo '{"success":false,"message":"An Account with the same name already exists!"}';
                    }
                    else{
                       $rs=$u->rawQuery("$q");
                       if($rs)
                        echo '{"success":true,"message":"Account updated successfuly!"}';
                       else {
                          $err=mysqli_error($u->getConnection());
                       echo "{'success':false,'message':'$err'}";
                        }
                      }
        
        
                  break; 
   /*               
      case "accountlistname":
         $key= $_REQUEST["key"];       // SALE 6  , PURCHASE 7
         if(!isSet($_REQUEST["type"]))
         $rs= $u->query("SELECT * from accounts where name LIKE '$key%';");
         else{
            $type=$_REQUEST["type"];     
          $rs= $u->query("SELECT * from accounts where type=$type AND  name LIKE '$key%';");
         }
        echo '{"values":'. $rs .'}';
      break;
   */      
      
        case "getallaccounts":
         echo $u->getAllAccounts();
      break;



      case "getallitempromotions":
         echo $u->getAllItemPromotions();
         break;

       case "getallreceiptpromotions":
            echo $u->getAllReceiptPromotions();
            break;

 ///////////////////////////////////////// A C C O U N T    L E D G E R //////////////////////////////////
 
 
 case "accountledger":
     $accountId=$_REQUEST["accountId"];
     $party=$u->query("SELECT * FROM accounts WHERE id=". $accountId.";");
     $accountLedger=$u->query("SELECT * FROM account_ledger WHERE accountId=". $accountId." ORDER BY date ASC;");

     echo '{
         "party": ' . $party. ',
         "accountLedger":  '.$accountLedger.' 
            }';

   break;


////////////////////////////////////////////// I T E M    L E D G E R ////////////////////////////////////   


case "itemledger":
   $itemId=$_REQUEST["itemId"];
  $item=$u->query("SELECT * FROM items WHERE id=". $itemId);
   $accountLedger=$u->query("SELECT accounts.name AS party, item_ledger.* FROM item_ledger,accounts  WHERE accounts.id=item_ledger.accountId AND item_ledger.itemId=". $itemId);

   echo '{
       "item": ' . $item. ',
       "itemLedger":  '.$accountLedger.' 
          }';

 break;

 ///////////////////////////////////D A I L Y      T R A N S A C T I O N S  //////////////////////////////////////

 case "transactionslist":
   $fromDate=$_REQUEST["from"];
   $toDate=$_REQUEST["to"];
   $rs= $u->query("select accounts.name AS name, transactions.* 
    from transactions 
   left join accounts 
   ON transactions .accountid = accounts.id
   where DATE_FORMAT(transactions.Date,'%Y-%m-%d') between  '$fromDate'
   and   '$toDate' 
   order by transactions.Date ASC,transactions.accountid ;
  ");
  echo  $rs;  // Array of objects
break;  


 /////////////////////////////////////D A S H B O A R D  //////////////////////////////////////////

     case "dashboardinfo":
      $accountCount=$u->query("SELECT count(*) accountCount FROM accounts");
      
      $productCount=$u->query("SELECT count(*) productCount from items");
      
      $salesCount=$u->query("SELECT count(*) salesCount from sales where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
      $salesAmount=$u->query("select IFNULL(ceil(SUM(a.netamount)),0) salesAmount from sales_summary a LEFT JOIN  sales b   on a.transactionId=b.id 
      where DATE_FORMAT(b.dateTimestamp, '%Y%m%d') = DATE_FORMAT(CURRENT_DATE, '%Y%m%d')");
      
      $purchaseCount=$u->query("SELECT count(*)  purchaseCount from purchase where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
      $purchaseAmount=$u->query("select  IFNULL(ceil(SUM(a.netamount)),0) purchaseAmount from purchase_summary a LEFT JOIN  purchase b   on a.transactionId=b.id 
      where DATE_FORMAT(b.dateTimestamp, '%Y%m%d') = CURRENT_DATE");
      
      $receiptCount=$u->query("SELECT count(*) receiptCount from receipts where DATE_FORMAT(receiptDate, '%Y%m%d') = CURRENT_DATE");
      $moneyIn=$u->query("select case  when mode = 0 then 'Cash'   when mode = 1 then 'Bank' when mode = 2 then 'Cheque'  end as 'mode',sum( ceil(amount) ) receiptAmount from 
      receipts   where DATE_FORMAT(receiptDate, '%Y%m%d') = CURRENT_DATE  group by mode");
      
      $paymentCount=$u->query("SELECT count(*) paymentCount from payments where DATE_FORMAT(paymentDate, '%Y%m%d') = CURRENT_DATE");
      $moneyOut=$u->query("select case  when mode = 0 then 'Cash'   when mode = 1 then 'Bank' when mode = 2 then 'Cheque'  end as 'mode',sum( ceil(amount) ) paymentAmount from 
      payments   where DATE_FORMAT(paymentdate, '%Y%m%d') = CURRENT_DATE group by mode");
      
      echo '{
         "accountCount":   ' .$accountCount. ',
         "productCount":   ' .$productCount.', 
         "salesCount":     ' .$salesCount. ',
         "salesAmount":    ' .$salesAmount.' ,
         "purchaseCount":  ' .$purchaseCount. ',
         "purchaseAmount": ' .$purchaseAmount.' ,
         "receiptCount":   ' .$receiptCount. ',
         "moneyIn":        ' .$moneyIn.' ,
         "paymentCount":   ' . $paymentCount. ',
         "moneyOut":       ' .$moneyOut.' 
            }';
             
             
        break;

        case "getsettings":
               //Default Value
            /*   
               $response=[
               "linesPerPage"     =>  46, // Maximum number of items to be printed on a page
               "autoApplyGst"	   =>  0, // 0->Manually calculate and process gst. 1->Automatic  
               "autoApplyDiscount"=>  0, // 0->Manually calculate and process discount. 1->Automatic  
               "overridePrice"    =>  1, // 1 ->Allow overwriting price of items in sale form.   0-> Do not allow 
               "showCurrencyNotes" =>  0, // 0-> Do not show currency notes in sales form. 1->Show
               "fontSize"	         =>  5,
               "menuPosition"     =>  0,  // 0 ->Left ,  1->Right ,  2->Top
               "cashHistory"   	=>  -1  //Never Delete Cash History

               ];
               
               $settings=$u->rawQuery("SELECT  * from settings");
               
               if($settings )
               {
                  while  ( $row=mysqli_fetch_array($settings,MYSQLI_ASSOC) ) 
                  {
                     $k=$row["optionName"];
                     $response[$k]= $row["value"];
                    
                  }
               
               }
                 */ 
               if($keys= $u->queryObject("SELECT * FROM `key_configuration`"))
                $response["keyConfiguration"]=$keys;
               if($backups= $u->queryObject("SELECT * FROM backups ORDER BY date DESC;"))
                $response["backups"]=$backups;
                if($settings= $u->queryObject("SELECT * FROM settings;"))
                $response["settings"]=$settings;

               echo json_encode($response);
           
         break;
        
         case "init":
            $response=[
               "success"     =>  false, // Maximum number of items to be printed on a page
               "message" => ""
                ];
            
            if ($_REQUEST["days"] >= 0 ) // 0 Delete all records except of today
            {
               $q="delete from sales where datetimestamp <  DATE_SUB(CURDATE(), INTERVAL " . $_REQUEST["days"] . " DAY) and exists ( select 1 from accounts where upper(name)='CASH' and id=sales.accountId )";
               $response["success"] = $u->rawQuery($q) ;
               $response["message"] = mysqli_affected_rows($u->getConnection()) ;
            }
            else
            {
               $response["success"] = false;
               $response["message"] = "Deletion not executed.";
            }
            echo json_encode($response);;
         break;

        case "saveitem":
         $data=$_REQUEST['data'];
            // $str=getParams($data); 
            // $rs=$u->rawQuery("INSERT INTO accounts VALUES$str");
             
         $vals=getParams($data);
         $rs=$u->rawQuery("INSERT INTO items values $vals");
        if($rs)
         echo '{"success":true,"message":"Data entered successfuly!"}';
         else{
            $err=mysqli_error($u->getConnection());
         echo '{"success":false,"message":"'.$err.'"}';
          }
        break;

        case "deleteitem":
         $rs= $u->rawQuery("DELETE FROM items WHERE id = ". $_REQUEST["id"] .";");
         if($rs)
            echo '{"success":true,"message":"Item deleted successfuly!"}';
         else
            echo '{"success":false,"message":"Error!"}';
         break;

    case "updateitem":
      $data=$_REQUEST['data'];
      $id=$data["id"];
      $name=$data["name"];
      $q=  getUpdateQuery("items",$data,array("action","id"),"id=$id");

      $rs=$u->rawQuery("SELECT 1 FROM items WHERE name LIKE '$name' AND id != $id;");
      if(mysqli_num_rows($rs)>0){
         echo '{"success":false,"message":"An item with the same name already exists!"}';
      }
      else{
         $rs=$u->rawQuery("$q");
         if($rs)
          echo '{"success":true,"message":"Item updated successfuly!"}';
         else {
            $err=mysqli_error($u->getConnection());
         echo "{'success':false,'message':'$err'}";
          }
        }
      //  echo "Qr: "  . $q;    
      break;

       case "updatesettings":
         $id = $_REQUEST["id"];     
         $gst = $_REQUEST["gst"]; 
         $discount = $_REQUEST["discount"];
         $priceOverride = $_REQUEST["priceOverride"];
         $showCurrencyNotes = $_REQUEST["showCurrencyNotes"];
         $fontsize = $_REQUEST["fontsize"];
         $Menuposition = $_REQUEST["Menuposition"];
         $newPswd = $_REQUEST["newPswd"];
         $confirmPswd = $_REQUEST["confirmPswd"];
         
         $q="UPDATE SETTINGS SET 
            autoApplyGst=$gst
            autoApplyDiscount=$discount
            overridenPrice=$priceOverride
            showCurrencyNotes=$showCurrencyNotes
            fontSize=$fontsize
            menuPosition=$Menuposition;";
          $rs= $u->rawQuery($q);
           // $rs=mysqli_query($con,"$q");
            if($rs)
                echo '{"success":true,"message":"Settings updated successfuly!"}';
            else 
            {
               $err=mysqli_error($u->getConnection());
               echo "{'success':false,'message':'$err'}";
            }
            $u->closeConnection();  
       break; 

 case "updatekeyconfiguration":
         $options=$_REQUEST['keys'];
         $str="";
         $index=0;
         foreach ($options as $row){    /// Fix 
             if($index>0)
              $str.=",";
              $str.= getParams($row); 
              $index++;             
         }
       
         $q="
         INSERT into `key_configuration` 
         VALUES $str 
        ON DUPLICATE KEY UPDATE
         functionalityCode= VALUES(functionalityCode),
         functionality= VALUES( functionality);
         ";
       $response=[
          "success" => false,
          "message" => ""
       ];  
         if($u->rawQuery($q)){
            $response["success"]=true;
            $response["message"]="Config Updated successfully!";
            }
         else 
          $response["message"]=$u->error();
         echo json_encode($response);
   break;

 case "updateoptions":
     
         $options=$_REQUEST['options'];
        // $options=$_REQUEST['options'];
         
         $str="";
         $index=0;
         foreach ($options as $row){
             if($index>0)
              $str.=",";
              
              $str.= getParams($row); 
              $index++;             
         }
       
         $q="
         INSERT into `settings` 
         VALUES $str 
        ON DUPLICATE KEY UPDATE
       optionName= VALUES(optionName),
       value = VALUES(value);
         ";
        
       $response=[
          "success" => false,
          "message" => ""
       ];  
         if($u->rawQuery($q)){
          $response["success"]=true;
          $response["message"]="Settings Updated successfully!";
         }
         else 
         $response["message"]=$u->error();
         
         echo json_encode($response);
 
   break;
          
         


               //dar This is not Bulk Insert
   
  case "savepayment":
                  $payment=json_decode($_POST['paymentData']);
                  // echo  $salesDetails[0]->;
                  $str="";
                  $next=0;
                     
                  foreach ($payment as $row) //Preparing In Clause Here
                  {
                        if ($next)
                           $str .= ",";
                        if  ( strtotime($row->paymentDate) != strtotime(date("Y-m-d",time())))
                        {
                              $str .= " concat($row->accountId,DATE_FORMAT('$row->paymentDate','%d/%m/%Y')) ";
                              $next=1;
                        }
                  }
                  $err=false;
                  $index=0;
                  $rs=[];
               
                  if ( strlen($str))
                  {
                        $select= "select a.accountid accountId,  a.date date
                        from 
                        (select accountId, max(paymentdate) date from payments";
                        $where=" where concat(accountid,DATE_FORMAT(paymentdate, '%d/%m/%Y') )";
                        $in = " in( " . $str . ")";
                        $groupby= "  group by accountId,DATE_FORMAT(paymentdate, '%d/%m/%Y') ) a ";
                        $orderby= "order by a.accountId,a.date;";
                        $q = $select . $where .$in .$groupby . $orderby ; 
                        $rs= json_decode($u->query($q)); // We have no mechanisim for now to check if the failed.
                  
                  }
                  
                  
                  $str="";
                  $found=false;
                  $prevaccountId=-1;
                  $prevpaymentDate=-1;
                  $addsecondsintoday=0;
                  $addsecondsinmaxdate=0;
                  foreach ($payment as $row) //Read All payments 
                  {
                        $accountId=$row->accountId;
                        $paymentDate= strtotime($row->paymentDate);
                        if  ( $paymentDate == strtotime(date("Y-m-d",time()))) //The payment is received and recorded on the same day (i.e today) -- There is no time in $row->paymentDate
                        {
                              $addsecondsinmaxdate=0; // Reset $addsecondsinmaxdate
                              if($accountId != $prevaccountId )
                              {
                                    $prevaccountId = $accountId ;
                                    $addsecondsintoday=0;
                              }
                              $addsecondsintoday++;
                              $row->paymentDate=date("Y-m-d H:i:s",time()+$addsecondsintoday);
                     
                        }
                        else // //The payment was received earlier but is recorded today -- There is no time in $row->paymentDate
                        {
                           
                           $addsecondsintoday=0;  // Reset $addsecondsintoday
                           foreach($rs as $r) // Is there  an entry of this account with same date
                              {
                                    $maxDate= strtotime(explode(" ",$r->date)[0]);
                                    
                                    if($r->accountId==$accountId && $maxDate==$paymentDate)
                                    {
                                          if ($prevaccountId !=  $accountId)
                                          {                
                                                $addsecondsinmaxdate=0;
                                                $prevaccountId =  $accountId;
                                          }
                                          else if (($prevpaymentDate !=  $paymentDate))
                                          {
                                             $addsecondsinmaxdate=0;
                                             $prevpaymentDate =  $paymentDate   ;
                                             
                                          }
                                          $addsecondsinmaxdate++;
                                          $row->paymentDate=date("Y-m-d H:i:s",strtotime($r->date)+$addsecondsinmaxdate);
                                          $found=true;
                                          // Break the loop here
                                    }
                              }
                              if(!$found) // No entry is found in the payment table for this customer on this date
                              {
                                    
                                    if ($prevaccountId !=  $accountId)
                                    {                
                                          $addsecondsinmaxdate=0;
                                          $prevaccountId =  $accountId;
                                          $prevpaymentDate =  $paymentDate   ;
                                    }
                                    else if (($prevpaymentDate !=  $paymentDate))
                                    {
                                       $addsecondsinmaxdate=0;
                                       $prevpaymentDate =  $paymentDate   ;
                                    }
                                    $addsecondsinmaxdate++;   
                                    $row->paymentDate= date("Y-m-d H:i:s",strtotime($row->paymentDate)+(22*60*60)+$addsecondsinmaxdate);  
                              }
                        }
                        $found=false;
                        if($index>0)
                              $str.=",";
                        $str.= getParams($row); 
                        $index++;    
                  } // All payment are read and time added
                 $response=[
                     "success" => false,
                     "message" => ""
                 ];
                
                 if(!$u->rawQuery("INSERT INTO payments VALUES$str;")) {
                 $response["success"]=false;
                 $response["message"]=$u->error();
                }
                   else{
                     $response["success"]=true;
                     $response["message"]="Done..!";
                   }
                   echo json_encode($response);
               
               
               break;
      
         case "updatepayment":
                  $payment=json_decode($_POST['paymentData']);
                  $vchrNo = $payment->vchrNo;     
                  $q=  getUpdateQuery("payments",(array)$payment,array("vchrNo","accountId"),"vchrNo=$vchrNo");
                 
                  $rs=$u->rawQuery("$q");
                  if(!$rs)
                     echo json_encode('{"success":false, "message":"' . $u->error() . '"}');
                  else 
                        echo json_encode('{"success":true, "message":"Done!"}');
 
   break;

      }

}


 function getParams($arr){
   $str="(";
   $ct=0;
   foreach($arr as $key => $val){
      if($key!="action"){   //  $key!="action"
         
           if(gettype($val) != 'integer' && $val=="")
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

 $str =$str . ")";
 return $str;
 }


 function getUpdateQuery($tableName,$arr,$exclude,$condition){
   $str="UPDATE $tableName SET ";
   $ct=0;
   foreach($arr as $key => $val){
      if(!in_array($key,$exclude)){   
               if(gettype($val) != 'integer' && $val=="")
               $val='NULL';
               else
               $val="'$val'"; 
               if($ct==0)
               $str = $str . "$key=" . $val . "";
            else 
               $str = $str . ",$key=" . $val . "";
           $ct++;

      }
  }

 $str =$str . " WHERE $condition;";
 return $str;
 }
  

  function getNewSaleOrPurchaseNumber($u,$tableName){
         $rs=$u->rawQuery("select MAX(id) from $tableName where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
         if($rs && mysqli_num_rows($rs)>0){
            $row = mysqli_fetch_array($rs);
            if($row && $row[0]>0){
               $vno=$row[0];
               $vno=substr($vno,8);
               $vno++;  
            }
         }

      if(!isSet($vno))
         $vno=date("Ymd",time()) . "1";
         else 
         $vno=date("Ymd",time()) . $vno;
         return $vno;
  }
  
  function getNewSaleNumber($u){
    return getNewSaleOrPurchaseNumber($u,"sales");
  }
  function getNewPurchaseNumber($u){
   return getNewSaleOrPurchaseNumber($u,"purchase");
  }

  

?>
