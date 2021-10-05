<?php
    if(!isset($include_all))
      exit();
?>
<div id="PurchaseForm" style="min-height:100%;  min-width:100%; " class="container shadow card px-4 pb-2 pt-1 m-0">



<div class="row-12">
  
 <!-- ITEM DETAILS --> 
 <fieldset class="cardb px-2 pb-2" style="display:inline-block; ">
    <legend class="ml-1 mb-0 p-0  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  <b class=" text-center  text-primary" data-id="title">ADD PURCHASE VOUCHER </b> </legend>
     
     <div class="input-group input-group-sm mb-0">
        <div class="input-group-prepend">
        <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
        </div>
        <div style="display:inline-block; width:250px; position:relative;">
        <input data-first-focus=" " data-focus=" " data-id="account" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=accountlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control form-control-sm" placeholder="Party Name">
        </div>
        <div class="input-group-prepend ml-2">
        <div class="balance-banner" data-id="balanceBanner" style=""></div>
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
   
 

</fieldset>
</div>


<!-- TABLE -->
<div class="row">
  <div data-id="tableContainerParent" class="col-8"> 
    <div  data-focus=" "  data-focus-name="table" data-id="tableContainer" class="mx-0" style="height:460px; overflow-y:hide;"></div> 
  </div> 
 <div class="col-4" style="">
 <div data-id="sundryTableContainer" class="" style=""></div>
      <fieldset class="cardb px-3" style="">
        <legend class="ml-1 p-0  text-left" style="display:inline-block; font-size:1em; width:inherit;"> 
          <span class="text-center  text-primary ">Purchase Info</span> 
        </legend>
          <div class="row">
            <div class="col-7">Amount</div><div data-id="purchaseTotal" class="col-5">--</div> 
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
    <button data-id="save" type="button" class="btn btn-success">Save</button>
    <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    <button data-id="delete_" type="button" class="btn btn-danger">Delete</button>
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



 var PurchaseForm=new DataForm("PurchaseForm"); 
 PurchaseForm.onS=function(){
    this.save.onclick();
 }
 PurchaseForm.onSaveInstanceState=function(){
   this.vs=this.table.getVerticalScroll();
 }

 PurchaseForm.onRestoreInstanceState=function(){
  this.table.redraw(true);
  this.table.setVerticalScroll(Number(this.vs));
  this.sundryTable.redraw(true);
}

 PurchaseForm.newPurchase=function(){
     this.clearForm();
     this.focus();
     //this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account");    
     this.showShortcutBanner({
        "Alt + S":"Save"
    },"new purchase");
     this.save.innerHTML="save";
     this.title.innerHTML="NEW PURCHASE VOUCHER";
    this.delete_.style.display="none";   
    // PurchaseForm.account.selectedAutocompleteData=null;
    this.nameEditorParams.values=[];
    this.account._enable();
   
  PurchaseForm.save.onclick=function(){PurchaseForm.savePurchase()};
  PurchaseForm.cancel=function(){
    PurchaseForm.clearForm();
    eventStack.restoreState();
    };
  this.queryServer("../functions.php?action=newpurchasedetails")    /// ToDo
    .then(function(response){
        // console.log(response);
         var o=JSON.parse(response); 
         PurchaseForm.invoice.value=o.voucherNo;
         PurchaseForm.dateTime.value=o.date;
      
        
    })
    .catch(function(e){console.log("Quey server err "+e)});
   // this.registerAutocomplete(this.account); 
 }
 PurchaseForm.clearForm=function(){
    this.balanceBanner._hide();
    this.account.selectedAutocompleteData=null;
    this.account.value="";
    this.purchaseTotal.innerHTML="--";
    this.discount.innerHTML="--";
    this.tax.innerHTML="--";
    this.totalAmount.innerHTML="--";
    PurchaseForm.nameEditorParams.values=[];
    this.fillDummyData();
    PurchaseForm.purchaseDetailsDeleted={};
  };

 PurchaseForm.fillDummyData=function(){
  var rows=[];
     for(var i=1;i<101;i++)
        rows.push({serialNumber:"", name: "",quantity: 0,unit: 1,price:0,amount: 0,ac:"",id: "",filled:false });
       PurchaseForm.table.setData(rows);
        var sundryRows=[];
        for(var i=1;i<17;i++)
        sundryRows.push({serialNumber:"", type: "",value:12,unit: 1,price: "",amount: "",ac:"",id: "",filled:false });
         PurchaseForm.sundryTable.setData(sundryRows);
        // PurchaseForm.updateUi();
   }


 PurchaseForm.editPurchase=function(obj){
 // this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account");    
  this.showShortcutBanner({
        "Alt + S":"Update"
    });
  if(!(obj instanceof Object)){
   
      DataForm.prototype.queryServer("../functions.php?action=getpurchase&vno="+obj)
             .then(function(response){
                response=JSON.parse(response);
                PurchaseForm.editPurchase(response);
             });      
        return;
     }
     this.clearForm();
  this.clear();
  this.save.innerHTML="Update";
    this.title.innerHTML="UPDATE PURCHASE VOUCHER";
 this.save.onclick=function(){PurchaseForm.updatepurchase()};
 this.nameEditorParams.values=[];
  this.account._disable();
  this.dateTime._disable();
  this.delete_.style.display="inline-block";
  var party,purchase,purchaseDetail,purchaseSundry; 
    party=obj.party;  
    purchase=obj.purchase;
    purchaseDetail=obj.purchaseDetail;
    purchaseSundry=obj.purchaseSundry; 
    PurchaseForm.account.selectedAutocompleteData=party;
    this.account.value=party.name;
    this.invoice.value=purchase.id;
    this.dateTime.value=purchase.dateTimestamp; //.replace(" ","T");
   // console.log(purchase);
    purchaseDetail.forEach(function(e){
        e.filled=true;
        e.unit=parseInt(e.unit);
    }); 
    purchaseSundry.forEach(function(e){
        e.filled=true;
        e.type=parseInt(e.type);
    });  
     for(var i=purchaseDetail.length;i<100;i++)
     purchaseDetail.push({transactionId: purchase.id,serialNumber:"", name: "",quantity: 0,unit: 1,price:0,amount: 0,ac:"",id: "",filled:false });
     for(var i=purchaseSundry.length;i<16;i++)
        purchaseSundry.push({transactionId: purchase.id,serialNumber:"", type: "",value:12,unit: 1,price: "",amount: "",ac:"",id: "",filled:false });
        
   // console.log( purchaseSundry);
    PurchaseForm.table.setData(purchaseDetail);
    PurchaseForm.sundryTable.setData(purchaseSundry);
    this.updateSundryTable(); 
    this.updateUi();
    this.delete_.onclick=function(){
           PurchaseForm.deletePurchase(purchase.id);
      }
 }

 
 PurchaseForm.init = function(){
   /*
  var observer = new ResizeObserver(function(entries) {
      console.log(entries);
  entries.forEach(function(entry) {
   // PurchaseForm.tableContainer.style.width=(entry.contentRect.width-40)+"px"; 
   // PurchaseForm.tableContainer.style.height=(entry.contentRect.height-30)+"px"; 
   // console.log(entry.target + ': ' + JSON.stringify(entry.contentRect));
  });
});
//observer.observe(this.tableContainerParent);
*/
this.tabRef=SideBar.purchase;
this.account._onselect=function(e){
  if(!e)
      return;   /// May return null 
  PurchaseForm.balanceBanner.innerHTML=SalesForm.getBalance(e); /// Get balance of Party
  PurchaseForm.balanceBanner._show();

}
this.balanceBanner._hide();

var validate = function(cell,value)
{
    
    if (cell.getRow().getData().filled && Number(value) < 1 )  
    { 
      var field = cell.getField();
      
      str= field + " can't be empty or zero";
        PurchaseForm.showError(str);  
       // cell.getElement().focus();
        return false;
    }
   
    return true;
          
}
  this.cancel.onclick=function(){
    PurchaseForm.clearForm();
    eventStack.restoreState();
    };   
  
var clearNotFilledFormatter=function(cell, formatterParams, onRendered){
               var  rowData=cell.getRow().getData();
               if(rowData.filled)
                    return cell.getValue();
                    else
                    return "";
               }; 
var nameEditorParams={
              showListOnEmpty:true, //show all values when the list is empty,
               freetext:false, //allow the user to set the value of the cell to a free text entry
                allowEmpty:true, //allow empty string values
                searchFunc:function(term, values){ //search for exact matches
             var _this=this;     
                    var matches = [];
                    values
                       .forEach(function(o){
                        if(o.name.toLowerCase().indexOf(term.toLowerCase())>=0){
                            matches.push(o.name);
                        }
                    });
                      if(PurchaseForm.prevTerm!=term){
                        PurchaseForm.prevTerm=term;
                        PurchaseForm.queryServer("../functions.php?action=itemlistname&key="+ term)
                         .then(function(response){
                             var obj=JSON.parse(response);  
                                if(obj.values.length>0){
                               // _this.values=obj.values;
                                _this.refreshList(obj.values);
                              }
                                    
                         } 
                           ).catch(function(errorCode){});
                    }
                    return matches;
                },
                searchingPlaceholder:"Filtering ...", //set the search placeholder
              // emptyPlaceholder:"(Not found)", //set the empty list placeholder
               
          values:[]
    };
 
PurchaseForm.nameEditorParams=nameEditorParams;

  this.table = new Tabulator(this.tableContainer,{
           //  layout:"fitData",
            layout:"fitColumns",      //fit columns to width of table
         
        //  addRowPos:"top",          //when adding a new row, add it to the top of the table
         // history:true,             //allow undo and redo actions on the table
        
         // height:"100%",
         // paginationSize:16,         //allow 10 rows per page of data
          headerSort:false,
          cellEditCancelled:function(cell){
            // console.log("Cancelled")
            // cell.getTable().redrawRow(cell); 
                  },
                  dataChanged:function(data){
                  //data - the updated table data
                 },       
         // movableColumns:true,  
    columns:[ //Define Table Columns
            {title:"#", field:"serialNumber",headerSort:false,width:50,formatter:"rownum"},
            {title:"Product Name", field:"name",  editor:"autocomplete",cellEdited:function(cell){
                PurchaseForm.autoFillpurchaseRow(cell);
                 Editors.paintRow(cell.getRow(),cell);
                 cell.nav().next();
                  },cellEditCancelled:function(cell){
                     // cell.clearValidation();
                    if(cell.getRow().getData().filled && cell.getValue() && cell.getValue().length>0)
                       cell.nav().next();
                
                      
                  }, editorParams:nameEditorParams},   
            {title:"Qty.", field:"quantity",width:60, bottomCalc:"sum", headerSort:false, editor:Editors.input,formatter:clearNotFilledFormatter,
                validator: [ { type:validate } ],
                cellEdited:function(cell){
                  var  rowData=cell.getRow().getData();
                         rowData.amount=rowData.price*rowData.quantity;
                         if(!rowData.filled)
                           cell.getRow().update({quantity:0});
                          else
                          cell.getRow().update({amount:rowData.price*rowData.quantity}); 
                      Editors.paintRow(cell.getRow(),cell); 
                      if (rowData.filled && cell.getValue()> 0 )        
                            cell.nav().next();
                      else cell.getElement().focus();

                      PurchaseForm.updateSundryTable();
                     PurchaseForm.updateUi();
                      /// Paints row
                 //  cell.getTable().redrawRow(cell);
                  },editorParams:{properties:{type:"number",min:1}}},

            {title:"Unit", field:"unit", width:80, headerSort:false, //editor:"select",
                   editorParams:{      
                      values:[
                            {value:1,label:"PC"},
                            {value:2,label:"KG"},
                            {value:3,label:"Strips"},
                            {value:4,label:"Dozen"},
                            {value:5,label:"Ltr"}
                            ]
                    },
                  
                    formatter: function(cell, formatterParams, onRendered){
                      var rowData=cell.getRow().getData();
                      var rval="";
                      if(!rowData.filled)
                         return rval;
                         var value=cell.getValue();
                         var columnDefinitions=cell.getTable().getColumnDefinitions()[3].editorParams.values;
                          var len=columnDefinitions.length;
                           for(var i=0;i<len;i++)
                               if(columnDefinitions[i].value==value){
                                  rval=columnDefinitions[i].label;
                                 break;
                               }
                                    
                         return rval;
                     
                    }},
            {title:"Price(Rs)", field:"price",width:120, editor:Editors.input,editorParams:{min:1,properties:{min:1,type:"number"}}, headerSort:false,formatter:clearNotFilledFormatter,
               validator: [ { type:validate } ],
                cellEdited:function(cell){
                    var  rowData=cell.getRow().getData();
                    if(!rowData.filled)
                      return "";
                      rowData.amount=rowData.price*rowData.quantity;
                       cell.getRow().update({amount:rowData.amount});
                      Editors.paintRow(cell.getRow(),cell); 
                      if (cell.getValue()> 0 )        cell.nav().next();
                      else cell.getElement().focus();
                
                     PurchaseForm.updateSundryTable();
                     PurchaseForm.updateUi();
                    } },
                    
            {title:"Amount(Rs)", field:"amount", width:120, headerSort:false,sorter:"string",formatter:clearNotFilledFormatter , bottomCalc:"sum", bottomCalcParams :{ precision:2} },
            {title:"", field:"ac", width:50,headerSort:false,formatter:function(cell, formatterParams, onRendered){
              var rowData=cell.getRow().getData();
                 var p=document.createElement("span");
                   p.setAttribute("class","text-danger pl-1");
                   p.innerHTML='<i class="fa fa-trash fa-fw"></i>';
                   p.onclick=function(e){
                     if(rowData.serialNumber){
                       PurchaseForm.purchaseDetailsDeleted[rowData.serialNumber]=rowData.serialNumber;
                      /* if(confirm("Delte entry?"))
                        DataForm.prototype.queryServer("../functions.php?action=deletepurchasedetail&serialNumber="+rowData.serialNumber)
                             .then(function(response){
                                    response=JSON.parse(response);
                                     if(response.success){
                                      cell.getTable().deleteRow(cell.getRow());
                                       cell.getTable().addRow({filled:false,name:""});
                                     }
                                    //showPurchaseForm(response);
                                  });
                       */           
                     }
                      cell.getTable().deleteRow(cell.getRow());
                     cell.getTable().addRow({filled:false,name:""});
                     
                   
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
                        PurchaseForm.updateUi();
                    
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
                    var am=PurchaseForm.getTotalAmountOfpurchaseTable();
                    rowData.amount=(cell.getValue()*am/100);
                    Editors.paintRow(cell.getRow(),cell); 
                   // PurchaseForm.sundryTable.redraw(true);
                    PurchaseForm.updateUi();
                  }, 
                  editorParams:{min:0,max:99},
                  formatter:function(cell){
                    var rowData=cell.getRow().getData();
                     if(rowData.filled)
                        return cell.getValue()+"%";
                      else
                      return "";  
                  }},
                 
            {title:"Amount(Rs)", field:"amount",  headerSort:false, sorter:"string",formatter:function(cell){
                if(cell.getRow().getData().filled)
                  return PurchaseForm.number(cell.getValue());
                  else
                  return "";
            }},
           
           // {title:"Id", field:"id", visible:false}
            
          ]

        });
      
    PurchaseForm.fillDummyData();  
      
     }; 




PurchaseForm.getFilledPurchaseTableData=function(){ 
var _data=[];
    var row;
    var currentData=PurchaseForm.table.getData();
    var rowsCount= currentData.length;
    var serialNumber=1;
      for(var i=0;i<rowsCount;i++)
            if(currentData[i].filled){
              row={};
              Object.assign(row, currentData[i]);
              row.serialNumber=""; //serialNumber++;
              row.transactionType=1;
              _data.push(row);
            }
  return _data;     
}


PurchaseForm.savePurchase=function(){ 
 
     var partyData=PurchaseForm.account.selectedAutocompleteData;
   if(!partyData){
    PurchaseForm.showError("Please specify Party Name");
    PurchaseForm.account.focus();  
    return;
   }  
   var partyData={
       id:PurchaseForm.invoice.value,     /// id
       accountId:partyData.id,          // accountId
       mode:1,            // trainig/
       status: 1,
       dateTimestamp: ""
       
   };  

   var purchaseTableData=[];
   var sundryTableData=[];
   var data=PurchaseForm.getFilledPurchaseTableData();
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
       purchaseTableData.push(obj);
   });

   var data=PurchaseForm.getFilledSundryTableData();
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
      purchase:JSON.stringify(partyData),   // Purchase Data
      purchaseDetails:JSON.stringify(purchaseTableData),
      purchaseSundry:JSON.stringify(sundryTableData) 
    };
