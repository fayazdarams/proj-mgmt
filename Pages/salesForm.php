
<div id="SalesForm" style="height:99%; display:flex-flow: column;" class="container shadow card px-4 pb-2 pt-1 my-1">

  <div class="row-12">
    

   <!-- ITEM DETAILS --> 
    <fieldset class="cardb px-2 py-1 pb-2" style="">
    <legend class="ml-1 p-0  text-left" style=" display:inline-block; font-size:1em; width:inherit;">  <b class=" text-center  text-primary" data-id="title">ADD Sales Voucher </b> </legend>
      <div class="row">
           <div class="col">
                    <div class="row">
                      <div class="col">Party</div>
                        <div class="col-8">
                        <input data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=accountlistname&type=6&key=" autocomplete="off" data-id="account" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                      </div>
              </div>

              <div class="col">
                <div class="row ">
                        <div class="col">Invoice No</div>
                        <div class="col-7"> 
                        <input type="hidden" data-id="id" data-field="_1"  >  
                        <input disabled="true" autocomplete="off" data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                 </div>
                   
              </div>

              
             <div class="col-5">
                 <div class="row">
                      <div class="col">Date & Time</div>
                      <div class="col-6">
                        <input autocomplete="off" data-id="date-time" data-field="_4" type="datetime-local" class="form-control form-control-sm" placeholder="" value="<?php $t=time(); echo date("Y-m-d",$t). "T" . date("H:i",$t);  ?>">
                      </div>  
                  </div>
            </div>   

      </div>
     
   
  
  </fieldset>
  </div>

  
<style type="text/css">
.tabulator-row {
  border-bottom: 1px solid rgba(34,36,38,.3);
}
.tabulator-row .tabulator-cell {
  border-right: 1px solid rgba(34,36,38,.3);
  padding:2px 4px;
}
</style>

<!-- TABLE -->
<div class="row">
  <div class="col-8"> 
  <div data-id="tableContainer" class="mx-0 " style=""></div> 
</div> 
   <div class="col-4" style="">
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
  </fieldset>
  </div>
</div>

