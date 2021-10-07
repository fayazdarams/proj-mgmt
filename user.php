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

     // $hash=$User::encrypt($hash);  
     // $id=$User::encrypt($id);
      //$sessionValue=User::decrypt($sessionValue);
      $databaseHost=User::decrypt($_COOKIE["d_h"]); 
      $databaseUser=User::decrypt($_COOKIE["d_u"]);
      $databasePasswd=User::decrypt($_COOKIE["d_p"]);  
      $databaseName=User::decrypt($_COOKIE["d_n"]); 

    if( ! ($this->con=@mysqli_connect($databaseHost, $databaseUser,$databasePasswd) ) )
        return false;
      if (! (mysqli_select_db($this->con,$databaseName)) ) 
        return false;
      return true;
    }
  else 
     return false;  //die("Invalid cookies");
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


function loginWithUsernamePassword($uname,$pswd){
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
          $uname= hash("sha256",$uname);
        //  $q="update auth set loggedIn=1  WHERE username='".$uname."' and  password = '".$hash."';";
        //  $s= mysqli_query($this->con,$q);
         // $ct = mysqli_affected_rows($this->con);
        // if($s){
          $q="SELECT id, 
          DATE_FORMAT(IFNULL(validUpTo,CURRENT_DATE+100), '%Y%m%d')  validUpTo ,
          databaseHost,
          databaseUser,
          databasePassword,
          databaseName
          from auth WHERE usernameEnc='" .$uname. "' AND password='" . $hash ."';";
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
                   // setcookie("usr_h", $hash, time() + (43200), "/"); // 86400 = 1 day
                   //  $hash=$User::encrypt($hash);  
                    $id=User::encrypt($id);
                   // $sessionValue=User::encrypt($sessionValue);
                    $databaseHost=User::encrypt($databaseHost); 
                    $databaseUser=User::encrypt($databaseUser);
                    $databasePasswd=User::encrypt($databasePasswd);  
                    $databaseName=User::encrypt($databaseName); 
                    setcookie("usr_i", $id, time() + (43200), "/");
                    setcookie("usr_s", $sessionValue, time() + (43200), "/");
                    setcookie("d_h",  $databaseHost, time() + (43200), "/"); 
                    setcookie("d_u", $databaseUser, time() + (43200), "/"); 
                    setcookie("d_p",  $databasePasswd, time() + (43200), "/"); 
                    setcookie("d_n",  $databaseName, time() + (43200), "/"); 
                    $response["verified"]=true; 
                    $response["message"]="Login successful!";
                 }
                                                              
            }
             else 
                $response["message"]="Invalid credentials!";
                
          } 
          else {
          $response["message"]=$this->error();
        }
    
         echo json_encode($response);
}

function logout(){
  $response=[
    "success" => false,
    "redirect" => ""
  ];
  $id=$_COOKIE["usr_i"];
  $id=User::decrypt($id);
  $q="DELETE FROM sessions WHERE userId='".$id."';";
    if($this->authWithCookies() && $res=$this->rawQuery($q)){
      $this->clearCookies();
      $response["success"]=true;
      $response["redirect"]="https://www.google.com";
    }
    return json_encode($response);

}
/*
function getExpiryDate(){
  $id=$_COOKIE['usr_i'];
  $id=User::decrypt($id);
  if($res= $this->rawQuery("SELECT validUpTo FROM auth WHERE id='$id'")){
    if(mysqli_num_rows($res)>0)
    return  mysqli_fetch_array($res,MYSQLI_ASSOC)["validUpTo"];
  }
  else
     return "";
}
*/
function getAuthData(){
  if(!isset($_COOKIE['usr_i']))
     return false;
  $id=$_COOKIE['usr_i'];
  $id=User::decrypt($id);
  if($res= $this->rawQuery("SELECT * FROM auth WHERE id='$id'")){
    if(mysqli_num_rows($res)>0)
    return  mysqli_fetch_array($res,MYSQLI_ASSOC);
  }
  else
     return false;
}

