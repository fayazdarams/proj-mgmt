
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div id="ItemsTable" class="container shadow card  pb-4 pt-3 my-4">

<div id="tabulator-controls" class="table-controls  hidden-xs">

<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input style="max-width:300px;" onkeyup="filterItems()" id="filterName" type="text" class="form-control" placeholder="Search Here">
    <<button onclick="showItem()" data-id="vbvbvb" type="button" class="btn btn-success ml-3">Add new Item</button>
  </div>

		</div>

<div id="allItemsTableContainer" class="" style="">
</div>



<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>

	



<style type="text/css">
.tabulator-row .tabulator-cell  {
  border-right: 1px solid #e0e0e0;

}


.tabulator-row .tabulator-cell{
    padding:8px 4px;
   
}

  
  </style>
<script>
var ItemsTable= document.getElementById("ItemsTable");
function filterItems(){
 var filtername=document.getElementById("filterName");
 ItemsTable.table.setFilter("name","like",filterName.value);

}



(

 function(){
  ItemsTable.init = function(){
    ItemsTable.table = new Tabulator("#allItemsTableContainer",{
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
              {title:"Product Name", field:"name", sorter:"string",editor:"input"},   //width:890
              {title:"Alias", field:"alias", sorter:"string", hozAlign:"left"},
              {title:"Opening Stock Quantity", field:"openingStockQuantity", sorter:"string" },
              {title:"Unit", field:"unitId", sorter:"string", formatter:function(cell, formatterParams, onRendered){
                   // console.log(cell._cell.row.data.id);
                   var unit=cell._cell.row.data.unitId ;
                      if(unit==1)
                        unit="PCs";
                     else if(unit==2)
                       unit="KGs";
                       else if(unit==3)
                       unit="Strips";
                       else if(unit==4)
                       unit="Dozens";
                       else if(unit==5)
                       unit="Ltr";   
                    return '<span>' + unit + '</span>';
              } },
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
  };
  ItemsTable.getActionField=function(cell,formatterParams, onRendered){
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
             ItemsTable.deleteItem(cell._cell.row.data);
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
  ItemsTable.refresh=function(){
      this.table.setData("../functions.php?action=getallitems");
  };
  ItemsTable.deleteItem=function(row){
   
   var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             var obj=JSON.parse(this.responseText);
              if(obj.success)
              ItemsTable.table.deleteRow(row.id);
          };
          }
          xhttp.open("GET", "../functions.php?action=deleteitem&id="+row.id, true);
          xhttp.send();

  };
  
   
      
   
 } 

)();

</script>


</div>