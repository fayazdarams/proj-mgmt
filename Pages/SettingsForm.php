<?php
if (!isset($include_all))
	exit();
?>

<div id="SettingsForm" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row p-0">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em;"> <b data-id="title">SETTINGS </b>
			</div>
		</div>


		<div>
			<ul class="nav nav-tabs" id="myTab" role="tablist">
				<li class="nav-item" role="presentation">
					<a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Change Password</a>
				</li>
				<li class="nav-item" role="presentation">
					<a onclick="SettingsForm.parseTags()" class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Backups</a>
				</li>

				<li class="nav-item" role="presentation">
					<a class="nav-link" id="options-tab" data-toggle="tab" href="#options" role="tab" aria-controls="options" aria-selected="false">OPTIONS</a>
				</li>


				<li class="nav-item" role="presentation">
					<a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact-Info</a>
				</li>


				<li class="nav-item" role="presentation">
					<a class="nav-link" id="keysConfiguration-tab" data-toggle="tab" href="#keysConfiguration" role="tab" aria-controls="keysConfiguration-tab" aria-selected="false">Key Configuration</a>
				</li>
				<li class="nav-item" role="presentation">
					<a class="nav-link" id="feedback-tab" data-toggle="tab" href="#feedback" role="tab" aria-controls="feedback-tab" aria-selected="false">Feedback for Us</a>
				</li>



			</ul>

		</div>

		<div class="tab-content" id="myTabContent" style="color:#1d4db7;border:1px solid #3080FF; border-top:0px solid transparent; ">
			<div class="tab-pane fade show active p-4" id="home" role="tabpanel" aria-labelledby="home-tab">



				<div class="row m-1 mt-0">
					<div class="col">Master Password</div>
					<div class="col-9"><input data-focus="" data-first-focus="" data-id="masterPswd" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Master Password"></div>
				</div>

				<div class="row m-1 mt-0">
					<div class="col">Old Password</div>
					<div class="col-9"><input data-focus="" data-id="oldPswd" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Old Password"></div>
				</div>

				<div class="row m-1">
					<div class="col">New Password</div>
					<div class="col-9"><input data-id="newPswd" data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="New Password"></div>
				</div>

				<div class="row m-1">
					<div class="col">Confirm Password</div>
					<div class="col-9"><input data-id="confirmPswd" data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Confirm Password"></div>
				</div>
				<div class="text-center pt-4 pr-4">
					<button data-focus="" onclick="SettingsForm.updatePassword()" data-id="save" type="button" class="btn btn-success">Save</button>
					<button data-id="cancelPassword" type="button" class="btn btn-warning">Cancel</button>
				</div>

			</div>
			<div class="tab-pane fade p-4" id="profile" role="tabpanel" aria-labelledby="profile-tab">
				<div class="backupscontainer" data-id="backupsTableContainer" style="">
				</div>

			</div>

			<div class="tab-pane fade p-4" id="options" role="tabpanel" aria-labelledby="options-tab">
				<div class="optionscontainer" data-id="optionsContainer" style="color:#1d4db7;">
					<div class="row m-3">
						<!-- <div class="wrapper"> -->
						<div class="col-4">Apply Gst automatically</div>
						<div class="col-1 custom-control custom-switch">
							<input disabled=true data-id="autoApplyGst" type="checkbox" class="custom-control-input" id="autoApplyGst" data-field="autoApplyGst">
							<label class="custom-control-label " for="autoApplyGst"></label>
						</div>

						<div class="col-4">Apply Discount automatically</div>
						<div class="col-1 custom-control custom-switch">
							<input disabled=true data-id="autoApplyDiscount" data-field="autoApplyDiscount" type="checkbox" class="custom-control-input " id="autoApplyDiscount" data-field="">
							<label class="custom-control-label " for="autoApplyDiscount"></label>
						</div>
						<!-- </div> -->
					</div>

					<div class="row m-3">
						<!-- <div    class="wrapper">    -->
						<div class="col-4">Allow Override price </div>
						<div class="col-1 custom-control custom-switch">
							<input type="checkbox" class="custom-control-input" id="overridePrice" data-id="overridePrice" data-field="overridePrice">
							<label class="custom-control-label " for="overridePrice"></label>
						</div>

						<div class="col-4">show Currency Notes</div>
						<div class="col-1 custom-control custom-switch">
							<input type="checkbox" class="custom-control-input " data-id="showCurrencyNotes" data-field="showCurrencyNotes" id="showCurrencyNotes">
							<label class="custom-control-label " for="showCurrencyNotes"></label>
						</div>
						<!-- </div>  -->
					</div>

					<div class="row m-3">
						<div class="col-4">Check Stock Level</div>
						<div class="col-1 custom-control custom-switch ">
							<input type="checkbox" class="custom-control-input " data-id="stockAlerts" id="stockAlerts" data-field="stockAlerts">
							<label class="custom-control-label " for="stockAlerts"></label>
						</div>
					</div>

					<hr />
					<div class="row m-3">

						<div class="col-4">Delete backup before</div>
						<div class="col-2">
							<input data-focus=" " data-field="backupHistory" data-id="backupHistory" style="width:65px" type="text" value="1" class="form-control form-control-sm" placeholder="">
						</div>

						<div class="col-4">Delete Cash bills before</div>
						<div class="col-2">
							<input data-focus=" " data-field="cashHistory" data-id="cashHistory" style="width:65px;" type="text" value="1" class="form-control form-control-sm" placeholder="">
						</div>

					</div>


					<div class="row m-3">
						<label for="Fontsize" class="form-label col-4">Font Size</label>
						<input type="range" value="0" class="form-range col-2" min="0.7" max="1.25" step="0.05" data-id="fontSize" data-field="fontSize">

						<label class="col-3 form-check-label">Reposition Menu at</label>
						<div class="col-3">
							<div style="border:solid 1px;" class=" form-check form-check-inline">
								<label class="form-check-label px-md-3" for="menuPositionLeft">Left</label>
								<input class="form-check-input" type="radio" name="Menuposition" data-id="menuPositionLeft" id="menuPositionLeft" value="1">

								<label class="form-check-label  px-md-3" style="Margin:5;" for="menuPositionRight">Right</label>
								<input class="form-check-input" type="radio" name="Menuposition" data-id="menuPositionRight" id="menuPositionRight" value="1">
							</div>
						</div>


					</div>
					<hr />

					<div class="row m-3">

						<div class="col-4">Lines per page</div>
						<div class="col-2">
							<input min="1" max="46" data-focus=" " data-field="linesPerPage" data-id="linesPerPage" style="max-width:40px;" type="number" value="46" class="form-control form-control-sm" placeholder="">
						</div>

						<div class="col-4">Print QR code in bills</div>
						<div class="col-2 custom-control custom-switch ">
							<input type="checkbox" class="custom-control-input " data-id="printQRcode" id="printQRcode" data-field="printQRcode">
							<label class="custom-control-label " for="printQRcode"></label>
						</div>

					</div>

					<div class="row m-3">
						<div class="col-4">Bill Header</div>
						<div class="col-2">
							<input data-focus=" " data-field="billHeader" data-id="billHeader" type="text" value="" class="form-control form-control-sm" placeholder="">
						</div>
					</div>

					<div class="row m-3">
						<div class="col-4">Special Message</div>
						<div class="col-8">
							<input data-focus=" " data-field="specialMessage" data-id="specialMessage" type="text" value="" class="form-control form-control-sm" placeholder="">
						</div>
					</div>
					<hr />

					<div class="text-center pt-4 pr-4">
						<button data-focus="" onclick="SettingsForm.updateOptions()" data-id="saveOptions" type="button" class="btn btn-success">Save</button>
						<button data-id="cancelOptions" type="button" class="btn btn-warning">Cancel</button>

					</div>


				</div>

			</div>

			<!-- CONTACT INFO START -->
			<div class="tab-pane fade p-4" id="contact" role="tabpanel" aria-labelledby="contact-tab">
				<div class="contactContainer" data-id="contactContainer" style="color:#1d4db7;">

					<div class="row m-1 mt-0">
						<div class="col">Store Name</div>
						<div class="col-9"><input data-focus="" data-first-focus="" data-id="storeName" autocomplete="google-stop-doing-this" type="text" value="<?= $authData["storeName"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div>
					</div>

					<div class="row m-1 mt-0">
						<div class="col">Email</div>
						<div class="col-9"><input data-focus="" data-id="email" autocomplete="google-stop-doing-this" type="email" value="<?= $authData["email"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div>
					</div>

					<div class="row m-1">
						<div class="col">Contact</div>
						<div class="col-9"><input data-id="contact" data-focus="" autocomplete="google-stop-doing-this" type="tel" value="<?= $authData["mobile"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div>
					</div>

					<div class="row m-1">
						<div class="col">WhatsApp</div>
						<div class="col-9"><input data-id="whatsApp" data-focus="" autocomplete="google-stop-doing-this" type="tel" value="<?= $authData["whatsApp"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div>
					</div>


				</div>





				<div class="text-center pt-4 pr-4">
					<button data-focus="" onclick="SettingsForm.updateContact()" data-id="saveContact" type="button" class="btn btn-success">Save</button>
					<button data-id="cancelContact" onclick="SettingsForm.restoreContactState()" type="button" class="btn btn-warning">Cancel</button>

				</div>
			</div>

			<!-- CONTACT INFO -->

			<!-- BEGIN KEY Config -->
			<div class="tab-pane fade p-4" id="keysConfiguration" role="tabpanel" aria-labelledby="keysConfiguration-tab">
				<div class="keysConfigurationContainer" data-id="keysConfigurationContainer" style="color:#1d4db7; border: 1px solid #A0A0FF; max-width:600px;  border-radius:3px; ">
					<div class="row m-0" style="background-color:#90A0FF;color:#FFFFFF; text-shadow: 0px 1px 1px black;">
						<div class="col-6 p-0"><b class="ml-2"> KEYS</b></div>
						<div class="col-6 p-0"><b class="ml-2"> FUNCTIONALITY</b></div>
					</div>
					<div class="row m-0">
						<div class="col-6 p-0" style="border-right:1px solid #A0B0FF;" data-id="keyNameContainer"></div>
						<div class="col-6 p-0" data-id="keyFunctionContainer"></div>

					</div>


				</div>
				<div class="text-center pt-4 pr-4">
					<button data-focus="" onclick="SettingsForm.updateKeyConfiguration()" data-id="saveKeys" type="button" class="btn btn-success">Save</button>
					<button data-id="cancelKeys" onclick="SettingsForm.populateKeyConfiguration(),eventStack.restoreState()" type="button" class="btn btn-warning">Cancel</button>

				</div>

			</div>

			<!-- BEGIN FEEDBACK -->

			<div class="tab-pane fade p-4" id="feedback" role="tabpanel" aria-labelledby="feedback-tab">
				<div class="feedbackContainer" data-id="feedbackContainer" style="color:#1d4db7; border: 1px solid #A0A0FF; max-width:600px;  border-radius:3px; ">

					<fieldset class="card px-0 pb-2" style="">
						<legend class="ml-0 p-1  text-left card" style="color:#1d4db7; display:inline-block; font-size:0.9em; width:inherit; background-color:#e9ecef">
							Write something here, press shift + enter to start new line </legend>
						<textarea data-focus=" " data-field="feedback" data-id="feedback" style="border-width:0px;" rows=6></textarea>

					</fieldset>
				</div>
				<div class="p-1 text-left" style="font-size:0.8em; width:inherit;">Your feedback is important to us!</div>

				<div class="text-center pt-4 pr-4">
					<button data-focus="" onclick="SettingsForm.saveFeedback()" data-id="savemessage" type="button" class="btn btn-success">Save</button>
					<button data-id="cancelFeedback" onclick="eventStack.restoreState()" type="button" class="btn btn-warning">Cancel</button>

				</div>
			</div>

			<script>
				var dragSource = null;

				function dragEnter(e) {
					if (e.target != dragSource) {
						e.target.style.color = "red";
						e.target.style.borderLeft = "1px solid red";
					}
				}

				function dragLeave(e) {
					if (e.target != dragSource) {
						e.target.style.color = "";
						e.target.style.borderLeft = "";
					}
				}

				function dragStart(e) {
					//  e.preventDefault();
					dragSource = e.target;
					e.target.style.color = "green";
					e.target.style.borderLeft = "1px solid green";
					//  e.dataTransfer.setData("d",e.target.id);
				}

				function dragEnd(e) {
					dragSource.style.color = "";
					dragSource.style.borderLeft = "";
					// console.log(e.target);
				}

				function drop(e) {
					var s = dragSource; //document.getElementById( e.dataTransfer.getData("d"));
					var t = e.target;
					//  console.log(s.innerHTML+" : "+ t.innerHTML);
					if (s != null && s != t)
						swap(s, t);
					t.style.color = "";
					t.style.borderLeft = "";
				}

				function swap(node1, node2) {
					// var afterNode2 = node2.nextElementSibling;
					var parent = node1.parentNode;
					// node1.replaceWith(node2);


					var t = document.createElement("hr");
					parent.insertBefore(t, node1);
					parent.insertBefore(node1, node2);
					parent.insertBefore(node2, t);
					parent.removeChild(t);


				}
			</script>

			<!-- END KEY Config  -->
		</div>

	</div>
