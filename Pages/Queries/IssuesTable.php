<?php
if (!isset($include_all))
	exit();
?>

<div id="IssuesTable" class="card border-0" style="height:100%;">
	<div class="container card border-0 px-3 pb-3" style="height:100%;">

		<div class="global-title">
			<div class="text-center"><b>ISSUES</b></div>
		</div>

		<div id="tabulator-controls" class="d-none d-sm-block mt-3">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showIssueForm()" data-id="vbvbvb" type="button" class="btn btn-success me-3"> New Issue </button>
				<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				<input data-id="searchOnIssue" data-focus autocomplete="off" style="max-width:300px;" type="text" class="form-control form-control-sm me-3" placeholder="Issue">

				<input data-id="searchOnRfc" data-focus autocomplete="off" style="max-width:300px;" type="text" class="form-control form-control-sm me-3" placeholder="RFC">

				<select data-id="searchOnStatus" data-focus class="form-select form-select-sm" style="max-width:190px">
					<option value='All'>All</option>
					<option value='Open'>Open</option>
					<option value='Closed'>Closed</option>
				</select>
			</div>
		</div>
		<div tab-index="0" id="allIssuesTableContainer">
		</div>
	</div>
</div>

<script>
	var IssuesTable = new DataForm("IssuesTable");

	IssuesTable.onAltL = function() { //L is the corresponding functionality Code of the key pressed
		var pdata = null;
		if (this.table.getSelectedRows().length > 0)
			pdata = this.table.getSelectedRows()[0].getData();
		showIssueFormLedger(pdata);
	}

	IssuesTable.onAltA = function() {
		var pdata = null;
		if (this.table.getSelectedRows().length > 0)
			pdata = this.table.getSelectedRows()[0].getData();
		showIssueForm(pdata);
	};


	IssuesTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	IssuesTable.onRestoreInstanceState = function() {
		this.refresh(function() {
			IssuesTable.table.restoreScroll();
			IssuesTable.table.focus();
		}, null);

	}

	IssuesTable.init = function() {
		this.tabRef = SideBar.issues;
		IssuesTable.table = new Tabulator("#allIssuesTableContainer", {
			layout: "fitColumns", //fit columns to width of table
			columnDefaults: {
				headerSort: false,
			},
			paginationSize: 10, //allow 7 rows per page of data
			height: 540,
			placeholder: "No Data!..",
			maxHeight: "100%",
			selectable: 1,
			rowFormatter: function(row) {
				if (!(row._row.data))
					return;

				var rowData = row.getData();
				var element = row.getElement();

				if (rowData.m_status === 'Complete' || rowData.m_status === 'Cancelled')
					element.style.color = "darkgrey";
				else if (rowData.m_status === 'Working')
					element.style.color = "blueviolet";
			},


			columns: [ //Define Table Columns
				{
					title: "Description",
					field: "description",
				}, //width:890
				{
					title: "Issue Date",
					field: "issueDate",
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
					title: "RFC",
					field: "rfcdescription",
				},

				{
					title: "Type",
					field: "m_type",
				},
				{
					title: "Raised By",
					field: "m_raisedBy",
				},

				{
					title: "Assigned To",
					field: "m_assignedTo",
				},
				{
					title: "Priority",
					field: "m_priority",
					headerSort: true,
					sorter: "string"
				},
				{
					title: "Status",
					field: "m_status",
					headerSort: true,
					sorter: "string"
				},
				{
					title: "Resolution",
					field: "resolution",

				}

			]

		});


		this.searchOnIssue.oninput = function() {
			IssuesTable.applyFilter();
		}

		this.searchOnRfc.oninput = function() {
			IssuesTable.applyFilter();
		}

		this.searchOnStatus.onchange = function(e) {
			IssuesTable.applyFilter();
		}

		this.searchOnStatus.onkeydown = function(e) {
			if (e.which == 13) {
				IssuesTable.table.focus();
			}
		}

		this.table.setRowSelectListener(function(row) {
			showIssueForm(row.getData().id);
		});


	};

	IssuesTable.applyFilter = function() {
		var searchOnIssueVal = IssuesTable.searchOnIssue.value.trim().toLowerCase();
		var searchOnRfcVal = IssuesTable.searchOnRfc.value.trim().toLowerCase();
		var searchOnStatusVal = IssuesTable.searchOnStatus.value.trim().toLowerCase();
		IssuesTable.table.clearFilter();

		if (searchOnIssueVal.length) {
			IssuesTable.table.addFilter(
				"description",
				"like",
				searchOnIssueVal
			);
		}

		if (searchOnRfcVal.length) {
			IssuesTable.table.addFilter(
				"rfcdescription",
				"like",
				searchOnRfcVal
			);
		}

		if (searchOnStatusVal.length) {
			if (searchOnStatusVal.toLowerCase() === 'open') {
				IssuesTable.table.addFilter([{
					field: "m_status",
					type: "in",
					value: ["New", "Halted", "Working"]
				}, ])
			} else if (searchOnStatusVal.toLowerCase() === 'closed') {
				IssuesTable.table.addFilter([{
					field: "m_status",
					type: "in",
					value: ["Complete", "Cancelled"]
				}, ])
			}
		}


	}

	IssuesTable.refresh = function(callback, rfcFilter, statusFilter) {
		this.showShortcutBanner();


		if (rfcFilter) {
			this.searchOnIssue.value = '';
			this.searchOnRfc.value = rfcFilter;
			this.searchOnStatus.value = statusFilter;
			IssuesTable.applyFilter()
		} else if (rfcFilter === undefined) { // Reset the filter when menu option is clicked.
			this.searchOnIssue.value = '';
			this.searchOnRfc.value = '';
			this.searchOnStatus.value = 'All';
			IssuesTable.applyFilter();
		}


		if (!this.hasDataChanged()) {
			this.table.redraw(true);
			if (callback)
				callback();
			else
				this.focus();
			return;
		}

		this.sendJSON("../functions.php?action=getallissues", {})
			.then(function(response) {
				if (response.status) {
					IssuesTable.table.setData(response.data);
					if (callback)
						callback();
					else
						IssuesTable.focus();
					IssuesTable.notifyDataChanged(false);
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				alert(e)
			});

	};
</script>