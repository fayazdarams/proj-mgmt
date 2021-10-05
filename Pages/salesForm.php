<?php
    if(!isset($include_all))
      exit();
?>
<div id="SalesForm" style="min-height:100%;  min-width:100%; " class="container shadow card px-4 pb-2 pt-1 m-0">



  <div class="row-12 p-0 m-0" style=""> 
    
    <fieldset class=" px-2 pb-2" style="display:inline-block; ">
    <legend class="ml-1 mb-0 p-0  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  <b class=" text-center  text-primary" data-id="title">ADD Sales Voucher </b> </legend>
     
     <div class="input-group input-group-sm mb-0">
        <div class="input-group-prepend">
        <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
        </div>
        <div style="display:inline-block; width:250px; position:relative;">
        <input data-first-focus=" " data-focus=" " data-id="account" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=accountlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control form-control-sm" placeholder="Party Name">
        </div>
        <div class="input-group-prepend ml-3">
        <div class="balance-banner" data-id="balanceBanner" style=""></div>
          </div>
     <div class="input-group-append" data-id="transferOption">
    <div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <i class="fa fa-angle-down fa-fw"></i>
     </div>
    <div class="dropdown-menu">
      <a class="dropdown-item" data-toggle="modal" data-target="#tranferBill" href="#"><i class="fa fa-exchange-alt fa-fw"></i> Transfer</a>
    </div>

      </div>



        <div class="input-group-prepend ml-2">
        <span class="input-group-text"><i class="fa fa-receipt fa-fw"></i></span>
        </div>
        <div class="">
          <input  disabled="true"  data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm">
        </div> 

        <div class="input-group-prepend ml-2">
        <span class="input-group-text"><i class="fa fa-calendar-alt fa-fw"></i></span>
        </div>
        <div class="">
           <input disabled="true"  data-id="dateTime" data-field="_4" type="datetime" class="form-control form-control-sm"  value="">
         </div> 

      </div>



    <!--
    <div class="row">
           <div class="col">
                    <div class="row">
                      <div class="col">Party</div>
                        <div class="col-8">
                        <input data-first-focus=" " data-focus=" " data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=accountlistname&type=6&key=" autocomplete="google-stop-doing-this" data-id="account" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                      </div>
              </div>

              <div class="col">
                <div class="row ">
                        <div class="col">Invoice No</div>
                        <div class="col-7"> 
                        <input type="hidden" data-id="id" data-field="_1"  >  
                        <input  disabled="true" autocomplete="google-stop-doing-this" data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                 </div>
                   
              </div>

              
             <div class="col-5">
                 <div class="row">
                      <div class="col">Date & Time</div>
                      <div class="col-6">
                        <input disabled="true" autocomplete="google-stop-doing-this" data-id="dateTime" data-field="_4" type="datetime" class="form-control form-control-sm" placeholder="" value="">
                      </div>  
                  </div>
            </div>   

      </div>
     
-->
  
  </fieldset>
  
  </div>


<!-- TABLE -->
<div class="row">
    <div data-id="tableContainerParent" class="col-8"> 
      <div  data-id="tableContainer"  data-focus-name="table" data-focus=" " class="mx-0" style="height:460px; overflow-y:hide;"></div> 
    </div> 
   <div class="col-4" style="">
   <div data-id="sundryTableContainer" class="" style=""></div>
        <fieldset class="cardb px-3" style="">
          <legend class="ml-1 p-0  text-left" style="display:inline-block; font-size:1em; width:inherit;"> 
            <span class="text-center  text-primary ">Sales Info</span> 
          </legend>
            <div class="row">
              <div class="col-7">Sales Amount</div><div data-id="salesTotal" class="col-5">--</div> 
            </div> 
            <div class="row">
              <div class="col-7">Discount</div><div data-id="discount" class="col-5">--</div> 
            </div> 
            <div class="row">
              <div class="col-7">Tax</div><div data-id="tax" class="col-5">--</div> 
            </div> 
            <div class="row">
              <div class="col-7">Total</div><div data-id="totalAmount" class="col-5">--</div> 
            </div> 
        </fieldset>
        <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
         Indicates a successful action
       </div>   
       <div class="text-center m-0">
         
          <button data-id="save" <?= $expiryDays>0?"":'disabled="true"';?> type="button" class="btn btn-success">Save</button>
          <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
          <!--
          <button data-id="transfer" type="button" class="btn  btn-dark" data-toggle="modal" data-target="#tranferBill">Transfer</button>
          -->
          <button data-id="delete_" type="button" class="btn btn-danger">Delete</button>
        
    </div>
  </div>
   
