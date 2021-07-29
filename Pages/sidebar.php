<!--Menu-->
<nav id="sidebar">
          
            <ul class="list-unstyled components">
                <li>
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

               <li>
                   <a onclick="showAccountsTable()">Account</a>
</li>
                <li>
                    <a onclick="showAllItems()">Items</a>
                </li>

                <li>
                   <a onclick="showAllItems()">Purchase</a>
                        </li>
                    
                </li>
                <li>
                    <a onclick="showAllItems()">Payment</a>
                    
                        </li>
                

                <li>
                   <a onclick="showSalesForm()">Sales</a>
                </li>

                <li>
<a onclick="showAllItems()">Receipt</a>
                </li>
          
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                             <li><a onclick="showItemPromotionTable()">Item Promotion</a></li>
                             <li><a onclick="showGroupPromotionTable()">Group Promotion</a></li>
                             <li><a onclick="showReceiptPromotionTable()">Receipt Promotion</a></li>
                    </ul>
                </li> 
              </ul>
</nav>