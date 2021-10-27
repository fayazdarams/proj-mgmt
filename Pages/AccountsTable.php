<?php
if (!isset($include_all))
	exit();
?>
<div id="AccountsTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ACCOUNTS </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showAccount()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Add new Account </button>
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
			</div>

		</div>

		<div tab-index="0" id="allAccountsTableContainer" class="" style="">
		</div>
		<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
			Indicates a successful action
		</div>


		<script>
			var AccountsTable = new DataForm("AccountsTable");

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
					paginationSize: 10, //allow 7 rows per page of data
					height: 490,
					placeholder: "No Data!..",
					maxHeight: "100%",
					selectable: 1,

					columns: [ //Define Table Columns
						{
							title: "Name",
							field: "name",
							sorter: "string"
						}, //width:890
						{
							title: "Print Name",
							field: "printName",
							sorter: "string",
							hozAlign: "left"
						},
						{
							title: "Alias",
							field: "alias",
							sorter: "string"
						},
						{
							title: "Address",
							field: "address",
							sorter: "string"
						},
						{
							title: "Cell",
							field: "mobile",
							sorter: "string"
						},
						{
							title: "Action",
							field: "id",
							width: 140,
							formatter: function(cell, formatterParams, onRendered) {

								var p = document.createElement("hr");
								return AccountsTable.getActionField(cell, formatterParams, onRendered);
								var str = '<div><span onclick="showAccount(' + cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
								str += '<span onclick="showAccount(' + cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
								str += "</div>";
								return str;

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
				var edit = document.createElement("span");
				var del = document.createElement("span");
				edit.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				var ledger = document.createElement("span");
				ledger.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				edit.setAttribute("title", "View/Edit");
				ledger.setAttribute("title", "Print Account Ledger");
				del.setAttribute("title", "Delete");
				edit.onclick = function() {
					eventStack.saveState();
					showAccount(cell._cell.row.data);
				};
				del.onclick = function() {

					if (confirm("Delete Account?")) {
						AccountsTable.deleteAccount(cell.getRow().getData().id);
						this.innerHTML = '<i class="fa fa-spinner fa-pulse fa-fw"></i>';
					}
				};
				ledger.onclick = function() {
					var rowData = cell.getRow().getData();
<<<<<<< HEAD
					AccountsTable.sendJSON("../functions.php?action=getaccountledger&id=" + rowData.id, {})
=======
					AccountsTable.sendJSON("../functions.php?action=accountledger&accountId=" + rowData.id)
>>>>>>> 96480156a2939806f7617f81179446f104f6bad9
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
				del.setAttribute("class", "text-danger pl-3");
				edit.innerHTML = '<i class="fa fa-edit fa-fw"></i>';
				del.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
				ledger.innerHTML = '<i class="fa fa-print fa-fw"></i>';
				div.appendChild(edit);
				div.appendChild(ledger);
				div.appendChild(del);
				return div;
			};
			AccountsTable.refresh = function(callback) {
				AccountsTable.showShortcutBanner();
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
			AccountsTable.deleteAccount = function(id) {

				this.sendJSON("../functions.php?action=deleteaccount&id=" + id, {})
					.then(function(response) {
						if (response.status) {
							AccountsTable.table.deleteRow(id);
							AccountsTable.showSuccess(response.message);
						} else
							AccountsTable.showError(response.message);
					});

			};
		</script>


	</div>
</div>