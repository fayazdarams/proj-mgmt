<?php
if (!isset($include_all))
	exit();
?>
<div id="AccountLedger" class="container shadow card  pb-1 pt-1 my-2">
	<div class="row mb-0 mt-0" style="">
		<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ACCOUNT LEDGER </b> </div>
	</div>

	<div id="tabulator-controls mb-0" class="table-controls  hidden-xs">
		<div class="input-group input-group mb-0">
			<div class="input-group-prepend">
				<span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
			</div>
			<div style="display:inline-block; width:250px; position:relative;">
				<input data-focus="" data-id="partyName" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getaccountlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="Search Party">
			</div>
			<button data-id="print" type="button" class="fw btn btn-sm btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>

		</div>

	</div>

	<div tab-index="0" data-id="tableContainer" id="AccountLedgerContainer" class="" style="">
	</div>
	<div class="row">
		<div class="col-8"></div>
		<div data-id="total" class="col-4"></div>

	</div>



<!--
	<script>
		var AccountLedger = new DataForm("AccountLedger");

		AccountLedger.onSaveInstanceState = function() {
			this.table.saveScroll();

		}

		AccountLedger.onRestoreInstanceState = function() {
			this.table.redraw(true);
			if (this.partyName.selectedAutocompleteData) {
				this.showLedgerOf(this.partyName.selectedAutocompleteData, function() {
					AccountLedger.table.restoreScroll();
				})
			}

		}

		AccountLedger.onP = function() {
			this.print.click();
		};

		AccountLedger.showLedgerOf = function(party, callback) {
			if (party && party.id != undefined && party.id >= 0) {
				AccountLedger.partyName.selectedAutocompleteData = party;
				AccountLedger.partyName.value = party.name;
				AccountsTable.queryServer("../functions.php?action=accountledger&accountId=" + party.id)
					.then(function(response) {
						response = JSON.parse(response);
						AccountLedger.print.printData = response;
						response = AccountLedgerPrintPage.modify(response);
						AccountLedger.table.setData(response.data);
						AccountLedger.total.innerHTML = "<b>" + response.metadata.balanceText + "&nbsp;&nbsp; " + response.metadata.balance + "</b>";
						AccountLedger.table.focus();
						if (callback) {
							callback();
						}
					});
			}
		}

		AccountLedger.init = function() {
			this.tabRef = SideBar.accountLedger;
			this.print.onclick = function(e) {
				if (AccountLedger.partyName.selectedAutocompleteData)
					showAccountLedgerPrintPage(this.printData);
			};

			this.partyName._onselect = function(p) {
				AccountLedger.showLedgerOf(p);

			};
			AccountLedger.table = new Tabulator("#AccountLedgerContainer", {
				//ajaxURL:"../functions.php?action=getallitems",
				// height:120, // set height of table to enable virtual DOM
				// data:tabledata, //load initial data into table
				//  layout:"fitData", //fit columns to width of table (optional)
				layout: "fitColumns", //fit columns to width of table
				//responsiveLayout:"hide",  //hide columns that dont fit on the table
				// tooltips:true,            //show tool tips on cells
				//  addRowPos:"top",          //when adding a new row, add it to the top of the table
				// history:true,             //allow undo and redo actions on the table
				// pagination:"local",       //paginate the data
				paginationSize: 14, //allow 7 rows per page of data
				height: 480,
				placeholder: "No Data!..",
				headerSort: false,
				selectable: 1,
				//  keybindings:false, //disable all key bindings
				rowClick: function(e, row) {
					//e - the click event object
					//row - row component
					row.getTable().deselectRow();
					row.select();
					// row.toggleSelect(); //toggle row selected state on row click

				},
				columns: [ //Define Table Columns
					{
						title: "Date",
						field: "date",
						sorter: "date",
						headerSort: true
					}, //width:890
					{
						title: "type",
						field: "type",
						sorter: "string",
						hozAlign: "left"
					},
					{
						title: "Vch No.",
						field: "vchrNo",
						sorter: "string"
					}, //width:890
					{
						title: "Particulars",
						field: "particulars",
						sorter: "string"
					}, //width:890
					{
						title: "Narration",
						field: "narration",
						sorter: "string"
					},
					{
						title: "Debit",
						field: "debit",
						sorter: "string",
						bottomCalc: "sum",
						bottomCalcParams: {
							precision: 2
						}
					}, // #ffebeb
					{
						title: "Credit",
						field: "credit",
						sorter: "string",
						bottomCalc: "sum",
						bottomCalcParams: {
							precision: 2
						}
					},
					{
						title: "Balance",
						field: "balance"
					}


				]

			});

			//  AccountLedger.table.element._table= AccountLedger.table;


			AccountLedger.table.setRowSelectListener(function(row) {
				var rowData = row.getData();
				var type = rowData.type.toLowerCase();
				if (type == "sale")
					showSalesForm(rowData.vchrNo);
				else if (type == "purc")
					showPurchaseForm(rowData.vchrNo);
				else if (type == "rcpt")
					showReceiptSingleEntryForm(rowData.vchrNo);
				else if (type == "pymt")
					showPaymentSingleEntryForm(rowData.vchrNo);
				else if (type == "op") { // account
					showAccount(AccountLedger.partyName.selectedAutocompleteData.id);
				}


				// console.log(row.getData());
			});


		};


		AccountLedger.refresh = function() {
			AccountLedger.table.clearData();
			AccountLedger.partyName.selectedAutocompleteData = null;
			AccountLedger.partyName.value = "";
			AccountLedger.total.innerHTML = "";
			this.focus();
			// this.table.s

			return;

		};
	</script>
	-->

