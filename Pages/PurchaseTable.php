<?php
    if(!isset($include_all))
      exit();
?>
<div id="PurchaseTable" class="card" style="height:100%;background-color:initial">
<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
    <div class="row mb-1" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b>PURCHASE </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">
<div class="input-group input-group-sm  btn-group-sm mb-0">
<button <?= $expiryDays<-10?'disabled="true"':""; ?> onclick="eventStack.saveState(),showPurchaseForm()" data-id="vbv" type="button" class="btn btn-success"> New Purchase</button>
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
    <input data-focus="" data-id="search" autocomplete="google-stop-doing-this" style="max-width:300px;"  type="text" class="form-control" placeholder="Search by name">
       
   </div>

		</div>

<div id="allPurchaseTableContainer" data-focus="" tab-index="0" class="" style="">
</div>


<script>
var PurchaseTable= new DataForm("PurchaseTable");


PurchaseTable.onSaveInstanceState=function(){
  this.table.saveScroll();
 }

 PurchaseTable.onRestoreInstanceState=function(){
  this.refresh(function(){
    PurchaseTable.table.restoreScroll();
    PurchaseTable.table.focus();
  });
}

 PurchaseTable.init = function(){
  this.tabRef=SideBar.purchase;
    PurchaseTable.table = new Tabulator("#allPurchaseTableContainer",{
       placeholder: "No Data",
      //ajaxURL:"../functions.php?action=getallitems",
     // height:120, // set height of table to enable virtual DOM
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
          // dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
          // rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
              {title:"Date", field:"Date"},   //width:890
              {title:"Vch/Bill No", field:"Vch/Bill No", sorter:"string", hozAlign:"left"},
              {title:"Account", field:"Account Name", sorter:"string" },
              {title:"Item", field:"Item Name", sorter:"string" },
              {title:"Quantity", field:"quantity", sorter:"string"},
              {title:"Price", field:"price", sorter:"string"},
              {title:"Action", field:"id", formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   if(!cell.getRow().getData().isParent)
                      return "";
                   var p=document.createElement("hr");
                   return PurchaseTable.getActionField(cell, formatterParams, onRendered); 
                  
                  
                
              } }
              
            ]

     });
     this.search.oninput=function(e){
          PurchaseTable.table.setFilter("_name","like",this.value);
     }
     this.search._onselect=function(){
      PurchaseTable.table.focus();
     }
     this.fromDate._onselect=function(){ PurchaseTable.refresh(function(){})}; 
     this.toDate._onselect=function(){ PurchaseTable.refresh(function(){})}; 
     this.table.setRowSelectListener(function(row){
        showPurchaseForm(row.getData().id);
     });
  };
  PurchaseTable.getActionField=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     var print=document.createElement("span");
     //var del=document.createElement("span");
       edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
       print.setAttribute("class","tabulator-cell my-0 py-0 text-success pl-3");
       edit.setAttribute("title","View/Edit");
       print.setAttribute("title","Print");
      // del.setAttribute("title","Delete"); 
       edit.onclick=function(e){
        e.stopPropagation();
         eventStack.saveState();
         var vno=cell.getRow().getData()["Vch/Bill No"];
             DataForm.prototype.queryServer("../functions.php?action=getpurchase&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                // console.log(response)
                 showPurchaseForm(response);
             });

             
       };
       print.onclick=function(e){
              e.stopPropagation();
              var vno=cell.getRow().getData()["Vch/Bill No"];
             DataForm.prototype.queryServer("../functions.php?action=getpurchase&vno="+vno)
             .then(function(response){
                response=JSON.parse(response);
                 printReceipt(response);
             });
          
       };

      /* del.onclick=function(e){
             e.stopPropagation();
             if(confirm("Delete Purchase?")){  
             PurchaseTable.deletePurchase(cell.getRow(),this);
             
             }
       };*/
      // del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
      // del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
      // div.appendChild(print);
      // div.appendChild(del);
       return div;
     };

PurchaseTable.refresh=function(callback){
  PurchaseTable.showShortcutBanner();
    var from=PurchaseTable.fromDate.value;  
      var to=PurchaseTable.toDate.value;  
      this.queryServer("../functions.php?action=purchaselist&from="+from +"&to="+to)
      .then(
        function(response){
         // console.log(response);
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
                    p["price"]= "";  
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
                PurchaseTable.table.setData(groups).then(function(e){
                  if(callback)
                   callback();
                   else 
                   PurchaseTable.focus();
                });
        }
      );
 
};

  

 /* PurchaseTable.deletePurchase=function(row,el){
    el.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
    var vno=row.getData()["Vch/Bill No"];
   this.queryServer("../functions.php?action=deletepurchase&id="+vno)
   .then(function(response){
    var obj=JSON.parse(response);
              if(obj.success)
              PurchaseTable.table.deleteRow(row);
              else {
              el.innerHTML='<i class="fa fa-spinner fa-trash fa-fw"></i>';
              }
   }).
   catch(function(err){});
  

  }; */
   
      


</script>


</div>
</div>