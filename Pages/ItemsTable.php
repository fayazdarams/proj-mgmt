
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div id="ItemsTable" class="container shadow card  pb-1 pt-2 my-1">
<div class="row mb-1">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>ITEMS </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">

<div class="input-group input-group mb-1">
<button onclick="eventStack.saveState(),showItem()"  type="button" class="btn btn-success mr-3">Add new Item</button>

    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search Here">
  </div>

		</div>

<div id="allItemsTableContainer" tab-index="0" class="" style="">
</div>







<script>
var ItemsTable= new DataForm("ItemsTable");


ItemsTable.onSaveInstanceState=function(){
  this.table.saveScroll();
 }

 ItemsTable.onRestoreInstanceState=function(){
  this.refresh(function(){
    ItemsTable.table.restoreScroll();
    ItemsTable.table.focus();
   });
}



  ItemsTable.init = function(){
    this.tabRef=SideBar.items;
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
           // pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
              height:490, 
             placeholder:"No Data!..",
             selectable:1, 

      columns:[ //Define Table Columns
              {title:"Product Name", field:"name", sorter:"string"},   //width:890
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
                  // var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                  //  str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                  //  str+="</div>";
                  //  return str;
              } }
              
            ]

     });
     this.search.onkeyup=function(e){
          if(e.which==13)
          ItemsTable.table.focus();
           else
           ItemsTable.table.setFilter("name","like", ItemsTable.search.value); 
     }
     this.table.setRowSelectListener(function(row){
       // showItem(row.getData().id);
        showItem(row.getData());
     });
  };
  ItemsTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       edit.setAttribute("title","View/Edit");
       del.setAttribute("title","Delete");  
       edit.onclick=function(){
             // console.log(cell);
             eventStack.saveState();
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
  ItemsTable.refresh=function(callback){
      this.table.setData("../functions.php?action=getallitems")
      .then(function(e){
         if(callback)
            callback();
          else  
         ItemsTable.focus();
      });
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
  
   
      
   
 


</script>


</div>