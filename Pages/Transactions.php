<div id="Transactions" class="container shadow card  pb-1 pt-1 my-1 ">
    <div class="row mb-1" style="">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em; ">  <b> Transactions </b> </div>
    </div>  
<div id="tabulator-controls" class="table-controls  hidden-xs">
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
    <input  data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" onkeyup="Transactions.filter(this)"  type="text" class="form-control" placeholder="Search by name">
       
   </div>

		</div>

    <div tab-index="0" data-id="tableContainer" id="TransactionContainer" class="" style="">
</div>
<div class="row">
  <div class="col-8"></div> 
  <div data-id="total" class="col-4"></div> 

</div> 


<script>
var Transactions= new DataForm("Transactions");
Transactions.filter=function(el)
{
 //   var filtername=document.getElementById("filterName");
//Transactions.table.setFilter("Name","like",el.value);
}

 Transactions.init = function(){
   Transactions.table = new Tabulator("#allTransactionsContainer",{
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
           //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
           dataTreeChildIndent:75, //indent child rows by 15 px
           rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
        {title:"Acc </br> Id", field:"accountId",headerSort:false, width:80, sorter:"string" , visible:false},            
        {title:"Date", field:"Date", width:150,sorter:"date", hozAlign:"left"},
        {title:"Name", field:"Name", width:250,sorter:"string" },
        {title:"type", field:"type", sorter:"string", hozAlign:"left"},
        {title:"vchrNo", field:"vchrNo",headerSort:false,  hozAlign:"left", width:80, sorter:"string" },                    
        {title:"Amount", field:"amount", headerSort:false, width:100, formatter:"money", hozAlign:"right", 
                formatterParams: { decimal:".", thousand:","}
                             
        }
            ]
              );
     this.toDate.onblur=function(){Transactions.reload()}; 
     this.fromDate.onblur=function(){Transactions.reload()}; 
  };
  Transactions.table.element._table= Transactions.table;
     registerListener( Transactions.table.element, Transactions.table);
 }

 function registerListener(el,table){
   function selectFirstRow(){
       table.deselectRow();
     if(table.getRows().length>0)
    table.getRows()[0].select();
   }
   function initialSelect(){
        if(table.getSelectedRows().length>0)
         return;
         selectFirstRow(); 
   }

   function selectNextRow(){
    if(table.getSelectedRows().length>0){
      var row =table.getSelectedRows()[0];
      if(row=row.getNextRow()){
        table.deselectRow();
        row.select();
      }
           
    }
   }

   function selectPrevRow(){
    if(table.getSelectedRows().length>0){
      var row =table.getSelectedRows()[0];
      if(row=row.getPrevRow()){
        table.deselectRow();
        row.select();
      }
           
    }
   }


   /*
  var _t=this.table;
        if(_t.getSelectedRows().length==0){
          _t.getRows()[0].select();
        }else{
         var row= _t.getSelectedRows()[0];
        // console.log(pos-1);
        if(!row.getPrevRow())
           return;
         _t.deselectRow();
         row.getPrevRow().select();
          // row.scrollTo();
        }*/

  el.addEventListener("keyup",function(e){
     initialSelect();
      switch(e.which){
          case 37:
          break;
          case 38:      //Top
            selectPrevRow();
          break;
          case 39:
          break;
          case 40:
            selectNextRow();
          break;  
          case 13:   // Enter
          break;
      }
  });
  el.addEventListener("blur",function(e){
    //var _t=e.target.table;
     // console.log(table);
     table.deselectRow();
  });
  el.addEventListener("focusin",function(e){
    //var _t=e.target.table;
     // console.log(table);
     initialSelect();
  });

}









     Transactions.reload=function(){
  var from=Transactions.fromDate.value;  
  var to=Transactions.toDate.value;  
  this.queryServer("../functions.php?action=Transactionslist&from="+from +"&to="+to)
  .then
  (
      function(response)
      {
       // console.log(response);
          var data=JSON.parse(response);
     /*
          var rowsCount=data.length;
          var accountid=null;
          var groups=[];
          var detail;
          
          
        //  console.log("I am Here",rowsCount);
          for(var i=0;i<rowsCount;i++) {
            
            detail=data[i];
            if(accountid!=detail["accountId"]) //This is new Account 
            {
              accountid=detail["accountId"];
              var p={};
              p.accountId=detail.accountId;
               p.Name=detail.Name;
               p._name=detail.Name;
               p.isParent=true; 
               p._children=[]; 
              groups.push(p);  
              
            }
                detail._name=detail.Name;
                detail.Name="";
               groups[groups.length-1]._children.push(detail);
            
          } 

          //console.log("groups:",groups);
          Transactions.table.setData(groups);
        */
        Transactions.table.setData(data);
        
        
      }
  );
  }

Transactions.refresh=function()
{
  this.focus();
  this.reload();
 
};

/*Transactions.deleteReceipt=function(row,d)
{
     d.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
     

    Transactions.queryServer("../functions.php?action=deletereceipt&vchrNo="+row.getData().vchrNo)
                        .then(function(response) {
                          var obj=JSON.parse(response);
                          if(obj.success)
                           {   alert(obj.message);
                                Transactions.table.deleteRow(row);
                           }
                          else{
                                  alert(obj.message);
                                  d.innerHTML='<i class="fa fa-spinner fa-trash fa-fw"></i>';

                          }
                        }).catch(function(errorCode) {});
};*/
  
</script>
</div>