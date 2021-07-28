<?php


include "../user.php";
date_default_timezone_set("Asia/Kolkata");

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




/*  AUTOCOMPLETE START */
 .autocomplete {
  position: relative;
  display: inline-block;
}

.autocomplete-items {
  position: absolute;
  border: 1px solid #d4d4d4;
  border-bottom: none;
  border-top: none;
  z-index: 99;
  /*position the autocomplete items to be the same width as the container:*/
  top: 100%;
  left: 0;
  right: 0;
}

.autocomplete-items div {
  padding: 10px;
  cursor: pointer;
  background-color: #fff; 
  border-bottom: 1px solid #d4d4d4; 
}

/*when hovering an item:*/
.autocomplete-items div:hover {
  background-color: #e9e9e9; 
}

/*when navigating through the items using the arrow keys:*/
.autocomplete-active {
  background-color: DodgerBlue !important; 
  color: #ffffff; 
}
/*  AUTOCOMPLETE END */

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
 <?php
   include "sidebar.php";
 ?>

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
        if(child.hasAttribute("data-field") && root!=child){
             // Object.defineProperty(obj,child.getAttribute("data-field"),{value:child.value,writable:true});
             var key=child.getAttribute("data-field");
             var value=child.value;
              var keyVal={};
                keyVal[key]=value;
             Object.assign(obj,keyVal);
             
             }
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



<?php
include "DataForm.php"; //   JS
?>



  
   function autocomplete(inp, arrObj) {
    var arr=[];

    if(arrObj.length==0){
      closeAllLists();
      return;
    }
       
    for (i = 0; i < arrObj.length; i++){
       arr.push(arrObj[i]["name"]);
    }
    
  /*the autocomplete function takes two arguments,
  the text field element and an array of possible autocompleted values:*/
  var currentFocus;
  /*execute a function when someone writes in the text field:*/
    function populateList (e) {
   // alert("inv");
      var a, b, i, val = inp.value;
      closeAllLists();
      if (!val) { return false;}
      currentFocus = -1;
      a = document.createElement("DIV");
      a.setAttribute("id", this.id + "autocomplete-list");
      a.setAttribute("class", "autocomplete-items");
      inp.parentNode.appendChild(a);
      for (i = 0; i < arr.length; i++) {
        /*check if the item starts with the same letters as the text field value:*/
        if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
          b = document.createElement("DIV");
          /*make the matching letters bold:*/
          b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
          b.innerHTML += arr[i].substr(val.length);
          b.setAttribute("data-itemid",arrObj[i]["id"]);
          b.setAttribute("data-itemvalue",arrObj[i]["name"]);
          /*insert a input field that will hold the current array item's value:*/
         // b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";
          b.addEventListener("click", function(e) {
             // alert("clicked");
              inp.setAttribute("data-itemid",this.getAttribute("data-itemid"));
              inp.value =this.getAttribute("data-itemValue");// this.getElementsByTagName("input")[0].value;
              closeAllLists();
          });
          a.appendChild(b);
        }
      }
  }
  populateList();
  /*execute a function presses a key on the keyboard:*/
  inp.addEventListener("keydown", function(e) {
      var x = document.getElementById(this.id + "autocomplete-list");
      if (x) x = x.getElementsByTagName("div");
      if (e.keyCode == 40) {
        /*If the arrow DOWN key is pressed,
        increase the currentFocus variable:*/
        currentFocus++;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 38) { //up
        /*If the arrow UP key is pressed,
        decrease the currentFocus variable:*/
        currentFocus--;
        /*and and make the current item more visible:*/
        addActive(x);
      } else if (e.keyCode == 13) {
        /*If the ENTER key is pressed, prevent the form from being submitted,*/
        e.preventDefault();
        if (currentFocus > -1) {
          /*and simulate a click on the "active" item:*/
          if (x) x[currentFocus].click();
        }
      }
  });
  function addActive(x) {
    /*a function to classify an item as "active":*/
    if (!x) return false;
    /*start by removing the "active" class on all items:*/
    removeActive(x);
    if (currentFocus >= x.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = (x.length - 1);
    /*add class "autocomplete-active":*/
    x[currentFocus].classList.add("autocomplete-active");
  }
  function removeActive(x) {
    /*a function to remove the "active" class from all autocomplete items:*/
    for (var i = 0; i < x.length; i++) {
      x[i].classList.remove("autocomplete-active");
    }
  }
  function closeAllLists(elmnt) {
    /*close all autocomplete lists in the document,
    except the one passed as an argument:*/
    var x = document.getElementsByClassName("autocomplete-items");
    for (var i = 0; i < x.length; i++) {
      if (elmnt != x[i] && elmnt != inp) {
        x[i].parentNode.removeChild(x[i]);
      }
    }
  }
  /*execute a function when someone clicks in the document:*/
  document.addEventListener("click", function (e) {
      closeAllLists(e.target);
  });
}