</div>

      
<div class="modal fade mt-4" id="tranferBill" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                      <div class="modal-content">
                            <div class="modal-header text-center">
                                <h2 class="modal-title font-weight-bold">Transfer Bill</h2>
                            </div>
                            <div class="modal-body mx-10">
                                  <div class="md-form mb-10">

                                  <div class="input-group input-group mt-10 d-flex justify-content-center">
                                        <div class="input-group-prepend">
                                              <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
                                        </div>
                                        <div style="display:inline-block; width:300px; position:relative;">
                                                <input  data-focus=" " data-id="transferAccount" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=accountlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Party Name">
                                        </div>
                                  </div>
                          
                                        
                                  </div>

                            </div>
                            <div class="modal-footer d-flex justify-content-center">
                                  <button onclick="SalesForm.transferSale(SalesForm.transferAccount.selectedAutocompleteData)" class="btn btn-info">OK <i class="fa fa-paper-plane-o ml-1"></i></button>
				                          <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                            </div>
                      </div>
                </div>
            </div>
           
            


  </div>


    <style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>






<script>



var SalesForm=new DataForm("SalesForm"); 

SalesForm.onSInstanceState=function(){
   this.vs=this.table.getVerticalScroll();
 }

 SalesForm.onRestoreInstanceState=function(){
  this.table.redraw(true);
  this.table.setVerticalScroll(Number(this.vs));
  this.sundryTable.redraw(true);
}
SalesForm.onP=function(){
 
  var partyData=SalesForm.account.selectedAutocompleteData;   
  if(!partyData)
     return;
  var vno=this.invoice.value;
  var isNewSale=SalesForm.isNewSale();
  this.queryServer("../functions.php?action=getsale&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                var prevDetails={
                  "isCash" : partyData.name.toLowerCase()=="cash",
                  "newSale" : isNewSale,
                  "credit":Number(response.party.credit)+Number(response.party.openingBalanceCr),
                  "debit": Number(response.party.debit)+Number(response.party.openingBalanceDr),
                  "lastPayment" :  Number(response.party.lastPayment)
                };
                prevDetails.netBalance= Math.abs(prevDetails.debit-prevDetails.credit);
              //  if(prevDetails.netBalance==0)
              //    prevDetails.netBalanceSign="";
              //  else
                prevDetails.netBalanceSign=prevDetails.netBalance==0?"":prevDetails.debit>prevDetails.credit?" Dr":" Cr";
                response.prevDetails=prevDetails; 
                 showSalesPrintPage(response);
             });
};



SalesForm.onS=function(){   /// Save
   this.save.click();
};

SalesForm.onT=function(){
    if(this.transferOption._isVisible())
    $("#tranferBill").modal('show');
};

SalesForm.onL=function(){
  var partyData=SalesForm.account.selectedAutocompleteData;   
  //if(!partyData)
  //   return;
  showAccountLedger(partyData); 

}


SalesForm.onS=function(){
   this.save.click();
};

SalesForm.onCancel=function(){
  if(this.hasChanges() && confirm("Save Changes?")){
      if(this.isNewSale()){
          this.saveSale(function(){eventStack.restoreState()});
        }
      else {
        this.updateSale(function(){eventStack.restoreState()});
        }
   return false;
  }
  else
     return true;
  
};

SalesForm.hasChanges=function(){
var res=false;
  if(this.DELETED)   //  If the sale is deleted 
      return res;
   if( Object.keys(SalesForm.salesDetailsDeleted).length>0
      ||
      SalesForm.getEditedSalesTableData().length>0
      ||
      SalesForm.getEditedSundryTableData().length>0
      )   /// Deleted rows
      return true; 

 function rowChanged(row){
   if(row.serialNumber)
      row.serialNumber=row.serialNumber.trim();
  return (row.filled && !row.serialNumber && row.serialNumber.length==0)  // new ROw
       ; 
 }

 var data=this.table.getData(); // SalesTableData
 var _row;
  for(var i=0;i<data.length;i++){
       _row=data[i];
       if(rowChanged(_row)){
         res=true;
         break;
       }
    }
  if(!res){
     data=this.sundryTable.getData();
     for(var i=0;i<data.length;i++) {
         _row=data[i];
          if(rowChanged(_row)){
            res=true;
            break;
          } 
      }
  }

 return res; 
}

