<div id="Transactions" class="container shadow card  pb-1 pt-1 my-2 ">
	<div class="row mb-1" style="">
		<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>TRANSACTIONS</b> </div>
	</div>
	<div id="tabulator-controls" class="table-controls  hidden-xs">
		<div class="input-group btn-group-sm input-group-sm mb-0">
			<div class="input-group-prepend ml-1">
				<span class="input-group-text">From</span>
			</div>
			<input data-focus="" data-first-focus="" class="form-control " style="" type="date" data-id="fromDate" value=<?php echo date('Y-m-d'); ?>>

			<div class="input-group-prepend ml-2">
				<span class="input-group-text">To</span>
			</div>
			<input data-focus="" class="form-control" style="" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>
			<div class="input-group-prepend ml-2">
				<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
			</div>
			<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by name">

		</div>

	</div>

	<div id="allTransactionsContainer" data-focus="" tab-index="0" class="" style="">
	</div>

  <!--
	<script>
		var Transactions = new DataForm("Transactions");


		Transactions.onSaveInstanceState = function() {
			this.table.saveScroll();
		}

		Transactions.onRestoreInstanceState = function() {
			this.refresh(function() {
				Transactions.table.restoreScroll();
				Transactions.table.focus();
			});
			// this.table.setVerticalScroll(Number(this.vs));
		}

		Transactions.init = function() {
			this.tabRef = SideBar.transactions;
			Transactions.table = new Tabulator("#allTransactionsContainer", {
				//ajaxURL:"../functions.php?action=getallitems",
				// height:120, // set height of table to enable virtual DOM
				// data:tabledata, //load initial data into table
				//layout:"fitData", //fit columns to width of table (optional)
				layout: "fitColumns", //fit columns to width of table
				//responsiveLayout:"hide",  //hide columns that dont fit on the table
				// tooltips:true,            //show tool tips on cells
				//  addRowPos:"top",          //when adding a new row, add it to the top of the table
				//  autoColumns:true,
				placeholder: "No Data....",
				//  pagination:"local",       //paginate the data
				paginationSize: 14, //allow 7 rows per page of data
				height: 490,
				dataTree: true,
				dataTreeStartExpanded: true,
				selectable: 1,
				//dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
				dataTreeChildIndent: 75, //indent child rows by 15 px
				//  rowClick:function(e,row){ row.treeToggle();}, 
				columns: [ //Define Table Columns
					{
						title: "Acc </br> Id",
						field: "id",
						headerSort: false,
						width: 80,
						sorter: "string",
						visible: false
					},
					{
						title: "Name",
						field: "name",
						width: 250,
						sorter: "string"
					},
					{
						title: "Date",
						field: "date",
						width: 150,
						sorter: "date",
						hozAlign: "left"
					},
					{
						title: "Type",
						field: "type",
						width: 100
					},
					{
						title: "vchrNo",
						field: "vchrNo",
						headerSort: false,
						hozAlign: "left",
						width: 80,
						sorter: "string"
					},
					{
						title: "Amount",
						field: "amount",
						headerSort: false,
						width: 100,
						formatter: "money",
						hozAlign: "right",
						formatterParams: {
							decimal: ".",
							thousand: ","
						},
					},
					{
						title: "Narration",
						field: "narration",
						headerSort: false
					}

				]

			});
			this.search._onselect = function(e) {
				Transactions.table.focus();
			}
			this.search.oninput = function() {
				Transactions.table.setFilter("name", "like", this.value);
			}
			this.toDate._onselect = function() {
				Transactions.refresh(function() {})
			};
			this.fromDate._onselect = function() {
				Transactions.refresh(function() {})
			};
			this.table.setRowSelectListener(function(row) {
				var rowData = row.getData();
				var type = rowData.type.toLowerCase();
				if (type == "sale")
					showSalesForm(rowData.vchrNo);
				else if (type == "purchase")
					showPurchaseForm(rowData.vchrNo);
				else if (type == "receipt")
					showReceiptSingleEntryForm(rowData.vchrNo);
				else if (type == "payment")
					showPaymentSingleEntryForm(rowData.vchrNo);
				else if (type == "op") { // account  unused
					showAccount(AccountLedger.partyName.selectedAutocompleteData.id);
				}
			//	console.log(rowData);
			});
		};

		Transactions.refresh = function(callback) {
			var from = Transactions.fromDate.value;
			var to = Transactions.toDate.value;
			this.queryServer("../functions.php?action=transactionslist&from=" + from + "&to=" + to)
				.then(
					function(response) {
						// console.log(response);
						var data = JSON.parse(response);
						Transactions.table.setData(data)
							.then(function(e) {
								if (callback)
									callback();
								else
									Transactions.focus();
							});

					}
				);

		};
	</script>
	--> 
</div>

<script>
		var Transactions = new DataForm("Transactions");


		Transactions.onSaveInstanceState = function() {
			this.table.saveScroll();
		}

		Transactions.onRestoreInstanceState = function() {
			this.refresh(function() {
				Transactions.table.restoreScroll();
				Transactions.table.focus();
			});
			// this.table.setVerticalScroll(Number(this.vs));
		}

		Transactions.init = function() {
			this.tabRef = SideBar.transactions;
			Transactions.table = new Tabulator("#allTransactionsContainer", {
				layout: "fitColumns", //fit columns to width of table
				placeholder: "No Data....",
				//  pagination:"local",       //paginate the data
				paginationSize: 14, //allow 7 rows per page of data
				height: 490,
				dataTree: true,
				dataTreeStartExpanded: true,
				selectable: 1,
				//dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
				dataTreeChildIndent: 75, //indent child rows by 15 px
				//  rowClick:function(e,row){ row.treeToggle();}, 
				columns: [ //Define Table Columns
					{
						title: "Acc </br> Id",
						field: "id",
						headerSort: false,
						width: 80,
						sorter: "string",
						visible: false
					},
					{
						title: "Name",
						field: "name",
						width: 250,
						sorter: "string"
					},
					{
						title: "Date",
						field: "date",
						width: 150,
						sorter: "date",
						hozAlign: "left"
					},
					{
						title: "Type",
						field: "type",
						width: 100
					},
					{
						title: "vchrNo",
						field: "vchrNo",
						headerSort: false,
						hozAlign: "left",
						width: 80,
						sorter: "string"
					},
					{
						title: "Amount",
						field: "amount",
						headerSort: false,
						width: 100,
						formatter: "money",
						hozAlign: "right",
						formatterParams: {
							decimal: ".",
							thousand: ","
						},
					},
					{
						title: "Narration",
						field: "narration",
						headerSort: false
					}

				]

			});
			this.search._onselect = function(e) {
				Transactions.table.focus();
			}
			this.search.oninput = function() {
				Transactions.table.setFilter("name", "like", this.value);
			}
			this.toDate._onselect = function() {
				Transactions.refresh(function() {})
			};
			this.fromDate._onselect = function() {
				Transactions.refresh(function() {})
			};
			this.table.setRowSelectListener(function(row) {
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

		Transactions.refresh = function(callback) {
			var from = Transactions.fromDate.value;
			var to = Transactions.toDate.value;

			this.sendJSON("../functions.php?action=gettransactionslist&from=" + from + "&to=" + to, {})
				.then(function(response) {
					if (response.status) {
						Transactions.table.setData(response.data)
							.then(function(e) {
								if (callback)
									callback();
								else
									Transactions.focus();
							});

					}
				}).catch(function(e) {
					console.log(e)
				});

		};
	</script>