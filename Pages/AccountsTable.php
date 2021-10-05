<?php
    if(!isset($include_all))
      exit();
?>
<div id="AccountsTable" class="card" style="height:100%;background-color:initial">
<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
<div class="row mb-1">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ACCOUNTS </b> </div>
    </div>   
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-1">
<button onclick=" eventStack.saveState(),showAccount()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Add new Account </button>
<div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input data-id="search"  data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search Here">
     </div>

		</div>

<div tab-index="0" id="allAccountsTableContainer" class="" style="">
</div>


<script>
var AccountsTable= new DataForm("AccountsTable");

AccountsTable.onSaveInstanceState=function(){
   this.table.saveScroll();
 }

 AccountsTable.onRestoreInstanceState=function(){
   this.refresh(function(){
    AccountsTable.table.restoreScroll();
    AccountsTable.table.focus();
   });

}

 AccountsTable.init = function(){
  this.tabRef=SideBar.account;
    AccountsTable.table = new Tabulator("#allAccountsTableContainer",{
      //ajaxURL:"../functions.php?action=getallitems",
          //  layout:"fitData", //fit columns to width of table (optional)
              layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
           // tooltips:true,            //show tool tips on cells
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           // history:true,             //allow undo and redo actions on the table
           // pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
            height:490,
           placeholder:"No Data!..", 
           maxHeight:"100%",
           selectable:1,
          
      columns:[ //Define Table Columns
              {title:"Name", field:"name", sorter:"string"},   //width:890
              {title:"Print Name", field:"printName", sorter:"string", hozAlign:"left"},
              {title:"Alias", field:"alias", sorter:"string" },
              {title:"Address", field:"address", sorter:"string"},
              {title:"Cell", field:"mobile", sorter:"string"},
              {title:"Action", field:"id",width:140, formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   var p=document.createElement("hr");
                   return AccountsTable.getActionField(cell, formatterParams, onRendered); 
                   var str='<div><span onclick="showAccount('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                    str+='<span onclick="showAccount('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                    str+="</div>";
                   return str;
                
              } }
              
            ]

     });
     this.search.onkeyup=function(e){
          if(e.which==13)
          AccountsTable.table.focus();
          else 
          AccountsTable.table.setFilter("name","like",e.target.value);
     }
     this.table.setRowSelectListener(function(row){
        showAccount(row.getData().id);
     });


  };
  AccountsTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       var ledger=document.createElement("span");
       ledger.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3"); 
       edit.setAttribute("title","View/Edit");
       ledger.setAttribute("title","Print Account Ledger" );
       del.setAttribute("title","Delete");  
       edit.onclick=function(){
             eventStack.saveState();
             showAccount(cell._cell.row.data);
       };
       del.onclick=function(){
             // console.log(cell);
             if(confirm("Delete Account?")){
             AccountsTable.deleteAccount(cell.getRow().getData().id);
             this.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
             }
       };
       ledger.onclick=function(){
         var rowData=cell.getRow().getData();
        AccountsTable.queryServer("../functions.php?action=accountledger&accountId="+rowData.id)
                        .then(function(response) {
                         // console.log(response);
                          response=JSON.parse(response);
                          showAccountLedgerPrintPage(response);
                        });

           
       };
       del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       ledger.innerHTML='<i class="fa fa-print fa-fw"></i>';
       div.appendChild(edit);
       div.appendChild(ledger);
       div.appendChild(del);
       return div;
     };
AccountsTable.refresh=function(callback){
  AccountsTable.showShortcutBanner();
      this.table.setData("../functions.php?action=getallaccounts")
          .then(function(e){
                if(callback)
                 callback();
                 else
                 AccountsTable.focus();
            });
  };
  AccountsTable.deleteAccount=function(row){
   
   var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              console.log(this.responseText);
             var obj=JSON.parse(this.responseText);
              if(obj.success)
              AccountsTable.table.deleteRow(row);
          };
          }
          xhttp.open("GET", "../functions.php?action=deleteaccount&id="+row, true);
          xhttp.send();

  };
  
   
      


</script>


</div>
</div>