<div id="ItemLedger" class="container shadow card  py-1 my-4"> 
<div class="row my-0" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ITEM LEDGER </b> </div>
    </div>

<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-0">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-table fa-fw"></i></span>
    </div>
    <div style="display:inline-block; width:250px; position:relative;">
    <input data-id="itemName" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=itemlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control form-control-sm" placeholder="Search Item">
    </div>
    <button  data-id="print" type="button" class="fw btn btn-sm btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>
   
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
     this.tabRef=SideBar.itemLedger;
    this.print.onclick=function(e){
          if(ItemLedger.itemName.selectedAutocompleteData)
         showItemLedgerPrintPage(this.printData);
    };

    this.itemName._onselect=function(p){
                if(p && p!="undefined")
       ItemLedger.queryServer("../functions.php?action=itemledger&itemId="+p.id)
                        .then(function(response) {
                        
                         
                          response=JSON.parse(response);
                          var newObj={};
                          Object.assign(newObj,response);
                          ItemLedger.print.printData=response;
                          response=newObj;
                          var item=response.item[0];
                         
                          var qIn=0,qOut=0;
                          var ledger=[];
                          ledger.insert(0,{
                              type:"Opening Quantity",
                              quantityIn: item.openingStockQuantity,
                              quantityOut:""
                          });
                          response.itemLedger.forEach(function(row){
                             ledger.push(Object.assign({},row));
                          });
                          ledger.forEach(function(row){ 
                              qIn+=Number(row.quantityIn);
                             qOut+=Number(row.quantityOut);
                          });
                         

                          ItemLedger.total.innerHTML="<b>Available Quantity:&nbsp;&nbsp; "+(qIn-qOut)+"</b>";
                         
                          ItemLedger.table.setData(ledger);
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
           // pagination:"local",       //paginate the data
            paginationSize:14,         //allow 7 rows per page of data
            height:480,
            placeholder:"No Data!..",  
           headerSort:false,
      columns:[ //Define Table Columns
              {title:"Date", field:"date", sorter:"string"},   //width:890
              {title:"Type", field:"type", sorter:"string"},
              {title:"Vch No.", field:"vchrNo", sorter:"string"},   //width:890
              {title:"Party", field:"party", sorter:"string", headerSort:true},   //width:890
              {title:"Quantity In", field:"quantityIn", sorter:"string", bottomCalc:"sum" },
              {title:"Quantity Out", field:"quantityOut", sorter:"string", bottomCalc:"sum" },
                         
            ]

     });
  };

ItemLedger.refresh=function(){
  ItemLedger.table.clearData();
  ItemLedger.itemName.selectedAutocompleteData=null;
  ItemLedger.itemName.value="";
  ItemLedger.total.innerHTML="";
 // this.table.s
    return ;
 
  };

  
   
      
   


</script>


</div>