<?php
if (!isset($include_all))
	exit();
?>


<div id="AccountsTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1 form-border">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ACCOUNTS </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showAccount()" data-id="vbvbvb" type="button"
					class="btn btn-success mr-3"> Add new Account </button>
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;"
					type="text" class="form-control" placeholder="Search by Account Name">
			</div>

		</div>

		<div tab-index="0" id="allAccountsTableContainer" class="" style="">
		</div>
	</div>
</div>

<script>
var AccountsTable = new DataForm("AccountsTable");

AccountsTable.onL = function() {
	var pdata = null;
	if (this.table.getSelectedRows().length > 0)
		pdata = this.table.getSelectedRows()[0].getData();
	showAccountLedger(pdata);
}

AccountsTable.onSaveInstanceState = function() {
	this.table.saveScroll();
}

AccountsTable.onRestoreInstanceState = function() {
	this.refresh(function() {
		AccountsTable.table.restoreScroll();
		AccountsTable.table.focus();
	});

}

AccountsTable.init = function() {
	this.tabRef = SideBar.account;
	AccountsTable.table = new Tabulator("#allAccountsTableContainer", {
		layout: "fitColumns", //fit columns to width of table
		columnDefaults: {
			headerSort: false,
		},
		paginationSize: 10, //allow 7 rows per page of data
		height: 490,
		placeholder: "No Data!..",
		maxHeight: "100%",
		selectable: 1,
		rowFormatter: function(row) {
			if (!(row._row.data))
				return;

			var rowData = row.getData();
			var element = row.getElement();

			if (rowData.accountBalance >= 0)
				element.style.color = "black";
			else
				element.style.color = "green";
		},

		columns: [ //Define Table Columns
			{
				title: "Name",
				field: "name",
				headerSort: true,
				sorter: "string"
			}, //width:890
			{
				title: "Print Name",
				field: "printName",
				headerSort: true,
				sorter: "string",
				hozAlign: "left"
			},
			{
				title: "Account Balance",
				field: "accountBalance",
				headerSort: true,
				hozAlign: "right",
				formatter: function(cell, formatterParams, onRendered) {
					if (cell.getValue() > 0)
						return Math.abs(cell.getValue()) + " (Dr)";
					else if (cell.getValue() < 0)
						return Math.abs(cell.getValue()) + " (Cr)";
					else
						return "";
				}
			},

			{
				title: "Address",
				field: "address",
				headerSort: true,
				sorter: "string"
			},
			{
				title: "Cell",
				field: "mobile",
				headerSort: true,
				sorter: "string"
			},
			{
				title: "Action",
				field: "id",
				width: 60,
				formatter: function(cell, formatterParams, onRendered) {
					return AccountsTable.getActionField(cell, formatterParams, onRendered);
				}
			}

		]

	});
	this.search.onkeyup = function(e) {
		if (e.which == 13)
			AccountsTable.table.focus();
		else
			AccountsTable.table.setFilter("name", "like", e.target.value);
	}
	this.table.setRowSelectListener(function(row) {
		showAccount(row.getData().id);
	});


};
AccountsTable.getActionField = function(cell, formatterParams, onRendered) {
	var div = document.createElement("div");
	var ledger = document.createElement("span");
	ledger.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");

	ledger.setAttribute("title", "Print Account Ledger");
	ledger.onclick = function() {
		var rowData = cell.getRow().getData();
		AccountsTable.sendJSON("../functions.php?action=getaccountledger&id=" + rowData.id, {})
			.then(function(response) {
				if (response.status)
					showAccountLedgerPrintPage(response);
				else
					/*DAR this error should be dispalyed in a a global message box */
					AccountsTable.showError(response.message);

			}).catch(function(e) {
				console.log(e);
			});
	};
	ledger.innerHTML = '<i class="fa fa-print fa-fw"></i>';
	div.appendChild(ledger);
	return div;
};
AccountsTable.refresh = function(callback) {
	AccountsTable.showShortcutBanner();
	this.showShortcutBanner({
		"Alt + L": "Account Legder"
	});
	this.sendJSON("../functions.php?action=getaccountdetails", {})
		.then(function(response) {
			if (response.status) {
				AccountsTable.table.setData(response.accountDetails);
				if (callback)
					callback();
				else
					AccountsTable.focus();
			} else
				/*DAR this error should be dispalyed in a a global message box */
				AccountsTable.showError(response.message);
		}).catch(function(e) {
			alert(e)
		});

};
</script>