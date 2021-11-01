<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupItemsTableTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>Group list </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showPromotionGroupItems()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Create New Group </button>
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
			</div>

		</div>

		<div tab-index="0" id="allPromotionGroupItemsTableContainer" class="" style="">
		</div>
	</div>
</div>


<script>
	var PromotionGroupItemsTable = new DataForm("PromotionGroupItemsTableTable");

	PromotionGroupItemsTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	PromotionGroupItemsTable.onRestoreInstanceState = function() {
		this.refresh(function() {
			PromotionGroupItemsTable.table.restoreScroll();
			PromotionGroupItemsTable.table.focus();
		});

	}

	PromotionGroupItemsTable.init = function() {
		this.tabRef = SideBar.createGroup;
		this.table = new Tabulator("#allPromotionGroupItemsTableContainer", {
			//ajaxURL:"../functions.php?action=getallitems",
			//  layout:"fitData", //fit columns to width of table (optional)
			layout: "fitColumns", //fit columns to width of table
			//responsiveLayout:"hide",  //hide columns that dont fit on the table
			// tooltips:true,            //show tool tips on cells
			//  addRowPos:"top",          //when adding a new row, add it to the top of the table
			// history:true,             //allow undo and redo actions on the table
			// pagination:"local",       //paginate the data
			paginationSize: 10, //allow 7 rows per page of data
			height: 490,
			placeholder: "No Data!..",
			maxHeight: "100%",
			dataTree: true,
			dataTreeStartExpanded: true,
			selectable: 1,

			columns: [ //Define Table Columns

				{
					title: "Group Name",
					field: "groupName",
					sorter: "string",
					hozAlign: "left"

				},
				{
					title: "Item Name",
					field: "itemName",
					sorter: "string",
					hozAlign: "left"

				},
				{
					title: "Threshhold Quantity",
					field: "threshQuantity",
					sorter: "string"
				},
				{
					title: "Valid-From",
					field: "validFromDMY",
					sorter: "string"
				},
				{
					title: "Valid-To",
					field: "validToDMY",
					sorter: "string"
				},


			]

		});
		this.search.onkeyup = function(e) {
			if (e.which == 13)
				PromotionGroupItemsTable.table.focus();
			else
				PromotionGroupItemsTable.table.setFilter("name", "like", PromotionGroupItemsTable.search.value);
		}
		this.table.setRowSelectListener(function(row) {
			showPromotionGroupItems(row.getData().id);
		});


	};

	PromotionGroupItemsTable.refresh = function(callback) {
		PromotionGroupItemsTable.showShortcutBanner();
		PromotionGroupItemsTable.sendJSON("../functions.php?action=getgroupitemslist", {})
			.then(function(response) {
				if (response.status) {
					var groups = [];
					var data;
					var id = null;
					for (var i = 0; i < response.data.length; i++) {
						var data = response.data[i];
						if (data.id != id) {
							id = data.id;
							var p = Object.clone(data);
							p._children = [];
							p.itemName = "";
							p.threshQuantity = "";
							p.validFromDMY = "";
							p.validToDMY = "";
							groups.push(p);
						}
						data.groupName = "";
						groups[groups.length - 1]._children.push(data);

					}

					PromotionGroupItemsTable.table.setData(groups);
					if (callback)
						callback();
					else
						PromotionGroupItemsTable.focus();
				} else
					PromotionGroupItemsTable.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}
</script>