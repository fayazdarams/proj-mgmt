<?php
include "pages/Common/user.php";
header("Cache-Control: no-cache");
$u = new User();
$u->clearCookies();
include "pages/Common/DataForm.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">


	<script>
		var loadingError = false;

		document.addEventListener('DOMContentLoaded', function() {
			if (loadingError) {
				document.body.innerHTML =
					'<div class="errorContainer"><div class="error"><i class="fa fw fa-exclamation-triangle"></i><span>Missing Files! Check Your internet Connection!</span></div></div>'
			}
			document.body.style.display = 'block';
		})


		window.addEventListener('online', function() {
			online();
		});
		window.addEventListener('offline', function() {
			offline();
		});

		function online() {
			$(".offline").remove();
		}

		function offline() {
			var offlineTag = document.createElement("DIV");
			offlineTag.setAttribute("style",
				"width:100%;height:100%; background-color:rgba(0,0,0,0.5); position:fixed; top:0px; z-index:9999;");
			offlineTag.setAttribute("class", "offline d-flex justify-content-center");
			offlineTag.innerHTML =
				'<div class="text-warning text-center align-self-center"><i class="display-1 fa fw fa-exclamation-triangle"></i> <br><div class="m-3 display-4">No internet Connection!</div></div>';

			document.body.appendChild(offlineTag);
			offlineTag.focus();
		}
	</script>


	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" onerror="loadingError = true" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" onerror="loadingError = true" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" onerror="loadingError = true"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js" onerror="loadingError = true"></script>



	<style type="text/css">
		body {
			display: none;
		}

		.errorContainer {
			width: 100%;
			height: 100%;
			display: flex;
			flex-direction: row;
			justify-content: center;
			align-items: center;
			font-size: xx-large;
			color: red;
		}

		.error {
			border: 2px solid black;
			padding: 30px;
			box-shadow: inset 2px 2px 5px red, inset -2px -2px 5px red;
		}


		.form-floating>label {
			margin-top: 0em;
			margin-bottom: 0.75em;
			float: none;
			width: auto;
		}

		.eye-icon {
			position: absolute;
			top: 50%;
			transform: translateY(-50%);
			right: 20px;
			cursor: pointer;
		}

		.modal-header {
			padding: 0;
		}

		.modal-footer {
			padding: 0;
		}

		.modal-open {
			overflow-y: hidden;
		}

		.form-control-user {
			font-size: .8rem;
			border-radius: 2rem;
			padding: 1rem 1rem;
		}

		.form-control:invalid {
			background-image: none !important;
		}

		.form-control:valid {
			background-image: none !important;
		}

		.btn-user,
		.btn-user:disabled,
		.btn-user:hover {
			/*font-size: .8rem;
			/*border-radius: 2rem; 
			padding: 1rem 1rem;
			*/
			background-color: #3f51b5;
			color: white;
			font-family: sans-serif;
			font-size: 14px;
			font-weight: 540;
			letter-spacing: 0.0892857143em;
		}

		.btn-user:focus {
			outline: auto !important;
		}

		.global-message-box {
			right: 1px;
			top: 2px;
			cursor: default;
			position: fixed;
			box-shadow: -1px 1px 5px #404040;
			border-left: 4px solid #4992ff;
			border-top: 1px solid #ddf4fb;
			border-right: 1px solid #ddf4fb;
			border-bottom: 1px solid #9696fe;

			margin-top: 0px !important;
			max-width: 400px;
			border-radius: 4px;
			z-index: 9999;
		}

		.wrapper {
			display: flex;
			width: 100%;
			align-items: stretch;
		}

		a {
			text-decoration: none;
		}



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

		.progress {
			--bs-progress-height: 0.5rem;
		}
	</style>
</head>