<div class="row"> 
  <div class="col-8">
  <div data-id="sundryTableContainer" class="" style=""></div>
  </div>
    <div class="col-4">
    <div class="text-center m-2">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
       <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
         Indicates a successful action
       </div> 
   </div> 
  <div>



           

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
  // traceChildren(SalesForm,SalesForm,SalesForm);

   SalesForm.newSale=function(){
       this.clear();
       SalesForm.account.selectedAutocompleteData=null;

      if(this.account.hasAttribute("disabled"))
       this.account.removeAttribute("disabled");
    SalesForm.save.onclick=SalesForm.saveSale;
    SalesForm.cancel=function(){showSalesTable()};
    this.queryServer("../functions.php?action=newsaledetails")
      .then(function(response){
           console.log(response);
           var o=JSON.parse(response); 
           SalesForm.invoice.value=o.voucherNo;
           
           var rows=[];
       for(var i=1;i<101;i++)
          rows.push({serialNumber:i, name: "",quantity: 1,unit: 1,price:0,amount: 0,ac:"",id: "",filled:false });
         SalesForm.table.setData(rows);
          var sundryRows=[];
          for(var i=1;i<17;i++)
          sundryRows.push({serialNumber:i, type: "",sign: "%",at:"12",unit: 1,price: "",amount: "",ac:"",id: "",filled:false });
           SalesForm.sundryTable.setData(sundryRows);
          
      })
      .catch(function(e){console.log("Quey server err "+e)});
      this.registerAutocomplete(this.account); 
   }

   SalesForm.editSale=function(obj){
   
    this.account.setAttribute("disabled","true");

    var party,sale,salesDetail,salesSundry;
      party=obj.party;  
      sale=obj.sale;
      salesDetail=obj.salesDetail;
      salesSundry=obj.salesSundry; 
     
      this.account.value=party.name;
      this.invoice.value=sale.id;
      salesDetail.forEach(function(e){
          e.filled=true;
          e.unit=parseInt(e.unit);
      }); 
      salesSundry.forEach(function(e){
          e.filled=true;
          e.type=parseInt(e.type);
         // e.at=parseInt(e.value);
      });  
      console.log(salesDetail);
      SalesForm.table.setData(salesDetail);
      SalesForm.sundryTable.setData(salesSundry);

   }

   
   SalesForm.init = function(){
    this.cancel.onclick=function(){showSalesTable();};   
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
                          if(o.name.toLowerCase().indexOf(term.toLowerCase())==0){
                              matches.push(o.name);
                          }
                      });
                        if(matches.length==0){
                          SalesForm.queryServer("../functions.php?action=itemlistname&key="+ term)
                           .then(function(response){
                               var obj=JSON.parse(response);  
                                  if(obj.values.length>0)
                                  _this.values=obj.values
                                      
                           } 
                             ).catch(function(errorCode){});
                      }
                      return matches;
                  },
                  searchingPlaceholder:"Filtering ...", //set the search placeholder
                  emptyPlaceholder:"(Not found)", //set the empty list placeholder
                 
            values:[]
      };
   
 

    this.table = new Tabulator(this.tableContainer,{
              // layout:"fitData",
              layout:"fitColumns",      //fit columns to width of table
           
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
            //pagination:"local",       //paginate the data
            height:300,
            paginationSize:10,         //allow 7 rows per page of data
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
              {title:"#", field:"serialNumber",headerSort:false,width:50},
              {title:"Product Name", field:"name",width:220, sorter:"string", editor:"autocomplete",cellEdited:function(cell){
                   SalesForm.autoFillSalesRow(cell);
                   cell.getTable().redrawRow(cell); 
                    }, editorParams:nameEditorParams},   
              {title:"Qty.", field:"quantity",width:60, headerSort:false, editor:"number",formatter:clearNotFilledFormatter,cellEdited:function(cell){
                    var  rowData=cell.getRow().getData();
                         rowData.amount=rowData.price*rowData.quantity;
                       cell.getTable().redrawRow(cell); 
                         SalesForm.updateSundryTable();
                         SalesForm.updateUi();
                  },editorParams:{min:1}},
              {title:"Unit", field:"unit", width:80, headerSort:false, editor:"select",
                     editorParams:{      
                        values:[
                              {value:1,label:"PC"},
                              {value:2,label:"KG"},
                              {value:3,label:"Strips"},
                              {value:4,label:"Dozen"},
                              {value:5,label:"Ltr"}
                              ]
                      },
                      cellEdited:function(cell,e){ 
                        console.log(cell);
                       // cell.getTable().redrawRow(cell);  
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
              {title:"Price(Rs)", field:"price",width:120, editor:"number", headerSort:false,formatter:clearNotFilledFormatter,cellEdited:function(cell){
                   var  rowData=cell.getRow().getData();
                   if(!rowData.filled)
                      return "";
                     rowData.amount=rowData.price*rowData.quantity;  
                      cell.getTable().redrawRow(cell); 
                     SalesForm.updateSundryTable();
                     SalesForm.updateUi();
                    } },
              {title:"Amount(Rs)", field:"amount", width:120, headerSort:false,sorter:"string",formatter:clearNotFilledFormatter },
              {title:"", field:"ac", width:50,headerSort:false,formatter:function(cell, formatterParams, onRendered){
                  
                   var p=document.createElement("span");
                     p.setAttribute("class","text-danger pl-1");
                     p.innerHTML='<i class="fa fa-trash fa-fw"></i>';
                     p.onclick=function(cell){
                          alert("de");
                     }
                 
                    var  rowData=cell.getRow().getData();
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
          table.redraw(true);
          table.getRowFromPosition(rowNo).getCells()[colNo].nav().next(); 
     };
     




var sundryEditorParams={
                     showListOnEmpty:true, //show all values when the list is empty,
                       freetext:false, //allow the user to set the value of the cell to a free text entry
                      allowEmpty:true, //allow empty string values
                      values:[
                          {name:"Discount",type:6, value:12},
                          {name:"IGST",type:7, value:18}
                          
                          ],
                      searchFunc:function(term, values){
                        var matches = [];
                         values
                         .forEach(function(o){
                          if(o.name.toLowerCase().indexOf(term.toLowerCase())==0){
                              matches.push(o.name);
                          }
                           });
                           return matches;
                        },
                      searchingPlaceholder:"Filtering ...", //set the search placeholder
                      emptyPlaceholder:"(Not found)", //set the empty list placeholder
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
              {title:"#", field:"serialNumber",width:50,headerSort:false},
              {title:"Bill Sundry", field:"type", width:220,sorter:"string", editor:"autocomplete",cellEdited:function(cell){
                    //console.log("cell Edited"+cell.getValue());
                            SalesForm.autoFillSundaryRow(cell);
                          
                      
                    }, editorParams: sundryEditorParams
                  
                  },   
              
              {title:"@", field:"at",  headerSort:false, editor:"number",
                     cellEdited:function(cell){
                      var rowData=cell.getRow().getData();
                      var am=SalesForm.getTotalAmountOfSalesTable();
                      rowData.amount=(cell.getValue()*am/100);
                      SalesForm.sundryTable.redraw(true);
                      SalesForm.updateUi();
                    }, 
                    editorParams:{min:0},
                      formatter:function(cell, formatterParams, onRendered){
                        var rowData=cell.getRow().getData();
                        if(!rowData.filled)
                           return "";
                          else 
                        return cell.getValue()
                                                  
                      }},
              {title:"", field:"sign", headerSort:false,
                      formatter(cell, formatterParams, onRendered){
                        var rowData=cell.getRow().getData();
                        if(!rowData.filled)
                           return "";
                          else 
                        return cell.getValue()
                                                  
                      }},       
              {title:"Amount(Rs)", field:"amount",  headerSort:false, sorter:"string",formatter:clearNotFilledFormatter},
             
             // {title:"Id", field:"id", visible:false}
              
            ]

          });
        
        
        
       }; 




SalesForm.getFilledSalesTableData=function(){
  var _data=[];
      var row;
      var currentData=SalesForm.table.getData();
      var rowsCount= currentData.length;
      var serialNumber=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
                row.serialNumber=serialNumber++;
                row.transactionType=1;
                _data.push(row);
              }
    return _data;     
}
SalesForm.saveSale=function(){
   
       var partyData=SalesForm.account.selectedAutocompleteData;
     if(!partyData){
      //alert("Please specify Party Name");
      SalesForm.showError("Please specify Party Name");
      SalesForm.account.focus();  
      return;
     }
    // console.log(partyData);   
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
              serialNumber: row.serialNumber,     ///name field is skipped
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
              serialNumber: row.serialNumber,
              type: row.typeCode,
              value:row.at

         };
         sundryTableData.push(obj);
     });

      var totalData={
        sales:JSON.stringify(partyData),
        salesDetails:JSON.stringify(salesTableData),
        salesSundry:JSON.stringify(sundryTableData) 
      };

    // console.log(totalData);

    //this.sendJSON("../functions.php?action=savesales",{data:JSON.stringify(SalesForm.table.getData())})
    //.done(function(res){alert(res)});

    SalesForm.sendJSON("../functions.php?action=savesales",totalData)
    .done(function(res){
      alert(res);
       
        res=JSON.parse(res);
          if(res.status){
          SalesForm.showSuccess(res.message);
          SalesForm.newSale();
          }
           else
           SalesForm.showError(res.message); 
       

      });

   }

