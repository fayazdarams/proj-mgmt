
<div id="SalesForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD Sales Voucher </b>
  </div>
 </div>

  <div class="row">
    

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
   
    this.table = new Tabulator(this.tableContainer,{
              layout:"fitColumns",      //fit columns to width of table
           
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
            pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
           // movableColumns:true,  
      columns:[ //Define Table Columns
              {title:"Product Name", field:"name", sorter:"string",editor:"input"},   //width:890
              {title:"Qty.", field:"quantity", editor:"number", sorter:"string", hozAlign:"left"},
              {title:"Unit", field:"openingStockQuantity",  editor:"number", sorter:"string" },
              {title:"Price(Rs)", field:"price", editor:"number", sorter:"string" },
              {title:"Amount(Rs)", field:"amount",  editor:"number",sorter:"string" },
              {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   var p=document.createElement("hr");
                   return ItemsTable.getActionField(cell, formatterParams, onRendered); 
                   var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                    str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                    str+="</div>";
                    return str;
              } }
              
            ]

     });
       var rows=[
          {name: "",
          quantity: "",
          unit: "",
          price: "",
          amount: "",
          id: ""}
       ];
      this.table.setData(rows);

        
       };

   
 



</script>
