<?php
if (!isset($include_all))
	exit();
?>
<div id="AccountForm" class="card" style="height:100%;background-color:initial">
	<div class="container shadow card px-4 pb-4 pt-1 my-4" style="border-color:#766dff">
		<div class="row p-2">
			<div class="col-12 text-center  text-primary" style="">
				<b data-id="title">ADD NEW Account </b>
			</div>
		</div>

		<div class="row">
			<div class="col-5">

				<!-- ACCOUNT DETAILS -->
				<fieldset class="cardb px-2 pb-2" style="">
					<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						General Details </legend>
					<div class="row m-1">
						<div class="col">Name</div>
						<div class="col-8">
							<input data-id="id" data-field="id" type="hidden">
							<input data-id="name" data-focus=" " data-first-focus=" " data-field="name" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col">Print Name </div>
						<div class="col-8">
							<input data-focus="2" data-id="printName" data-focus="2" data-field="printName" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>


					<div class="row m-1">
						<div class="col">Alias </div>
						<div class="col-8">
							<input data-focus="3" data-id="alias" data-field="alias" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>


					<div class="row m-1">
						<div class="col">Address</div>
						<div class="col-8">
							<input data-focus="4" data-id="address" data-field="address" autocomplete="google-stop-doing-this" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



					<div class="row m-1">
						<div class="col-4">Mobile</div>
						<div class="col-8">
							<input data-focus="5" data-id="mobile" data-field="mobile" autocomplete="google-stop-doing-this" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
						</div>

					</div>

					<div class="row m-1">
						<div class="col-4">WhatsApp</div>
						<div class="col-8">
							<input data-focus="6" data-id="whatsapp" data-field="whatsapp" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
						</div>
					</div>


					<div class="row m-1">
						<div class="col"> Email</div>
						<div class="col-8">
							<input data-focus="7" data-id="email" data-field="email" style="max-width:200px" type="email" class="form-control form-control-sm" placeholder="">
						</div>
					</div>
					<div class="row m-1">
						<div class="col">Fax</div>
						<div class="col-8">
							<input data-focus="8" data-id="fax" data-field="fax" style="max-width:200px" type="fax" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col"> Aadhaar No</div>
						<div class="col-8">
							<input data-focus="9" data-id="aadhar" data-field="aadhar" autocomplete="google-stop-doing-this" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
						</div>
					</div>





				</fieldset>
				<!--ACCOUNT DETAILS END -->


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





			</div>

			<div class="col">

				<!-- ACCOUNT OTHER DETAILS  -->
				<fieldset class=" px-2  pb-2">
					<legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;">
						Other Details </legend>


					<div class="row m-1">
						<div class="col"> Type of Account </div>
						<div class="col-7">
							<select data-focus="10" data-id="group" data-field="type" style="max-width:150px;" class="form-control form-control-sm">
								<?php
								$rs = $u->rawQuery("SELECT * FROM account_types");
								while ($row = mysqli_fetch_row($rs)) {
									echo "<option value=$row[0] creditDebit=$row[2]>" . $row[1] . "</option>";
								}
								?>
							</select>
						</div>
					</div>


					<div class="row m-2">
						<div class="col-5">Opening Balance</div>

						<div class="col-4"> <input data-focus="11" data-id="openingBalance" min="0" autocomplete="google-stop-doing-this" style="max-width: 150px;" value=0 type="number" class="form-control form-control-sm" placeholder=""></div>
						<div class="col" style="max-width: 90px;">
							<select data-focus=" " class="form-control form-control-sm" data-id="openingBalanceCrDr">
								<option value=1>Cr.</option>
								<option value=2>Dr.</option>
							</select>
						</div>
					</div>



					<div class="row m-1">
						<div class="col">GSTIN/UIN Number</div>
						<div class="col-7">
							<input type="hidden" data-id="openingBalanceCr" data-field="openingBalanceCr" value="0">
							<input type="hidden" data-id="openingBalanceDr" data-field="openingBalanceDr" value="0">
							<input data-focus="12" data-id="gstin" data-field="gst" style="max-width: 150px;" type="number" class="form-control form-control-sm" placeholder="">
						</div>
					</div>
					<div class="row m-1">
						<div class="col">LST Number</div>
						<div class="col-7">
							<input data-focus="13" data-id="lst" data-field="lst" style="max-width: 150px;" type="number" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col">TIN/CST/VAT Number</div>
						<div class="col-7">
							<input data-focus="14" data-id="tin" data-field="tin" style="max-width: 150px;" type="number" class="form-control form-control-sm" placeholder="">
						</div>
					</div>



					<div class="row m-1">
						<div class="col">PAN Number</div>
						<div class="col-7">
							<input data-focus="15" data-id="pan" data-field="pan" style="max-width: 150px;" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-1">
						<div class="col">Ward</div>
						<div class="col-7">
							<input data-focus="16" data-id="ward" data-field="ward" style="max-width: 150px;" type="text" class="form-control form-control-sm" placeholder="">
						</div>
					</div>






				</fieldset>
				<!--  ACCOUNT OTHER DETAILS  END -->



				<div class="text-center pt-4 pr-4">
					<button data-focus=" " data-id="save" type="button" class="btn btn-success">Save</button>
					<button data-id="cancel" type="button" class="btn btn-warning">Cancel/Back</button>
					<button data-id="delete" type="button" class="btn btn-danger">Delete</button>
				</div>

			</div>

		</div>
	</div>


