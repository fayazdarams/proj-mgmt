<?php
if (!isset($include_all))
	exit();
?>
<div id="GroupPromotion" style="min-height:100%;  min-width:100%; " class="container shadow card px-4 pb-2 pt-1 m-0">
	<div class="row-12 p-0 m-0" style="">
		<div class="col-12 text-center  text-primary" style="">
			<b data-id="title">ADD NEW GROUP PROMOTION</b>
		</div>

		<fieldset class="card px-2 pb-2" style="">
			<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Group Promotions Details </legend>
			<div class="row m-1">
				<div class="col">Promotion Name</div>
				<div class="col-10">
					<input data-id="id" data-field="id" type="hidden">
					<input data-id="description" data-focus=" " type="text" data-first-focus=" " type="text" data-field="description" required="required" data-trigger="manual" data-toggle="tooltip" style="max-width:500px;" autocomplete="google-stop-doing-this" class="form-control form-control-sm" placeholder="Promotion Name" value="abc">
				</div>
			</div>

			<div class="row m-1">
				<div class="form-check form-check-inline">
					<div class="col-8">Discount Type</div>
					<input class="form-check-input ml-2" type="radio" onchange="GroupPromotion.showMaxDiscount()" data-focus=" " id="_percent" name="percentFixed" data-id="percent" required="required" value="">
					<label class="ml-1 mb-0" for="_percent">Percent</label>
					<input class="form-check-input ml-3" onchange="GroupPromotion.showMaxDiscount()" data-focus=" " type="radio" id="_fixed" name="percentFixed" data-id="fixed">
					<label class="ml-1 mb-0" for="_fixed">Fixed</label>
				</div>
			</div>

			<div class="row m-1">
				<div class="col-2" data-id="discountText">Discount</div>
				<div class="col-3"><input data-focus=" " data-id="discount" style="max-width:80px;" type="number" value="" class="form-control form-control-sm " placeholder="" min=1></div>
				<input type="hidden" data-id="percentDiscount" data-field="percentDiscount" value="">
				<input type="hidden" data-id="fixedDiscount" data-field="fixedDiscount" value="0">
				<div class="col-2">Max.Discount</div>
				<div class="col-3"><input data-focus=" " data-field="maxDiscount" data-id="maxDiscount" style="max-width:80px;" type="number" value="" class="form-control form-control-sm"></div>
			</div>


			<div class="row m-1">
				<div class="col-2">Bonuscard Required.</div>
				<div class="col-3"><input data-focus=" " data-id="bonusCardRequired" data-field="bonusCardRequired" style="" type="checkbox"></div>
				<div class="col-2">Coupon Code</div>
				<div class="col-3"><input data-focus=" " data-id="couponCode" data-field="couponCode" style="max-width:120px;" type="number" value="" class="form-control form-control-sm" placeholder=""></div>
			</div>


			<div class="row m-1">
				<div class="col-2">Valid From</div>
				<div class="col-3"><input data-focus="" data-first-focus="" class="form-control" style="" type="date" data-id="validFrom" data-field="validFrom" value=<?php echo date('Y-m-d'); ?>></div>
				<div class="col-2">Valid UpTo</div>
				<div class="col-3"><input data-focus="" class="form-control" style="" type="date" data-id="validTo" data-field="validTo" value=<?php echo date('Y-m-d', strtotime(' +7 day')); ?>></div>
			</div>

	</div>


	<!-- TABLE -->
	<div data-id="tableContainerParent" class="col-8">
		<div data-id="promoTableContainer" data-focus-name="table" data-focus=" " class="mx-0" style="height:460px; overflow-y:hide;"></div>

		<div class="col-4" style="">

			<button data-id="save" type="button" class="btn btn-success">Save</button>
			<button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
			<button data-id="delete_" type="button" class="btn btn-danger">Delete</button>
			<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
				Indicates a successful action
			</div>
		</div>
	</div>


</div>


