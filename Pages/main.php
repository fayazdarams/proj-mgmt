<?php
include "../user.php";
date_default_timezone_set("Asia/Kolkata");

  $u=new User();
  // $u->initConnection();  
   if(! $u->authWithCookies()){
    header("Location: ../index.php");
    exit();
    }
 

?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">

    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/tabulator_site.min.css"/>
    -->

    <!--
    <script type="text/javascript"  src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/5.0.0-alpha.0/js/tabulator.min.js"></script>

  --> 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>
  
	

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css"/>
    
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
      <script src="https://momentjs.com/downloads/moment-with-locales.js"></script>
  <link rel="stylesheet" href="style.css">

<style type="text/css">


@media print {
  body * {
   
  }
  #mainWrapper, #hiddenContainer {
    display:none;
  }
  #section-to-print, #section-to-print * {
   
  }
  #section-to-print {
    position: absolute;
    left: 0;
    top: 0;
  }
}


html {
  height: 100%;
}
body {
  min-height: 100%;
  height: 100%;
  flex-flow: column;
  display:flex;
}


  #sidebar {
    max-width:160px;
    min-width:160px;
    background:#3d40a9;
  }

  #sidebar ul li a {
      font-size: 1em;
    }
    

.tabulator {
  border: 1px solid rgba(34,36,78,0.6);
  box-shadow: 0px 0px 1px black;
}  
.tabulator .tabulator-tableHolder .tabulator-placeholder span {
  color: #A0A0FF;
}

.tabulator-row {
  border-bottom: 1px solid rgba(34,36,38,.3);
}
.tabulator-row .tabulator-cell {
  border-right: 1px solid rgba(34,36,38,.3);
  padding:8px 4px;
}

