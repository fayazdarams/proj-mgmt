<!--cmtttt-->
<div id="Dashboard" class="row show-grid py-3"> 
            <!-- Customer ROW -->
            <div class="col-md-6">
            <!-- Customer record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-primary shadow h-50 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Date & Time</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
                      <?php 
                        echo "Today is " . date("l"); 
                        echo("    ");
                        echo "" . date("d/m/Y");
                      ?>
                      </div>
                    </div>
                      <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        

                      </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Supplier record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-warning shadow h-50 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Products</div>
                      <div data-id="productsCount" class="h6 mb-0 font-weight-bold text-gray-800">
                        <i class="fa fa-spinner fa-pulse"></i>
                      </div>
                    </div>
                    <div class="col-auto">
                    <i class="fas fa-fw fa-retweet fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
            <!-- Employee ROW -->
          <div class="col-md-6">
           
            <!-- User record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-danger shadow h-50 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Customer</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
                        5
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12 mb-3">
              <div class="card border-left-info shadow h-50 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">

                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sales</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
                          0
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-auto">
                      <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>

                  </div>
                </div>
              </div>
            </div>


          </div>
          <!-- PRODUCTS ROW -->


     <div class="container">
		    <div class="text-right">
           <button onclick="showSettings()" data-id="vbvbvb" type="button" class="btn btn-success style=float: right">Settings</button>
        </div>
    </div>
          
          
          
                      
                
                    </div></div></div></div></div></div>
         
            <script>
             var Dashboard=document.getElementById("Dashboard");
          traceChildren(Dashboard,Dashboard,Dashboard);

            Dashboard.init=function(){
                // alert();
            };

            Dashboard.refresh=function(){
             // alert("refers");
                // productsCount
                this.productsCount.innerHTML='<i class="fa fa-spinner fa-pulse"></i>';
                var xhttp = new XMLHttpRequest();
                  xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                    // console.log(this.responseText);
                    var obj=JSON.parse(this.responseText); 
                      Dashboard.productsCount.innerHTML=obj.products;     
                  };
                  }
          xhttp.open("GET", "../functions.php?action=dashboardinfo", true);
          xhttp.send();

              };
            </script>

          </div>
          
  <!-- Custom styles for this template abbbbbb-->

  

  <!-- Custom styles for this page -->
  
         