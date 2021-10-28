itemId<?php
		if (!isset($include_all))
			exit();
		?>
<div id="PromotionGroup" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">Create Promotion On Groups</b>
			</div>
		</div>


		<fieldset class="card px-2 pb-2" style="">
			<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Promotions Details </legend>
			<div class="row m-1">
				<div class="col">Promotion Name</div>
				<div class="col-9 ">
					<input data-id="promoId" data-field="promoId" type="hidden">

					<input data-id="description" data-focus=" " type="text" data-first-focus=" " type="text" data-field="description" required="required" data-trigger="manual" data-toggle="tooltip" autocomplete="google-stop-doing-this" class="form-control form-control-sm" placeholder="" value="">
				</div>
			</div>

			<div class="row m-1">
				<div class="col">Group Name</div>
				<div class="col-9">
					<input data-id="groupId" data-field="groupId" type="hidden">
					<input data-id="groupName" data-autocomplete-key="description" data-autocomplete-url="../functions.php?action=grouplistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="">
				</div>
			</div>


			<div class="row m-1 ">
				<div class=" form-check form-check-inline" style="border:dotted 1px;">
					<input class="form-check-input ml-2" type="radio" id="_percent" name="percentFixed" data-id="percent" required="required" value="">
					<label class="ml-1 mb-0" for="_percent">Percent</label>
					<input class="form-check-input ml-3" type="radio" id="_fixed" name="percentFixed" data-id="fixed">
					<label class="ml-1 mb-0" for="_fixed">Fixed</label>
					<div class="ml-3">Discount</div>
					<div class="">
						<input data-focus=" " data-id="discount" style="max-width:80px;" type="number" value="" class="form-control form-control-sm m-1" placeholder="">
						<input type="hidden" data-id="percentDiscount" data-field="percentDiscount" value="0">
						<input type="hidden" data-id="fixedDiscount" data-field="fixedDiscount" value="0">
					</div>

				</div>
			</div>


			<div class="row m-1">
				<div class="col">Valid from</div>
				<div class="col-9"><input data-focus=" " data-id="validFrom" data-field="validFrom" style="max-width:160px;" type="date" class="form-control form-control-sm" value=<?php echo date('Y-m-d'); ?>></div>
			</div>

			<div class="row m-1">
				<div class="col">Valid to</div>
				<div class="col-9"><input data-focus=" " data-id="validTo" data-field="validTo" style="max-width:160px;" type="date" value=<?php echo date('Y-m-d'); ?> class="form-control form-control-sm"></div>
			</div>

			<div class="text-center pt-4 pr-4">
				<button data-focus=" " data-id="save" type="button" class="btn btn-success">Save</button>
				<button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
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
					
			}
			
			PromotionGroup.newPromo = function() {
				//PromotionGroup.itemName._enable();
				this.save.onclick = function() {
					PromotionGroup.savePromotion();
				};
				this.discount.value = "";
				this.groupName.value="";
				this.groupName._enable();
				this.clear();
				this.percent.checked = false;
				this.fixed.checked = false;
				this.setTitle("Create Promotion on Groups");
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
			PromotionGroup.editPromotion = function(obj) {
				//console.log(obj);
				//	this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R: New Receipt");
				if (!(obj instanceof Object)) {
					this.queryServer("../functions.php?action=grouppromotiondetails&promoId=" + obj)
						.then(function(response) {
							response = JSON.parse(response);
							//console.log(response);
							PromotionGroup.editPromotion(response[0]);
						});
					return;
				}
				this.groupName._disable();
				this.groupName.value = obj.groupName;
				PromotionGroup.clear();
				if (obj.percentDiscount == 0) {
					PromotionGroup.discount.value = obj.fixedDiscount;
					PromotionGroup.fixed.checked = true;
				} else {
					PromotionGroup.discount.value = obj.percentDiscount;
					PromotionGroup.percent.checked = true;
				}
				this.populateWith(obj);
				this.save.onclick = function() {
					PromotionGroup.updatePromotion();
				};
				this.cancel.onclick = function() {
					eventStack.restoreState();
				}
				this.save.innerHTML = "Update";
				this.setTitle("Update Group Promotion");
				this.focus();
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


			PromotionGroup.validate = function() {
				var rval = true;
				if (this.description.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Empty promotion Name");
					this.description.focus();
				} else if (this.groupName.value.length == 0) {
					rval = false;
					PromotionGroup.showError("Empty group Name");
					this.groupName.focus();
				}
				return rval;
			}
			PromotionGroup.updatePromotion = function() {
				if (!this.validate())
					return;
				this.adjustDiscount();
				//	PromotionGroup.groupId.value = PromotionGroup.groupName.selectedAutocompleteData.id;
				var obj = {
					data: PromotionGroup.getDataFieldsAsObject()
				};
				
				obj.data.groupId = this.groupId.value; // PromotionGroup.itemName.selectedAutocompleteData.id;
				PromotionGroup.sendJSON("../functions.php?action=updatepromotion", obj)
					.then(function(res) {
						

						if (res.success)
							PromotionGroup.showSuccess(res.message);
						else
							PromotionGroup.showError(res.message);
						PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();


					})
					.catch(function(e) {
						//	console.log(e)
					});


			};



			PromotionGroup.adjustDiscount = function() {

				if (PromotionGroup.percent.checked == true) {
					PromotionGroup.percentDiscount.value = PromotionGroup.discount.value;
					PromotionGroup.fixedDiscount.value = 0;
				} else {
					PromotionGroup.fixedDiscount.value = PromotionGroup.discount.value;
					PromotionGroup.percentDiscount.value = 0;
				}

			};
			PromotionGroup.savePromotion = function() { //ToDo Fix
				if (!this.validate())
					return;
				this.adjustDiscount();
				PromotionGroup.groupId.value = PromotionGroup.groupName.selectedAutocompleteData.id;


				var obj = {
					data: PromotionGroup.getDataFieldsAsObject()
				};
				//console.log(obj);

				this.sendJSON("../functions.php?action=savepromotion", obj)
					.then(
						function(response) {
							var obj = response; //JSON.parse(response);
							//console.log(response);
							if (obj.success) {
								PromotionGroup.showSuccess(obj.message);
								PromotionGroup.clear();
								PromotionGroup.newProm();
							} else
								PromotionGroup.showError(obj.message);
						}

					).catch(function(errCode) {
						//console.log(errCode);
						PromotionGroup.showError("Failed" + errCode);
					});
				//	PromotionGroup.previousFields = PromotionGroup.getDataFieldsAsObject();
			}



		}
	)();
</script>