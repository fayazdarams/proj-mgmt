<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupItems" style="min-height:100%;  min-width:100%; " class="container shadow card  p-0 m-0 pt-1 ">
	<div class="row-1 container">
		<fieldset class="cardb px-2 py-1 pb-2">
			<div class="ml-1 text-center text-primary" style=" display:block; font-size:1em; width:inherit;"> <b mark data-id="title">ADD Receipt Voucher</b> </div>
			<div class="row m-1">
				<div class="col">Group Name :</div>
				<div class="col-10">
					<input data-id="id" data-field="id" type="hidden">
					<input data-first-focus=" " data-id="groupName" data-field="groupName" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="">
				</div>
			</div>
			<style type="text/css">
				.tabulator-row {
					border-bottom: 1px solid rgba(34, 36, 38, .3);
				}

				.tabulator-row .tabulator-cell {
					border-right: 1px solid rgba(34, 36, 38, .3);
					padding: 2px 4px;
				}
			</style>
			<div class="wrapper">
				<div data-id="tableContainer" class="mx-0" data-focus-name="table"></div>
			</div>
			<div class="text-center m-2 row">
				<div class="col-8">
					<div style="visibility:hidden;max-width:700px;text-align:left;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>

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
	}

	PromotionGroupItems.editGroup = function(obj) {
		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R : New Receipt");     
		this.showShortcutBanner({
			"Alt + S": "Update"
		});
		//	console.log(obj);
		if (!(obj instanceof Object)) {
			DataForm.prototype.queryServer("../functions.php?action=getpromogroupitem&id=" + obj)
				.then(function(response) {
					response = JSON.parse(response);
					PromotionGroupItems.editGroup(response);
					// console.log(response);
				});
			return;
		}
		this.groupDetailsDeleted=[];
		this.save._enable();
		this._delete._show();
		this.save.innerHTML = "Update";
		this.title.innerHTML = "Update Group";
		var master, articles;
		master = obj.master[0];
		articles = obj.articles;
		this.groupName.selectedAutocompleteData = master;
		//	this.groupId.selectedAutocompleteData = articles;
		this.groupName.value = master.description;
		articles.forEach(function(e) {
			e.filled = true;
			//e.type = parseInt(e.type);
			//e.sign="%";
		});
		//var gid=
		for (var i = articles.length; i < 15; i++)
			articles.push({
				groupId: master.id,
				serialNumber: "",
				itemName: "",
				threshQuantity: "",
				validFrom: "",
				validTo: "",
				filled: false
			});
		this.table.setData(articles);
		this.prevData = this.table.getData();
		this.save.onclick = function() {
			PromotionGroupItems.updateGroup()
		};

		this.groupName._disable();
		this._delete.onclick = function() {
			PromotionGroupItems.deleteGroup(obj);
		};
		PromotionGroupItems.cancel.onclick = function() {
			eventStack.restoreState();
		};

	}

	PromotionGroupItems.init = function() {
		this.tabRef = SideBar.PromotionGroupItems;
		this.groupDetailsDeleted = [];

		var clearNotFilledFormatter = function(cell, formatterParams, onRendered) {
			var rowData = cell.getRow().getData();
			if (rowData.filled)
				return cell.getValue();
			else
				return "";
		};



		var editAccountCheck = function(cell) {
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
					PromotionGroupItems.queryServer("../functions.php?action=itemlistname&key=" + term)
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

			// console.log( moment(cell.getValue(), "DD/MM/YYYY").format("DD/MM/YYYY"));
			editor.value = moment(cell.getValue(), "DD/MM/YYYY").format("YYYY-MM-DD");
			onRendered(function() {
				editor.focus();
				editor.style.css = "100%";
			});

			//when the value has been set, trigger the cell to update
			function successFunc(e) {
				// success(editor.value);
				success(moment(editor.value, "YYYY-MM-DD").format("DD/MM/YYYY")); // DD/MM/YYYY

			}
			editor.addEventListener("keydown", function(e) { //  change

				// console.log("Key:"+e.keyCode);
				if (e.keyCode == 13 || e.keyCode == 13) {
					validate(e);
				} else
					e.stopPropagation();

			});

			editor.addEventListener("keyup", function(e) { //  change

			});

			function validate(e) {
				// console.log(e.target.value);
				validFrom = moment(e.target.value, "YYYY-MM-DD").format("YYYYMMDD");
				validTo = moment(e.target.value, "YYYY-MM-DD").format("YYYYMMDD");


				if (validFrom == "Invalid date") {
					PromotionGroupItems.showError("Please correct date");
					editor.focus();
					//  successFunc(e);
					//  cell.nav().next();
				} else if (validFrom > validTo) {
					PromotionGroupItems.showError("Future date not accepted");
					editor.focus();
				} else {
					successFunc(e);
					cell.nav().next();
				}


			}
			editor.addEventListener("blur", function(e) {
				//validate(e);


			}); //successFunc
			// editor.addEventListener("change", function(e){console.log("ch")});

			return editor;
		};
		//Validate Amount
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
			headerSort: false,
			responsiveLayout: "hide",
			movableColumns: true,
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
					validator: "required",
					width: 270,
					editable: editAccountCheck,
					editor: "autocomplete",
					cellEdited: function(cell) {
						var val = cell.getValue();
						var rowData = cell.getRow().getData();

						var selectedItem = cell.getColumn().getDefinition().editorParams.selectedItem;
					        	rowData.itemId = selectedItem.id;
								rowData.filled = true;
								rowData.threshQuantity = 1;
								rowData.validFrom = moment(new Date()).format("DD/MM/YYYY");
								rowData.validTo = moment(new Date()).format("DD/MM/YYYY");
								//console.log(selectedItem);
						/*
						var items = PromotionGroupItems.table.getColumnDefinitions()[1].editorParams.values;
						items.forEach(function(a) {
							if (a.name == val) {
								rowData.itemId = a.id;
								rowData.filled = true;
								rowData.threshQuantity = 1;
								rowData.validFrom = moment(new Date()).format("DD/MM/YYYY");
								rowData.validTo = moment(new Date()).format("DD/MM/YYYY");
								//cell.getRow().getCells()[3].setValue(rowData.receiptDate);
								//cell.getRow().getCells()[2].setValue(rowData.mode);
								//cell.getRow().getCells()[6].setValue("---");
								// cell.getRow().getCells()[3].getElement().innerHTML= rowData.receiptDate;
								//PromotionGroupItems.table.updateRow(cell.getRow(),{receiptDate:rowData.receiptDate});
								//PromotionGroupItems.table.redraw(true);
								// cell.nav().next();
								// Editors.paintRow(cell.getRow(),cell);
							//	cell.getRow().getCells()[2].getElement().focus();
							}

						});
						*/
						Editors.paintRow(cell.getRow(), cell);
						cell.nav().next();

					},
					editorParams: nameEditorParams

				},




				{
					title: "Threshhold Quantity",
					field: "threshQuantity",
					validator: "required",
					width: 270,
					headerSort: false,
					editor: Editors.input,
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
					width: 200,
					editable: editCheck,
					editor: dateEditor,
					formatter: clearNotFilledFormatter
				},

				{
					title: "Valid To",
					field: "validTo",
					validator: "required",
					width: 200,
					editable: editCheck,
					editor: dateEditor,
					formatter: clearNotFilledFormatter,
					//hozAlign: "right"
				},
				{
					title: "",
					field: "ac",
					width: 50,
					headerSort: false,
					formatter: function(cell, formatterParams, onRendered) {
						var rowData = cell.getRow().getData();
						//	console.log(rowData);
						var p = document.createElement("span");
						p.setAttribute("class", "text-danger pl-1");
						p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
						p.onclick = function(e) {
							if (PromotionGroupItems.getFilledPromotionGroupItemsTableData() <= 1 && rowData.serialNumber) {
								PromotionGroupItems._delete.click(); // Delete group
								return;
							}
							if (rowData.serialNumber) {
								PromotionGroupItems.groupDetailsDeleted[rowData.serialNumber] = rowData.serialNumber;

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


	PromotionGroupItems.getFilledPromotionGroupItemsTableData = function() {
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
		var groupData = {
			id: PromotionGroupItems.id.value, /// id
			description: PromotionGroupItems.groupName.value // accountId
		};

		var groupTableData = [];
		var data = PromotionGroupItems.getFilledPromotionGroupItemsTableData();
		data.forEach(function(row) {
			var obj = {
				groupId: groupData.id,
				serialNumber: "", // row.serialNumber,     ///name field is skipped
				itemId: row.itemId,
				threshQuantity: row.threshQuantity,
				validFrom: moment(row.validFrom, "DD/MM/YYYY").format("YYYY-MM-DD"), // row.receiptDate,
				validTo: moment(row.validTo, "DD/MM/YYYY").format("YYYY-MM-DD")

			};
			groupTableData.push(obj);
		});

		var totalData = {
			master: JSON.stringify(groupData),
			articles: JSON.stringify(groupTableData)
		};
		if (groupTableData.length == 0) {
			this.showError("Empty Table!");
			return;
		}
		//console.log(totalData);
		PromotionGroupItems.sendJSON("../functions.php?action=savegroupitemspromo", totalData)
			.then(function(res) {
				PromotionGroupItems.save._enable();
				//	console.log(res);
				//	console.log("I am Here");
				// res=JSON.parse(res);
				if (res.status) {
					PromotionGroupItems.showSuccess(res.message);
					PromotionGroupItems.newGroup();
				} else
					PromotionGroupItems.showError(res.message);
				// PromotionGroupItems.showError(res.message); 



			})
			.catch(function(e) {
				PromotionGroupItems.save._enable();
				PromotionGroupItems.showError("Error!");
				console.log(e)
			});
	}




	PromotionGroupItems.updateGroup = function() {

		var currentData = this.table.getData();
		var trows = Object.getChangedData(currentData, this.prevData);
		var rows = [];
		var gId = this.groupName.selectedAutocompleteData.id;
		trows.forEach(function(r) {
			if (r.filled)
				rows.push({
					groupId: gId,
					serialNumber: r.serialNumber == undefined ? "" : r.serialNumber,
					itemId: r.itemId,
					threshQuantity: r.threshQuantity,
					validFrom: moment(r.validFrom, "DD/MM/YYYY").format("YYYY-MM-DD"),
					validTo: moment(r.validFrom, "DD/MM/YYYY").format("YYYY-MM-DD")

				});
		});

		
		if (rows.length == 0 && PromotionGroupItems.groupDetailsDeleted.length==0) {
			PromotionGroupItems.showWarning("No Changes!");
			return;
		}

		var totalData = {
			articles: JSON.stringify(rows),
			groupDetailsDeleted: JSON.stringify(PromotionGroupItems.groupDetailsDeleted)
		};
		console.log(totalData);
		PromotionGroupItems.sendJSON("../functions.php?action=updategroupitemspromo", totalData)
			.then(function(res) {
				if (res.status) {
					PromotionGroupItems.editGroup(gId);
					PromotionGroupItems.showSuccess(res.message);
				} else
					PromotionGroupItems.showError(res.message);
			}).
		catch(function(e) {
			console.log(e);
		});
	};

	PromotionGroupItems.deleteGroup = function() {
		if (confirm("Delete Group?"))
			//console.log(obj);
		this.queryServer("../functions.php?action=deletegroupitemspromo&id=" + obj)
			.then(function(response) {
				var obj = JSON.parse(response);
				console.log(response);
				if (obj.success) {
					PromotionGroupItems.clear();
					PromotionGroupItems.newGroup();
					//PromotionGroupItems.cancel.click();
				} else {
					alert("Failed to Delete....");
				}
			}).
		catch(function(err) {
			console.log(err)
		});


	};
</script>