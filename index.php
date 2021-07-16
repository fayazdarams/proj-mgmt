<?php 
include "user.php";
  $u=new User();
   $u->initConnection();  
   $u->clearCookies();
   /*
   if( $u->authWithCookies()){
    $u->closeConnection();
    header("Location: pages/main.php");
    }
    $u->closeConnection();

    */
    

?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title></title>

  <!-- Custom fonts for this template-->
  <link href="../busy/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../busy/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-6 col-lg-6 col-md-8">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class=" shadow">
             
              <div class="">
                <div class="p-5">
                  <div class="text-center">
                  
                    <h1 class="h4 text-gray-900 mb-4" style="width:350px; display:block;"></h1>
                    
                  </div>
                  <form class="user" role="form" action="processlogin.php" method="post">
                    <div class="form-group">
                        <input id="uname" autocomplete="off" class="form-control form-control-user" placeholder="Username" name="user" type="text" autofocus>
                    </div>
                    <div class="form-group">
                        <input  disabled="true" id="pswd" class="form-control form-control-user" placeholder="Password" name="password" type="password" value="">
                    </div>
                    <div class="form-group">
                      <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                      </div>
                    </div>
                    <button disabled="true" id="loginBtn" onclick="login()" class="btn btn-primary btn-user btn-block" type="button" name="btnlogin">Login</button>
                    <hr>
                   <div class="text-center">
                    <div id="message" style="visibility:hidden;color:red;" class="medium"></div>
                  </div> 
                </form>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

<script>

(function(){

   
  adjustPassword();
  adjustLogin();

uname.onkeyup=function(){
  adjustPassword();
}
pswd.onkeyup=function(){
 adjustLogin();
}




})();

function adjustPassword(){
var pswd=document.getElementById("pswd");
var message=document.getElementById("message");
message.style.visibility="hidden";
      if(uname.value.length>4)
            pswd.removeAttribute("disabled");
        else
          pswd.setAttribute("disabled","true");

}

function adjustLogin(){
  var  uname=document.getElementById("uname");
var pswd=document.getElementById("pswd");
var loginBtn=document.getElementById("loginBtn");
var message=document.getElementById("message");
message.style.visibility="hidden";
      if(pswd.value.length>4)
            loginBtn.removeAttribute("disabled");
        else
          loginBtn.setAttribute("disabled","true");

}

function login(){
var uname=document.getElementById("uname");
var pswd=document.getElementById("pswd");
var message=document.getElementById("message");
var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      var obj=JSON.parse(this.responseText);
       if(obj.verified){
          uname.value="";
          pswd.value="";
          window.location=obj.redirect;
       }
       else{
         message.style.visibility="visible";
         message.innerHTML=obj.message;
       }
    }
  };
  xhttp.open("GET", "functions.php?action=login&uname="+uname.value+"&pswd="+pswd.value, true);
  xhttp.send();

}

/*
function verifyUsername(){
var uname=document.getElementById("uname");
var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
     
      var obj=JSON.parse(this.responseText);
      console.log(obj);
      var pswd=document.getElementById("pswd");
        if(obj.exists){
            pswd.removeAttribute("disabled");
        }
        else{
          pswd.setAttribute("disabled","true");
        }
    // document.getElementById("demo").innerHTML = this.responseText;
    }
  };
  xhttp.open("GET", "functions.php?action=verifyusername&uname="+uname.value, true);
  xhttp.send();

}
*/


</script>
  <!-- Bootstrap core JavaScript-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>
   -->
  <!-- Custom scripts for all pages
  
  <script src="../busy/js/sb-admin-2.min.js"></script>
  -->
</body>

</html>









