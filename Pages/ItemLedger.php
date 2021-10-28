<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemLedger" class="container shadow card  py-1 my-2">
	<div class="row my-0" style="">
		<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ITEM LEDGER </b> </div>
	</div>

	<div id="tabulator-controls" class="table-controls  hidden-xs">
		<div class="input-group input-group mb-0">
			<div class="input-group-prepend">
				<span class="input-group-text"><i class="fa fa-table fa-fw"></i></span>
			</div>
			<div style="display:inline-block; width:250px; position:relative;">
				<input data-id="itemName" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getitemlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="Search Item">
			</div>
			<button data-id="print" type="button" class="fw btn btn-sm btn-success ml-3"><i class="fa fa-print faw"></i>&nbsp;Print</button>

		</div>
	</div>
	<div id="ItemLedgerContainer" class="" style="">
	</div>
	<div class="row">
		<div class="col-8"></div>
		<div data-id="total" class="col-4"></div>

	</div>



<!--
	<script>
		var ItemLedger = new DataForm("ItemLedger");


		ItemLedger.onSaveInstanceState = function() {
			this.table.saveScroll();
		}

		ItemLedger.onRestoreInstanceState = function() {
			this.refresh(function() {
				ItemLedger.table.restoreScroll();
				ItemLedger.table.focus();
			});
			// this.table.setVerticalScroll(Number(this.vs));
		}

		ItemLedger.onP = function() {
			this.print.click();
		}

		ItemLedger.init = function() {
			this.tabRef = SideBar.itemLedger;
			this.print.onclick = function(e) {
				if (ItemLedger.itemName.selectedAutocompleteData)
					showItemLedgerPrintPage(this.printData);
			};

			this.itemName._onselect = function(p) {
				ItemLedger.refresh(function() {
					ItemLedger.table.focus();
				});
			};
			ItemLedger.table = new Tabulator("#ItemLedgerContainer", {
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
				columns: [ //Define Table Columns
					{
						title: "Date",
						field: "date",
						sorter: "string",
						headerSort: true
					}, //width:890
					{
						title: "Type",
						field: "type",
						sorter: "string"
					},
					{
						title: "Vch No.",
						field: "vchrNo",
						sorter: "string"
					}, //width:890
					{
						title: "Party",
						field: "party",
						sorter: "string",
						headerSort: true
					}, //width:890
					{
						title: "Quantity In",
						field: "quantityIn",
						sorter: "string",
						bottomCalc: "sum"
					},
					{
						title: "Quantity Out",
						field: "quantityOut",
						sorter: "string",
						bottomCalc: "sum"
					},

				]

			});


			this.table.setRowSelectListener(function(row) {
				var rowData = row.getData();
				var type = rowData.type.toLowerCase();
				if (type == "sale")
					showSalesForm(rowData.vchrNo);
				else if (type == "purchase")
					showPurchaseForm(rowData.vchrNo);
				else if (type == "opening quantity") { // account
					showItem(ItemLedger.itemName.selectedAutocompleteData.id);
				}

			});

		};

		ItemLedger.refresh = function(callback) {
			ItemLedger.table.clearData();
			// ItemLedger.itemName.selectedAutocompleteData=null;
			// ItemLedger.itemName.value="";
			ItemLedger.total.innerHTML = "";
			// this.table.s
			var item = this.itemName.selectedAutocompleteData;
			if (item)
				ItemLedger.queryServer("../functions.php?action=itemledger&itemId=" + item.id)
				.then(function(response) {
					response = JSON.parse(response);
					var newObj = {};
					Object.assign(newObj, response);
					ItemLedger.print.printData = response;
					response = newObj;
					var item = response.item[0];
					var qIn = 0,
						qOut = 0;
					var ledger = [];
					ledger.insert(0, {
						type: "Opening Quantity",
						quantityIn: item.openingStockQuantity,
						quantityOut: ""
					});
					response.itemLedger.forEach(function(row) {
						ledger.push(Object.assign({}, row));
					});
					ledger.forEach(function(row) {
						qIn += Number(row.quantityIn);
						qOut += Number(row.quantityOut);
					});
					ItemLedger.total.innerHTML = "<b>Available Quantity:&nbsp;&nbsp; " + (qIn - qOut) + "</b>";
					ItemLedger.table.setData(ledger);
					if (callback)
						callback();
				});


		};
	</script>

	--> 
