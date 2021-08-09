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
ReceiptSingleEntryTable.table.setFilter("_name","like",el.value);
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
          dataTreeStartExpanded:true,
           //dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
           //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
           dataTreeChildIndent:75, //indent child rows by 15 px
           rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
              {title:"vchrNo", field:"vchrNo",headerSort:false, width:30, sorter:"string" },      
              {title:"Acc </br> Id", field:"accountId",headerSort:false, width:80, sorter:"string" },      
              {title:"Name", field:"Name", width:300,sorter:"string" },      
              {title:"Received </br>  On ", field:"receiptDate", width: 95, sorter:"date", hozAlign:"left"},
              
              {title:"Mode", field:"mode", width:80 },
              {title:"Amount", field:"amount", headerSort:false, width:100, formatter:"money", hozAlign:"right", 
                formatterParams: { decimal:".", thousand:","
              },               },
              {title:"Remarks", field:"remarks", headerSort:false },
              {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   if(!cell.getRow().getData().isParent)
                   {
                       var p=document.createElement("hr");
                      return ReceiptSingleEntryTable.getFieldEditDelete(cell, formatterParams, onRendered); 
                      //return "";
                   }
                    else
                    {
                      var p=document.createElement("hr");
                      return ReceiptSingleEntryTable.getActionFieldPrint(cell, formatterParams, onRendered); 
                    }
                  
                  
                
              } }
              
            ]

     });
  };
  ReceiptSingleEntryTable.getFieldEditDelete=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var del=document.createElement("span");
     edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
     edit.setAttribute("title","View/Edit");
     del.setAttribute("title","Delete"); 
      edit.onclick=function(e)
      {
        e.stopPropagation();
            var vno=cell.getRow().getData()["accou"];
             DataForm.prototype.queryServer("../functions.php?action=getreceipt&vno="+vno)
             .then(function(response)
             {
                response=JSON.parse(response);
                
                 showReceiptSingleEntryForm(response);
             });
             
       };

       del.onclick=function(){
             if(confirm("Delete item?"))
             {
               console.log ("cell._cell.row.data=",cell._cell.row.data);
            ReceiptSingleEntryTable.deleteReceipt(cell._cell.row.data,this);
            
             }
       };
       del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
       div.appendChild(del);
       return div;
     };

     ReceiptSingleEntryTable.getActionFieldPrint=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var print=document.createElement("span");

       print.setAttribute("class","tabulator-cell my-0 py-0 text-success pl-3");
       print.setAttribute("title","Print");

       print.onclick=function(e){
              //e.preventDefault();
             // e.captureEvent();
              e.stopPropagation();
              var accountId=cell.getRow().getData()["accountId"];
              console.log("accountId",accountId)
             // DataForm.q
             DataForm.prototype.queryServer("../functions.php?action=getreceipts&accountId="+accountId)
             .then(function(response){
                response=JSON.parse(response);
                printReceived(response);
             });
          
       };
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
       div.appendChild(print);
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
          console.log("data ->",data);
          var rowsCount=data.length;
          var accountid=null;
          var receiptDate=null;
          var mode=null;
          var amount=null;
          var remarks=null;
          var detail=[];
          var groups=[];
          var firstChild = {};
          var gno=0;
          
          var detail;
          
          
          console.log("I am Here",rowsCount);
          for(var i=0;i<rowsCount;i++)
          {
            
            detail=data[i];
            console.log("detail is ", detail);

            detail._name=detail["Name"];
            if(accountid!=detail["accountId"]) //This is new Account 
            {
              accountid=detail["accountId"];
             
              receiptDate = detail["receiptDate"];
              mode = detail["mode"]; 
              amount = detail["amount"];
              remarks = detail["remarks"];
          
             detail["receiptDate"]="";
             detail["mode"]="";
             detail["amount"]="";
             detail["remarks"]="";
              
              groups.push(detail);
              detail.isParent=true;
              firstChild["vchrNo"] = detail["vchrNo"]+1;
              firstChild.id=detail["accountId"];
              firstChild["accountId"] = "";
              firstChild["Name"] = "";
              firstChild["receiptDate"] = receiptDate;
              firstChild["mode"] = mode;
              firstChild["amount"] = amount;
              firstChild["remarks"] = remarks;
              
              

              //There is a serious issue in this
                            
              groups[ groups.length-1]._children=[];
              groups[groups.length-1]._children.push(firstChild);
              
              console.log(groups);
            }
            else
            {
              
                detail["accountId"]="";  
                detail["Name"]="";
              
                if(! groups[ groups.length-1]._children)
                      groups[ groups.length-1]._children=[];
               groups[groups.length-1]._children.push(detail);
            }
            
          }  
          console.log("groups:",groups);
          ReceiptSingleEntryTable.table.setData(groups);
        
        
      }
  );
};

ReceiptSingleEntryTable.deleteReceipt=function(row,d)
{
     d.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
     

    ReceiptSingleEntryTable.queryServer("../functions.php?action=deletereceipt&id="+row.vchrNo)
                        .then(function(response) 
                        {
                          
                          console.log("Fayaz row is :",row);
                          var obj=JSON.parse(response);
                          
                          
                          if(obj.success)
                           {  
                              
                                alert(obj.message);
                                ReceiptSingleEntryTable.table.deleteRow(row.vchrNo);
                           }
                          else{
                                  alert(obj.message);
                                  d.innerHTML='<i class="fa fa-spinner fa-trash fa-fw"></i>';

                          }
                        }).catch(function(errorCode) {});
};
  
</script>
</div>