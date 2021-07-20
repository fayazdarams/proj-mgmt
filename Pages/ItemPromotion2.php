
<div id="ItemPromotion2" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-0">
<div class="col-12 text-center  text-primary" style="">
   <b data-data-id="title">ADD NEW ITEM </b>
  </div>
 </div>

  <div class="row">
    <div class="col">

   <!-- ITEM DETAILS --> 
    <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
    <div class="row m-1">
            <div class="col">
                Name
              </div>
              <div class="col-8">
              <input data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope" data-id="name" type="text" class="form-control form-control-sm" placeholder="Product Name">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input autocomplete="off" data-id="alias" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="row m-1">
            <div class="col">Print Name</div>
              <div class="col-8">
              <input autocomplete="off" data-id="printName" type="text" class="form-control form-control-sm" placeholder="Print Name">
               </div>  
    </div>

  
    <div class="text-center pt-4 pr-4">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>

  </fieldset>




<!-- UNIT DETAILS END -->


    </div>
    
  
    
  </div>
</div>





<script>

   var ItemPromotion2=document.getElementById("ItemPromotion2");
   traceChildren(ItemPromotion2,ItemPromotion2,ItemPromotion2);
   ItemPromotion2.init=function(){ 
   }
  
</script>
