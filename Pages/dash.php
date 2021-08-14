<div id="Dashboard"> 
      <div class = "row">            
          <div class="col-md-3">
                 <!-- Total Account Count -->
                 <div  class="card border-left-danger shadow h-60 py-2 m-4">
                       <div  class="card-body">
                              
                             <div  class="row no-gutters align-items-center">
                                   <div  class="col mr-0">
                                   <div  class="h6 mb-0 font-weight-bold text-gray-800">Accounts</div>        
                                         <div  data-id="accountsCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                   </div>
                             </div>
                       </div>
                  </div>
            </div>
            <div class="col-md-3">
                  <!-- Total Products Count -->
                 <div  class="card border-left-danger shadow h-60 py-2 m-4">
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
    
      <div class = "row">
           <div class="col-md-3">
                 <!-- Total Sales Count and amount-->
                 <div  class="card border-left-danger shadow h-60 py-2 m-4">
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

            <div class="col-md-3">
              <!-- Total Purchase Count and amount-->
                 <div  class="card border-left-danger shadow h-60 py-2 m-4 ">
                       <div  class="card-body">
                             <h5 class="card-title">purchase</h5>
                             <div  class="row no-gutters align-items-center">
                                   <div  class="col mr-0">
                                         <div  data-id="purchaseCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>      
                                   </div>
                                        <div  data-id="purchaseAmount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                            </div>
                      </div>
                </div>
          </div>
      </div>
          
      <div class = "row">
           <div class="col-md-6">
                 <!-- Total Sales Count and amount-->
                 <div  class="card border-left-danger shadow h-60 py-2 m-4">
                       <div  class="card-body">
                            <h5 class="card-title">Receipts</h5>
                             <div  class="row no-gutters align-items-center">
                                  <div  data-id="receiptCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>      
                                  
                                   <div  class="col mr-0">
                                        <div  data-id="receiptmode_1" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                        <div  data-id="receiptAmount_1" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                        <div  data-id="receiptmode_2" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                        <div  data-id="receiptAmount_2" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                        <div  data-id="receiptmode_3" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                        <div  data-id="receiptAmount_3" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
                                    </div>
                             </div>
                       </div>
                  </div>
            </div>
            
      </div>
           
</div>
    

         
            <script>
             var Dashboard=new DataForm("Dashboard");
            Dashboard.init=function(){
               
            };
    Dashboard.refresh=function(){
                this.productsCount.innerHTML='<i class="fa fa-spinner fa-pulse"></i>';
                this.queryServer("../functions.php?action=dashboardinfo")
                .then(function(response){

                  Dashboard.receiptmode_1.innerHTML="hello";
                  
                  
                  var obj=JSON.parse(response); 
                  Dashboard.accountsCount.innerHTML=obj.accountCount[0]["accountCount"]; 
                  Dashboard.productsCount.innerHTML=obj.productCount[0]["productCount"]; 
                  Dashboard.salesCount.innerHTML=obj.salesCount[0]["salesCount"]; 
                  Dashboard.salesAmount.innerHTML=obj.salesAmount[0]["salesAmount"]; 
                  Dashboard.purchaseCount.innerHTML=obj.purchaseCount[0]["purchaseCount"]; 
                  Dashboard.purchaseAmount.innerHTML=obj.purchaseAmount[0]["purchaseAmount"]; 
                  
                  Dashboard.receiptCount.innerHTML=obj.receiptCount [0]["receiptCount"]; 
                  
                  console.log(response);
                //  console.log(obj.moneyIn.length);
                //  console.log(obj.moneyOut.length);
                 
                  
                  Dashboard.receiptmode_1.innerHTML=obj.moneyIn[0]["mode"]; 
                  Dashboard.receiptAmount_1.innerHTML=obj.moneyIn[0]["receiptAmount"]; 
                  Dashboard.receiptmode_2.innerHTML=obj.moneyIn[1]["mode"]; 
                  Dashboard.receiptAmount_2.innerHTML=obj.moneyIn[1]["receiptAmount"]; 
                 // Dashboard.receiptmode_3.innerHTML=obj.moneyIn[2]["mode"]; 
                 // Dashboard.receiptAmount_3.innerHTML=obj.moneyIn[2]["receiptAmount"]; 
         
                  //Dashboard.paymentCount.innerHTML=obj.paymentCount [0]["paymentCount"]; 
                  //Dashboard.paymentmode_1.innerHTML=obj.moneyOut[0]["mode"]; 
                 // Dashboard.paymentAmount_1.innerHTML=obj.moneyOut[0]["paymentAmount"]; 
                 // Dashboard.paymentmode_2.innerHTML=obj.moneyOut[1]["mode"]; 
                 // Dashboard.paymentAmount_2.innerHTML=obj.moneyOut[1]["receiptAmount"]; 
                 // Dashboard.paymentmode_3.innerHTML=obj.moneyOut[2]["mode"]; 
                 // Dashboard.paymentAmount_3.innerHTML=obj.moneyOut[2]["paymentAmount"]; 


                });
               

              };
            </script>

          </div>
          
  
  
         