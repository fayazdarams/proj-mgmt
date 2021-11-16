<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionItem" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-2 pt-1 my-1" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD NEW ITEM Promotion</b>
			</div>
		</div>

		<fieldset class="card px-2 pb-2" style="">
			<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions
				Details </legend>
			<div class="row m-1">
				<div class="col-3">Promotion Name</div>
				<div class="col-9">
					<input data-id="id" data-field="id" type="hidden">

					<input data-id="description" data-focus=" " type="text" data-first-focus=" " type="text"
						data-field="description" required="required" data-trigger="manual" data-toggle="tooltip"
						style="max-width:300px;" autocomplete="google-stop-doing-this"
						class="form-control form-control-sm" placeholder="Promotion Name" value="abc">
				</div>
			</div>

			<div class="row m-1">
				<div class="col-3">Item Name</div>
				<div class="col-3">
					<input data-id="itemId" data-field="itemId" type="hidden">
					<input data-focus="" data-id="itemName" data-autocomplete-key="name"
						data-autocomplete-url="../functions.php?action=getitemlistname&key="
						autocomplete="google-stop-doing-this" style="max-width:300px;" type="text"
						class="form-control form-control-sm" placeholder="">
				</div>
			</div>

			<div class="row m-1">
				<div class="col-3"> ThreshHold Quantity</div>
				<div class="col"><input data-focus=" " data-field="threshQuantity" data-id="threshQuantity"
						style="max-width:50px;" type="number" value="1" class="form-control form-control-sm"
						placeholder="" min=1></div>
			</div>

			<div class="row m-1">
			<div class="col-3">Discount Type</div>
				<div class="col form-check form-check-inline">
						<input class="form-check-input ml-2" type="radio" onchange="PromotionItem.showMaxDiscount()"
							data-focus=" " id="_percent" name="percentFixed" data-id="percent" required="required" value="">
						<label class="ml-1 mb-0" for="_percent">Percent</label>
						<input class="form-check-input ml-3" onchange="PromotionItem.showMaxDiscount()" data-focus=" "
							type="radio" id="_fixed" name="percentFixed" data-id="fixed">
						<label class="ml-1 mb-0" for="_fixed">Fixed</label>
						
				</div>
			</div>

			<div class="row m-1">
				<div class="col-3" data-id="discountText">Discount</div>
				<div class="col"><input data-focus=" " data-id="discount" style="max-width:80px;" type="number"
						value="" class="form-control form-control-sm " placeholder="" min=1></div>
				<input type="hidden" data-id="percentDiscount" data-field="percentDiscount" value="">
				<input type="hidden" data-id="fixedDiscount" data-field="fixedDiscount" value="0">
			</div>

			<div class="row m-1">
				<div class="col-3">Max.Discount</div>
				<div class="col"><input data-focus=" " data-field="maxDiscount" data-id="maxDiscount"
						style="max-width:80px;" type="number" value="" class="form-control form-control-sm"></div>
			</div>


			<div class="row m-1">
				<div class="col-3">Bonuscard Required.</div>
				<div class="col"><input data-focus=" " data-id="bonusCardRequired" data-field="bonusCardRequired"
						style="" type="checkbox"></div>
			</div>

			<div class="row m-1">
				<div class="col-3">Coupon Code</div>
				<div class="col"><input data-focus=" " data-id="couponCode" data-field="couponCode"
						style="max-width:120px;" type="number" value="" class="form-control form-control-sm"
						placeholder=""></div>
			</div>

			<div class="row m-1">
				<div class="col-3">Valid from</div>
				<div class="col"><input data-focus="" class="form-control form-control-sm" style="max-width:170px"
						type="date" data-id="validFrom" data-field="validFrom" value=""></div>
			</div>

			<div class="row m-1">
				<div class="col-3">Valid to</div>
				<div class="col"><input data-focus="" class="form-control form-control-sm" style="max-width:170px"
						type="date" data-id="validTo" data-field="validTo" value=""></div>
			</div>

			<div class="text-center pt-4 pr-4">
				<button data-focus=" " data-id="save" onclick="PromotionItem.savePromo();" type="button"
					class="btn btn-success">Save</button>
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
var PromotionItem = new DataForm("PromotionItem");


PromotionItem.onCancel = function() {

	if (this.hasChanges()) {
		ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
			if (BUTTON == ConfirmForm.BUTTON_YES)
			PromotionItem.save.click();
			else if (BUTTON == ConfirmForm.BUTTON_NO)
				eventStack.restoreState(false);
		});
		return false;
	} else
		return true;
}

