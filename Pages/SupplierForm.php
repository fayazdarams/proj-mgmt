
<div id="SupplierForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-0">
<div class="col-12 text-center  text-primary" style="">
   <b id="title">ADD NEW Account </b>
  </div>
 </div>

  <div class="row">
    <div class="col-6">

   <!-- ITEM DETAILS --> 
    <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> General Details </legend>
    <div class="row m-1">
            <div class="col">
                Name
              </div>
              <div class="col-8">
              <input data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left"  autocomplete="nope" id="name" type="text" class="form-control form-control-sm" placeholder="Product Name">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input autocomplete="off" id="alias" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    <div class="row m-1">
            <div class="col">Print Name</div>
              <div class="col-8">
              <input autocomplete="off" id="printName" type="text" class="form-control form-control-sm" placeholder="Print Name">
               </div>  
    </div>
  

    <div class="row m-1">
            <div class="col">  Group </div>
              <div class="col-8">
              <select id="group" style="max-width:150px;" class="form-control form-control-sm" >
              <option>Bank Account</option>
              <option>Bank O/P Acc</option>
              <option>Capital ccount</option>
              <option>Cash In Hand</option>
            </select>
               </div>  
    </div>

    <div class="row m-1">
       <div class="col">Op Balance</div>
       <div class="col"> <input autocomplete="off" id="openingBalance" type="number" class="form-control form-control-sm" placeholder=""></div>
       <div class="col" >
          <select class="form-control form-control-sm"> <option>Cr.</option>
              <option>Dr.</option>
          </select>
        </div>
    </div>

    <div class="row m-1">
       <div class="col">Prev Year Balance</div>
       <div class="col"> <input autocomplete="off" id="preYearBalance" type="number" class="form-control form-control-sm" placeholder=""></div>
       <div class="col" >
          <select class="form-control form-control-sm"> <option>Cr.</option>
              <option>Dr.</option>
          </select>
        </div>
    </div>

    <div class="row m-1">
            <div class="col">Address</div>
              <div class="col-8">
              <input autocomplete="off" id="address" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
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
   <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 px-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Main Unit Details</legend>
    
    <div class="row m-1">
            <div class="col-7">  Unit </div>
              <div class="col">
              <select id="unit" style="max-width:150px;" class="form-control form-control-sm" >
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
    </div>

    <div class="row m-1">
            <div class="col-8">Opening stock Quantity</div>
              <div class="col">
              <input id="openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8" >Opening stock(Value)</div>
              <div class="col">
              <input id="openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control form-control-sm" placeholder="">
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
            <div class="col-8"> Sales Price(Dozen)</div>
              <div class="col">
              <input id="salesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col-8">  Purchase Price(Dozen) </div>
              <div class="col">
              <input id="purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>
    
    <div class="row m-1">
         <div class="col-8">MRP.(Dozen)  </div>
              <div class="col">
              <input id="mrp" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
          </div>  
    </div>



    <div class="row m-1">
         <div class="col-8">Min Sales Price(Doz)  </div>
              <div class="col">
              <input id="minSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
    </div>

    <div class="row m-1">
         <div class="col-8"> Self Value Price(Dozen)</div>
              <div class="col">
              <input id="selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
       </div>  
    </div>

    

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2  pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input id="enableCriticalLevel" type="checkbox" /> </legend>
    
    <div class="row m-1">
         <div class="col-8">Minimum Stock Level(Qty)</div>
              <div class="col">
              <input id="minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
    </div>  
    </div>

    <div class="row m-1">
         <div class="col-8">Reorder Stock Level(Qty)</div>
              <div class="col">
              <input id="minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
     </div>  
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



   var SupplierForm=document.getElementById("SupplierForm"); 
   traceChildren(SupplierForm,SupplierForm,SupplierForm);


   SupplierForm.init = function(){
        this.name.onkeyup=function(e){
           SupplierForm.printName.value=SupplierForm.name.value; console.log(e);
       //    $(SupplierForm.name).tooltip("hide");
            };
       // $('#name').tooltip({trigger:"manual",placement:"top"});
         this.enableCriticalLevel.onclick=function(){
                if(this.checked){
                  SupplierForm.minStockLevel.removeAttribute("disabled");
                  SupplierForm.minReorderLevel.removeAttribute("disabled");
                }
                else{
                  SupplierForm.minStockLevel.setAttribute("disabled","true");
                  SupplierForm.minReorderLevel.setAttribute("disabled","true");
                  } 
           };
       };

       SupplierForm.newItem = function(){
        this.save.onclick=function(){SupplierForm.saveItem();};
        this.clear(); 
        this.setTitle("Add New Account"); 
        //this.save.innerHTML="Save"; 
       // this.cancel.onclick=showDashboard;
       }
       SupplierForm.editItem=function(obj){
            SupplierForm.item=obj;
            this.populateWith(obj);
            this.save.onclick=function(){
                      SupplierForm.updateItem();
                     // confirm(SupplierForm.item + "Update ele");
                      
                      };
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= showAllItems;         
       }
       SupplierForm.setTitle= function(t){
           this.title.innerHTML=t;
       };
       SupplierForm.clear=function(){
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
       SupplierForm.validate=function(){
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
       SupplierForm.populateWith=function(obj){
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
       SupplierForm.getFieldsAsObject=function(){
       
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
 SupplierForm.updateItem= function(){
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
                SupplierForm.showSuccess(obj.message);
              else
              SupplierForm.showError(obj.message);              
              

          };
          }
          xhttp.open("GET", "../functions.php?action=updateitem&"+link, true);
          xhttp.send();

       };

 SupplierForm.showError=function(msg){
        this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };
 SupplierForm.showSuccess=function(msg){
        this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };     


   SupplierForm.saveItem= function(){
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
                SupplierForm.showSuccess(obj.message);
              else
              SupplierForm.showError(obj.message);   

          };
          }
          xhttp.open("GET", "../functions.php?action=saveitem&"+link, true);
          xhttp.send();
}

        SupplierForm.toggleThreshold=function(ch){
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
   
 



</script>
