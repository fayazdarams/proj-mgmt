
<div id="SalesForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD Sales Account </b>
  </div>
 </div>

  <div class="row">
    <div class="col">

   <!-- ITEM DETAILS --> 
    <fieldset class="cardb px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> General Details </legend>
    <div class="row m-1">
            <div class="col">Name</div>
              <div class="col-8"> 
              <input type="hidden" data-id="id" data-field="_1"  >  
              <input autocomplete="off" data-id="name" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Print</div>
              <div class="col-8">
              <input autocomplete="off" data-id="printName" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
  
  
    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input autocomplete="off" data-id="alias" data-field="_4" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    
  
    <div class="row m-1">
            <div class="col">Address</div>
              <div class="col-8">
              <input autocomplete="off" data-id="address" data-field="_5" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

     

    <div class="row m-1">
            <div class="col-4">Mobile</div>
              <div class="col-8">
              <input data-id="mobile" data-field="_6" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
               </div> 
               
    </div>

    <div class="row m-1">
    <div class="col-4">WhatsApp</div>
         <div class="col-8">
          <input data-id="whatsapp" data-field="_7" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
           </div> 
     </div>


     <div class="row m-1">
            <div class="col"> Email</div>
              <div class="col-8">
              <input data-id="email" data-field="_8" style="max-width:200px" type="email" class="form-control form-control-sm" placeholder="">
               </div>   
    </div>
    <div class="row m-1">
    <div class="col">Fax</div>
              <div class="col-8">
              <input data-id="fax" data-field="_9" style="max-width:200px" type="fax" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>        

    <div class="row m-1">
            <div class="col"> Aadhaar No</div>
              <div class="col-8">
              <input autocomplete="off" data-id="aadhaar" data-field="_10" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
   

  
 

  </fieldset>
<!-- ITEM DETAILS END -->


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
    
   
    
  </div>

  <div class="row">
    <div class="text-center pt-4 pr-4">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
</div>


<script>



   var SalesForm=document.getElementById("SalesForm"); 
   traceChildren(SalesForm,SalesForm,SalesForm);


   SalesForm.init = function(){
    this.name.onkeyup=function(e){
           SalesForm
          .printName.value=SalesForm
          .name.value; console.log(e);
            };
       // $('#name').tooltip({trigger:"manual",placement:"top"});
        
       };

   
 



</script>
