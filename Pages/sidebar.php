<!--Menu-->
<nav onclick="sidebar.style.marginLeft='';" id="sidebar" style="height:100%">
          
            <ul class="list-unstyled components">
                <li class="active">
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

               <li>
                   <a onclick="showAccountsTable()"><i class="fas fa-users fa-fw"></i> Account</a>
                </li>
                <li>
                    <a onclick="showAllItems()"><i class="fas fa-table fa-fw"></i> Items</a>
                </li>
                <li>
                   <a onclick="showSalesTable()"><i class="fas fa-box fa-fw"></i> Sales</a>
                </li>   
                <li>
                   <a onclick="showPurchaseTable()"><i class="fas fa-shopping-cart fa-fw"></i> Purchase</a>
                </li>
                    
                </li>
                <li>
                    <a onclick="showPaymentSingleEntryTable()"><i class="fas fa-rupee-sign fa-fw"></i> Payment</a>
                </li>
                <li>
                    <a onclick="showReceiptSingleEntryTable()"><i class="far fa-file-alt fa-fw"></i> Receipt</a>
                </li>
                <li>
                <a  href="#homeSubmenuReports" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-file" aria-hidden="true"></i> Reports </a>
                    <ul class="collapse list-unstyled" id="homeSubmenuReports">
                             <li><a onclick="showAccountLedger()"><i class="fas fa-chevron-right"></i> Account  Ledger</a></li>
                             <li><a onclick="showGroupPromotionTable()"><i class="fas fa-chevron-right"></i> Account  Summary</a></li>
                             <li><a onclick="showReceiptPromotionTable()"><i class="fas fa-chevron-right"></i> Item Ledger</a></li>
                             <li><a onclick="showReceiptPromotionTable()"><i class="fas fa-chevron-right"></i> Item Summary</a></li>
                    </ul>
                </li> 
          
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                             <li><a onclick="showItemPromotionTable()"><i class="fas fa-chevron-right"></i> Item Promotion</a></li>
                             <li><a onclick="showGroupPromotionTable()"><i class="fas fa-chevron-right"></i> Group Promotion</a></li>
                             <li><a onclick="showReceiptPromotionTable()"><i class="fas fa-chevron-right"></i> Receipt Promotion</a></li>
                    </ul>
                </li> 
               
                <li> 
		            <a onclick="showSettings()" style="color: greenyellow;font-family:verdana;font-size:15px;color: greenyellow;";><i class="fas fa-wrench fa-fw"></i> Settings</a>     
                    
                </li> 
                
              </ul>
              <a href="../" class="btn btn-info m-2" style="diplay:block; width:80%;">
          <span class="glyphicon glyphicon-log-out"></span> Log out</a>
</nav>