SalesForm.isNewSale=function(){
   return SalesForm.transferOption._isHidden();
}
 SalesForm.newSale=function(){
      // this.clear();
      SalesForm.clearForm();
       this.focus();
      // this.addKeyConfigurationFunction("new sale");
       this.showShortcutBanner({
          "Alt + S":"Save",
          "Alt + L": "Account Legder"  
       },"new sale");    
       this.transferOption._hide();
      // SalesForm.balanceBanner._hide();
       SalesForm.nameEditorParams.values=[];
      // SalesForm.account.selectedAutocompleteData=null;
       this.save.innerHTML="save";
        this.title.innerHTML="NEW SALES VOUCHER";
        SalesForm.delete_._hide();
       this.account._enable();
      
    SalesForm.save.onclick=function(){SalesForm.saveSale()};
    
    this.queryServer("../functions.php?action=newsaledetails")
      .then(function(response){
          //console.log(response);
           var o=JSON.parse(response); 
           SalesForm.invoice.value=o.voucherNo;
           SalesForm.dateTime.value=o.date;
      })
      .catch(function(e){console.log("Quey server err "+e)});
     // this.registerAutocomplete(this.account); 
   }

  SalesForm.clearForm=function(){
    this.DELETED=false;
    SalesForm.balanceBanner._hide();
    SalesForm.account.selectedAutocompleteData=null;
    SalesForm.account.value="";
    SalesForm.salesTotal.innerHTML="--";
    SalesForm.discount.innerHTML="--";
    SalesForm.tax.innerHTML="--";
    SalesForm.totalAmount.innerHTML="--";
    SalesForm.nameEditorParams.values=[];
    this.fillDummyData();
    SalesForm.salesDetailsDeleted={};
    SalesForm.salesSundryDeleted={};
  };


SalesForm.fillDummyData=function(){   
    var rows=[];
       for(var i=1;i<101;i++)
          rows.push({serialNumber:"", name: "",quantity: 0,unit: 1,price:0,amount: 0,ac:"",id: "",filled:false });
         SalesForm.table.setData(rows);
          var sundryRows=[];
          for(var i=1;i<17;i++)
          sundryRows.push({serialNumber:"", type: "",value:12,unit: 1,price: "",amount: "",ac:"",id: "",filled:false });
           SalesForm.sundryTable.setData(sundryRows);
          // SalesForm.updateUi();   
   }