function updatePassword($masterPassword, $oldPassword, $newPassword, $confirmPassword){
  $id=$_COOKIE['usr_i'];
  $id=User::decrypt($id);
 // $oldPassword=$_REQUEST["oldPswd"];
 // $newPassword=$_REQUEST["newPswd"];
 // $confirmPassword=$_REQUEST["confirmPswd"];
    
   if ( strcmp( $newPassword, $confirmPassword)){
        return '{"success":false,"message":"New Password does not match with confirm password"}';
     }
     else if(! strcmp( $oldPassword, $newPassword))
     return '{"success":false,"message":"New Password and Old password can\'t be same"}';
   else
   {
     $oldPassword = hash("sha256", $oldPassword);
     $newPassword = hash("sha256", $newPassword);
     $masterPassword = hash("sha256", $masterPassword);
      //// Check if the master password is valid
        if($res= $this->rawQuery("SELECT 1 FROM auth WHERE id='$id' AND masterPassword='$masterPassword'")){
            if(mysqli_num_rows($res)==0)
            return '{"success":false ,"message":"Invalid Master Password"}';
        }else
        return '{"success":false ,"message":"Q err"}';


        $q="update auth set password = '". $newPassword."'  WHERE id='".$id."' and  password = '".$oldPassword."' AND masterPassword='".$masterPassword."';";
         $res= $this->rawQuery($q);
        $ct=mysqli_affected_rows($this->getConnection());
       if($res) {  // If query succ
              if($ct==1){
                $this->logout();
                return '{"success":true ,"message":"Password changed successfully!"}';
               }    
              else
                return '{"success":false ,"message":"Invalid Old password"}';
       }
       else 
       return $this->error();
           
       
   }

}


function authWithCookies(){
   if(! (isset($_COOKIE["usr_i"]) && isset($_COOKIE["usr_s"])))
      return false;
  $u=$_COOKIE["usr_i"];   // user id
  $v=$_COOKIE["usr_s"];    /// user session
  $u=User::decrypt($u);
  //$v=User::decrypt($v);
       if ( $res= $this->rawQuery("SELECT * from sessions WHERE userId='".$u."' AND value='". $v ."';")){
           $count=mysqli_num_rows($res);
           $row=false;
            if($count>0)
              $row=mysqli_fetch_array($res,MYSQLI_ASSOC);
           return $row;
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
    setcookie("usr_s", "", time() - (43200), "/"); // 86400 = 1 day
    setcookie("usr_i", "", time() - (43200), "/");
    setcookie("d_h", "", time() - (43200), "/"); 
    setcookie("d_u", "", time() - (43200), "/"); 
    setcookie("d_p", "", time() - (43200), "/"); 
    setcookie("d_n",  "", time() - (43200), "/"); 

   }

   public static $ciphering = "AES-128-CTR";
   public static $encryption_iv = '1234567891011121';
   public static $encryption_key = '_cookiesKey_';
   public static function encrypt($str){
   // $iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;
    $encryption = openssl_encrypt($str, User::$ciphering,User::$encryption_key, $options,  User::$encryption_iv);
    return $encryption;
    }
    
    public static function decrypt($str){
    //$iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;
    $encryption = openssl_decrypt($str,  User::$ciphering, User::$encryption_key, $options,  User::$encryption_iv);
    return $encryption;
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

function queryObject($q){          // Perfect
  $arr=[];
  if($result = mysqli_query($this->con,$q))
     while($row=mysqli_fetch_array($result,MYSQLI_ASSOC)) 
      array_push($arr,(object)$row);
  return $arr;              // RETURNS an array of Objects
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

function errno(){
  return mysqli_errno($this->con);
}

   function getConnection(){
     return $this->con;
   }
   
   function closeConnection(){
    if ($this->con)
           mysqli_close($this->con);
 
  }


}