</div>
<style type="text/css">
	.nav-tabs {
		border-bottom: 1px solid #5080FF;
	}

	.nav-tabs .nav-item.show .nav-link,
	.nav-tabs .nav-link.active {
		color: #3080FF;
		background-color: #fff;
		border-color: #5080FF #5080FF #fff;
		text-shadow: 0px 1px 1px black;
	}

	.nav-link {
		color: #3080FF;
	}

	.nav-link:hover {
		color: #3080FF;
		border: 1px solid transparent;
	}


	.my1 {
		color: #0050EF;
		background-color: rgb(235, 235, 250);
		font-size: 1em;
		border-bottom: 1px solid #C0D0FF;
		border-left: 1px solid transparent;
		margin-top: 0px;
		padding: 5px 8px 5px 8px;
		cursor: default;
	}

	.my1 {
		color: #0050EF;
		border-bottom: 1px solid #C0D0FF;
		border-left: 1px solid transparent;
		padding: 5px 8px 5px 8px;
		margin-top: 1px;

	}

	.my1:nth-child(odd) {
		background-color: rgb(240, 240, 250);
	}

	.my1:nth-child(even) {
		background-color: rgb(245, 245, 250);
	}

	.my {
		color: #0050EF;
		font-size: 1em;
		border-bottom: 1px solid #C0D0FF;
		border-left: 1px solid transparent;
		margin-top: 0px;
		padding: 5px 8px 5px 8px;
		cursor: default;
		display: flex;

	}

	.my .info {
		flex-grow: 1;
	}

	.my:nth-child(odd) {
		background-color: rgb(240, 240, 250);
	}

	.my:nth-child(even) {
		background-color: rgb(245, 245, 250);
	}

	.my:hover {
		background-color: rgb(230, 240, 250);
	}

	.my .download {
		color: #3080FF;
		padding: 3px 8px 3px 8px;

	}

	.my .download:hover {
		color: red;
	}

	.backupscontainer {
		border: 1px solid #A0B0FF;
		height: 300px;
		overflow: auto;
		padding: 0px;
		border-radius: 5px;
		max-width: 500px;

	}
