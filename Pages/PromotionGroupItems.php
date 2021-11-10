<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupItems" style="min-height:100%;  min-width:100%; " class="container shadow card  p-0 m-0 pt-1 ">
	<div class="row-1 container">
		<fieldset class="cardb px-2 py-1 pb-2">
			<div class="ml-1 text-center text-primary" style=" display:block; font-size:1em; width:inherit;"> <b mark
					data-id="title">ADD Receipt Voucher</b> </div>
			<div class="row m-1">
				<div class="col">Group Name</div>
				<div class="col-10">
					<input data-id="id" data-field="id" type="hidden">
					<input data-first-focus=" " data-id="groupName" data-field="groupName" style="max-width:300px;"
						type="text" class="form-control form-control-sm" placeholder="">
				</div>
			</div>

			<div class="wrapper">
				<div data-id="tableContainer" class="mx-0" style="max-width:900px" data-focus-name="table"></div>
			</div>
			<div class="text-center m-2 row">
				<div class="col-8">
					<div style="visibility:hidden;max-width:700px;text-align:left;" data-id="messageBox"
						class="alert alert-success mt-2 p-2">Indicates a successful action</div>

				</div>
				<div class="col-4">
					<button data-id="save" type="button" class="btn btn-success">Save</button>
					<button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
					<button data-id="_delete" type="button" class="btn btn-danger">Delete</button>
				</div>
			</div>
		</fieldset>
	</div>
</div>

<style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
	-webkit-appearance: none;
	margin: 0;
}

input[type=number] {
	-moz-appearance: textfield;
}
</style>

<script>
var PromotionGroupItems = new DataForm("PromotionGroupItems");
const maxRows = 15;

PromotionGroupItems.onCancel = function() {
	if (PromotionGroupItems.hasChanges()) {
		ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
			if (BUTTON == ConfirmForm.BUTTON_YES)
			PromotionGroupItems.save.click();
			else if (BUTTON == ConfirmForm.BUTTON_NO)
				eventStack.restoreState(false);
		});
		return false;
	} else
		return true;
}

PromotionGroupItems.onS = function() {
	this.save.onclick();
}
PromotionGroupItems.newGroup = function() {
	this.save._enable();
	this.groupName._enable();
	// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale");     
	//	this.showShortcutBanner({
	//		"Alt + S": "Save"
	//	}, "new receipt");
	this._delete._hide();
	this.clear();
	this.groupName.value = "";
	this.save.innerHTML = "Save";
	this.title.innerHTML = "New Group";
	//PromotionGroupItems.mode = 0 /// new receipt mode           
	PromotionGroupItems.save.onclick = function() {
		PromotionGroupItems.saveGroup();
	};
	PromotionGroupItems.cancel.onclick = function() {
		eventStack.restoreState();
	};
	var colDef = PromotionGroupItems.table.getColumnDefinitions();
	colDef[1].editor = "autocomplete";
	PromotionGroupItems.table.setColumns(colDef);
	var rows = [];
	for (var i = 1; i <= maxRows; i++)
		rows.push({
			serialNumber: "",
			itemName: "",
			threshQuantity: "",
			validFrom: "",
			validTo: "",
			ac: "",
			filled: false,
		});
	PromotionGroupItems.table.setData(rows);
	this.previousFields = Object.clone(rows); // JSON.parse(JSON.stringify(rows)); 
}

