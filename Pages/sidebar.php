<?php
if (!isset($include_all))
	exit();
?>
<!--Menu-->
<nav onclick="sidebar.style.marginLeft='';" id="sidebar" style="height:100%">

	<ul data-id="menuContainer" class="list-unstyled components">
		<li data-id="dashBoard" class="active">
			<div class="item"><i class="icon fa fa-home fa-fw"></i> Dashboard</div>
			<!--
			<ul class="content"> 
				  <li> <div class="item">Item 1</div> </li>
				  <li><div class="item">Item 2</div>  </li>
				  <li> 
					    <div class="item">Item 3  </div>
					    <div class="content">  <div class="item">SubItem 1</div></div>
				  
				</li>
			</ul>
			-->
		</li>

		<li style="display:none;" data-id="account">
			<div class="item"><i class="icon fas fa-users fa-fw"></i> Account</div>
		</li>
		<li style="display:none;" data-id="items">
			<div class="item"><i class="icon fas fa-table fa-fw"></i> Items</div>
		</li>
		<li style="display:none;" data-id="sales">
			<div class="item"><i class="icon fas fa-box fa-fw"></i> Sales</div>
		</li>
		<li style="display:none;" data-id="purchase">
			<div class="item"><i class="icon fas fa-shopping-cart fa-fw"></i> Purchase</div>
		</li>

		</li>
		<li style="display:none;" data-id="payment">
			<div class="item"><i class="icon fas fa-rupee-sign fa-fw"></i> Payment</div>
		</li>
		<li style="display:none;" data-id="receipt">
			<div class="item"><i class="icon fas fa-file-alt fa-fw"></i> Receipt</div>
		</li>
		<li data-id="reports">
			<div class="item"><i class="icon fas fa-file fa-fw"></i> Reports <i class="arrow fa fa-chevron-right"></i></div>
			<ul class="content">

				<li style="" data-id="Account">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Account <i class="arrow fa fa-chevron-right"></i></div>
					<ul class="content">
						<li style="display:none;" data-id="accountLedger">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Ledger</div>
						</li>
						<li data-id="topAccounts">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Top Accounts</div>
						</li>
						<li data-id="accountTrend">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Account graph</div>
						</li>

					</ul>
				</li>


				<li style="" data-id="Item">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Item <i class="arrow fa fa-chevron-right"></i></div>
					<ul class="content">
						<li data-id="itemLedger">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Ledger</div>
						</li>
						<li data-id="topItems">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Top Items</div>
						</li>
						<!-- <li data-id="itemTrend">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Item graph</div>
						</li>
						-->
					</ul>
				</li>



				<li style="display:none;" data-id="FootFall">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> FootFall <i class="arrow fa fa-chevron-right"></i></div>
					<ul class="content">
						<li data-id="FootFallDaily">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Daily</div>
						</li>
						<li data-id="FootFallMonthly">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Monthly</div>
						</li>
					</ul>
				</li>

				<li data-id="ItemsTrans">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i>Item Trans</div>
				</li>

				<li style="display:none;" data-id="transactions">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Transactions</div>
				</li>


			</ul>
		</li>

		<li>
			<div data-id="promotions" class="item"><i class="icon fa fa-receipt fa-fw"></i> Promos <i class="arrow fa fa-chevron-right"></i></div>
			<ul class="content">
				<li style="display:none;" data-id="promotionItem">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Item Promo</div>
				</li>
				<li style="display:none;" data-id="groupPromotion">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Group Promo <i class="arrow fa fa-chevron-right"></i></div>
					<ul class="content">
						<li data-id="promotionGroupItems">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Group</div>
						</li>
						<li data-id="promotionGroup">
							<div class="item"><i class="icon fas fa-circle fa-fw"></i> Promo</div>
						</li>
					</ul>
				</li>
				<li style="display:none;" data-id="promotionReceipt">
					<div class="item"><i class="icon fas fa-circle fa-fw"></i> Receipt Promo</div>
				</li>
			</ul>


		</li>
		<!--  <li>
				<div data-id="promotions" href="#homeSubmenuPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-receipt fa-fw"></i> Promos</div>
			     <ul class="collapse list-unstyled" id="homeSubmenuPromotions">
					<li data-id="promotionItem"><div onclick="showPromotionItemTable()"><i class="fas fa-circle fa-fw"></i> Item Prom</div></li>
					<li data-id="groupPromotion"><div  href="#homeSubmenuGrouPromotions" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fas fa-circle fa-fw"></i> Group Promo</div>
				
						<ul  class="_____collapse list-unstyled" id="_____homeSubmenuGrouPromotions">
						   <li data-id="promotionGroupItems"><div onclick="showPromotionGroupItemsTable()"><i class="fa fa-chevron-right" aria-hidden="true"></i> Group</div></li>
							<li data-id="promotionGroup"><div onclick="showPromotionGroupTable()"><i class="fa fa-chevron-right" aria-hidden="true"></i>Promo</div></li>
						</ul>
						
				    </li>
					<li data-id="promotionReceipt"><div onclick="showPromotionReceiptTable()"><i class="fas fa-circle fa-fw"></i> Receipt Promo</div></li>
				</ul>

			
                </li> 