SalesForm.autoFillSalesRow=function(cell){
                   var val=cell.getValue();
                    var rowData=cell.getRow().getData();
                    var cells=cell.getRow().getCells();
                    var items=SalesForm.table.getColumnDefinitions()[1].editorParams.values;
                    rowData.filled=false;
                        items.forEach(function(k){
                           if(k.name==val){  /// K represents Item table Row
                            rowData.quantity=1;  
                            rowData.unit=parseInt(k.unitId);
                            rowData.price=k.salesPrice;
                            rowData.filled=true;
                            rowData.amount=rowData.price*rowData.quantity;
                            rowData.itemId=k.id;
                           } 
                        });
                     
                        SalesForm.updateSundryTable();
                        SalesForm.updateUi();
}

SalesForm.autoFillSundaryRow=function(cell){
                   var val=cell.getValue();
                    var rowData=cell.getRow().getData();
                    var items=SalesForm.sundryTable.getColumnDefinitions()[1].editorParams.values;
                    rowData.filled=false;
                        items.forEach(function(k){
                           if(k.name==val){  /// K represents Sundry type Row
                              var am=SalesForm.getTotalAmountOfSalesTable();
                               am=(k.value*am/100);
                            rowData.amount=am;
                            rowData.filled=true;
                            rowData.at=k.value;    
                            rowData.type=k.name;    // TYPE code
                            rowData.typeCode= k.type;  /// DETAIL
                           // console.log( k);
                          } 
                        });
                        SalesForm.sundryTable.redraw(true);
                        SalesForm.updateUi();
                      //  console.log(cell);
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
                row.serialNumber=serialNumber++;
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
              row.amount= (amount*row.at/100);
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
            amount+=row.amount;
        });
        return amount;
    }

    SalesForm.getTotalDiscount=function(){
      var data= this.getFilledSundryTableData();
       var discount=0;
        data.forEach(function(row){
             if(row.typeCode==6)    /// Discount 6 ,  GST 7
            discount+=row.amount;
        });
        return discount;
    }

    SalesForm.getTotalTax=function(){
      var data= this.getFilledSundryTableData();
       var tax=0;
        data.forEach(function(row){
             if(row.typeCode==7)    /// Discount 6 ,  GST 7
            tax+=row.amount;
        });
        return tax;
    }


    SalesForm.updateUi=function(){
        SalesForm.salesTotal.innerText=SalesForm.getTotalAmountOfSalesTable();
        SalesForm.discount.innerText= SalesForm.getTotalDiscount();
        SalesForm.tax.innerText= SalesForm.getTotalTax();
    }   


</script>
