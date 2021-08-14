<div id="AccountLedger" class="container shadow card  pb-4 pt-3 my-4">
<div class="row mb-2 mt-0" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ACCOUNT LEDGER </b> </div>
    </div>

<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
    </div>
    <div style="display:inline-block; width:250px; position:relative;">
    <input data-id="partyName" data-autocomplete-key="name"  data-autocomplete-url="../functions.php?action=accountlistname&type=6&key="  autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search Here">
    </div>
    <button  data-id="print" type="button" class="fw btn btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>
  
  </div>
</div>
<div id="AccountLedgerContainer" class="" style="">
</div>





<script>
var AccountLedger= new DataForm("AccountLedger"); 
function filterItemPromotion(el){
  //  var filtername=document.getElementById("filterName");

 // AccountLedger.table.setFilter("DESCRIPTION","like",el.value);

}
//traceChildren(AccountLedger,AccountLedger,AccountLedger);

AccountLedger.init = function(){

    this.print.onclick=function(e){
          if(this.printData)
         showAccountLedgerPrintPage(this.printData);
    };

    this.partyName.onselect=function(p){
                if(p && p!="undefined")
        AccountsTable.queryServer("../functions.php?action=accountledger&accountId="+p.id)
                        .then(function(response) {
                         // console.log(response);
                        // console.log(response);
                         
                          response=JSON.parse(response);
                          AccountLedger.print.printData=response;
                          response=AccountLedgerPrintPage.modify(response);
                          AccountLedger.table.setData(response.data);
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
            pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
            placeholder:"No Data!..",  
           headerSort:false,
      columns:[ //Define Table Columns
              {title:"Date", field:"date", sorter:"string"},   //width:890
              {title:"type", field:"type", sorter:"string", hozAlign:"left"},
              {title:"Vch No.", field:"vchrNo", sorter:"string"},   //width:890
              {title:"Particulars", field:"particulars", sorter:"string"},   //width:890
              {title:"Narration", field:"narration", sorter:"string" },
              {title:"Debit", field:"debit", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2} },
              {title:"Credit", field:"credit", sorter:"string", bottomCalc:"sum", bottomCalcParams :{ precision:2} },
              {title:"Balance", field:"balance" }
              
              
            ]

     });
  };

AccountLedger.refresh=function(){
    return ;
  var x= AccountLedger.getElementsByClassName("tabulator-table")[0];
  x.style.height="";
      this.table.setData("../functions.php?action=getallitempromotions")
      .then(function(e){
        //alert("ld") 
         // var x=document.getElementById("AccountLedgerContainer");
          var x= AccountLedger.getElementsByClassName("tabulator-table")[0];
          var pheight=x.getBoundingClientRect().height;

       // console.log(AccountLedger)
      
        x.style.height=pheight+"px";
        
        })
  };

  
   
      
   


</script>


</div>