<?php
header("Cache-Control: no-cache");
date_default_timezone_set("Asia/Kolkata");
include "../user.php";

  $u=new User(); 
  $u->initConnection() ;
  if(! $u->authWithCookies() || !$u->initUserConnection() ){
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
 <!-- 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>
  -->
  
<script type="text/javascript" src="tabulator.js?a=<?= time() ?>"></script>
  
	

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css"/>
    
   
    <!-- Bootstrap CSS -->
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
    
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
 
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
  <script src="https://momentjs.com/downloads/moment-with-locales.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css?a=2">
  
 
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

::-webkit-scrollbar {
    width: 16px;
    height: 16px;
  }
 
  ::-webkit-scrollbar-track {
    width:6px;
    background: rgba(200,200,200,0.5);
  }
  ::-webkit-scrollbar-thumb {
    background-color: rgba(50,50,150,0.4);
    border: 1px solid rgba(0,0,100,0.4);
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

 .balance-banner {
  box-shadow: -1px 1px 2px #A0A0A0;
   display:flex; 
   max-width:320px;
   color:#FFFFFF;
  border-left: 4px solid #8080FF;
  background-color:#3d40a9; 
  padding:3px;
  font-size:0.9em;
  
 }
 .shortcut-banner {
  box-shadow: -1px 1px 3px #A0A0A0;
  display:inline-block;
  max-width:820px;
  color:#1d0404;
  border-left: 4px solid #ff7349;
  background-color:#fffca7; 
  padding:3px;
  position:absolute;
  bottom:2px;
  left:2px;
  font-size:0.9em;
 }
 .pipe {
  color:#ff7349;
 }

 .input-group-prepend,.input-group-text{
  background-color:#D0D0FF; 
 }
 .input-group-text {
   color: #1010A0;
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
  overflow: hidden;
}  
.tabulator .tabulator-tableHolder {
  overflow-x:hidden;
  overflow-y:auto;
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
.tabulator .tabulator-header .tabulator-col .tabulator-col-content .tabulator-col-title{
 color:#0404a0;
}
.tabulator .tabulator-header .tabulator-col.tabulator-sortable .tabulator-col-title {
    padding-right: 5px;
    color:#0404a0;
}
.tabulator .tabulator-header .tabulator-col.tabulator-sortable[aria-sort=none] .tabulator-col-content .tabulator-col-sorter .tabulator-arrow{
  border-bottom-color:#218832;;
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
   
.tabulator-row .tabulator-cell.tabulator-editing input[type='search']  {
  
}


 .tabulator-row.tabulator-selected:hover {
    background-color: #769bcc!important;
    cursor: pointer;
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

.autocomplete-items {  /*  Set Parent node's position to relative */
  position: absolute;
  border: 1px solid #d4d4d4;
  border-bottom: none;
  border-top: none;
  z-index: 99;
  width:inherit;
  /*position the autocomplete items to be the same width as the container:*/
 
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



li[disabled]  {
  color:yellow;
}

  </style>

    <title></title>
  </head>
  <body class="bg-ligh" style="background-color:#d0d0ff">

  <?php
    include "DataForm.php"; //   JS 
    include "Editors.php"; //   JS 
  ?>  

<script>
    var SETTINGS={};
Array.prototype.insert = function ( index, item ) {
    this.splice( index, 0, item );
    };

Object.arrayEquals=function(arr1,arr2){
  var eq=true;
    if(Array.isArray(arr1) && Array.isArray(arr2)){
        var length=arr1.length;
        if(arr1.length!=arr2.length)
          return false;
          
         for(var i=0;i<length;i++){
              if(!Object.equals(arr1[i],arr2[i])){
                  eq=false;
                  break;
              }
         } 

    }
    else
     return false;
  return eq;   
}

Object.equals = function(obj1,obj2){
    if(typeof obj1 != "object" && typeof obj2 != "object"){
        if(obj1==obj2)
         return true;
         else
         return false;
    }
  var keys1 = Object.keys(obj1);
  var keys2 = Object.keys(obj2);
  if (keys1.length !== keys2.length) 
    return false;  
  var key;
  var rval=true;
  for(var i=0;i<keys1.length;i++){
      key=keys1[i];
    if (obj1[key] != obj2[key]) {
      rval=false;
      break;
    }
  }
  return rval;
  
}  


document.addEventListener("visibilitychange", event => {
  if (document.visibilityState == "visible") {
    console.log("tab is active")
  } else {
    console.log("tab is inactive")
  }
})

  $(document).ready(function(){  
       showDashboard();
     //  $("#sidebar ul li").on("mouseup",function(){
     //   $("#sidebar ul li").attr("class","");
     //      $(this).attr("class","active");
     //  });

      });

 Tabulator.prototype.saveScroll=function(){
          this._vs=this.getVerticalScroll();
          this._rowPosition=0;
        if(this.getSelectedRows().length>0) {
          var row=this.getSelectedRows()[0];
          this._rowPosition=row.getPosition();
            if( this._rowPosition<0 && (row=row.getTreeParent()))
            this._rowPosition=row.getPosition();
         // console.log(row.getPosition(true));
         // this._rowPosition=row.getPosition();
        }
         

      };
  Tabulator.prototype.restoreScroll=function(){
         if(this.getRows().length>this._rowPosition){
              this.deselectRow();  
              this.getRows()[this._rowPosition].select();
         }
         this.setVerticalScroll(Number(this._vs)); 
      };

   Tabulator.prototype.getVerticalScroll = function () {
        var rowHolder = this.rowManager.getElement();
        var scrollTop = rowHolder.scrollTop;
        return scrollTop;
        }
        Tabulator.prototype.setVerticalScroll = function (top) {
        var rowHolder = this.rowManager.getElement();
        rowHolder.scrollTop = top;
        }
        Tabulator.prototype.focus=function(){
          this.rowManager.getElement().focus(); 
        }
        Tabulator.prototype.setRowSelectListener=function(callback){
          var table=this;
          var el=table.element;
          function selectFirstRow(){
              table.deselectRow();
            if(table.getRows("active").length>0)
            table.getRows("active")[0].select();
          }
          function initialSelect(){
                if(table.getSelectedRows().length>0)
                return;
                selectFirstRow(); 
          }

          function selectNextRow(){
            if(table.getSelectedRows().length>0){
              var row =table.getSelectedRows()[0];
              if(row=row.getNextRow()){
                table.deselectRow();
                row.select();
              }
                  
            }
          }

          function selectPrevRow(){
            if(table.getSelectedRows().length>0){
              var row =table.getSelectedRows()[0];
              if(row=row.getPrevRow()){
                table.deselectRow();
                row.select();
              }
                  
            }
          }

        function makeSelectedVisible(){
        var selectedRow= table.getSelectedRows()[0];
        var rowHeight= selectedRow.getElement().getBoundingClientRect().height;
        var pos= selectedRow.getPosition();
        selectedRow.getElement().scrollIntoView(false);
        
        
        }

   el.addEventListener("keydown",function(e){
            e.preventDefault();
            initialSelect();
              switch(e.which){
                  case 37:
                  break;
                  case 38:      //Top
                    selectPrevRow();
                    makeSelectedVisible();
                  break;
                  case 39:
                  break;
                  case 40:
                    selectNextRow();
                    makeSelectedVisible();
                  break;  
                  case 13:   // Enter
                    if(callback && table.getSelectedRows().length>0){
                      callback(table.getSelectedRows()[0]);
                    }
                  break;
              }
          });
          el.addEventListener("focusout",function(e){
            table.deselectRow();
          });
          el.addEventListener("focusin",function(e){
            initialSelect();
          });

};




  var source = new EventSource("EventStream.php");
  source.onmessage = function(event) {
    //console.log(event);
     // return;
       if(!event.data)
          return;
      var res=JSON.parse(event.data);
     if(!res.loggedIn){
       document.body.innerHTML="";
        this.close();
       window.location=res.redirect;
       }
   // document.getElementById("myDIV").innerHTML = event.origin;
  };
  
  source.onopen=function(e){console.log("E stream opened")};
  //source.onerror=function(e){console.log("E stream Err")};


  window.addEventListener('online',  function(){online();});
  window.addEventListener('offline', function(){offline();});
  function online(){
    $(".offline").remove();
  }
  function offline(){
    var offlineTag=document.createElement("DIV");
    offlineTag.setAttribute("style","width:100%;height:100%; background-color:rgba(0,0,0,0.5); position:fixed; z-index:9999;");
    offlineTag.setAttribute("class","offline d-flex justify-content-center");
    offlineTag.innerHTML='<div class="text-warning text-center align-self-center"><i class="display-1 fa fw fa-exclamation-triangle"></i> <br><div class="m-3 display-4">No internet Connection!</div></div>';

    document.body.appendChild(offlineTag);
  }
function NumberFormat(n){
 return Number(n).toFixed(2);
}

  function toggleSidebar(){
     if(sidebar.style.marginLeft)
     sidebar.style.marginLeft="";
     else
     sidebar.style.marginLeft="0px";
  }
  function adjustHeight(){

  }
</script>


  <?php
// include "navbar.php"; 
  ?>
 

  
<span onclick="document.body.requestFullscreen().then(function(){adjustHeight();})" class=" fa expand-arrows-alt fa-awtext-center  text-primary" style="position:fixed; right:4px; bottom:4px; z-index:999;"><i class="fa fa-expand-arrows-alt"></i></span>


<div class="mobileHeader">
<div class="menu" onclick="toggleSidebar()" style=""><i class="fas fa-bars fa-fw"></i></div>
</div>
<!--
<div style="background-color:#7f44f5;color:#FFFFFF;" class="">
              abcd 
            </div>
-->
<div id="mainWrapper" class="wrapper" style="height:100%;">
   <div>
   <?php  include "sidebar.php";?>
   </div>
   <div style="width:100%; height:100%;">
   <!-- <header style="color:#FFFFFF;height:22px; text-align:center" class="" >
               abcd 
      </header>
-->
   <section id="mainContainer"  class="" style="overflow:hidden; height: calc(100% - (0px));">
     <?php include "dash.php"; ?>
    </section>
   <!-- <header style="color:#FFFFFF;height:22px; text-align:center" class="" >
               abcd 
      </header>  
-->      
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
include "AccountLedger.php";
include "ItemLedger.php";
include "Transactions.php";

include "receiptSingleEntryTable.php";
include "receiptSingleEntryForm.php";
include "paymentSingleEntryTable.php";
include "paymentSingleEntryForm.php";

include "SettingsForm.php" ;
include "SalesPrintPage.php";

include "PaymentPrintPage.php";
include "ReceiptPrintPage.php";
include "AccountLedgerPrintPage.php";
include "ItemLedgerPrintPage.php";
?>
</div>



<script>

class EventStack{
  constructor(){
    this.stack=[];
    var _this=this;
    var captureEvent=function(e){
       e.stopImmediatePropagation()
       e.stopPropagation();
       e.preventDefault();
    };

    document.body.addEventListener("keydown",
    function(e){
    //console.log(e);
     function performShortcutKey(e){
        var element=_this.getMainContainerDataForm();
        var dataForm=null;
        if( (e.altKey) && element._getForm)
             dataForm=element._getForm();
          else if(!($(e.target).is('input,textarea')) && ( e.ctrlKey || e.shiftKey) && element._getForm)
             dataForm=element._getForm();
          else
          return;   
              switch(e.which){
                case 65:   // A
                     captureEvent(e);
                     showAccount();
                break;
                case 73:   // I
                     captureEvent(e);
                     showItem();
                break;
                case 76:   // L
                     captureEvent(e);
                     if(dataForm.onShowAccountLedger)
                     dataForm.onShowAccountLedger();
                     else
                      showAccountLedger();
                    // showItem();  Ledger
                break;

                case 80:   // P
                  if(dataForm.onPrint){
                     captureEvent(e);
                     dataForm.onPrint();
                    } 
                break;
                case 82:  //R
                  captureEvent(e);
                  if(dataForm.onR){
                     dataForm.onR();
                  }
                  else
                showReceiptSingleEntryForm();
                break;

                case 83:   // S
                  captureEvent(e);
                  if(dataForm.onS){
                     dataForm.onS();
                  }
                  else
                  showSalesForm(); 
                break;

                case 84:   // T   
                  if(dataForm.onTransfer){
                     captureEvent(e);
                     dataForm.onTransfer();
                    } 
                break;
              }
             
         }

        // console.log(e);
      switch(e.which){
        case 27:   // ESC
           // restore the previous state only if the event is not fired from a Modal  
           if(!(e.target.classList.contains("modal")))  
           _this.restoreState();
           
        break;
        case 65: // A
        case 73:  /// I
        case 76:  /// L
        case 80:  /// P
        case 82:  ///R
        case 83: /// S
        case 84:  /// T
          performShortcutKey(e);
        break;
        case 91: // F1    Add Account
          showAccount();
          captureEvent(e);
        break;
        case 255: // F2    Add Item
          showItem();
          captureEvent(e);
        break;  

        break;
         default:
        // console.log(e.which);
      }
      return false;
      
      },false);
  }
  
  }
EventStack.prototype.saveState=function(){
       if(mainContainer.children.length<1)
         return;
      function saveInstanceState(df){
        if(df instanceof DataForm && df.onSaveInstanceState)
          df.onSaveInstanceState();  
      } 

   var _dataForm=this.getMainContainerDataForm(); 
   var _sideBar=$("#sidebar .active")[0];    
  if(_dataForm){  
    var obj={
        "dataForm": _dataForm,
        "sideBar" : _sideBar
        };
    if(this.push(obj)){ 
          saveInstanceState(_dataForm._getForm()); 
           this.disableTabOf(obj);
        }
    
    }
  else
  console.warn("Could not save current state(Invalid Node Type)");   
} 
EventStack.prototype.getMainContainerDataForm=function(){
  var _dataForm=mainContainer.children[0];      
  if(_dataForm.nodeType==1 && _dataForm.nodeName!=="script")
        return _dataForm;
   else
      null;     
}

EventStack.prototype.restoreState=function(){
  function restoreInstanceState(df){
        if(df instanceof DataForm && df.onRestoreInstanceState)
          df.onRestoreInstanceState();  
      } 

      var df=this.getMainContainerDataForm()._getForm();
     if(df.onCancel && !df.onCancel()){
              return false;
          }   
    var obj=this.pop(); //remove the last saved state
      if(obj && obj.dataForm==this.getMainContainerDataForm()){
          // console.warn("Can't restore the same state!");
          // console.warn("Looking for previous state!");
          this.enableTabOf(obj);
           obj=this.pop(); 
           }
      if(obj){
        clearMainContainer(); 
        mainContainer.appendChild(obj.dataForm);
        restoreInstanceState(obj.dataForm._getForm());
        SideBar.selectTab(obj.dataForm._getForm().tabRef); 
        this.enableTabOf(obj);    
      }
      return true;
 
}
EventStack.prototype.enableTabOf=function(obj){
  var tabRef=obj.dataForm._getForm().tabRef; 
     var stack=this.stack;
     var enable=true;
        for(var i=0;i<stack.length;i++)
             if(stack[i].dataForm._getForm().tabRef==tabRef){
                enable=false;
                break;
             }

    if(enable && tabRef){
      tabRef._enable();
      } 
} 
EventStack.prototype.disableTabOf=function(obj){
  var tabRef=obj.dataForm._getForm().tabRef; 
           if(tabRef){
             tabRef._disable();
             
             } 
} 

EventStack.prototype.push=function(obj){
  if(this.stack.length>0){
     var topObj=this.stack[this.stack.length-1];
       if(topObj.dataForm!==obj.dataForm){
          if(this.stack.length>=15){
            var pObj=this.stack.splice(0, 1);
            this.enableTabOf(pObj[0]);
          }
          this.stack.push(obj);
          return true;
          }
       else{
           // Discard 
           return false;
       }   
  }
  else {
  this.stack.push(obj);
  return true;
  }
}
EventStack.prototype.pop=function(){
  var obj;
    if(this.stack.length==1)
      obj=this.stack[this.stack.length-1];
      else 
      obj=this.stack.pop();
   return obj;   
}

var eventStack=new EventStack();

var hiddenContainer= document.getElementById("hiddenContainer");
var mainContainer=document.getElementById("mainContainer");

//var itemDetails= document.getElementById("itemDetails");
//var allItems=document.getElementById("allItems");
//var dashboard=document.getElementById("dashboard");

//var table;
SideBar.init();
Dashboard.init();
ItemForm.init();
ItemsTable.init();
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
AccountLedger.init();
ItemLedger.init();
Transactions.init();

SettingsForm.init();
SalesPrintPage.init();

///////////////////////////////////////////////  CAPTURE FIRST EVENT  ///////////////////
//eventStack.saveState();
////////////////////////////////////////////////////////////////////////////////////////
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
  eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild(SalesTable.getRoot());
   SalesTable.refresh();
  // eventStack.saveState();
  SideBar.selectTab(SalesTable.tabRef); 
}


function showSalesForm(obj){
  eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( SalesForm.getRoot());
   if(obj)
   SalesForm.editSale(obj);
   else
   SalesForm.newSale();
   SideBar.selectTab(SalesForm.tabRef); 
}

function showPurchaseTable(){
  eventStack.saveState(); 
  clearMainContainer();
   mainContainer.appendChild(PurchaseTable.getRoot());
   PurchaseTable.refresh();
   SideBar.selectTab(PurchaseTable.tabRef); 
}
function showPurchaseForm(obj){
  eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( PurchaseForm.getRoot());
   if(obj)
   PurchaseForm.editPurchase(obj);
   else
   PurchaseForm.newPurchase();
   SideBar.selectTab(PurchaseForm.tabRef); 

}


function showReceiptSingleEntryTable(){
  eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( ReceiptSingleEntryTable.getRoot());
   ReceiptSingleEntryTable.refresh();
   SideBar.selectTab(ReceiptSingleEntryTable.tabRef); 
  }


  function showReceiptSingleEntryForm(obj){
    eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( ReceiptSingleEntryForm.getRoot());
   if(obj)
   ReceiptSingleEntryForm.editReceipt(obj);
   else
   ReceiptSingleEntryForm.newReceipt();
   SideBar.selectTab(ReceiptSingleEntryForm.tabRef); 
}


function showPaymentSingleEntryTable(){
  eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( PaymentSingleEntryTable.getRoot());
   PaymentSingleEntryTable.refresh();
   SideBar.selectTab(PaymentSingleEntryTable.tabRef); 
  }


  function showPaymentSingleEntryForm(obj){
    eventStack.saveState(); 
   clearMainContainer();
   mainContainer.appendChild( PaymentSingleEntryForm.getRoot());
   if(obj)
   PaymentSingleEntryForm.editPayment(obj);
   else
   PaymentSingleEntryForm.newPayment();
   SideBar.selectTab(PaymentSingleEntryForm.tabRef); 
}



function showItem(item){
  eventStack.saveState(); 
  clearMainContainer();
    if(item==null || item==undefined){
       ItemForm.newItem();
    }
    else{
      ItemForm.editItem(item);
    }
    mainContainer.appendChild( ItemForm.root);
    SideBar.selectTab(ItemForm.tabRef); 
}

function showSettings(item){
  eventStack.saveState(); 
   clearMainContainer();
   // SettingsForm.editSettings();
   mainContainer.appendChild( SettingsForm.getRoot());
   SideBar.selectTab(SettingsForm.tabRef); 
}

function showAccount(item){
  eventStack.saveState(); 
  clearMainContainer();
    if(item==null || item==undefined){
       AccountForm.newAccount();
    }
    else{
      AccountForm.editAccount(item);
    }
    mainContainer.appendChild(AccountForm.getRoot());
    SideBar.selectTab(AccountForm.tabRef); 
}
function showAccountsTable(){
  eventStack.saveState(); 
    clearMainContainer();
    mainContainer.appendChild(AccountsTable.getRoot());
    AccountsTable.refresh();
    SideBar.selectTab(AccountsTable.tabRef); 
}


function showDashboard(){
  eventStack.saveState(); 
  clearMainContainer();
  Dashboard.refresh();
  mainContainer.appendChild(Dashboard.getRoot());
  SideBar.selectTab(Dashboard.tabRef); 
}

function showAllItems(){
  eventStack.saveState(); 
  clearMainContainer();
  mainContainer.appendChild(ItemsTable.getRoot());
  ItemsTable.refresh();
  SideBar.selectTab(ItemsTable.tabRef); 
}
function showAccountLedger(party){
  eventStack.saveState(); 
 clearMainContainer();
   mainContainer.appendChild(AccountLedger.getRoot());
   AccountLedger.refresh(); 
   if(party)
   AccountLedger.showLedgerOf(party);
   SideBar.selectTab(AccountLedger.tabRef); 

}

function showItemLedger(){
  eventStack.saveState();  
 clearMainContainer();
   mainContainer.appendChild(ItemLedger.getRoot());
   ItemLedger.refresh(); 
   SideBar.selectTab(ItemLedger.tabRef); 
}

function showTransactions(){
  eventStack.saveState();  
 clearMainContainer();
   mainContainer.appendChild(Transactions.getRoot());
   Transactions.refresh(); 
   SideBar.selectTab(Transactions.tabRef); 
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
function showItemLedgerPrintPage(data){
  ItemLedgerPrintPage.populate(data);
  printPage(ItemLedgerPrintPage); 
}




function printPage(page){


 // var prtContent = document.getElementById("printshot");
 /*
          var WinPrint = window.open('', '', 'letf=10,top=10,width=900,height=500');
          WinPrint.document.write(page.getRoot().innerHTML);
          WinPrint.document.close();
          WinPrint.focus();
          WinPrint.print();
          WinPrint.close()   


return;
*/

     // page.populate(data); 
       var c=document.createElement("DIV");
         c.setAttribute("id","printDialog");
         c.setAttribute("style"," width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
       c.appendChild(page.getRoot());
       page.show();
        document.body.appendChild(c);
        window.onafterprint= function(){
         // console.log("After");
        page.hide();
        document.body.appendChild(page.getRoot());
        var d=document.getElementById("printDialog");
          if(d){
              d.parentNode.removeChild(d);
           }
        }
     window.print();
}

function logout(){
   SettingsForm.sendJSON("../functions.php?action=logout",{a:1})
     .then(function(res){
         if(res.success)
          window.location=res.redirect;
          else
          location.reload();
     })
     .catch(function(e){

       console.log(e);
     });

   
}





</script>

  </body>
</html>