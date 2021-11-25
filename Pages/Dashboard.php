<!-- 

<div class="strip ml-2">
		<div class="tag ml-6 text-primary" style="font-size:large"><i class="fa fw fa-store-alt"></i> <span data-id="storeName"><?= htmlspecialchars($authData["storeName"]); ?><span> </div>
		<div class="content" style="width:300px;">    </div>
		</div>
-->
<?php
if (!isset($include_all))
	exit();
?>
<div id="dashboard" class="card" style="height:100%;background-color:initial">

	<div class="container shadow card pb-4 my-4 px-0" style="border-color:#766dff; background-image:url('/busy/images/my-little-plaid.png');">
		<div class=" mb-1 global-title">
			<div class=" text-center  text-primary" style="flex-grow:1;font-size:1.2em; "> <b>DASHBOARD</b> </div>
		</div>

		<div class="strip ml-2">
			<div class="tag ml-6 text-primary" style="font-size:large"><i class="fa fw fa-store-alt"></i> <span data-id="storeName"><?= htmlspecialchars($authData["storeName"]); ?><span> </div>
			<div class="content" style="width:300px;"> </div>
		</div>

		<div class="row m-0 my-3">
			<div class="col-md-4">
				<!-- Total Sales Count and amount-->
				<div class="card border-left-danger h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Sales</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="salesCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
							<div data-id="salesAmount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
						</div>
					</div>
				</div>

			</div>
			<div class="col-md-4">
				<!-- Total Purchase Count and amount-->
				<div class="card border-left-danger h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Purchase</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="purchaseCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
							<div data-id="purchaseAmount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
						</div>
					</div>
				</div>

			</div>

			<div class="col-md-4">
				<!-- Total Products Count -->
				<div class="card border-left-danger h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Products</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="productsCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
						</div>
					</div>
				</div>
			</div>


		</div>



		<div class="row m-0">
			<div class="col-md-4">
				<!-- Total Receipts Count and amount-->
				<div class="card border-left-danger  h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Receipts<span style="float:right" data-id="receiptCount"></span></h5>
						<table width="100%" border="0">
							<tr>
								<td>Cash:</td>
								<td data-id="receiptCashCount" align="right">--</td>
								<td data-id="receiptCash" align="right">--</td>
							</tr>
							<tr>
								<td>Bank:</td>
								<td data-id="receiptBankCount" align="right">--</td>
								<td data-id="receiptBank" align="right">--</td>
							</tr>
							<tr>
								<td>Cheque:</td>
								<td data-id="receiptChequeCount" align="right">--</td>
								<td data-id="receiptCheque" align="right">--</td>
							</tr>

							<tr>
								<td>Waived Off:</td>
								<td data-id="receiptWaivedCount" align="right">--</td>
								<td data-id="receiptWaived" align="right">--</td>
							</tr>

							<tr>
								<td data-id="receiptErrorMessage" style="transform: rotate(-45deg); opacity:0.9;font-weight:800; display:flex; justify-content: center;  align-items: center;  font-size:0.8em; position:relative; padding:auto; width:100%; height:100%; margin:auto;"></td>
							</tr>

						</table>
					</div>
				</div>
			</div>

			<div class="col-md-4">
				<!-- Total Payments Count and amount-->
				<div class="card border-left-danger  h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Payments<span style="float:right" data-id="paymentCount"></span></h5>
						<table width="100%" border="0">
							<tr>
								<td>Cash:</td>
								<td data-id="paymentCashCount" align="right">--</td>
								<td data-id="paymentCash" align="right">--</td>
							</tr>
							<tr>
								<td>Bank:</td>
								<td data-id="paymentBankCount" align="right">--</td>
								<td data-id="paymentBank" align="right">--</td>
							</tr>
							<tr>
								<td>Cheque:</td>
								<td data-id="paymentChequeCount" align="right">--</td>
								<td data-id="paymentCheque" align="right">--</td>
							</tr>
							<tr>
								<td>Waived Off:</td>
								<td data-id="paymentWaivedCount" align="right">--</td>
								<td data-id="paymentWaived" align="right">--</td>
							</tr>

							<tr>
								<td data-id="paymentErrorMessage" style="transform: rotate(-45deg); opacity:0.9;font-weight:800; display:flex; justify-content: center;  align-items: center;  font-size:0.8em; position:relative; padding:auto; width:100%; height:100%; margin:auto;"></td>
							</tr>
						</table>
					</div>
				</div>
			</div>

			<div class="col-md-4 my-3">
				<!-- Total Account Count -->
				<div class="card border-left-danger h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Accounts</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="accountsCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
		<style type="text/css">
			.dashboard-items {
				background-color: #ddddff;
				border-radius: 15px;
				border-color: #5985ff;
				border-left: 6px solid #5985ff;
				color: #000000;
				box-shadow: 0px 0px 1px blue;
				background-image: linear-gradient(-130deg, #ffffff, #edeff8);

			}
		</style>
	</div>
</div>

<script>
	var Dashboard = new DataForm("dashboard");
	Dashboard.init = function() {
		this.tabRef = SideBar.dashBoard;
		this.showShortcutBanner();
	};
	Dashboard.onRestoreInstanceState = function() {
		this.refresh();
		// this.showShortcutBanner();
	}

	Dashboard.clear = function() {
		this.salesCount.innerHTML = "--";
		this.salesAmount.innerHTML = "--";
		this.purchaseCount.innerHTML = "--";
		this.purchaseAmount.innerHTML = "--";
		this.productsCount.innerHTML = "--";
		this.accountsCount.innerHTML = "--";
		this.receiptCount.innerHTML = "--";
		this.receiptCash.innerHTML = "--";
		this.receiptCashCount.innerHTML = "--";
		this.receiptCheque.innerHTML = "--";
		this.receiptChequeCount.innerHTML = "--";
		this.receiptBank.innerHTML = "--";
		this.receiptBankCount.innerHTML = "--";
		this.receiptWaived.innerHTML = "--";
		this.receiptWaivedCount.innerHTML = "--";
		this.paymentCount.innerHTML = "--";
		this.paymentCash.innerHTML = "--";
		this.paymentCashCount.innerHTML = "--";
		this.paymentCheque.innerHTML = "--";
		this.paymentChequeCount.innerHTML = "--";
		this.paymentBank.innerHTML = "--";
		this.paymentBankCount.innerHTML = "--";
		this.paymentWaived.innerHTML = "--";
		this.paymentWaivedCount.innerHTML = "--";


	}
	Dashboard.refresh = function() {
		this.clear();
		this.showShortcutBanner();
		this.productsCount.innerHTML = '<i class="fa fa-spinner fa-pulse"></i>';
		this.sendJSON("../functions.php?action=dashboardinfo", {})
			.then(function(response) {
				if (response.accounts.status)
					Dashboard.accountsCount.innerHTML = response.accounts.data[0].accountCount;
				else
					Dashboard.accountsCount.innerHTML = response.accounts.message;
				if (response.products.status)
					Dashboard.productsCount.innerHTML = response.products.data[0].productCount;
				else
					Dashboard.productsCount.innerHTML = response.products.message;

				if (response.sales.status) {
					Dashboard.salesCount.innerHTML = response.sales.data[0].salesCount;
					Dashboard.salesAmount.innerHTML = "(₹)" + response.sales.data[0].salesAmount;
				} else
					Dashboard.salesCount.innerHTML = response.sales.message;

				if (response.purchase.status) {
					Dashboard.purchaseCount.innerHTML = response.purchase.data[0].purchaseCount;
					Dashboard.purchaseAmount.innerHTML = "(₹)" + response.purchase.data[0].purchaseAmount;
				} else
					Dashboard.purchaseCount.innerHTML = response.purchase.message;

				if (response.receipts.status) {
					var count = 0;
					var $str = "";
					data = response.receipts.data;
					data.forEach(function(row) {
						if (row.mode1 == "Cash") {
							Dashboard.receiptCashCount.innerHTML = "(" + row.count + ")";
							Dashboard.receiptCash.innerHTML = row.amount;
						} else if (row.mode1 == "Bank") {
							Dashboard.receiptBankCount.innerHTML = "(" + row.count + ")";
							Dashboard.receiptBank.innerHTML = row.amount;
						} else if (row.mode1 == "Cheque") {
							Dashboard.receiptChequeCount.innerHTML = "(" + row.count + ")";
							Dashboard.receiptCheque.innerHTML = row.amount;
						} else if (row.mode1 == "Waived Off") {
							Dashboard.receiptWaivedCount.innerHTML = "(" + row.count + ")";
							Dashboard.receiptWaived.innerHTML = row.amount;
						}
						count = count + Number(row.count);
					});
					Dashboard.receiptCount.innerHTML = count;
				} else
					Dashboard.receiptErrorMessage.innerHTML = response.receipts.message;

				if (response.payments.status) {
					var count = 0;
					var $str = "";
					data = response.payments.data;
					data.forEach(function(row) {
						if (row.mode1 == "Cash") {
							Dashboard.paymentCashCount.innerHTML = "(" + row.count + ")";
							Dashboard.paymentCash.innerHTML = row.amount;
						} else if (row.mode1 == "Bank") {
							Dashboard.paymentBankCount.innerHTML = "(" + row.count + ")";
							Dashboard.paymentBank.innerHTML = row.amount;
						} else if (row.mode1 == "Cheque") {
							Dashboard.paymentChequeCount.innerHTML = "(" + row.count + ")";
							Dashboard.paymentCheque.innerHTML = row.amount;
						} else if (row.mode1 == "Waived Off") {
							Dashboard.paymentWaivedCount.innerHTML = "(" + row.count + ")";
							Dashboard.paymentWaived.innerHTML = row.amount;
						}

						count = count + Number(row.count);
					});
					Dashboard.paymentCount.innerHTML = count;
				} else
					Dashboard.paymentErrorMessage.innerHTML = response.payments.message;
			}).catch(function(e) {
				console.log(e)
			});
	}

	
</script>