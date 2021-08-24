<div id="AccountLedger" class="container shadow card  pb-1 pt-1 my-1">
<div class="row mb-0 mt-0" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ACCOUNT LEDGER </b> </div>
    </div>

<div id="tabulator-controls mb-0" class="table-controls  hidden-xs">
<div class="input-group input-group mb-0">
    <div class="input-group-prepend">
      <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
    </div>
    <div style="display:inline-block; width:250px; position:relative;">
    <input data-id="partyName" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=accountlistname&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control form-control-sm" placeholder="Search Party">
    </div>
    <button  data-id="print" type="button" class="fw btn btn-sm btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>
  
  </div>

</div>

<div tab-index="0" data-id="tableContainer" id="AccountLedgerContainer" class="" style="">
</div>
<div class="row">
  <div class="col-8"></div> 
  <div data-id="total" class="col-4"></div> 

</div> 




<script>
/*
Tabulator.prototype.extendModule("keybindings", "actions", {
    "navUp": function () { //delete selected rows
      console.log(this.table);
     
      console.log('ROWS DELETED: Triggered with button keyboard');
    },
  });
*/
var AccountLedger= new DataForm("AccountLedger"); 
function filterItemPromotion(el){
  //  var filtername=document.getElementById("filterName");

 // AccountLedger.table.setFilter("DESCRIPTION","like",el.value);

}
//traceChildren(AccountLedger,AccountLedger,AccountLedger);

AccountLedger.init = function(){

    this.print.onclick=function(e){
          if(AccountLedger.partyName.selectedAutocompleteData)
         showAccountLedgerPrintPage(this.printData);
    };

    this.partyName._onselect=function(p){
                if(p && p!=undefined && p.id>=0)
        AccountsTable.queryServer("../functions.php?action=accountledger&accountId="+p.id)
                        .then(function(response) {
                       
                          response=JSON.parse(response);
                          AccountLedger.print.printData=response;
                          response=AccountLedgerPrintPage.modify(response);
                          AccountLedger.table.setData(response.data);
            
                          AccountLedger.total.innerHTML="<b>"+response.metadata.balanceText+"&nbsp;&nbsp; "+response.metadata.balance+"</b>";
                         // showAccountLedgerPrintPage(response);
                        });

        };
AccountLedger.table = new Tabulator("#AccountLedgerContainer",{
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
           selectable:true,
         //  keybindings:false, //disable all key bindings
         rowClick:function(e, row){
        //e - the click event object
        //row - row component
          row.getTable().deselectRow();  
          row.select();
       // row.toggleSelect(); //toggle row selected state on row click
         
       },
      columns:[ //Define Table Columns
              {title:"Date", field:"date", sorter:"date", headerSort:true},   //width:890
              {title:"type", field:"type", sorter:"string", hozAlign:"left"},
              {title:"Vch No.", field:"vchrNo", sorter:"string"},   //width:890
              {title:"Particulars", field:"particulars", sorter:"string"},   //width:890
              {title:"Narration", field:"narration", sorter:"string" },
              {title:"Debit", field:"debit", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2} },
              {title:"Credit", field:"credit", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2} },
              {title:"Balance", field:"balance" }
              
              
            ]

     });

     AccountLedger.table.element._table= AccountLedger.table;
     registerListener( AccountLedger.table.element, AccountLedger.table);

  };

function registerListener(el,table){
   function selectFirstRow(){
       table.deselectRow();
     if(table.getRows().length>0)
    table.getRows()[0].select();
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


   /*
  var _t=this.table;
        if(_t.getSelectedRows().length==0){
          _t.getRows()[0].select();
        }else{
         var row= _t.getSelectedRows()[0];
        // console.log(pos-1);
        if(!row.getPrevRow())
           return;
         _t.deselectRow();
         row.getPrevRow().select();
          // row.scrollTo();
        }*/

  el.addEventListener("keyup",function(e){
     initialSelect();
      switch(e.which){
          case 37:
          break;
          case 38:      //Top
            selectPrevRow();
          break;
          case 39:
          break;
          case 40:
            selectNextRow();
          break;  
          case 13:   // Enter
          break;
      }
  });
  el.addEventListener("blur",function(e){
    //var _t=e.target.table;
     // console.log(table);
     table.deselectRow();
  });
  el.addEventListener("focusin",function(e){
    //var _t=e.target.table;
     // console.log(table);
     initialSelect();
  });

}


AccountLedger.refresh=function(){
  AccountLedger.table.clearData();
  AccountLedger.partyName.selectedAutocompleteData=null;
  AccountLedger.partyName.value="";
  AccountLedger.total.innerHTML="";
 // this.table.s
    return ;
 
  };

  
   
      
   


</script>


</div>