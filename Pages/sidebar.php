<!--Menu-->
<nav id="sidebar" style="height:100%">
          
            <ul class="list-unstyled components">
                <li>
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

               <li>
                   <a onclick="showAccountsTable()"><i class="fas fa-users fa-fw"></i> Account</a>
</li>
                <li>
                    <a onclick="showAllItems()"><i class="fas fa-table fa-fw"></i> Items</a>
                </li>

                <li>
                   <a onclick="showAllItems()"><i class="fas fa-shopping-cart fa-fw"></i> Purchase</a>
                        </li>
                    
                </li>
                <li>
                    <a onclick="showAllItems()"><i class="fas fa-rupee-sign fa-fw"></i> Payment</a>
                    
                        </li>
                

                <li>
                   <a onclick="showSalesForm()"><i class="fas fa-box fa-fw"></i> Sales</a>
                </li>

                <li>
<a onclick="showReceiptFormSingleEntry()"><i class="far fa-file-alt fa-fw"></i> Receipt</a>
                </li>
          
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                             <li><a onclick="showItemPromotionTable()">Item Promotion</a></li>
                             <li><a onclick="showGroupPromotionTable()">Group Promotion</a></li>
                             <li><a onclick="showReceiptPromotionTable()">Receipt Promotion</a></li>
                    </ul>
                </li> 
                <li> 
		            <a onclick="showSettings()" style="color: greenyellow;font-family:verdana;font-size:15px;color: greenyellow;";><i class="fas fa-wrench fa-fw"></i> Settings</a>     
                    
                </li> 
    
              </ul>
</nav>