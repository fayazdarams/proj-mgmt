
<div 
     id="ItemPromotion" class="container shadow card px-4 pb-4 pt-1 my-4">
     <div 
           class="row p-0">
          <div
               class="col-12 text-center  text-primary" style="">
               <b data-data-id="title">ADD NEW ITEM PROMOTION</b>
          </div>
      </div>

      <div class="row">
           <div class="col">
              <!-- PROMOTION DETAILS --> 
              <fieldset class="card px-2 pb-2" style="">
              <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions Details </legend>
              <div class="row m-1">
                  <div  class="col" >Name</div>
                  <div class="col-9 "> <input data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope" data-id="name" type="text" class="form-control form-control-sm" placeholder="Promotion Name">required="required" data-error="Please enter your full name."> </div>  
              </div>

              <div 
                  class="row m-1">
                  <div  class="col">Item Name</div>
                  <div class="col-9"> <input autocomplete="off" data-id="Itemname" type="text" class="form-control form-control-sm" placeholder=""></div>  
              </div>
              
              <div class="row m-1">
                  <div class="col"> ThreshHold Quantity</div>
                  <div class="col-9"><input data-id="Thresh_quantity" style="max-width:80px;" type="number" min="1" oninput="this.value = Math.abs(this.value)" value="1" class="form-control form-control-sm" placeholder=""></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Fixed Discount</div>
                  <div class="col-9"><input data-id="Fixed_discount" style="max-width:80px;" type="number" oninput="this.value = Math.abs(this.value)" class="form-control form-control-sm" placeholder=""></div>  
              </div>
          
              <div class="row m-1">
                  <div class="col">Percent Discount</div>
                  <div class="col-9"><input data-id="Percent_discount" style="max-width:80px;" type="number" value="" oninput="this.value = Math.abs(this.value)" class="form-control form-control-sm" placeholder=""></div>  
              </div>
            
              <div class="row m-1">
                  <div class="col">Bonuscard Required</div>
                  <div class="col-9"><input data-id="Bonuscard_required"  style="" type="checkbox" value="0" class="" placeholder=""></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Coupon Code</div>
                  <div class="col-9"><input data-id="couponcode" style="max-width:120px;" type="number" value="" class="form-control form-control-sm" placeholder=""></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Valid from</div>
                  <div class="col-9"><input data-id="valid_from" style="max-width:inherit;" type="date" class="form-control form-control-sm" placeholder="dd-mm-yyyy"></div>  
              </div>
          
              <div class="row m-1">
                  <div class="col">Valid to</div>
                  <div class="col-9"><input data-id="valid_to" style="max-width:inherit;" type="date" min="<?php echo date("Y-m-d"); ?>" class="form-control form-control-sm" placeholder="dd/mm/yyyy"></div>  
              </div>

              <div class="text-center pt-4 pr-4">
                  <button data-id="save" type="button" class="btn btn-success">Save</button>
                  <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
              </div>
              
              <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
                  Indicates a successful action
              </div>
           </fieldset>
         </div>
      </div>
</div>


<script>
   var ItemPromotion=document.getElementById("ItemPromotion");
   traceChildren(ItemPromotion,ItemPromotion,ItemPromotion);
   ItemPromotion.init=function()
   {
           this.Itemname.onkeyup=function()
           {
              console.log(ItemPromotion);
           }
   }

   ItemPromotion.newItem= function()
   {
  
   }
</script>
