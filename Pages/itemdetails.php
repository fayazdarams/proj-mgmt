
<div id="itemDetails" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-0">
<div class="col-12 text-center  text-primary" style=""> <b>ADD NEW ITEM </b></div>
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
    <input id="itemDetails_itemName" type="text" class="form-control" placeholder="Product Name">
  </div>

  <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Alias</span>
    </div>
    <input id="itemDetails_alias" type="text" class="form-control" placeholder="">
  </div>

  <div class="input-group input-group-sm mb-2">
    <div class="input-group-prepend">
    <span class="input-group-text">Print Name</span>
    </div>
    <input id="itemDetails_printName" type="text" class="form-control" placeholder="Print Name">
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
      <button onclick="saveItem()" type="button" class="btn btn-success">Save</button>
      <button type="button" class="btn btn-danger">Delete</button>
      <button type="button" class="btn btn-warning">Cancel</button>
     </div>


    </div>
    
  </div>
</div>

<script>

(
 function(){
    var itemDetails= document.getElementById("itemDetails");
       itemDetails.init = function(){

       }
       itemDetails.edit=function(obj){

       }
   
 } 

)();

</script>
