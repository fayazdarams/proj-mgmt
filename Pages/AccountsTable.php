<div id="AccountsTable" class="container shadow card  pb-4 pt-3 my-4">
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input style="max-width:300px;" onkeyup="AccountsTable.filterAccounts(this)"  id="x" type="text" class="form-control" placeholder="Search Here">
    <<button onclick="showAccount()" data-id="vbvbvb" type="button" class="btn btn-success ml-3">Add new Account</button>
  </div>

		</div>

<div id="allAccountsTableContainer" class="" style="">
</div>


<style type="text/css">
.tabulator-row .tabulator-cell  {
  border-right: 1px solid #e0e0e0;

}


.tabulator-row .tabulator-cell{
    padding:8px 4px;
   
}

  
  </style>
<script>
var AccountsTable= document.getElementById("AccountsTable");
AccountsTable.filterAccounts=function (el)
{
 // var filtername=document.getElementById("filterName");
  //console.log(filtername)
  AccountsTable.table.setFilter("NAME","like",el.value);
}





  AccountsTable.init = function(){
    AccountsTable.table = new Tabulator("#allAccountsTableContainer",{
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
           // movableColumns:true,  

      columns:[ //Define Table Columns
              {title:"Name", field:"NAME", sorter:"string",editor:"input"},   //width:890
              {title:"Print Name", field:"PRINTNAME", sorter:"string", hozAlign:"left"},
              {title:"Alias", field:"ALIAS", sorter:"string" },
              {title:"Address", field:"ADDRESS", sorter:"string"},
              {title:"Cell", field:"MOBILE", sorter:"string"},
              {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                 //  var p=document.createElement("hr");
                 //  return AccountsTable.getActionField(cell, formatterParams, onRendered); 
                 //  var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                 //   str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                 //   str+="</div>";
                 //   return str;
                 return "--";
              } }
              
            ]

     });
  };
  AccountsTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       edit.onclick=function(){
             // console.log(cell);
             showItem(cell._cell.row.data);
       };
       del.onclick=function(){
             // console.log(cell);
             if(confirm("Delete item?")){
             AccountsTable.deleteItem(cell._cell.row.data);
             this.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
             }
       };
       del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
       div.appendChild(del);
       return div;
     };
  AccountsTable.refresh=function(){

      this.table.setData("../functions.php?action=getallaccounts");
  };
  AccountsTable.deleteItem=function(row){
   
   var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             var obj=JSON.parse(this.responseText);
              if(obj.success)
              AccountsTable.table.deleteRow(row.id);
          };
          }
          xhttp.open("GET", "../functions.php?action=deleteitem&id="+row.id, true);
          xhttp.send();

  };
  
   
      


</script>


</div>