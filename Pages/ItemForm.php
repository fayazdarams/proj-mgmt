<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemForm" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-1" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD NEW ITEM </b>
			</div>
		</div>

		<div class="row">
			<div class="col-6">

				<!-- ITEM DETAILS -->
				<fieldset class="card px-2 pb-2" style="">
					<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						Item Details </legend>
					<div class="row m-1">
						<div class="col">
							Name
						</div>
						<div class="col-8">
							<input data-id="id" data-field="id" type="hidden">
							<input data-field="name" data-focus=" " data-first-focus=" " data-trigger="manual" data-toggle="tooltip" data-placement="top" title="Tooltip on left" autocomplete="google-stop-doing-this" data-id="name" type="text" class="form-control form-control-sm" placeholder="Product Name">
						</div>
					</div>

					<div class="row m-1">
						<div class="col">Print Name</div>
						<div class="col-8">
							<input data-field="printName" data-focus=" " data-id="printName" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="Print Name">
						</div>
					</div>

					<div class="row m-1">
						<div class="col">Alias </div>
						<div class="col-8">
							<input data-field="alias" data-focus=" " data-id="alias" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



					<fieldset class="card px-0 pb-2" style="">
						<legend class="ml-0 p-1  text-left card" style="color:#495057; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef">
							Item Description </legend>
						<textarea data-focus=" " data-field="description" data-id="description" style="border-width:0px;" rows=4></textarea>

					</fieldset>

				</fieldset>
				<!-- ITEM DETAILS END -->
				<style type="text/css">
					textarea {
						padding: 4px 6px;
						;
						border: none;
						outline: none;
					}
				</style>


				<!-- UNIT DETAILS -->
				<fieldset class="card px-2 pb-2" style="">
					<legend class="ml-2 px-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						Main Unit Details</legend>

					<div class="row m-1">
						<div class="col-7"> Unit </div>
						<div class="col">
							<select data-field="unitId" data-focus=" " data-id="unit" style="max-width:150px;" class="form-control form-control-sm">
								<?php
								$rs = $u->rawQuery("SELECT * FROM units ORDER BY id");
								while ($row = mysqli_fetch_row($rs)) {
									echo "<option value=$row[0]>" . $row[1] . "</option>";
								}


								?>
							</select>
						</div>
					</div>

					<div class="row m-1">
						<div class="col-8">Opening stock Quantity</div>
						<div class="col">
							<input data-focus=" " data-field="openingStockQuantity" data-id="openingStockQuantity" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col-8">Opening stock(Value)</div>
						<div class="col">
							<input data-focus=" " data-field="openingStockValue" data-id="openingStockValue" style="max-width:80px;" type="number" value="0.0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



				</fieldset>
				<!-- UNIT DETAILS END -->


			</div>

			<div class="col-6">

				<!-- ITEM PRICE INFO  -->
				<fieldset class="card px-2  pb-2" style="">
					<legend class="ml-2  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						Item price Information </legend>
					<div class="row m-1">
						<div class="col-8"> Purchase Price</div>
						<div class="col">
							<input data-focus=" " data-field="purchasePrice" data-id="purchasePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col-8"> Sales Price</div>
						<div class="col">
							<input data-focus=" " data-field="salesPrice" data-id="salesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>


					<div class="row m-1">
						<div class="col-8">MRP. </div>
						<div class="col">
							<input data-focus=" " data-field="mrp" data-id="mrp" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



					<div class="row m-1">
						<div class="col-8">Min Sales Price </div>
						<div class="col">
							<input data-focus=" " data-field="minSalesPrice" data-id="minSalesPrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col-8"> Self Value Price</div>
						<div class="col">
							<input data-focus=" " data-field="selfValuePrice" data-id="selfValuePrice" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



				</fieldset>
				<!--  ITEM PRICE INFO  END -->

				<!-- THRESHOLD  -->
				<fieldset class="card px-2  pb-2" style="">
					<legend class="ml-2 px-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						Other Details</legend>


					<div class="row m-1">
						<div class="col-8">Enable Critical Level</div>
						<div class="col">
							<input data-focus=" " data-id="enableCriticalLevel" type="checkbox" />
						</div>
					</div>


					<div class="row m-1">
						<div class="col-8">Minimum Stock Level(Qty)</div>
						<div class="col">
							<input data-focus=" " data-field="minStockLevel" data-id="minStockLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col-8">Reorder Stock Level(Qty)</div>
						<div class="col">
							<input data-focus=" " data-field="minReorderLevel" data-id="minReorderLevel" disabled="true" style="max-width:80px;" type="number" value="0" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-2">
						<div class="col-8">Shelf Location</div>
						<div class="col-4" style="max-width: 85px;">
							<select onchange="ItemForm.enableDisableShelfNumber()" data-focus=" " class="form-control form-control-sm" id="shelfPrefix" data-id="shelfPrefix">
								<option value=""></option>
							</select>
						</div>
						<div class="col"> <input data-focus="" data-id="shelfNumber" min="1" max="99" autocomplete="google-stop-doing-this" style="max-width: 35px;" type="number" class="form-control form-control-sm" placeholder=""></div>
						<div class="co-1"> <input hidden data-id="shelfLocation" data-field="shelfLocation" min="1" max="99" autocomplete="google-stop-doing-this" style="max-width: 35px;" type="text" class="form-control form-control-sm" placeholder=""></div>
					</div>

					<div class="row m-1">
						<div class="col-8">Product Type</div>
						<div class="col">
							<select data-focus=" " class="form-control form-control-sm" data-id="productType" data-field="productType">
                        	<option value=0>Not a mobile</option>
                        	<option value=1>single sim mobile </option>
							<option value=2>Dual sim mobile</option>
							
                    </select>
						</div>
					</div>

				</fieldset>




				<!--  THRESHOLD  END -->

				<div class="text-center pt-2 pr-4">
					<button data-id="save" data-focus=" " type="button" class="btn btn-success">Save</button>
					<button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
					<button data-id="delete" type="button" class="btn btn-danger">Delete</button>
				</div>
			</div>

		</div>
	</div>


