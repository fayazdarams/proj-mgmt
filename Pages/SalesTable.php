<?php
    if(!isset($include_all))
      exit();
?>
<div id="SalesTable" class="card" style="height:100%;background-color:initial">
<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
    <div class="row mb-1" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>SALES </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group-sm  btn-group-sm mb-0">
<button <?= $expiryDays<-15?'disabled="true"':""; ?> onclick="eventStack.saveState(),showSalesForm()" data-id="vbv" type="button" class="btn btn-success"> New Sale</button>
<div  class="input-group-prepend ml-2">
          <span class="input-group-text">From</span>
            </div>
             <input data-focus="" data-first-focus="" class="form-control" style="" type="date" data-id="fromDate" value= <?php echo date('Y-m-d'); ?> >
               <div  class="input-group-prepend ml-2">
               <span class="input-group-text">To</span>
             </div>
      <input data-focus="" class="form-control" style="" type="date" data-id="toDate" value= <?php echo date('Y-m-d'); ?> >   
    <div class="input-group-prepend ml-2">
    <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
    </div>
    <input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
       
   </div>

		</div>

<div id="allSalesTableContainer" data-focus="" tab-index="0" class="" style="">
</div>


<script>
var SalesTable= new DataForm("SalesTable");


 SalesTable.onSaveInstanceState=function(){
  this.table.saveScroll();
 }

 SalesTable.onRestoreInstanceState=function(){
  this.refresh(function(){
    SalesTable.table.restoreScroll();
    SalesTable.table.focus();
  });
}

 SalesTable.init = function(){
   this.tabRef=SideBar.sales;
    SalesTable.table = new Tabulator("#allSalesTableContainer",{
       placeholder: "No Data",
      //ajaxURL:"../functions.php?action=getallitems",
           // data:tabledata, //load initial data into table
            //layout:"fitData", //fit columns to width of table (optional)
              layout:"fitColumns",      //fit columns to width of table
            //responsiveLayout:"hide",  //hide columns that dont fit on the table
           // tooltips:true,            //show tool tips on cells
          //  addRowPos:"top",          //when adding a new row, add it to the top of the table
           //  autoColumns:true,
           // pagination:"local",       //paginate the data
            paginationSize:15,         //allow 7 rows per page of data 
           height:490, 
           dataTree:true,
           dataTreeStartExpanded:true,
           selectable:1,
          // dataTreeStartExpanded:true,
          // dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
         //  rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
              {title:"Date", field:"Date",sorter:"string"},   //width:890
              {title:"Vch/Bill No", field:"Vch/Bill No", sorter:"string", hozAlign:"left"},
              {title:"Account", field:"Account Name", sorter:"string" },
              {title:"Item", field:"Item Name", sorter:"string" },
              {title:"Quantity", field:"quantity", sorter:"string"},
              {title:"SalePrice", field:"overridenAmount", sorter:"string"},
            //  {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
               //    if(!cell.getRow().getData().isParent)
               //       return "";
                //   var p=document.createElement("hr");
                //   return SalesTable.getActionField(cell, formatterParams, onRendered); 
                  
                  
                
           //   } }
              
            ]

     });
     this.search._onselect=function(){
          SalesTable.table.focus();
     };
     this.search.oninput=function(e){
      SalesTable.table.setFilter("_name","like",this.value);
     }
     this.fromDate._onselect=function(){SalesTable.refresh(function(){})}; 
     this.toDate._onselect=function(){SalesTable.refresh(function(){})}; 
     this.table.setRowSelectListener(function(row){
       //  console.log(row.getData());
        showSalesForm(row.getData().id);
     });
     
  };
 /* SalesTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var print=document.createElement("span");
    // var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       print.setAttribute("class","tabulator-cell my-0 py-0 text-success pl-3");
       edit.setAttribute("title","View/Edit");
       print.setAttribute("title","Print");
      // del.setAttribute("title","Delete"); 
       edit.onclick=function(e){
        e.stopPropagation(); 
        eventStack.saveState();
              var vno=cell.getRow().getData()["Vch/Bill No"];
             DataForm.prototype.queryServer("../functions.php?action=getsale&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                 showSalesForm(response);
             });

             
       };
       print.onclick=function(e){
              //e.preventDefault();
             // e.captureEvent();
             
              e.stopPropagation();
              var vno=cell.getRow().getData()["Vch/Bill No"];
             // DataForm.q
             DataForm.prototype.queryServer("../functions.php?action=getsale&vno="+vno)
             .then(function(response){
              // alert(response);
                response=JSON.parse(response);
                 showSalesPrintPage(response);
             });
          
       };

       del.onclick=function(e){
             e.stopPropagation();
             if(confirm("Delete Sale?")){  
             SalesTable.deleteSale(cell.getRow(),this);
             
             }
       };
      // del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
       //del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
       div.appendChild(print);          ////// PRINT 
      // div.appendChild(del);
       return div;
     };
*/
 

SalesTable.refresh=function(callback)
{
 // this.focus();
 // this.reload();
 SalesTable.showShortcutBanner();
  var from=SalesTable.fromDate.value;  
      var to=SalesTable.toDate.value;  
      this.queryServer("../functions.php?action=saleslist&from="+from +"&to="+to)
      .then(
        function(response){
          var data=JSON.parse(response);
          var rowsCount=data.length;
          var vno=null;
          var groups=[];
          var gno=0;
          var _data;
           for(var i=0;i<rowsCount;i++){
             _data=data[i];
             _data.id=_data["Vch/Bill No"];
               if(vno!=_data["Vch/Bill No"]){
                  vno=_data["Vch/Bill No"];
                    var p={};
                    Object.assign(p,_data);
                    p.isParent=true;
                    p["Item Name"]="";
                    p["quantity"]="";
                    p["overridenAmount"]= "";  
                    p["_name"]=_data["Account Name"];   // For searching                
                    p._children=[];
                   groups.push(p);
                  }
                  _data["_name"]= _data["Account Name"];   /// for searching
                    _data["Date"]="";
                    _data["Vch/Bill No"]="";
                    _data["Account Name"]="";
                     groups[groups.length-1]._children.push(_data);     
           }  
                SalesTable.table.setData(groups).then(function(e){
                  if(callback)
                    callback();
                   else
                     SalesTable.focus(); 
                });
        }
      );

 
};


   
      


</script>


</div>
</div>