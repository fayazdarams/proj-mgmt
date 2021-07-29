<!--Menu-->
<nav id="sidebar">
          
            <ul class="list-unstyled components">
                <li>
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

               <li>
                   <a onclick="showAccountsTable()"><i class="fas fa-users"></i> Account</a>
</li>
                <li>
                    <a onclick="showAllItems()"><i class="fas fa-table"></i> Items</a>
                </li>

                <li>
                   <a onclick="showAllItems()"><i class="fas fa-shopping-cart"></i> Purchase</a>
                        </li>
                    
                </li>
                <li>
                    <a onclick="showAllItems()"><i class="fas fa-rupee-sign"></i> Payment</a>
                    
                        </li>
                

                <li>
                   <a onclick="showAllItems()"><i class="fas fa-box"></i> Sales</a>
                </li>

                <li>
<a onclick="showAllItems()"><i class='far fa-file-alt'></i> Receipt</a>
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