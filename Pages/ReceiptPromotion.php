<div 
     id="ReceiptPromotion" class="container shadow card px-4 pb-4 pt-1 my-4">
     <div 
           class="row p-0">
          <div
               class="col-12 text-center  text-primary" style="">
               <b data-data-id="title">ADD NEW RECEIPT PROMOTION</b>
          </div>
      </div>

      <div class="row">
           <div class="col">
              <!-- PROMOTION DETAILS --> 
              <fieldset class="card px-2 pb-2" style="">
              <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions Details </legend>
              <div class="row m-1">
                  <div  class="col" >Promotion Name</div>
                  <div class="col-9 "> 
                  <input type="hidden" data-field="_1">    
                  <input data-id="name" type="text" data-field="_2" autofocus="true" required="required" data-error="Please enter your full name." data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope"  class="form-control form-control-sm" placeholder="Promotion Name"></div>  
              </div>

              <div 
                  class="row m-1">
                  <div  class="col">Item Name</div>
                  <div class="col-9"> <input autocomplete="off" data-field="_3" data-id="itemname" type="text" class="autocomplete form-control form-control-sm" placeholder=""></div>  
              </div>
              
              <div class="row m-1">
                  <div class="col"> ThreshHold Quantity</div>
                  <div class="col-9"><input data-field="_4" data-id="Thresh_quantity" style="max-width:80px;" type="number" min="1" oninput="this.value = Math.abs(this.value)" value="1" class="form-control form-control-sm" placeholder=""></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Fixed Discount</div>
                  <div class="col-9"><input data-id="Fixed_discount" data-field="_5" style="max-width:80px;" type="number" oninput="this.value = Math.abs(this.value)" value = "0" class="form-control form-control-sm" placeholder=""></div>  
              </div>
          
              <div class="row m-1">
                  <div class="col">Percent Discount</div>
                  <div class="col-9"><input data-id="Percent_discount" data-field="_6" style="max-width:80px;" type="number" oninput="this.value = Math.abs(this.value)" value="0" class="form-control form-control-sm" placeholder=""></div>  
              </div>
            
              <div class="row m-1">
                  <div class="col">Bonuscard Required</div>
                  <div class="col-9"><input data-id="Bonuscard_required" data-field="_7" style="" type="checkbox" ></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Coupon Code</div>
                  <div class="col-9"><input data-id="couponcode" data-field="_8" style="max-width:120px;" type="number" value="" class="form-control form-control-sm" placeholder=""></div>  
              </div>

              <div class="row m-1">
                  <div class="col">Valid from</div>
                  <div class="col-9"><input data-id="valid_from" data-field="_9" style="max-width:inherit;" type="date" class="form-control form-control-sm" value="<?php echo date("Y-m-d"); ?>"></div>  
              </div>
          
              <div class="row m-1">
                  <div class="col">Valid to</div>
                  <div class="col-9"><input data-id="valid_to" data-field="_10" style="max-width:inherit;" type="date" value=null min="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm" placeholder="dd/mm/yyyy"></div>  
              </div>

              <div class="text-center pt-4 pr-4">
                  <button data-id="save" type="button" class="btn btn-success">Save</button>
                  <button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
              </div>
              
              <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
                  Indicates a successful action
              </div>
           </fieldset>
         </div>
      </div>
</div>


<script>
   var ReceiptPromotion=document.getElementById("ReceiptPromotion");
   traceChildren(ReceiptPromotion,ReceiptPromotion,ReceiptPromotion);
   
   ReceiptPromotion.init=function()
   {
        this.name.onfocusout = function(e)
        {
             if(this.value.length<1)
             {
                this.focus();
             }
             else
             {
                e.preventDefault();
                ReceiptPromotion.itemname.focus();
             }
            
        }
        this.itemname.onfocusout= function()
        {
             if(this.value.length<1)
             {
                this.focus();
            }
        }
        this.Thresh_quantity.onfocusout = function()
        {
             if(this.value < 1 )
             {
                     this.focus();
             }
        }
        this.Fixed_discount.onfocusout = function(e)
        {
             if(this.value<1)
             {
                 e.preventDefault();
                ReceiptPromotion.Percent_discount.focus();
            }
         }
        
         this.Percent_discount.onfocusout = function()
         {
             if(this.value < 1 && ReceiptPromotion.Fixed_discount.value < 1 )
             {
                 ReceiptPromotion.Fixed_discount.focus();
                   
             }
        }
        this.itemname.onkeyup=function()
        {
              var xhttp = new XMLHttpRequest();
              xhttp.onreadystatechange = function() 
              {
                if (this.readyState == 4 && this.status == 200) 
                {
                    //  console.log(this.responseText);
                    var obj=JSON.parse(this.responseText);         
                    autocomplete(ReceiptPromotion.itemname,obj.values);
                };
              }
              xhttp.open("GET", "../functions.php?action=itemlistname&key="+ ReceiptPromotion.itemname.value, true);
            xhttp.send();
           }

    this.save.onclick= function(){ ReceiptPromotion.savePromo()};

   }
   ReceiptPromotion.savePromo=function(){
         
         var promoData={};   /// new obj
     
    
  
         fetchFieldsFromForm(promoData,this,this,this);
       //  if( promoData["_10"].length==0)
       //  promoData["_10"]=null;
         promoData["_3"]= this.itemname.getAttribute("data-itemid");  // Item id from the list
       //  if(this.Bonuscard_required.checked )
       //  {
            promoData["_7"]=this.Bonuscard_required.checked?1:0;
        // }

        // alert(promoData["_10"]);
        console.log(promoData);
        var link="";
        for(var k in promoData)
          link+=k+"="+encodeURIComponent(promoData[k])+"&";
          
      
        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             // console.log(this.responseText);
             var obj=JSON.parse(this.responseText);
              if(obj.success)
              ReceiptPromotion.showSuccess(obj.message);
              else
              ReceiptPromotion.showError(obj.message);   

              };
          }
          xhttp.open("GET", "../functions.php?action=savepromo&"+link, true);
          xhttp.send();

   }
   
   ReceiptPromotion.newPromo= function()
   {
    this.messageBox.style.visibility="hidden";
    this.cancel.onclick=showReceiptPromotionTable;
   }

ReceiptPromotion
.showError=function(msg){
        this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };
ReceiptPromotion
.showSuccess=function(msg){
        this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };

   
</script>
