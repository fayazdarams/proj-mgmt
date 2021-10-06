<?php
    if(!isset($include_all))
      exit();
?>
<div id="dashboard" class="card" style="height:100%;background-color:initial">
<div class="ml-2 text-primary" style="background-color:#9c97b3;font-size:large;color:black" ><i class="fa fw fa-store-alt"></i> <span data-id="storeName"><?= htmlspecialchars($authData["storeName"]); ?><span> </div>    

<div  class="container shadow card pb-4 my-4 px-0" style="border-color:#766dff;height:80%"> 
      <div class=" mb-1 global-title">
        <div class=" text-center  text-primary" style="flex-grow:1;font-size:1.2em; ">  <b>DASHBOARD</b> </div>
    </div>
      <div class = "row m-0 my-3">            
          <div class="col-md-4">
                 <!-- Total Sales Count and amount-->
                 <div  class="card border-left-danger h-60 py-2 m-3 dashboard-items" >
                       <div  class="card-body">
                           <h5 class="card-title">Sales</h5>
                             <div  class="row no-gutters align-items-center">
                                   <div  class="col mr-0">
                                         <div  data-id="salesCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>      
                                   </div>
                                        <div  data-id="salesAmount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                             </div>
                       </div>
                  </div>
                
            </div>
            <div class="col-md-4">
                   <!-- Total Purchase Count and amount-->
                 <div  class="card border-left-danger h-60 py-2 m-3 dashboard-items">
                       <div  class="card-body">
                             <h5 class="card-title">Purchase</h5>
                             <div  class="row no-gutters align-items-center">
                                   <div  class="col mr-0">
                                         <div  data-id="purchaseCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>      
                                   </div>
                                        <div  data-id="purchaseAmount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                            </div>
                      </div>
                </div>
                  
            </div>
    
        <div class="col-md-4">
                 <!-- Total Products Count -->
             <div  class="card border-left-danger h-60 py-2 m-3 dashboard-items" >
                       <div  class="card-body">
                           <h5 class="card-title">Products</h5>
                             <div  class="row no-gutters align-items-center">
                                   <div  class="col mr-0">
                                          <div  data-id="productsCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                   </div>
                             </div>
                       </div>
                  </div>
            </div>


      </div>
    
      
          
      <div class ="row m-0">
           <div class="col-md-4">
                 <!-- Total Receipts Count and amount-->
                 <div  class="card border-left-danger  h-60 py-2 m-3 dashboard-items">
                       <div  class="card-body">
                            <h5 class="card-title">Receipts<span style="float:right" data-id="receiptCount"></span></h5>
                               <table width="100%" border="0">
                               <tr><td>Cash:</td><td data-id="receiptCash">----</td></tr>      
                               <tr><td>Bank:</td><td data-id="receiptBank">----</td></tr>  
                               <tr><td>Cheque:</td><td data-id="receiptCheque">----</td></tr>  
                              </table>          
                              
                       </div>
                  </div>
            </div>

            <div class="col-md-4">
                 <!-- Total Payments Count and amount-->
                 <div  class="card border-left-danger  h-60 py-2 m-3 dashboard-items">
                       <div  class="card-body">
                            <h5 class="card-title">Payments<span style="float:right" data-id="paymentCount"></span></h5>
                               <table width="100%" border="0">
                               <tr><td>Cash:</td><td data-id="paymentCash">----</td></tr>      
                               <tr><td>Bank:</td><td data-id="paymentBank">----</td></tr>  
                               <tr><td>Cheque:</td><td data-id="paymentCheque">----</td></tr>  
                              </table>          
                              
                       </div>
                  </div>
            </div>

            <div class="col-md-4 my-3">
                   <!-- Total Account Count -->
                 <div  class="card border-left-danger h-60 py-2 m-3 dashboard-items">
                   <div  class="card-body">
                   <h5  class="card-title">Accounts</h5>     
                     <div  class="row no-gutters align-items-center">
                         <div  class="col mr-0">       
                             <div  data-id="accountsCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                        </div>
                    </div>
                  </div>
                 </div>
            
          </div>



            
      </div>
           

      <style type="text/css">
           .dashboard-items{
                  background-color:#ddddff;
                  border-radius:15px;
                  border-color: #5985ff;
                  border-left:6px solid  #5985ff;
                  color:#000000;
                  box-shadow: 0px 0px 1px blue;
                  background-image: linear-gradient(-130deg,#ffffff, #edeff8);
                 
               }
       </style>
         
            <script>
             var Dashboard=new DataForm("dashboard");
            Dashboard.init=function(){
                  this.tabRef=SideBar.dashBoard;
                  this.showShortcutBanner();
            };
            Dashboard.onRestoreInstanceState=function(){
                  this.refresh();
                 // this.showShortcutBanner();
            }
    Dashboard.refresh=function(){
                this.showShortcutBanner(); 
                this.productsCount.innerHTML='<i class="fa fa-spinner fa-pulse"></i>';
                this.queryServer("../functions.php?action=dashboardinfo")
                .then(function(response){

                //  Dashboard.receiptmode_1.innerHTML="hello";
                  
                  
                  var obj=JSON.parse(response); 
                //  console.log(obj);
                  var val=obj.accountCount.length>0?obj.accountCount[0]["accountCount"]:0;
                  Dashboard.accountsCount.innerHTML=val;
                  val=obj.productCount.length>0?obj.productCount[0]["productCount"]:0;
                  Dashboard.productsCount.innerHTML=val;
                  val=obj.salesCount.length>0?obj.salesCount[0]["salesCount"]:0;
                  Dashboard.salesCount.innerHTML=val;
                  val=obj.salesAmount.length>0?obj.salesAmount[0]["salesAmount"]:0;
                  Dashboard.salesAmount.innerHTML="(₹)"+val;
                  val=obj.purchaseCount.length>0?obj.purchaseCount[0]["purchaseCount"]:0;
                  Dashboard.purchaseCount.innerHTML=val; 
                  val=obj.purchaseAmount.length>0?obj.purchaseAmount[0]["purchaseAmount"]:0;
                  Dashboard.purchaseAmount.innerHTML="(₹)"+val; 
                  val=obj.receiptCount.length>0?obj.receiptCount[0]["receiptCount"]:0;
                  Dashboard.receiptCount.innerHTML=val; 
                  val=obj.paymentCount.length>0?obj.paymentCount[0]["paymentCount"]:0;
                  Dashboard.paymentCount.innerHTML=val;
                  
                  obj.moneyIn.forEach(function(row){
                         if(row.mode=="Cash")
                         Dashboard.receiptCash.innerHTML=row.receiptAmount;
                         else if(row.mode=="Bank")
                         Dashboard.receiptBank.innerHTML=row.receiptAmount;
                         else if(row.mode=="Cheque")
                         Dashboard.receiptCheque.innerHTML=row.receiptAmount;
                  });
                  obj.moneyOut.forEach(function(row){
                         if(row.mode=="Cash")
                         Dashboard.paymentCash.innerHTML=row.paymentAmount;
                         else if(row.mode=="Bank")
                         Dashboard.paymentBank.innerHTML=row.paymentAmount;
                         else if(row.mode=="Cheque")
                         Dashboard.paymentCheque.innerHTML=row.paymentAmount;
                  });

               


                });
               

              };
            </script>

          </div>
          
            </div>
  
         