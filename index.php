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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
   

  <!-- Custom styles for this template
  <link href="sb-admin-2.min.cssd" rel="stylesheet">
  -->

  <script>
     window.addEventListener('online',  function(){online();});
     window.addEventListener('offline', function(){offline();});
      function online(){
        $(".offline").remove();
      }
      function offline(){
        var offlineTag=document.createElement("DIV");
        offlineTag.setAttribute("style","width:100%;height:100%; background-color:rgba(0,0,0,0.5); position:fixed; top:0px; z-index:9999;");
        offlineTag.setAttribute("class","offline d-flex justify-content-center");
        offlineTag.innerHTML='<div class="text-warning text-center align-self-center"><i class="display-1 fa fw fa-exclamation-triangle"></i> <br><div class="m-3 display-4">No internet Connection!</div></div>';

        document.body.appendChild(offlineTag);
        offlineTag.focus();
      }
  </script>  

<style type="text/css">
  form.user .form-control-user {
    font-size: .8rem;
    border-radius: 10rem;
    padding: 1.5rem 1rem;
}
form.user .btn-user {
    font-size: .8rem;
    border-radius: 10rem;
    padding: .75rem 1rem;
}
body {
  background-color:#4e73df;
}
</style>  
</head>

<body  class="bg-gradient-primary">

  <div class="container" id="LoginPage">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-6 col-lg-6 col-md-8">

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class=" shadow">
             
              <div class="">
              <div data-id="progress" class="progress" style="visibility:hidden;border-radius:0px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                  </div>
                <div class="p-5">
                 
                  <form class="user" role="form" action="processlogin.php" method="post">
                    <div class="form-group">
                        <input data-first-focus=" " data-focus=" " data-field="uname" data-id="uname" autocomplete="google-stop-doing-this" class="form-control form-control-user" placeholder="Username" name="user" type="text" autofocus>
                    </div>
                    <div class="form-group">
                        <input  disabled="true" data-focus=" " data-field="pswd" data-id="pswd" class="form-control form-control-user" placeholder="Password" name="password" type="password" value="">
                    </div>
                    
                    <button disabled="true" data-focus=" " data-id="loginBtn" onclick="login()" class="btn btn-primary btn-user btn-block" type="button" name="btnlogin">Login</button>
                    <hr>
                   <div>
                    <div data-id="messageBox" style="" class="medium"></div>
                  </div> 
                </form>
                <div class="input-group-append" data-id="newUserOption">
                    <a  data-toggle="modal" data-backdrop="static"  data-target="#_NewUserForm" href="#"></i> Register as Demo User</a>
                    <a  data-toggle="modal" style="margin-left:120px" data-target="#_ForgotPassword" onclick="ForgotPassword.refresh(),(ForgotPassword.userName.value=LoginPage.uname.value)" href="#"></i> Forgot password</a>


                </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>
    <div class="balance-banner" data-id="balanceBanner" style=""></div>

           
  </div>
<!--------  MODAL
-->


<div class="modal fade mt-4" id="_NewUserForm" tabindex="-1" role="dialog"  aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                      <div class="modal-content">
                           
                            <div class="modal-bodyyyyy mx-10">
                            <!--  BODY-->   
                            

     <div style="max-width:600px;" class="container shadow card px-4 pb-0 pt-1">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="font-size:1.2em;">
   <b data-id="title">Registration Form for a new user </b>
   <hr>
  </div>
 </div>

    <fieldset class="cardb px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  </legend>
   

              <div class="col-8"> 
              <input  data-id="id" type="hidden"  data-field="id"  class="form-control form-control-sm" placeholder="">
              </div>  
    <div class="row m-1">
            <div class="col">Username</div>
              <div class="col-8"> 
              <input  data-id="userName"  data-focus=" " data-first-focus=" " data-field="userName" autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Password</div>
              <div class="col-8">
              <input  type="hidden"  data-field="usernameEnc" value="">
              <input data-id="password" data-focus="2" data-field="password" autocomplete="google-stop-doing-this"  type="password" class="form-control form-control-sm" placeholder="">
              <input  data-field="masterPassword" type="hidden" value="">
              
            </div>  
    </div>
    <div class="row m-1">
            <div class="col">Confirm Password</div>
              <div class="col-8">
              <input data-id="cnfrmPassword" data-focus="2" autocomplete="google-stop-doing-this"  type="password" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="col-8"> 
              <input  data-id="role" type="hidden"  data-field="role" value="0">
              </div>  
     <div class="col-8"> 
              <input  data-id="validUpTo" type="hidden"  data-field="validUpTo">
              </div> 
       <div class="col-8"> 
              <input  data-id="loggedIn" type="hidden" value="0" data-field="loggedIn">
              </div> 
         <div class="col-8"> 
              <input  data-id="storeNumber" type="hidden" value="0"  data-field="storeNumber">
              </div> 

    <div class="row m-1">
            <div class="col">Store Name  </div>
              <div class="col-8">
              <input  data-focus="3" data-id="storeName"  data-field="storeName" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="row m-1">
            <div class="col">Email</div>
              <div class="col-8">
              <input data-id="email" data-focus="2" data-field="email" type="email" autocomplete="google-stop-doing-this" class="form-control form-control-sm" placeholder="me@example.com">
               </div>  
    </div>
    <div class="row m-1">
            <div class="col">Mobile</div>
              <div class="col-8">
              <input data-id="mobile" data-focus="2"  data-field="mobile" autocomplete="google-stop-doing-this"  type="number" class="form-control form-control-sm" placeholder="">
              </div>  
    </div>
  
    <div class="row m-1">
            <div class="col">WhatsApp</div>
              <div class="col-8">
              <input data-id="whatsApp" data-focus="2" data-field="whatsApp" autocomplete="google-stop-doing-this"  type="number" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="col-8"> 
              <input  data-id="databaseUser" type="hidden"  data-field="databaseUser">
              </div> 
      <div class="col-8"> 
              <input  data-id="databasePassword" type="hidden"  data-field="databasePassword">
              </div> 
       <div class="col-8"> 
              <input  data-id="databaseName" type="hidden"  data-field="databaseName">
              </div> 
       <div class="col-8"> 
              <input  data-id="databaseHost" type="hidden"  data-field="databaseHost">
              </div> 
