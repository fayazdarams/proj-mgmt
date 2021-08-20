<div id="PaymentSingleEntryTable" class="container shadow card  pb-1 pt-1 my-1 ">
      <div  class="row mb-1" style="">
            <div  class="col-12 text-center  text-primary" style="font-size:1.2em; ">  
                <b>PAYMENT </b> 
            </div>
            
      </div>

      <div  id="tabulator-controls" class="table-controls  hidden-xs">
                  <div  class="input-group input-group-sm  btn-group-sm mb-0">
                        <button onclick="showPaymentSingleEntryForm()" data-id="vbv" type="button" class="btn btn-success"><i class="fas fa-box fa-fw"></i> New Payment</button>
                        <div  class="input-group-prepend ml-2">
                              <span class="input-group-text">From</span>
                        </div>
                         <input data-focus="" data-first-focus="" class="form-control" style="" type="date" data-id="fromDate" value= <?php echo date('Y-m-d'); ?> >
                       
                         <div  class="input-group-prepend ml-2">
                              <span class="input-group-text">To</span>
                         </div>
                         <input data-focus="" class="form-control" style="" type="date" data-id="toDate" value= <?php echo date('Y-m-d'); ?> >   
                          
                         <div  class="input-group-prepend ml-2">
                              <span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
                         </div>
                         <input data-focus="" style="max-width:300px;" onkeyup="PaymentSingleEntryTable.filter(this)"  type="text" class="form-control" placeholder="Search by Name">
                              
                   </div>
            </div>

      <div id="allPaymentSingleEntryTableContainer" class="" style="">  </div>


