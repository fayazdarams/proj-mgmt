<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemsTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ITEMS </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">

			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick="eventStack.saveState(),showItem()" type="button" class="btn btn-success mr-3">Add new Item</button>

				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Product Name">
			</div>

		</div>

		<div data-id="tableContainer" tab-index="0" class="" style="">
		</div>
	</div>
</div>


<script>
	var ItemsTable = new DataForm("ItemsTable");


	ItemsTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	ItemsTable.onRestoreInstanceState = function() {
		//console.log("in",this.table.initialized);
		this.refresh(function() {
			ItemsTable.table.restoreScroll();
			ItemsTable.table.focus();
		});
	}

	ItemsTable.init = function() {
		this.tabRef = SideBar.items;
		ItemsTable.table = new Tabulator(this.tableContainer, {
			layout: "fitColumns", //fit columns to width of table
			columnDefaults:{
				headerSort: false,
   			 },
			paginationSize: 10, //allow 7 rows per page of data
			height: 490,
			placeholder: "No Data!..",
			selectable: 1,

			columns: [ //Define Table Columns
				{
					title: "Product Name",
					field: "name",
					headerSort: true,
					sorter: "string"
				}, //width:890
				{
					title: "Alias",
					field: "alias",
					headerSort: true,
					sorter: "string",
					hozAlign: "left"
				},
				{
					title: "Opening Stock Quantity",
					field: "openingStockQuantity",
					sorter: "string"
				},
				{
					title: "Unit",
					field: "unitId",
					sorter: "string",
					formatter: function(cell, formatterParams, onRendered) {

						var unit = cell._cell.row.data.unitId;
						if (unit == 1)
							unit = "PCs";
						else if (unit == 2)
							unit = "KGs";
						else if (unit == 3)
							unit = "Strips";
						else if (unit == 4)
							unit = "Dozens";
						else if (unit == 5)
							unit = "Ltr";
						return '<span>' + unit + '</span>';
					}
				},
				{
					title: "Action",
					field: "id",
					width: 60,
					formatter: function(cell, formatterParams, onRendered) {
						return ItemsTable.getActionField(cell, formatterParams, onRendered);
					}
				}

			]

		});
		this.search.onkeyup = function(e) {
			if (e.which == 13)
				ItemsTable.table.focus();
			else
				ItemsTable.table.setFilter("name", "like", ItemsTable.search.value);
		}
		this.table.setRowSelectListener(function(row) {
			// showItem(row.getData().id);
			showItem(row.getData());
		});
	};
	ItemsTable.getActionField = function(cell, formatterParams, onRendered) {
		var div = document.createElement("div");
		var ledger = document.createElement("span");
		ledger.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
		
		ledger.setAttribute("title", "Print Account Ledger");
		ledger.onclick = function() {
			var rowData = cell.getRow().getData();
			ItemsTable.sendJSON("../functions.php?action=getitemledger&id=" + rowData.id, {})
				.then(function(response) {
					if (response.status)
						showItemLedgerPrintPage(response);
					else
						/*DAR this error should be dispalyed in a a global message box */
						ItemsTable.showError(response.message);

				}).catch(function(e) {
					console.log(e);
				});
		};
		ledger.innerHTML = '<i class="fa fa-print fa-fw"></i>';
		div.appendChild(ledger);
		return div;
	};
	ItemsTable.refresh = function(callback) {
		ItemsTable.showShortcutBanner();

		this.sendJSON("../functions.php?action=getitemdetails", {})
			.then(function(response) {
				if (response.status) {
					ItemsTable.table.setData(response.itemDetails);
					if (callback)
						callback();
					else
						ItemsTable.focus();
				} else
					/*DAR this error should be dispalyed in a a global message box */
					ItemsTable.showError(response.message);
			}).catch(function(e) {
				alert(e)
			});
	};
	ItemsTable.deleteItem = function(id) {
		console.log("id=", id);
		this.sendJSON("../functions.php?action=deleteitem&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					ItemsTable.table.deleteRow(id);
					ItemsTable.showSuccess(response.message);
				} else
					ItemsTable.showError(response.message);
			});

	};
</script>