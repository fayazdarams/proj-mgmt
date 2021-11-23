<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>GROUP PROMOTION </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showPromotionGroup()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Add new group Promotion </button>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="PromotionGroupTable.toggleSearchBy(this,'description')" data-toggle="modal" href="#"><i class="fa fa-percent fa-fw"></i>Promotion Name</a>
						<a class="dropdown-item pl-2" onclick="PromotionGroupTable.toggleSearchBy(this,'groupName')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Group Name</a>
						<a class="dropdown-item pl-2" onclick="PromotionGroupTable.toggleSearchBy(this,'searchValidFrom')" data-toggle="modal" href="#"><i class="fa fa-calendar-alt fa-fw"></i> Valid From</a>
						<a class="dropdown-item pl-2" onclick="PromotionGroupTable.toggleSearchBy(this,'searchValidTo')" data-toggle="modal" href="#"><i class="fa fa-calendar-alt fa-fw"></i> Valid To</a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
			</div>
		</div>
		<div tab-index="0" data-focus="" data-id="allPromotionGroupTableContainer" class="" style="">
		</div>

	</div>
</div>


<script>
	var PromotionGroupTable = new DataForm("PromotionGroupTable");



	PromotionGroupTable.FILTER_MAP = {
		"description": "Search by Promotion Name",
		"groupName": "Search by Group Name",
		"searchValidFrom": "Search by ValidFrom",
		"searchValidTo": "Search by validTo",
	};

	PromotionGroupTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	PromotionGroupTable.onRestoreInstanceState = function() {
		this.refresh(function() {
			PromotionGroupTable.table.restoreScroll();
			PromotionGroupTable.table.focus();
		});

	}

	PromotionGroupTable.toggleSearchBy = function(t, filter) {
		this.FILTER_NAME = filter;
		this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
		this.search.value = "";
		PromotionGroupTable.table.clearFilter();
		this.search.oninput();
	}

	PromotionGroupTable.init = function() {
		this.tabRef = SideBar.promotionGroup;
		PromotionGroupTable.table = new Tabulator(this.allPromotionGroupTableContainer, {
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
			columnDefaults: {
				headerSort: false,
			},
			placeholder: "No Data!..",
			maxHeight: "100%",
			selectable: 1,

			columns: [ //Define Table Columns
				{
					title: "promoId",
					field: "id",
					hozAlign: "left",
					visible: false,

				},
				{
					title: "Promo Name",
					field: "description",
					headerSort: true,
					sorter: "string"
				},
				{
					title: "Group Name",
					field: "groupName",
					headerSort: true,
					sorter: "string",
					hozAlign: "left"

				},
				{
					title: "Percent Discount",
					field: "percentDiscount",
				},
				{
					title: "Fixed Discount",
					field: "fixedDiscount",
				},

				{
					title: "Max Discount",
					field: "maxDiscount",
				},
				{
					title: "Valid-From",
					field: "validFrom",
					headerSort: true,
					sorter: "string",
					formatter: function(cell, formatterParams, onRendered) {
						if (cell.getValue())
							return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
						else
							return "";
					},
				},
				{
					title: "Valid-To",
					field: "validTo",
					headerSort: true,
					sorter: "string",
					formatter: function(cell, formatterParams, onRendered) {
						if (cell.getValue())
							return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
						else
							return "";
					},
				},
			]

		});


		this.search._onselect = function(e) {
			PromotionGroupTable.table.focus();
		}
		this.search.oninput = function() {
			var val = this.value.trim();
			if (val.length > 0)
				PromotionGroupTable.table.setFilter(PromotionGroupTable.FILTER_NAME, "like", val);
			else
				PromotionGroupTable.table.clearFilter();
		}

		this.toggleSearchBy(null, "description"); /// Default Search filter 

		this.table.setRowSelectListener(function(row) {
			showPromotionGroup(row.getData().id);
		});


	};
	PromotionGroupTable.refresh = function(callback) {
		PromotionGroupTable.showShortcutBanner();
		this.sendJSON("../functions.php?action=getgrouppromo", {})
			.then(function(response) {
				if (response.status) {
					var data = response.data;
					data.forEach((r) => {
						r.searchValidFrom = moment(r.validFrom, "YYYY-MM-DD").format("DD-MMM-YYYY");
						r.searchValidTo = moment(r.validTo, "YYYY-MM-DD").format("DD-MMM-YYYY");
					});
					PromotionGroupTable.table.setData(response.data);
					if (callback)
						callback();
					else
						PromotionGroupTable.focus();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});


	};
</script>