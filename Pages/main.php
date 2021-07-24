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
     
      


?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/tabulator_site.min.css"/>
    -->

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css"/>
    
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="style.css">

  <style type="text/css">
  #sidebar {

    background:#3d40a9;
  }
.tabulator {
  border: 1px solid rgba(34,36,78,0.6);
  box-shadow: 0px 0px 1px black;
}  
.tabulator .tabulator-header {
  background:#d0d0f0; 
}
.tabulator .tabulator-header .tabulator-col{
  background:#d0d0f0;
}
.tabulator .tabulator-footer {
      background:#d0d0f0;  
     }
    .tabulator-footer .tabulator-paginator .tabulator-page {
      background-color:#a0a0f0!;
    }

    #sidebar ul li a {
      font-size: 1em;
    }

 fieldset {
   border: 1px solid #a0a0F0;
   border-radius: 5px;
   /*background-color: #f9f9FF;  */
 }
 fieldset input {
   border: 1px solid #a0a0F0;
   border-radius: 5px;
   background-color: #f0f0FF;
 }
  </style>

    <title></title>
  </head>
  <body class="bg-ligh" style="background-color:#d0d0ff">

 


  <!-- Example single danger button -->
<!-- Example single danger button -->

<nav class="navba navbar-light p-3" style="display:none; background-image: linear-gradient(#a0a0ff, #8080ff);">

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
    <span class="dropdown-item" onclick="showItem()">Add</span>
    <span class="dropdown-item" onclick="showAllItems()">List</span>
    
      </div>
 </div>

  </div>
</div>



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


<div class="wrapper">
<!--Menu-->
<nav id="sidebar">
          
            <ul class="list-unstyled components">
                <li>
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>
                <li>   <!--class="active"-->
                    <a href="#homeSubmenuSupplier" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-retweet fa-fw"></i> Supplier</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuSupplier">
                        <li>
                            <a onclick="showAccount()">Add</a>
                        </li>
                        <li>
                            <a href="#">List</a>
                        </li>
                    </ul>
                </li>

                <li>   <!--class="active"-->
                    <a href="#homeSubmenucustomer" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-users fa-fw"></i> Customer</a>
                    <ul class="collapse list-unstyled" id="homeSubmenucustomer">
                        <li>
                            <a href="#">Add</a>
                        </li>
                        <li>
                            <a href="#">List</a>
                        </li>
                    </ul>
                </li>

                </li>
                <li>
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-table fa-fw"></i> Item</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuPurchase" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-shopping-cart fa-fw"></i> Purchase</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPurchase">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#homeSubmenuPayment" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-rupee-sign fa-fw"></i> Payment</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPayment">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuSales" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-box fa-fw"></i> Sales</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuSales">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuReceipt" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Receipt</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuReceipt">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                          </li>
                    </ul>
                </li>
          
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                         <a href="#homeSubmenuAdd" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa  fa-fw"></i>Add</a>
                          <ul class="collapse list-unstyled" id="homeSubmenuAdd">
                             <li><a onclick="showItem()">Item Promotion</a></li>
                             <li><a onclick="showItem()">Group Promotion</a></li>
                             <li><a onclick="showItem()">Receipt Promotion</a></li>
                          </ul>
                          <a href="#homeSubmenuList" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-fw"></i>List</a>
                          <ul class="collapse list-unstyled" id="homeSubmenuList">
                              <li><a onclick="showItem()"><i class="fa  fa-fw"></i>Item Promotion</a></li>
                              <li><a onclick="showItem()"><i class="fa  fa-fw"></i>Group Promotion</a></li>
                              <li><a onclick="showItem()"><i class="fa  fa-fw"></i>Receipt Promotion</a></li>
                          </ul>
                    </ul>
                </li> 
              </ul>
</nav>

<!--MENU END-->
<script>


function traceChildren(root,parent,child){
    if(child.nodeType==1){
        if(child.hasAttribute("data-id") && root!=child)
              Object.defineProperty(root,child.getAttribute("data-id"),{value:child,writable:false});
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

   function fetchFieldsFromForm(obj,root,parent,child){
    if(child.nodeType==1){
        if(child.hasAttribute("data-field") && root!=child)
              Object.defineProperty(obj,child.getAttribute("data-field"),{value:child.value,writable:true});
         if(child.hasChildNodes())
            return  fetchFieldsFromForm(obj,root,child,child.firstChild);
    }
    if(child.nextSibling)
        return fetchFieldsFromForm(obj,root,parent,child.nextSibling);
     else if(parent!=root){
        if(parent.nextSibling)
        fetchFieldsFromForm(obj,root,parent.parentNode,parent.nextSibling);
        else
        fetchFieldsFromForm(obj,root,parent.parentNode,parent);
     }
   //  console.log(child);
   }



</script>

<div id="mainContainer" style="width:100%" class="px-3"><?php 
include "dash.php";
?>
</div>
</div>
<!--END OF MAIN CONTAINER-->

<div id="hiddenContainer" style="display:none;">
<?php 
include "ItemsTable.php";
include "ItemForm.php";
include "AccountForm.php";
include "ItemPromotion.php";
include "ItemPromotion2.php";
?>
</div>

<script>

var hiddenContainer= document.getElementById("hiddenContainer");
var mainContainer=document.getElementById("mainContainer");

//var itemDetails= document.getElementById("itemDetails");
//var allItems=document.getElementById("allItems");
//var dashboard=document.getElementById("dashboard");

//var table;

ItemForm.init();
ItemsTable.init();
Dashboard.init();
AccountForm.init();
Dashboard.refresh();

ItemPromotion.init();
ItemPromotion2.init();
//getData("mainContainer","../functions.php?action=getallitems",null);


function showItemPromotion(){
 clearMainContainer();
   mainContainer.appendChild( ItemPromotion);

}

function showItemPromotion2(){
 clearMainContainer();
   mainContainer.appendChild( ItemPromotion2);

}


function showItem(item){
 
  clearMainContainer();
    if(item==null || item==undefined){
       ItemForm.newItem();
    }
    else{
      ItemForm.editItem(item);
    }
    mainContainer.appendChild( ItemForm);

}

function showAccount(item){
  clearMainContainer();
    if(item==null || item==undefined){
       AccountForm.newItem();
    }
    else{
      AccountForm.editItem(item);
    }
    mainContainer.appendChild(AccountForm);

}

function showDashboard(){
  clearMainContainer();
  Dashboard.refresh();
  mainContainer.appendChild(Dashboard);
}

function showAllItems(){
  clearMainContainer();
  mainContainer.appendChild(ItemsTable);
  ItemsTable.refresh();
}

function clearMainContainer(){
  while(mainContainer.hasChildNodes()){
    hiddenContainer.appendChild(mainContainer.firstChild);
   
  }
  
}






</script>

  </body>
</html>