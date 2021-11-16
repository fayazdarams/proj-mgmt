<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroup" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-2 pt-1 my-1" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD GROUP Promotion</b>
			</div>
		</div>

		<fieldset class="card px-2 pb-2" style="">
			<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions
				Details </legend>
			<div class="row m-1">
				<div class="col">Promotion Name</div>
				<div class="col-9">
					<input data-id="id" data-field="id" type="hidden">

					<input data-id="description" data-focus=" " type="text" data-first-focus=" " type="text" data-field="description" required="required" data-trigger="manual" data-toggle="tooltip" style="max-width:300px;" autocomplete="google-stop-doing-this" class="form-control form-control-sm" placeholder="Promotion Name" value="abc">
				</div>
			</div>


			<div class="row m-1">
				<div class="col">Group Name</div>
				<div class="col-9">
					<input data-id="groupId" data-field="groupId" type="hidden">
					<input data-focus="" data-id="groupName" data-autocomplete-key="groupName" data-autocomplete-url="../functions.php?action=getgrouplistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="">
				</div>
			</div>

			<div class="row m-1">
				<div class="form-check form-check-inline">
					<div class="col">Discount Type</div>
					<input class="form-check-input ml-2" type="radio" onchange="PromotionGroup.showMaxDiscount()" data-focus=" " id="_percent" name="percentFixed" data-id="percent" required="required" value="">
					<label class="ml-1 mb-0" for="_percent">Percent</label>
					<input class="form-check-input ml-3" onchange="PromotionGroup.showMaxDiscount()" data-focus=" " type="radio" id="_fixed" name="percentFixed" data-id="fixed">
					<label class="ml-1 mb-0" for="_fixed">Fixed</label>
				</div>
			</div>

			<div class="row m-1">
				<div class="col" data-id="discountText">Discount</div>
				<div class="col-9"><input data-focus=" " data-id="discount" style="max-width:80px;" type="number" value="" class="form-control form-control-sm " placeholder="" min=1></div>
				<input type="hidden" data-id="percentDiscount" data-field="percentDiscount" value="">
				<input type="hidden" data-id="fixedDiscount" data-field="fixedDiscount" value="0">
			</div>

			<div class="row m-1">
				<div class="col">Max.Discount</div>
				<div class="col-9"><input data-focus=" " data-field="maxDiscount" data-id="maxDiscount" style="max-width:80px;" type="number" value="" class="form-control form-control-sm"></div>
			</div>


			<div class="row m-1">
				<div class="col">Bonuscard Required.</div>
				<div class="col-9"><input data-focus=" " data-id="bonusCardRequired" data-field="bonusCardRequired" style="" type="checkbox"></div>
			</div>

			<div class="row m-1">
				<div class="col">Coupon Code</div>
				<div class="col-9"><input data-focus=" " data-id="couponCode" data-field="couponCode" style="max-width:120px;" type="number" value="" class="form-control form-control-sm" placeholder=""></div>
			</div>

			<div class="row m-1">
				<div class="col">Valid from</div>
				<div class="col-9"><input data-focus="" class="form-control form-control-sm" style="max-width:170px" type="date" data-id="validFrom" data-field="validFrom" value=""></div>
			</div>

			<div class="row m-1">
				<div class="col">Valid to</div>
				<div class="col-9"><input data-focus="" class="form-control form-control-sm" style="max-width:170px" type="date" data-id="validTo" data-field="validTo" value=""></div>
			</div>

			<div class="text-center pt-4 pr-4">
				<button data-focus=" " data-id="save" onclick="PromotionGroup.savePromo();" type="button" class="btn btn-success">Save</button>
				<button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
				<button data-id="delete" type="button" class="btn btn-danger">Delete</button>
			</div>

			<div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
				Indicates a successful action
			</div>
		</fieldset>

	</div>
</div>

