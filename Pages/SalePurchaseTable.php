<div id="%FormName%" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>%Title% </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
			<button %NewButtonDisabled% onclick="eventStack.saveState(),%NewButtonClick%" data-id="vbv" type="button" class="btn btn-success">%NewButtonText%</button>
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
				<div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'searchId')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> VchrNo </a>
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'searchDate')" data-toggle="modal" href="#"><i class="fa fa-calendar-alt fa-fw"></i> Date </a>	
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'searchAccountName')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Account Name</a>
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'searchItemName')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Item Name </a>
						
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
			</div>
		</div>
		<div tab-index="0" data-focus="" data-id="tableContainer" class="" style="">
		</div>
		
	</div>
</div>


<script>
	var %FormName% = new DataForm("%FormName%");

	%FormName%.FILTER_MAP = {
		"searchId": "Search by VchrNo",
		"searchDate": "Search by Date",
		"searchAccountName": "Search by Account Name",
		"searchItemName": "Search by Item Name"
	};

	%FormName%.onL = function() {
	var pdata=null;
	   if(this.table.getSelectedRows().length>0){
	      pdata=this.table.getSelectedRows()[0].getData();
		  pdata=Object.clone(pdata);
		  pdata.id=pdata.accountId;
		  pdata.name=pdata.searchAccountName;
		  }
		showAccountLedger(pdata);
	}
	%FormName%.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	%FormName%.onRestoreInstanceState = function() {
		this.refresh(function() {
			%FormName%.table.focus();
			%FormName%.table.restoreScroll();
			
			
		});

	}

	%FormName%.toggleSearchBy = function(t, filter) {
		this.FILTER_NAME = filter;
		this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
		this.search.value = "";
		%FormName%.table.clearFilter();
		this.search.oninput();
		this.search.focus();
		this.search.select();
	}
	%FormName%.customFilter=function(data, filterParams){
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

	%FormName%.init = function() {
		this.tabRef = %TabRef%;
		%FormName%.table = new Tabulator(this.tableContainer, {
			//ajaxURL:"../functions.php?action=getallitems",
			//  layout:"fitData", //fit columns to width of table (optional)
			layout: "fitColumns", //fit columns to width of table
			//responsiveLayout:"hide",  //hide columns that dont fit on the table
			// tooltips:true,            //show tool tips on cells
			//  addRowPos:"top",          //when adding a new row, add it to the top of the table
			// history:true,             //allow undo and redo actions on the table
			// pagination:"local",       //paginate the data
			//paginationSize: 10, //allow 7 rows per page of data
			height: 490,
			//headerSort: false,
			columnDefaults:{
				headerSort: false,
   			 },
			dataTree: true,
			dataTreeStartExpanded: true,
			placeholder: "No Data!..",
			//maxHeight: "100%",
			selectable: 1,

			columns: [ //Define Table Columns
				
				{
					title: "VchrNo",
					field: "id",
					headerSort: true,
					sorter: "string",
					hozAlign: "left"
				},
				{
					title: "Date",
					field: "date",
					headerSort: true,
					sorter: "string",   // remove the formatter to achieve smooth rendering
					formatter: function(cell, formatterParams, onRendered) {
						if (cell.getValue())
							return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
						else
							return "";
					},  
				},
				{
					title: "Account",
					field: "accountName",
					headerSort: true,
					sorter: "string"
				},
				{
					title: "Item",
					field: "itemName"
				},
				{
					title: "Quantity",
					field: "quantity"
				},
				{
					title: "Price",
					field: "overridenPrice"
				},
			]
		});


		this.search._onselect = function(e) {
			%FormName%.table.focus();
		}

		this.fromDate._onselect = function() {
					%FormName%.notifyDataChanged();
					%FormName%.refresh(function() {});
		};

		this.toDate._onselect = function() {
					%FormName%.notifyDataChanged();
					%FormName%.refresh(function() {});
		};
		

		
		this.search.oninput = function() {
			var val = this.value.trim();
			if (val.length > 0)
				//%FormName%.table.setFilter(%FormName%.FILTER_NAME, "like", val);
				%FormName%.table.setFilter(%FormName%.customFilter, {filterName:%FormName%.FILTER_NAME,value: val});
			else
				%FormName%.table.clearFilter();
		}

		this.toggleSearchBy(null, "searchId"); /// Default Search filter 

		this.table.setRowSelectListener(function(row) {
			%RowEnter%(row.getData().searchId);
		});
	};

	%FormName%.refresh = function(callback) {
		this.showShortcutBanner({
		"Alt+L": "Account Legder"
	});
		var from = this.fromDate.value;
		var to = this.toDate.value;

		if(!this.hasDataChanged()){
			//this.table.redraw(true);
			if (callback)
				callback();
			   else
			this.focus();
			return;
		}

		this.sendJSON("../functions.php?action=%ListCaseName%&from=" + from + "&to=" + to,{})  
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
							p.searchAccountName = p.accountName; 
							p.searchItemName = searchItemName =[]; 
							p.searchId = p.id; 
							p.searchDate = moment(data.date, "YYYY-MM-DD").format("DD-MMM-YYYY");
							p.itemName = "";
							p.quantity = "";
							p.overridenPrice = "";
						//	p.date=p.searchDate;    /// Nad added
							groups.push(p);
						}
						data.searchAccountName = data.accountName; 
						data.searchItemName = searchItemName;
						searchItemName.push(data.itemName); 
						data.searchId = data.id; 
						data.searchDate = moment(data.date, "YYYY-MM-DD").format("DD-MMM-YYYY");
						
						data.id = "";
						data.accountName = "";
						data.date = "";
						groups[groups.length - 1]._children.push(data);

					}

					%FormName%.table.setData(groups);
					if (callback)
						callback();
					else
						%FormName%.focus();
					%FormName%.notifyDataChanged(false);	
				} else
				DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}
</script>
