<div id="ItemForm" class="container shadow card px-4 pb-4 pt-1 my-4">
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
              <input data-field="name" data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope" data-id="name" type="text" class="form-control form-control-sm" placeholder="Product Name">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Print Name</div>
              <div class="col-8">
              <input data-field="printName" data-id="printName" autocomplete="off"  type="text" class="form-control form-control-sm" placeholder="Print Name">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input data-field="alias" data-id="alias" autocomplete="off"  type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
  

  
  <fieldset class="card px-0 pb-2" style="">
    <legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef"> Item Description </legend>
    <textarea data-field="description" data-id="description" style="border-width:0px;" rows=4></textarea>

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
              <select data-field="unitId" data-id="unit" style="max-width:150px;" class="form-control form-control-sm" >
              <?php
           // include "../user.php";
           // unset($u);
           // $u=new User();
           // $u->initConnection();
           // $con=$u->getConnection();
           // mysqli_select_db($con,"test");
            $rs=$u->rawQuery("SELECT * FROM units");
             while($row = mysqli_fetch_row($rs)){
               echo "<option value=$row[0]>" . $row[1] . "</option>"; 
             }
             //$u->closeConnection();
            
          ?>
            </select>
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8">Opening stock Quantity</div>
              <div class="col">
              <input data-field="openingStockQuantity" data-id="openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8" >Opening stock(Value)</div>
              <div class="col">
              <input data-field="openingStockValue" data-id="openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control form-control-sm" placeholder="">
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
            <div class="col-8">  Purchase Price(Dozen) </div>
              <div class="col">
              <input data-field="purchasePrice" data-id="purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>
   
    <div class="row m-1">
            <div class="col-8"> Sales Price(Dozen)</div>
              <div class="col">
              <input data-field="salesPrice" data-id="salesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    
    <div class="row m-1">
         <div class="col-8">MRP.(Dozen)  </div>
              <div class="col">
              <input data-field="mrp" data-id="mrp" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
          </div>  
    </div>



    <div class="row m-1">
         <div class="col-8">Min Sales Price(Doz)  </div>
              <div class="col">
              <input data-field="minSalesPrice" data-id="minSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>

    <div class="row m-1">
         <div class="col-8"> Self Value Price(Dozen)</div>
              <div class="col">
              <input data-field="selfVlauePrice" data-id="selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
       </div>  
    </div>

    

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2  pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input data-id="enableCriticalLevel" type="checkbox" /> </legend>
    
    <div class="row m-1">
         <div class="col-8">Minimum Stock Level(Qty)</div>
              <div class="col">
              <input data-field="minStockLevel" data-id="minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
    </div>  
    </div>

    <div class="row m-1">
         <div class="col-8">Reorder Stock Level(Qty)</div>
              <div class="col">
              <input data-field="minReorderLevel" data-id="minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>




   </fieldset>
<!--  THRESHOLD  END -->

    <div class="text-center pt-4 pr-4">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
    
  </div>
</div>





<script>



   //var ItemForm=document.getElementById("ItemForm");

   var ItemForm=new DataForm("ItemForm");  