SalesForm.editSale=function(obj){
 // this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+P : Print # Alt+I : Add Item # Alt+A : Add new Party # Alt+T : Transfer # Alt+R: New Receipt"); 
  this.showShortcutBanner({
          "Alt + S":"Update",
          "Alt + P" :"Print",
          "Alt + L": "Account Legder"  
       });
     if(!(obj instanceof Object)){
      DataForm.prototype.queryServer("../functions.php?action=getsale&vno="+obj)
             .then(function(response){
                response=JSON.parse(response);
                SalesForm.editSale(response);
             });
      // console.log("returning");      
        return;
     }

    this.clear();
    SalesForm.clearForm();
    SalesForm.transferOption._show();
    SalesForm.balanceBanner._hide();
    this.save.innerHTML="Update";
    this.title.innerHTML="UPDATE SALES VOUCHER";
    SalesForm.delete_.style.display="inline-block";
   // SalesForm.transfer.style.display="inline-block";
   this.save.onclick=function(){SalesForm.updateSale()};
  // this.transfer.onclick=function(){SalesForm.transferSale(obj.sale.id)};
   this.nameEditorParams.values=[];
    this.account._disable();
    this.dateTime._disable();
    var party,sale,salesDetail,salesSundry;
      party=obj.party;  
      sale=obj.sale;
      salesDetail=obj.salesDetail;
      salesSundry=obj.salesSundry; 
      SalesForm.account.selectedAutocompleteData=party;
      this.account.value=party.name;
      this.invoice.value=sale.id;
      this.dateTime.value=sale.dateTimestamp; //.replace(" ","T");
     // console.log(sale);
      salesDetail.forEach(function(e){
          e.filled=true;
          e.unit=parseInt(e.unit);
      }); 
      salesSundry.forEach(function(e){
          e.filled=true;
          e.type=parseInt(e.type);
         // e.sign="%";
      });  
       for(var i=salesDetail.length;i<100;i++)
       salesDetail.push({transactionId: sale.id,serialNumber:"", name: "",quantity: 0,unit: 1,price:0,amount: 0,ac:"",id: "",filled:false });
       for(var i=salesSundry.length;i<16;i++)
          salesSundry.push({transactionId: sale.id,serialNumber:"", type: "",value:12,unit: 1,price: "",amount: "",ac:"",id: "",filled:false });
          
     // console.log( salesSundry);
      SalesForm.table.setData(salesDetail);
      SalesForm.sundryTable.setData(salesSundry);
      this.updateSundryTable(); 
      this.updateUi();
      SalesForm.delete_.onclick=function(){
           SalesForm.deleteSale(sale.id);
      }

   }

   SalesForm.post=function(e){console.log("s")};
   SalesForm.init = function(){
     /*
    var observer = new ResizeObserver(function(entries) {
        console.log(entries);
    entries.forEach(function(entry) {
     // SalesForm.tableContainer.style.width=(entry.contentRect.width-40)+"px"; 
     // SalesForm.tableContainer.style.height=(entry.contentRect.height-30)+"px"; 
     // console.log(entry.target + ': ' + JSON.stringify(entry.contentRect));
    });
  });
  //observer.observe(this.tableContainerParent);
*/
this.tabRef=SideBar.sales;
SalesForm.balanceBanner._hide();

this.account._onselect=function(e){
   if(!e)
      return;   /// May return null 
   SalesForm.balanceBanner.innerHTML=SalesForm.getBalance(e);
   SalesForm.balanceBanner._show();
  

}
SalesForm.cancel.onclick=function(){
      if(eventStack.restoreState())
      SalesForm.clearForm();
      };

var validate = function(cell,value)
{
    var field = cell.getField();
    
    if (cell.getRow().getData().filled && Number(value) < 1 )  
    { 
      str= field + " can't be empty or zero";
        SalesForm.showError(str);  
       // cell.getElement().focus();
        return false;
    }
    
    if (field == "quantity")
    {
          if (SETTINGS.stockAlerts == true) //If the user has set stock alerts on.
          {
              var name=cell.getRow().getData().name;
             
              var items=SalesForm.table.getColumnDefinitions()[1].editorParams.values;
              
              items.forEach(function(k)
              {
                    if(k.name==name)
                    {  
                      
                        if ( k.minStockLevel ) //If the minimum stock level is defined for this item
                        {
                          quantity=0;
                          diffValue=value-cell.getValue();// (New value - Old value)
                          var data=SalesForm.getFilledSalesTableData();
                          data.forEach(function(row)
                          {  
                            if (row.name == name) 
                               quantity = quantity + Number(row.quantity);
                              
                          });
                          quantity=quantity  + diffValue;
                          if (k.stockBalance <= (quantity + Number(k.minStockLevel)) )  
                          {
                            SalesForm.showWarning("Item is running out of stock. Threshhold =" +   k.minStockLevel + " Remaining stock=" + (k.stockBalance  - quantity));  
                          }
                        }
                    } 
              })
          }
    }
          
    return true;
}
    
  var clearNotFilledFormatter=function(cell, formatterParams, onRendered){
                 var  rowData=cell.getRow().getData();
                 if(rowData.filled)
                      return cell.getValue();
                      else
                      return "";
                 }; 
  var myEvent=function(e){alert();} 
  var nameEditorParams;
  nameEditorParams={
                showListOnEmpty:true, //show all values when the list is empty,
                 freetext:false, //allow the user to set the value of the cell to a free text entry
                  allowEmpty:true, //allow empty string values
                  searchFunc:function(term, values){ //search for exact matches
               var _this=this;     
                      var matches = [];
                      values
                         .forEach(function(o){
                          if(o.name.toLowerCase().indexOf(term.toLowerCase())>=0){  /// FIX
                              o.value=o.name;
                              o.label=o.name;
                              matches.push(o);
                          }
                      });
                        if(SalesForm.prevTerm!=term){
                          SalesForm.prevTerm=term;
                          SalesForm.queryServer("../functions.php?action=itemlistname&key="+ term)
                           .then(function(response){
                               var obj=JSON.parse(response);  
                                  if(obj.values.length>0){
                                 // _this.values=obj.values;
                                 obj.values.forEach(function(r){
                                   r.value=r.name;
                                   r.label=r.name;
                                 });
                                  _this.refreshList(obj.values);
                                 // SalesForm.table.updateColumnDefinition("name",SalesForm.table.getColumnDefinitions()[1]);
                                  }
                                      
                           } 
                             ).catch(function(errorCode){});
                      }
                      return matches;
                  },
                  searchingPlaceholder:"Filtering ..." //set the search placeholder
                // emptyPlaceholder:"(Not found)", //set the empty list placeholder
            // ,elementAttributes :{onkeyup:SalesForm.post}    
            ,values:[]
            ,highlightFirst:true
      };
  
 SalesForm.nameEditorParams= nameEditorParams;
   var bl=function(){};
    this.table = new Tabulator(this.tableContainer,{
             //  layout:"fitData",
              layout:"fitColumns",      //fit columns to width of table
           
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
          
           // height:"100%",
           // paginationSize:16,         //allow 10 rows per page of data
            headerSort:false,
            //cellEditCancelled:function(cell){ },
                  //  dataChanged:function(data){
                  //  console.log("data changed");  
                    //data - the updated table data
                  // }, 
                       
               // selectable:true,        
           // movableColumns:true,
           /*
           onRowContextMenu:function(e,row){
             var rowData=row.getData();
             return rowData.filled && !rowData.serialNumber;
           },  
           rowContextMenu:[
              {
                  label:"Return",
                  action:function(e, row){
                     var rowData= row.getData();
                     // row.delete();
                     if(rowData.filled){
                       if(rowData.type==1)
                       rowData.type=2;
                       else
                       rowData.type=1;
                     row.update({type:rowData.type,name:rowData.name,amount:-Math.abs(rowData.amount)});
                     row.reformat();
                     }
                  }
              },
          ],
          */
      columns:[ //Define Table Columns
              {title:"#", field:"serialNumber",headerSort:false,width:50,formatter:"rownum"},
            //  {title:"type", field:"111",headerSort:false,width:50,editor:"select", editorParams:{
             //  "Sale":"Sale", "Ret":"Return"}
             // },
              {title:"Product Name", field:"name",editor:"autocomplete",cellEdited:function(cell){
                  SalesForm.autoFillSalesRow(cell)
                   Editors.paintRow(cell.getRow(),cell);
                   cell.nav().next();
                  // var rowData=cell.getRow().getData();
                    //  if(!rowData.filled && rowData.serialNumber.length==0)
                    //      cell.getRow().reformat();
                       
                    },cellEditCancelled:function(cell){
                    
                    if(cell.getRow().getData().filled && cell.getValue() && cell.getValue().length>0)
                       cell.nav().next();
                
                      
                  }, editorParams:nameEditorParams,formatter:function(cell, formatterParams, onRendered){
                     var rowData= cell.getRow().getData();
                      if(rowData.type==2)
                         return '<span style="color:red">'+cell.getValue()+ "</span>";
                         else
                         return  cell.getValue();
                  }},   
              {title:"Qty.", field:"quantity",width:60,bottomCalc:"sum", headerSort:false, editor:Editors.input,formatter:clearNotFilledFormatter,
                validator: [ { type:validate } ],
                cellEdited:function(cell){
                    var  rowData=cell.getRow().getData();
                         rowData.amount=rowData.price*rowData.quantity;
                         
                         if(!rowData.filled)
                           cell.getRow().update({quantity:0});
                          else
                            cell.getRow().update({amount:rowData.price*rowData.quantity}); 
                          Editors.paintRow(cell.getRow(),cell); 
                          

                     // if (rowData.filled && cell.getValue()> 0 )        
                      //      cell.nav().next();
                      
                    // else  
                    //        cell.getElement().focus();
                      // if(!rowData.filled)
                      // cell.getElement().focus();

                      SalesForm.updateSundryTable();
                     SalesForm.updateUi();
                },editorParams:{properties:{type:"number",min:1}}
                },

              {title:"Price(Rs)", field:"price",width:120, headerSort:false,editor:Editors.input,editorParams:{min:1,properties:{min:1,type:"number"}},formatter:clearNotFilledFormatter,
                validator: [ { type:validate } ],
                cellEdited:function(cell){
                    var  rowData=cell.getRow().getData();
                    if(!rowData.filled)
                      return "";
                      rowData.amount=rowData.price*rowData.quantity;
                      cell.getRow().update({amount:rowData.amount});
                      Editors.paintRow(cell.getRow(),cell); 
                     // if (cell.getValue()> 0 )       
                     //  cell.nav().next();
                     // else 
                     // cell.getElement().focus();
                
                     SalesForm.updateSundryTable();
                     SalesForm.updateUi();
                    } },
              {title:"Amount(Rs)", field:"amount", width:120, headerSort:false,sorter:"string",formatter:clearNotFilledFormatter , bottomCalc:"sum", bottomCalcParams :{ precision:2} },
              {title:"", field:"ac", width:50,headerSort:false,formatter:function(cell, formatterParams, onRendered){
                var rowData=cell.getRow().getData();
                   var p=document.createElement("span");
                     p.setAttribute("class","text-danger pl-1");
                     p.innerHTML='<i class="fa fa-trash fa-fw"></i>';
                     p.onclick=function(e){
                       if(SalesForm.getFilledSalesTableDataCount()<=1 && rowData.serialNumber){
                        SalesForm.delete_.click(); // Delete sale
                        return;
                       }
                       if(rowData.serialNumber){
                         SalesForm.salesDetailsDeleted[rowData.serialNumber]=rowData.serialNumber;
                       
                       }//else {
                        cell.getTable().deleteRow(cell.getRow());
                       cell.getTable().addRow({filled:false,name:""});
                      // }
                     
                     }
                 
                   // var  rowData=cell.getRow().getData();
                     if(rowData.filled)
                      return p;
                      else
                      return "";
              } },
             // {title:"Id", field:"id", visible:false}
              
            ]

     });
     this.table.redrawRow=function(cell){    /// REDRAWS ROW AND NAVIGATES TO THE NEXT CELL
         var  rowData=cell.getRow().getData();
          // if(!rowData.filled)
          //   return;
        
         var table=cell.getTable();
          var cells=cell.getRow().getCells();
          var i=0;
          var colNo=0;
          var length=cells.length;
           for(i=0;i<length;i++){
                if(cells[i]===cell){
                  colNo=i;
                  break;
                }
                }
          var rowNo=cell.getRow().getPosition();
          //table.redraw(true);
          cell.getRow().reformat();      
          table.getRowFromPosition(rowNo).getCells()[colNo].nav().next(); 
     };
     




var sundryEditorParams={
                     showListOnEmpty:true, //show all values when the list is empty,
                       freetext:false, //allow the user to set the value of the cell to a free text entry
                     // allowEmpty:true, //allow empty string values
                      values:[
                          {label:"Discount",value:6},
                          {label:"IGST",value:7}
                          
                          ]
                     
                     // searchingPlaceholder:"Filtering ...", //set the search placeholder
                     // emptyPlaceholder:"(Not found)", //set the empty list placeholder
                      };

      // SUNDRY TABLE
       this.sundryTable= new Tabulator(this.sundryTableContainer,{
              // layout:"fitData",
              layout:"fitColumns",      //fit columns to width of table
            height:180,
            paginationSize:10,         //allow 7 rows per page of data
            headerSort:false,
            keybindings:{
            "navRight" : 40, 
                },
           // movableColumns:true,  
      columns:[ //Define Table Columns
              {title:"#", field:"serialNumber",formatter:"rownum",width:50,headerSort:false},
              {title:"Bill Sundry", field:"type", width:120, editor:"select",cellEdited:function(cell){
                          var rowData= cell.getRow().getData();
                          rowData.filled=true;
                          this.updateRow(cell.getRow(),{value:0,amount:0});   
                          cell.nav().next();
                          SalesForm.updateUi();
                      
                    }, editorParams: sundryEditorParams,
                     formatter:function(cell,r,p){
                      var rval="";
                          var options=cell.getColumn().getDefinition().editorParams.values;
                            for(var i=0;i<options.length;i++){
                                 if(options[i].value==cell.getValue()){
                                     rval=options[i].label;
                                     break;
                                 }
                                      
                            }
                            return rval;
                     }
                    
                  },   
              
              {title:"@", field:"value",  headerSort:false, editor:"number", width:70,
                     cellEdited:function(cell){
                      var rowData=cell.getRow().getData();
                      var am=SalesForm.getTotalAmountOfSalesTable();
                      rowData.amount=(cell.getValue()*am/100);
                      Editors.paintRow(cell.getRow(),cell); 
                     // SalesForm.sundryTable.redraw(true);
                      SalesForm.updateUi();
                    }, 
                    editorParams:{min:0,max:99},
                    formatter:function(cell){
                      var rowData=cell.getRow().getData();
                       if(rowData.filled)
                          return cell.getValue()+"%";
                        else
                        return "";  
                    }},
                   
              {title:"Amount", field:"amount",  headerSort:false, sorter:"string",formatter:function(cell){
                  if(cell.getRow().getData().filled)
                    return SalesForm.number(cell.getValue());
                    else
                    return "";
              }},
             
             // {title:"Id", field:"id", visible:false}
              
            ]

          });
        
        
          SalesForm.fillDummyData();      
       }; 




