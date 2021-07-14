<?php

class User{

public $con;

  function __construct(){

  }
  
  function initConnection(){
    //  echo hash("sha256","admin");
    $this->con=mysqli_connect("127.0.0.1","root","");
  //  if($this->con)
  //  echo  "Connection successful<br>";
  //  else
   //   echo "Failed to connect<br>";

  }
   function login($u,$p){
     // echo "$u $p";
       mysqli_select_db($this->con,"test");
       $res= mysqli_query($this->con,"SELECT * from auth WHERE username='".$u."' AND password='". hash("sha256",$p) ."';");
        $count=mysqli_num_rows($res);
         if($count>0)
             echo "Exists";
         else
            echo "Invalid cred...";    
         
   }

}

?>