</div>


<script>
		var AccountLedger = new DataForm("AccountLedger");

		AccountLedger.onSaveInstanceState = function() {
			this.table.saveScroll();

		}

		AccountLedger.onRestoreInstanceState = function() {
			this.table.redraw(true);
			if (this.partyName.selectedAutocompleteData) {
				this.showLedgerOf(this.partyName.selectedAutocompleteData, function() {
					AccountLedger.table.restoreScroll();
				})
			}

		}

		AccountLedger.onP = function() {
			this.print.click();
		};

		AccountLedger.showLedgerOf = function(party, callback) {
			if (party && party.id != undefined && party.id >= 0) {
				AccountLedger.partyName.selectedAutocompleteData = party;
				AccountLedger.partyName.value = party.name;

				this.sendJSON("../functions.php?action=getaccountledger&id=" + party.id, {})
					.then(function(response) {
						if (response.status) {
							console.log(response);
							AccountLedger.print.printData = response;
							response = AccountLedgerPrintPage.modify(response);
							AccountLedger.table.setData(response.data);
							AccountLedger.total.innerHTML = "<b>" + response.metadata.balanceText + "&nbsp;&nbsp; " + response.metadata.balance + "</b>";
							AccountLedger.table.focus();
							if (callback) {
								callback();
							}
						} else
							/*DAR this error should be dispalyed in a a global message box */
							AccountsLedger.showError(response.message);

					}).catch(function(e) {
						console.log(e);
					});
			}
		}

		AccountLedger.init = function() {
			this.tabRef = SideBar.accountLedger;
			this.print.onclick = function(e) {
				if (AccountLedger.partyName.selectedAutocompleteData)
					showAccountLedgerPrintPage(this.printData);
			};

			this.partyName._onselect = function(p) {
				AccountLedger.showLedgerOf(p);

			};
			AccountLedger.table = new Tabulator("#AccountLedgerContainer", {
				layout: "fitColumns", //fit columns to width of table
				paginationSize: 14, //allow 7 rows per page of data
				height: 480,
				placeholder: "No Data!..",
				headerSort: false,
				selectable: 1,
				//  keybindings:false, //disable all key bindings
				rowClick: function(e, row) {
					//e - the click event object
					//row - row component
					row.getTable().deselectRow();
					row.select();
					// row.toggleSelect(); //toggle row selected state on row click

				},
				columns: [ //Define Table Columns
					{
						title: "Date",
						field: "date",
						sorter: "date",
						headerSort: true
					}, //width:890
					{
						title: "type",
						field: "type",
						sorter: "string",
						hozAlign: "left"
					},
					{
						title: "Vch No.",
						field: "vchrNo",
						sorter: "string"
					}, //width:890
					{
						title: "Particulars",
						field: "particulars",
						sorter: "string"
					}, //width:890
					{
						title: "Narration",
						field: "narration",
						sorter: "string"
					},
					{
						title: "Debit",
						field: "debit",
						sorter: "string",
						bottomCalc: "sum",
						bottomCalcParams: {
							precision: 2
						}
					}, // #ffebeb
					{
						title: "Credit",
						field: "credit",
						sorter: "string",
						bottomCalc: "sum",
						bottomCalcParams: {
							precision: 2
						}
					},
					{
						title: "Balance",
						field: "balance"
					}


				]

			});

			//  AccountLedger.table.element._table= AccountLedger.table;


			AccountLedger.table.setRowSelectListener(function(row) {
				var rowData = row.getData();
				var type = rowData.type.toLowerCase();
				if (type == "sale")
					showSalesForm(rowData.vchrNo);
				else if (type == "purc")
					showPurchaseForm(rowData.vchrNo);
				else if (type == "rcpt")
					showReceiptSingleEntryForm(rowData.vchrNo);
				else if (type == "pymt")
					showPaymentSingleEntryForm(rowData.vchrNo);
				else if (type == "op") { // account
					showAccount(AccountLedger.partyName.selectedAutocompleteData.id);
				}



			});


		};

		AccountLedger.refresh = function() {
			AccountLedger.table.clearData();
			AccountLedger.partyName.selectedAutocompleteData = null;
			AccountLedger.partyName.value = "";
			AccountLedger.total.innerHTML = "";
			this.focus();
			// this.table.s

			return;

		};
	</script>