PromotionItem.init = function() {
	this.tabRef = SideBar.promotionItem;

	this.save.onclick = function() {
		PromotionItem.savePromo();
	};
	
	var _this = this;
	this.discount.addEventListener("blur", function() {
		if (_this.fixed.checked && _this.itemName.selectedAutocompleteData) {
			var itemPrice = _this.itemName.selectedAutocompleteData.salesPrice;
			if (Number(this.value) >= Number(itemPrice)) {
				//console.log("err");
				_this.showWarning("Discount cannot be greater than item price");
				this.focus();
			}

		}

	});
	


};
PromotionItem.newPromo = function() {
	$("*", "#PromotionItem").prop('disabled', false);
	this.save.onclick = function() {
		PromotionItem.savePromo();
	};
	PromotionItem.delete._hide();
	this.itemName.value = "";
	this.discount.value = "";
	this.fixed.checked = false;
	this.percent.checked = true;
	this.bonusCardRequired.checked = false;
	this.clear();
	this.validFrom.value = moment(new Date()).format("YYYY-MM-DD");
	this.validTo.value = moment(new Date()).add(7, 'day').format("YYYY-MM-DD");
	this.setTitle("Add New Item Promotion");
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
	this.previousFields.discount=this.discount.value;

}
PromotionItem.editPromo = function(obj) {
	//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
	if (!(obj instanceof Object)) {
		this.sendJSON("../functions.php?action=getitempromo&id=" + obj, {})
			.then(function(response) {
				if (response.status) {
					PromotionItem.editPromo(response.data[0]);
				} else {
					/*DAR this error should be dispalyed in a a global message box */
					PromotionItem.newPromo();
					PromotionItem.showError(response.message);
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
	$("*", "#PromotionItem").prop('disabled', false);
	this.itemName._disable();
	this.itemName.value = obj.itemName;

	if (obj.percentDiscount == 0) {
		PromotionItem.discount.value = obj.fixedDiscount;
		PromotionItem.fixed.checked = true;
		PromotionItem.showMaxDiscount();

	} else {
		PromotionItem.discount.value = obj.percentDiscount;
		PromotionItem.percent.checked = true;
		PromotionItem.showMaxDiscount();
	}
	if (obj.bonusCardRequired == 1)
		PromotionItem.bonusCardRequired.checked = true;
	else
		PromotionItem.bonusCardRequired.checked = false;

	this.populateWith(obj);

	if (Number(moment(PromotionItem.validFrom.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
		$("#PromotionItem input").prop('disabled', true);
		if (PromotionItem.validTo.value.length > 0) {
			if (Number(moment(PromotionItem.validTo.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
				PromotionItem.showError("You can not change a closed promotion");
				$("#PromotionItem button").prop('disabled', true);
				PromotionItem.cancel._enable()
			} else {
				PromotionItem.delete._disable();
				PromotionItem.validTo._enable();
			}
		} else {
			PromotionItem.delete._disable();
			PromotionItem.validTo._enable();
		}

	}

	this.save.onclick = function() {
		PromotionItem.updatePromo();
	};

	PromotionItem.delete.onclick = function() {
		ConfirmForm.show("Delete Promotion", "Do you realy want to delete this Promotion?", (BUTTON) => {
			if (BUTTON == ConfirmForm.BUTTON_YES)
				PromotionItem.deletePromotion(PromotionItem.id.value);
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
	PromotionItem.delete.style.display = "inline-block";


	//eventStack.addKeyConfigurationMethod(this, "new account");
	this.showShortcutBanner({
		"Alt+S": "Update"
	});
	this.previousFields = this.getDataFieldsAsObject();
	this.previousFields.discount=this.discount.value;
	return;
}

PromotionItem.hasChanges = function() {
	var currentFields=this.getDataFieldsAsObject();
	currentFields.discount=this.discount.value;
	return !Object.equals(this.previousFields, currentFields);
}
PromotionItem.setTitle = function(t) {
	this.title.innerHTML = t;
};

PromotionItem.showMaxDiscount = function() {

	if (PromotionItem.percent.checked == true) {
		this.maxDiscount._enable();
		this.discountText.innerHTML = "% Discount";
	} else {
		this.maxDiscount._disable();
		this.maxDiscount.value = "";
		this.discountText.innerHTML = "Discount Amount";
	}
}

PromotionItem.validate = function() {
	var rval = true;
	var $today = moment(new Date()).format("YYYYMMDD");
	$validFrom = "";
	$validTo = "";
	if (PromotionItem.validFrom.value.length > 0)
		var $validFrom = moment(PromotionItem.validFrom.value).format("YYYYMMDD");
	else {
		PromotionItem.showError("Please fill Valid from");
		this.validFrom.focus();
		return false;
	}
	if ($validFrom < $today) {
		if (this.validFrom._isEnabled()) {
			rval = false;
			PromotionItem.showError("valid From can not be in past!");
			this.validFrom.focus();
			return false;
		}
	}
	if (PromotionItem.validTo.value.length > 0) {
		var $validTo = moment(PromotionItem.validTo.value).format("YYYYMMDD");
		if ($validTo < $today) {
			rval = false;
			PromotionItem.showError("Valid to can not be in past!");
			this.validTo.focus();
		} else if ($validFrom > $validTo) {
			rval = false;
			PromotionItem.showError("Valid from can not be greater than valid to");
			if (this.validFrom._isEnabled())
				this.validFrom.focus();
			else
				this.validTo.focus();
		}
	}
	if (this.description.value.length == 0) {
		rval = false;
		// alert("Empty Item Name");
		PromotionItem.showError("Empty promotion Name");
		this.description.focus();
	} else if (this.itemName.value.length == 0) {
		rval = false;
		PromotionItem.showError("Empty Item Name");
		this.itemName.focus();
	} else if (this.threshQuantity.value.length == 0) {
		rval = false;
		PromotionItem.showError("Empty threshhold quantity");
		this.threshQuantity.focus();
	} else if (Number(this.threshQuantity.value) < 1) {
		rval = false;
		PromotionItem.showError("Threshold quantity can not be less than 0");
		this.threshQuantity.focus();
	} else if (!((PromotionItem.fixed.checked) || (PromotionItem.percent.checked))) {
		rval = false;
		PromotionItem.showError("Select either percent or fixed discout")
		this.percent.focus();
	} else if (PromotionItem.discount.value.length == 0) {
		rval = false;
		PromotionItem.showError("Please fill discount amount");
		this.discount.focus();
	} else if (Number(PromotionItem.discount.value) < 1) {
		rval = false;
		PromotionItem.showError("Discount can not be less than 0");
		this.discount.focus();
	} else if (Number(PromotionItem.discount.value) > 100) {
		rval = false;
		PromotionItem.showError("Discount can not be more than 100%");
		this.discount.focus();
	} else if (Number(PromotionReceipt.maxDiscount.value) < 0) {
		rval = false;
		PromotionReceipt.showError("Max discount can not be less than 0");
		this.maxDiscount.focus();
	}

	return rval;
}


PromotionItem.adjustDiscount = function() {

	if (PromotionItem.percent.checked == true) {
		PromotionItem.percentDiscount.value = PromotionItem.discount.value;
		PromotionItem.fixedDiscount.value = 0;
	} else {
		PromotionItem.fixedDiscount.value = PromotionItem.discount.value;
		PromotionItem.percentDiscount.value = 0;
	}

};
PromotionItem.savePromo = function() { //ToDo Fix
	if (!this.validate())
		return;
	this.adjustDiscount();
	PromotionItem.itemId.value = PromotionItem.itemName.selectedAutocompleteData.id;


	var obj = {
		data: PromotionItem.getDataFieldsAsObject()
	};

	this.sendJSON("../functions.php?action=saveitempromo", obj)
		.then(function(response) {
				if (response.status) {
					PromotionItem.showSuccess(response.message);
					PromotionItem.newPromo();
				} else
					PromotionItem.showError(response.message);
			}

		).catch(function(e) {
			console.log(e);
		});
	//	PromotionItem.previousFields = PromotionItem.getDataFieldsAsObject();
}

PromotionItem.updatePromo = function() {
	if (!this.validate())
		return;
	this.adjustDiscount();
	var obj = {
		data: PromotionItem.getDataFieldsAsObject()
	};
	obj.data.itemId = this.itemId.value; // PromotionItem.itemName.selectedAutocompleteData.id;
	delete obj.data.itemName;
	PromotionItem.sendJSON("../functions.php?action=updateitempromo", obj)
		.then(function(response) {
			if (response.status)
				PromotionItem.showSuccess(response.message);
			else
				PromotionItem.showError(response.message);
			PromotionItem.previousFields = PromotionItem.getDataFieldsAsObject();
			PromotionItem.previousFields.discount=PromotionItem.discount.value;

		}).catch(function(e) {
			console.log(e)
		});

};
PromotionItem.deletePromotion = function(id) {
	PromotionItem.sendJSON("../functions.php?action=deleteitempromo&id=" + id, {})
		.then(function(response) {
			if (response.status) {
				PromotionItem.showSuccess(response.message);
				eventStack.restoreState();
			} else
				PromotionItem.showError(response.message);
			}).catch(function(e) {
			console.log(e)
		});
}
</script>