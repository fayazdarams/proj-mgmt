<?php
    if(!isset($include_all))
      exit();
?>
<div id="ReceiptSingleEntryTable" class="card" style="height:100%;background-color:initial">
<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
    <div class="row mb-1" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>RECEIPT </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group btn-group-sm input-group-sm mb-0">
<button <?= $expiryDays<-5?'disabled="true"':""; ?> onclick="eventStack.saveState(),showReceiptSingleEntryForm()" data-id="vbv" type="button" style="" class="btn btn-success"> New Receipt</button>
    <div  class="input-group-prepend ml-1">
                              <span class="input-group-text">From</span>
                        </div>
                         <input data-focus="" data-first-focus="" class="form-control " style="" type="date" data-id="fromDate" value= <?php echo date('Y-m-d'); ?> >
                       
                         <div  class="input-group-prepend ml-2">
                              <span class="input-group-text">To</span>
                         </div>
                         <input data-focus="" class="form-control" style="" type="date" data-id="toDate" value= <?php echo date('Y-m-d'); ?> > 
    <div class="input-group-prepend ml-2">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search by name">
       
   </div>

		</div>

<div id="allReceiptSingleEntryTableContainer" data-focus="" tab-index="0" class="" style="">
</div>


<script>
var ReceiptSingleEntryTable= new DataForm("ReceiptSingleEntryTable");


ReceiptSingleEntryTable.onSaveInstanceState=function(){
   this.table.saveScroll();
 }

 ReceiptSingleEntryTable.onRestoreInstanceState=function(){
  this.refresh(function(){
    ReceiptSingleEntryTable.table.restoreScroll();
    ReceiptSingleEntryTable.table.focus();
  });
 // this.table.setVerticalScroll(Number(this.vs));
}

 ReceiptSingleEntryTable.init = function(){
  this.tabRef=SideBar.receipt;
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
             placeholder: "No Data....",
          //  pagination:"local",       //paginate the data
            paginationSize:14,         //allow 7 rows per page of data
           height:490,  
           dataTree:true,
          dataTreeStartExpanded:true,
          selectable:1,
           //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
           dataTreeChildIndent:75, //indent child rows by 15 px
         //  rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
        {title:"Acc </br> Id", field:"accountId",headerSort:false, width:80, sorter:"string" , visible:false},            
        {title:"Date", field:"receiptDate", width:150,sorter:"date", hozAlign:"left"},
         
              {title:"vchrNo", field:"vchrNo",headerSort:false,  hozAlign:"left", width:80, sorter:"string" },      
              
                          
              {title:"Mode", field:"mode", width:100 },
              
              {title:"Amount", field:"amount", headerSort:false, width:100, formatter:"money", hozAlign:"right", 
                formatterParams: { decimal:".", thousand:","
              },               },
              {title:"Name", field:"Name", width:250,sorter:"string" },  
              {title:"Remarks", field:"remarks", headerSort:false },
              {title:"Action", field:"id", width:120,headerSort:false, formatter:function(cell, formatterParams, onRendered){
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
     this.search._onselect=function(e){
          ReceiptSingleEntryTable.table.focus();
     }
     this.search.oninput=function(){
      ReceiptSingleEntryTable.table.setFilter("Name","like",this.value);
     }
     this.toDate._onselect=function(){ReceiptSingleEntryTable.refresh(function(){})}; 
     this.fromDate._onselect=function(){ReceiptSingleEntryTable.refresh(function(){})}; 
     this.table.setRowSelectListener(function(row){
      showReceiptSingleEntryForm(row.getData().vchrNo);
      // console.log(row);
     });
  };
  ReceiptSingleEntryTable.getFieldEditDelete=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     //var del=document.createElement("span");
     edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
     edit.setAttribute("title","View/Edit");
    // del.setAttribute("title","Delete"); 
      edit.onclick=function(e)
      {
        e.stopPropagation();
            var vno=cell.getRow().getData().vchrNo;
             DataForm.prototype.queryServer("../functions.php?action=getreceipt&vchrNo="+vno)
             .then(function(response)
             {
                response=JSON.parse(response);
               showReceiptSingleEntryForm(response);
             });
             
       };

      /* del.onclick=function(){
             if(confirm("Delete Receipt?"))
             {
            ReceiptSingleEntryTable.deleteReceipt(cell.getRow(),this);
            
             }
       };*/
      // del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
      // del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
      // div.appendChild(del);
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
              var accountId=cell.getRow().getData().accountId;
             DataForm.prototype.queryServer("../functions.php?action=getreceipts&accountId="+accountId)
             .then(function(response){
                response=JSON.parse(response);
               // console.log(response);
                showReceiptPrintPage(response);
             });
          
       };
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
       div.appendChild(print);
       return div;
     };




ReceiptSingleEntryTable.refresh=function(callback){
  ReceiptSingleEntryTable.showShortcutBanner();
  var from=ReceiptSingleEntryTable.fromDate.value;  
  var to=ReceiptSingleEntryTable.toDate.value;  
  this.queryServer("../functions.php?action=receiptsingleentrylist&from="+from +"&to="+to)
  .then(
      function(response){
        var data=JSON.parse(response);
        ReceiptSingleEntryTable.table.setData(data) 
        .then(function(e){
         if(callback)
           callback();
         else
         ReceiptSingleEntryTable.focus(); 
      });
         
      }
  );
 
};


  
</script>
</div>
</div>