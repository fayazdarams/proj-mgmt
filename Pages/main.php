<?php



include "../user.php";
  $u=new User();
   $u->initConnection();  
   if(! $u->authWithCookies()){
    $u->closeConnection();
    header("Location: ../index.php");
    exit();
    }
    $u->closeConnection();
     
      


//include'../includes/connection.php';
//include'../includes/sidebar.php';
?>

<?php 
/*

                $query = 'SELECT ID, t.TYPE
                          FROM users u
                          JOIN type t ON t.TYPE_ID=u.TYPE_ID WHERE ID = '.$_SESSION['MEMBER_ID'].'';
                $result = mysqli_query($db, $query) or die (mysqli_error($db));
      
                while ($row = mysqli_fetch_assoc($result)) {
                          $Aa = $row['TYPE'];
                   
if ($Aa=='User'){
           */

             ?>  
             
             
             
               <script type="text/javascript">
                      //then it will be redirected
                     // alert("Restricted Page! You will be redirected to POS");
                     // window.location = "pos.php";
                  </script>









<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/tabulator_site.min.css"/>
    -->

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css"/>
    
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style type="text/css">
.tabulator {
  border: 1px solid rgba(34,36,78,0.6);
  box-shadow: 0px 0px 1px black;
}  
.tabulator .tabulator-header {
  background:#d0d0f0; 
}
.tabulator .tabulator-header .tabulator-col{
  background:#d0d0f0;
}
.tabulator .tabulator-footer {
      background:#d0d0f0;  
     }
    .tabulator-footer .tabulator-paginator .tabulator-page {
      background-color:#a0a0f0!;
    }
  </style>

    <title></title>
  </head>
  <body class="bg-ligh" style="background-color:#d0d0ff">

 
  <!-- Navbar content -->
  

    <!-- Optional JavaScript; choose one of the two! -->

    
    <!-- Option 2: Separate Popper and Bootstrap JS -->
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>



  <!-- Example single danger button -->
<!-- Example single danger button -->

<nav class="navba navbar-light p-3" style="background-image: linear-gradient(#a0a0ff, #8080ff);">

<div class="btn-group ">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Administration
  </button>
  <div class="dropdown-menu">
    <span onclick="$('#it2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Account
    </span>

  <div id="it2" style="display:none;">

    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>


 <span onclick="$('#item2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Item
    </span>

  <div id="item2" style="display:none;">
    <div class="card card-body">
    <span class="dropdown-item" onclick="showItem()">Add</span>
    <span class="dropdown-item" onclick="showAllItems()">List</span>
    
      </div>
 </div>

  </div>
</div>



<div class="btn-group">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Transactions
  </button>
  <div class="dropdown-menu">

  <span onclick="$('#item_sales').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales
    </span>
  <div id="item_sales" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase
    </span>
  <div id="item_purchase" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <div class="dropdown-divider"></div>
 <span onclick="$('#item_sales_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales Return
    </span>
  <div id="item_sales_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase return
    </span>
  <div id="item_purchase_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>



    <a class="dropdown-item" href="#">Action</a>
    <a class="dropdown-item" href="#">Another action</a>
    <a class="dropdown-item" href="#">Something else here</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="#">Separated link</a>
  </div>
</div>
</nav>



<!--Menu-->
<nav id="sidebar">
            <div class="sidebar-header">
                <h3>Bootstrap Sidebar</h3>
            </div>

            <ul class="list-unstyled components">
                <p>Dummy Heading</p>
                <li class="active">
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Home</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a href="#">Home 1</a>
                        </li>
                        <li>
                            <a href="#">Home 2</a>
                        </li>
                        <li>
                            <a href="#">Home 3</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">About</a>
                </li>
                <li>
                    <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Pages</a>
                    <ul class="collapse list-unstyled" id="pageSubmenu">
                        <li>
                            <a href="#">Page 1</a>
                        </li>
                        <li>
                            <a href="#">Page 2</a>
                        </li>
                        <li>
                            <a href="#">Page 3</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#">Portfolio</a>
                </li>
                <li>
                    <a href="#">Contact</a>
                </li>
            </ul>

            <ul class="list-unstyled CTAs">
                <li>
                    <a href="https://bootstrapious.com/tutorial/files/sidebar.zip" class="download">Download source</a>
                </li>
                <li>
                    <a href="https://bootstrapious.com/p/bootstrap-sidebar" class="article">Back to article</a>
                </li>
            </ul>
        </nav>
<!--MENU END-->


<script>
  // $(document).ready(function() {
  //$('.treeview-colorful').mdbTreeview();
//});
</script>

<div id="mainContainer">



</div>

<!--END OF MAIN CONTAINER-->

<div id="hiddenContainer" style="display:none;">
<?php 
include "itemdetails.php";
include "allitems.php";
?>
</div>

<script>



var hiddenContainer= document.getElementById("hiddenContainer");

var mainContainer=document.getElementById("mainContainer");

var itemDetails= document.getElementById("itemDetails");
var allItems=document.getElementById("allItems");