/*An array containing all the country names in the world:*/
//var countries = ["Afghanistan","Albania","Algeria","Andorra","Angola","Anguilla","Antigua & Barbuda","Argentina","Armenia","Aruba","Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Belgium","Belize","Benin","Bermuda","Bhutan","Bolivia","Bosnia & Herzegovina","Botswana","Brazil","British Virgin Islands","Brunei","Bulgaria","Burkina Faso","Burundi","Cambodia","Cameroon","Canada","Cape Verde","Cayman Islands","Central Arfrican Republic","Chad","Chile","China","Colombia","Congo","Cook Islands","Costa Rica","Cote D Ivoire","Croatia","Cuba","Curacao","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea","Eritrea","Estonia","Ethiopia","Falkland Islands","Faroe Islands","Fiji","Finland","France","French Polynesia","French West Indies","Gabon","Gambia","Georgia","Germany","Ghana","Gibraltar","Greece","Greenland","Grenada","Guam","Guatemala","Guernsey","Guinea","Guinea Bissau","Guyana","Haiti","Honduras","Hong Kong","Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Isle of Man","Israel","Italy","Jamaica","Japan","Jersey","Jordan","Kazakhstan","Kenya","Kiribati","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Macau","Macedonia","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Marshall Islands","Mauritania","Mauritius","Mexico","Micronesia","Moldova","Monaco","Mongolia","Montenegro","Montserrat","Morocco","Mozambique","Myanmar","Namibia","Nauro","Nepal","Netherlands","Netherlands Antilles","New Caledonia","New Zealand","Nicaragua","Niger","Nigeria","North Korea","Norway","Oman","Pakistan","Palau","Palestine","Panama","Papua New Guinea","Paraguay","Peru","Philippines","Poland","Portugal","Puerto Rico","Qatar","Reunion","Romania","Russia","Rwanda","Saint Pierre & Miquelon","Samoa","San Marino","Sao Tome and Principe","Saudi Arabia","Senegal","Serbia","Seychelles","Sierra Leone","Singapore","Slovakia","Slovenia","Solomon Islands","Somalia","South Africa","South Korea","South Sudan","Spain","Sri Lanka","St Kitts & Nevis","St Lucia","St Vincent","Sudan","Suriname","Swaziland","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor L'Este","Togo","Tonga","Trinidad & Tobago","Tunisia","Turkey","Turkmenistan","Turks & Caicos","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom","United States of America","Uruguay","Uzbekistan","Vanuatu","Vatican City","Venezuela","Vietnam","Virgin Islands (US)","Yemen","Zambia","Zimbabwe"];

/*initiate the autocomplete function on the "myInput" element, and pass along the countries array as possible autocomplete values:*/
//autocomplete(document.getElementById("myInput"), countries);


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
include "ItemPromotionTable.php";
include "ReceiptPromotionTable.php";
include "ReceiptPromotion.php";
include "AccountsTable.php";
include "salesForm.php";
include "SettingsForm.php" ;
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
ItemPromotionTable.init();
//getData("mainContainer","../functions.php?action=getallitems",null);
ReceiptPromotion.init();
ReceiptPromotionTable.init();

AccountsTable.init();
SalesForm.init();
SettingsForm.init();


// PROMOS START
function showItemPromotion(){
 clearMainContainer(); 
   mainContainer.appendChild( ItemPromotion);
   ItemPromotion.newPromo();  

}
function showItemPromotionTable(){
 clearMainContainer();
   mainContainer.appendChild(ItemPromotionTable);
   ItemPromotionTable.refresh();  

}

function showReceiptPromotion(){
 clearMainContainer();
   mainContainer.appendChild( ReceiptPromotion);
   ReceiptPromotion.newPromo();
  // ReceiptPromotionTable.refresh();  

}

function showReceiptPromotionTable(){
 clearMainContainer();
   mainContainer.appendChild( ReceiptPromotionTable);
   ReceiptPromotionTable.refresh();  

}
//PROMOS END


function showSalesForm(){
   clearMainContainer();
   mainContainer.appendChild( SalesForm.getRoot());
   

}

function showItem(item){
 
  clearMainContainer();
    if(item==null || item==undefined){
       ItemForm.newItem();
    }
    else{
      ItemForm.editItem(item);
    }
    mainContainer.appendChild( ItemForm.root);

}

function showSettings(item){
 
 clearMainContainer();
    SettingsForm.editSettings();
   
   mainContainer.appendChild( SettingsForm.root);

}

function showAccount(item){
  clearMainContainer();
    if(item==null || item==undefined){
       AccountForm.newAccount();
    }
    else{
      AccountForm.editAccount(item);
    }
    mainContainer.appendChild(AccountForm);

}
function showAccountsTable(){
  clearMainContainer();
    mainContainer.appendChild(AccountsTable);
    AccountsTable.refresh()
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