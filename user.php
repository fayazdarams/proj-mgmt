<?php

class User{

public $con;

  function __construct(){

  }
  
  function initConnection(){
    $this->con=mysqli_connect("127.0.0.1","root","");
    if($this->con)
    echo  "Connection successful<br>";
    else
      echo "Failed to connect<br>";

  }


}

?>