SalesForm.getFilledSalesTableData=function(){
  var _data=[];
      var row;
      var currentData=SalesForm.table.getData();
      var rowsCount= currentData.length;
     // var serialNumber=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
               // row.serialNumber=""; //serialNumber++;
                row.transactionType=1;
                _data.push(row);
              }
    return _data;     
}

SalesForm.getFilledSalesTableDataCount=function(){
  var currentData=SalesForm.table.getData();
  var count=Number(0);   
     currentData.forEach(function(row){
       if(row.filled)
          count++;
     });
    return count;     
}


SalesForm.saveSale=function(callback){
        if(SalesForm.LOCKED)
             return; 
       var partyData=SalesForm.account.selectedAutocompleteData;
     if(!partyData){
      SalesForm.showError("Please specify Party Name");
      SalesForm.account.focus();  
      return;
     }  
     var partyData={
         id:SalesForm.invoice.value,     /// id
         accountId:partyData.id,          // accountId
         mode:1,            // trainig/
         status: 1,
         dateTimestamp: ""
         
     };  

     var salesTableData=[];
     var sundryTableData=[];
     var data=SalesForm.getFilledSalesTableData();
     data.forEach(function(row){   
         var obj={
              transactionId: partyData.id,
              serialNumber: "", // row.serialNumber,     ///name field is skipped
              type: 1,
              itemId: row.itemId,
              promoId:1,
              quantity: row.quantity,
              price: row.price,
              overridenAmount:row.price,

         };
         salesTableData.push(obj);
     });

     var data=SalesForm.getFilledSundryTableData();
     data.forEach(function(row){
         var obj={
              transactionId: partyData.id,
              serialNumber: "",//row.serialNumber,
              type: row.type,   // type;
              value:row.value
         };
         sundryTableData.push(obj);
     });

      var totalData={
        sales:JSON.stringify(partyData),
        salesDetails:JSON.stringify(salesTableData),
        salesSundry:JSON.stringify(sundryTableData) 
      };

  if(salesTableData.length==0){
      this.showError("Empty Table!");
      return;
  }
    
    SalesForm.sendJSON("../functions.php?action=savesales",totalData)
    .then(function(res){
        //res=JSON.parse(res);
          if(res.status){
              SalesForm.showSuccess(res.message);
               SalesForm.invoice.value=res.vno;
          if(confirm("Print voucher?")){
            SalesForm.onP();
        
         }
              SalesForm.clearForm();
              SalesForm.newSale(); 
              if(callback)
                  callback();
         
          }
           else
           SalesForm.showError(res.message); 
       

      }).
      catch(function(e){console.log(e);});


   }

