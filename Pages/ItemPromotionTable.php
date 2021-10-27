<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemPromotionTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ITEM PROMOTION </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showItemPromotion()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Add new Item Promotion </button>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="ItemPromotionTable.toggleSearchBy(this,'description')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Promotion Name</a>
						<a class="dropdown-item pl-2" onclick="ItemPromotionTable.toggleSearchBy(this,'itemName')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Item Name</a>
						<a class="dropdown-item pl-2" onclick="ItemPromotionTable.toggleSearchBy(this,'validFromDMY')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Valid From</a>
						<a class="dropdown-item pl-2" onclick="ItemPromotionTable.toggleSearchBy(this,'validToDMY')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Valid To</a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
			</div>
		</div>
		<div tab-index="0" id="allItemPromotionTableContainer" class="" style="">
		</div>
		<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
			Indicates a successful action
		</div>


		<script>
			var ItemPromotionTable = new DataForm("ItemPromotionTable");



			ItemPromotionTable.FILTER_MAP = {
				"description": "Search By Promotion Name",
				"itemName": "Search By Item Name",
				"validFromDMY": "Search By ValidFrom",
				"validToDMY": "Search By validTo",
			};

			ItemPromotionTable.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			ItemPromotionTable.onRestoreInstanceState = function() {
				this.refresh(function() {
					ItemPromotionTable.table.restoreScroll();
					ItemPromotionTable.table.focus();
				});

			}

			ItemPromotionTable.toggleSearchBy = function(t, filter) {
				this.FILTER_NAME = filter;
				this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
				this.search.value = "";
				ItemPromotionTable.table.clearFilter();
				this.search.oninput();
			}

			ItemPromotionTable.init = function() {
				this.tabRef = SideBar.itemPromotion;
				ItemPromotionTable.table = new Tabulator("#allItemPromotionTableContainer", {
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
					selectable: 1,

					columns: [ //Define Table Columns

						{
							title: "promoId",
							field: "id",
							hozAlign: "left",
							visible: false,
							headerSort: false
						},
						{
							title: "Promotion Name",
							field: "description",
							sorter: "string"
						},
						{
							title: "Item Name",
							field: "itemName",
							sorter: "string",
							hozAlign: "left"

						},
						{
							title: "Threshold",
							field: "threshQuantity",
							headerSort: false
						},
						{
							title: "Fixed Discount",
							field: "fixedDiscount",
							headerSort: false
						},
						{
							title: "Percent Discount",
							field: "percentDiscount",
							headerSort: false
						},
						{
							title: "Max Discount",
							field: "maxDiscount",
							headerSort: false
						},
						{
							title: "Valid-From",
							field: "validFromDMY",
							sorter: "date"
						},
						{
							title: "Valid-To",
							field: "validToDMY",
							sorter: "date"
						},

					]

				});


				this.search._onselect = function(e) {
					ItemPromotionTable.table.focus();
				}
				this.search.oninput = function() {
					var val = this.value.trim();
					if (val.length > 0)
						ItemPromotionTable.table.setFilter(ItemPromotionTable.FILTER_NAME, "like", val);
					else
						ItemPromotionTable.table.clearFilter();
				}

				this.toggleSearchBy(null, "description"); /// Default Search filter 

				this.table.setRowSelectListener(function(row) {
					showItemPromotion(row.getData().id);
				});


			};
			ItemPromotionTable.refresh = function(callback) {
				ItemPromotionTable.showShortcutBanner();
				this.sendJSON("../functions.php?action=getitempromotions", {})
					.then(function(response) {
						if (response.status) {
							ItemPromotionTable.table.setData(response.data);
							if (callback)
								callback();
							else
								ItemPromotionTable.focus();
						} else
							/*DAR this error should be dispalyed in a a global message box */
							ItemPromotionTable.showError(response.message);
					}).catch(function(e) {
						console.log(e)
					});


			};

			
		</script>


	</div>
</div>