(
 function(){
   
ItemForm.init = function(){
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
        this.cancel.onclick=showAllItems;
       }
       ItemForm.editItem=function(obj){
            ItemForm.item=obj;
            this.populateWith(obj);
            this.save.onclick=function(){
                      ItemForm.updateItem();
                      };
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= showAllItems;         
       }
       ItemForm.setTitle= function(t){
           this.title.innerHTML=t;
       };
       /*
       ItemForm.clear=function(){
        this.name.value="";
        this.alias.value="";
        this.printName.value="";
        this.description.value="";
        this.openingStockQuantity.value="0";
        this.openingStockValue.value="0";
        this.salesPrice.value="0";
        this.purchasePrice.value="0";
        this.mrp.value="0";
        this.minSalesPrice.value="0";
        this.selfValuePrice.value="0";
        this.minStockLevel.value="0";
        this.minReorderLevel.value="0";
        this.messageBox.style.visibility="hidden";

       }; 
       */
       ItemForm.validate=function(){
         var rval=true;
         if(this.name.value.length==0){
            rval=false;
            alert("Empty Item Name");
            this.name.focus();
         }
         else if(this.alias.value.length==0){
          rval=false;
            alert("Empty Alias Name");
            this.alias.focus(); 
         }
           return rval;
          
       }
         // ToDo Remove this function
       ItemForm.populateWith=function(obj){
        this.name.value=obj.name;
        this.alias.value=obj.alias;
        this.printName.value=obj.printName;
        this.description.value=obj.description;
     var ct=this.unit.children.length;
     var child;
     
        for(var i=0;i<ct;i++){
          child=this.unit.children[i];
           if(child.value==obj.unitId)
              child.setAttribute("selected","true");
            else
            child.removeAttribute("selected");  
        }

      this.openingStockQuantity.value=obj.openingStockQuantity;
      this.openingStockValue.value=obj.openingStockValue;
      this.salesPrice.value=obj.salesPrice;
      this.purchasePrice.value=obj.purchasePrice;
      this.mrp.value=obj.mrp;
      this.minSalesPrice.value=obj.minSalesprice;
      this.selfValuePrice.value=obj.selfValuePrice;
      this.minStockLevel.value=obj.minimumStockLevel;
      this.minReorderLevel.value=obj.reorderStockLevel;
      this.messageBox.style.visibility="hidden";

       }
       
       ItemForm.getFieldsAsObject=function(){
       
          var item ={
            "name": this.name.value,
            "alias": this.alias.value,
            "printName":this.printName.value,
            "description":this.description.value,
            "unit":this.unit.value,
            "openingStockQuantity": this.openingStockQuantity.value,
            "openingStockValue":this.openingStockValue.value,
            "salesPrice": this.salesPrice.value,
            "purchasePrice": this.purchasePrice.value,
            "mrp": this.mrp.value,
            "minSalesPrice": this.minSalesPrice.value,
            "selfValuePrice": this.selfValuePrice.value,
            "minStockLevel": this.minStockLevel.value,
            "minReorderLevel": this.minReorderLevel.value,
            
          };
          return item;
       }
 ItemForm.updateItem= function(){
       if(!this.validate())
          return;
        var item =this.getFieldsAsObject();
        item.id=this.item.id;
        var link="";
      for(var k in item){
        link+=k+"="+encodeURIComponent(item[k])+"&";
      }

        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             // console.log(this.responseText);
            var obj=JSON.parse(this.responseText);

           //  var mb=document.getElementById("messageBox");
              if(obj.success)
                ItemForm.showSuccess(obj.message);
              else
              ItemForm.showError(obj.message);              
              

          };
          }
          xhttp.open("GET", "../functions.php?action=updateitem&"+link, true);
          xhttp.send();

       };
 ItemForm.showError=function(msg){
        this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };
 ItemForm.showSuccess=function(msg){
        this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };     






   ItemForm.saveItem= function(){  //ToDo Fix
    if(!this.validate())
          return;

          this.sendData("../functions.php?action=saveitem")
          .then(
            function(response){
              var obj=JSON.parse(response);
              if(obj.success)
                ItemForm.showSuccess(obj.message);
              else
                ItemForm.showError(obj.message);  
            },
            function(errCode){ItemForm.showError("Failed"); }
          );
/*
      var fields={};
      fetchFieldsFromForm(fields,this,this,this);    
     var item =this.getFieldsAsObject();
        var link="";
      for(var k in item){
        link+=k+"="+encodeURIComponent(item[k])+"&";
      }


        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
           var obj=JSON.parse(this.responseText);
           //  var mb=document.getElementById("messageBox");
              if(obj.success)
                ItemForm.showSuccess(obj.message);
              else
              ItemForm.showError(obj.message);   

          };
          }
          xhttp.open("GET", "../functions.php?action=saveitem&"+link, true);
          xhttp.send();
      */    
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