SalesForm.getEditedSalesTableData=function(){
  return this.getEditedTableData(this.table);
}

SalesForm.getEditedSundryTableData=function(){
return this.getEditedTableData(this.sundryTable);
}

SalesForm.getEditedTableData=function(table){
var rows=[];
var editedCells= table.getEditedCells();
 editedCells.forEach(function(cell){
      var row=cell.getRow().getData();
     if(!rows.includes(row)  && row.filled)
        rows.push(row);
 });
 return rows;
}

SalesForm.updateSale= function(callback){
  if(SalesForm.LOCKED)
             return; 
             
var editedCells= SalesForm.table.getEditedCells();
var rows=[];
 editedCells.forEach(function(cell){
      var row=cell.getRow();
     if(!rows.includes(row)  && row.getData().filled)
        rows.push(row);
 });  
 var salesDetails=[];
 var sundryDetails=[];
  rows.forEach(function(r){
    var d=r.getData();
   var obj={
         transactionId: d.transactionId,
         serialNumber: d.serialNumber,    
         type: 1,
         itemId: d.itemId,
         promoId:1,
         quantity: d.quantity,
         price: d.price,
         overridenAmount:d.price,

    };
    salesDetails.push(obj); 
    });
rows=[];     
editedCells= SalesForm.sundryTable.getEditedCells();
editedCells.forEach(function(cell){
      var row=cell.getRow();
     if(!rows.includes(row) && row.getData().filled)
        rows.push(row);
 }); 

rows.forEach(function(r){
var d=r.getData();
 var obj={
        transactionId: d.transactionId,
         serialNumber: d.serialNumber,
         type: d.type,   // type;
         value:d.value
    };
    sundryDetails.push(obj); 
    });


 //console.log(salesDetails);

 var totalData={
   sales:JSON.stringify({}),
   salesDetails:JSON.stringify(salesDetails),
   salesSundry:JSON.stringify(sundryDetails),
   salesDetailsDeleted:JSON.stringify(SalesForm.salesDetailsDeleted)
 };
 //console.log(totalData); 

SalesForm.sendJSON("../functions.php?action=updatesales",totalData)
.then(function(res){
     if(res.success){ 
      var vno=SalesForm.invoice.value;
             DataForm.prototype.queryServer("../functions.php?action=getsale&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                showSalesForm(response);
                SalesForm.showSuccess(res.message);
                if(confirm("Print voucher?")){
                  SalesForm.onP();
        
              if(callback)
                  callback();  
             }
                 
             }).
             catch(function(e){alert(e)}) ; 
     }
      else
      SalesForm.showError(res.message); 
 }).
 catch(function(e){console.log(e);});
 
   
  
   };




