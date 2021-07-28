
<div id="SalesForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD Sales Voucher </b>
  </div>
 </div>

  <div class="row-12">
    

   <!-- ITEM DETAILS --> 
    <fieldset class="cardb px-2 py-2 pb-3" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Item Details </legend>
      <div class="row">
              <div class="col">
                <div class="row ">
                        <div class="col">Invoice No</div>
                        <div class="col-7"> 
                        <input type="hidden" data-id="id" data-field="_1"  >  
                        <input autocomplete="off" data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                 </div>
                   

              </div>

              <div class="col">
                    <div class="row">
                      <div class="col">Party</div>
                        <div class="col-8">
                        <input autocomplete="off" data-id="account" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
                        </div>  
                      </div>
              </div>
             <div class="col-5">
                 <div class="row">
                      <div class="col">Date & Time</div>
                      <div class="col-6">
                        <input autocomplete="off" data-id="date-time" data-field="_4" type="datetime-local" class="form-control form-control-sm" placeholder="">
                      </div>  
                  </div>
            </div>   

      </div>
     
   
  
  </fieldset>
  </div>

  


<!-- TABLE -->
  <div data-id="tableContainer" class="">
    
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


   


  
    
  


  <div class="row">
    <div class="text-center pt-4 pr-4">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
</div>


<script>



   var SalesForm=new DataForm("SalesForm"); 
  // traceChildren(SalesForm,SalesForm,SalesForm);


   SalesForm.init = function(){
   
  var nameEditorParams={
                showListOnEmpty:true, //show all values when the list is empty,
                 freetext:false, //allow the user to set the value of the cell to a free text entry
                  allowEmpty:true, //allow empty string values
                  searchFunc:function(term, values){ //search for exact matches
               var _this=this;     
               SalesForm.queryServer("../functions.php?action=itemlistname&key="+ term)
                  .then(function(response){
                    var obj=JSON.parse(response);  
                    _this.values=obj.values; 
                   // SalesForm.table.redraw();   
                     } 
                      ).catch(function(errorCode){});

              
                     // console.log(this.values);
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
                 
            values:[]
      };
   

    this.table = new Tabulator(this.tableContainer,{
              layout:"fitColumns",      //fit columns to width of table
           
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
            pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
           // movableColumns:true,  
      columns:[ //Define Table Columns
              {title:"Product Name", field:"name", sorter:"string", editor:"autocomplete",cellEdited:function(cell){
                    //console.log("cell Edited"+cell.getValue());
                    var val=cell.getValue();
                    var rowData=cell.getRow().getData();
                    var items=SalesForm.table.getColumnDefinitions()[0].editorParams.values;
                        items.forEach(function(k){
                           if(k.name==val){
                              console.log(k);
                            rowData.quantity=1;  
                            rowData.unit=k.unitId;
                            rowData.price=k.salesPrice;
                           } 
                        });
                        SalesForm.table.updateData(SalesForm.table.getData());
                      //SalesForm.table.getRow(0).getCells()[0].setValue("Naka")
                    }, editorParams:nameEditorParams},   
              {title:"Qty.", field:"quantity", editor:"number",cellEdited:function(cell){
                    var  rowData=cell.getRow().getData();
                    if(isNaN(parseInt(cell.getValue())) || cell.getValue()<1)
                           rowData.quantity=1;
                        //console.log(cell.getValue());
                        if(isNaN(rowData.price*rowData.quantity))
                           rowData.amount=0;
                         else 
                         rowData.amount=rowData.price*rowData.quantity;
                        SalesForm.table.updateData(SalesForm.table.getData());   
                  },editorParams:{min:1}},
              {title:"Unit", field:"unit",  editor:"select", editorParams:{
                    defaultValue:"1",
                    values:{1:"KG"}},
                      formatter(cell, formatterParams, onRendered){
                        if(cell.getValue()==1)
                           return "PC";
                         else
                          "UNknown";  
                      }},
              {title:"Price(Rs)", field:"price", editor:"number", sorter:"string" },
              {title:"Amount(Rs)", field:"amount",  editor:"number",sorter:"string" },
              {title:"Action", field:"ac", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   var p=document.createElement("hr");
                   return ItemsTable.getActionField(cell, formatterParams, onRendered); 
                   var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                    str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                    str+="</div>";
                    return str;
              } },
             // {title:"Id", field:"id", visible:false}
              
            ]

     });
       var rows=[
          {
          name: "",
          quantity: "",
          unit: "",
          price: "",
          amount: "",
          ac:"",
          id: ""}
       ];
      this.table.setData(rows);

        
       };

   
 



</script>