PromotionGroupItems.editGroup = function(obj) {
	// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R : New Receipt");     
	this.showShortcutBanner({
		"Alt + S": "Update"
	});

	if (!(obj instanceof Object)) {

		this.sendJSON("../functions.php?action=getgroupitems&id=" + obj, {})
			.then(function(response) {
				if (response.status) {
					PromotionGroupItems.editGroup(response);
				} else
					PromotionGroupItems.showError(response.message);
			}).catch(function(e) {
				console.log(e);
			});
		return;
	}
	this.groupDetailsDeleted = [];
	this.save._enable();
	this._delete._show();
	this.save.innerHTML = "Update";
	this.title.innerHTML = "Update Group";
	var group, groupItems;
	group = obj.group[0];
	groupItems = obj.groupItems;
	this.groupName.selectedAutocompleteData = group;
	this.groupName.value = group.name;
	groupItems.forEach(function(e) {
		e.ac = "";
		e.filled = true;
		dt = moment(e.validFrom, "YYYY-MM-DD").format("DD-MMM-YYYY");
		e.validFrom = dt;
		dt = moment(e.validTo, "YYYY-MM-DD").format("DD-MMM-YYYY");
		e.validTo = dt;

		//e.type = parseInt(e.type);
		//e.sign="%";
	});
	//var gid=
	for (var i = groupItems.length; i < 15; i++)
		groupItems.push({
			groupId: group.id,
			serialNumber: "",
			itemName: "",
			threshQuantity: "",
			validFrom: "",
			validTo: "",
			filled: false,
			ac:""
		});
	this.table.setData(groupItems);
	this.previousFields = Object.clone(groupItems);

	this.groupName._disable();

	this.save.onclick = function() {
		PromotionGroupItems.updateGroup()
	};

	this._delete.onclick = function() {
		ConfirmForm.show("Delete Group",
			"Do you realy want to delete this Group? This will delete all promotions related to this group!!!",
			(BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					PromotionGroupItems.deleteGroup(group.id);
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
	}

	PromotionGroupItems.cancel.onclick = function() {
		eventStack.restoreState();
	};


}

PromotionGroupItems.getFilledGroupItemsTableCount = function() {
	var currentData = PromotionGroupItems.table.getData();
	var count = Number(0);
	currentData.forEach(function(row) {
		if (row.filled)
			count++;
	});
	return count;
}

PromotionGroupItems.getFilledGroupItemsTableData = function() {
	var _data = [];
	var row;
	var currentData = PromotionGroupItems.table.getData();
	var rowsCount = currentData.length;

	//var serialNo = 1;
	for (var i = 0; i < rowsCount; i++)
		if (currentData[i].filled) {
			row = {};
			Object.assign(row, currentData[i]);
			_data.push(row);
		}
	return _data;
}

PromotionGroupItems.saveGroup = function() {
	var error = 0;
	if (this.table.getInvalidCells().length > 0)
		return;
	if (!this.groupName.value) {
		this.showError("Please specify Group Name");
		this.groupName.focus();
		return;
	}

	var groupData = {
		id: PromotionGroupItems.id.value, /// id
		name: PromotionGroupItems.groupName.value // accountId
	};

	var groupTableData = [];
	var data = PromotionGroupItems.getFilledGroupItemsTableData();
	data.forEach(function(row) {
		//Re-Check if valid to is < valid from 
		var from = new Date(row.validFrom)
			.getTime(); // moment(row.validFrom, "DD-MMM-YYYY").format("YYYYMMDD");
		var to = new Date(row.validTo).getTime() // moment(row.validTo, "DD-MMM-YYYY").format("YYYYMMDD");

		if (to < from) {
			error++;
		}
		var obj = {
			groupId: 2,
			serialNumber: "", // row.serialNumber,     ///name field is skipped
			itemId: row.itemId,
			threshQuantity: row.threshQuantity,
			validFrom: moment(row.validFrom, "DD-MMM-YYYY").format("YYYY-MM-DD"), // row.receiptDate,
			validTo: moment(row.validTo, "DD-MMM-YYYY").format("YYYY-MM-DD")

		};
		groupTableData.push(obj);
	});
	if (error) {
		PromotionGroupItems.showError("Valid To can not be lesser than Valid From");
		return;
	}

	var totalData = {
		group: JSON.stringify(groupData),
		groupItems: JSON.stringify(groupTableData)
	};
	if (groupTableData.length == 0) {
		this.showError("Empty Table!");
		return;
	}
	PromotionGroupItems.sendJSON("../functions.php?action=savegroupitems", totalData)
		.then(function(response) {
			if (response.status) {
				PromotionGroupItems.showSuccess(response.message);
				PromotionGroupItems.newGroup();
			} else
				PromotionGroupItems.showError(response.message);
		}).catch(function(e) {
			PromotionGroupItems.showError("Error!");
			console.log(e)
		});
}




PromotionGroupItems.updateGroup = function() {
	if (this.table.getInvalidCells().length > 0)
		return;
	var currentData = this.table.getData();

	var trows = Object.getChangedData(currentData, this.previousFields);

	console.log("currentData",currentData);
	console.log("previousFields",this.previousFields);
	console.log("trows",trows);

	if (!trows) {
		this.showError("Something went wrong!");
		return false;
	}
	

	var rows = [];
	var gId = this.groupName.selectedAutocompleteData.id;
	trows.forEach(function(r) {
		if (r.filled)
			rows.push({
				groupId: gId,
				serialNumber: r.serialNumber == undefined ? "" : r.serialNumber,
				itemId: r.itemId,
				threshQuantity: r.threshQuantity,
				validFrom: moment(r.validFrom, "DD-MMM-YYYY").format("YYYY-MM-DD"),
				validTo: moment(r.validFrom, "DD-MMM-YYYY").format("YYYY-MM-DD")

			});
	});



	if (rows.length == 0 && PromotionGroupItems.groupDetailsDeleted.length == 0) {
		PromotionGroupItems.showWarning("No Changes!");
		return;
	}


	var totalData = {
		groupId: JSON.stringify(gId),
		groupItems: JSON.stringify(rows),
		groupItemsDeleted: JSON.stringify(PromotionGroupItems.groupDetailsDeleted)
	};
	//console.log("totalData",totalData);

	PromotionGroupItems.sendJSON("../functions.php?action=updategroupitems", totalData)
		.then(function(response) {
			if (response.status) {

				PromotionGroupItems.editGroup(gId);
				PromotionGroupItems.showSuccess(response.message);
			} else
				PromotionGroupItems.showError(response.message);
		}).
	catch(function(e) {
		console.log(e);
	});
};

PromotionGroupItems.deleteGroup = function(id) {
	PromotionGroupItems.sendJSON("../functions.php?action=deletegroupitems&id=" + id, {})
		.then(function(response) {
			if (response.status) {
				PromotionGroupItems.showSuccess(response.message);
				eventStack.restoreState();
			} else
				PromotionGroupItems.showError(response.message);
		})
		.catch(function(e) {
			console.log(e);
		});
};

PromotionGroupItems.hasChanges = function() {
	PromotionGroupItems.newTableData = this.table.getData();
	return ! (Object.arrayEquals(this.previousFields, PromotionGroupItems.newTableData));
}


PromotionGroupItems.init = function() {
	this.tabRef = SideBar.promotionGroupItems;
	this.groupDetailsDeleted = [];

	var clearNotFilledFormatter = function(cell, formatterParams, onRendered) {
		var rowData = cell.getRow().getData();
		if (rowData.filled)
			return cell.getValue();
		else
			return "";
	};

	var editItemCheck = function(cell) {
		if (PromotionGroupItems.threshQuantity == 1) /// edit mode
			return false;
		if (!cell.getRow().getPosition()) //If it is the first row the cell is editable
		{
			return true;
		} else //If the Previous Record is filled then only is the row editable
		{
			var data = cell.getRow().getPrevRow().getData();
			if (data.threshQuantity > 0)
				return true;
		}
		PromotionGroupItems.showError("Enter the previous row properly");

		return false;
	}

	var editCheck = function(cell) {
		var data = cell.getRow().getData();
		return data.filled; // only allow other cells of the row to be  edited if account is filled
	}

	var nameEditorParams = {
		showListOnEmpty: false, //show all values when the list is empty,
		freetext: false, //allow the user to set the value of the cell to a free text entry
		allowEmpty: false, //allow empty string values
		searchFunc: function(term, values) { //search for exact matches

			var _this = this;
			var matches = [];
			values
				.forEach(function(o) {
					if (o.name.toLowerCase().indexOf(term.toLowerCase()) >= 0) { /// FIX
						o.value = o.name;
						o.label = o.name;
						matches.push(o);
					}
				});
			if (PromotionGroupItems.prevTerm != term) {
				PromotionGroupItems.prevTerm = term;
				PromotionGroupItems.queryServer("../functions.php?action=getitemlistname&key=" + term)
					.then(function(response) {
						var obj = JSON.parse(response);
						if (obj.values.length > 0) {
							obj.values.forEach(function(r) {
								r.value = r.name;
								r.label = r.name;
							});
							_this.refreshList(obj.values);
						}
					}).catch(function(errorCode) {});
			}
			return matches;
		},
		searchingPlaceholder: "Filtering ...", //set the search placeholder
		//emptyPlaceholder: "(Not found)", //set the empty list placeholder
		values: []
	};

	var dateEditor = function(cell, onRendered, success, cancel, editorParams) {


		var editor = document.createElement("input");
		editor.setAttribute("type", "date");
		//create and style input
		editor.style.padding = "3px";
		editor.style.width = "100%";
		editor.style.boxSizing = "border-box";
		editor.value = moment(cell.getValue(), "DD-MMM-YYYY").format("YYYY-MM-DD");
		onRendered(function() {
			editor.focus();
			editor.style.css = "100%";
		});

		//when the value has been set, trigger the cell to update
		function successFunc(e) {
			// success(editor.value);
			success(moment(editor.value, "YYYY-MM-DD").format("DD-MMM-YYYY")); // DD/MM/YYYY

		}
		editor.addEventListener("keydown", function(e) { //  change

			// console.log("Key:"+e.keyCode);
			if (e.keyCode == 13 || e.keyCode == 9) {
				validate(e);
			} else
				e.stopPropagation();

		});

		editor.addEventListener("keyup", function(e) { //  change

		});

		function validate(e) {
			successFunc(e);
			if (cell.isValid()) {
				cell.nav().next();
			}
			return;
		}

		editor.addEventListener("blur", function(e) {
			validate(e);

		}); //successFunc
		// editor.addEventListener("change", function(e){console.log("ch")});

		return editor;
	};


	validateFrom = function(cell, value) {

		var validFrom = moment(value, "DD-MMM-YYYY").format("YYYYMMDD");

		var today = moment(new Date()).format("YYYYMMDD");

		if (validFrom == "Invalid date") {
			PromotionGroupItems.showError("Please correct date");
			return false;
		} else if (validFrom < today) {
			PromotionGroupItems.showError("Past dates not accepted");
			return false;
		}
		return true;
	}

	validateTo = function(cell, value) {

		var validTo = moment(value, "DD-MMM-YYYY").format("YYYYMMDD");
		var validFrom = moment(cell.getRow().getData().validFrom, "DD-MMM-YYYY").format("YYYYMMDD");

		var today = moment(new Date()).format("YYYYMMDD");

		if (validTo == "Invalid date") {
			PromotionGroupItems.showError("Please correct date");
			return false;
		} else if (validTo < validFrom) {
			PromotionGroupItems.showError("Valid To can not be lesser than Valid From");
			return false;
		}
		return true;
	}


	var validatethreshQuantity = function(cell, value) {

		if (Number(value) < 1) {
			PromotionGroupItems.showError("ThreshHold Quantity can not be empty or zero");
			// cell.getElement().focus();
			return false;
		}

		return true;

	}
	this.table = new Tabulator(this.tableContainer, {
		layout: "fitColumns", //fit columns to width of table
		height: 430,
		paginationSize: 10, //allow 7 rows per page of data
		columnDefaults: {
			headerSort: false,
		},
		//	responsiveLayout: "hide",
		tabEndNewRow: function(row) {
			return {
				serialNo: row.getData().serialNo + 1,
				itemName: "",
				threshQuantity: "",
				validFrom: "",
				validTo: "",

				ac: "",
				filled: false
			};
		},

		columns: [{
				title: "S# ",
				field: "serialNumber",
				formatter: "rownum",
				hozAlign: "left",
				width: 40,
			},

			{
				title: "Item Name",
				field: "itemName",
				editable: editItemCheck,
				editor: "autocomplete",
				cellEdited: function(cell) {
					var val = cell.getValue();
					var rowData = cell.getRow().getData();

					var selectedItem = cell.getColumn().getDefinition().editorParams.selectedItem;
					rowData.itemId = selectedItem.id;
					rowData.filled = true;
					rowData.threshQuantity = 1;
					rowData.validFrom = moment(new Date()).format("DD-MMM-YYYY");
					rowData.validTo = moment(new Date()).format("DD-MMM-YYYY");
					Editors.paintRow(cell.getRow(), cell);
					cell.nav().next();
				},
				editorParams: nameEditorParams
			},

			{
				title: "Threshhold Quantity",
				field: "threshQuantity",
				validator: "required",
				width: 70,
				headerSort: false,
				editor: Editors.input,
				editable: editCheck,
				editorParams: {
					properties: {
						type: "number",
						min: 1
					}
				}
			},

			{
				title: "Valid From",
				field: "validFrom",
				validator: "required",
				width: 170,
				//	editable: editCheck,
				editor: dateEditor,
				//	validator: [{
				//		type: validateFrom
				//	}],
				formatter: clearNotFilledFormatter
			},

			{
				title: "Valid To",
				field: "validTo",
				validator: "required",
				width: 170,
				//	editable: editCheck,
				editor: dateEditor,
				//		validator: [{
				//			type: validateTo
				//		}],
				formatter: clearNotFilledFormatter,
				//hozAlign: "right"
			},
			{
				title: "",
				field: "ac",
				width: 10,
				headerSort: false,
				formatter: function(cell, formatterParams, onRendered) {
					var rowData = cell.getRow().getData();
					//	console.log(rowData);
					var p = document.createElement("span");
					p.setAttribute("class", "text-danger pl-1");
					p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
					p.onclick = function(e) {
						//console.log(getFilledGroupItemsTableCount);
						if (PromotionGroupItems.getFilledGroupItemsTableCount() <= 1 && rowData
							.serialNumber) {


							PromotionGroupItems._delete.click(); // Delete group
							return;
						}
						if (rowData.serialNumber) {
							PromotionGroupItems.groupDetailsDeleted.push(rowData.serialNumber);
							//PromotionGroupItems.groupDetailsDeleted[rowData.serialNumber] = rowData.serialNumber;

						} //else {
						cell.getTable().deleteRow(cell.getRow());
						cell.getTable().addRow({
							serialNumber: "",
							itemName: "",
							threshQuantity: "",
							validFrom: "",
							validTo: "",
							ac: "",
							filled: false,
						});
						// }

					}

					// var  rowData=cell.getRow().getData();
					if (rowData.filled)
						return p;
					else
						return "";
				}
			},
		]
	});

}; //End init function
</script>