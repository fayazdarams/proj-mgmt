
<div id="itemDetails" class="container shadow card px-4 pb-4 pt-1 my-4">




<div class="row p-0">
<div class="col-12 text-center  text-primary" style=""> <b id="itemDetailsTitle">ADD NEW ITEM </b></div>
 </div>

  <div class="row">
    <div class="col-6">

   <!-- ITEM DETAILS --> 
    <fieldset class="card px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
   
    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Name</span>
    </div>
    <input autocomplete="off" id="itemDetails_itemName" type="text" class="form-control" placeholder="Product Name">
  </div>

  <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Alias</span>
    </div>
    <input autocomplete="off" id="itemDetails_alias" type="text" class="form-control" placeholder="">
  </div>

  <div class="input-group input-group-sm mb-2">
    <div class="input-group-prepend">
    <span class="input-group-text">Print Name</span>
    </div>
    <input autocomplete="off" id="itemDetails_printName" type="text" class="form-control" placeholder="Print Name">
  </div>

  <fieldset class="card px-0 pb-2" style="">
    <legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef"> Item Description </legend>
    <textarea id="itemDetails_description" style="border-width:0px;" rows=4></textarea>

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
      <select id="itemDetails_unit" style="max-width:150px;" class="form-control" >
         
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
    <input id="itemDetails_openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div> 

    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Opening stock(Value)</span>
    </div>
    <input id="itemDetails_openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control" placeholder="">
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
      <input id="itemDetails_salesPrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Purchase Price(Dozen) </span>
      </div>
      <input id="itemDetails_purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> MRP.(Dozen) </span>
      </div>
      <input id="itemDetails_mrp" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Min Sales Price(Doz) </span>
      </div>
      <input id="itemDetails_minimumSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Self Value Price(Dozen) </span>
      </div>
      <input id="itemDetails_selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input onclick="toggleThreshold(this.checked)" type="checkbox" /> </legend>
    
    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Minimum Stock Level(Qty) </span>
      </div>
      <input id="itemDetails_minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Reorder Stock Level(Qty) </span>
      </div>
      <input id="itemDetails_minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  THRESHOLD  END -->

    <div class="text-center pt-4 pr-4">
      <button onclick="itemDetails.saveItem()" type="button" class="btn btn-success">Save</button>
      <button id="itemDetailsCancel" type="button" class="btn btn-warning">Cancel</button>
     </div>
     <div style="visibility:hidden;" id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
    
  </div>
</div>





<script>


