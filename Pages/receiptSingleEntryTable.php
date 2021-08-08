<div id="ReceiptSingleEntryTable" class="container shadow card  pb-4 pt-0 m-0 ">
    <div class="row mb-1" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>RECEIPT </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group mb-0">
<button onclick="showReceiptSingleEntryForm()" data-id="vbv" type="button" class="btn btn-success mr-3"><i class="fas fa-box fa-fw"></i> New Receipt</button>
    <div class="input-group-prepend">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input style="max-width:300px;" onkeyup="ReceiptSingleEntryTable.filter(this)"  type="text" class="form-control" placeholder="Search Here">
       
   </div>

		</div>

<div id="allReceiptSingleEntryTableContainer" class="" style="">
</div>


<script>
var ReceiptSingleEntryTable= new DataForm("ReceiptSingleEntryTable");
ReceiptSingleEntryTable.filter=function(el)
{
 //   var filtername=document.getElementById("filterName");
ReceiptSingleEntryTable.table.setFilter("id","like",el.value);
}

 ReceiptSingleEntryTable.init = function(){
   ReceiptSingleEntryTable.table = new Tabulator("#allReceiptSingleEntryTableContainer",{
      //ajaxURL:"../functions.php?action=getallitems",
     // height:120, // set height of table to enable virtual DOM
           // data:tabledata, //load initial data into table
            //layout:"fitData", //fit columns to width of table (optional)
              layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
           // tooltips:true,            //show tool tips on cells
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           //  autoColumns:true,
            pagination:"local",       //paginate the data
            paginationSize:10,         //allow 7 rows per page of data
           // movableColumns:true,  
           dataTree:true,
          // dataTreeStartExpanded:true,
           dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
           rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
              {title:"Account </br> Id", field:"accountId",  sorter:"string" },      
              {title:"Account </br> Name", field:"Name", sorter:"string" },      
              {title:"Received </br>  On ", field:"receiptDate", sorter:"string", hozAlign:"left"},
              
              {title:"Receipt </br>  Mode", field:"mode", sorter:"string" },
              {title:"Amount", field:"amount", sorter:"string"},
              {title:"Remarks", field:"remarks", sorter:"string"},
              {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   if(!cell.getRow().getData().isParent)
                      return "";
                   var p=document.createElement("hr");
                   return ReceiptSingleEntryTable.getActionField(cell, formatterParams, onRendered); 
                  
                  
                
              } }
              
            ]

     });
  };
  ReceiptSingleEntryTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var print=document.createElement("span");
     var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       print.setAttribute("class","tabulator-cell my-0 py-0 text-success pl-3");
       edit.setAttribute("title","View/Edit");
       print.setAttribute("title","Print");
       del.setAttribute("title","Delete"); 
       edit.onclick=function(e){
        e.stopPropagation();
              var vno=cell.getRow().getData()["Received Date"];
             DataForm.prototype.queryServer("../functions.php?action=getreceipt&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                // printReceipt(response);
                 showReceiptSingleEntryForm(response);
             });

             
       };
       print.onclick=function(e){
              //e.preventDefault();
             // e.captureEvent();
              e.stopPropagation();
              var accountId=cell.getRow().getData()["Account Id"];
             // DataForm.q
             DataForm.prototype.queryServer("../functions.php?action=getreceipts&accountId="+accountId)
             .then(function(response){
              // alert(response);
                response=JSON.parse(response);
                 printReceipt(response);
             });
          
       };

       del.onclick=function(){
             if(confirm("Delete item?")){
            ReceiptSingleEntryTable.deleteItem(cell._cell.row.data);
             this.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
             }
       };
       del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
       del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
       div.appendChild(print);
       div.appendChild(del);
       return div;
     };

ReceiptSingleEntryTable.refresh=function()
{

  this.queryServer("../functions.php?action=receiptsingleentrylist")
  .then
  (
      function(response)
      {
          var data=JSON.parse(response);
          var rowsCount=data.length;
          var  accountid=null;
          var groups=[];
          var gno=0;
          var _data;
          console.log("I am Here",rowsCount);
          for(var i=0;i<rowsCount;i++)
          {
            _data=data[i];
            if(accountid!=_data["accountId"])
            {
              accountid=_data["accountId"];
             /* _data["receiptDate "]="";
              _data["mode "]="";
              _data["amount"]="";
              _data["amount"]="remarks";
            */
              groups.push(_data);
            
              _data.isParent=true;
            }
            else
            {
                _data["accountId"]="";  
                _data["Name"]="";
                if(! groups[ groups.length-1]._children)
                      groups[ groups.length-1]._children=[];
                groups[groups.length-1]._children.push(_data);
            }
          }  
          ReceiptSingleEntryTable.table.setData(groups);
      }
  );
};

ReceiptSingleEntryTable.deleteItem=function(row)
{
   
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function() 
    {
        if (this.readyState == 4 && this.status == 200) 
        {
            var obj=JSON.parse(this.responseText);
            if(obj.success)
                  ReceiptSingleEntryTable.table.deleteRow(row.id);
        };
    }
    xhttp.open("GET", "../functions.php?action=deletereceipt&id="+row.id, true);
    xhttp.send();
};
  
</script>
</div>