<hr>
   <div class="row mt-2 mr-2">
     <div class="col-6">
        </div>  
        <div class="col-6"> 
        <button data-dismiss="modal" data-id="_cancel" class="btn btn-warning">Cancel</button>           
       <button onclick="NewUserForm.submitForm()" data-focus=" "  data-id="submit" type="submit" class="btn btn-success">Submit</button>
      </div>
</div>
<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        


    </fieldset>

    <style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>


</div>


                            
 <!--  BODY END-->   
                  </div>


                            
                      </div>
                </div>
   </div>


<!--------  MODAL END -->
<!------------------------------------MODAL 2 START------------------>

<div class="modal fade mt-4" id="_ForgotPassword" tabindex="-1" role="dialog"  aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                      <div class="modal-content">
                           
                            <div class="modal-bodyyyyy mx-10">
                            <!--  BODY 2-->   
                            

<div style="max-width:600px;"  class="container shadow card px-4 pb-0 pt-1">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="font-size:1.2em;">
   <b data-id="title">Forgot Password </b>
   <hr>
  </div>
 </div>

    <!--<fieldset class="cardb px-2 pb-2" style="">-->
  <!---  <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  </legend>-->
  <input  data-id="newPassword"  data-focus=" " data-first-focus=" " data-field="newPassword" autocomplete="google-stop-doing-this"  type="password" class="form-control mb-3" placeholder="Create new Password">
    <input  data-id="confirmNewPassword"  data-focus=" "  data-field="confirmNewPassword" autocomplete="google-stop-doing-this"  type="password" class="form-control mb-3" placeholder="Confirm new Password">
    
    <input  data-id="userName" onblur="ForgotPassword.checkUsername()" data-focus=" " data-first-focus=" " data-field="userName" autocomplete="google-stop-doing-this"  type="text" class="form-control mb-3" placeholder="enter your username">
    <input  data-id="verificationCode"  data-focus=" "  data-field="verificationCode" autocomplete="google-stop-doing-this"  type="text" class="form-control mb-3" placeholder="enter verification code">
    <input type="hidden" data-id="pn"  data-field="pn" value="">
    <input type="hidden" data-id="usernameEnc"  data-field="usernameEnc" value="">
    <div class="row mb-4">
      <div class="col-8">
         <div data-id="messageBox"></div>
     </div>
      <div class="col-4">
         <button  data-focus=" " style="float:right;" data-id="next" class="btn btn-primary mr-2" >Next</button>
      </div>
    </div> 

<!--  BODY 2 END-->   


</div>
</div>
 <!------------------------------------MODAL 2 END------------------>

 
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

// NewUserForm.onNewUser=function(){
//     if(this.newUserForm._isVisible())
//     $("#newUserForm").modal('show');
// };

function login()
{
LoginPage.progress._visible();
LoginPage.sendJSON( "../busy/functions.php?action=login",LoginPage.getDataFieldsAsObject())
.then(function(response){
  LoginPage.progress._invisible();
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
  LoginPage.progress._invisible();
  console.log(ex);
  LoginPage.showError(ex.statusText);
});

}

var NewUserForm=new DataForm("_NewUserForm");
  
NewUserForm.init=function(){
      this.focus();
      
    this.mobile.onkeyup=function(e)
    {
      NewUserForm.whatsApp.value=NewUserForm.mobile.value; 
    };
    };

NewUserForm.init();

