<div id="Transactions" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-2 pt-1 form-border">
		<div class="row mb-0" style="">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>Transactions</b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group btn-group-sm input-group-sm mb-0">
				<div class="input-group-prepend ml-0">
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
						<a class="dropdown-item pl-2" onclick="Transactions.toggleSearchBy(this,'name')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Account Name</a>
						<a class="dropdown-item pl-2" onclick="Transactions.toggleSearchBy(this,'searchDate')" data-toggle="modal" href="#"><i class="fa fa-calendar-alt fa-fw"></i> Date </a>
						<a class="dropdown-item pl-2" onclick="Transactions.toggleSearchBy(this,'type')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Type </a>
						<a class="dropdown-item pl-2" onclick="Transactions.toggleSearchBy(this,'vchrNo')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Vchr No</a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
			</div>
		</div>
		<div id="allTransactionsContainer" data-focus="" tab-index="0" class="" style="">
		</div>


	</div>
</div>


<script>
	var Transactions = new DataForm("Transactions");

	Transactions.FILTER_MAP = {
		"name": "Search by Account Name",
		"searchDate": "Search by Date",
		"type": "Search by Type",
		"vchrNo": "Search by VchrNo"
	};

	Transactions.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	Transactions.onRestoreInstanceState = function() {
		this.refresh(function() {
			Transactions.table.focus();
			Transactions.table.restoreScroll();
		});
		// this.table.setVerticalScroll(Number(this.vs));
	}

	Transactions.toggleSearchBy = function(t, filter) {
		this.FILTER_NAME = filter;
		this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
		this.search.value = "";
		Transactions.table.clearFilter();
		this.search.oninput();
	}

	Transactions.init = function() {
		this.tabRef = SideBar.transactions;
		Transactions.table = new Tabulator("#allTransactionsContainer", {
			layout: "fitColumns", //fit columns to width of table
			placeholder: "No Data....",
			//  pagination:"local",       //paginate the data
			//paginationSize: 14, //allow 7 rows per page of data
			height: 490,
			dataTree: true,
			dataTreeStartExpanded: true,
			selectable: 1,
			columnDefaults: {
				headerSort: false,
			},
			renderVertical:"virtual",
			//renderVerticalBuffer:300,
			//dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
			dataTreeChildIndent: 75, //indent child rows by 15 px
			//  rowClick:function(e,row){ row.treeToggle();}, 
			columns: [ //Define Table Columns
				{
					title: "Acc Id",
					field: "id",
					width: 80,
					sorter: "string",
					visible: false
				},
				{
					title: "Account Name",
					field: "name",
					width: 250,
					sorter: "string",
					headerSort: true
				},
				{
					title: "Date",
					field: "date",
					sorter: "string",
					headerSort: true,
					formatter: function(cell, formatterParams, onRendered) {
						if (cell.getValue())
							return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
						else
							return "";
					},  
				},
				{
					title: "Type",
					field: "type",
					sorter: "string",
					width: 100,
					headerSort: true
				},
				{
					title: "vchrNo",
					field: "vchrNo",
					sorter: "string",
					hozAlign: "left",
					width: 90,
					headerSort: true
				},
				{
					title: "Amount",
					field: "amount",
					sorter: "string",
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
					field: "narration"
				}

			]

		});
		this.search._onselect = function(e) {
			Transactions.table.focus();
		}
		this.search.oninput = function() {
			Transactions.table.setFilter("name", "like", this.value);
		}
		this.fromDate._onselect = function() {
			Transactions.notifyDataChanged();
			Transactions.refresh(function() {})
		};

		this.toDate._onselect = function() {
			Transactions.notifyDataChanged();
			Transactions.refresh(function() {})
		};


		this.search.oninput = function() {
			var val = this.value.trim();
			if (val.length > 0)
				Transactions.table.setFilter(Transactions.FILTER_NAME, "like", val);
			else
				Transactions.table.clearFilter();
		}

		this.toggleSearchBy(null, "name"); /// Default Search filter 


		this.table.setRowSelectListener(function(row) {
			var rowData = row.getData();
			var type = rowData.type.toLowerCase();
			if (type == "sale")
				showSalesForm(rowData.vchrNo);
			else if (type == "purc")
				showPurchaseForm(rowData.vchrNo);
			else if (type == "rcpt")
				showReceiptForm(rowData.vchrNo);
			else if (type == "pymt")
				showPaymentForm(rowData.vchrNo);
		});
	};

	Transactions.refresh = function(callback) {
		var from = Transactions.fromDate.value;
		var to = Transactions.toDate.value;
		if (!this.hasDataChanged()) {
			//this.table.redraw(true);
			if (callback)
				callback();
			else
				this.focus();
			return;
		}

		this.sendJSON("../functions.php?action=gettransactionslist&from=" + from + "&to=" + to, {})
			.then(function(response) {
				if (response.status) {
					var data = response.data;
					data.forEach((r) => {
						r.searchDate = moment(r.date, "YYYY-MM-DD").format("DD-MMM-YYYY");
					   // r.date=r.searchDate;
					});
					Transactions.table.setData(response.data)
						.then(function(e) {
							if (callback)
								callback();
							else
								Transactions.focus();
							Transactions.notifyDataChanged(false);
						}).catch(function(e) {
							console.log(e);
						});
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			})


	};
</script>