.tabulator-edit-select-list{
  border: 1px solid rgba(34,36,38,.5);
  box-shadow: 0px 0px 2px black; 
  position:fixed;  /* this property prevents the autocomplete list from disappearing */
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
.tabulator .tabulator-loader {
 background-color:  rgba(255,255,2555,.7);
}
.tabulator .tabulator-loader .tabulator-loader-msg.tabulator-loading {
  border : 1px solid #D0D0FF;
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
  padding: 5px;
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

  <?php
    include "DataForm.php"; //   JS 
    include "Editors.php"; //   JS 
  ?>  

  <script>
  $(document).ready(function(){
     // alert("P");  
       $("#sidebar ul li").on("click",function(){
        $("#sidebar ul li").attr("class","");
           $(this).attr("class","active");
       })
      });
/*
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



  
   function autocomplete(inp, arrObj) {
    var arr=[];

    if(arrObj.length==0){
      closeAllLists();
      return;
    }
       
    for (i = 0; i < arrObj.length; i++){
       arr.push(arrObj[i]["name"]);
    }
    
  var currentFocus;
  /*execute a function when someone writes in the text field:
    function populateList (e) {
   // alert("inv");
      var a, b, i, val = inp.value;
      closeAllLists();
      if (!val) { return false;}
      currentFocus = -1;
      a = document.createElement("DIV");
      a.setAttribute("id", inp.id + "autocomplete-list");
      a.setAttribute("class", "autocomplete-items");
      inp.parentNode.appendChild(a);
      for (i = 0; i < arr.length; i++) {
        /*check if the item starts with the same letters as the text field value:
        if (arr[i].substr(0, val.length).toUpperCase() == val.toUpperCase()) {
          b = document.createElement("DIV");
          /*make the matching letters bold:
          b.innerHTML = "<strong>" + arr[i].substr(0, val.length) + "</strong>";
          b.innerHTML += arr[i].substr(val.length);
          b.setAttribute("data-itemid",arrObj[i]["id"]);
          b.setAttribute("data-itemvalue",arrObj[i]["name"]);
          /*insert a input field that will hold the current array item's value:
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
 // inp.addEventListener("input",function(){populateList();});
  populateList();
  /*execute a function presses a key on the keyboard:
  inp.addEventListener("keydown", function(e) {
      var x = document.getElementById(this.id + "autocomplete-list");
     // console.log("as  "+x);
      if (x) x = x.getElementsByTagName("div");
      if (e.keyCode == 40) {  // DOWN key
        currentFocus++;
        addActive(x);
      } else if (e.keyCode == 38) { //up
        currentFocus--;
        addActive(x);
      } else if (e.keyCode == 13) {
        e.preventDefault();
        if (currentFocus > -1) {
          /*and simulate a click on the "active" item:
          if (x) x[currentFocus].click();
        }
      }
  });
  function addActive(x) {
    if (!x)
     return false;
    removeActive(x);
    if (currentFocus >= x.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = (x.length - 1);
    /*add class "autocomplete-active":
      if( x[currentFocus])
     x[currentFocus].classList.add("autocomplete-active");
  }
  function removeActive(x) {
    for (var i = 0; i < x.length; i++) {
      x[i].classList.remove("autocomplete-active");
    }
  }

  
  function closeAllLists(elmnt) {
    var x = document.getElementsByClassName("autocomplete-items");
    for (var i = 0; i < x.length; i++) {
      if (elmnt != x[i] && elmnt != inp) 
        x[i].parentNode.removeChild(x[i]);
      
    }
  }


  /*execute a function when someone clicks in the document:
  document.addEventListener("click", function (e) {
      closeAllLists(e.target);
  });
}
*/

$(document).ready(function(){
 // console.log(this);
 // $("#mainWrapper").height(document.body.getBoundingClientRect().height+"px");
  //document.body.requestFullscreen();
});

function adjustHeight(){
  //$("#mainWrapper").height(document.body.getBoundingClientRect().height+"px");
}


  function toggleSidebar(){
     if(sidebar.style.marginLeft)
     sidebar.style.marginLeft="";
     else
     sidebar.style.marginLeft="0px";
  }
</script>


  <?php
// include "navbar.php"; 
  ?>
 

  
<span onclick="document.body.requestFullscreen().then(function(){adjustHeight();})" class=" fa expand-arrows-alt fa-awtext-center  text-primary" style="position:fixed; right:4px; bottom:4px; z-index:999;"><i class="fa fa-expand-arrows-alt"></i></span>


<div class="mobileHeader">
<div class="menu" onclick="toggleSidebar()" style=""><i class="fas fa-bars fa-fw"></i></div>
</div>
<div id="mainWrapper" class="wrapper" style="height:100%;">
   <div>
   <?php  include "sidebar.php";?>
   </div>
   <div id="mainContainer" style="width:100%; height:100%;background-color:#d0d0ff;" class="">
     <?php include "dash.php"; ?>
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
include "SalesTable.php";
include "SalesForm.php";
include "PurchaseTable.php";
include "PurchaseForm.php";

include "receiptSingleEntryTable.php";
include "receiptSingleEntryForm.php";
include "paymentSingleEntryTable.php";
include "paymentSingleEntryForm.php";

include "SettingsForm.php" ;
include "SalesPrintPage.php";

include "PaymentPrintPage.php";
include "ReceiptPrintPage.php";
include "AccountLedgerPrintPage.php";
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
ReceiptPromotion.init();
ReceiptPromotionTable.init();

AccountsTable.init();
SalesTable.init();
SalesForm.init();
PurchaseTable.init();
PurchaseForm.init();
ReceiptSingleEntryTable.init();
ReceiptSingleEntryForm.init();
PaymentSingleEntryTable.init();
PaymentSingleEntryForm.init();

SettingsForm.init();


// PROMOS START
function showItemPromotion(){
 clearMainContainer(); 
   mainContainer.appendChild( ItemPromotion.getRoot());
   ItemPromotion.newPromo();  

}
function showItemPromotionTable(){
 clearMainContainer();
   mainContainer.appendChild(ItemPromotionTable);
   ItemPromotionTable.refresh();  

}

function showReceiptPromotion(){
 clearMainContainer();
   mainContainer.appendChild( ReceiptPromotion.getRoot());
   ReceiptPromotion.newPromo();
  // ReceiptPromotionTable.refresh();  

}

function showReceiptPromotionTable(){
 clearMainContainer();
   mainContainer.appendChild( ReceiptPromotionTable.getRoot());
   ReceiptPromotionTable.refresh();  

}
//PROMOS END

function showSalesTable(){
  clearMainContainer();
   mainContainer.appendChild(SalesTable.getRoot());
   SalesTable.refresh();
}


function showSalesForm(obj){
   clearMainContainer();
   mainContainer.appendChild( SalesForm.getRoot());
   if(obj)
   SalesForm.editSale(obj);
   else
   SalesForm.newSale();

}

function showPurchaseTable(){
  clearMainContainer();
   mainContainer.appendChild(PurchaseTable.getRoot());
   PurchaseTable.refresh();
}
function showPurchaseForm(obj){
   clearMainContainer();
   mainContainer.appendChild( PurchaseForm.getRoot());
   if(obj)
   PurchaseForm.editPurchase(obj);
   else
   PurchaseForm.newPurchase();

}


function showReceiptSingleEntryTable(){
   clearMainContainer();
   mainContainer.appendChild( ReceiptSingleEntryTable.getRoot());
   ReceiptSingleEntryTable.refresh();
  }


  function showReceiptSingleEntryForm(obj){
   clearMainContainer();
   mainContainer.appendChild( ReceiptSingleEntryForm.getRoot());
   if(obj)
   ReceiptSingleEntryForm.editReceipt(obj);
   else
   ReceiptSingleEntryForm.newReceipt();

}


function showPaymentSingleEntryTable(){
   clearMainContainer();
   mainContainer.appendChild( PaymentSingleEntryTable.getRoot());
   PaymentSingleEntryTable.refresh();
  }


  function showPaymentSingleEntryForm(obj){
   clearMainContainer();
   mainContainer.appendChild( PaymentSingleEntryForm.getRoot());
   if(obj)
   PaymentSingleEntryForm.editPayment(obj);
   else
   PaymentSingleEntryForm.newPayment();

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
   mainContainer.appendChild( SettingsForm.getRoot());

}

function showAccount(item){
  clearMainContainer();
    if(item==null || item==undefined){
       AccountForm.newAccount();
    }
    else{
      AccountForm.editAccount(item);
    }
    mainContainer.appendChild(AccountForm.getRoot());

}
function showAccountsTable(){
  clearMainContainer();
    mainContainer.appendChild(AccountsTable.getRoot());
    AccountsTable.refresh()
}


function showDashboard(){
  clearMainContainer();
  Dashboard.refresh();
  mainContainer.appendChild(Dashboard.getRoot());
}

function showAllItems(){
  clearMainContainer();
  mainContainer.appendChild(ItemsTable.getRoot());
  ItemsTable.refresh();
}

function clearMainContainer(){
  while(mainContainer.hasChildNodes()){
    hiddenContainer.appendChild(mainContainer.firstChild);
  }
  
}

function showSalesPrintPage(data){
  SalesPrintPage.populate(data);
  printPage(SalesPrintPage); 
}

function showPaymentPrintPage(data){
  PaymentPrintPage.populate(data);
  printPage(PaymentPrintPage); 
}
function showReceiptPrintPage(data){
  ReceiptPrintPage.populate(data);
  printPage(ReceiptPrintPage); 
}
// AccountLedgerPrintPage
function showAccountLedgerPrintPage(data){
  AccountLedgerPrintPage.populate(data);
  printPage(AccountLedgerPrintPage); 
}

function printPage(page){
     // page.populate(data); 
       var c=document.createElement("DIV");
         c.setAttribute("id","printDialog");
         c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
       c.appendChild(page.getRoot());
       page.show();
        document.body.appendChild(c);
        window.onafterprint= function(){
        page.hide();
        document.body.appendChild(page.getRoot());
        var d=document.getElementById("printDialog");
          if(d){
              d.parentNode.removeChild(d);
           }
        }
     window.print();
}

/*
function printReceipt(obj){
  SalesPrintPage.populate(obj); 
       var c=document.createElement("DIV");
         c.setAttribute("id","printDialog");
         c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
       // c.innerHTML=response;
       c.appendChild(SalesPrintPage.getRoot());
       SalesPrintPage.show();
        document.body.appendChild(c);

        window.onafterprint= function(){
          SalesPrintPage.hide();
           document.body.appendChild(SalesPrintPage.getRoot());
            var d=document.getElementById("printDialog");
              if(d){
              d.parentNode.removeChild(d);
              }
          }
        window.print();
}


      

function printReceived(obj)
        {
         // alert ( obj);
        ReceiptPrintPage.populate(obj); 
     var c=document.createElement("DIV");
       c.setAttribute("id","printDialog");
       c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
     // c.innerHTML=response;
     c.appendChild(ReceiptPrintPage.getRoot());
     ReceiptPrintPage.show();
      document.body.appendChild(c);

      window.onafterprint= function(){
        ReceiptPrintPage.hide();
         document.body.appendChild(ReceiptPrintPage.getRoot());
          var d=document.getElementById("printDialog");
            if(d){
            d.parentNode.removeChild(d);
            }
        }
      window.print();
        }


function printPayments(obj)
        {
         PrintPayments.populate(obj);
     var c=document.createElement("DIV");
       c.setAttribute("id","printDialog");
       c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
     c.appendChild(PrintPayments.getRoot());
     PrintPayments.show();
      document.body.appendChild(c);
      window.onafterprint= function(){
        PrintPayments.hide();
         document.body.appendChild(PrintPayments.getRoot());
          var d=document.getElementById("printDialog");
            if(d){
            d.parentNode.removeChild(d);
            }
        }
      window.print();
 }


*/

function printAccountLedger(obj)
{
         accountLedger.populate(obj);
     var c=document.createElement("DIV");
       c.setAttribute("id","printDialog");
       c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
     // c.innerHTML=response;
     c.appendChild(accountLedger.getRoot());
     accountLedger.show();
      document.body.appendChild(c);

      window.onafterprint= function(){
        accountLedger.hide();
         document.body.appendChild(accountLedger.getRoot());
          var d=document.getElementById("printDialog");
            if(d){
            d.parentNode.removeChild(d);
            }
        }
      window.print();
        }
    // alert(response);




</script>

  </body>
</html>