(
 function(){
   
   
  document.getElementById("itemDetails_itemName").onkeyup=function(){
    document.getElementById("itemDetails_printName").value=document.getElementById("itemDetails_itemName").value;
    }
   
   
    var itemDetails= document.getElementById("itemDetails");
   
       itemDetails.init = function(){

       }
       itemDetails.edit=function(obj){

       }
       itemDetails.clear=function(){
          document.getElementById("itemDetails_itemName").value="";
        document.getElementById("itemDetails_alias").value="";
         document.getElementById("itemDetails_printName").value="";
        document.getElementById("itemDetails_description").value="";
        document.getElementById("itemDetails_openingStockQuantity").value="0";
        document.getElementById("itemDetails_openingStockValue").value="0";
        document.getElementById("itemDetails_salesPrice").value="0";
        document.getElementById("itemDetails_purchasePrice").value="0";
        document.getElementById("itemDetails_mrp").value="0";
        document.getElementById("itemDetails_minimumSalesPrice").value="0";
        document.getElementById("itemDetails_selfValuePrice").value="0";
        document.getElementById("itemDetails_minStockLevel").value="0";
         document.getElementById("itemDetails_minReorderLevel").value="0";

       }; 
       itemDetails.populateWith=function(obj){
         console.log(obj);
        var     itemDetails_itemName=document.getElementById("itemDetails_itemName");
        var    itemDetails_alias=document.getElementById("itemDetails_alias");
        var    itemDetails_printName=document.getElementById("itemDetails_printName");
        var    itemDetails_description=document.getElementById("itemDetails_description");
        var    itemDetails_unit=document.getElementById("itemDetails_unit");
        var     itemDetails_openingStockQuantity=document.getElementById("itemDetails_openingStockQuantity");
        var     itemDetails_openingStockValue=document.getElementById("itemDetails_openingStockValue");
        var     itemDetails_salesPrice=document.getElementById("itemDetails_salesPrice");
        var     itemDetails_purchasePrice=document.getElementById("itemDetails_purchasePrice");
        var     itemDetails_mrp=document.getElementById("itemDetails_mrp");
        var     itemDetails_minimumSalesPrice=document.getElementById("itemDetails_minimumSalesPrice");
        var     itemDetails_selfValuePrice=document.getElementById("itemDetails_selfValuePrice");
        var     itemDetails_minStockLevel=document.getElementById("itemDetails_minStockLevel");
        var     itemDetails_minReorderLevel=document.getElementById("itemDetails_minReorderLevel");

        itemDetails_itemName.value=obj.name;
        itemDetails_alias.value=obj.alias;
        itemDetails_printName.value=obj.printName;
        itemDetails_description.value=obj.description;
        //itemDetails_unit.value=obj.unit;
     var ct=itemDetails_unit.children.length;
     var child;
     
        for(var i=0;i<ct;i++){
          child=itemDetails_unit.children[i];
           if(child.value==obj.unitId)
              child.setAttribute("selected","true");
            else
            child.removeAttribute("selected");  
        }

itemDetails_openingStockQuantity.value=obj.openingStockQuantity;
itemDetails_openingStockValue.value=obj.openingStockValue;
itemDetails_salesPrice.value=obj.salesPrice;
itemDetails_purchasePrice.value=obj.purchasePrice;
itemDetails_mrp.value=obj.mrp;
itemDetails_minimumSalesPrice.value=obj.minSalesprice;
itemDetails_selfValuePrice.value=obj.selfValuePrice;
itemDetails_minStockLevel.value=obj.minimumStockLevel;
itemDetails_minReorderLevel.value=obj.reorderStockLevel;

document.getElementById("messageBox").style.visibility="hidden";

       }
       itemDetails.getFieldsAsObject=function(){
        var     itemDetails_itemName=document.getElementById("itemDetails_itemName");
        var    itemDetails_alias=document.getElementById("itemDetails_alias");
        var    itemDetails_printName=document.getElementById("itemDetails_printName");
        var    itemDetails_description=document.getElementById("itemDetails_description");
        var    itemDetails_unit=document.getElementById("itemDetails_unit");
        var     itemDetails_openingStockQuantity=document.getElementById("itemDetails_openingStockQuantity");
        var     itemDetails_openingStockValue=document.getElementById("itemDetails_openingStockValue");
        var     itemDetails_salesPrice=document.getElementById("itemDetails_salesPrice");
        var     itemDetails_purchasePrice=document.getElementById("itemDetails_purchasePrice");
        var     itemDetails_mrp=document.getElementById("itemDetails_mrp");
        var     itemDetails_minimumSalesPrice=document.getElementById("itemDetails_minimumSalesPrice");
        var     itemDetails_selfValuePrice=document.getElementById("itemDetails_selfValuePrice");
        var     itemDetails_minStockLevel=document.getElementById("itemDetails_minStockLevel");
        var     itemDetails_minReorderLevel=document.getElementById("itemDetails_minReorderLevel");

          var item ={
            "itemDetails_itemName": itemDetails_itemName.value,
            "itemDetails_alias":itemDetails_alias.value,
            "itemDetails_printName":itemDetails_printName.value,
            "itemDetails_description":itemDetails_description.value,
            "itemDetails_unit":itemDetails_unit.value,
            "itemDetails_openingStockQuantity":itemDetails_openingStockQuantity.value,
            "itemDetails_openingStockValue":itemDetails_openingStockValue.value,
            "itemDetails_salesPrice":itemDetails_salesPrice.value,
            "itemDetails_purchasePrice":itemDetails_purchasePrice.value,
            "itemDetails_mrp":itemDetails_mrp.value,
            "itemDetails_minimumSalesPrice":itemDetails_minimumSalesPrice.value,
            "itemDetails_selfValuePrice":itemDetails_selfValuePrice.value,
            "itemDetails_minStockLevel":itemDetails_minStockLevel.value,
            "itemDetails_minReorderLevel":itemDetails_minReorderLevel.value,
            
          };
          return item;
       }
       itemDetails.saveItem= function(){
       
     var item =this.getFieldsAsObject();
        var link="";
      for(var k in item){
        link+=k+"="+encodeURIComponent(item[k])+"&";
      }


        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             var obj=JSON.parse(this.responseText);
             // alert(this.responseText);
             var mb=document.getElementById("messageBox");
              if(obj.success){
                  mb.setAttribute("class","alert alert-success mt-2 p-2");
              }
              else
              mb.setAttribute("class","alert alert-danger mt-2 p-2"); 
             mb.innerHTML=obj.message;
             mb.style.visibility="visible";

          };
          }
          xhttp.open("GET", "../functions.php?action=saveitem&"+link, true);
          xhttp.send();


}
   
 } 

)();

</script>