</div>

<script>
	var ItemForm = new DataForm("ItemForm");

	ItemForm.enableDisableShelfNumber = function() {
		if (ItemForm.shelfPrefix.value.length > 0)
			ItemForm.shelfNumber._enable();
		else {
			ItemForm.shelfNumber.value = "";
			ItemForm.shelfNumber._disable();
		}
	}

	ItemForm.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					ItemForm.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
			return false;
		} else
			return true;

	}

	ItemForm.onX = function() {
		this.save.onclick();
	}


	ItemForm.init = function() {
		this.tabRef = SideBar.items;

		this.name.onkeyup = function(e) {
			ItemForm.printName.value = ItemForm.name.value;

		};

		this.enableCriticalLevel.onclick = function() {
			if (this.checked) {
				ItemForm.minStockLevel.removeAttribute("disabled");
				ItemForm.minReorderLevel.removeAttribute("disabled");
			} else {
				ItemForm.minStockLevel.value = "";
				ItemForm.minReorderLevel.value = "";
				ItemForm.minStockLevel.setAttribute("disabled", "true");
				ItemForm.minReorderLevel.setAttribute("disabled", "true");
			}
		};
		this.cancel.onclick = function() {
			eventStack.restoreState();
		};
		this.delete._disable();
		var select = document.getElementById("shelfPrefix");
		var options = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
		for (var i = 0; i < options.length; i++) {
			var opt = options[i];
			var el = document.createElement("option");
			el.textContent = opt;
			el.value = opt;
			select.appendChild(el);
		}
	}

	ItemForm.newItem = function() {
		this.save.onclick = function() {
			ItemForm.saveItem();
		};
		ItemForm.shelfNumber._disable();
		ItemForm.delete._hide();
		this.clear();
		ItemForm.shelfPrefix.value = "";
		ItemForm.shelfNumber.value = "";

		this.setTitle("Add New Item");
		this.save.innerHTML = "Save";
		this.enableCriticalLevel.checked = false;
		ItemForm.minStockLevel.setAttribute("disabled", "true");
		ItemForm.minReorderLevel.setAttribute("disabled", "true");

		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");   
		this.showShortcutBanner({
			"Alt+X": "Save" // Include

		}, "new item"); // Exclude
		this.focus();

		this.previousFields = this.getDataFieldsAsObject();

	}
	ItemForm.editItem = function(obj) {
		this.clear();
		this.showShortcutBanner({
			"Alt+X": "Update" // Include
		}, "new item"); // Exclude
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getitemdetails&id=" + obj, {})
				.then(function(response) {
					if (response.status)
						ItemForm.editItem(response.itemDetails[0]);
					else {
						DataForm.showError(response.message);
						eventStack.restoreState(false);
					}
				}).catch(function(e) {
					console.log(e)
				});
			return;
		}

		this.populateWith(obj);
		this.previousFields = this.getDataFieldsAsObject();
		this.save.innerHTML = "Update";
		this.setTitle("Update Item");
		this.enableCriticalLevel.checked = false;
		ItemForm.minStockLevel.setAttribute("disabled", "true");
		ItemForm.minReorderLevel.setAttribute("disabled", "true");
		ItemForm.shelfPrefix.value = "";
		ItemForm.shelfNumber.value = "";
		ItemForm.shelfNumber.setAttribute("disabled", "true");

		if (obj.shelfLocation) {
			ItemForm.shelfNumber.removeAttribute("disabled");
			ItemForm.shelfPrefix.value = obj.shelfLocation.substring(0, 1);
			ItemForm.shelfNumber.value = obj.shelfLocation.substring(1);
		}
		if (obj.minStockLevel || obj.minReorderLevel) {
			this.enableCriticalLevel.checked = true;
			ItemForm.minStockLevel.removeAttribute("disabled");
			ItemForm.minReorderLevel.removeAttribute("disabled");
		}

		this.focus();
		this.delete.style.display = "inline-block";

		this.save.onclick = function() {
			ItemForm.updateItem();
		};

		ItemForm.delete.onclick = function() {
			ConfirmForm.show("Delete Item", "Do you realy want to delete this Item?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					ItemForm.deleteItem(ItemForm.id.value);
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
		}

	}
	ItemForm.hasChanges = function() {
		ItemForm.shelfLocation.value = ItemForm.shelfPrefix.value + ItemForm.shelfNumber.value;
		return !Object.equals(this.previousFields, this.getDataFieldsAsObject());
	}
	ItemForm.setTitle = function(t) {
		this.title.innerHTML = t;
	};


	ItemForm.validate = function() {
		var rval = true;
		if (this.name.value.length == 0) {
			rval = false;
			// alert("Empty Item Name");
			DataForm.showError("Empty Item Name");
			this.name.focus();
		} else if (this.printName.value.length == 0) {
			rval = false;
			DataForm.showError("Empty printName");
			this.printName.focus();
		} else if (this.openingStockQuantity.value.length == 0) {
			// alert("Empty opening Stock Quantity");
			rval = false;
			DataForm.showError("Empty opening stock quantity");
			this.openingStockQuantity.focus();
		} else if (this.openingStockValue.value.length == 0) {
			rval = false;
			//alert("Empty opening Stock Value");
			DataForm.showError("Empty opening Stock Value");
			this.openingStockValue.focus();
		} else if (this.purchasePrice.value.length == 0) {
			rval = false;
			//alert("Empty purchase Price");
			DataForm.showError("Empty purchase Price");
			this.purchasePrice.focus();
		} else if (this.salesPrice.value.length == 0) {
			rval = false;
			// alert("Empty sales Price");
			DataForm.showError("Empty sales Price");
			this.salesPrice.focus();
		} else if (this.salesPrice.value < this.purchasePrice.value) {
			rval = false;
			// alert("Empty sales Price");
			DataForm.showError("Sales Price can not be lesser than purchase price");
			this.salesPrice.focus();
		} else if (this.enableCriticalLevel.checked) {
			if (this.minStockLevel.value.length == 0 && this.minReorderLevel.value.length == 0) {
				rval = false;
				DataForm.showError("Empty Min Stock Level and Min Reorder Level");
				this.minStockLevel.focus();
			}
		} else if (this.shelfPrefix.value.length > 0) {
			if (this.shelfNumber.value.length == 0) {
				rval = false;
				DataForm.showError("Please fill shelf loccation");
				this.shelfNumber.focus();
			} else if (this.shelfNumber.value < 0 || this.shelfNumber.value > 99) {
				rval = false;
				DataForm.showError("Shelf Number can not be less than 0 and greater than 99");
				this.shelfNumber.focus();
			}
		}

		return rval;

	}


	ItemForm.saveItem = function() { //ToDo Fix
		if (!this.validate())
			return;
		ItemForm.shelfLocation.value = ItemForm.shelfPrefix.value + ItemForm.shelfNumber.value;
		var obj = {
			data: ItemForm.getDataFieldsAsObject()
		};
			console.log(obj);
		this.sendJSON("../functions.php?action=saveitem", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					ItemForm.clear();
					ItemForm.shelfPrefix.value = "";
					ItemForm.shelfNumber.value = "";
					ItemForm.previousFields = ItemForm.getDataFieldsAsObject();
					//ItemForm.notifyTables();
					ItemsTable.notifyDataChanged();
				} else
					DataForm.showError(response.message);

			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});

	}
	
	ItemForm.updateItem = function() {

		ItemForm.shelfLocation.value = ItemForm.shelfPrefix.value + ItemForm.shelfNumber.value;

		if (!ItemForm.hasChanges()) {
			DataForm.showInfo("No Changes!");
			return;
		}
		if (!this.validate())
			return;
		var obj = {
			data: ItemForm.getDataFieldsAsObject()
		};

		ItemForm.sendJSON("../functions.php?action=updateitem", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					ItemForm.name.focus();
					ItemForm.notifyTables();
				} else {
					DataForm.showError(response.message);
				}
				ItemForm.previousFields = ItemForm.getDataFieldsAsObject();

			})
			.catch(function(e) {
				console.log(e)
			});


	};

	ItemForm.deleteItem = function(id) {
		ItemForm.sendJSON("../functions.php?action=deleteitem&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					ItemForm.notifyTables();
					DataForm.showSuccess(response.message);
					eventStack.restoreState();
				} else
					DataForm.showError(response.message);
				ItemForm.previousFields = ItemForm.getDataFieldsAsObject();

			}).catch(function(e) {
				console.log(e)
			});
	}

	ItemForm.notifyTables = function() {
		ItemsTable.notifyDataChanged();
		if (ItemLedger)
			ItemLedger.notifyDataChanged();
		if (SalesTable)
			SalesTable.notifyDataChanged();
		if (PurchaseTable)
			PurchaseTable.notifyDataChanged();
	}
</script>