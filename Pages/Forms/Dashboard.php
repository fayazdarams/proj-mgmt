<?php
if (!isset($include_all))
	exit();
?>

<div id="dashboard" class="card border-0" style="height:100%;">
	<div class="container card border-0 px-3 pb-3" style="height:100%;">

		<div class="global-title">
			<div class="text-center"><b>DASHBOARD</b></div>
		</div>

		<div class="row m-0 my-3">
			<div class="col-md-4">
				<!-- Total Sales Count and amount-->
				<div class="card h-60 py-2 m-3 dashboard-items" onclick=showChangeRequestFormsTable();>
					<div class="card-body">
						<h5 class="card-title">RFCS</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="rfcCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
						</div>
					</div>
				</div>

			</div>
			<div class="col-md-4">
				<!-- Total Purchase Count and amount-->
				<div class="card h-60 py-2 m-3 dashboard-items">
					<div class="card-body">
						<h5 class="card-title">Issues</h5>
						<div class="row no-gutters align-items-center">
							<div class="col mr-0">
								<div data-id="issueCount" class="h6 mb-0 font-weight-bold text-gray-800"><i class="fa fa-spinner fa-pulse"></i></div>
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

			.dashboard-items:hover {
				background-color: rgb(12, 12, 235);
				border-radius: 15px;
				border-color: #5985ff;
				border-left: 6px solid #5985ff;
				cursor: pointer;
				color: #000000;
				box-shadow: 0px 0px 1px blue;
				background-image: linear-gradient(-130deg, rgb(233, 20, 20), #edeff8);
			}
		</style>
	</div>
</div>

<script>
	var Dashboard = new DataForm("dashboard");
	Dashboard.init = function() {
		this.tabRef = SideBar.dashBoard;
	};
	Dashboard.onRestoreInstanceState = function() {
		this.refresh();
		//this.showShortcutBanner();
	}

	Dashboard.clear = function() {
		this.rfcCount.innerHTML = "--";
		this.issueCount.innerHTML = "--";
	}
	Dashboard.refresh = function() {
		this.clear();
		this.showShortcutBanner();
		this.sendJSON("../functions.php?action=dashboardinfo", {})
			.then(function(response) {
				if (response.rfcs.status)
					Dashboard.rfcCount.innerHTML = response.rfcs.data[0].rfcCount;
				else
					Dashboard.rfcCount.innerHTML = response.rfcs.message;
				if (response.issues.status)
					Dashboard.issueCount.innerHTML = response.issues.data[0].issueCount;
				else
					Dashboard.issueCount.innerHTML = response.issues.message;

			}).catch(function(e) {
				console.log(e)
			});
	}
</script>