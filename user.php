<?php
 date_default_timezone_set("Asia/Kolkata");
class User{

public $con;
public $defaultDatabaseHost;
public $defaultDatabaseUser;
public $defaultDatabasePassword;
public $defaultDatabaseName;

  function __construct($user=false){
   //  if($user)
   // $this->initUserConnection();
   // else 
   // $this->initConnection();
  }
  function __destruct(){
    $this->closeConnection();
  }
  
  
  function initUserConnection(){
    if(isset($_COOKIE["d_h"]) && isset($_COOKIE["d_u"]) && isset($_COOKIE["d_p"]) && isset($_COOKIE["d_n"])){
    if( ( $this->con=@mysqli_connect($_COOKIE["d_h"], $_COOKIE["d_u"],$_COOKIE["d_p"]) ) or die ("Can not connect to the default database server: " ))
    mysqli_select_db($this->con,$_COOKIE["d_n"]) or die ("Can not select default Database!" );
  }
  else die("Invalid cookies");
  }

  function initConnection(){
    //  echo hash("sha256","admin");
  
    $this->defaultDatabaseHost=getenv("DEFAULT_DATABASE_HOST");
    $this->defaultDatabaseUser=getenv("DEFAULT_DATABASE_USER");
    $this->defaultDatabasePassword=getenv("DEFAULT_DATABASE_PASSWORD");
    $this->defaultDatabaseName=getenv("DEFAULT_DATABASE_NAME");
             
    if(  ( $this->con=@mysqli_connect($this->defaultDatabaseHost, $this->defaultDatabaseUser,$this->defaultDatabasePassword) ) or die ("Can not connect to the default database server: " ))
          mysqli_select_db($this->con,$this->defaultDatabaseName) or die ("Can not select default Database!" );
           
    
    
 }
  /*
function loginWithUsernamePassword($uname,$pswd)
{
          $hash = hash("sha256",$pswd);
           $q="SELECT id, DATE_FORMAT(IFNULL(validUpTo,CURRENT_DATE+100), '%Y%m%d')  validUpTo from auth WHERE username='" .$uname. "' AND password='" . $hash ."';";

                if( $res= mysqli_query($this->con,$q) )
                {
                    
                        if ( $count=mysqli_num_rows($res) )
                        {
                              $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
                              
                              $diff= $row['validUpTo'] - date('Ymd') ;
                              
                                if($diff<1){
                               return  '{
                                  "verified" : false
                                  ,"expiryAlert" : true
                                  ,"message" : "Your Licence has expired"
                                  ,"redirect" : "pages/main.php"
                                  }'; 
                                }
                               else if($diff>0 && $diff<10){
                                setcookie("usr_h", $hash, time() + (43200), "/"); // 86400 = 1 day
                                setcookie("usr_i", $row["id"], time() + (43200), "/");
                                  return 
                                  '{
                                          "verified" : true
                                          ,"expiryAlert" : true
                                          ,"message" : "Your Licence is about to expire in ' . $diff . ' days"
                                          ,"redirect" : "pages/main.php"
                                    }'; 
                                }

                                else
                                {                 
                                  setcookie("usr_h", $hash, time() + (43200), "/"); // 86400 = 1 day
                                  setcookie("usr_i", $row["id"], time() + (43200), "/");
                                      return 
                                      '{
                                      "verified" : true
                                      ,"message" : "Login successful!"
                                      ,"redirect" : "pages/main.php"
                                      }';
                                }
                               
                          }
                        else
                              return 
                              '{
                                      "verified" : false
                                      ,"message" : "Invalid credentials!"
                                      ,"redirect" : ""
                                }';
                  }
                  else
                          return  
                         '{
                               "verified" : false
                                ,"message" : "'. $this->error().'"
                                ,"redirect" : ""
                          }';
               
         
}
*/

function loginWithUsernamePassword($uname,$pswd)
{
  $ct=0;   
  $databaseHost="";
  $databaseName="";
  $databaseUser="";
  $databasePasswd="";
  $response=[
    "verified" => false,
    "redirect" => "pages/main.php",
    "expiryAlert" => false
   ]; 
          $hash = hash("sha256",$pswd);
          $q="update auth set loggedIn=1  WHERE username='".$uname."' and  password = '".$hash."';";
          $s= mysqli_query($this->con,$q);
         // $ct = mysqli_affected_rows($this->con);
         if($s){
          $q="SELECT id, 
          DATE_FORMAT(IFNULL(validUpTo,CURRENT_DATE+100), '%Y%m%d')  validUpTo ,
          databaseHost,
          databaseUser,
          databasePassword,
          databaseName
          from auth WHERE username='" .$uname. "' AND password='" . $hash ."';";
           if($res= mysqli_query($this->con,$q)){
            if(($count=mysqli_num_rows($res))>0){
              $row = mysqli_fetch_array($res, MYSQLI_ASSOC);
              $id=$row["id"];
              $databaseHost=$row["databaseHost"];
              $databaseUser=$row["databaseUser"];
              $databasePasswd=$row["databasePassword"];
              $databaseName=$row["databaseName"];
              //$schemaName=$row["schemaName"];
              $createdOn=date("Y-m-d H:i:s",time());
              $validUpTo=date("Y-m-d H:i:s",time()+  (43200));
              $sessionValue=hash("sha256",$id.$hash.$createdOn);    //// CREATE NEW SESSION
              if($this->rawQuery("INSERT INTO sessions VALUES($id,'$sessionValue','$createdOn','$validUpTo');")){
                    setcookie("usr_h", $hash, time() + (43200), "/"); // 86400 = 1 day
                    setcookie("usr_i", $id, time() + (43200), "/");
                    setcookie("usr_s", $sessionValue, time() + (43200), "/");
                    setcookie("d_h",  $databaseHost, time() + (43200), "/"); 
                    setcookie("d_u", $databaseUser, time() + (43200), "/"); 
                    setcookie("d_p",  $databasePasswd, time() + (43200), "/"); 
                    setcookie("d_n",  $databaseName, time() + (43200), "/"); 
                $response["verified"]=true; 
                $response["message"]="Login successful!";
              }
                  
              /*
              $this->closeConnection();
              if( $this->con=@mysqli_connect($databaseHost, $databaseUser,$databasePasswd) )
                {
                  if (mysqli_select_db($this->con,$databaseName) ) 
                  {
                    setcookie("usr_h", $hash, time() + (43200), "/"); // 86400 = 1 day
                    setcookie("usr_i", $id, time() + (43200), "/");
                    setcookie("d_h",  $databaseHost, time() + (43200), "/"); 
                    setcookie("d_u", $databaseUser, time() + (43200), "/"); 
                    setcookie("d_p",  $databasePasswd, time() + (43200), "/"); 
                    setcookie("d_n",  $databaseName, time() + (43200), "/"); 
                        $response["verified"]=true; 
                        $response["message"]="Login successful!";
                  }
                  else
                  {
                      $response["verified"]=false;
                      $response["message"]="Can not select Database!";
                  }
                }
                else{
  
                  $response["verified"]=false;
                  $response["message"]="Can not connect to the database server. ErrorNo: " . mysqli_connect_errno() ;
                  
                }
                */
                                                        
            }
                else {
                $response["verified"]=false;
                $response["message"]="Invalid credentials!";
                }
          } 
          else {
          $response["verified"]=false;
          $response["message"]=$this->error();
        }
          
         }
         else 
         $response["message"]="Error";
         echo json_encode($response);
}

function logout(){
  $response=[
    "success" => false,
    "redirect" => ""
  ];
  $id=$_COOKIE["usr_i"];
  $pswd=$_COOKIE["usr_h"];
  $q="DELETE FROM sessions WHERE accountId='".$id."';";
   $res=$this->rawQuery($q);
   $ct = mysqli_affected_rows($this->con);
    if($res){
      $this->clearCookies();
      $response["success"]=true;
      $response["redirect"]="https://www.google.com";
    }
    echo json_encode($response);

}


function authWithCookies()
{
 // return true;
   if(! (isset($_COOKIE["usr_i"]) && isset($_COOKIE["usr_s"])))
      return false;

  $u=$_COOKIE["usr_i"];   // user id
  $v=$_COOKIE["usr_s"];    /// user session


 // $this->closeConnection();  //Close existing connection
 // $this->initConnection();   /// establish a new connection;
 // if( mysqli_select_db($this->con,"test"))
 // {
       if ( $res= $this->rawQuery("SELECT * from sessions WHERE accountId='".$u."' AND value='". $v ."';")){
           $count=mysqli_num_rows($res);
           $row=false;
            if($count>0)
              $row=mysqli_fetch_array($res,MYSQLI_ASSOC);
           return $row;
       }
       else
         return  FALSE;

}


/*
   function authWithCookies()
   {
      if(! (isset($_COOKIE["usr_i"]) && isset($_COOKIE["usr_h"])))
         return false;

     $u=$_COOKIE["usr_i"];
     $p=$_COOKIE["usr_h"];

    // if( mysqli_select_db($this->con,"test"))
    // {
          if ( $res= mysqli_query($this->con,"SELECT loggedIn from auth WHERE id='".$u."' AND password='". $p ."';"))
          {
              $count=mysqli_num_rows($res);
              $row=false;
               if($count>0)
                 $row=mysqli_fetch_array($res,MYSQLI_ASSOC);
              return $row && $row["loggedIn"];
          }
          else
            return  FALSE;
   
   }
*/