//console.log(totalData);
//return;

if(purchaseTableData.length==0){
    this.showError("Empty Table!");
    return;
}
  

  PurchaseForm.sendJSON("../functions.php?action=savepurchase",totalData)
  .then(function(res){
      res=JSON.parse(res);
        if(res.status){
        // PurchaseForm.newpurchase();              
        PurchaseForm.showSuccess(res.message);
        PurchaseForm.clearForm(); 
        PurchaseForm.newPurchase(); 
        }
         else
         PurchaseForm.showError(res.message); 
    }).
    catch(function(e){console.log(e);});


 }


PurchaseForm.updatepurchase= function(){
var editedCells= PurchaseForm.table.getEditedCells();
var rows=[];
editedCells.forEach(function(cell){
    var row=cell.getRow();
   if(!rows.includes(row)  && row.getData().filled)
      rows.push(row);
});  
var purchaseDetails=[];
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
  purchaseDetails.push(obj); 
  });
rows=[];     
editedCells= PurchaseForm.sundryTable.getEditedCells();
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


//console.log(purchaseDetails);

var totalData={
 purchase:JSON.stringify({}),
 purchaseDetails:JSON.stringify(purchaseDetails),
 purchaseSundry:JSON.stringify(sundryDetails),
 purchaseDetailsDeleted:JSON.stringify(PurchaseForm.purchaseDetailsDeleted) 
};
//console.log(totalData); 

