<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupItemsTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>GROUP ITEMS </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showPromotionGroupItems()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Add new group </button>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="PromotionGroupItemsTable.toggleSearchBy(this,'searchGroupName')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Group Name</a>
						<a class="dropdown-item pl-2" onclick="PromotionGroupItemsTable.toggleSearchBy(this,'searchItemName')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Item Name </a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
			</div>
		</div>
		<div tab-index="0" data-focus="" data-id="allPromotionGroupItemsTableContainer" class="" style="">
		</div>
	</div>
</div>


<script>
	var PromotionGroupItemsTable = new DataForm("PromotionGroupItemsTable");

	PromotionGroupItemsTable.FILTER_MAP = {
		"searchGroupName": "Search by Group Name",
		"searchItemName": "Search by Item Name",
	};
    PromotionGroupItemsTable.customFilter=function(data, filterParams){
	   var filterName=filterParams.filterName;
	   var value=filterParams.value;
	   if(data[filterName]){
		   var found=false;
		    var keys=data[filterName];
			  if(!Array.isArray(keys))
			    keys=[keys];
			 for(var i=0;i<keys.length;i++)
		      if(keys[i].toString().toLowerCase().indexOf(value.toString().trim().toLowerCase())>=0){
				  found=true;
				  break;
			  }
		     return found;
	   }
   		   return true;
	}
	PromotionGroupItemsTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	PromotionGroupItemsTable.onRestoreInstanceState = function() {
		this.refresh(function() {
			PromotionGroupItemsTable.table.restoreScroll();
			PromotionGroupItemsTable.table.focus();
		});

	}

	PromotionGroupItemsTable.toggleSearchBy = function(t, filter) {
		this.FILTER_NAME = filter;
		this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
		this.search.value = "";
		PromotionGroupItemsTable.table.clearFilter();
		this.search.oninput();
		this.search.focus();
	}

	PromotionGroupItemsTable.init = function() {
		this.tabRef = SideBar.promotionGroupItems;
		PromotionGroupItemsTable.table = new Tabulator(this.allPromotionGroupItemsTableContainer, {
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
			dataTree: true,
			dataTreeStartExpanded: true,
			columnDefaults:{
				headerSort: false,
   			 },
			placeholder: "No Data!..",
			maxHeight: "100%",
			selectable: 1,

			columns: [ //Define Table Columns

				{
					title: "Group Name",
					field: "groupName",
					headerSort: true,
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
					field: "validFrom",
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
			PromotionGroupItemsTable.table.focus();
		}
		this.search.oninput = function() {
			var val = this.value.trim();
			if (val.length > 0)
			PromotionGroupItemsTable.table.setFilter(PromotionGroupItemsTable.customFilter, {filterName:PromotionGroupItemsTable.FILTER_NAME,value: val});
			else
				PromotionGroupItemsTable.table.clearFilter();
		}

		this.toggleSearchBy(null, "searchGroupName"); /// Default Search filter 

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
					var searchItemName =[];
					for (var i = 0; i < response.data.length; i++) {
						var data = response.data[i];
						if (data.id != id) {
							id = data.id;
							var p = Object.clone(data);
							p._children = [];
							p.searchGroupName = p.groupName;
							p.searchItemName = searchItemName =[]; 
							p.itemName = "";
							p.threshQuantity = "";
							p.validFromDMY = "";
							p.validToDMY = "";
							groups.push(p);
						}
						data.searchGroupName = data.groupName;
						data.searchItemName = searchItemName;
						searchItemName.push(data.itemName); 
						data.groupName = "";
						groups[groups.length - 1]._children.push(data);

					}

					PromotionGroupItemsTable.table.setData(groups);
					if (callback)
						callback();
					else
						PromotionGroupItemsTable.focus();
				} else
				DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}
</script>