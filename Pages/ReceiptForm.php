
<div id="ReceiptForm" class="container shadow card px-4 pb-2 pt-1 my-1">
  <div class="row-1">
      <fieldset class="cardb px-2 py-1 pb-2" >
        <div class="ml-1 text-center text-primary" style=" display:block; font-size:1em; width:inherit;"> <b mark  data-id="title">ADD Receipt Voucher</b> </div>
          <div class="col-8">
             <div class="row">
                  <input type="hidden" data-field="_1" value="<?php echo time(); ?>">  
                  <div class="col-4">Date:&nbsp;&nbsp; <span><?php $t=time(); echo date("Y-m-d",$t);  ?></span></div> 
                  <div class="col-4">Time:&nbsp; &nbsp;<span><?php $t=time(); echo date("H:i",$t);  ?></span></div> 
              </div>          
          </div>   
          <style type="text/css">
              .tabulator-row { border-bottom: 1px solid rgba(34,36,38,.3);}
              .tabulator-row .tabulator-cell {  border-right: 1px solid rgba(34,36,38,.3);  padding:2px 4px;}
          </style>
          <!-- TABLE -->
        <div class="wrapper">
          <div data-id="tableContainer" class="mx-0" style="max-width:730px;"></div>  
          <div style="width:300px"> </div>
        </div>
        <div class="text-center m-2">
          <button data-id="save" type="button" class="btn btn-success">Save</button>
          <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
        </div>
        <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
            Indicates a successful action
        </div>        
    </div>
</div>
</fieldset>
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



   var ReceiptForm=new DataForm("ReceiptForm"); 
  // traceChildren(ReceiptForm,ReceiptForm,ReceiptForm);

   ReceiptForm.newSale=function(){
      }
  

   
   ReceiptForm.init = function(){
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
              
                     // console.log(this.values);
                      var matches = [];
                      values
                         .forEach(function(o){
                          if(o.name.toLowerCase().indexOf(term.toLowerCase())==0){
                              matches.push(o.name);
                          }
                      });
                        if(matches.length==0){
                          ReceiptForm.queryServer("../functions.php?action=itemlistname&key="+ term)
                           .then(function(response){
                               var obj=JSON.parse(response);  
                              _this.values=obj.values;    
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
           // movableColumns:true,  
      columns:[ //Define Table Columns
              {title:"#", field:"serialNo",headerSort:false,width:50},
              {title:"D/C", field:"entry_type",width:10, sorter:"string", editor:"autocomplete"},
              {title:"Account", field:"account",width:300,  editor:"number"},
              {title:"Debit", field:"debit", width:100, editor:"number"},
              {title:"credit", field:"credit", width:100, editor:"number"},
              {title:"short Narration", field:"remarks", width:300, editor:"number"}
            ]

     });
       var rows=[];
       for(var i=1;i<50;i++)
          rows.push({serialNo:i, entry_type: "",account: "",debit: "",credit: "",remarks: "" });
      this.table.setData(rows);
var sundryEditorParams={
                  showListOnEmpty:true, //show all values when the list is empty,
                       freetext:false, //allow the user to set the value of the cell to a free text entry
                      allowEmpty:true, //allow empty string values
                      values:[
                          {name:"Discount",type:1, value:12},
                          {name:"IGST",type:2, value:18}
                          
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

      
        

          var sundryRows=[];
          for(var i=1;i<17;i++)
          sundryRows.push({serialNo:i, type: "",sign: "%",at:"12",unit: "",price: "",amount: "",ac:"",id: "",filled:false });
           this.sundryTable.setData(sundryRows);
        
       }; 




ReceiptForm.getFilledSalesTableData=function(){
  var _data=[];
      var row;
      var currentData=ReceiptForm.table.getData();
      var rowsCount= currentData.length;
      var serialNo=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
                row.serialNo=serialNo++;
                row.transactionType=1;
                _data.push(row);
              }
    return _data;     
}
ReceiptForm.saveSale=function(){
     var _data=[];
      var row;
      var currentData=ReceiptForm.table.getData();
      var rowsCount= currentData.length;
      var serialNo=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
                row.serialNo=serialNo++;
                row.transactionType=1;
                _data.push(row);
              }
      console.log(_data);
   // this.sendJSON("../functions.php?action=savesales",{data:JSON.stringify(ReceiptForm.table.getData())})
    //.done(function(res){alert(res)});
   }

ReceiptForm.getFilledSundryTableData=function(){
  var _data=[];
      var row;
      var currentData=ReceiptForm.sundryTable.getData();
      var rowsCount= currentData.length;
      var serialNo=1;
        for(var i=0;i<rowsCount;i++)
              if(currentData[i].filled){
                row={};
                Object.assign(row, currentData[i]);
                row.serialNo=serialNo++;
                //row.transactionType=1;
                _data.push(row);
              }
       return _data;       
}

 ReceiptForm.updateSundryTable=function(){
        getFilledSalesTableData();
       }
ReceiptForm.getTotalAmountOfSalesTable=function(){
      var data= this.getFilledSalesTableData();
       var amount=0;
        data.forEach(function(row){
            amount+=row.amount;
        });
        return amount;
    }


</script>