PurchaseForm.sendJSON("../functions.php?action=updatepurchase",totalData)
.then(function(res){
   if(res.success){
   // PurchaseForm.newpurchase(); 
    var vno=PurchaseForm.invoice.value;
           DataForm.prototype.queryServer("../functions.php?action=getpurchase&vno="+vno)
           .then(function(response){
              response=JSON.parse(response);
              showPurchaseForm(response);
              PurchaseForm.showSuccess(res.message);
              
               
           }); 
  
   }
    else
    PurchaseForm.showError(res.message); 
}).
catch(function(e){console.log(e);});

 

 };


PurchaseForm.autoFillpurchaseRow=function(cell){
                 var val=cell.getValue();
                  var rowData=cell.getRow().getData();
                  var cells=cell.getRow().getCells();
                  var items=PurchaseForm.table.getColumnDefinitions()[1].editorParams.values;
                  rowData.filled=false;
                  var rval=cell.getRow().update({filled:false});
                      items.forEach(function(k){
                         if(k.name==val){  /// K represents Item table Row
                         // rowData.quantity=1;  
                         // rowData.unit=parseInt(k.unitId);
                         // rowData.price=k.purchasePrice;
                         // rowData.filled=true;
                          //rowData.amount=rowData.price*rowData.quantity;
                         // rowData.itemId=k.id;
                         
                          rval= cell.getRow().update(
                              {
                                quantity:1,
                                unit:parseInt(k.unitId),
                                price:k.purchasePrice,
                                filled:true,
                                amount:k.purchasePrice*1,
                                itemId:k.id,
                                ac:""

                              }
                              );
                        
                        } 
                      });
                   
                      PurchaseForm.updateSundryTable();
                      PurchaseForm.updateUi();
                      return rval;
}



