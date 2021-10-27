<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemsTable" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ITEMS </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">

			<div class="input-group input-group mb-1">
				<button onclick="eventStack.saveState(),showItem()" type="button" class="btn btn-success mr-3">Add new Item</button>

				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
			</div>

		</div>

		<div id="allItemsTableContainer" tab-index="0" class="" style="">
		</div>
		<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
			Indicates a successful action
		</div>

		<script>
			var ItemsTable = new DataForm("ItemsTable");


			ItemsTable.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			ItemsTable.onRestoreInstanceState = function() {
				this.refresh(function() {
					ItemsTable.table.restoreScroll();
					ItemsTable.table.focus();
				});
			}

			ItemsTable.init = function() {
				this.tabRef = SideBar.items;
				ItemsTable.table = new Tabulator("#allItemsTableContainer", {
					layout: "fitColumns", //fit columns to width of table
					paginationSize: 10, //allow 7 rows per page of data
					height: 490,
					placeholder: "No Data!..",
					selectable: 1,

					columns: [ //Define Table Columns
						{
							title: "Product Name",
							field: "name",
							sorter: "string"
						}, //width:890
						{
							title: "Alias",
							field: "alias",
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
							formatter: function(cell, formatterParams, onRendered) {

								var p = document.createElement("hr");
								return ItemsTable.getActionField(cell, formatterParams, onRendered);
								// var str='<div><span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
								//  str+='<span onclick="showItem('+ cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
								//  str+="</div>";
								//  return str;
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
				var edit = document.createElement("span");
				var del = document.createElement("span");
				edit.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				edit.setAttribute("title", "View/Edit");
				del.setAttribute("title", "Delete");
				edit.onclick = function() {

					eventStack.saveState();
					showItem(cell._cell.row.data);
				};
				del.onclick = function() {

					if (confirm("Delete item?")) {
						ItemsTable.deleteItem(cell.getRow().getData().id);
						this.innerHTML = '<i class="fa fa-spinner fa-pulse fa-fw"></i>';
					}
				};
				del.setAttribute("class", "text-danger pl-3");
				edit.innerHTML = '<i class="fa fa-edit fa-fw"></i>';
				del.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
				div.appendChild(edit);
				div.appendChild(del);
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


	</div>
</div>