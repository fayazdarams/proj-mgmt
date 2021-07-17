
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div id="allItems" class="container shadow card  pb-4 pt-3 my-4">
<div id="tabulator-controls" class="table-controls  hidden-xs">

<div class="input-group input-group mb-1">
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input style="max-width:300px;" onkeyup="filterItems()" id="filterName" type="text" class="form-control" placeholder="Search Here">
  </div>

		</div>

<div id="allItemsTableContainer" class="" style="">
</div>



<div id="example-table" style=""></div>


<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>

		<script type="text/javascript">
	//sample data

</script>



<style type="text/css">
.tabulator-row .tabulator-cell  {
  border-right: 1px solid #e0e0e0;

}


.tabulator-row .tabulator-cell{
    padding:8px 4px;
   
}

  table {
     border: 1px solid rgb(120,100,200);
      margin:15px 0px 15px 0px;
     width:100%; 
     border-spacing: 0px;
    border-collapse: separate;
    }

table tr td {
         padding:8px;
        color:black;
      }
table tr th {
         padding:9px;
      }      

table tr:nth-child(even) {
       background-color: rgb(220,220,255);
       border-top: 1px solid rgb(80,60,200);
     }

table tr:nth-child(odd) {
      background-color: rgb(230,230,255);
      border-top: 1px solid rgb(80,60,200);
     }
table tr:nth-child(1) {
      background-color: rgb(60,10,255);
      box-shadow: 1px 2px 10px rgba(200,200,250,0.5) inset;
      color:white;
    }  

    table tr:hover td {
      background-color: rgb(180,190,255);
     
      color:black;
    }   
  </style>
<script>
function filterItems(){
 var filtername=document.getElementById("filterName");
 allItems.table.setFilter("name","like",filterName.value);

}

var _tableData;

(

  
 function(){
    var allItems= document.getElementById("allItems");
   // var allItems= document.getElementById("allItems");
    allItems.fetchData = function(){
          //  getData("allItemsTableContainer","../functions.php?action=getallitems",null);
       
      url="../functions.php?action=getallitems";
     var xhttp = new XMLHttpRequest();
    xhttp.id="allItemsTableContainer";
    xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
           var r= JSON.parse(this.responseText);
           // console.log(Object.values(r)[0]);

     var tabledata=Object.values(r)[0];
     allItems.tableData=tabledata;
      allItems.table = new Tabulator("#allItemsTableContainer", {
            height:120, // set height of table to enable virtual DOM
            data:tabledata, //load initial data into table
          //  layout:"fitData", //fit columns to width of table (optional)
              layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
            tooltips:true,            //show tool tips on cells
            addRowPos:"top",          //when adding a new row, add it to the top of the table
            history:true,             //allow undo and redo actions on the table
            pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
            movableColumns:true,      //allow column order to be changed
          // resizableRows:true,     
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
                   // console.log(cell._cell.row.data.id);
                   var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
                    str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
                    str+="</div>";
                    return str;
              } }
              
            ],
              rowClick:function(e, row){ //trigger an alert message when the row is clicked
                //alert("Row " + row.getIndex() + " Clicked!!!!");
               // console.log(row._row.data);
              },
	        });
          document.getElementById("allItemsTableContainer").style.height="";
             
       }
      };
      xhttp.open("GET", url, true);
      xhttp.send();



       }
      
   
 } 

)();

</script>


</div>