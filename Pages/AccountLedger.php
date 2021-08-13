<div id="AccountLedger" class="container shadow card  pb-4 pt-3 my-4">
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input  autocomplete="google-stop-doing-this" style="max-width:300px;" onkeyup="filterItemPromotion(this)" type="text" class="form-control" placeholder="Search Here">
    <button onclick="showItemPromotion()" data-id="vbvbvb" type="button" class="btn btn-success ml-3">....</button>
  
  </div>
</div>
<div id="AccountLedgerContainer" class="" style="">
</div>





<script>
var AccountLedger= new DataForm("AccountLedger"); 
function filterItemPromotion(el){
  //  var filtername=document.getElementById("filterName");

  AccountLedger.table.setFilter("DESCRIPTION","like",el.value);

}
//traceChildren(AccountLedger,AccountLedger,AccountLedger);

AccountLedger.init = function(){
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
           // movableColumns:true,  

      columns:[ //Define Table Columns
              {title:"Promotion Name", field:"description", sorter:"string"},   //width:890
              {title:"Item ID", field:"itemId", sorter:"string", hozAlign:"left"},
              {title:"Fixed Discount", field:"fixedDiscount", sorter:"string"},   //width:890
              {title:"Percent Discount", field:"percentDiscount", sorter:"string"},   //width:890
              {title:"VALID_FROM", field:"validFrom", sorter:"string" },
              {title:"VALddID_TO", field:"validTo", sorter:"string", formatter:function(cell, formatterParams, onRendered){
                   // console.log(cell._cell.row.data.id);
                  return  "";
              } },
              {title:"Action", field:"promoId", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                  var p=document.createElement("hr");
                   return AccountLedger.getActionField(cell, formatterParams, onRendered); 
                   var str='<div><span onclick="showItemPromotion('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                    str+='<span onclick="showItemPromotion('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                    str+="</div>";
                    return str;
              } }
              
            ]

     });
  };
AccountLedger.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       edit.onclick=function(){
             // console.log(cell);
             showItemPromotion(cell._cell.row.data);
       };
       del.onclick=function(){
             // console.log(cell);
             if(confirm("Delete item?")){
            AccountLedger.deleteItem(cell._cell.row.data);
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
AccountLedger.refresh=function(){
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
AccountLedger.deleteItem=function(row){
   
   var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             var obj=JSON.parse(this.responseText);
              if(obj.success)
            AccountLedger.table.deleteRow(row.id);
          };
          }
          xhttp.open("GET", "../functions.php?action=deleteitem&id="+row.id, true);
          xhttp.send();

  };
  
   
      
   


</script>


</div>