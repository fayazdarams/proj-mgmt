<div id="ItemLedger" class="container shadow card  pb-4 pt-3 my-4"> 
<div class="row mb-2 mt-0" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ITEM LEDGER </b> </div>
    </div>

<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-table fa-fw"></i></span>
    </div>
    <div style="display:inline-block; width:250px; position:relative;">
    <input data-id="itemName" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=itemlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search Here">
    </div>
    <button  data-id="print" type="button" class="fw btn btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>
   
  </div>
</div>
<div id="ItemLedgerContainer" class="" style="">
</div>
<div class="row">
  <div class="col-8"></div> 
  <div data-id="total" class="col-4"></div> 

</div> 




<script>
var ItemLedger= new DataForm("ItemLedger"); 
function filterItemPromotion(el){
  //  var filtername=document.getElementById("filterName");

 // ItemLedger.table.setFilter("DESCRIPTION","like",el.value);

}
//traceChildren(ItemLedger,ItemLedger,ItemLedger);

ItemLedger.init = function(){

    this.print.onclick=function(e){
          if(ItemLedger.itemName.selectedAutocompleteData)
         showItemLedgerPrintPage(this.printData);
    };

    this.itemName.onselect=function(p){
                if(p && p!="undefined")
        AccountsTable.queryServer("../functions.php?action=Itemledger&accountId="+p.id)
                        .then(function(response) {
                         // console.log(response);
                        // console.log(response);
                         
                          response=JSON.parse(response);
                          ItemLedger.print.printData=response;
                          //response=ItemLedgerPrintPage.modify(response);
                          //ItemLedger.table.setData(response.data);
                         // var debitTotal=response.metadata. debitTotal;
                         // var creditTotal=response.metadata. creditTotal;
                         //    if()
                         // ItemLedger.total.innerHTML="<b>"+response.metadata.balanceText+"&nbsp;&nbsp; "+response.metadata.balance+"</b>";
                         // showItemLedgerPrintPage(response);
                        });

        };
ItemLedger.table = new Tabulator("#ItemLedgerContainer",{
      //ajaxURL:"../functions.php?action=getallitems",
     // height:120, // set height of table to enable virtual DOM
           // data:tabledata, //load initial data into table
          //  layout:"fitData", //fit columns to width of table (optional)
              layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
           // tooltips:true,            //show tool tips on cells
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
            pagination:"local",       //paginate the data
            paginationSize:15,         //allow 7 rows per page of data
            placeholder:"No Data!..",  
           headerSort:false,
      columns:[ //Define Table Columns
              {title:"Date", field:"date", sorter:"string"},   //width:890
              {title:"Vch No.", field:"vchrNo", sorter:"string"},   //width:890
              {title:"Party", field:"party", sorter:"string"},   //width:890
              {title:"Quantity In", field:"quantityIn", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2}  },
              {title:"Quantity Out", field:"quantityOut", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2} },
                         
            ]

     });
  };

ItemLedger.refresh=function(){
  ItemLedger.table.clearData();
  ItemLedger.itemName.selectedAutocompleteData=null;
  ItemLedger.itemName.value="";
 // this.table.s
    return ;
 
  };

  
   
      
   


</script>


</div>