<body class="bg-gradient-primary">
	<div class="container" id="LoginPage">
		<div class="row justify-content-center">
			<div class="col-4">
				<div class="card my-5 shadow">
					<div class="card-body" style="padding: 3rem 3rem 1rem 3rem;">
						<form id="loginForm" class="row requires-validation" novalidate>
							<fieldset>
								<div class="form-floating mb-5">
									<input data-id="uname" data-field="uname" data-focus type="text" class="form-control form-control-sm" autocomplete="off" autofocus required>
									<label for="uname">User</label>
									<div class="invalid-feedback position-absolute">Please enter User Name</div>
								</div>
								<div class="form-floating mb-5">
									<input data-id="pswd" data-field="pswd" data-focus id="pswd" type="password" class="form-control form-control-sm" autocomplete="off" required>
									<label for="pswd">Password</label>
									<div class="invalid-feedback position-absolute">Please enter Password</div>
									<span onclick="NewUserForm.togglePassword('pswd','pswd-eye','pswd-eye-slash')">
										<i class="fas fa-eye eye-icon" id="pswd-eye" style="display: none"></i>
										<i class="fas fa-eye-slash eye-icon" id="pswd-eye-slash" style="display: block;"></i>
									</span>
								</div>
							</fieldset>
							<div class="text-center">
								<button data-id="loginBtn" data-focus type="button" class="btn btn-user" onclick="login()">Login</button>
							</div>
						</form>
						<hr>
						<div class="input-group-append d-flex justify-content-between mt-3" data-id="newUserOption">
							<a data-bs-toggle="modal" data-bs-target="#_NewUserForm" type="button" class="btn btn-user cursor-pointer" style="background-color: white;color:black;" onclick="NewUserForm.refresh();" href="#">Register</a>
							<a data-bs-toggle="modal" data-bs-target="#_ForgotPassword" type="button" class="btn btn-user cursor-pointer" style="background-color: white;color:black;" onclick="ForgotPassword.refresh(),(ForgotPassword.userNameF.value=LoginPage.uname.value)" href="#">Forgot password</a>
						</div>
					</div>
					<div data-id="progress" class="progress" style="visibility:hidden;border-radius:0px;">
						<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		var LoginPage = new DataForm("LoginPage");

		function login() {

			if (!loginForm.checkValidity()) {
				loginForm.classList.add('was-validated');
				var invalidFields = loginForm.querySelectorAll('.form-control:invalid')
				if (invalidFields.length > 0)
					invalidFields[0].focus();
				return;
			}

			LoginPage.progress._visible();

			LoginPage.sendJSON("functions.php?action=login", LoginPage.getDataFieldsAsObject())
				.then(function(response) {
					LoginPage.progress._invisible();
					var obj = response;
					if (obj.verified) {
						if (obj.expiryAlert)
							alert(obj.message);
						document.body.innerHTML = "";
						window.location = obj.redirect;
					} else {
						DataForm.showError(obj.message);
					}

				})
				.catch(function(ex) {
					LoginPage.progress._invisible();
					DataForm.showError(ex.statusText);
				});

		}
	</script>


	<div class="modal" id="_NewUserForm" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title w-100 text-center" style="color: blueviolet;" data-id="title">New User Registration Form</h5>
					<!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
				</div>
				<div class="modal-body">
					<!--  BODY-->
					<form id="newuserForm" class="row requires-validation" novalidate>
						<div style="max-width:800px;" class="container">
							<div class="row">
								<input data-id="id" data-field="id" type="hidden">
								<input data-id="storeNumber" data-field="storeNumber" type="hidden">
								<input data-id="role" data-field="role" type="hidden">
								<input data-id="loggedIn" data-field="loggedIn" type="hidden">
								<input data-id="validUpTo" data-field="validUpTo" type="hidden">
								<input data-field="masterPassword" type="hidden">
								<input data-field="usernameEnc" type="hidden">
								<div class="col-6">
									<fieldset>
										<div class="form-floating mb-5">
											<!-- To have the Labels float, put plcaeholder attribute also i.e placeholder="Name" -->
											<input data-id="userName" data-field="userName" data-focus data-first-focus id="userName" type="text" class="form-control form-control-sm pb-0" autocomplete="off" required pattern="[a-z]{5}" autofocus>
											<label for="userName">UserName</label>
											<!-- <div class="invalid-feedback position-absolute">Please enter Name</div> -->
											<div id="userNameError" class="invalid-feedback position-absolute">Please enter User Name</div>
										</div>

										<div class="form-floating mb-5">
											<input data-id="password" data-field="password" data-focus id="password" type="password" class="form-control form-control-sm pb-0" autocomplete="off" required pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8}">
											<label for="password">password</label>
											<div id="passwordError" class="invalid-feedback position-absolute">Please enter Password</div>
											<span onclick="NewUserForm.togglePassword('password','password-eye','password-eye-slash')">
												<i class="fas fa-eye eye-icon" id="password-eye" style="display: none"></i>
												<i class="fas fa-eye-slash eye-icon" id="password-eye-slash" style="display: block;"></i>
											</span>
										</div>
										<div class="form-floating mb-5">
											<input data-id="cnfrmPassword" data-focus id="cnfrmPassword" type="password" class="form-control form-control-sm pb-0" autocomplete="off" required>
											<label for="cnfrmPassword">confirm Password</label>
											<div id="cnfrmPasswordError" class="invalid-feedback position-absolute">Please enter Confirm Password</div>
											<span onclick="NewUserForm.togglePassword('cnfrmPassword','cnfrmPassword-eye','cnfrmPassword-eye-slash')">
												<i class="fas fa-eye eye-icon" id="cnfrmPassword-eye" style="display: none"></i>
												<i class="fas fa-eye-slash eye-icon" id="cnfrmPassword-eye-slash" style="display: block;"></i>
											</span>
										</div>
									</fieldset>
								</div>

								<div class="col-6">
									<fieldset>
										<div class="form-floating mb-5">
											<input data-id="storeName" data-field="storeName" data-focus type="text" class="form-control form-control-sm" autocomplete="off" required>
											<label for="storeName">storeName</label>
											<div class="invalid-feedback position-absolute">Please enter StoreName</div>
										</div>

										<div class="form-floating mb-5">
											<input data-id="mobile" data-field="mobile" data-focus id="mobile" type="tel" class="form-control form-control-sm" autocomplete="off" required pattern="[0-9]{10}">
											<label for="mobile">Mobile</label>
											<div id="mobileError" class="invalid-feedback position-absolute">Please enter Mobile Number</div>
										</div>

										<div class="form-floating mb-5">
											<input data-id="whatsApp" data-field="whatsApp" data-focus id="whatsApp" type="tel" class="form-control form-control-sm" autocomplete="off" required pattern="[0-9]{10}">
											<label for="whatsApp">whatsApp</label>
											<div id="whatsAppError" class="invalid-feedback position-absolute">Please enter whatsApp Number</div>
										</div>

										<div class="form-floating mb-5">
											<input data-id="email" data-field="email" data-focus type="email" autocomplete="off" class="form-control form-control-sm">
											<label for="email">email</label>
										</div>
									</fieldset>
								</div>

								<div class="modal-footer">
									<button data-focus type="button" class="btn btn-user cursor-pointer" onclick="NewUserForm.submitForm()">Submit</button>
									<button data-bs-dismiss="modal" type="button" class="btn btn-warning cursor-pointer" style="background-color: #f44336;">Cancel</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		var NewUserForm = new DataForm("_NewUserForm");

		NewUserForm.init = function() {
			NewUserForm.refresh();

			this.mobile.onkeyup = function(e) {
				NewUserForm.whatsApp.value = NewUserForm.mobile.value;
				if (whatsApp.validity.valueMissing)
					whatsApp.setCustomValidity('Please enter whatsApp Number');
				else if (whatsApp.validity.patternMismatch)
					whatsApp.setCustomValidity('whatsApp must be 10 digits long');
				else
					whatsApp.setCustomValidity('');
				document.getElementById('whatsAppError').innerHTML = whatsApp.validationMessage;
			};
		};

		NewUserForm.refresh = function() {
			newuserForm.classList.remove('was-validated');
			this.focus();
		}

		NewUserForm.togglePassword = function(id, eyeIconId, eyeSlashIconId) {
			const passwordInput = document.getElementById(id);
			const eyeIcon = document.getElementById(eyeIconId);
			const eyeSlashIcon = document.getElementById(eyeSlashIconId);
			if (passwordInput.type === 'password') {
				passwordInput.type = 'text'
				eyeIcon.style.display = 'block';
				eyeSlashIcon.style.display = 'none';
			} else {
				passwordInput.type = 'password'
				eyeIcon.style.display = 'none';
				eyeSlashIcon.style.display = 'block';

			}
			passwordInput.focus();
		}


		userName.addEventListener('input', () => {
			if (userName.validity.valueMissing)
				userName.setCustomValidity('Please enter Username');
			else if (userName.validity.patternMismatch)
				userName.setCustomValidity('Username must be 5 characters long');
			else
				userName.setCustomValidity('');
			document.getElementById('userNameError').innerHTML = userName.validationMessage;

		});


		password.addEventListener('input', () => {
			if (password.validity.valueMissing)
				password.setCustomValidity('Please enter password');
			else if (password.validity.patternMismatch)
				password.setCustomValidity('Mix of smallcase,uppercase letters and digits (8 characters long)');
			else
				password.setCustomValidity('');
			document.getElementById('passwordError').innerHTML = password.validationMessage;

			if (cnfrmPassword.value) {
				if (cnfrmPassword.value != password.value)
					cnfrmPassword.setCustomValidity('Password does not match');
				else
					cnfrmPassword.setCustomValidity('');
				document.getElementById('cnfrmPasswordError').innerHTML = cnfrmPassword.validationMessage;;
			}

		});

		cnfrmPassword.addEventListener('input', () => {
			if (cnfrmPassword.validity.valueMissing)
				cnfrmPassword.setCustomValidity('Please enter Confirm Password');
			else if (cnfrmPassword.value) {
				if (cnfrmPassword.value != password.value)
					cnfrmPassword.setCustomValidity('Password does not match');
				else
					cnfrmPassword.setCustomValidity('');
			}
			document.getElementById('cnfrmPasswordError').innerHTML = cnfrmPassword.validationMessage;
		});


		mobile.addEventListener('input', () => {
			if (mobile.validity.valueMissing)
				mobile.setCustomValidity('Please enter Mobile Number');
			else if (mobile.validity.patternMismatch)
				mobile.setCustomValidity('Mobile must be 10 digits long');
			else
				mobile.setCustomValidity('');
			document.getElementById('mobileError').innerHTML = mobile.validationMessage;

		});

		whatsApp.addEventListener('input', () => {
			if (whatsApp.validity.valueMissing)
				whatsApp.setCustomValidity('Please enter whatsApp Number');
			else if (whatsApp.validity.patternMismatch)
				whatsApp.setCustomValidity('whatsApp must be 10 digits long');
			else
				whatsApp.setCustomValidity('');
			document.getElementById('whatsAppError').innerHTML = whatsApp.validationMessage;

		});

		NewUserForm.submitForm = function() {
			if (!newuserForm.checkValidity()) {
				newuserForm.classList.add('was-validated');
				var invalidFields = newuserForm.querySelectorAll('.form-control:invalid')
				if (invalidFields.length > 0)
					invalidFields[0].focus();
				return;
			}

			var obj = {
				data: this.getDataFieldsAsObject()
			};
			NewUserForm.sendJSON("functions.php?action=newuser", obj)
				.then(function(response) {

					if (response.status) {
						// window.location="../index.php";
						window.location = "index.php";
						DataForm.showSuccess("User created Successfully");


					} else {
						console.log(response.message);
						DataForm.showError(response.message);
					}

				})
				.catch(function(e) {
					console.log(e);
					DataForm.showError(e);
				});

		}
		NewUserForm.init();
	</script>


	<div class="modal" id="_ForgotPassword" data-bs-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title w-100 text-center" style="color: blueviolet;" data-id="title">Forgot Password Form</h5>
					<!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
				</div>
				<div class="modal-body">
					<!--  BODY-->
					<form id="forgotPasswordForm" class="row requires-validation" novalidate>
						<div style="max-width:800px;" class="container">
							<div class="row">
								<input data-id="pn" data-field="pn" type="hidden">
								<input data-id="usernameEnc" data-field="usernameEnc" type="hidden">
								<div class="col">
									<fieldset>
										<div data-id="userNameFGroup" class="form-floating mb-5">
											<!-- To have the Labels float, put plcaeholder attribute also i.e placeholder="Name" -->
											<input data-id="userNameF" data-field="userNameF" data-focus data-first-focus id="userNameF" type="text" class="form-control form-control-sm pb-0" autocomplete="off" required>
											<label id="userNameFLabel" for="userNameF">UserName</label>
											<div id="userNameFError" class="invalid-feedback position-absolute">Please enter User Name</div>
										</div>

										<div data-id="verificationCodeGroup" class="form-floating mb-5">
											<input data-id="verificationCode" data-field="verificationCode" data-focus id="verificationCode" type="number" class="form-control form-control-sm" autocomplete="off" required>
											<label id="verificationCodeLabel" for="verificationCode">Verification Code</label>
											<div id="verificationCodeError" class="invalid-feedback position-absolute">Please enter Verification Code</div>
										</div>

										<div data-id="newPasswordGroup" class="form-floating mb-5">
											<input data-id="newPassword" data-field="newPassword" data-focus id="newPassword" type="password" class="form-control form-control-sm" autocomplete="off" required pattern="(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9]).{8}">
											<label id="newPasswordLabel" for="newPassword">Password</label>
											<div id="newPasswordError" class="invalid-feedback position-absolute">Please enter Password</div>
											<span onclick="NewUserForm.togglePassword('newPassword','newPasswordEye','newPasswordEyeSlash')">
												<i class="fas fa-eye eye-icon" id="newPasswordEye" style="display: none"></i>
												<i class="fas fa-eye-slash eye-icon" id="newPasswordEyeSlash" style="display: block;"></i>
											</span>
										</div>

										<div data-id="cnfrmNewPasswordGroup" class="form-floating mb-5">
											<input data-id="cnfrmNewPassword" data-field="cnfrmNewPassword" data-focus id="cnfrmNewPassword" type="password" class="form-control form-control-sm" autocomplete="off" required>
											<label id="cnfrmNewPasswordLabel" for="cnfrmNewPassword">confirm Password</label>
											<div id="cnfrmNewPasswordError" class="invalid-feedback position-absolute">Please enter Confirm Password</div>
											<span onclick="NewUserForm.togglePassword('cnfrmNewPassword','cnfrmNewPasswordEye','cnfrmNewPasswordEyeSlash')">
												<i class="fas fa-eye eye-icon" id="cnfrmNewPasswordEye" style="display: none"></i>
												<i class="fas fa-eye-slash eye-icon" id="cnfrmNewPasswordEyeSlash" style="display: block;"></i>
											</span>
										</div>
									</fieldset>
								</div>
								<div class="modal-footer">
									<button data-focus class="btn btn-user cursor-pointer" type="button" style="float:right;" data-id="next">Next</button>
									<button class="btn btn-warning cursor-pointer" data-bs-dismiss="modal" type="button" style="background-color: #f44336;">Cancel</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<script>
		var ForgotPassword = new DataForm("_ForgotPassword");

		ForgotPassword.init = function() {
			this.refresh();
		}
		ForgotPassword.refresh = function() {
			forgotPasswordForm.classList.remove('was-validated');
			this.focus();
			this.userNameF._enable();
			ForgotPassword.userNameFGroup._show();
			this.next._show();
			this.verificationCodeGroup._hide();
			this.newPasswordGroup._hide();
			this.cnfrmNewPasswordGroup._hide();

			//Reset validationMessages on fields with multiple validation Messages
			newPassword.setCustomValidity('Please enter Password');
			document.getElementById('newPasswordError').innerHTML = newPassword.validationMessage;
			cnfrmNewPassword.setCustomValidity('Please enter Confirm Password');
			document.getElementById('cnfrmNewPasswordError').innerHTML = cnfrmNewPassword.validationMessage;

			this.clear();
			this.next.onclick = function() {
				if (ForgotPassword.userNameF.checkValidity()) {
					forgotPasswordForm.classList.remove('was-validated');
					ForgotPassword.requestPin();
				} else {
					forgotPasswordForm.classList.add('was-validated');
					ForgotPassword.userNameF.focus();
				}
			}
		}

		ForgotPassword.requestPin = function() {
			ForgotPassword.sendJSON("functions.php?action=forgotpassword", ForgotPassword.getDataFieldsAsObject())
				.then(function(response) {
					if (response.status) {
						ForgotPassword.pn.value = response.pn;
						ForgotPassword.usernameEnc.value = response.un;
						DataForm.showInfo(response.message);
						ForgotPassword.userNameF._disable();
						ForgotPassword.verificationCodeGroup._show();
						ForgotPassword.verificationCode.focus();

						ForgotPassword.next.onclick = function() {
							if (ForgotPassword.verificationCode.checkValidity()) {
								forgotPasswordForm.classList.remove('was-validated');
								ForgotPassword.verifyPin();
							} else {
								forgotPasswordForm.classList.add('was-validated');
								ForgotPassword.verificationCode.focus();
							}
						}
					} else
						DataForm.showError(response.message);
				})
				.catch(function(e) {
					console.log(e);
				});

		};


		ForgotPassword.verifyPin = function() {
			ForgotPassword.sendJSON("functions.php?action=verifypin", ForgotPassword.getDataFieldsAsObject())
				.then(function(response) {
					if (response.status) {
						ForgotPassword.userNameFGroup._hide();
						ForgotPassword.verificationCodeGroup._hide();
						ForgotPassword.newPasswordGroup._show();
						ForgotPassword.cnfrmNewPasswordGroup._show();
						ForgotPassword.newPassword.focus();
						//Check The entire form. Here we know that newPasswordGroup & cnfrmNewPasswordGroup are the only fields that can have invalid errors
						ForgotPassword.next.onclick = function() {
							if (!forgotPasswordForm.checkValidity()) {
								forgotPasswordForm.classList.add('was-validated');
								var invalidFields = forgotPasswordForm.querySelectorAll('.form-control:invalid')
								if (invalidFields.length > 0)
									invalidFields[0].focus();
							} else
								ForgotPassword.resetPassword();
						}
					} else
						DataForm.showError(response.message);

				}).catch(function(e) {
					console.log(e)
				});
		};

		ForgotPassword.resetPassword = function() {
			console.log(ForgotPassword.getDataFieldsAsObject());
			ForgotPassword.sendJSON("functions.php?action=resetpassword", ForgotPassword.getDataFieldsAsObject())
				.then(function(response) {
					if (response.status) {
						DataForm.showInfo(response.message);
						ForgotPassword.next._hide();
						setTimeout(() => {
							$("#_ForgotPassword").modal("hide");
						}, 1000);
					} else
						DataForm.showError(response.message);

				}).catch(function(e) {
					console.log(e)
				});
		};
		newPassword.addEventListener('input', () => {
			if (newPassword.validity.valueMissing)
				newPassword.setCustomValidity('Please enter password');
			else if (newPassword.validity.patternMismatch)
				newPassword.setCustomValidity('Mix of smallcase,uppercase letters and digits (8 characters long)');
			else
				newPassword.setCustomValidity('');
			document.getElementById('newPasswordError').innerHTML = newPassword.validationMessage;

			if (cnfrmNewPassword.value) {
				if (cnfrmNewPassword.value != newPassword.value)
					cnfrmNewPassword.setCustomValidity('Password does not match');
				else
					cnfrmNewPassword.setCustomValidity('');
				document.getElementById('cnfrmNewPasswordError').innerHTML = cnfrmNewPassword.validationMessage;;
			}

		});

		cnfrmNewPassword.addEventListener('input', () => {
			if (cnfrmNewPassword.validity.valueMissing)
				cnfrmNewPassword.setCustomValidity('Please enter Confirm Password');
			else if (cnfrmNewPassword.value) {
				if (cnfrmNewPassword.value != newPassword.value)
					cnfrmNewPassword.setCustomValidity('Password does not match');
				else
					cnfrmNewPassword.setCustomValidity('');
			}
			document.getElementById('cnfrmNewPasswordError').innerHTML = cnfrmNewPassword.validationMessage;
		});
		ForgotPassword.init();
	</script>
</body>

</html>