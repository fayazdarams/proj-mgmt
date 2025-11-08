<?php
if (!isset($include_all))
	exit();
?>

<div id="ChangeRequestForm" class="card border-0" style="height:100%;">
	<div class="container card border-0 px-3 pb-3" style="height:100%;">

		<div class="global-title">
			<div class="text-center"><b data-id="title"></b></div>
		</div>

		<form id="changeRequestForm" class="requires-validation" novalidate>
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
								<input data-id="projectDescription" data-focus type="text" class="form-control form-control-sm pb-0" autocomplete="off" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getprojectDescriptionlist&key=" onchange="ChangeRequestForm.validate_projectDescription()" required>
								<label for="projectDescription">Project</label>
								<div id="projectDescriptionError" class="invalid-feedback position-absolute">Please enter RFC Name</div>
								<input data-id="projectId" data-field="projectId" type="hidden">
							</div>

							<div class="form-floating mb-5">
								<input data-id="requestDate" data-field="requestDate" data-focus type="date" class="form-control form-control-sm pb-0" autocomplete="off" required max="<?php echo date('Y-m-d'); ?>">
								<label for="requestDate">Request Date</label>
								<div id="requestDateError" class="invalid-feedback position-absolute">Please enter Request Date</div>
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
								<label for="type">Request type</label>
								<div class="invalid-feedback position-absolute">Please choose Request type</div>
							</div>
						</div>
					</fieldset>
				</div>

				<div class="col-2">
					<fieldset>
						<div class="row">
							<div class="form-floating mb-5">
								<select data-id="RequestedBy" data-field="RequestedBy" data-focus class="form-select form-select-sm pb-0" required>
									<?php
									$rs = $u->rawQuery("SELECT id,option_value FROM options_map where lower(option_name)='requestedby' order by option_value");
									while ($row = mysqli_fetch_row($rs)) {
										printf('<option value="%s">%s</option>', $row[0],  $row[1]);
									}
									?>
								</select>
								<label for="RequestedBy">Requested By</label>
								<div class="invalid-feedback position-absolute">Please choose Requested By</div>
							</div>

							<div class="form-floating mb-5">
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
						</div>
					</fieldset>
				</div>

				<div class="col-5">
					<fieldset>
						<div class="row">
							<div class="form-floating mb-4">
								<textarea data-id="resolution" data-field="resolution" data-focus type="text" class="form-control form-control-sm pb-0" style="height: 165px;padding-top:2rem;" autocomplete="off" required></textarea>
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
	var ChangeRequestForm = new DataForm("ChangeRequestForm");

	//Common Functions for New and Edit changeRequest

	ChangeRequestForm.setTitle = function(t) {
		this.title.innerHTML = t;
	};

	ChangeRequestForm.hasChanges = function() {
		var currentFields = this.getDataFieldsAsObject();
		return !Object.equals(this.previousFields, currentFields);
	}

	ChangeRequestForm.onCancel = function() {
		if (this.hasChanges()) {
			ConfirmForm.show("Save Changes", "Do you want to save Changes?", (BUTTON) => {
				if (BUTTON == ConfirmForm.BUTTON_YES)
					ChangeRequestForm.save.click();
				else if (BUTTON == ConfirmForm.BUTTON_NO)
					eventStack.restoreState(false);
			});
			return false;
		} else
			return true;
	}

	ChangeRequestForm.onAltX = function() {
		this.save.onclick();
	}




	ChangeRequestForm.init = function() {
		this.tabRef = SideBar.changeRequests;

		this.cancel.onclick = function() {
			eventStack.restoreState();
		};



		ChangeRequestForm.requestDate.addEventListener('input', () => {
			ChangeRequestForm.validate_requestDate();
		});



		ChangeRequestForm.validate_requestDate = function() {
			ChangeRequestForm.requestDate.setCustomValidity('');
			if (ChangeRequestForm.requestDate.validity.valueMissing)
				ChangeRequestForm.requestDate.setCustomValidity('Please enter Request Date');
			else if (ChangeRequestForm.requestDate.validity.rangeOverflow)
				ChangeRequestForm.requestDate.setCustomValidity('Future date not allowed');
			document.getElementById('requestDateError').innerHTML = ChangeRequestForm.requestDate.validationMessage;
		}


		ChangeRequestForm.validate_projectDescription = function() {
			ChangeRequestForm.projectDescription.setCustomValidity('');
			if (ChangeRequestForm.projectDescription.validity.valueMissing) {
				ChangeRequestForm.projectDescription.setCustomValidity('Please enter project');
			} else if (!ChangeRequestForm.projectDescription.selectedAutocompleteData)
				ChangeRequestForm.projectDescription.setCustomValidity('This project does not Exist');
			document.getElementById('projectDescriptionError').innerHTML = ChangeRequestForm.projectDescription.validationMessage;
		}





	};

	// Functions for New changeRequest

	ChangeRequestForm.newchangeRequest = function() {
		this.setTitle("NEW CHANGE REQUEST");
		this.save.innerHTML = "Save";

		this.showShortcutBanner({
			"Alt + X": "Save", // Include
		}, "changeRequest"); // Exclude


		changeRequestForm.classList.remove('was-validated');
		this.clear();
		this.projectDescription.value = "";
		this.requestDate.value = moment(new Date()).format("YYYY-MM-DD");


		this.previousFields = this.getDataFieldsAsObject();


		this.delete._disable();
		this.delete._hide();
		this.focus();
		this.save.onclick = function() {
			ChangeRequestForm.savechangeRequest();
		};
	}

	ChangeRequestForm.savechangeRequest = function() {
		if (!changeRequestForm.checkValidity()) {
			changeRequestForm.classList.add('was-validated');
			var invalidFields = changeRequestForm.querySelectorAll('.form-control:invalid')
			if (invalidFields.length > 0)
				invalidFields[0].focus();
			return;
		}

		ChangeRequestForm.projectId.value = ChangeRequestForm.projectDescription.selectedAutocompleteData.id;


		var obj = {
			data: ChangeRequestForm.getDataFieldsAsObject()
		};

		ChangeRequestForm.sendJSON("../functions.php?action=savechangerequest", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					ChangeRequestForm.newchangeRequest();
					ChangeRequestForm.notifyTables();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});
		return;
	}

	// Functions for Edit changeRequest

	ChangeRequestForm.editchangeRequest = function(obj) {
		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=getrfcdetails&id=" + obj, {})
				.then(function(response) {
					if (response.status) {
						console.log(response);
						if (response.data.length)
							ChangeRequestForm.editchangeRequest(response.data[0]);
						else { //In Case the data was deleted from the back-end and is still visible in the table. Refresh the table
							DataForm.showError('Wrong Record');
							ChangeRequestForm.notifyTables();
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

		this.setTitle("UPDATE CHANGE REQUEST");
		this.save.innerHTML = "Update";
		this.showShortcutBanner({
			"Alt + X": "Update",
		}, "changeRequest");

		changeRequestForm.classList.remove('was-validated');
		this.clear();

		this.delete._disable();
		this.delete._hide();
		this.populateWith(obj);

		this.projectDescription.value = obj.projectDescription;
		//Populate AutocompleteData

		ChangeRequestForm.projectDescription.selectedAutocompleteData = Object.assign({}, {
			id: this.projectId.value,
			name: this.projectDescription.value
		});

		
		this.previousFields = this.getDataFieldsAsObject();
		this.focus();
		this.save.onclick = function() {
			ChangeRequestForm.updatechangeRequest();
		};

		this.delete.onclick = function() {
			ConfirmForm.show("Delete changeRequest",
				"Do you realy want to delete this changeRequest?.",
				(BUTTON) => {
					if (BUTTON == ConfirmForm.BUTTON_YES)
						ChangeRequestForm.deletechangeRequest(ChangeRequestForm.id.value);
					else if (BUTTON == ConfirmForm.BUTTON_NO)
						eventStack.restoreState(false);
				});
		}
	}

	ChangeRequestForm.updatechangeRequest = function(callback) {


		if (!changeRequestForm.checkValidity()) {
			changeRequestForm.classList.add('was-validated');
			var invalidFields = changeRequestForm.querySelectorAll('.form-control:invalid')
			if (invalidFields.length > 0)
				invalidFields[0].focus();
			return;
		}

		ChangeRequestForm.projectId.value = ChangeRequestForm.projectDescription.selectedAutocompleteData.id;

		if (!ChangeRequestForm.hasChanges()) {
			DataForm.showInfo("No Changes!");
			ChangeRequestForm.description.focus();
			return;
		}



		var obj = {
			data: ChangeRequestForm.getDataFieldsAsObject()
		};

		ChangeRequestForm.sendJSON("../functions.php?action=updatechangerequest", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess(response.message);
					ChangeRequestForm.previousFields = ChangeRequestForm.getDataFieldsAsObject();
					ChangeRequestForm.description.focus();
					ChangeRequestForm.notifyTables();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
				//DataForm.showError(e);
			});
	}

	ChangeRequestForm.deletechangeRequest = function(id) {
		ChangeRequestForm.sendJSON("../functions.php?action=deletechangerequest&id=" + id, {})
			.then(function(response) {
				if (response.status) {
					ChangeRequestForm.notifyTables();
					DataForm.showSuccess(response.message);
					eventStack.restoreState();
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e)
			});
	}

	ChangeRequestForm.notifyTables = function() {
		ChangeRequestsTable.notifyDataChanged();
	}
</script>