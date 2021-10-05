<?php
    if(!isset($include_all))
      exit();
?>
<div id="ItemForm" class="card" style="height:100%;background-color:initial">
<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
<div class="row p-0">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD NEW ITEM </b>
  </div>
 </div>

  <div class="row">
    <div class="col-6">

   <!-- ITEM DETAILS --> 
    <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
    <div class="row m-1">
            <div class="col">
                Name
              </div>
              <div class="col-8">
               <input data-field="id" type="hidden"> 
              <input  data-field="name" data-focus=" " data-first-focus=" " data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="google-stop-doing-this" data-id="name" type="text" class="form-control form-control-sm" placeholder="Product Name">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Print Name</div>
              <div class="col-8">
              <input data-field="printName" data-focus=" " data-id="printName" autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="Print Name">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input data-field="alias" data-focus=" " data-id="alias" autocomplete="google-stop-doing-this"  type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
  

  
  <fieldset class="card px-0 pb-2" style="">
    <legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef"> Item Description </legend>
    <textarea data-focus=" " data-field="description" data-id="description" style="border-width:0px;" rows=4></textarea>

   </fieldset>

  </fieldset>
<!-- ITEM DETAILS END -->
<style type="text/css">
 textarea {
     padding: 4px 6px;;
    border: none;
    outline: none;
 }
</style>


<!-- UNIT DETAILS -->
   <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 px-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Main Unit Details</legend>
    
    <div class="row m-1">
            <div class="col-7">  Unit </div>
              <div class="col">
              <select  data-field="unitId" data-focus=" " data-id="unit" style="max-width:150px;" class="form-control form-control-sm" >
              <?php
            $rs=$u->rawQuery("SELECT * FROM units ORDER BY id");
             while($row = mysqli_fetch_row($rs)){
               echo "<option value=$row[0]>" . $row[1] . "</option>"; 
             }
            
            
          ?>
            </select>
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8">Opening stock Quantity</div>
              <div class="col">
              <input data-focus=" " data-field="openingStockQuantity" data-id="openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8" >Opening stock(Value)</div>
              <div class="col">
              <input data-focus=" " data-field="openingStockValue" data-id="openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control form-control-sm" placeholder="">
           </div>  
    </div>

     
     
   </fieldset>
<!-- UNIT DETAILS END -->


    </div>
    
    <div class="col-6">

<!-- ITEM PRICE INFO  -->
<fieldset class="card px-2  pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item price Information </legend>
    <div class="row m-1">
            <div class="col-8">  Purchase Price</div>
              <div class="col">
              <input data-focus=" " data-field="purchasePrice" data-id="purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>
   
    <div class="row m-1">
            <div class="col-8"> Sales Price</div>
              <div class="col">
              <input data-focus=" " data-field="salesPrice" data-id="salesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    
    <div class="row m-1">
         <div class="col-8">MRP.  </div>
              <div class="col">
              <input data-focus=" " data-field="mrp" data-id="mrp" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
          </div>  
    </div>



    <div class="row m-1">
         <div class="col-8">Min Sales Price </div>
              <div class="col">
              <input data-focus=" " data-field="minSalesPrice" data-id="minSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>

    <div class="row m-1">
         <div class="col-8"> Self Value Price</div>
              <div class="col">
              <input data-focus=" " data-field="selfValuePrice" data-id="selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
       </div>  
    </div>

    

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2  pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input data-focus=" " data-id="enableCriticalLevel" type="checkbox" /> </legend>
    
    <div class="row m-1">
         <div class="col-8">Minimum Stock Level(Qty)</div>
              <div class="col">
              <input  data-focus=" " data-field="minStockLevel" data-id="minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
    </div>  
    </div>

    <div class="row m-1">
         <div class="col-8">Reorder Stock Level(Qty)</div>
              <div class="col">
              <input data-focus=" " data-field="minReorderLevel" data-id="minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>




   </fieldset>
<!--  THRESHOLD  END -->

    <div class="text-center pt-4 pr-4">
      <button  data-id="save" data-focus=" " type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
    
  </div>
</div>


          </div>

<script>
var ItemForm=new DataForm("ItemForm");  