<script>
var PaymentSingleEntryTable= new DataForm("PaymentSingleEntryTable");
PaymentSingleEntryTable.filter=function(el)
{
 //   var filtername=document.getElementById("filterName");
PaymentSingleEntryTable.table.setFilter("Name","like",el.value);
}

 PaymentSingleEntryTable.init = function(){

   PaymentSingleEntryTable.table = new Tabulator("#allPaymentSingleEntryTableContainer",{
    columnCalcs:"both",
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
           //dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
           //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
           dataTreeChildIndent:75, //indent child rows by 15 px
           rowClick:function(e,row){ row.treeToggle();}, 
      columns:[ //Define Table Columns
        {title:"Acc </br> Id", field:"accountId",headerSort:false, width:80, sorter:"string", visible:false },            
        
                                         
              {title:"Date", field:"paymentDate", width: 120, sorter:"date", hozAlign:"left"},
              {title:"vchrNo", field:"vchrNo",headerSort:false,  hozAlign:"left", width:80, sorter:"string" },      
                            
              {title:"Mode", field:"mode", width:100 },
              {title:"Amount", field:"amount", headerSort:false, width:100, formatter:"money", hozAlign:"right", 
                formatterParams: { decimal:".", thousand:","
              }, bottomCalc:"sum"  },
              {title:"Name", field:"Name", width:250,sorter:"string" },    
              {title:"Remarks", field:"remarks", headerSort:false },
              {title:"Action", field:"id", width:120,headerSort:false, formatter:function(cell, formatterParams, onRendered){
                  //  console.log(cell);
                   if(!cell.getRow().getData().isParent)
                   {
                       var p=document.createElement("hr");
                      return PaymentSingleEntryTable.getFieldEditDelete(cell, formatterParams, onRendered); 
                      //return "";
                   }
                    else
                    {
                      var p=document.createElement("hr");
                      return PaymentSingleEntryTable.getActionFieldPrint(cell, formatterParams, onRendered); 
                    }
                  
                  
                
              } }
              
            ]

     });

    
     this.toDate.onblur=function(){PaymentSingleEntryTable.reload()}; 
     this.fromDate.onblur=function(){PaymentSingleEntryTable.reload()}; 
  };
  PaymentSingleEntryTable.getFieldEditDelete=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var edit=document.createElement("span");
     //var del=document.createElement("span");
     edit.setAttribute("class","tabulator-cell my-0 py-0 text-primary pl-3");
     edit.setAttribute("title","View/Edit");
     //del.setAttribute("title","Delete"); 
      edit.onclick=function(e)
      {
        e.stopPropagation();
            var vno=cell.getRow().getData().vchrNo;
             DataForm.prototype.queryServer("../functions.php?action=getpayment&vchrNo="+vno)
             .then(function(response)
             {
                response=JSON.parse(response);
               showPaymentSingleEntryForm(response);
             });
             
       };

       /*del.onclick=function(){
             if(confirm("Delete item?"))
             {
            PaymentSingleEntryTable.deleteReceipt(cell.getRow(),this);
            
             }
       };*/
       //del.setAttribute("class","text-danger pl-3");
       edit.innerHTML='<i class="fa fa-edit fa-fw"></i>';
       //del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
       div.appendChild(edit);
      // div.appendChild(del);
       return div;
     };

     PaymentSingleEntryTable.getActionFieldPrint=function(cell,formatterParams, onRendered){
     var div=document.createElement("div");
     var print=document.createElement("span");

       print.setAttribute("class","tabulator-cell my-0 py-0 text-success pl-3");
       print.setAttribute("title","Print");

       print.onclick=function(e){
              //e.preventDefault();
             // e.captureEvent();
              e.stopPropagation();
              var accountId=cell.getRow().getData()["accountId"];
             DataForm.prototype.queryServer("../functions.php?action=getpayments&accountId="+accountId)
             .then(function(response){
                response=JSON.parse(response);
               // console.log(response);
                showPaymentPrintPage(response);
             });
          
       };
       print.innerHTML='<i class="fa fa-print fa-fw"></i>';
       div.appendChild(print);
       return div;
     };

 PaymentSingleEntryTable.reload=function(){
  var from=PaymentSingleEntryTable.fromDate.value;  
  var to=PaymentSingleEntryTable.toDate.value;  
  this.queryServer("../functions.php?action=paymentsingleentrylist&from="+from +"&to="+to)
  .then
  (
      function(response)
      {
       // console.log(response);
          var data=JSON.parse(response);
         // console.log("data ->",data);
     //     var rowsCount=data.length;
      //    var accountid=null;
      //    var groups=[];
      //    var detail;
          
          
        //  console.log("I am Here",rowsCount);
       /*   for(var i=0;i<rowsCount;i++) {
            
            detail=data[i];
            if(accountid!=detail["accountId"]) //This is new Account 
            {
              accountid=detail["accountId"];
              var p={};
              p.accountId=detail.accountId;
               p.Name=detail.Name;
               p._name=detail.Name;
               p.amount=0;
               p.isParent=true; 
               p._children=[]; 
              groups.push(p);  
              
            }
                detail._name=detail.Name;
                detail.Name="";
               groups[groups.length-1]._children.push(detail);
            
          } 

          //console.log("groups:",groups);
        
          PaymentSingleEntryTable.table.setData(groups);
        */
        PaymentSingleEntryTable.table.setData(data);
        
      }
  );
  }
PaymentSingleEntryTable.refresh=function()
{

  this.focus();
  this.reload();
 
};

/*PaymentSingleEntryTable.deleteReceipt=function(row,d)
{
     d.innerHTML='<i class="fa fa-spinner fa-pulse fa-fw"></i>';
     

    PaymentSingleEntryTable.queryServer("../functions.php?action=deletepayment&vchrNo="+row.getData().vchrNo)
                        .then(function(response) 
                        {
                          
                         // console.log("Fayaz row is :",row);
                          var obj=JSON.parse(response);
                          
                          
                          if(obj.success)
                           {  
                              
                                alert(obj.message);
                                PaymentSingleEntryTable.table.deleteRow(row);
                           }
                          else{
                                  alert(obj.message);
                                  d.innerHTML='<i class="fa fa-spinner fa-trash fa-fw"></i>';

                          }
                        }).catch(function(errorCode) {});
};*/
  
</script>
</div>