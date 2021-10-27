<?php
if (!isset($include_all))
	exit();
?>
<div id="ReceiptPromotion" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD NEW RECEIPT Promotion</b>
			</div>
		</div>

		<fieldset class="card px-2 pb-2" style="">
			<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions Details </legend>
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
					<input class="form-check-input ml-2" type="radio" onchange="ReceiptPromotion.showMaxDiscount()" data-focus=" " id="_percent" name="percentFixed" data-id="percent" required="required" value="">
					<label class="ml-1 mb-0" for="_percent">Percent</label>
					<input class="form-check-input ml-3" onchange="ReceiptPromotion.showMaxDiscount()" data-focus=" " type="radio" id="_fixed" name="percentFixed" data-id="fixed">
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
				<button data-focus=" " data-id="save" onclick="ReceiptPromotion.savePromo();" type="button" class="btn btn-success">Save</button>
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
	var ReceiptPromotion = new DataForm("ReceiptPromotion");

	(
		function() {
			//ReceiptPromotion.onS = function() {
			//	this.save.onclick();
			//	}
			ReceiptPromotion.onCancel = function() {
				if (this.hasChanges()) {
					if (confirm("Save Changes?")) {
						this.save.click();
						return false;
					} else
						return true;
				}
				return true;
			}

			ReceiptPromotion.init = function() {
				this.tabRef = SideBar.receiptPromotion;

				this.save.onclick = function() {
					ReceiptPromotion.savePromo();
				};

			};
			ReceiptPromotion.newPromo = function() {
				this.save.onclick = function() {
					ReceiptPromotion.savePromo();
				};
				this.maxDiscount._disable();
				ReceiptPromotion.delete._hide();

				this.discount.value = "";
				this.percent.checked = false;
				this.fixed.checked = false;
				this.bonusCardRequired.checked = false;
				this.clear();
				this.validFrom.value = moment(new Date()).format("YYYY-MM-DD");
				this.validTo.value = moment(new Date()).add(7, 'day').format("YYYY-MM-DD");
				this.setTitle("Add New Receipt Promotion");
				this.save.innerHTML = "Save";
				// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");   
				this.showShortcutBanner({
					"Alt + S": "Save" // Include

				}, "new receipt"); // Exclude
				this.cancel.onclick = function() {
					eventStack.restoreState();
				};

				this.focus();
				this.previousFields = this.getDataFieldsAsObject();

			}
			ReceiptPromotion.editPromo = function(obj) {
				//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Receipt # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
				if (!(obj instanceof Object)) {
					this.sendJSON("../functions.php?action=getreceiptpromotions&id=" + obj, {})
						.then(function(response) {
							if (response.status) {
								ReceiptPromotion.editPromo(response.data[0]);
							} else {
								/*DAR this error should be dispalyed in a a global message box */
								ReceiptPromotion.newPromo();
								ReceiptPromotion.showError(response.message);
								setTimeout(function() {
									eventStack.restoreState();
								}, 500);
							}
						}).catch(function(e) {
							console.log(e)
						});
					return;
				}

				if (obj.fixedDiscount == 0) {
					ReceiptPromotion.discount.value = obj.percentDiscount;
					ReceiptPromotion.maxDiscount.value = obj.percentDiscount;
					ReceiptPromotion.percent.checked = true;
					ReceiptPromotion.showMaxDiscount();
				} else {
					ReceiptPromotion.fixed.value = obj.percentDiscount;
					ReceiptPromotion.fixed.checked = true;
					ReceiptPromotion.showMaxDiscount();
				}
				if (obj.bonusCardRequired == 1)
					ReceiptPromotion.bonusCardRequired.checked = true;
				else
					ReceiptPromotion.bonusCardRequired.checked = false;

				this.populateWith(obj);
				this.save.onclick = function() {
					ReceiptPromotion.updateReceiptPromotion();
				};

				ReceiptPromotion.delete.onclick = function() {
					ReceiptPromotion.deletePromotion(ReceiptPromotion.id.value);
				}

				this.cancel.onclick = function() {
					eventStack.restoreState();
				}
				this.save.innerHTML = "Update";
				this.setTitle("Update Receipt Promotion");
				this.focus();
				ReceiptPromotion.delete.style.display = "inline-block";


				//eventStack.addKeyConfigurationMethod(this, "new account");
				this.showShortcutBanner({
					"Alt + S": "Update"
				});
				this.previousFields = this.getDataFieldsAsObject();
				return;
			}
			ReceiptPromotion.hasChanges = function() {
				return !Object.equals(this.previousFields, this.getDataFieldsAsObject());
			}
			ReceiptPromotion.setTitle = function(t) {
				this.title.innerHTML = t;
			};

			ReceiptPromotion.showMaxDiscount = function() {

				if (ReceiptPromotion.percent.checked == true) {
					this.maxDiscount._enable();
					this.discountText.innerHTML = "% Discount";
				} else {
					this.maxDiscount._disable();
					this.maxDiscount.value = "";
					this.discountText.innerHTML = "Discount Amount";
				}
			}

			ReceiptPromotion.validate = function() {
				var rval = true;
				var $today = moment(new Date()).format("YYYY-MM-DD");
				//var percentFixed = document.getElementsByName("percentFixed");
				if (this.description.value.length == 0) {
					rval = false;
					// alert("Empty Receipt Name");
					ReceiptPromotion.showError("Empty promotion Name");
					this.description.focus();

				} else if (this.threshAmount.value.length == 0) {
					rval = false;
					ReceiptPromotion.showError("Empty threshhold quantity");
					this.threshAmount.focus();
				} else if (Number(this.threshAmount.value < 1)) {
					rval = false;
					ReceiptPromotion.showError("Threshold quantity can not be less than 0");
					this.threshAmount.focus();
				} else if (!((ReceiptPromotion.fixed.checked) || (ReceiptPromotion.percent.checked))) {
					rval = false;
					ReceiptPromotion.showError("Select either percent or fixed discout")
					this.percent.focus();
				} else if (ReceiptPromotion.discount.value.length == 0) {
					rval = false;
					ReceiptPromotion.showError("Please fill discount amount");
					this.discount.focus();
				} else if (Number(ReceiptPromotion.discount.value < 1)) {
					rval = false;
					ReceiptPromotion.showError("Discount can not be less than 0");
					this.discount.focus();
				} else if (ReceiptPromotion.validFrom.value.length == 0) {
					rval = false;
					ReceiptPromotion.showError("Please fill Valid from");
					this.validFrom.focus();
				} else if (ReceiptPromotion.validFrom.value < $today) {
					rval = false;
					ReceiptPromotion.showError("valid From can not be in past!");
					this.validFrom.focus();
				} else if (ReceiptPromotion.validTo.value.length > 0) {
					if (ReceiptPromotion.validTo.value < $today) {
						rval = false;
						ReceiptPromotion.showError("valid to can not be in past!");
						this.validTo.focus();
					} else if (ReceiptPromotion.validFrom.value > ReceiptPromotion.validTo.value) {
						rval = false;
						ReceiptPromotion.showError("Valid from can not be greater than valid to");
						this.validFrom.focus();
					}
				}

				return rval;
			}


			ReceiptPromotion.adjustDiscount = function() {

				if (ReceiptPromotion.percent.checked == true) {
					ReceiptPromotion.percentDiscount.value = ReceiptPromotion.discount.value;
					ReceiptPromotion.fixedDiscount.value = 0;
				} else {
					ReceiptPromotion.fixedDiscount.value = ReceiptPromotion.discount.value;
					ReceiptPromotion.percentDiscount.value = 0;
				}

			};
			ReceiptPromotion.savePromo = function() { //ToDo Fix
				if (!this.validate())
					return;
				this.adjustDiscount();

				var obj = {
					data: ReceiptPromotion.getDataFieldsAsObject()
				};

				this.sendJSON("../functions.php?action=savereceiptpromo", obj)
					.then(function(response) {
							if (response.status) {
								ReceiptPromotion.showSuccess(response.message);
								ReceiptPromotion.newPromo();
							} else
								ReceiptPromotion.showError(response.message);
						}

					).catch(function(e) {
						console.log(e);
					});
				//	ReceiptPromotion.previousFields = ReceiptPromotion.getDataFieldsAsObject();
			}

			ReceiptPromotion.updateReceiptPromotion = function() {
				if (!this.validate())
					return;
				this.adjustDiscount();
				var obj = {
					data: ReceiptPromotion.getDataFieldsAsObject()
				};

				ReceiptPromotion.sendJSON("../functions.php?action=updatereceiptpromo", obj)
					.then(function(response) {
						if (response.status)
							ReceiptPromotion.showSuccess(response.message);
						else
							ReceiptPromotion.showError(response.message);
						ReceiptPromotion.previousFields = ReceiptPromotion.getDataFieldsAsObject();

					}).catch(function(e) {
						console.log(e)
					});

			};
			ReceiptPromotion.deletePromotion = function(id) {

				ReceiptPromotion.sendJSON("../functions.php?action=deletereceiptpromo&id=" + id, {})
					.then(function(response) {
						if (response.status) {
							ReceiptPromotion.showSuccess(response.message);
							eventStack.restoreState();
						} else
							ReceiptPromotion.showError(response.message);
						ReceiptPromotion.previousFields = ReceiptPromotion.getDataFieldsAsObject();

					}).catch(function(e) {
						console.log(e)
					});
			}

		}
	)();
</script>