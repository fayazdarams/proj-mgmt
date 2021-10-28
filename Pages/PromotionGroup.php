<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroup" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD GROUP Promotion</b>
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
				<div class="col">Group Name</div>
				<div class="col-9">
					<input data-id="groupId" data-field="groupId" type="hidden">
					<input data-id="groupName" data-autocomplete-key="description" data-autocomplete-url="../functions.php?action=grouplistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="">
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

	(
		function() {
			//PromotionGroup.onS = function() {
			//	this.save.onclick();
			//	}
			PromotionGroup.onCancel = function() {
				if (this.hasChanges()) {
					if (confirm("Save Changes?")) {
						this.save.click();
						return false;
					} else
						return true;
				}
				return true;
			}

			PromotionGroup.init = function() {
				this.tabRef = SideBar.PromotionGroup;

				this.save.onclick = function() {
					PromotionGroup.savePromo();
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
			PromotionGroup.newPromo = function() {
				this.save.onclick = function() {
					PromotionGroup.savePromo();
				};
				this.maxDiscount._disable();
				PromotionGroup.delete._hide();
				this.discount.value = "";
				this.percent.checked = false;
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
					"Alt + S": "Save" // Include

				}, "new item"); // Exclude
				this.cancel.onclick = function() {
					eventStack.restoreState();
				};

				this.focus();
				this.previousFields = this.getDataFieldsAsObject();

			}
			PromotionGroup.editPromo = function(obj) {
				//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
				if (!(obj instanceof Object)) {
					this.sendJSON("../functions.php?action=getitempromotions&id=" + obj, {})
						.then(function(response) {
							if (response.status) {
								PromotionGroup.editPromo(response.data[0]);
							} else {
								/*DAR this error should be dispalyed in a a global message box */
								PromotionGroup.newPromo();
								PromotionGroup.showError(response.message);
								setTimeout(function() {
									eventStack.restoreState();
								}, 500);
							}
						}).catch(function(e) {
							console.log(e)
						});
					return;
				}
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
				this.save.onclick = function() {
					PromotionGroup.updatePromo();
				};

				PromotionGroup.delete.onclick = function() {
					PromotionGroup.deletePromotion(PromotionGroup.id.value);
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
					"Alt + S": "Update"
				});
				this.previousFields = this.getDataFieldsAsObject();
				return;
			}
			PromotionGroup.hasChanges = function() {
				return !Object.equals(this.previousFields, this.getDataFieldsAsObject());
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
				var $today = moment(new Date()).format("YYYY-MM-DD");
				//var percentFixed = document.getElementsByName("percentFixed");
				if (this.description.value.length == 0) {
					rval = false;
					// alert("Empty Item Name");
					PromotionGroup.showError("Empty promotion Name");
					this.description.focus();
				} else if (this.groupName.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Empty group Name");
					this.groupName.focus();
				} else if (this.threshQuantity.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Empty threshhold quantity");
					this.threshQuantity.focus();
				} else if (Number(this.threshQuantity.value < 1)) {
					rval = false;
					PromotionGroup.showError("Threshold quantity can not be less than 0");
					this.threshQuantity.focus();
				} else if (!((PromotionGroup.fixed.checked) || (PromotionGroup.percent.checked))) {
					rval = false;
					PromotionGroup.showError("Select either percent or fixed discout")
					this.percent.focus();
				} else if (PromotionGroup.discount.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Please fill discount amount");
					this.discount.focus();
				} else if (Number(PromotionGroup.discount.value < 1)) {
					rval = false;
					PromotionGroup.showError("Discount can not be less than 0");
					this.discount.focus();
				} else if (PromotionGroup.validFrom.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Please fill Valid from");
					this.validFrom.focus();
				} else if (PromotionGroup.validFrom.value < $today) {
					rval = false;
					PromotionGroup.showError("valid From can not be in past!");
					this.validFrom.focus();
				} else if (PromotionGroup.validTo.value.length > 0) {
					if (PromotionGroup.validTo.value < $today) {
						rval = false;
						PromotionGroup.showError("valid to can not be in past!");
						this.validTo.focus();
					} else if (PromotionGroup.validFrom.value > PromotionGroup.validTo.value) {
						rval = false;
						PromotionGroup.showError("Valid from can not be greater than valid to");
						this.validFrom.focus();
					}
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

				this.sendJSON("../functions.php?action=saveitempromo", obj)
					.then(function(response) {
							if (response.status) {
								PromotionGroup.showSuccess(response.message);
								PromotionGroup.newPromo();
							} else
								PromotionGroup.showError(response.message);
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
				obj.data.groupId = this.groupId.value; // PromotionGroup.itemName.selectedAutocompleteData.id;
				delete obj.data.itemName;
				PromotionGroup.sendJSON("../functions.php?action=updateitempromo", obj)
					.then(function(response) {
						if (response.status)
							PromotionGroup.showSuccess(response.message);
						else
							PromotionGroup.showError(response.message);
						PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();

					}).catch(function(e) {
						console.log(e)
					});

			};
			PromotionGroup.deletePromotion = function(id) {

				PromotionGroup.sendJSON("../functions.php?action=deleteitempromo&id=" + id, {})
					.then(function(response) {
						if (response.status) {
							PromotionGroup.showSuccess(response.message);
							eventStack.restoreState();
						} else
							PromotionGroup.showError(response.message);
						PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();

					}).catch(function(e) {
						console.log(e)
					});
			}

		}
	)();
</script>