</div>



<script>
		var ItemLedger = new DataForm("ItemLedger");


		ItemLedger.onSaveInstanceState = function() {
			this.table.saveScroll();
		}

		ItemLedger.onRestoreInstanceState = function() {
			this.refresh(function() {
				ItemLedger.table.restoreScroll();
				ItemLedger.table.focus();
			});
			// this.table.setVerticalScroll(Number(this.vs));
		}

		ItemLedger.onP = function() {
			this.print.click();
		}

		ItemLedger.init = function() {
			this.tabRef = SideBar.itemLedger;
			this.print.onclick = function(e) {
				if (ItemLedger.itemName.selectedAutocompleteData && this.printData)
					showItemLedgerPrintPage(this.printData);
			};

			this.itemName._onselect = function(p) {
				ItemLedger.refresh(function() {
					ItemLedger.table.focus();
				});
			};
			ItemLedger.table = new Tabulator("#ItemLedgerContainer", {
				layout: "fitColumns", //fit columns to width of table
				paginationSize: 14, //allow 7 rows per page of data
				height: 480,
				placeholder: "No Data!..",
				headerSort: false,
				selectable: 1,
				columns: [ //Define Table Columns
					{
						title: "Date",
						field: "date",
						sorter: "string",
						headerSort: true
					}, //width:890
					{
						title: "Type",
						field: "type",
						sorter: "string"
					},
					{
						title: "Vch No.",
						field: "vchrNo",
						sorter: "string"
					}, //width:890
					{
						title: "Party",
						field: "party",
						sorter: "string",
						headerSort: true
					}, //width:890
					{
						title: "Quantity In",
						field: "quantityIn",
						sorter: "string",
						bottomCalc: "sum"
					},
					{
						title: "Quantity Out",
						field: "quantityOut",
						sorter: "string",
						bottomCalc: "sum"
					},

				]

			});


			this.table.setRowSelectListener(function(row) {
				var rowData = row.getData();
				var type = rowData.type.toLowerCase();
				if (type == "sale")
					showSalesForm(rowData.vchrNo);
				else if (type == "purchase")
					showPurchaseForm(rowData.vchrNo);
				else if (type == "opening quantity") { // account
					showItem(ItemLedger.itemName.selectedAutocompleteData.id);
				}

			});

		};

		ItemLedger.refresh = function(callback) {
			this.table.clearData();
			// ItemLedger.itemName.selectedAutocompleteData=null;
			// ItemLedger.itemName.value="";
			ItemLedger.total.innerHTML = "";
			// this.table.s
			var item = this.itemName.selectedAutocompleteData;
			if (item)
				this.sendJSON("../functions.php?action=getitemledger&id=" + item.id, {})
				.then(function(response) {
					if (response.status) {
						console.log(response);
						//response = JSON.parse(response);
						var newObj = {};
						Object.assign(newObj, response);
						ItemLedger.print.printData = response;
						response = newObj;
						var item = response.itemDetails[0];
						var qIn = 0,
							qOut = 0;
						var ledger = [];
						ledger.insert(0, {
							type: "Opening Quantity",
							quantityIn: item.openingStockQuantity,
							quantityOut: ""
						});
						response.itemLedger.forEach(function(row) {
							ledger.push(Object.assign({}, row));
						});
						ledger.forEach(function(row) {
							qIn += Number(row.quantityIn);
							qOut += Number(row.quantityOut);
						});
						ItemLedger.total.innerHTML = "<b>Available Quantity:&nbsp;&nbsp; " + (qIn - qOut) + "</b>";
						ItemLedger.table.setData(ledger);
						if (callback)
							callback();
					} else {
						/*DAR this error should be dispalyed in a a global message box */
						ItemLedger.showError(response.message);

					}
				}).catch(function(e) {
					alert(e)
				});

		};
	</script>