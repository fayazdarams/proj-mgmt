<?php
if (!isset($include_all))
	exit();
?>

<div id="IssueForm" class="card border-0" style="height:100%;">
	<div class="container card border-0 px-3 pb-3" style="height:100%;">

		<div class="global-title">
			<div class="text-center"><b data-id="title"></b></div>
		</div>

		<form id="issueForm" class="requires-validation" novalidate>
			<div class="row mt-3">
				<div class="col-5">
					<fieldset>
						<div class="row">
							<div class="form-floating mb-5">
								<input data-id="id" data-field="id" type="hidden">
								<input data-id="description" data-field="description" data-focus type="text" class="form-control form-control-sm pb-0" required>
								<label for="description">Description</label>
								<div class="invalid-feedback position-absolute">Please enter Description</div>
							</div>

							<div class="form-floating mb-5">
								<input data-id="rfcDescription" data-focus type="text" class="form-control form-control-sm pb-0" autocomplete="off" data-autocomplete-key="description" data-autocomplete-url="../functions.php?action=getrfcdescriptionlist&key=" onchange="IssueForm.validate_rfcDescription()" required>
								<label for="rfcDescription">Change Request</label>
								<div id="rfcDescriptionError" class="invalid-feedback position-absolute">Please enter RFC Name</div>
								<input data-id="rfcId" data-field="rfcId" type="hidden">
							</div>


							<div class="form-floating mb-5">
								<input data-id="issueDate" data-field="issueDate" data-focus type="date" class="form-control form-control-sm pb-0" autocomplete="off" required max="<?php echo date('Y-m-d'); ?>">
								<label for="issueDate">Issue Date</label>
								<div id="issueDateError" class="invalid-feedback position-absolute">Please enter Issue</div>
							</div>


							<div class="form-floating mb-5">
								<select data-id="type" data-field="type" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='type' order by FIELD(option_value,'Functional','Technical','Cosmetic')");
									while ($row = mysqli_fetch_row($rs)) {
										//echo "<option value=\"$row[0]\">$row[1]</option>"; // row[0] = id row[1]=description row[2] = value
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="type">Issue type</label>
								<div class="invalid-feedback position-absolute">Please choose Issue type</div>
							</div>
						</div>
					</fieldset>
				</div>

				<div class="col-2">
					<fieldset>
						<div class="row">
							<div class="form-floating mb-5">
								<select data-id="raisedBy" data-field="raisedBy" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='requestedBy'");
									while ($row = mysqli_fetch_row($rs)) {
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="raisedBy">raised By</label>
								<div class="invalid-feedback position-absolute">Please choose Raised By</div>
							</div>
							<div class=" form-floating mb-5">
								<select data-id="assignedTo" data-field="assignedTo" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='assignedto'");
									while ($row = mysqli_fetch_row($rs)) {
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="assignedTo">Assigned To</label>
								<div class="invalid-feedback position-absolute">Please choose assignedTo</div>
							</div>

							<div class="form-floating mb-5">
								<select data-id="priority" data-field="priority" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='priority' order by FIELD(option_value,'High','Medium','Low')");
									while ($row = mysqli_fetch_row($rs)) {
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="priority">Priority</label>
								<div class="invalid-feedback position-absolute">Please choose priority</div>
							</div>
							<div class="form-floating mb-5">
								<select data-id="status" data-field="status" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='status' order by FIELD(option_value,'New','In Progress','On Hold','Cancelled','Complete')");
									while ($row = mysqli_fetch_row($rs)) {
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="status">Status</label>
								<div class="invalid-feedback position-absolute">Please choose status</div>
							</div>
					</fieldset>
				</div>

				<div class="col-5">
					<fieldset>
						<div class="row">
							<div class="form-floating mb-5">
								<textarea data-id="expectedResult" data-field="expectedResult" data-focus type="text" class="form-control form-control-sm pb-0" style="height: 90px;padding-top:2rem;" autocomplete="off" required></textarea>
								<label for="expectedResult">Expected Result</label>
								<div class="invalid-feedback position-absolute">Please enter Expected Result</div>
							</div>
							<div class="form-floating mb-5">
								<textarea data-id="actualResult" data-field="actualResult" data-focus type="text" class="form-control form-control-sm pb-0" style="height: 90px;padding-top:2rem;" autocomplete="off" required></textarea>
								<label for="actualResult">Actual Result</label>
								<div class="invalid-feedback position-absolute">Please enter Actual Result</div>
							</div>
							<div class="form-floating mb-5">
								<textarea data-id="resolution" data-field="resolution" data-focus type="text" class="form-control form-control-sm pb-0" style="height: 90px;padding-top:2rem;" autocomplete="off" required></textarea>
								<label for="resolution">Resolution</label>
								<div class="col" style="font-size: 12px;color:blue">Shift+Enter : Next line</div>
								<div class="invalid-feedback position-absolute">Please enter resolution</div>
							</div>
						</div>
					</fieldset>
				</div>
			</div>

			<div class="row justify-content-center">
				<div class="col-9 d-flex flex-column">
					<div class="text-center">
						<button data-id="save" data-focus type="button" class="btn btn-success">Save</button>
						<button data-id="cancel" type="button" class="btn btn-secondary">Cancel</button>
						<button data-id="delete" type="button" class="btn btn-danger">Delete</button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>


<script>
	var IssueForm = new DataForm("IssueForm");

	//Common Functions for New and Edit issue

	IssueForm.setTitle = function(t) {
		this.title.innerHTML = t;
	};

	IssueForm.hasChanges = function() {
		var currentFields = this.getDataFieldsAsObject();
		return !Object.equals(this.previousFields, currentFields);
	}

	IssueForm.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					IssueForm.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});

			return false;
		} else
			return true;
	}

	IssueForm.onAltX = function() {
		this.save.onclick();
	}

	IssueForm.onAltL = function() {
		showIssueFormLedger(this.selectedAutocompleteData);
	}


	IssueForm.init = function() {
		this.tabRef = SideBar.issues;

		this.cancel.onclick = function() {
			eventStack.restoreState(); //Since eventStack.restoreState function is called with out a parameter it will call onCancel() function
			//Remember that teventStack.restoreState is also called when key 27 (ESC) is pressed.
		};



		IssueForm.issueDate.addEventListener('input', () => {
			IssueForm.validate_issueDate();
		});



		IssueForm.validate_issueDate = function() {
			IssueForm.issueDate.setCustomValidity('');
			if (IssueForm.issueDate.validity.valueMissing)
				IssueForm.issueDate.setCustomValidity('Please enter Issue Date');
			else if (IssueForm.issueDate.validity.rangeOverflow)
				IssueForm.issueDate.setCustomValidity('Future date not allowed');
			document.getElementById('issueDateError').innerHTML = IssueForm.issueDate.validationMessage;
		}


		IssueForm.validate_rfcDescription = function() {
			IssueForm.rfcDescription.setCustomValidity('');
			if (IssueForm.rfcDescription.validity.valueMissing) {
				IssueForm.rfcDescription.setCustomValidity('Please enter RFC Name');
			} else if (!IssueForm.rfcDescription.selectedAutocompleteData)
				IssueForm.rfcDescription.setCustomValidity('This RFC does not Exist');
			document.getElementById('rfcDescriptionError').innerHTML = IssueForm.rfcDescription.validationMessage;
		}

	};

	// Functions for New issue

	IssueForm.newissue = function() {
		this.setTitle("NEW ISSUE");
		this.save.innerHTML = "Save";

		this.showShortcutBanner({
			"Alt + X": "Save", // Include
		}, "issue"); // Exclude


		issueForm.classList.remove('was-validated');
		//this.selectedAutocompleteData = null;
		this.clear();
		this.rfcDescription.value = "";
		this.issueDate.value = moment(new Date()).format("YYYY-MM-DD");
		this.previousFields = this.getDataFieldsAsObject();


		this.delete._disable();
		this.delete._hide();
		this.focus();
		this.save.onclick = function() {
			IssueForm.saveissue();
		};
	}

	IssueForm.saveissue = function() {
		if (!issueForm.checkValidity()) {
			issueForm.classList.add('was-validated');
			var invalidFields = issueForm.querySelectorAll('.form-control:invalid')
			if (invalidFields.length > 0)
				invalidFields[0].focus();
			return;
		}

		IssueForm.rfcId.value = IssueForm.rfcDescription.selectedAutocompleteData.id;

		var obj = {
			data: IssueForm.getDataFieldsAsObject()
		};

		IssueForm.sendJSON("../functions.php?action=saveissue", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					IssueForm.newissue();
					IssueForm.notifyTables();
					ChangeRequestsTable.notifyDataChanged();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});
		return;
	}

	// Functions for Edit issue

	IssueForm.editissue = function(obj) {
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getissuedetails&id=" + obj, {})
				.then(function(response) {
					if (response.status) {
						if (response.data.length)
							IssueForm.editissue(response.data[0]);
						else {
							DataForm.showError('Wrong Record');
							IssueForm.notifyTables();
							eventStack.restoreState(false);
						}
					} else {
						DataForm.showError(response.message);
						eventStack.restoreState(false);
					}
				}).catch(function(e) {
					alert(e)
				});
			return;
		}
		this.setTitle("UPDATE ISSUE");
		this.save.innerHTML = "Update";
		this.showShortcutBanner({
			"Alt + X": "Update",
		}, "issue");


		issueForm.classList.remove('was-validated');

		this.clear();

		this.delete._disable();
		this.delete._hide();

		this.populateWith(obj);

		this.rfcDescription.value = obj.rfcDescription;

		//Populate AutocompleteData
		IssueForm.rfcDescription.selectedAutocompleteData = Object.assign({}, {
			id: this.rfcId.value,
			description: this.rfcDescription.value
		});

		this.previousFields = this.getDataFieldsAsObject();
		this.focus();
		this.save.onclick = function() {
			IssueForm.updateissue();
		};

		this.delete.onclick = function() {
			ConfirmForm.show("Delete issue",
				"Do you realy want to delete this issue?.",
				(BUTTON) => {
					if (BUTTON == ConfirmForm.BUTTON_YES)
						IssueForm.deleteissue(IssueForm.id.value);
					else if (BUTTON == ConfirmForm.BUTTON_NO)
						eventStack.restoreState(false);
				});
		}
	}

	IssueForm.updateissue = function(callback) {

		if (!issueForm.checkValidity()) {
			issueForm.classList.add('was-validated');
			var invalidFields = issueForm.querySelectorAll('.form-control:invalid')
			if (invalidFields.length > 0)
				invalidFields[0].focus();
			return;
		}

		IssueForm.rfcId.value = IssueForm.rfcDescription.selectedAutocompleteData.id;

		if (!IssueForm.hasChanges()) {
			DataForm.showInfo("No Changes!");
			IssueForm.description.focus();
			return;
		}

		var obj = {
			data: IssueForm.getDataFieldsAsObject()
		};

		IssueForm.sendJSON("../functions.php?action=updateissue", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					IssueForm.previousFields = IssueForm.getDataFieldsAsObject();
					IssueForm.description.focus();
					IssueForm.notifyTables();
					ChangeRequestsTable.notifyDataChanged();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});
	}

	IssueForm.deleteissue = function(id) {
		IssueForm.sendJSON("../functions.php?action=deleteissue&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					IssueForm.notifyTables();
					ChangeRequestsTable.notifyDataChanged();
					DataForm.showSuccess(response.message);
					eventStack.restoreState();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}

	IssueForm.notifyTables = function() {
		IssuesTable.notifyDataChanged();
	}
</script>