SalesForm.transferSale=function(party)
{
  if(party==null)
      return;
      var vno=this.invoice.value; 
      var accountId=party.id;   
     // console.log(party);
                
         SalesForm.sendJSON("../functions.php?action=transfersale&vno="+vno + "&accountId=" + accountId)
         .then(function(res)
        {
          if(res.success)
          { 
                      SalesForm.showSuccess(res.message);
                     // SalesForm.editSale(vno);
                      $('#tranferBill').modal('hide');
                      SalesForm.transferAccount.value="";
                       SalesForm.transferAccount.selectedAutocompleteData=null;
                       SalesForm.account.selectedAutocompleteData=party;
                       SalesForm.account.value=party.name;
                    
            }
            else
                  SalesForm.showError(res.message); 
        }).catch(function(e){alert(e)}) ; 
};



SalesForm.autoFillSalesRow=function(cell){
                   var val=cell.getValue();
                    var rowData=cell.getRow().getData();
                    var cells=cell.getRow().getCells();
                   // var items=SalesForm.table.getColumnDefinitions()[1].editorParams.values;
                    var rval=null;
                    var selectedItem=cell.getColumn().getDefinition().editorParams.selectedItem;
                   // console.log(selectedItem);
                    rowData.filled=false;
                   // rval= cell.getRow().update({filled:false});
                   rval= cell.getRow().update(
                              {
                                quantity:1,
                                unit:parseInt(selectedItem.unitId),
                                price:selectedItem.salesPrice,
                                filled:true,
                                amount:selectedItem.salesPrice*1,
                                itemId:selectedItem.id,
                                ac:""

                              }
                              
                              );
    /*
                        items.forEach(function(k){
                           if(k.name==val){  /// K represents Item table Row
                           // rowData.quantity=1;  
                           // rowData.unit=parseInt(k.unitId);
                           // rowData.price=k.salesPrice;
                           // rowData.filled=true;
                           // rowData.amount=rowData.price*rowData.quantity;
                           // rowData.itemId=k.id;

                          rval= cell.getRow().update(
                              {
                                quantity:1,
                                unit:parseInt(k.unitId),
                                price:k.salesPrice,
                                filled:true,
                                amount:k.salesPrice*1,
                                itemId:k.id,
                                ac:""

                              }
                              
                              );

                             
                           } 
                        });
                     */
                        SalesForm.updateSundryTable();
                        SalesForm.updateUi();
                        return rval;
}



