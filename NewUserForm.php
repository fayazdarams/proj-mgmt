<html>


<head>

  <!-- Custom fonts for this template-->
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="sb-admin-2.min.css" rel="stylesheet">

</head>
<body style="background-color: #5050FF">
<div id="NewUserForm" style="max-width:600px;" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="font-size:1.2em;">
   <b data-id="title">Form for a new user </b>
   <hr>
  </div>
 </div>

    <fieldset class="cardb px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  </legend>
   

              <div class="col-8"> 
              <input  data-id="id" type="hidden"  data-field="id"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div>  
    <div class="row m-1">
            <div class="col">Username</div>
              <div class="col-8"> 
              <input  data-id="userName"  data-focus=" " data-first-focus=" " data-field="userName"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Password</div>
              <div class="col-8">
              <input data-id="password" data-focus="2" data-field="password" autocomplete="google-stop-doing-this"  type="password" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="row m-1">
            <div class="col">Confirm Password</div>
              <div class="col-8">
              <input data-id="cnfrmPassword" data-focus="2" autocomplete="google-stop-doing-this"  type="password" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="col-8"> 
              <input  data-id="role" type="hidden"  data-field="role" value="0" autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div>  
     <div class="col-8"> 
              <input  data-id="validUpTo" type="hidden"  data-field="validUpTo"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
       <div class="col-8"> 
              <input  data-id="loggedIn" type="hidden" value="0" data-field="loggedIn"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
         <div class="col-8"> 
              <input  data-id="storeNumber" type="hidden" value="0"  data-field="storeNumber"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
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
              <input  data-id="databaseUser" type="hidden"  data-field="databaseUser"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
      <div class="col-8"> 
              <input  data-id="databasePassword" type="hidden"  data-field="databasePassword"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
       <div class="col-8"> 
              <input  data-id="databaseName" type="hidden"  data-field="databaseName"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
       <div class="col-8"> 
              <input  data-id="databaseHost" type="hidden"  data-field="databaseHost"autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
              </div> 
<hr>
   <div class="row mt-2 mr-2">
     <div class="col-8">
        </div>  
        <div class="col-4">     
   <button onclick="NewUserForm.submitForm()" data-focus=" " style="float:right" data-id="submit" type="submit" class="btn btn-success">Submit</button>
</div>
</div>
<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        


    </fieldset>
</div>






<?php

include "pages/DataForm.php";

?>
<script>


var NewUserForm=new DataForm("NewUserForm");
  
NewUserForm.init=function(){
  this.focus();
  
this.mobile.onkeyup=function(e)
{
  NewUserForm.whatsApp.value=NewUserForm.mobile.value; 
};
};

NewUserForm.init()





   

NewUserForm.validate=function(){
  var rval=true;
  
     if(NewUserForm.userName.value.length==0){
       rval=false;
        NewUserForm.showError("Empty user name");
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
    else if(NewUserForm.mobile.value.length<10){
       rval=false;
        NewUserForm.showError("Enter a Valid Mobile Number !");
       this.mobile.focus();
     }
     else if(NewUserForm.whatsApp.value.length<10){
       rval=false;
        NewUserForm.showError("Enter a Valid whatsapp Number !");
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

</script>  

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<style>
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
-webkit-appearance: none;
margin: 0;
}
input[type="number"] {
-moz-appearance: textfield;
}
</style>
</html>