<?php

class User{

public $con;

  function __construct(){
    $this->initConnection();
  }
  function __destruct(){
    $this->closeConnection();
  }
  
  function initConnection(){
    //  echo hash("sha256","admin");
    $this->con=mysqli_connect("localhost","root","");
    mysqli_select_db( $this->con,"test");
    date_default_timezone_set("Asia/Kolkata");
  //  if($this->con)
  //  echo  "Connection successful<br>";
  //  else
   //   echo "Failed to connect<br>";

  }
function loginWithUsernamePassword($u,$p)
{
          $hash = hash("sha256",$p);
          if( (mysqli_select_db($this->con,"test")) ) 
          {
                if( $res= mysqli_query($this->con,"SELECT id, DATE_FORMAT(nvl(validUpTo,CURRENT_DATE+100), '%Y%m%d')  validUpTo from auth WHERE username='".$u."' AND password='". $hash ."';") )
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
                                ,"message" : "Error Occured! 404!"
                                ,"redirect" : ""
                          }';
                }
                else
                      return  
                      '{
                            "verified" : false
                            ,"message" : "Error Occured! Database could not be selected."
                            ,"redirect" : ""
                      }';  
         
}

   function authWithCookies()
   {
      if(! (isset($_COOKIE["usr_i"]) && isset($_COOKIE["usr_h"])))
         return false;

     $u=$_COOKIE["usr_i"];
     $p=$_COOKIE["usr_h"];
     if( mysqli_select_db($this->con,"test"))
     {
          if ( $res= mysqli_query($this->con,"SELECT 1 from auth WHERE id='".$u."' AND password='". $p ."';"))
          {
              $count=mysqli_num_rows($res);
              return  $count>0;
          }
          else
            return  FALSE;
     }
     else
          return  FALSE;
   }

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
function autocommit($v){
  mysqli_autocommit($this->con, $v);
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
    mysqli_close($this->con);
 
  }


}

?>

