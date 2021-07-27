
<div id="SalesForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD Sales Voucher </b>
  </div>
 </div>

  <div class="row">
    <div class="col">

   <!-- ITEM DETAILS --> 
    <fieldset class="cardb px-2 py-2 pb-3" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
      <div class="row">
              <div class="col">
                <div class="row ">
                        <div class="col">Invoice No</div>
                        <div class="col-7"> 
                        <input type="hidden" data-id="id" data-field="_1"  >  
                        <input autocomplete="off" data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                 </div>
                   

              </div>

              <div class="col">
                    <div class="row">
                      <div class="col">Party</div>
                        <div class="col-8">
                        <input autocomplete="off" data-id="account" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                      </div>
              </div>
             <div class="col-5">
                 <div class="row">
                      <div class="col">Date & Time</div>
                      <div class="col-6">
                        <input autocomplete="off" data-id="date-time" data-field="_4" type="datetime-local" class="form-control form-control-sm" placeholder="">
                      </div>  
                  </div>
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



   var SalesForm=new DataForm("SalesForm"); 
  // traceChildren(SalesForm,SalesForm,SalesForm);


   SalesForm.init = function(){
    this.name.onkeyup=function(e){
           SalesForm
          .printName.value=SalesForm
          .name.value; console.log(e);
            };
       // $('#name').tooltip({trigger:"manual",placement:"top"});
        
       };

   
 



</script>