(
 function(){
  ItemForm.onS=function(){
     this.save.onclick();
  } 
  ItemForm.onCancel=function(){
      if(this.hasChanges()){
        if(confirm("Save Changes?")){
           this.save.click();
          return false;   
        }
        else
        return true;
      }
      return true;
   }
   
ItemForm.init = function(){
        this.tabRef=SideBar.items;
        this.name.onkeyup=function(e){
           ItemForm.printName.value=ItemForm.name.value; 
       
            };

         this.enableCriticalLevel.onclick=function(){
                if(this.checked){
                  ItemForm.minStockLevel.removeAttribute("disabled");
                  ItemForm.minReorderLevel.removeAttribute("disabled");
                }
                else{
                  ItemForm.minStockLevel.setAttribute("disabled","true");
                  ItemForm.minReorderLevel.setAttribute("disabled","true");
                  } 
           };

     
     }
 ItemForm.newItem= function(){
        this.save.onclick=function(){ItemForm.saveItem();};
        this.clear(); 
        this.setTitle("Add New Item"); 
        this.save.innerHTML="Save";
       // this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");   
        this.showShortcutBanner({
          "Alt + S":"Save"      // Include

        },"new item");          // Exclude
        this.cancel.onclick=function(){eventStack.restoreState();};
        this.focus(); 
        this.previousFields=this.getDataFieldsAsObject(); 
  
       }
  ItemForm.editItem=function(obj){
       this.clear();
       this.showShortcutBanner({
          "Alt + S":"Update"      

        }); 
      if(!(obj instanceof Object)){
        this.queryServer("../functions.php?action=itemdetails&id="+obj)
              .then(function(response) {
                response=JSON.parse(response);
                ItemForm.editItem(response[0]);
               });     
        return;
     }

          //  ItemForm.item=obj;
            this.populateWith(obj);
            this.save.onclick=function(){
               ItemForm.updateItem();
              };
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= function(){eventStack.restoreState();};   
            this.focus();
            this.previousFields=this.getDataFieldsAsObject();       
      
       }
       ItemForm.hasChanges=function(){
    return !Object.equals(this.previousFields,this.getDataFieldsAsObject());
   }
       ItemForm.setTitle= function(t){
           this.title.innerHTML=t;
       };
      
       
    ItemForm.validate=function(){
         var rval=true;
         if(this.name.value.length==0){
            rval=false;
           // alert("Empty Item Name");
            ItemForm.showError("Empty Item Name");  
            this.name.focus();
         }
         else if(this.printName.value.length==0){
            rval=false;
            ItemForm.showError("Empty printName");
            this.printName.focus(); 
         }
       
         else if(this.openingStockQuantity.value.length==0){
           // alert("Empty opening Stock Quantity");
            rval=false;
            ItemForm.showError("Empty opening stock quantity");
            this.openingStockQuantity.focus(); 
         }
         else if(this.openingStockValue.value.length==0){
          rval=false;
            //alert("Empty opening Stock Value");
            ItemForm.showError("Empty opening Stock Value");
            this.openingStockValue.focus(); 
         }
         else if(this.purchasePrice.value.length==0){
          rval=false;
            //alert("Empty purchase Price");
            ItemForm.showError("Empty purchase Price");
            this.purchasePrice.focus(); 
         }
         else if(this.salesPrice.value.length==0){
          rval=false;
           // alert("Empty sales Price");
            ItemForm.showError("Empty sales Price");
            this.salesPrice.focus(); 
         }
           return rval;
          
       }
    
 ItemForm.updateItem= function(){
       if(!this.validate())
          return;
   var obj={
     data:ItemForm.getDataFieldsAsObject()
  };        
   ItemForm.sendJSON("../functions.php?action=updateitem",obj)
     .then(function(res){
          //res=JSON.parse(res);
         // console.log(res);
           if(res.success)
            ItemForm.showSuccess(res.message);
            else
            ItemForm.showError(res.message);
           ItemForm.previousFields=ItemForm.getDataFieldsAsObject(); 

     })
     .catch(function(e){console.log(e)});

 
       };
 ItemForm.saveItem= function(){  //ToDo Fix
    if(!this.validate())
          return;
   var obj={
     data:ItemForm.getDataFieldsAsObject()
  };
          this.sendJSON("../functions.php?action=saveitem",obj)
          .then(
            function(response){
              var obj=response; //JSON.parse(response);
              if(obj.success){
                ItemForm.showSuccess(obj.message);
                ItemForm.clear();
              }
              else
                ItemForm.showError(obj.message);  
            },
            function(errCode){ItemForm.showError("Failed"); }
          );
    ItemForm.previousFields=ItemForm.getDataFieldsAsObject(); 
}

        ItemForm.toggleThreshold=function(ch){
          var min_stock_level=document.getElementById("itemDetails_minStockLevel");
          var min_reorder_level=document.getElementById("itemDetails_minReorderLevel");
          if(ch){
            min_stock_level.removeAttribute("disabled");
            min_reorder_level.removeAttribute("disabled");

          }
          else{
            min_stock_level.setAttribute("disabled","true");
            min_reorder_level.setAttribute("disabled","true");
          }
}
   
 } 

)();

</script>