<style>
	/* Chrome, Safari, Edge, Opera */
	input::-webkit-outer-spin-button,
	input::-webkit-inner-spin-button {
		-webkit-appearance: none;
		margin: 0;
	}

	/* Firefox */
	input[type=number] {
		-moz-appearance: textfield;
	}
</style>

<script>
	var GroupPromotion = new DataForm("GroupPromotion");

	GroupPromotion.onSInstanceState = function() {
		this.vs = this.table.getVerticalScroll();
	}

	GroupPromotion.onRestoreInstanceState = function() {
		this.table.redraw(true);
		this.table.setVerticalScroll(Number(this.vs));

	}

	GroupPromotion.onS = function() {
		this.save.onclick(null, null);
	};

	GroupPromotion.onCancel = function() {
		if (this.hasChanges() && confirm("Save Changes?")) {
			GroupPromotion.save.onclick(null, function() {
				eventStack.restoreState()
			});
			return false;

		} else
			return true;
	};

	GroupPromotion.hasChanges = function() {
		GroupPromotion.newTableData = this.table.getData();
		var ret1 = Object.arrayEquals(GroupPromotion.newTableData, GroupPromotion.prevTableData);
		if (!ret1)
			return true;
		else
			return false;
	}

	var validate = function(cell, value) {
		var field = cell.getField();
		if (field == "threshQuantity") {
			if (cell.getRow().getData().filled && Number(value) < 1) {
				str = field + " can't be zero or negative";
				GroupPromotion.showError(str);
				return false;
			}
		}
		return true;
	}


	GroupPromotion.clearForm = function() {
		GroupPromotion.nameEditorParams.values = [];
		this.fillDummyData();
		GroupPromotion.itemsInGroupPromotion = {};

	};

	GroupPromotion.fillDummyData = function() {
		var rows = [];
		for (var i = 1; i < 11; i++)
			rows.push({
				serialNumber: "",
				name: "",
				price: "",
				threshQuantity: "",
				validFrom: "",
				valid: "",
				ac: "",
				id: "",
				filled: false
			});
		GroupPromotion.table.setData(rows);
		GroupPromotion.newTableData = JSON.parse(JSON.stringify(rows));
		GroupPromotion.prevTableData = JSON.parse(JSON.stringify(rows));
	}


	GroupPromotion.getFilledGroupTableData = function() {
		var _data = [];
		var row;
		var currentData = GroupPromotion.table.getData();
		var rowsCount = currentData.length;
		for (var i = 0; i < rowsCount; i++)
			if (currentData[i].filled) {
				row = {};
				Object.assign(row, currentData[i]);
				row.transactionType = 1;
				_data.push(row);
			}
		return _data;
	}

	GroupPromotion.getFilledGroupTableDataCount = function() {
		var currentData = GroupPromotion.table.getData();
		var count = Number(0);
		currentData.forEach(function(row) {
			if (row.filled)
				count++;
		});
		return count;
	}

	GroupPromotion.newPromo = function() {
		GroupPromotion.clearForm();
		this.focus();
		this.showShortcutBanner({
			"Alt + S": "Save",
			"Alt + L": "Account Legder",
			"right Click": "Toggle Promo/Return"
		}, "new sale");

		GroupPromotion.nameEditorParams.values = [];

		this.save.innerHTML = "save";
		this.title.innerHTML = "NEW GROUP PROMOTION";
		GroupPromotion.delete_._hide();

		GroupPromotion.save.onclick = function(e, callback) {
			GroupPromotion.savePromo(callback);
		};

	}

	GroupPromotion.editPromo = function(obj) {
		this.showShortcutBanner({
			"Alt + S": "Update",
			"Alt + P": "Print",
			"Alt + L": "Account Legder",
			"right Click": "Toggle Promo/Return"
		});
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getgrouppromotions&vno=" + obj, {})
				.then(function(response) {
					if (response.status)
						GroupPromotion.editPromo(response);
					else {
						/*DAR this error should be dispalyed in a a global message box */
						GroupPromotion.newPromo();
						GroupPromotion.showError(response.message);
						setTimeout(function() {
							eventStack.restoreState();
						}, 500);
					}
				}).catch(function(e) {
					console.log(e);
				});
			return;
		}
		GroupPromotion.clearForm();

		this.save.innerHTML = "Update";
		this.title.innerHTML = "UPDATE GROUP PROMOTION";
		GroupPromotion.delete_.style.display = "inline-block";
		GroupPromotion.save.onclick = function(e, callback) {
			GroupPromotion.updatePromo(callback);
		};

		this.nameEditorParams.values = [];


		var groupPromotion, itemsIngroupPromotion;
		groupPromotion = obj.groupPromotion[0];
		itemsIngroupPromotion = obj.detail;

		itemsIngroupPromotion.forEach(function(e) {
			e.filled = true;
			e.ac = "";
		});

		for (var i = itemsIngroupPromotion.length; i < 11; i++)
			itemsIngroupPromotion.push({
				groupId: groupPromotion.id,
				serialNumber: "",
				name: "",
				price: "",
				threshQuantity: "",
				validFrom: "",
				valid: "",
				ac: "",
				id: "",
				filled: false
			});

		GroupPromotion.table.setData(itemsIngroupPromotion);

		GroupPromotion.newTableData = JSON.parse(JSON.stringify(GroupPromotion.table.getData()));
		GroupPromotion.prevTableData = JSON.parse(JSON.stringify(GroupPromotion.table.getData()));

		GroupPromotion.delete_.onclick = function() {
			GroupPromotion.deletePromo(sale.id);
		}
	}

	GroupPromotion.savePromo = function(callback) {
		if (GroupPromotion.LOCKED)
			return;
		var amount = Number(GroupPromotion.getGroupAmountOfGroupTable());
		var totalDiscount = Number(GroupPromotion.getTotalDiscount());
		if (!groupPromotionData) {
			GroupPromotion.showError("Please specify Promotion Name");

			return;
		}

		var groupPromotionData = {
			description: groupPromotio.description,
			percentDiscount: groupPromotio.percentDiscount,
			fixedDiscount: groupPromotio.fixedDiscount,
			maxDiscount: groupPromotio.maxDiscount,
			bonusCardRequired: groupPromotio.bonusCardRequired,
			couponCode: groupPromotio.couponCode,
			validFrom: groupPromotio.validFrom,
			validTo: groupPromotio.validTo
		};
		var itemsIngroupPromotionData = [];

		var data = GroupPromotion.getFilledGroupTableData();
		data.forEach(function(row) {
			var obj = {
				serialNumber: "",
				itemId: row.itemId,
				threshQuantity: row.threshQuantity,
				validFrom: row.validFrom,
				validTo: row.validTo
			};
			itemsIngroupPromotionData.push(obj);
		});


		var totalData = {
			groupPromotion: JSON.stringify(groupPromotionData),
			itemsIngroupPromotion: JSON.stringify(itemsIngroupPromotionData)

		};

		if (groupTableData.length == 0) {
			this.showError("Empty Table!");
			return;
		}

		GroupPromotion.sendJSON("../functions.php?action=savegrouppromo", totalData)
			.then(function(response) {
				if (response.status) {
					GroupPromotion.showSuccess(response.message);
					//GroupPromotion.invoice.value = response.vno;
					if (confirm("Print voucher?")) {
						GroupPromotion.onP(buttonText);
					}
					GroupPromotion.newPromo();
					if (callback)
						callback();

				} else
					GroupPromotion.showError(response.message);
			}).catch(function(e) {
				console.log(e);
			});
	}

	GroupPromotion.updatePromo = function(callback) {

		if (GroupPromotion.LOCKED)
			return;

		GroupPromotion.newTableData = this.table.getData();
		//DAR Find if the promotion details or any thing in the table have changed 


		var groupPromotionData = {
			description: groupPromotio.description,
			percentDiscount: groupPromotio.percentDiscount,
			fixedDiscount: groupPromotio.fixedDiscount,
			maxDiscount: groupPromotio.maxDiscount,
			bonusCardRequired: groupPromotio.bonusCardRequired,
			couponCode: groupPromotio.couponCode,
			validFrom: groupPromotio.validFrom,
			validTo: groupPromotio.validTo
		};


		var itemsIngroupPromotions = [];

		table.forEach(function(r) {
			var d = r;
			var obj = {
				promoId: d.promoId,
				serialNumber: d.serialNumber,
				itemId: d.itemId,
				threshQuantity: d.threshQuantity,
				validFrom: d.validFrom,
				validTo: d.validTo
			};
			itemsIngroupPromotions.push(obj);
		});

		var totalData = {
			groupPromotion: JSON.stringify(groupPromotionData),
			itemsIngroupPromotion: JSON.stringify(itemsIngroupPromotionData)

		};

		GroupPromotion.sendJSON("../functions.php?action=updategrouppromo", totalData)
			.then(function(response) {
				if (response.status) {
					GroupPromotion.showSuccess(response.message);
					GroupPromotion.newPromo();
				} else
					GroupPromotion.showError(response.message);
			}).catch(function(e) {
				console.log(e);
			});
	};

	GroupPromotion.deletePromo = function(vno) {
		if (confirm("Delete Promo?"))
			GroupPromotion.sendJSON("../functions.php?action=deletegrouppromo&vno=" + vno, {})
			.then(function(response) {
				if (response.status) {
					GroupPromotion.clearForm();
					GroupPromotion.cancel.click();

				} else
					GroupPromotion.showError(response.message);
			}).catch(function(err) {
				console.log(err)
			});
	};

	GroupPromotion.init = function() {
		this.tabRef = SideBar.group;

		GroupPromotion.cancel.onclick = function() {
			if (eventStack.restoreState())
				GroupPromotion.clearForm();
		};

		var clearNotFilledFormatter = function(cell, formatterParams, onRendered) {
			var rowData = cell.getRow().getData();
			if (rowData.filled)
				return cell.getValue();
			else
				return "";
		};

		var nameEditorParams;
		nameEditorParams = {
			showListOnEmpty: true,
			freetext: false,
			allowEmpty: true,
			searchFunc: function(term, values) {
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
				if (GroupPromotion.prevTerm != term) {
					GroupPromotion.prevTerm = term;
					GroupPromotion.queryServer("../functions.php?action=getitemlistname&key=" + term)
						.then(function(response) {
							var obj = JSON.parse(response);
							if (obj.status) {
								if (obj.values.length > 0) {
									// _this.values=obj.values;
									obj.values.forEach(function(r) {
										r.value = r.name;
										r.label = r.name;
									});
									_this.refreshList(obj.values);
									// GroupPromotion.table.updateColumnDefinition("name",GroupPromotion.table.getColumnDefinitions()[1]);
								}
							} else
								GroupPromotion.showError(obj.message);

						}).catch(function(errorCode) {});
				}
				return matches;
			},
			searchingPlaceholder: "Filtering ...",
			values: [],
			highlightFirst: true
		};

		GroupPromotion.nameEditorParams = nameEditorParams;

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
				// console.log(e.target.value);
				enteredDate = moment(e.target.value, "YYYY-MM-DD").format("YYYYMMDD");
				today = moment(new Date()).format("YYYYMMDD");

				if (enteredDate == "Invalid date") {
					GroupPromotion.showError("Please correct date");
					editor.focus();
					//  successFunc(e);
					//  cell.nav().next();
				} else if (enteredDate < today) {
					GroupPromotion.showError("dates cannot be in past");
					editor.focus();
				} else {
					successFunc(e);
					cell.nav().next();
				}


			}
			editor.addEventListener("blur", function(e) {
				validate(e);


			}); //successFunc
			// editor.addEventListener("change", function(e){console.log("ch")});

			return editor;
		}



		var editProductCheck = function(cell) {
			if (!cell.getRow().getPosition())
				return true;
			else {
				var data = cell.getRow().getPrevRow().getData();
				if (data.filled == true)
					return true;
			}
			return false;
		}


		var editCheck = function(cell) {
			var data = cell.getRow().getData();
			return data.filled; // only allow other cells of the row to be  edited if account is filled
		}



		this.table = new Tabulator(this.promoTableContainer, {
			layout: "fitColumns",
			columnDefaults:{
				headerSort: false,
   			 },
			height: "70%",

			columns: [{
					title: "Serial</br>Numbers",
					field: "serialNumber",
					headerSort: false,
					width: 10,
					formatter: "rownum"
				},
				{
					title: "Product</br>Name",
					field: "name",
					editable: editProductCheck,
					editor: "autocomplete",
					cellEdited: function(cell) {
						var selectedItem = cell.getColumn().getDefinition().editorParams.selectedItem;
						this.updateRow(cell.getRow(), {
							filled: true,
							threshQuantity: 1,
							validFrom: moment(new Date()).format("DD-MMM-YYYY"),
							validTo: moment(new Date()).add(7, 'day').format("DD-MMM-YYYY"),
							itemId: selectedItem.id,
							price: selectedItem.salesPrice,

						});

						Editors.paintRow(cell.getRow(), cell);
						cell.nav().next();

					},
					cellEditCancelled: function(cell) {
						if (cell.getRow().getData().filled && cell.getValue() && cell.getValue().length > 0)
							cell.nav().next();
					},
					editorParams: nameEditorParams,
				},

				{
					title: "Price",
					field: "price",
					width: 90,
					headerSort: false,
					hozAlign: "right",
				},
				{
					title: "Thresh</br>Qty.",
					field: "threshQuantity",
					width: 60,
					headerSort: false,
					hozAlign: "right",
					editable: editCheck,
					editor: Editors.input,
					formatter: clearNotFilledFormatter,
					validator: [{
						type: validate
					}],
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
					width: 160,
					headerSort: false,
					editable: editCheck,
					editor: dateEditor,
					formatter: clearNotFilledFormatter

				},
				{
					title: "Valid To",
					field: "validTo",
					width: 160,
					headerSort: false,
					editable: editCheck,
					editor: dateEditor,
					formatter: clearNotFilledFormatter
				},
				{
					title: "",
					field: "ac",
					width: 40,
					headerSort: false,
					formatter: function(cell, formatterParams, onRendered) {
						var rowData = cell.getRow().getData();
						var p = document.createElement("span");
						p.setAttribute("class", "text-danger");
						p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
						p.onclick = function(e) {
							if (GroupPromotion.getFilledGroupTableDataCount() <= 1 && rowData.serialNumber) {
								GroupPromotion.delete_.click();
								return;
							} else if (GroupPromotion.getFilledGroupTableDataCount() <= 1) {
								GroupPromotion.fillDummyData();
								return;
							}

							if (rowData.serialNumber) {
								GroupPromotion.itemsInGroupPromotion[rowData.serialNumber] = rowData.serialNumber;

							}
							cell.getTable().deleteRow(cell.getRow());
							if (rowData.transactionId) //DAR why should we add a record with transactionId
								cell.getTable().addRow({
									transactionId: rowData.transactionId,
									serialNumber: "",
									type: "",
									name: "",
									threshQuantity: 0,
									unit: 1,
									orgPrice: 0,
									overridenPrice: 0,
									amount: 0,
									ac: "",
									id: "",
									filled: false
								});
							else
								cell.getTable().addRow({
									serialNumber: "",
									type: "",
									name: "",
									threshQuantity: 0,
									unit: 1,
									orgPrice: 0,
									overridenPrice: 0,
									amount: 0,
									ac: "",
									id: "",
									filled: false
								});

						}
						if (rowData.filled)
							return p;
						else
							return "";
					}
				},
			]
		});


	}; // End of init function 	
</script>