</div>


<script>
	var AccountForm = new DataForm("AccountForm");

	AccountForm.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					AccountForm.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
			return false;
		} else
			return true;
	}

	AccountForm.onX = function() {
		this.save.onclick();
	}

	AccountForm.onL = function() {
		showAccountLedger(this.selectedAutocompleteData);
	}
	AccountForm.init = function() {
		this.tabRef = SideBar.account;

		AccountForm.group.onchange = function(e) {
			//var val=Number(e.target.value);
			var creditDebit = Number(AccountForm.group.selectedOptions[0].getAttribute("creditdebit"));
			// if(val==6)   // Debit
			// AccountForm.openingBalanceCrDr.value=2;
			// else if(val==7)   /// CRedit
			// AccountForm.openingBalanceCrDr.value=1;
			if (!(creditDebit == 1 || creditDebit == 2))
				console.error("Invalid creditDebit field value -> AccountForm.newAccount()");
			AccountForm.openingBalanceCrDr.value = creditDebit; // 1 or 2

		};
		AccountForm.openingBalanceCrDr.onchange = function(r) {
			AccountForm.openingBalanceCr.value = AccountForm.openingBalanceDr.value = "0";
			if (r.target.value == 1) /// 
				AccountForm.openingBalanceCr.value = AccountForm.openingBalance.value;
			else
				AccountForm.openingBalanceDr.value = AccountForm.openingBalance.value;
		};
		this.name.onkeyup = function(e) {
			AccountForm.printName.value = AccountForm.name.value;
		};

		this.mobile.onkeyup = function(e) {
			AccountForm.whatsapp.value = AccountForm.mobile.value;
		};
		this.cancel.onclick = function() {
			eventStack.restoreState();
		};
		AccountForm.delete._disable();

		/*	this.delete.onclick = function() {
				ConfirmForm.show("Delete Account",
					"Do you realy want to delete this Account?. All transactions pertaining to this account will be deleted!!!",
					(BUTTON) => {
						if (BUTTON == ConfirmForm.BUTTON_YES)
							AccountForm.deleteAccount(AccountForm.id.value);
						else if (BUTTON == ConfirmForm.BUTTON_NO)
							eventStack.restoreState(false);
					});
			} 
			*/
	};


	AccountForm.newAccount = function() {
		this.selectedAutocompleteData = null;
		this.group.value = 6;
		this.openingBalanceCrDr.setAttribute("disabled", "true");
		this.openingBalanceCrDr.value = 2;
		this.group._enable();
		//if (AccountForm.group.hasAttribute("disabled"))
		//	AccountForm.group.removeAttribute("disabled");

		this.save.onclick = function() {
			AccountForm.saveAccount();
		};
		this.delete._hide();
		this.clear();
		this.openingBalance.value = 0;
		this.setTitle("Add New Account");
		this.save.innerHTML = "Save";
		this.focus();
		this.showShortcutBanner({
			"Alt+X": "Save",
			"Alt+L": "Account Legder",
		}, "New Account");
		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.openingBalance = this.openingBalance.value;
	}

	AccountForm.editAccount = function(obj) {
		this.clear();
		this.showShortcutBanner({
			"Alt+X": "Update",
			"Alt+L": "Account Legder",
		}, "New Account");
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getaccountdetails&id=" + obj, {})
				.then(function(response) {
					if (response.status)
						AccountForm.editAccount(response.accountDetails[0]);
					else {
						DataForm.showError(response.message);
						eventStack.restoreState(false);
					}
				}).catch(function(e) {
					alert(e)
				});
			return;
		}
		this.selectedAutocompleteData = obj; // Chk
		AccountForm.openingBalanceCrDr._disable();
		AccountForm.group._disable();
		AccountForm.openingBalance.value = "";

		this.populateWith(obj);
		this.adjustCrDr(obj);
		this.previousFields = this.getDataFieldsAsObject();
		this.previousFields.openingBalance = this.openingBalance.value;
		this.save.innerHTML = "Update";
		this.setTitle("Update Account");
		this.focus();
		this.delete.style.display = "inline-block";

		this.save.onclick = function() {
			AccountForm.updateAccount();
		};



		//	eventStack.addKeyConfigurationMethod(this, "new account");


	}

	AccountForm.hasChanges = function() {
		var currentFields = this.getDataFieldsAsObject();
		currentFields.openingBalance = this.openingBalance.value;
		return !Object.equals(this.previousFields, currentFields);
	}
	AccountForm.setTitle = function(t) {
		this.title.innerHTML = t;
	};
	AccountForm.validate = function() {
		var rval = true;
		if (this.mobile.value) {
			if (this.mobile.value.length != 10) {
				rval = false;
				DataForm.showError("Please enter a Valid Mobile number");
				this.mobile.focus();
				return rval;
			}
		}
		if (this.whatsapp.value) {
				if (this.whatsapp.value.length != 10) {
				rval = false;
				DataForm.showError("Please enter a Valid whatsapp number");
				this.whatsapp.focus();
				return rval;
			}
		}
		if (this.name.value.length == 0) {
			rval = false;
			DataForm.showError("Empty Account Name");
			this.name.focus();
		} else if (this.printName.value.length == 0) {
			rval = false;
			DataForm.showError("Empty print name");
			this.printName.focus();
		} else if (this.openingBalance.value.length == 0) {
			rval = false;
			DataForm.showError("Opening balance is empty");
			this.openingBalance.focus();
		} else if (this.openingBalance.value < 0) {
			rval = false;
			DataForm.showError("Opening balance can't be -ve");
			this.openingBalance.focus();
		}

		return rval;

	}

	AccountForm.saveAccount = function() {
		if (!this.validate())
			return;
		this.adjustCrDr();
		var obj = {
			data: AccountForm.getDataFieldsAsObject()
		};

		AccountForm.sendJSON("../functions.php?action=saveaccount", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					AccountForm.newAccount();
					AccountsTable.notifyDataChanged();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});



		return;

	}

	AccountForm.updateAccount = function(callback) {
		if (!AccountForm.hasChanges()) {
			DataForm.showInfo("No Changes!");
			return;
		}
		if (!this.validate())
			return;
		this.adjustCrDr();
		var obj = {
			data: AccountForm.getDataFieldsAsObject()
		};

		AccountForm.sendJSON("../functions.php?action=updateaccount", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					AccountForm.name.focus();
					AccountForm.notifyTables();
					AccountForm.previousFields = AccountForm.getDataFieldsAsObject();
					AccountForm.previousFields.openingBalance = AccountForm.openingBalance.value;
				} else {
					DataForm.showError(response.message);
				}

			});

	}

	AccountForm.deleteAccount = function(id) {

		AccountForm.sendJSON("../functions.php?action=deleteaccount&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					AccountForm.notifyTables();
					DataForm.showSuccess(response.message);
					eventStack.restoreState();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}



	AccountForm.adjustCrDr = function(obj) {
		if (obj) {
			var _cr = Number(obj.openingBalanceCr);
			var _dr = Number(obj.openingBalanceDr);

			AccountForm.openingBalance.value = Math.max(_cr, _dr);

			// if(Number(obj.type)==6)   // sale
			//    AccountForm.openingBalanceCrDr.value=2; // Dr
			// else if(Number(obj.type)==7)   // purchase
			//   AccountForm.openingBalanceCrDr.value=1; // Cr
			this.group.onchange();

			//  if(_cr>0)
			//   AccountForm.openingBalanceCrDr.value=1;  // CR
			//   else if(_dr>0)
			//   AccountForm.openingBalanceCrDr.value=2;  // DR

		} else {

			AccountForm.openingBalanceCr.value = AccountForm.openingBalanceDr.value = "0";
			if (AccountForm.openingBalanceCrDr.value == 1 || AccountForm.openingBalanceCrDr.value == "1") {
				AccountForm.openingBalanceCr.value = AccountForm.openingBalance.value;
			} else {
				AccountForm.openingBalanceDr.value = AccountForm.openingBalance.value;
			}

		}
	}
	AccountForm.notifyTables = function() {
		AccountsTable.notifyDataChanged();
		if (AccountLedger)
			AccountLedger.notifyDataChanged();

	}
</script>