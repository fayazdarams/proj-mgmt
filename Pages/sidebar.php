<!--Menu-->
<nav id="sidebar">
          
            <ul class="list-unstyled components">
                <li>
                    <a onclick="showDashboard()"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

                <li>   <!--class="active"-->
                    <a href="#homeSubmenuAccount" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-users fa-fw"></i> Account</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuAccount">
                        <li>
                            <a onclick="showAccount()">Add</a>
                        </li>
                        <li>
                            <a href="#">List</a>
                        </li>
                    </ul>
                </li>

              
                </li>
                <li>
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-table fa-fw"></i> Item</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuPurchase" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-shopping-cart fa-fw"></i> Purchase</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPurchase">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="#homeSubmenuPayment" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-rupee-sign fa-fw"></i> Payment</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPayment">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuSales" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-box fa-fw"></i> Sales</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuSales">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="#homeSubmenuReceipt" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Receipt</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuReceipt">
                        <li>
                            <a onclick="showItem()">Add</a>
                        </li>
                        <li>
                            <a onclick="showAllItems()">List</a>
                          </li>
                    </ul>
                </li>
          
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                        <li> <a href="#homeSubmenuAdd" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa  fa-fw"></i>Add</a>
                          <ul class="collapse list-unstyled" id="homeSubmenuAdd">
                             <li><a onclick="showItemPromotion()">Item Promotion</a></li>
                             <li><a onclick="showGroupPromotion()">Group Promotion</a></li>
                             <li><a onclick="showReceiptPromotion()">Receipt Promotion</a></li>
                          </ul>
                        </li> 
                        <li>
                          <a href="#homeSubmenuList" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-fw"></i>List</a>
                          <ul class="collapse list-unstyled" id="homeSubmenuList">
                             <li><a onclick="showItemPromotionTable()">Item Promotion</a></li>
                             <li><a onclick="showAllGroupPromotion()">Group Promotion</a></li>
                             <li><a onclick="showAllReceiptPromotion()">Receipt Promotion</a></lili>
                          </ul>
                        </li>
                    </ul>
                </li> 
              </ul>
</nav>