<script>
	var PromotionGroup = new DataForm("PromotionGroup");


	PromotionGroup.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					PromotionGroup.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
			return false;
		} else
			return true;
	}

	PromotionGroup.init = function() {
		this.tabRef = SideBar.promotionGroup;

		this.save.onclick = function() {
			PromotionGroup.savePromo();
		};

	};
	PromotionGroup.newPromo = function() {
		this.save.onclick = function() {
			PromotionGroup.savePromo();
		};
		$("*", "#PromotionGroup").prop('disabled', false);
		PromotionGroup.delete._hide();
		this.discount.value = "";
		this.percent.checked = true;
		this.fixed.checked = false;
		this.groupName.value = "";
		this.groupName._enable();
		this.bonusCardRequired.checked = false;
		this.clear();
		this.validFrom.value = moment(new Date()).format("YYYY-MM-DD");
		this.validTo.value = moment(new Date()).add(7, 'day').format("YYYY-MM-DD");
		this.setTitle("Add New Group Promotion");
		this.save.innerHTML = "Save";
		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");   
		this.showShortcutBanner({
			"Alt+S": "Save" // Include

		}, "new item"); // Exclude
		this.cancel.onclick = function() {
			eventStack.restoreState();
		};

		this.focus();
		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.discount = this.discount.value;


}
PromotionGroup.editPromo = function(obj) {

	//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
	if (!(obj instanceof Object)) {
		this.sendJSON("../functions.php?action=getgrouppromo&id=" + obj, {})
			.then(function(response) {
				if (response.status) {
					PromotionGroup.editPromo(response.data[0]);
				} else {
					/*DAR this error should be dispalyed in a a global message box */
					PromotionGroup.newPromo();
					DataForm.showError(response.message);
					setTimeout(function() {
						eventStack.restoreState();
					}, 500);
				}
			}).catch(function(e) {
				console.log(e)
			});
		return;
	}
	PromotionGroup.editPromo = function(obj) {

		//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getgrouppromo&id=" + obj, {})
				.then(function(response) {
					if (response.status) {
						PromotionGroup.editPromo(response.data[0]);
					} else {
						/*DAR this error should be dispalyed in a a global message box */
						PromotionGroup.newPromo();
						DataForm.showError(response.message);
						setTimeout(function() {
							eventStack.restoreState();
						}, 500);
					}
				}).catch(function(e) {
					console.log(e)
				});
			return;
		}

		var $today = moment(new Date()).format("YYYYMMDD");
		$("*", "#PromotionGroup").prop('disabled', false);
		this.groupName._disable();
		this.groupName.value = obj.groupName;

		if (obj.percentDiscount == 0) {
			PromotionGroup.discount.value = obj.fixedDiscount;
			PromotionGroup.fixed.checked = true;
			PromotionGroup.showMaxDiscount();
		} else {
			PromotionGroup.discount.value = obj.percentDiscount;
			PromotionGroup.percent.checked = true;
			PromotionGroup.showMaxDiscount();
		}
		if (obj.bonusCardRequired == 1)
			PromotionGroup.bonusCardRequired.checked = true;
		else
			PromotionGroup.bonusCardRequired.checked = false;

		this.populateWith(obj);

		if (Number(moment(PromotionGroup.validFrom.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
			$("#PromotionGroup input").prop('disabled', true);
			console.log("I am Here");
			if (PromotionGroup.validTo.value.length > 0) {
				if (Number(moment(PromotionGroup.validTo.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
					DataForm.showError("You can not change a closed promotion");
					$("#PromotionGroup button").prop('disabled', true);
					PromotionGroup.cancel._enable()
				} else {
					PromotionGroup.delete._disable();
					PromotionGroup.validTo._enable();
				}
			} else {
				PromotionGroup.delete._disable();
				PromotionGroup.validTo._enable();
			}

		}


		this.save.onclick = function() {
			PromotionGroup.updatePromo();
		};

		PromotionGroup.delete.onclick = function() {

			ConfirmForm.show("Delete Promotion", "Do you realy want to delete this Promotion?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					PromotionGroup.deletePromotion(PromotionGroup.id.value);
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
		}

		this.cancel.onclick = function() {
			eventStack.restoreState();
		}
		this.save.innerHTML = "Update";
		this.setTitle("Update Item Promotion");
		this.focus();
		PromotionGroup.delete.style.display = "inline-block";


		//eventStack.addKeyConfigurationMethod(this, "new account");
		this.showShortcutBanner({
			"Alt+S": "Update"
		});
		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.discount = this.discount.value;
		return;
	}
	PromotionGroup.hasChanges = function() {
		var currentFields = this.getDataFieldsAsObject();
		currentFields.discount = this.discount.value;
		return !Object.equals(this.previousFields, currentFields);

	}
	PromotionGroup.setTitle = function(t) {
		this.title.innerHTML = t;
	};

	PromotionGroup.showMaxDiscount = function() {

		if (PromotionGroup.percent.checked == true) {
			this.maxDiscount._enable();
			this.discountText.innerHTML = "% Discount";
		} else {
			this.maxDiscount._disable();
			this.maxDiscount.value = "";
			this.discountText.innerHTML = "Discount Amount";
		}
	}

	PromotionGroup.validate = function() {
		var rval = true;
		var $today = moment(new Date()).format("YYYYMMDD");
		$validFrom = "";
		$validTo = "";
		if (PromotionGroup.validFrom.value.length > 0)
			var $validFrom = moment(PromotionGroup.validFrom.value).format("YYYYMMDD");
		else {
			DataForm.showError("Please fill Valid from");
			this.validFrom.focus();
			return false;
		}
		if ($validFrom < $today) {
			if (this.validFrom._isEnabled()) {
				rval = false;
				DataForm.showError("valid From can not be in past!");
				this.validFrom.focus();
				return false;
			}
		}
		if (PromotionGroup.validTo.value.length > 0) {
			var $validTo = moment(PromotionGroup.validTo.value).format("YYYYMMDD");
			if ($validTo < $today) {
				rval = false;
				DataForm.showError("Valid to can not be in past!");
				this.validTo.focus();
			} else if ($validFrom > $validTo) {
				rval = false;
				DataForm.showError("Valid from can not be greater than valid to");
				if (this.validFrom._isEnabled())
					this.validFrom.focus();
				else
					this.validTo.focus();
			}
		}
		if (this.description.value.length == 0) {
			rval = false;
			// alert("Empty Item Name");
			DataForm.showError("Empty promotion Name");
			this.description.focus();
		} else if (this.groupName.value.length == 0) {
			rval = false;
			DataForm.showError("Empty Item Name");
			this.groupName.focus();
		} else if (!((PromotionGroup.fixed.checked) || (PromotionGroup.percent.checked))) {
			rval = false;
			DataForm.showError("Select either percent or fixed discout")
			this.percent.focus();
		} else if (PromotionGroup.discount.value.length == 0) {
			rval = false;
			DataForm.showError("Please fill discount amount");
			this.discount.focus();
		} else if (Number(PromotionGroup.discount.value) < 1) {
			rval = false;
			DataForm.showError("Discount can not be less than 0");
			this.discount.focus();
		} else if (Number(PromotionGroup.discount.value) > 100) {
			rval = false;
			DataForm.showError("Discount can not be more than 100%");
			this.discount.focus();
		} else if (Number(PromotionReceipt.maxDiscount.value) < 0) {
			rval = false;
			PromotionReceipt.showError("Max discount can not be less than 0");
			this.maxDiscount.focus();
		}

		return rval;
	}



	PromotionGroup.adjustDiscount = function() {

		if (PromotionGroup.percent.checked == true) {
			PromotionGroup.percentDiscount.value = PromotionGroup.discount.value;
			PromotionGroup.fixedDiscount.value = 0;
		} else {
			PromotionGroup.fixedDiscount.value = PromotionGroup.discount.value;
			PromotionGroup.percentDiscount.value = 0;
		}

	};
	PromotionGroup.savePromo = function() { //ToDo Fix
		if (!this.validate())
			return;
		this.adjustDiscount();

		PromotionGroup.groupId.value = PromotionGroup.groupName.selectedAutocompleteData.id;


		var obj = {
			data: PromotionGroup.getDataFieldsAsObject()
		};

		obj.data.groupId = this.groupId.value; //DAR What is this

		this.sendJSON("../functions.php?action=savegrouppromo", obj)
			.then(function(response) {
					if (response.status) {
						DataForm.showSuccess(response.message);
						PromotionGroup.newPromo();
					} else
						DataForm.showError(response.message);
				}

			).catch(function(e) {
				console.log(e);
			});
		//	PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();
	}

	PromotionGroup.updatePromo = function() {
		if (!this.validate())
			return;
		this.adjustDiscount();
		var obj = {
			data: PromotionGroup.getDataFieldsAsObject()
		};
		obj.data.groupId = this.groupId.value;
		delete obj.data.groupName;
		PromotionGroup.sendJSON("../functions.php?action=updategrouppromo", obj)
			.then(function(response) {
				if (response.status)
					DataForm.showSuccess(response.message);
				else
					DataForm.showError(response.message);
				PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();
				PromotionGroup.previousFields.discount = PromotionGroup.discount.value;

			}).catch(function(e) {
				console.log(e)
			});

	};
	PromotionGroup.deletePromotion = function(id) {

		PromotionGroup.sendJSON("../functions.php?action=deletegrouppromo&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					eventStack.restoreState();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}
</script>