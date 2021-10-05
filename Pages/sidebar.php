<?php
    if(!isset($include_all))
      exit();
?>
<!--Menu-->
<nav onclick="sidebar.style.marginLeft='';" id="sidebar" style="height:100%">
          
            <ul class="list-unstyled components">
                <li data-id="dashBoard" class="active">
                    <a href="#"><i class="fa fa-home fa-fw"></i> Dashboard</a>
                </li>

               <li style="display:none;" data-id="account">
                   <a href="#" ><i class="fas fa-users fa-fw"></i> Account</a>
                </li>
                <li style="display:none;" data-id="items">
                    <a href="#"><i class="fas fa-table fa-fw"></i> Items</a>
                </li>
                <li style="display:none;" data-id="sales" >
                   <a href="#"><i class="fas fa-box fa-fw"></i> Sales</a>
                </li>   
                <li style="display:none;" data-id="purchase">
                   <a href="#"><i class="fas fa-shopping-cart fa-fw"></i> Purchase</a>
                </li>
                    
                </li>
                <li style="display:none;" data-id="payment" >
                    <a href="#"><i class="fas fa-rupee-sign fa-fw"></i> Payment</a>
                </li>
                <li style="display:none;" data-id="receipt" >
                    <a href="#"><i class="far fa-file-alt fa-fw"></i> Receipt</a>
                </li>
                <li>
                <a  data-id="reports" href="#homeSubmenuReports" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-file" aria-hidden="true"></i> Reports </a>
                    <ul class="collapse list-unstyled" id="homeSubmenuReports">
                             <li style="display:none;" data-id="accountLedger" ><a href="#"><i class="fas fa-circle fa-fw"></i> Account Ledger</a></li>
                             <li style="display:none;" data-id="itemLedger"><a href="#"><i class="fas fa-circle fa-fw"></i> Item Ledger</a></li>
                             <li style="display:none;" data-id="transactions"><a href="#"><i class="fas fa-circle fa-fw"></i> Transactions</a></li>
                    </ul>
                </li> 
               <!--
                <li>
                    <a href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promotions</a>
                    <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
                             <li><a onclick="showItemPromotionTable()"><i class="fas fa-chevron-right"></i> Item Promotion</a></li>
                             <li><a onclick="showGroupPromotionTable()"><i class="fas fa-chevron-right"></i> Group Promotion</a></li>
                             <li><a onclick="showReceiptPromotionTable()"><i class="fas fa-chevron-right"></i> Receipt Promotion</a></li>
                    </ul>
                </li> 
                -->
                <li  data-id="settings" onmousedown="showSettings()"> 
		            <a href="#" style=" text-shadow:0px 0px 1px blue;"><i class="fas fa-cog fa-fw"></i> Settings</a>     
                    
                </li> 
                   
                
              </ul>
              <a onclick="logout()" class="btn btn-info m-2" style="diplay:block; width:80%;">
          <span class="glyphicon glyphicon-log-out"><i class="fas fa-sign-out-alt"></i></span> Log out</a>

  <script>
   var SideBar=new DataForm("sidebar");
   SideBar.init=function(){
        this.dashBoard.onmousedown=function(e){
            if(this._isEnabled())
                showDashboard();
        }
        this.account.onmousedown=function(e){
            if(this._isEnabled())
                showAccountsTable();
        }
        this.items.onmousedown=function(e){
            if(this._isEnabled())
             showAllItems();
        }
        this.sales.onmousedown=function(e){
            if(this._isEnabled())
              showSalesTable();
        }
        this.purchase.onmousedown=function(e){
            if(this._isEnabled())
             showPurchaseTable();
        }
        this.payment.onmousedown=function(e){
            if(this._isEnabled())
            showPaymentSingleEntryTable();
        }
        this.receipt.onmousedown=function(e){
            if(this._isEnabled())
            showReceiptSingleEntryTable();
        }
        this.accountLedger.onmousedown=function(e){
            if(this._isEnabled())
            showAccountLedger();
        }
        this.itemLedger.onmousedown=function(e){
            if(this._isEnabled())
            showItemLedger();
        }
        this.transactions.onmousedown=function(e){
            if(this._isEnabled())
            showTransactions();
        }

           
            AccountsTable?this.account._show():this.account._hide();
            ItemsTable?this.items._show():this.items._hide();
            SalesTable?this.sales._show():this.sales._hide();
            PurchaseTable?this.purchase._show():this.purchase._hide();
            PaymentSingleEntryTable?this.payment._show():this.payment._hide();
            ReceiptSingleEntryTable?this.receipt._show():this.receipt._hide();
            AccountLedger?this.accountLedger._show():this.accountLedger._hide();
            ItemLedger?this.itemLedger._show():this.itemLedger._hide();
            Transactions?this.transactions._show():this.transactions._hide();
            if(AccountLedger || ItemLedger || Transactions)
                this.reports._show();
             else
             this.reports._hide();  
   }
   SideBar.selectTab=function(tab){
       
         if(tab instanceof Node)
            {   
                this.clearTabs();
                tab.classList.add("active")
            }
            else
            console.warn("SideBar - Invalid parameter type passed to the function");
    }
   SideBar.clearTabs=function(){
       this.children.forEach(function(t){
          if(t.classList.contains("active"))
            t.classList.remove("active");
          // t.removeAttribute("class");

       });
   } 
   SideBar.NavigateRight=function(){
    mainWrapper.appendChild(SideBar.getRoot());
   }
   SideBar.NavigateLeft=function(){
    mainWrapper.appendChild(mainContainer);
   }


  </script>        
</nav>