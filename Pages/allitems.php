<div id="allItems" class="container shadow card  pb-4 pt-3 my-4">
<div id="allItemsTableContainer" class="" style="">
</div>



<div id="example-table" style=""></div>


<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>

		<script type="text/javascript">
	//sample data

</script>





<style type="text/css">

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

(
 function(){
    var allItems= document.getElementById("allItems");
    allItems.fetchData = function(){
            getData("allItemsTableContainer","../functions.php?action=getallitems",null);
       }
      
   
 } 

)();

</script>


</div>