SalesForm.getFilledSundryTableData=function(){
  var _data=[];
      var row;
      var currentData=SalesForm.sundryTable.getData();
      var rowsCount= currentData.length;
      var  serialNumber=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
              //  row.serialNumber=""; //serialNumber++;
                //row.transactionType=1;
                _data.push(row);
              }
       return _data;       
}

 SalesForm.updateSundryTable=function(){
       var data= this.sundryTable.getData();
       var amount= this.getTotalAmountOfSalesTable();
         for(var i=0;i<data.length;i++)
            {
              row=data[i];
             if(row.filled){
              row.amount= (amount*row.value/100);
             // console.log(row.amount);
             }
           
         }
         SalesForm.sundryTable.replaceData(data);
        // SalesForm.sundryTable.redraw(true);
       }
SalesForm.getTotalAmountOfSalesTable=function(){
      var data= this.getFilledSalesTableData();
       var amount=0;
        data.forEach(function(row){
            amount+=Number(row.amount);
        });
        return amount;
    }

    SalesForm.getTotalDiscount=function(){
      var data= this.getFilledSundryTableData();
       var discount=0;
        data.forEach(function(row){
             if(row.type==6)    /// Discount 6 ,  GST 7
            discount+=Number(row.amount);
        });
        return discount;
    }

    SalesForm.getTotalTax=function(){
      var data= this.getFilledSundryTableData();
       var tax=0;
        data.forEach(function(row){
             if(row.type==7)    /// Discount 6 ,  GST 7
            tax+=row.amount;
        });
        return tax;
    }


    SalesForm.updateUi=function(){
        var taxP=0,dscP=0;
        var data= this.getFilledSundryTableData();
        data.forEach(function(row){
          if(row.type==6)    /// Discount 6 ,  GST 7
               dscP+=Number(row.value);
            else if(row.type==7)    
               taxP+=Number(row.value);
        });
      

        var amount= this.number(SalesForm.getTotalAmountOfSalesTable());
        var discount=  this.number(amount*dscP/100);
        var tax=this.number((amount-discount)*taxP/100);
        SalesForm.salesTotal.innerText= amount;
        SalesForm.discount.innerText= discount;
        SalesForm.tax.innerText= tax;
        SalesForm.totalAmount.innerText=this.number((amount-discount)+Number(tax));

    } 
    SalesForm.number=function(num){
       // num=Number(num);
      return  Number(num).toFixed(2);
    }  

  SalesForm.deleteSale=function(vno){
    if(confirm("Delete Sale?"))
   this.queryServer("../functions.php?action=deletesale&id="+vno)
   .then(function(response){
    var obj=JSON.parse(response);
              if(obj.success){
                SalesForm.clearForm();
                SalesForm.cancel.click();
              }
              else {
                alert("Failed to Delete....");
              }
   }).
   catch(function(err){console.log(err)});
  

  };

  SalesForm.getBalance=function(party){
   var credit=Number(party.credit)+Number(party.openingBalanceCr);
   var debit= Number(party.debit)+Number(party.openingBalanceDr);
    if(credit-debit>0){
      return "Credit Balance: "+ Number(credit-debit).toFixed(2);
    }
    else if(debit-credit>0)
     return "Debit Balance: "+ Number(debit-credit).toFixed(2);
     else 
       return "Balance: 0.00";
};
</script>






