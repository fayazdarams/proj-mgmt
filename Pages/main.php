<?php



include "../user.php";
  $u=new User();
   $u->initConnection();  
   if(! $u->authWithCookies()){
    $u->closeConnection();
    header("Location: ../index.php");
    exit();
    }
    $u->closeConnection();
     
      


//include'../includes/connection.php';
//include'../includes/sidebar.php';
?>

<?php 
/*

                $query = 'SELECT ID, t.TYPE
                          FROM users u
                          JOIN type t ON t.TYPE_ID=u.TYPE_ID WHERE ID = '.$_SESSION['MEMBER_ID'].'';
                $result = mysqli_query($db, $query) or die (mysqli_error($db));
      
                while ($row = mysqli_fetch_assoc($result)) {
                          $Aa = $row['TYPE'];
                   
if ($Aa=='User'){
           */

             ?>  
             
             
             
               <script type="text/javascript">
                      //then it will be redirected
                     // alert("Restricted Page! You will be redirected to POS");
                     // window.location = "pos.php";
                  </script>









<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Hello, world!</title>
  </head>
  <body class="bg-ligh" style="background-color:#d0d0ff">

 
  <!-- Navbar content -->
  

    <!-- Optional JavaScript; choose one of the two! -->

    
    <!-- Option 2: Separate Popper and Bootstrap JS -->
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



  <!-- Example single danger button -->
<!-- Example single danger button -->

<nav class="navba navbar-light p-3" style="background-image: linear-gradient(#a0a0ff, #8080ff);">

<div class="btn-group ">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Administration
  </button>
  <div class="dropdown-menu">
    <span onclick="$('#it2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Account
    </span>

  <div id="it2" style="display:none;">

    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>


 <span onclick="$('#item2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Item
    </span>

  <div id="item2" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

  </div>
</div>


<!-- Example single danger button -->
<div class="btn-group">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Transactions
  </button>
  <div class="dropdown-menu">

  <span onclick="$('#item_sales').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales
    </span>
  <div id="item_sales" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase
    </span>
  <div id="item_purchase" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <div class="dropdown-divider"></div>
 <span onclick="$('#item_sales_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales Return
    </span>
  <div id="item_sales_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase return
    </span>
  <div id="item_purchase_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>



    <a class="dropdown-item" href="#">Action</a>
    <a class="dropdown-item" href="#">Another action</a>
    <a class="dropdown-item" href="#">Something else here</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="#">Separated link</a>
  </div>
</div>
</nav>





<div class="container shadow card px-4 pb-4 pt-1 my-4">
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
    <input type="text" class="form-control" placeholder="Product Name">
  </div>

  <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Alias</span>
    </div>
    <input type="text" class="form-control" placeholder="">
  </div>

  <div class="input-group input-group-sm mb-2">
    <div class="input-group-prepend">
    <span class="input-group-text">Print Name</span>
    </div>
    <input type="text" class="form-control" placeholder="Print Name">
  </div>

  <fieldset class="card px-0 pb-2" style="">
    <legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef"> Item Description </legend>
    <textarea style="border-width:0px;" rows=4></textarea>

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
      <select style="max-width:150px;" class="form-control" >
          <option> asas</option>
       </select>
    </div>

    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Opening stock Quantity</span>
    </div>
    <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div> 

    <div class="input-group input-group-sm mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text">Opening stock(Value)</span>
    </div>
    <input style="max-width:80px;" type="number" value="0.0" class="form-control" placeholder="">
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
      <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Purchase Price(Dozen) </span>
      </div>
      <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> MRP.(Dozen) </span>
      </div>
      <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Min Sales Price(Doz) </span>
      </div>
      <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Self Value Price(Dozen) </span>
      </div>
      <input style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  ITEM PRICE INFO  END -->

<!-- THRESHOLD  -->
<fieldset class="card px-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">Enable Critical Level&nbsp;<input onclick="toggleThreashold(this.checked)" type="checkbox" /> </legend>
    
    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text">Minimum Stock Level(Qty) </span>
      </div>
      <input id="min_stock_level" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

    <div class="input-group input-group-sm mb-1">
      <div class="input-group-prepend">
        <span class="input-group-text"> Reorder Stock Level(Qty) </span>
      </div>
      <input id="min_reorder_level" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control" placeholder="">
    </div>

   </fieldset>
<!--  THRESHOLD  END -->

    <div class="text-center pt-4 pr-4">
      <button type="button" class="btn btn-success">Save</button>
      <button type="button" class="btn btn-danger">Delete</button>
      <button type="button" class="btn btn-warning">Cancel</button>
     </div>


    </div>
    
  </div>
</div>

<script>

function toggleThreashold(ch){
  var min_stock_level=document.getElementById("min_stock_level");
  var min_reorder_level=document.getElementById("min_reorder_level");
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

  </body>
</html>