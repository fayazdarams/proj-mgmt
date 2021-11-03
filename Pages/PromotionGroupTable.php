<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b> Group PROMOTION </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showCreatePromotion()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Create new Promotion </button>
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
			</div>

		</div>

		<div tab-index="0" id="allPromotionGroupTableContainer" class="" style="">
		</div>


		<script>
			var PromotionGroupTable = new DataForm("PromotionGroupTable");

			PromotionGroupTable.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			PromotionGroupTable.onRestoreInstanceState = function() {
				this.refresh(function() {
					PromotionGroupTable.table.restoreScroll();
					PromotionGroupTable.table.focus();
				});

			}

			PromotionGroupTable.init = function() {
				this.tabRef = SideBar.createPromotion;
				PromotionGroupTable.table = new Tabulator("#allPromotionGroupTableContainer", {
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

						//{
						//	title: "promoId",
						//	field: "promoId",
						//	sorter: "string",
						//	hozAlign: "left",
						//	},

						{
							title: "Promotion Name",
							field: "description",
							sorter: "string"
						}, //width:890
						{
							title: "Group Name",
							field: "groupName",
							sorter: "string",
							hozAlign: "left"

						},
						{
							title: "Fixed Discount",
							field: "fixedDiscount",
							sorter: "string"
						},
						{
							title: "Percent Discount",
							field: "percentDiscount",
							sorter: "string"
						},
						{
							title: "Valid-From",
							field: "validFrom",
							sorter: "string"
						},
						{
							title: "Valid-To",
							field: "validTo",
							sorter: "string"
						},
						
					]

				});
				this.search.onkeyup = function(e) {
					if (e.which == 13)
						PromotionGroupTable.table.focus();
					else
						PromotionGroupTable.table.setFilter("name", "like", PromotionGroupTable.search.value);
				}
				this.table.setRowSelectListener(function(row) {
					//console.log(row.getData());
					showCreatePromotion(row.getData().promoId);
				});


			};
		
			PromotionGroupTable.refresh = function(callback) {
				PromotionGroupTable.showShortcutBanner();
				this.sendJSON("../functions.php?action=getgrouppromo", {})
				.then(function(response) {
						if (response.status) {
							PromotionGroupTable.table.setData(response.data);
							if (callback)
								callback();
							else
								PromotionGroupTable.focus();
						} else
							/*DAR this error should be dispalyed in a a global message box */
							PromotionGroupTable.showError(response.message);
					}).catch(function(e) {
						console.log(e)
					});
			};

		
		</script>


	</div>
</div>