</style>
<script>
	var SettingsForm = new DataForm("SettingsForm");

	var keyDownFormatter = function(e) {
		var target = e.target;
		var sVal = target.value.toLowerCase();
		switch (e.which) {
			case 38:
			case 40:

				var val = Number(target.value);

				if (val == 0)
					val = 1;
				if (e.which == 38) {
					if (isNaN(val)) {
						if (sVal == "never")
							val = "Today";
						else if (sVal == "today")
							val = 1;
					} else
						val++;
				} else if (e.which == 40) {
					if (isNaN(val)) {
						// var sValue= target.value.toLowerCase();
						if (sVal == "today")
							val = "Never";
						else if (sVal == "never")
							val = "Never";
					} else if (val == 1)
						val = "Today";
					else
						val--;
				}
				target.value = val;
				e.preventDefault();
				e.stopPropagation();
				break;
			case 48: //0
			case 49: //1
			case 50:
			case 51:
			case 52:
			case 53:
			case 54:
			case 55:
			case 56:
			case 57: // 9
				break;
			case 8: // Backspace  
				if (sVal == "never" || sVal == "today") {
					e.preventDefault();
					e.stopPropagation();
				}
				break;
			default:
				e.preventDefault();
				e.stopPropagation();

		}
	};
	var setValueFormatter = function(val) {
		//val=val.toLowerCase();
		if (val == -1 || val == "-1")
			val = "Never";
		else if (val == 0 || val == "0")
			val = "Today";
		this.value = val;
	}

	var getValueFormatter = function() {
		var val = this.value.toLowerCase();
		if (val == "never")
			return -1;
		else if (val == "today")
			return 0;
		else
			return this.value;
	}

	SettingsForm.init = function() {

		this.backupHistory.addEventListener("keydown", keyDownFormatter);
		this.cashHistory.addEventListener("keydown", keyDownFormatter);
		this.backupHistory.setValue = setValueFormatter;
		this.cashHistory.setValue = setValueFormatter;
		this.backupHistory.getValue = getValueFormatter;
		this.cashHistory.getValue = getValueFormatter;
		///////////////////////////////////////
		this.fontSize.oninput = function() {
			this.setAttribute("title", this.value);
		};

		var linesPerPage = 0;
		this.tabRef = SideBar.settings;
		this.saveContactState();

		this.cancelPassword.onclick = function() {
			eventStack.restoreState()
		}

		this.cancelContact.onclick = function() {
			eventStack.restoreState()
		}
		this.cancelOptions.onclick = function() {
			SettingsForm.applySettings();
			eventStack.restoreState();

		};
		this.sendJSON("../functions.php?action=getsettings", {})
			.then(function(response) {

				SettingsForm.DATA = response;
				var _options = {};
				if (response.options.status) {
					row = response.options.data;
					row.forEach(function(r) {
						_options[r.optionName] = r.value;
					});

				}
				OPTIONS = _options;

				SettingsForm.sendJSON("../functions.php?action=init&days=" + OPTIONS.cashHistory, {})
					.then(function(response) {


					}).catch(function(e) {
						console.log(e);
					});
				SettingsForm.applySettings();
				Dashboard.showShortcutBanner({});
				SettingsForm.populateBackupFiles();
				SettingsForm.populateKeyConfiguration();

			}).catch(function(e) {
				console.log(e);
			});
		this.backupsTableContainer.innerHTML = "";
	};

	SettingsForm.populateBackupFiles = function() {

		backups = this.DATA.backups.data;
		backups.forEach(function(row) {
			var el = document.createElement("DIV");
			el.setAttribute("class", "my");
			var info = document.createElement("DIV");
			info.setAttribute("class", "info");
			info.innerHTML = row.date;
			var dw = document.createElement("DIV");
			dw.setAttribute("class", "download");
			dw.setAttribute("title", "download");
			dw.innerHTML = '<i class="fa fa-download fw"></i>';
			dw.onclick = function(e) {
				SettingsForm.download("../functions.php?action=downloadfile&link=" + row.link);
			};

			var gdrive = document.createElement("DIV");
			gdrive.setAttribute("class", "save-to-drive");
			gdrive.data_src = "../functions.php?action=downloadfile&link=" + row.link;
			gdrive.data_filename = "File-" + row.date;

			el.appendChild(info);
			el.appendChild(dw);
			el.appendChild(gdrive);
			SettingsForm.backupsTableContainer.appendChild(el);
		});

		//	var sc=gdrive= document.createElement("SCRIPT");
		//	sc.setAttribute("src","https://apis.google.com/js/platform.js");
		//		document.body.appendChild(sc);
	}
	SettingsForm.parseTags = function() {
		var buttons = document.querySelectorAll(".save-to-drive");
		buttons.forEach(function(b) {
			b.setAttribute("class", "");
			gapi.savetodrive.render(b, {
				"src": b.data_src,
				"filename": b.data_filename,
				"sitename": "BillSoft"
			})

		});
	}

	SettingsForm.updateKeyConfiguration = function() {
		var keyNameContainer = this.keyNameContainer;
		var keyFunctionContainer = this.keyFunctionContainer;
		var keys = JSON.parse(JSON.stringify(this.DATA.keyConfiguration.data));

		var c = keyFunctionContainer.children;
		for (var i = 0; i < keys.length; i++) {
			keys[i].functionality = c[i].getAttribute("functionality");
			keys[i].functionalityCode = c[i].getAttribute("functionalityCode");
		}
		//console.log(keys);

		SettingsForm.sendJSON("../functions.php?action=updatekeyconfiguration", {
				"data": keys
			})
			.then(function(response) {
				if (response.status) {
					SettingsForm.DATA.keyConfiguration.data = keys;
					DataForm.showSuccess(response.message);
				} else
					DataForm.showError(response.message);

			})
			.catch(function(e) {
				console.log();
			});
	}

	SettingsForm.populateKeyConfiguration = function() {
		var keyNameContainer = this.keyNameContainer;
		var keyFunctionContainer = this.keyFunctionContainer;
		keyNameContainer.innerHTML = "";
		keyFunctionContainer.innerHTML = "";
		keyConfiguration = this.DATA.keyConfiguration.data;

		keyConfiguration.forEach(function(r) {
			var key = document.createElement("div");
			key.setAttribute("class", "my1");
			key.setAttribute("key", r.key);
			key.setAttribute("keyCode", r.keyCode);
			key.innerHTML = "<b>" + r.key + "</b>";
			keyNameContainer.appendChild(key);

			var keyFunction = document.createElement("div");
			keyFunction.setAttribute("class", "my1");
			keyFunction.setAttribute("functionality", r.functionality);
			keyFunction.setAttribute("functionalityCode", r.functionalityCode);
			keyFunction.setAttribute("draggable", "true");
			keyFunction.setAttribute("ondragenter", "dragEnter(event)");
			keyFunction.setAttribute("ondragleave", "dragLeave(event)");
			keyFunction.setAttribute("ondragstart", "dragStart(event)");
			keyFunction.setAttribute("ondrop", "drop(event)");
			keyFunction.setAttribute("ondragover", "event.preventDefault();");
			keyFunction.setAttribute("ondragend", "dragEnd(event)");
			keyFunction.innerHTML = r.functionality;
			keyFunctionContainer.appendChild(keyFunction);
		});
		// <div class="my1" > Alt + A</div>
		// <div ondragenter="dragEnter(event)" ondragleave="dragLeave(event)" ondragstart="dragStart(event)"   ondrop="drop(event)" ondragover="event.preventDefault();"  ondragend="dragEnd(event)" class="my1" draggable="true" > Add New Account</div>


	}
	SettingsForm.saveFeedback = function() {
		if (SettingsForm.feedback.value.length == 0) {
			DataForm.showError("Please write something about us!");
			return;
		}
		var obj = {
			"message": SettingsForm.feedback.value
		}
		SettingsForm.sendJSON("../functions.php?action=savefeedback", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess("Thanks for your feedback");
					SettingsForm.clear();
				} else
					DataForm.showError(response.message);

			})
			.catch(function(e) {
				console.log(e);
			});
	}



	SettingsForm.onSaveInstanceState = function() {

	}

	SettingsForm.onRestoreInstanceState = function() {

	}

	SettingsForm.updatePassword = function() {

		if (SettingsForm.newPswd.value.length < 5) {
			DataForm.showWarning("Password must be more than 4 characters");
			return;
		}
		var obj = {
			"oldPswd": SettingsForm.oldPswd.value,
			"newPswd": SettingsForm.newPswd.value,
			"confirmPswd": SettingsForm.confirmPswd.value,
			"masterPswd": SettingsForm.masterPswd.value
		};
		SettingsForm.sendJSON("../functions.php?action=updatepassword", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess("Password updated Successfully");
					// window.location="../index.php";
					location.reload();

				} else
					DataForm.showError(response.message);

			})
			.catch(function(e) {
				console.log(e);
			});

	}

	SettingsForm.updateOptions = function() {
		var menuPos = SettingsForm.menuPositionLeft.checked ? 0 : 1;
		var options = [{
				a: "autoApplyGst",
				b: this.autoApplyGst.checked ? 1 : 0,
				//	c: null
			},
			{
				a: "autoApplyDiscount",
				b: this.autoApplyDiscount.checked ? 1 : 0,
				//	c: null
			},
			{
				a: "overridePrice",
				b: this.overridePrice.checked ? 1 : 0,
				//c: null
			},
			{
				a: "showCurrencyNotes",
				b: this.showCurrencyNotes.checked ? 1 : 0,
				//c: null
			},
			{
				a: "backupHistory",
				b: this.backupHistory.getValue(),
				//	c: null
			}, /// Must invoke custome getValue function
			{
				a: "cashHistory",
				b: this.cashHistory.getValue(),
				//	c: null
			},
			{
				a: "fontSize",
				b: this.fontSize.value,
				//	c: null
			},
			{
				a: "menuPosition",
				b: menuPos,
				//	c: null
			},
			{
				a: "stockAlerts",
				b: this.stockAlerts.checked ? 1 : 0,
				//	c: null
			},
			{
				a: "linesPerPage",
				b: this.linesPerPage.value,
				//	c: null
			},
			{
				a: "printQRcode",
				b: this.printQRcode.checked ? 1 : 0,
				//	c: null
			},
			{
				a: "billHeader",
				//b: null,
				b: this.billHeader.value
			},
			{
				a: "specialMessage",
				//b: null,
				b: this.specialMessage.value
			}
		];
		// console.log(obj); 

		SettingsForm.sendJSON("../functions.php?action=updateoptions", {
				"data": options
			}).then(function(response) {
				if (response.status) {
					DataForm.showSuccess("Settings updated Successfully");
					options.forEach(function(row) {
						OPTIONS[row.a] = row.b;
					});
				} else {
					DataForm.showError(response.message);
				}
				SettingsForm.applySettings();

			})
			.catch(function(e) {
				console.log();
			});

	}

	SettingsForm.updateContact = function() {
		var obj = {
			"storeName": SettingsForm.storeName.value,
			"email": SettingsForm.email.value,
			"contact": SettingsForm.contact.value,
			"whatsApp": SettingsForm.whatsApp.value
		}
		SettingsForm.sendJSON("../functions.php?action=updatecontact", obj)
			.then(function(response) {
				if (response.status) {
					DataForm.showSuccess("Contacts updated Successfully");
					SettingsForm.saveContactState();
					if (Dashboard) {
						Dashboard.storeName.innerText = SettingsForm.storeName.value;
					}
				} else
					DataForm.showError(response.message);

			})
			.catch(function(e) {
				console.log(e);
			});

	}

	SettingsForm.applySettings = function() {
		SettingsForm.populateWith(OPTIONS);
		SettingsForm.backupHistory.setValue(OPTIONS.backupHistory);
		SettingsForm.cashHistory.setValue(OPTIONS.cashHistory);
		document.body.style.fontSize = OPTIONS.fontSize + "em";
		this.fontSize.setAttribute("title", OPTIONS.fontSize);
		var menuP = Number(OPTIONS.menuPosition);
		if (menuP == 0) {
			SettingsForm.menuPositionLeft.checked = true
			SideBar.NavigateLeft();
		} else if (menuP == 1) {
			SettingsForm.menuPositionRight.checked = true
			SideBar.NavigateRight();
		}

	}
	SettingsForm.saveContactState = function() {
		this.contactState = {
			"storeName": this.storeName.value,
			"email": this.email.value,
			"contact": this.contact.value,
			"whatsApp": this.whatsApp.value
		};
	}

	SettingsForm.restoreContactState = function() {
		if (this.contactState) {
			var contactState = this.contactState;
			this.storeName.value = contactState.storeName;
			this.email.value = contactState.email;
			this.contact.value = contactState.contact;
			this.whatsApp.value = contactState.whatsApp;
		}
	}
</script>
<div class="input-group btn-group-sm input-group-sm mb-0">
	<div class="input-group-prepend ml-0">
		<span class="input-group-text">From</span>
	</div>
	<input data-focus="" data-first-focus="" class="form-control " style="max-width:180px" type="date" data-id="fromDate" value=<?php echo date('Y-m-d', strtotime('monday this week')); ?>>

	<div class="input-group-prepend ml-2">
		<span class="input-group-text">To</span>
	</div>
	<input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d', strtotime('sunday this week')); ?>>
</div>