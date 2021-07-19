
<div id="ItemForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-0">
<div class="col-12 text-center  text-primary" style="">
   <b id="title">ADD NEW ITEM </b>
  </div>
 </div>

  <div class="row">
    <div class="col-6">

   <!-- ITEM DETAILS --> 
    <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
    <div class="row">
            <div class="col">
            <span class="">Name</span>
              </div>
              <div class="col">
              <input  autocomplete="nope" id="namea" type="text" class="form-control" placeholder="Product Name">

              </div>  
    </div>
    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Name</span>
    </div>
    <input data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope" id="name" type="text" class="form-control" placeholder="Product Name">
  </div>

  <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Alias</span>
    </div>
    <input autocomplete="off" id="alias" type="text" class="form-control" placeholder="">
  </div>

  <div class="input-group input-group-sm mb-2">
    <div class="input-group-prepend">
    <span class="input-group-text">Print Name</span>
    </div>
    <input autocomplete="off" id="printName" type="text" class="form-control" placeholder="Print Name">
  </div>

  <fieldset class="card px-0 pb-2" style="">
    <legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef"> Item Description </legend>
    <textarea id="description" style="border-width:0px;" rows=4></textarea>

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
   <fieldset class="card px-2" style="">
    <legend class="ml-2 px-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Main Unit Details</legend>
    
    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Unit </span>
      </div>
      <select id="unit" style="max-width:150px;" class="form-control" >
         
          <?php
           // include "../user.php";
            unset($u);
            $u=new User();
            $u->initConnection();
            $con=$u->getConnection();
            mysqli_select_db($con,"test");
            $rs=mysqli_query($con,"SELECT * FROM units");
             while($row = mysqli_fetch_row($rs)){
               echo "<option value=$row[0]>" . $row[1] . "</option>"; 
             }
             $u->closeConnection();
            
          ?>
       </select>
    </div>

    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Opening stock Quantity</span>
    </div>
    <input id="openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div> 

    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Opening stock(Value)</span>
    </div>
    <input id="openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control" placeholder="">
    </div>  
     
   </fieldset>
<!-- UNIT DETAILS END -->


    </div>
    
    <div class="col-6">

<!-- ITEM PRICE INFO  -->
<fieldset class="card px-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item price Information </legend>
    
    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Sales Price(Dozen) </span>
      </div>
      <input id="salesPrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Purchase Price(Dozen) </span>
      </div>
      <input id="purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> MRP.(Dozen) </span>
      </div>
      <input id="mrp" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Min Sales Price(Doz) </span>
      </div>
      <input id="minSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Self Value Price(Dozen) </span>
      </div>
      <input id="selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input id="enableCriticalLevel" type="checkbox" /> </legend>
    
    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Minimum Stock Level(Qty) </span>
      </div>
      <input id="minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Reorder Stock Level(Qty) </span>
      </div>
      <input id="minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  THRESHOLD  END -->

    <div class="text-center pt-4 pr-4">
      <button id="save" type="button" class="btn btn-success">Save</button>
      <button id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
    
  </div>
</div>





<script>

function traceChildren(root,parent,child){
    if(child.nodeType==1){
        if(child.id && root!=child)
              Object.defineProperty(root,child.id,{value:child,writable:false});
         if(child.hasChildNodes())
            return  traceChildren(root,child,child.firstChild);
    }
    if(child.nextSibling)
        return traceChildren(root,parent,child.nextSibling);
     else if(parent!=root){
        if(parent.nextSibling)
        traceChildren(root,parent.parentNode,parent.nextSibling);
        else
        traceChildren(root,parent.parentNode,parent);
     }
   //  console.log(child);
   }

   var ItemForm=document.getElementById("ItemForm");
   traceChildren(ItemForm,ItemForm,ItemForm);

(
 function(){
   

   ItemForm.init = function(){
        this.name.onkeyup=function(e){
           ItemForm.printName.value=ItemForm.name.value; console.log(e);
       //    $(ItemForm.name).tooltip("hide");
            };
       // $('#name').tooltip({trigger:"manual",placement:"top"});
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
        this.cancel.onclick=showDashboard;
       }
       ItemForm.editItem=function(obj){
            ItemForm.item=obj;
            this.populateWith(obj);
            this.save.onclick=function(){
                      ItemForm.updateItem();
                     // confirm(ItemForm.item + "Update ele");
                      
                      };
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= showAllItems;         
       }
       ItemForm.setTitle= function(t){
           this.title.innerHTML=t;
       };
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


   ItemForm.saveItem= function(){
    if(!this.validate())
          return;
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