   function userNameExists($u){
   // mysqli_select_db($this->con,"test");
    $res= mysqli_query($this->con,"SELECT 1 from auth WHERE username='".$u."';");
    $count=mysqli_num_rows($res);
     if($count)
       return '{"exists" : true}';
       else
       return '{"exists" : false}';
   }

   function clearCookies(){
    setcookie("usr_h", "", time() - (43200), "/"); // 86400 = 1 day
    setcookie("usr_i", "", time() - (43200), "/");
    setcookie("d_h", "", time() - (43200), "/"); 
    setcookie("d_u", "", time() - (43200), "/"); 
    setcookie("d_p", "", time() - (43200), "/"); 
    setcookie("d_n",  "", time() - (43200), "/"); 

   }


   function getAllItems(){
    $q="SELECT * FROM items ORDER BY id DESC;";
     $res=$this->query($q);
    // return '{"items":' . $res . "}";  
      return $res;
 }
 function getAllAccounts(){
  $q="SELECT * FROM accounts ORDER BY `name` ASC;";
   $res=$this->query($q);
  // return '{"items":' . $res . "}";  
    return $res;
}

 function getAllItemPromotions(){
  $q="SELECT * FROM item_promotion;";
   $res=$this->query($q); 
    return $res;
}
function getAllReceiptPromotions(){
  $q="SELECT * FROM receipt_promotion;";
   $res=$this->query($q); 
    return $res;
}

   function query($q){          // ToDo  Fix JSon encoding
    $res="";
    if($result = mysqli_query($this->con,$q)){
        $sz= mysqli_num_rows($result);
      for($i=0;$i<$sz;$i++){
           $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
           if($i==0)
            $res =json_encode($row);
            else 
            $res =$res .  "," . json_encode($row);
         }
     }
   return  '[' . $res . "]";  
 }

 function rawQuery($q){
    return  mysqli_query($this->con,$q);
 }
 function rawMultiQuery($q){
  return  mysqli_multi_query($this->con,$q);
}
function autocommit($v){
  mysqli_autocommit($this->con, $v);
}
function beginTransaction(){
  mysqli_begin_transaction($this->con);
}
function commit(){
  mysqli_commit($this->con);
}
function rollback(){
  mysqli_rollback($this->con);
}

function error(){
  return mysqli_error($this->con);
}


   function getConnection(){
     return $this->con;
   }
   
   function closeConnection(){
    if ($this->con)
           mysqli_close($this->con);
 
  }


}

?>

