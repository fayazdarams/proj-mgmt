<?php 
include "user.php";
header("Cache-Control: no-cache");
  $u=new User(); 
   $u->clearCookies();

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
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="LoginPage" class="bg-gradient-primary">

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
                        <input data-first-focus=" " data-focus=" " data-field="uname" data-id="uname" autocomplete="google-stop-doing-this" class="form-control form-control-user" placeholder="Username" name="user" type="text" autofocus>
                    </div>
                    <div class="form-group">
                        <input  disabled="true" data-focus=" " data-field="pswd" data-id="pswd" class="form-control form-control-user" placeholder="Password" name="password" type="password" value="">
                    </div>
                    
                    <button disabled="true" data-focus=" " data-id="loginBtn" onclick="login()" class="btn btn-primary btn-user btn-block" type="button" name="btnlogin">Login</button>
                    <hr>
                   <div class="text-center">
                    <div data-id="messageBox" style="" class="medium"></div>
                  </div> 
                </form>
               <a href="NewUserForm.php">NewUser</a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>
  <?php

include "pages/DataForm.php";
?>

<script>

var LoginPage=new DataForm("LoginPage");

(function(){

   
  adjustPassword();
  adjustLogin();

  LoginPage.uname.onkeyup=function(){
  adjustPassword();
}
LoginPage.pswd.onkeyup=function(){
 adjustLogin();
}



})();

function adjustPassword(){
  if(LoginPage.uname.value.length>4)
     LoginPage.pswd._enable();
   else
     LoginPage.pswd._disable();

}

function adjustLogin(){
   if(LoginPage.pswd.value.length>4)
      LoginPage.loginBtn._enable();
   else
      LoginPage.loginBtn._disable();

}

function login()
{

LoginPage.sendJSON( "../busy/functions.php?action=login",LoginPage.getDataFieldsAsObject())
.then(function(response){
  var obj=response; 
       if(obj.verified){
           if(obj.expiryAlert)
             alert(obj.message);
          document.body.innerHTML="";   
          window.location=obj.redirect;
       }
       else{
        LoginPage.showError(obj.message);
       }

})
.catch(function(ex){
    console.log(ex);
});

}




</script>
  <!-- Bootstrap core JavaScript-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

 
  -->
</body>

</html>









