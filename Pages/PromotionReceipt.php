<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionReceipt" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-2 pt-1 my-1" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD NEW RECEIPT Promotion</b>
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
				<div class="col"> ThreshHold Amount</div>
				<div class="col-9"><input data-focus=" " data-field="threshAmount" data-id="threshAmount" style="max-width:50px;" type="number" value="1" class="form-control form-control-sm" placeholder="" min=1></div>
			</div>

			<div class="row m-1">
				<div class="form-check form-check-inline">
					<div class="col">Discount Type</div>
					<input class="form-check-input ml-2" type="radio" onchange="PromotionReceipt.showMaxDiscount()" data-focus=" " id="_percent" name="percentFixed" data-id="percent" required="required" value="">
					<label class="ml-1 mb-0" for="_percent">Percent</label>
					<input class="form-check-input ml-3" onchange="PromotionReceipt.showMaxDiscount()" data-focus=" " type="radio" id="_fixed" name="percentFixed" data-id="fixed">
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
				<button data-focus=" " data-id="save" onclick="PromotionReceipt.savePromo();" type="button" class="btn btn-success">Save</button>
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
	var PromotionReceipt = new DataForm("PromotionReceipt");

	PromotionReceipt.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					PromotionReceipt.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
			return false;
		} else
			return true;
	}


	PromotionReceipt.init = function() {
		this.tabRef = SideBar.promotionReceipt;

		this.save.onclick = function() {
			PromotionReceipt.savePromo();
		};

	};
	PromotionReceipt.newPromo = function() {
		this.save.onclick = function() {
			PromotionReceipt.savePromo();
		};
		$("*", "#PromotionReceipt").prop('disabled', false);

		PromotionReceipt.delete._hide();
		this.discount.value = "";
		this.percent.checked = true;
		this.fixed.checked = false;
		this.bonusCardRequired.checked = false;
		this.clear();
		this.validFrom.value = moment(new Date()).format("YYYY-MM-DD");
		this.validTo.value = moment(new Date()).add(7, 'day').format("YYYY-MM-DD");
		this.setTitle("Add New Receipt Promotion");
		this.save.innerHTML = "Save";
		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");   
		this.showShortcutBanner({
			"Alt+S": "Save" // Include

		}, "new receipt"); // Exclude
		this.cancel.onclick = function() {
			eventStack.restoreState();
		};

		this.focus();

		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.discount = this.discount.value;

	}
	PromotionReceipt.editPromo = function(obj) {
		//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Receipt # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getreceiptpromo&id=" + obj, {})
				.then(function(response) {
					console.l
					if (response.status) {
						PromotionReceipt.editPromo(response.data[0]);
					} else {
						/*DAR this error should be dispalyed in a a global message box */
						PromotionReceipt.newPromo();
						PromotionReceipt.showError(response.message);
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
		$("*", "#PromotionReceipt").prop('disabled', false);
		if (obj.fixedDiscount == 0) {
			PromotionReceipt.discount.value = obj.percentDiscount;
			PromotionReceipt.maxDiscount.value = obj.percentDiscount;
			PromotionReceipt.percent.checked = true;
			PromotionReceipt.showMaxDiscount();
		} else {
			PromotionReceipt.fixed.value = obj.percentDiscount;
			PromotionReceipt.fixed.checked = true;
			PromotionReceipt.showMaxDiscount();
		}
		if (obj.bonusCardRequired == 1)
			PromotionReceipt.bonusCardRequired.checked = true;
		else
			PromotionReceipt.bonusCardRequired.checked = false;

		this.populateWith(obj);

		if (Number(moment(PromotionReceipt.validFrom.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
			$("#PromotionReceipt input").prop('disabled', true);
			if (PromotionReceipt.validTo.value.length > 0) {
				if (Number(moment(PromotionReceipt.validTo.value, "YYYY-MM-DD").format("YYYYMMDD")) < Number($today)) {
					PromotionReceipt.showError("You can not change a closed promotion");
					$("#PromotionReceipt button").prop('disabled', true);
					PromotionReceipt.cancel._enable()
				} else {
					PromotionReceipt.delete._disable();
					PromotionReceipt.validTo._enable();
				}
			} else {
				PromotionReceipt.delete._disable();
				PromotionReceipt.validTo._enable();
			}

		}

		this.save.onclick = function() {
			PromotionReceipt.updatePromo();
		};

		PromotionReceipt.delete.onclick = function() {
			ConfirmForm.show("Delete Promotion", "Do you realy want to delete this Promotion?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					PromotionReceipt.deletePromotion(PromotionReceipt.id.value);
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
		}


		this.cancel.onclick = function() {
			eventStack.restoreState();
		}
		this.save.innerHTML = "Update";
		this.setTitle("Update Receipt Promotion");
		this.focus();
		PromotionReceipt.delete.style.display = "inline-block";


		//eventStack.addKeyConfigurationMethod(this, "new account");
		this.showShortcutBanner({
			"Alt+S": "Update"
		});
		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.discount = this.discount.value;
		return;
	}
	PromotionReceipt.hasChanges = function() {
		var currentFields = this.getDataFieldsAsObject();
		currentFields.discount = this.discount.value;
		return !Object.equals(this.previousFields, currentFields);
	}
	PromotionReceipt.setTitle = function(t) {
		this.title.innerHTML = t;
	};

	PromotionReceipt.showMaxDiscount = function() {

		if (PromotionReceipt.percent.checked == true) {
			this.maxDiscount._enable();
			this.discountText.innerHTML = "% Discount";
		} else {
			this.maxDiscount._disable();
			this.maxDiscount.value = "";
			this.discountText.innerHTML = "Discount Amount";
		}
	}

	PromotionReceipt.validate = function() {
		var rval = true;
		var $today = moment(new Date()).format("YYYYMMDD");
		$validFrom = "";
		$validTo = "";
		if (PromotionReceipt.validFrom.value.length > 0)
			var $validFrom = moment(PromotionReceipt.validFrom.value).format("YYYYMMDD");
		else {
			PromotionReceipt.showError("Please fill Valid from");
			this.validFrom.focus();
			return false;
		}
		if ($validFrom < $today) {
			if (this.validFrom._isEnabled()) {
				rval = false;
				PromotionReceipt.showError("valid From can not be in past!");
				this.validFrom.focus();
				return false;
			}
		}
		if (PromotionReceipt.validTo.value.length > 0) {
			var $validTo = moment(PromotionReceipt.validTo.value).format("YYYYMMDD");
			if ($validTo < $today) {
				rval = false;
				PromotionReceipt.showError("Valid to can not be in past!");
				this.validTo.focus();
			} else if ($validFrom > $validTo) {
				rval = false;
				PromotionReceipt.showError("Valid from can not be greater than valid to");
				if (this.validFrom._isEnabled())
					this.validFrom.focus();
				else
					this.validTo.focus();
			}
		}
		if (this.description.value.length == 0) {
			rval = false;
			// alert("Empty Item Name");
			PromotionReceipt.showError("Empty promotion Name");
			this.description.focus();
		} else if (this.threshAmount.value.length == 0) {
			rval = false;
			PromotionReceipt.showError("Empty threshhold quantity");
			this.threshQuantity.focus();

		} else if (Number(this.threshAmount.value) < 1) {
			rval = false;
			PromotionReceipt.showError("Threshold quantity can not be less than 0");
			this.threshAmount.focus();

		} else if (!((PromotionReceipt.fixed.checked) || (PromotionReceipt.percent.checked))) {
			rval = false;
			PromotionReceipt.showError("Select either percent or fixed discout")
			this.percent.focus();
		} else if (PromotionReceipt.discount.value.length == 0) {
			rval = false;
			PromotionReceipt.showError("Please fill discount amount");
			this.discount.focus();
		} else if (Number(PromotionReceipt.discount.value) < 1) {
			rval = false;
			PromotionReceipt.showError("Discount can not be less than 0");
			this.discount.focus();
		} else if (Number(PromotionReceipt.discount.value) > 100) {
			rval = false;
			PromotionReceipt.showError("Discount can not be more than 100%");
			this.discount.focus();
		} else if (Number(PromotionReceipt.maxDiscount.value) < 0) {
			rval = false;
			PromotionReceipt.showError("Max discount can not be less than 0");
			this.maxDiscount.focus();
		}

		return rval;
	}


	PromotionReceipt.adjustDiscount = function() {

		if (PromotionReceipt.percent.checked == true) {
			PromotionReceipt.percentDiscount.value = PromotionReceipt.discount.value;
			PromotionReceipt.fixedDiscount.value = 0;
		} else {
			PromotionReceipt.fixedDiscount.value = PromotionReceipt.discount.value;
			PromotionReceipt.percentDiscount.value = 0;
		}

	};
	PromotionReceipt.savePromo = function() { //ToDo Fix
		if (!this.validate())
			return;
		this.adjustDiscount();

		var obj = {
			data: PromotionReceipt.getDataFieldsAsObject()
		};

		this.sendJSON("../functions.php?action=savereceiptpromo", obj)
			.then(function(response) {
					if (response.status) {
						PromotionReceipt.showSuccess(response.message);
						PromotionReceipt.newPromo();
					} else
						PromotionReceipt.showError(response.message);
				}

			).catch(function(e) {
				console.log(e);
			});
		//	PromotionReceipt.previousFields = PromotionReceipt.getDataFieldsAsObject();
	}

	PromotionReceipt.updatePromo = function() {
		if (!this.validate())
			return;
		this.adjustDiscount();
		var obj = {
			data: PromotionReceipt.getDataFieldsAsObject()
		};

		PromotionReceipt.sendJSON("../functions.php?action=updatereceiptpromo", obj)
			.then(function(response) {
				if (response.status)
					PromotionReceipt.showSuccess(response.message);
				else
					PromotionReceipt.showError(response.message);
				PromotionReceipt.previousFields = PromotionReceipt.getDataFieldsAsObject();
				PromotionReceipt.previousFields.discount = PromotionReceipt.discount.value;

			}).catch(function(e) {
				console.log(e)
			});

	};
	PromotionReceipt.deletePromotion = function(id) {

		PromotionReceipt.sendJSON("../functions.php?action=deletereceiptpromo&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					PromotionReceipt.showSuccess(response.message);
					eventStack.restoreState();
				} else
					PromotionReceipt.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}
</script>