PurchaseForm.getFilledSundryTableData=function(){
var _data=[];
    var row;
    var currentData=PurchaseForm.sundryTable.getData();
    var rowsCount= currentData.length;
    var  serialNumber=1;
      for(var i=0;i<rowsCount;i++)
            if(currentData[i].filled){
              row={};
              Object.assign(row, currentData[i]);
              row.serialNumber=""; //serialNumber++;
              //row.transactionType=1;
              _data.push(row);
            }
     return _data;       
}

PurchaseForm.updateSundryTable=function(){
     var data= this.sundryTable.getData();
     var amount= this.getTotalAmountOfpurchaseTable();
       for(var i=0;i<data.length;i++)
          {
            row=data[i];
           if(row.filled){
            row.amount= (amount*row.value/100);
           // console.log(row.amount);
           }
         
       }
       PurchaseForm.sundryTable.replaceData(data);
      // PurchaseForm.sundryTable.redraw(true);
     }
PurchaseForm.getTotalAmountOfpurchaseTable=function(){
    var data= this.getFilledPurchaseTableData();
     var amount=0;
      data.forEach(function(row){
          amount+=Number(row.amount);
      });
      return amount;
  }

  PurchaseForm.getTotalDiscount=function(){
    var data= this.getFilledSundryTableData();
     var discount=0;
      data.forEach(function(row){
           if(row.type==6)    /// Discount 6 ,  GST 7
          discount+=Number(row.amount);
      });
      return discount;
  }

  PurchaseForm.getTotalTax=function(){
    var data= this.getFilledSundryTableData();
     var tax=0;
      data.forEach(function(row){
           if(row.type==7)    /// Discount 6 ,  GST 7
          tax+=row.amount;
      });
      return tax;
  }


  PurchaseForm.updateUi=function(){
      var taxP=0,dscP=0;
      var data= this.getFilledSundryTableData();
      data.forEach(function(row){
        if(row.type==6)    /// Discount 6 ,  GST 7
             dscP+=Number(row.value);
          else if(row.type==7)    
             taxP+=Number(row.value);
      });
    

      var amount= this.number(PurchaseForm.getTotalAmountOfpurchaseTable());
      var discount=  this.number(amount*dscP/100);
      var tax=this.number((amount-discount)*taxP/100);
      PurchaseForm.purchaseTotal.innerText= amount;
      PurchaseForm.discount.innerText= discount;
      PurchaseForm.tax.innerText= tax;
     // console.log((amount-discount)+Number(tax));
      PurchaseForm.totalAmount.innerText=this.number((amount-discount)+Number(tax));

  } 
  PurchaseForm.number=function(num){
     // num=Number(num);
    return  Number(num).toFixed(2);
  }  

  PurchaseForm.deletePurchase=function(vno){
   // el.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
    //var vno=row.getData()["Vch/Bill No"];
    if(confirm("Delete Purchase?"))
   this.queryServer("../functions.php?action=deletepurchase&id="+vno)
   .then(function(response){
    var obj=JSON.parse(response);
              if(obj.success){
                PurchaseForm.cancel.click();
              }
             // SalesTable.table.deleteRow(row);
              else {
                PurchaseForm,showError("Failed to Delete....");
             // el.innerHTML='<i class="fa fa-spinner fa-trash fa-fw"></i>';
              }
   }).
   catch(function(err){console.log(err)});
  

  };
</script>