NewUserForm.validate=function(){
  var rval=true;
  
     if(NewUserForm.userName.value.length==0){
       rval=false;
        NewUserForm.showError("Empty user name");
       this.userName.focus();
     }
     else if(NewUserForm.userName.value.length<5){
       rval=false;
        NewUserForm.showError("username must be more than 4 characters");
       this.userName.focus();
     }
    else if(NewUserForm.password.value.length==0){
       rval=false;
        NewUserForm.showError("Empty password");
       this.password.focus();
     }
    else if(NewUserForm.password.value.length<5){
     rval=false;
      NewUserForm.showError("Password must be more than 4 characters");
      this.password.focus();
    }
  else if(this.password.value!=this.cnfrmPassword.value) {
   rval=false;
    NewUserForm.showError("Password and confirm password must be same");
     this. cnfrmPassword.focus();                   
   }
   else if(NewUserForm.storeName.value.length==0){
       rval=false;
        NewUserForm.showError("Specify store name or company name");
       this.storeName.focus();
     }
     else if(NewUserForm.email.value.length<5 || !(NewUserForm.email.validity.valid))
    {     rval=false;
        NewUserForm.showError("Enter a Valid E-mail address !");
         this.email.focus();
    }
    else if(NewUserForm.mobile.value.length!=10){
       rval=false;
        NewUserForm.showError("Enter a Valid 10 digit Mobile Number !");
       this.mobile.focus();
     }
     else if(NewUserForm.whatsApp.value.length!=10){
       rval=false;
        NewUserForm.showError("Enter a Valid 10 digit whatsapp Number !");
       this.mobile.focus();
     }

 
   return rval;                  
                   
}




NewUserForm.submitForm=function(){
  if(!this.validate())
  return;
  var obj={
          data:this.getDataFieldsAsObject()
         };
    NewUserForm.sendJSON("functions.php?action=newuser",obj)
                    .then(function(res)
                    {
                     // console.log(res);
                         if(res.success)
                         {
                               
                                NewUserForm.showSuccess(res.message) ;
                               // alert ("Your demo ends on ---------");
                               // window.location="../index.php";
                                window.location="index.php";
                                //SettingsForm.showSuccess("Password updated Successfully");
                                
                         }
                         else
                         NewUserForm.showError(res.message) ;
                         
                    } )
                    .catch(function(e){
                      console.log(e);
                      NewUserForm.showError(e);
                    });
                
    }

    var ForgotPassword=new DataForm("_ForgotPassword");

    ForgotPassword.init=function(){
      this.refresh();

    }
ForgotPassword.refresh=function(){
      this.newPassword._hide();
      this.confirmNewPassword._hide();
      this.verificationCode._hide();
      this.userName._show();
      this.userName._enable();
      this.next._show();
     this.clear();
     this.next.onclick=function(){ ForgotPassword.requestPin(); }
    }

ForgotPassword.requestPin=function(){
    ForgotPassword.sendJSON("functions.php?action=forgotpassword",ForgotPassword.getDataFieldsAsObject())
            .then(function(response){
               // console.log(response);
                 if(response.success){
                  ForgotPassword.pn.value=response.pn;
                  ForgotPassword.usernameEnc.value=response.un;
                  ForgotPassword.showInfo(response.message);
                  ForgotPassword.userName._disable();
                  ForgotPassword.verificationCode._show();
                  ForgotPassword.next.onclick=function(){ ForgotPassword.verifyPin(); } 

                 }else
                 ForgotPassword.showError(response.message);
            })
            .catch(function(e){console.log(e);});
   };

ForgotPassword.verifyPin=function(){
      ForgotPassword.sendJSON("functions.php?action=verifypin",ForgotPassword.getDataFieldsAsObject())
            .then(function(response){
               // console.log(response);
                if(response.success){
                //  ForgotPassword.pn.value=response.pn;
                //  ForgotPassword.usernameEnc.value=response.un;
                 // ForgotPassword.showInfo(response.message);
                  ForgotPassword.userName._hide();
                  ForgotPassword.verificationCode._hide();
                  ForgotPassword.newPassword._show();
                  ForgotPassword.confirmNewPassword._show();
                  ForgotPassword.next.onclick=function(){ ForgotPassword.resetPassword(); } 
                 }else
                 ForgotPassword.showError(response.message);
                 
            }).catch(function(e){console.log(e)});


    };

    ForgotPassword.resetPassword=function(){
      ForgotPassword.sendJSON("functions.php?action=resetpassword",ForgotPassword.getDataFieldsAsObject())
            .then(function(response){
               // console.log(response);
                if(response.success){
                  ForgotPassword.showInfo(response.message);
                  ForgotPassword.next._hide();
                  setTimeout(() => {
                    $("#_ForgotPassword").modal("hide");
                  }, 2000);
                 }else
                 ForgotPassword.showError(response.message);
                 
            }).catch(function(e){console.log(e)});


    };





    ForgotPassword.checkUsername=function(){
   

      }
      ForgotPassword.init();



</script>

  
 
</body>

</html>