function getData(id,url,callback){
    
    var xhttp = new XMLHttpRequest();
    xhttp.id=id;
    xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
  
           var r= JSON.parse(this.responseText);
            console.log(Object.values(r)[0]);


            var tabledata=Object.values(r)[0];
      var table = new Tabulator("#allItemsTableContainer", {
            height:120, // set height of table to enable virtual DOM
            data:tabledata, //load initial data into table
            layout:"fitData", //fit columns to width of table (optional)
                //layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
            tooltips:true,            //show tool tips on cells
            addRowPos:"top",          //when adding a new row, add it to the top of the table
            history:true,             //allow undo and redo actions on the table
            pagination:"local",       //paginate the data
            paginationSize:7,         //allow 7 rows per page of data
            movableColumns:true,      //allow column order to be changed
          // resizableRows:true,     
          columns:[ //Define Table Columns
              {title:"Product Name", field:"name", sorter:"string",editor:"input",  width:150},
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
                    return '<button onclick="showItem('+ cell._cell.row.data.id + ')" class="btn btn-success py-0">Edit</button>';
              } }
              
            ],
              rowClick:function(e, row){ //trigger an alert message when the row is clicked
                //alert("Row " + row.getIndex() + " Clicked!!!!");
               // console.log(row._row.data);
              },
	        });
          document.getElementById("allItemsTableContainer").style.height="";
           /*
            var size=Object.values(r)[0].length;
               if(size>0){
             var sz="<table>";
              var keys=Object.keys(Object.values(r)[0][0]);
                 sz+="<tr>";
                 keys.forEach(function(v){
                      sz+="<th>" + v + "</th>";
                 });
             sz+="</tr>";

             Object.values(r)[0].forEach(function(el){
                 var keys=Object.keys(el);
                 var values=Object.values(el);
                 var count=keys.length;
                 sz+="<tr>";
                 if(callback){
                  for(var i=0;i<count;i++){
                    sz+="<td>" + callback(keys[i],values[i]) + "</td>";
                  }
                 }
                 else {
                  for(var i=0;i<count;i++){
                    sz+="<td>" + values[i] + "</td>";
                  }
                 }
                  
                
                 sz+="</tr>";

             });
             sz+="</table>";
             document.getElementById(this.id).innerHTML=sz;
             }
             else{
              document.getElementById(this.id).innerHTML="<h4>No Data</h4>";
             }
             */

             
       }
      };
      xhttp.open("GET", url, true);
      xhttp.send();

}

//getData("mainContainer","../functions.php?action=getallitems",null);


function showItem(item){
  clearMainContainer();
    if(item==null || item==undefined){
      mainContainer.appendChild(itemDetails);
    }
    else{

    }

}
function showAllItems(){
  clearMainContainer();
  mainContainer.appendChild(allItems);
  allItems.fetchData();
}

function clearMainContainer(){
  while(mainContainer.hasChildNodes()){
    hiddenContainer.appendChild(mainContainer.firstChild);
   
  }
  
}


function toggleThreshold(ch){
  var min_stock_level=document.getElementById("itemDetails_minStockLevel");
  var min_reorder_level=document.getElementById("itemDetails_minReorderLevel");
   if(ch){
    min_stock_level.removeAttribute("disabled");
    min_reorder_level.removeAttribute("disabled");

   }
   else{
    min_stock_level.setAttribute("disabled","true");
    min_reorder_level.setAttribute("disabled","true");
   }
}

function saveItem(){
var     itemDetails_itemName=document.getElementById("itemDetails_itemName");
var    itemDetails_alias=document.getElementById("itemDetails_alias");
var    itemDetails_printName=document.getElementById("itemDetails_printName");
var    itemDetails_description=document.getElementById("itemDetails_description");
var    itemDetails_unit=document.getElementById("itemDetails_unit");
var     itemDetails_openingStockQuantity=document.getElementById("itemDetails_openingStockQuantity");
var     itemDetails_openingStockValue=document.getElementById("itemDetails_openingStockValue");
var     itemDetails_salesPrice=document.getElementById("itemDetails_salesPrice");
var     itemDetails_purchasePrice=document.getElementById("itemDetails_purchasePrice");
var     itemDetails_mrp=document.getElementById("itemDetails_mrp");
var     itemDetails_minimumSalesPrice=document.getElementById("itemDetails_minimumSalesPrice");
var     itemDetails_selfValuePrice=document.getElementById("itemDetails_selfValuePrice");
var     itemDetails_minStockLevel=document.getElementById("itemDetails_minStockLevel");
var     itemDetails_minReorderLevel=document.getElementById("itemDetails_minReorderLevel");

  var item ={
    "itemDetails_itemName": itemDetails_itemName.value,
    "itemDetails_alias":itemDetails_alias.value,
    "itemDetails_printName":itemDetails_printName.value,
    "itemDetails_description":itemDetails_description.value,
    "itemDetails_unit":itemDetails_unit.value,
    "itemDetails_openingStockQuantity":itemDetails_openingStockQuantity.value,
    "itemDetails_openingStockValue":itemDetails_openingStockValue.value,
    "itemDetails_salesPrice":itemDetails_salesPrice.value,
    "itemDetails_purchasePrice":itemDetails_purchasePrice.value,
    "itemDetails_mrp":itemDetails_mrp.value,
    "itemDetails_minimumSalesPrice":itemDetails_minimumSalesPrice.value,
    "itemDetails_selfValuePrice":itemDetails_selfValuePrice.value,
    "itemDetails_minStockLevel":itemDetails_minStockLevel.value,
    "itemDetails_minReorderLevel":itemDetails_minReorderLevel.value,
    
  };
  var link="";
for(var k in item){
  link+=k+"="+encodeURIComponent(item[k])+"&";
}


var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
    //  var obj=JSON.parse(this.responseText);
       alert(this.responseText);
  };
  }
  xhttp.open("GET", "../functions.php?action=saveitem&"+link, true);
  xhttp.send();

//console.log(link);
}


</script>

  </body>
</html>