<?php
if (!isset($include_all))
	exit();
?>

<div id="ChangeRequestsTable" class="card border-0" style="height:100%;">
	<div class="container card border-0 px-3 pb-3" style="height:100%;">

		<div class="global-title">
			<div class="text-center"><b>CHANGE REQUESTS</b></div>
		</div>

		<div id="tabulator-controls" class="d-none d-sm-block mt-3">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showChangeRequestForm()" data-id="vbvbvb" type="button" class="btn btn-success me-3"> New RFC </button>
				<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				<input data-id="searchOnProject" data-focus autocomplete="off" style="max-width:300px;" type="text" class="form-control form-control-sm me-3" placeholder="Project">

				<input data-id="searchOnRfc" data-focus autocomplete="off" style="max-width:300px;" type="text" class="form-control form-control-sm me-3" placeholder="RFC">

				<select data-id="searchOnStatus" data-focus class="form-select form-select-sm" style="max-width:190px">
					<option value='All'>All</option>
					<option value='Open'>Open</option>
					<option value='Closed'>Closed</option>
				</select>
			</div>
		</div>
		<div tab-index="0" id="allChangeRequestsTableContainer">
		</div>
	</div>
</div>

<script>
	var ChangeRequestsTable = new DataForm("ChangeRequestsTable");

	ChangeRequestsTable.onAltL = function() { //L is the corresponding functionality Code of the key pressed
		var pdata = null;
		if (this.table.getSelectedRows().length > 0)
			pdata = this.table.getSelectedRows()[0].getData();
		showChangeRequestFormLedger(pdata);
	}

	ChangeRequestsTable.onAltA = function() {
		var pdata = null;
		if (this.table.getSelectedRows().length > 0)
			pdata = this.table.getSelectedRows()[0].getData();
		showChangeRequestForm(pdata);
	};


	ChangeRequestsTable.onSaveInstanceState = function() {
		this.table.saveScroll();
	}

	ChangeRequestsTable.onRestoreInstanceState = function() {
		this.refresh(function() {
			ChangeRequestsTable.table.restoreScroll();
			ChangeRequestsTable.table.focus();
		});

	}

	ChangeRequestsTable.init = function() {
		this.tabRef = SideBar.changeRequests;
		ChangeRequestsTable.table = new Tabulator("#allChangeRequestsTableContainer", {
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
					title: "Project",
					field: "projectName",
				},
				{
					title: "RFC",
					field: "description",
				}, //width:890
				{
					title: "Requested Date",
					field: "requestDate",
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
					title: "Type",
					field: "m_type",
				},
				{
					title: "Requested By",
					field: "m_requestedBy",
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

				},
				{
					title: "Issues",
					field: "issues",
					formatter: function(cell, formatterParams, onRendered) {
						return ChangeRequestsTable.getActionField(cell, formatterParams, onRendered);

					}
				},


			]

		});



		this.searchOnProject.oninput = function() {
			ChangeRequestsTable.applyFilter();
		}


		this.searchOnRfc.oninput = function() {
			ChangeRequestsTable.applyFilter();
		}

		/*this.searchOnStatus.oninput = function() {
			ChangeRequestsTable.applyFilter();
		}*/


		this.searchOnStatus.onchange = function(e) {
			ChangeRequestsTable.applyFilter();
		}

		this.searchOnStatus.onkeydown = function(e) {
			if (e.which == 13) {
				ChangeRequestsTable.table.focus();
			}
		}

		this.table.setRowSelectListener(function(row) {
			showChangeRequestForm(row.getData().id);
		});


	};


	ChangeRequestsTable.getActionField = function(cell, formatterParams, onRendered) {

		var [open_issues, closed_issues] = cell.getValue().split(':');
		const count = cell.getValue();
		if (open_issues == 0 && closed_issues == 0)
			return "";
		const parent = document.createElement("div");
		parent.style.display = 'flex';
		if (open_issues > 0) {
			const div = document.createElement("div");
			div.style.position = 'relative';
			div.style.display = 'inline-block';

			const i = document.createElement("i");
			i.className = 'fa fa-bug';
			i.style.fontSize = '20px';
			i.style.color = 'darkred';

			const span = document.createElement("span");
			span.textContent = open_issues;
			span.style.position = 'absolute';
			span.style.top = '-7px';
			span.style.right = '-10px';
			span.style.color = 'red';
			span.style.padding = '2px 4px';
			span.style.borderRadius = '50%';
			span.style.fontSize = '12px';
			span.style.fontWeight = 900;
			span.style.minWidth = '16px';
			span.style.textAlign = 'center';

			i.setAttribute("title", "Open issues");
			i.setAttribute("disabled", true);
			i.onclick = function() {
				var rowData = cell.getRow().getData();
				showIssuesTable(rowData.description, 'Open');
			};
			div.appendChild(span);
			div.appendChild(i);
			parent.appendChild(div);

		}

		if (closed_issues > 0) {
			const div = document.createElement("div");

			div.style.position = 'relative';
			div.style.display = 'inline-block';
			div.style.marginLeft = 'auto';
			div.style.marginRight = '5px';

			const i = document.createElement("i");
			i.className = 'fa fa-bug';
			i.style.fontSize = '20px';
			i.style.color = 'grey';

			const span = document.createElement("span");
			span.textContent = closed_issues;
			span.style.position = 'absolute';
			span.style.top = '-7px';
			span.style.right = '-10px';
			span.style.color = 'grey';
			span.style.padding = '2px 4px';
			span.style.borderRadius = '50%';
			span.style.fontSize = '12px';
			span.style.fontWeight = 900;
			span.style.minWidth = '16px';
			span.style.textAlign = 'center';

			i.setAttribute("title", "Closed issues");
			i.setAttribute("disabled", true);
			i.onclick = function() {
				var rowData = cell.getRow().getData();
				showIssuesTable(rowData.description, 'Closed');
			};

			div.appendChild(span);
			div.appendChild(i);
			parent.appendChild(div);

		}

		return parent;
	};

	ChangeRequestsTable.applyFilter = function() {
		var searchOnProjecteVal = ChangeRequestsTable.searchOnProject.value.trim().toLowerCase();
		var searchOnRfcVal = ChangeRequestsTable.searchOnRfc.value.trim().toLowerCase();
		var searchOnStatusVal = ChangeRequestsTable.searchOnStatus.value.trim().toLowerCase();
		ChangeRequestsTable.table.clearFilter();

		if (searchOnProjecteVal.length) {
			ChangeRequestsTable.table.addFilter(
				"projectName",
				"like",
				searchOnProjecteVal
			);
		}

		if (searchOnRfcVal.length) {
			ChangeRequestsTable.table.addFilter(
				"description",
				"like",
				searchOnRfcVal
			);
		}

		if (searchOnStatusVal.length) {
			if (searchOnStatusVal.toLowerCase() === 'open') {
				ChangeRequestsTable.table.addFilter([{
					field: "m_status",
					type: "in",
					value: ["New", "Halted", "Working"]
				}, ])
			} else if (searchOnStatusVal.toLowerCase() === 'closed') {
				ChangeRequestsTable.table.addFilter([{
					field: "m_status",
					type: "in",
					value: ["Complete", "Cancelled"]
				}, ])
			}
		}


	}




	ChangeRequestsTable.refresh = function(callback) {
		this.showShortcutBanner();
		//this.search.value = '';
		//ChangeRequestsTable.table.clearFilter();

		if (!this.hasDataChanged()) {
			this.table.redraw(true);
			if (callback)
				callback();
			else
				this.focus();
			return;
		}

		this.sendJSON("../functions.php?action=getallchangerequests", {})
			.then(function(response) {
				if (response.status) {
					ChangeRequestsTable.table.setData(response.data);
					if (callback)
						callback();
					else
						ChangeRequestsTable.focus();
					ChangeRequestsTable.notifyDataChanged(false);
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				alert(e)
			});

	};
</script>