-->

		<li data-id="settings">
			<div class="item" style=" text-shadow:0px 0px 1px blue;"><i class="fas fa-cog fa-fw"></i> Settings</div>

		</li>


	</ul>
	<div onclick="logout()" class="btn btn-info m-2" style="display:block; width:80%;">
		<span class="glyphicon glyphicon-log-out"><i class="fas fa-sign-out-alt"></i></span> Log out
	</div>

	<script>
		var SideBar = new DataForm("sidebar");

		SideBar.init = function() {

			this.dashBoard.onmousedown = function(e) {
				if (this._isEnabled())
					showDashboard();
			}
			this.account.onmousedown = function(e) {
				if (this._isEnabled())
					showAccountsTable();
			}
			this.items.onmousedown = function(e) {
				if (this._isEnabled())
					showItemsTable();
			}
			this.sales.onmousedown = function(e) {
				if (this._isEnabled())
					showSalesTable();
			}
			this.purchase.onmousedown = function(e) {
				if (this._isEnabled())
					showPurchaseTable();
			}
			this.payment.onmousedown = function(e) {
				if (this._isEnabled())
					showPaymentTable();
			}
			this.receipt.onmousedown = function(e) {
				if (this._isEnabled())
					showReceiptTable();
			}
			this.accountLedger.onmousedown = function(e) {
				if (this._isEnabled())
					showAccountLedger();
			}
			this.itemLedger.onmousedown = function(e) {
				if (this._isEnabled())
					showItemLedger();
			}

			this.topItems.onmousedown = function(e) {
				if (this._isEnabled())
					showTopItems();
			}

		/*	this.itemTrend.onmousedown = function(e) {
				if (this._isEnabled())
					showItemTrend();
			}
        */

			this.topAccounts.onmousedown = function(e) {
				if (this._isEnabled())
					showTopAccounts();
			}

			this.accountTrend.onmousedown = function(e) {
				if (this._isEnabled())
					showAccountTrend();
			}
		


			this.ItemsTrans.onmousedown = function(e) {
				if (this._isEnabled())
					showItemsTrans();
			}


			this.transactions.onmousedown = function(e) {
				if (this._isEnabled())
					showTransactions();
			}

			this.FootFallDaily.onmousedown = function(e) {
				if (this._isEnabled())
					showFootFallDaily();
			}

			this.FootFallMonthly.onmousedown = function(e) {
				if (this._isEnabled())
					showFootFallMonthly();
			}

			///Promos
			this.promotionItem.onmousedown = function() {
				if (this._isEnabled())
					showPromotionItemTable();
			}
			this.promotionGroupItems.onmousedown = function() {
				if (this._isEnabled())
					showPromotionGroupItemsTable();
			}
			this.promotionGroup.onmousedown = function() {
				if (this._isEnabled())
					showPromotionGroupTable();
			}
			this.promotionReceipt.onmousedown = function() {
				if (this._isEnabled())
					showPromotionReceiptTable();
			}

			//Settings 
			this.settings.onmousedown = function() {
				if (this._isEnabled())
					showSettings();
			}
			AccountsTable ? this.account._show() : this.account._hide();
			ItemsTable ? this.items._show() : this.items._hide();
			SalesTable ? this.sales._show() : this.sales._hide();
			PurchaseTable ? this.purchase._show() : this.purchase._hide();
			PaymentTable ? this.payment._show() : this.payment._hide();
			ReceiptTable ? this.receipt._show() : this.receipt._hide();
			AccountLedger ? this.accountLedger._show() : this.accountLedger._hide();
			ItemLedger ? this.itemLedger._show() : this.itemLedger._hide();
			Transactions ? this.transactions._show() : this.transactions._hide();
			FootFallDaily ? this.FootFall._show() : this.FootFall._hide();
			PromotionItemTable ? this.promotionItem._show() : this.promotionItem._hide();
			PromotionGroupItemsTable ? this.groupPromotion._show() : this.groupPromotion._hide();
			PromotionReceiptTable ? this.promotionReceipt._show() : this.promotionReceipt._hide();
			if (AccountLedger || ItemLedger || Transactions || FootFallDaily)
				this.reports._show();
			else
				this.reports._hide();

			if (PromotionItemTable || PromotionGroupItemsTable || PromotionReceiptTable)
				this.promotions._show();
			else
				this.promotions._hide();

		}

		SideBar.selectTab = function(tab) {
			if (tab instanceof Node) {
				this.clearTabs();
				tab.classList.add("active")
			} else
				console.warn("SideBar - Invalid parameter type passed to the function");
		}
		SideBar.clearTabs = function() {
			this.children.forEach(function(t) {
				if (t.classList.contains("active"))
					t.classList.remove("active");
				// t.removeAttribute("class");

			});
		}
		SideBar.NavigateRight = function() {
			var root = this.getRoot();
			root.classList.remove("left");
			root.classList.add("right");
			$("#sidebar ul li .item .fa-chevron-right").each((i, e) => {
				e.classList.replace("fa-chevron-right", "fa-chevron-left");
			})
			mainWrapper.appendChild(SideBar.getRoot());
		}
		SideBar.NavigateLeft = function() {
			var root = this.getRoot();
			root.classList.remove("right");
			root.classList.add("left");
			$("#sidebar ul li .item .fa-chevron-left").each((i, e) => {
				e.classList.replace("fa-chevron-left", "fa-chevron-right");
			})
			mainWrapper.appendChild(mainContainer);
		}
	</script>
</nav>