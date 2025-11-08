<!--To display/print properly, the option scale in the printing page on my system needs  to be set to 67% -->
<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Range");
header("Access-Control-Expose-Headers: Cache-Control, Content-Encoding, Content-Range");
header("Cache-Control: no-cache");
date_default_timezone_set("Asia/Kolkata");


include "Common/user.php";

$include_all = true;
$u = new User();
$u->initConnection();
$row = null;
$expiryDays = null;
$authData = $u->getAuthData();


if (!$authData) {   /// Couldn't get data from cookies
	header("Location: ../index.php");
	exit();
}
//echo strtotime($authData["validUpTo"]);
//echo strtotime(date('Y-m-d'));

//The time portion is stripped
$expiryDays = (strtotime($authData["validUpTo"]) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);

//echo $expiryDays;


if (!($row = $u->authWithCookies()) || !$u->initUserConnection()) {
	header("Location: ../index.php");
	exit();
}

$role = $authData["role"];
if ($expiryDays < -15)
	$role = 31407;
else if ($expiryDays < -10)
	$role = 31423;
else if ($expiryDays < -5)
	$role = 31487;
else  if ($expiryDays < -1)
	$role = 31743;

$options = [
	"linesPerPage"     =>  46, // Maximum number of items to be printed on a page
	"autoApplyGst"	   =>  0, // 0->Manually calculate and process gst. 1->Automatic  
	"autoApplyDiscount" =>  0, // 0->Manually calculate and process discount. 1->Automatic  
	"overridePrice"    =>  1, // 1 ->Allow overwriting price of items in sale form.   0-> Do not allow 
	"showCurrencyNotes" =>  0, // 0-> Do not show currency notes in sales form. 1->Show
	"fontSize"	         =>  1,
	"menuPosition"     =>  0,  // 0 ->Left ,  1->Right 
	"cashHistory"   	=>  -1  //Never Delete Cash History
];

// $s=$u->rawQuery("SELECT  * from options");

if ($s = $u->rawQuery("SELECT  * from options;")) {
	while ($row = mysqli_fetch_array($s, MYSQLI_ASSOC)) {
		$k = $row["optionName"];
		$options[$k] = $row["value"];
	}
}
?>



<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">


	<script>
		var loadingError = false;

		document.addEventListener('DOMContentLoaded', function() {
			if (loadingError) {
				document.body.innerHTML =
					'<div class="errorContainer"><div class="error"><i class="fa fw fa-exclamation-triangle"></i><span>Missing Files! Check Your internet Connection!</span></div></div>'
			}
			document.body.style.display = 'block';
		})
	</script>

	<script src="https://apis.google.com/js/platform.js" async defer></script>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" onerror="loadingError = true"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js" onerror="loadingError = true"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js" onerror="loadingError = true"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js" onerror="loadingError = true"></script>
	<script src="Libraries/tabulator.js?a=<?= time() ?>" onerror="loadingError = true"></script>
	<script src="Libraries/moment.js"></script>


	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/5.0.7/css/tabulator_semanticui.min.css" onerror="loadingError = true" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" onerror="loadingError = true" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" onerror="loadingError = true" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="CSS/media.css?a=<?= time(); ?>" onerror="loadingError = true" />
	<link rel="stylesheet" href="CSS/general.css?a=<?= time(); ?>" onerror="loadingError = true" />
	<link rel="stylesheet" href="CSS/sidebar.css?a=<?= time(); ?>" onerror="loadingError = true" />
	<link rel="stylesheet" href="CSS/forms.css?a=<?= time(); ?>" onerror="loadingError = true" />
	<link rel="stylesheet" href="CSS/table.css?a=<?= time(); ?>" onerror="loadingError = true" />
</head>

<body class="bg-ligh" style="background-color:#d0d0ff;font-size:<?= $options["fontSize"] . "em;" ?>">

	<div class="mobileHeader">
		<div class="menu" onclick="toggleSidebar()"><i class="fas fa-bars fa-fw"></i></div>
	</div>

	<div id="mainProgress" style="z-index:1 ;display:flex; justify-content: center;  align-items: center;  position:fixed; width:100%; height:100%; margin:auto;">
		<div class="progress" style="position:relative;">
			<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
		</div>
	</div>

	<div class="greetings" id="idle" style="display:none; justify-content: center;  align-items: center;  position:fixed; width:100%; height:100%; margin:auto;">
		<p> ------- IDLE ------- </p>
	</div>




	<div class="expiration-banner" style="display:<?= $expiryDays < 20 ? "flex;" : "none;"; ?>">
		<div class="left">
			<i class="fa fw fa-exclamation-triangle me-1"></i>
			<span>
				<?= ($expiryDays < 0)
					? 'Your licence expired since ' . htmlspecialchars(abs($expiryDays)) . ' days. Please Renew!' : (($expiryDays == 0) ? 'Your licence will expire today. Please Renew!' : 'your licence is about to expire in ' . htmlspecialchars(abs($expiryDays))  . ' days. Please Renew!'); ?>
			</span>
		</div>
		<span onclick="$(this.parentNode).animate({marginTop:-40},500,function(){this.remove()})">
			<button type="button" class="btn-close" style="--bs-btn-close-opacity:none"></button>
			<!--<i class="fas fa-times-circle fa-fw"></i>-->
		</span>
	</div>

	<?php
	include "Common/DataForm.php"; //   JS 
	include "Common/Editors.php"; //   JS 
	include "Forms/Dialogs/ConfirmForm.php";
	?>


	<script>
		var OPTIONS = {};
		Array.prototype.insert = function(index, item) {
			this.splice(index, 0, item);
		};


		Object.validateIMEI = function validate(imei) {
			var digit;
			var sum = 0;
			imei = String(imei);
			imei = imei.trim();
			if (imei.length != 15)
				return false;
			for (i = 0; i < imei.length; i++) {
				digit = parseInt(imei[i]);
				if (isNaN(digit)) {
					sum = 1;
					break;
				}
				if (i % 2 != 0) {
					var d = digit * 2;
					if (d > 9) {
						var str = String(d);
						digit = parseInt(str[0]) + parseInt(str[1]);
					} else
						digit = d;
				}
				sum += digit;
			}
			return sum % 10 == 0;
		}

		Object.getChangedData = function(arr1, arr2) {
			var res = [];
			if (Array.isArray(arr1) && Array.isArray(arr2)) {
				var length = arr1.length;
				if (arr1.length != arr2.length)
					return false;
				for (var i = 0; i < length; i++) {
					if (!Object.equals(arr1[i], arr2[i])) {
						res.push(arr1[i]);
					}
				}
			} else
				return false;

			return res;
		}

		Object.arrayEquals = function(arr1, arr2) {
			var eq = true;
			if (Array.isArray(arr1) && Array.isArray(arr2)) {
				var length = arr1.length;
				if (arr1.length != arr2.length)
					return false;

				for (var i = 0; i < length; i++) {
					if (!Object.equals(arr1[i], arr2[i])) {
						eq = false;
						break;
					}
				}

			} else
				return false;
			return eq;
		}
		/*
				Object.equals = function(obj1, obj2) {
					if (typeof obj1 != "object" && typeof obj2 != "object") {
						if(Array.isArray(obj1) && Array.isArray(obj2))
						    return  Object.arrayEquals(obj1,obj2);
						else if (obj1 == obj2)
							return true;
						else
							return false;
					}
					var keys1 = Object.keys(obj1);
					var keys2 = Object.keys(obj2);
					if (keys1.length !== keys2.length)
						return false;
					var key;
					var rval = true;
					for (var i = 0; i < keys1.length; i++) {
						key = keys1[i];
						if (obj1[key] != obj2[key]) {
							rval = false;
							break;
						}
					}
					return rval;

				}

		   */
		Object.equals = function() {
			var i, l, leftChain, rightChain;

			function compare2Objects(x, y) {
				var p;

				// remember that NaN === NaN returns false
				// and isNaN(undefined) returns true
				if (isNaN(x) && isNaN(y) && typeof x === 'number' && typeof y === 'number') {
					return true;
				}

				// Compare primitives and functions.     
				// Check if both arguments link to the same object.
				// Especially useful on the step where we compare prototypes
				if (x === y) {
					return true;
				}

				// Works in case when functions are created in constructor.
				// Comparing dates is a common scenario. Another built-ins?
				// We can even handle functions passed across iframes
				if ((typeof x === 'function' && typeof y === 'function') ||
					(x instanceof Date && y instanceof Date) ||
					(x instanceof RegExp && y instanceof RegExp) ||
					(x instanceof String && y instanceof String) ||
					(x instanceof Number && y instanceof Number)) {
					return x.toString() === y.toString();
				}

				// At last checking prototypes as good as we can
				if (!(x instanceof Object && y instanceof Object)) {
					return false;
				}

				if (x.isPrototypeOf(y) || y.isPrototypeOf(x)) {
					return false;
				}

				if (x.constructor !== y.constructor) {
					return false;
				}

				if (x.prototype !== y.prototype) {
					return false;
				}

				// Check for infinitive linking loops
				if (leftChain.indexOf(x) > -1 || rightChain.indexOf(y) > -1) {
					return false;
				}

				// Quick checking of one object being a subset of another.
				// todo: cache the structure of arguments[0] for performance
				for (p in y) {
					if (y.hasOwnProperty(p) !== x.hasOwnProperty(p)) {
						return false;
					} else if (typeof y[p] !== typeof x[p]) {
						return false;
					}
				}

				for (p in x) {
					if (y.hasOwnProperty(p) !== x.hasOwnProperty(p)) {
						return false;
					} else if (typeof y[p] !== typeof x[p]) {
						return false;
					}

					switch (typeof(x[p])) {
						case 'object':
						case 'function':

							leftChain.push(x);
							rightChain.push(y);

							if (!compare2Objects(x[p], y[p])) {
								return false;
							}

							leftChain.pop();
							rightChain.pop();
							break;

						default:
							if (x[p] !== y[p]) {
								return false;
							}
							break;
					}
				}

				return true;
			}

			if (arguments.length < 1) {
				return true; //Die silently? Don't know how to handle such case, please help...
				// throw "Need two or more arguments to compare";
			}

			for (i = 1, l = arguments.length; i < l; i++) {

				leftChain = []; //Todo: this can be cached
				rightChain = [];

				if (!compare2Objects(arguments[0], arguments[i])) {
					return false;
				}
			}

			return true;
		}


		Object.clone = function(obj) {
			return JSON.parse(JSON.stringify(obj));
		}


		document.addEventListener("visibilitychange", event => {
			if (document.visibilityState == "visible") {
				//console.log("tab is active")
			} else {
				//console.log("tab is inactive")
			}
		})
		var idleTime = 0;
		$(document).ready(function() {

			$("#mainProgress")
				.fadeOut(1000, function() {
					this.remove();
				});

			$("#mainWrapper").animate({
				marginLeft: 0,
				opacity: 1
			}, 800);
			showDashboard();

			/*
			window.addEventListener("afterprint", function() {
				if(!activePrintPage)
					return
					activePrintPage.hide();
					var root= activePrintPage.getRoot();
					var temp=root.parentNode;
						hiddenContainer.appendChild(root);
							if (temp) {
								temp.parentNode.removeChild(temp);
							}
			});
			*/

			if (OPTIONS.screenTime) { // GREETINGS OPTION
				var idleInterval = setInterval(timerIncrement, OPTIONS.screenTime * 60000); // 60000 represents a minute
				$(this).mousemove(function(e) {
					if (idleTime > 0)
						showMainScreen();
					idleTime = 0;
				});
				$(this).keydown(function(e) {
					if (idleTime > 0)
						showMainScreen();
					idleTime = 0;
				});
			}

		});

		function showMainScreen() {
			$("#mainWrapper").animate({
				marginLeft: 0,
				opacity: 1
			}, 800);
			$("#idle")[0].style.display = "none";
		}

		function timerIncrement() {
			idleTime++;
			if (idleTime > 1) { //  get time blah blah
				$("#mainWrapper").animate({
					marginLeft: "-100%",
					opacity: 0
				}, 800);
				// console.log("gooodddd  mmooo");
				$("#idle")[0].style.display = "flex";
				var greetingsContainer = document.querySelector("#idle p");

				var today = new Date()
				var curHr = today.getHours()
				if (curHr < 12)
					greetingsContainer.innerHTML = 'GOOD MORNING..';
				else if (curHr < 18)
					greetingsContainer.innerHTML = 'GOOD AFTERNOON..';
				else
					greetingsContainer.innerHTML = 'GOOD EVENING..';
			}
		}

		Tabulator.prototype.saveScroll = function() {
			this._vs = this.getVerticalScroll();
			this._rowPosition = 0;
			var selectedRows = this.getSelectedRows();
			if (selectedRows.length > 0) {
				var row = selectedRows[0];
				this._rowPosition = this.getRows("display").indexOf(row);
				//this._rowPosition = row.getPosition();
				//console.log(row)
				//if (this._rowPosition < 0 && (row = row.getTreeParent()))
				//	this._rowPosition = row.getPosition();
				// console.log(row.getPosition(true));
				// this._rowPosition=row.getPosition();
			}


		};
		Tabulator.prototype.restoreScroll = function() {

			var rows = this.getRows("display");
			if (rows.length > this._rowPosition) {
				this.deselectRow();
				var row = rows[this._rowPosition];
				row.select();
				//row.scrollTo();    // Nad removed in 5.0, makeSelectedVisible does include it
				var _this = this;
				//_this.makeSelectedVisible(new Event("scroll")); 
				setTimeout(() => {
					_this.makeSelectedVisible(new Event("scroll"));
				}, 10);
				//	this.makeSelectedVisible(); // Nad new for tabulator 5  
			}

		};

		Tabulator.prototype.getVerticalScroll = function() {
			var rowHolder = this.rowManager.getElement();
			var scrollTop = rowHolder.scrollTop;
			return scrollTop;
		}
		Tabulator.prototype.setVerticalScroll = function(top) {
			var rowHolder = this.rowManager.getElement();
			rowHolder.scrollTop = top;
		}
		Tabulator.prototype.focus = function() {
			this.rowManager.getElement().focus();
		}
		Tabulator.prototype.focusOnCell = function(rowNo, colNo) {

			var cell = null;
			var rows = this.rowManager.getRows("display");
			if (rowNo < rows.length) {
				var cols = rows[rowNo].getCells();
				if (colNo < cols.length)
					cell = cols[colNo];
				else
					console.log("invalid colNo");
			} else
				console.log("invalid rowNo");
			if (cell != null) {
				var rowManager = this.rowManager;
				setTimeout(function() {
					rowManager.getElement().focus();
					cell.getElement().focus();
				}, 10);

			}

			// console.log(this.rowManager.getRows("display")[0].getCells()[0].getElement());      // display,active
		}


		Tabulator.prototype.makeSelectedVisible = function(e) {

			var
				selectedRows, selectedRow, selectedRowElement;
			selectedRows = this.getSelectedRows();
			if (selectedRows && selectedRows.length > 0)
				selectedRow = selectedRows[0];
			else
				return;

			selectedRowElement = selectedRow.getElement();
			//	var rowHeight = selectedRow.getElement().getBoundingClientRect().height;
			//	var pos = selectedRow.getPosition();
			//if(this.rowManager.getElement().childNodes.length){
			//	var firstNode=selectedRow.getElement().parentNode;
			//rowHeight = firstNode.getBoundingClientRect().height;
			//	console.log(this.rowManager.getElement())
			//	}

			//	var rowManagerElement=this.rowManager.getElement();
			//	var rowTopMargin=pos*(selectedRowElement.getBoundingClientRect().height);
			//	var displayRowsCount=this.rowManager.displayRowsCount;
			//	var rowManagerHeight=rowManagerElement.getBoundingClientRect().height;

			//	console.log(rowManagerElement);
			if (selectedRowElement.parentNode) {
				/*	if(selectedRowElement.getBoundingClientRect().top<(rowManagerHeight/2)){
					this.FIRE_SCROLL=true;
					console.log("Height")  
					}  
				*/
				selectedRowElement.scrollIntoView({
					behavior: "auto",
					block: "center"
				});
				//		if((e.timeStamp-this.prevTimeStamp)>100){
				//		this.restoreRedraw();
				// e= e || new Event("scroll");	
				//	this.SCROLL_EVENT(e);  // keyboard event
				//  this.prevTimeStamp=e.timeStamp;
				//		this.blockRedraw();
				//		}

			} else {
				this.scrollToRow(selectedRow, "center", false);
			}

			this.SCROLL_EVENT(e); // keyboard event






		}

		Tabulator.prototype.setRowSelectListener = function(callback) {
			var table = this;
			var el = table.rowManager.getElement();
			this.prevTimeStamp = 0;

			function selectFirstRow() {
				table.deselectRow();
				if (table.getRows("active").length > 0)
					table.getRows("active")[0].select();
			}

			function initialSelect() {
				if (table.getSelectedRows().length > 0)
					return;
				selectFirstRow();
			}

			function selectNextRow() {
				var selectedRows = table.getSelectedRows();
				if (selectedRows.length > 0) {
					var row = selectedRows[0];
					if (row = row.getNextRow()) {
						//	table.blockRedraw();
						table.deselectRow();
						row.select()
						//  row.scrollTo();
						//	table.restoreRedraw();
					}

				} else
					initialSelect();
			}

			function selectPrevRow() {
				var selectedRows = table.getSelectedRows();
				if (selectedRows.length > 0) {
					var row = selectedRows[0];
					if (row = row.getPrevRow()) {
						//	table.blockRedraw();
						table.deselectRow();
						row.select();
						// row.scrollTo();
						//	table.restoreRedraw();

					}

				} else
					initialSelect();
			}


			table.prevTimeStamp = 0;

			var keyDownListener = function(e) {
				//e.stopPropagation();
				//e.stopImmediatePropagation();

				switch (e.which) {
					case 37:
						break;
					case 38: //NAV UP

						table.KEYBOARD_SCROLL = true;
						e.preventDefault();
						selectPrevRow();

						table.makeSelectedVisible(e);

						break;
					case 39:
						break;
					case 40: // NAV DOWN
						table.KEYBOARD_SCROLL = true;
						e.preventDefault();
						selectNextRow();
						table.makeSelectedVisible(e);

						break;
					case 13: // Enter
						e.preventDefault();
						if (callback && table.getSelectedRows().length > 0) {
							callback(table.getSelectedRows()[0]);
						}
						break;
				}

			};


			//this.element.onkeydown=keyDownListener;
			el.addEventListener("keydown", keyDownListener);
			el.onkeyup = function(e) {
				table.KEYBOARD_SCROLL = false;
			};
			el.addEventListener("focusout", function(e) {
				table.deselectRow();
				table.KEYBOARD_SCROLL = false;
			});
			el.addEventListener("focusin", function(e) {
				initialSelect();
				table.KEYBOARD_SCROLL = false;
			});

			this.on("rowClick", function(e, row) {
				row.select();
			});
			this.on("rowDblClick", function(e, row) {

				if (callback && table.getSelectedRows().length > 0) {
					callback(table.getSelectedRows()[0]);
				}
				//row.select();
			});

		};


		var INITIAL_TIME;

		function startTimer(msg) {
			INITIAL_TIME = new Date().getTime();
			console.log(msg);
		}

		function printElapsedTime(msg) {
			var newTime = new Date().getTime();
			console.log(msg, newTime - INITIAL_TIME);
			INITIAL_TIME = newTime;
		}


		var source = new EventSource("Common/EventStream.php");
		source.onmessage = function(event) {
			//console.log(event);
			// return;
			if (!event.data)
				return;
			var res = JSON.parse(event.data);
			if (!res.loggedIn) {
				document.body.innerHTML = "";
				this.close();
				window.location = res.redirect;
			}
			// document.getElementById("myDIV").innerHTML = event.origin;
		};

		source.onopen = function(e) {
			console.log("E stream opened")
		};
		source.onerror = function(e) {
			console.log("E stream Err")
		};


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

		function NumberFormat(n) {
			return Number(n).toFixed(2);
		}

		function toggleSidebar() {
			//	$("#sidebar").toggle();
			if (sidebar.style.marginLeft)
				sidebar.style.marginLeft = "";
			else
				sidebar.style.marginLeft = "0px";
		}

		function adjustHeight() {

		}
	</script>



	<!--    Full Screen
	<span onclick="document.body.requestFullscreen().then(function(){adjustHeight();})" class=" fa expand-arrows-alt fa-awtext-center  text-primary" style="position:fixed; right:4px; bottom:4px; z-index:999;"><i class="fa fa-expand-arrows-alt"></i></span>
    -->



	<div id="mainWrapper" class="wrapper" style="opacity:0;margin-left :-100%; height:100%;width:100%">
		<?php include "Common/sidebar.php";	?>
		<section id="mainContainer"> <!-- #mainContainer in general.css will be applied-->
			<?php include "Forms/Dashboard.php"; ?>
		</section>
	</div>
	<!--END OF MAIN CONTAINER-->





	<div id="hiddenContainer" style="display:none;">
		<?php

		//include "Forms/SettingsForm.php";

		include "Forms/ChangeRequestForm.php";
		include "Forms/IssueForm.php";

		include "Queries/ChangeRequestsTable.php";
		include "Queries/IssuesTable.php";

		include "Reports/ChangeRequestsPrintPage.php";
		include "Reports/IssuesPrintPage.php";
		?>
	</div>

	<script>
		class EventStack {
			constructor() {
				this.stack = [];
				var _this = this;
				var captureEvent = function(e) {
					e.stopImmediatePropagation()
					e.stopPropagation();
					e.preventDefault();
				};

				window.addEventListener("keydown",
					function(e) {
						//console.log(e);
						if (_this.isLocked())
							return;


						function performShortcutKey(e) {

							var element = _this.getMainContainerDataForm();
							var dataForm = null;
							if ((e.altKey) && element._getForm) {
								dataForm = element._getForm();
								var methodName = "onAlt" + String.fromCharCode(e.which).toUpperCase();
								if (dataForm[methodName] && (typeof dataForm[methodName] == "function")) {
									dataForm[methodName]();
									captureEvent(e);
									return;
								}
							} else
								return;


							switch (e.which) {

								case 67: // C
									captureEvent(e);
									showChangeRequestForm();
									break;
								case 73: // I
									captureEvent(e);
									showIssueForm();
									break;


							}

						}

						// Cancel all shortcut keys if the client is offline 
						//		if ($(".offline").length > 0) {
						//			return;
						//		}
						if (e.which == 27) { // ESC
							// restore the previous state only if theere is no visible Modal  
							var _modal = $(".modal.show"); // get reference of visible modals
							if (_modal.length == 0)
								_this.restoreState();
							//	else
							//		_modal.modal("hide");

						} else if (e.which == 18) { // Alt
							e.preventDefault();
						} else
							performShortcutKey(e);



						return false;

					}, false);
			}

		}
		EventStack.prototype.saveState = function() {
			if (mainContainer.children.length < 1)
				return;

			function saveInstanceState(df) {
				if (df instanceof DataForm && df.onSaveInstanceState)
					df.onSaveInstanceState();
			}

			var _dataForm = this.getMainContainerDataForm();
			var _sideBar = $("#sidebar .active")[0];
			if (_dataForm) {
				var obj = {
					"dataForm": _dataForm,
					"sideBar": _sideBar
				};
				if (this.push(obj)) {
					saveInstanceState(_dataForm._getForm());
					this.disableTabOf(obj);
				}

			} else
				console.warn("Could not save current state(Invalid Node Type)");
		}
		EventStack.prototype.getMainContainerDataForm = function() {
			var _dataForm = mainContainer.children[0];
			if (_dataForm.nodeType == 1 && _dataForm.nodeName !== "script")
				return _dataForm;
			else
				null;
		}

		EventStack.prototype.restoreState = function(fireCancel) {
			this.removeCycle();

			function restoreInstanceState(df) {
				if (df instanceof DataForm && df.onRestoreInstanceState)
					df.onRestoreInstanceState();
			}

			var df = this.getMainContainerDataForm()._getForm();
			if (fireCancel !== false && df.onCancel && !df.onCancel()) {
				return false;
			}
			var obj = this.pop(); //remove the last saved state
			if (obj && obj.dataForm == this.getMainContainerDataForm()) {
				// console.warn("Can't restore the same state!");
				// console.warn("Looking for previous state!");
				this.enableTabOf(obj);
				obj = this.pop();
			}
			if (obj) {
				clearMainContainer();
				mainContainer.appendChild(obj.dataForm);
				restoreInstanceState(obj.dataForm._getForm());
				SideBar.selectTab(obj.dataForm._getForm().tabRef);
				this.enableTabOf(obj);
			}
			return true;

		}
		EventStack.prototype.enableTabOf = function(obj) {
			var tabRef = obj.dataForm._getForm().tabRef;
			var stack = this.stack;
			var enable = true;
			for (var i = 0; i < stack.length; i++)
				if (stack[i].dataForm._getForm().tabRef == tabRef) {
					enable = false;
					break;
				}

			if (enable && tabRef) {
				tabRef._enable();
			}
		}
		EventStack.prototype.disableTabOf = function(obj) {
			var tabRef = obj.dataForm._getForm().tabRef;
			if (tabRef) {
				tabRef._disable();

			}
		}
		EventStack.prototype.removeCycle = function() {
			var cycleIndex = -1;
			var index = 0;
			var dataForm = this.getMainContainerDataForm();
			this.stack.forEach(function(e) {
				if (e.dataForm === dataForm) {
					console.log("Cycle");
					cycleIndex = index;
				}
				index++;
			});
			if (cycleIndex != -1) {
				var pObj = this.stack.splice(cycleIndex, 1);
				this.enableTabOf(pObj[0]);
			}

		}
		EventStack.prototype.push = function(obj) {
			if (this.stack.length > 0) {
				var topObj = this.stack[this.stack.length - 1];

				if (topObj.dataForm !== obj.dataForm) {
					this.removeCycle();
					if (this.stack.length >= 15) {
						var pObj = this.stack.splice(0, 1);
						this.enableTabOf(pObj[0]);
					}
					this.stack.push(obj);
					return true;
				} else {
					// Discard 
					return false;
				}
			} else {
				this.stack.push(obj);
				return true;
			}
		}
		EventStack.prototype.pop = function() {
			var obj;
			if (this.stack.length == 1)
				obj = this.stack[this.stack.length - 1];
			else
				obj = this.stack.pop();
			return obj;
		}


		EventStack.prototype.unlock = function() {
			this.LOCKED = false;
		}
		EventStack.prototype.lock = function() {
			this.LOCKED = new Date().getTime();
		}
		EventStack.prototype.isLocked = function() {
			if (this.LOCKED && (this.LOCKED + 500) > (new Date().getTime()))
				return true;
			else
				return this.LOCKED = false;
		}



		var eventStack = new EventStack();

		var hiddenContainer = document.getElementById("hiddenContainer");
		var mainContainer = document.getElementById("mainContainer");

		//var itemDetails= document.getElementById("itemDetails");
		//var allItems=document.getElementById("allItems");
		//var dashboard=document.getElementById("dashboard");


		//SettingsForm.init();
		SideBar.init();
		Dashboard.init();


		ChangeRequestForm.init();
		IssueForm.init();


		ChangeRequestsTable.init();
		IssuesTable.init();




		function showDashboard() {
			eventStack.saveState();
			clearMainContainer();
			Dashboard.refresh();
			mainContainer.appendChild(Dashboard.getRoot());
			SideBar.selectTab(Dashboard.tabRef);
		}

		function showChangeRequestsTable() {
			if (!ChangeRequestsTable) // Feature disabled
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ChangeRequestsTable.getRoot());
			ChangeRequestsTable.refresh();
			SideBar.selectTab(ChangeRequestsTable.tabRef);
		}


		function showChangeRequestForm(item) {
			if (!ChangeRequestForm) // Disabled
				return;
			eventStack.saveState();
			clearMainContainer();
			if (item == null || item == undefined) {
				ChangeRequestForm.newchangeRequest();
			} else {
				ChangeRequestForm.editchangeRequest(item);
			}
			mainContainer.appendChild(ChangeRequestForm.getRoot());
			SideBar.selectTab(ChangeRequestForm.tabRef);
		}


		function showIssuesTable(rfcFilter, statusFilter) {
			if (!IssuesTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(IssuesTable.getRoot());
			IssuesTable.refresh(null, rfcFilter, statusFilter);
			SideBar.selectTab(IssuesTable.tabRef);
		}

		function showIssueForm(item) {
			if (!IssueForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			if (item == null || item == undefined) {
				IssueForm.newissue();
			} else {
				IssueForm.editissue(item);
			}
			mainContainer.appendChild(IssueForm.root);
			SideBar.selectTab(IssueForm.tabRef);
		}

		function showSalePurchasePrintPage(data, isSale) {
			IssuesPrintPage.populate(data, isSale);
			printPage(IssuesPrintPage);
		}

		function showPaymentReceiptPrintPage(data, isPaymentTable) {
			ChangeRequestsPrintPage.populate(data, ChangeRequestsPrintPage);
			printPage(ChangeRequestsPrintPage);
		}


		function clearMainContainer() {
			while (mainContainer.hasChildNodes()) {
				hiddenContainer.appendChild(mainContainer.firstChild);
			}

		}


		function printPage(page) {
			hiddenContainer.appendChild(ChangeRequestsPrintPage.getRoot());
			hiddenContainer.appendChild(IssuesPrintPage.getRoot());

			document.body.appendChild(page.getRoot());
			activePrintPage = null;

			window.print();
		}
		var activePrintPage = null;


		function logout() {
			Dashboard.sendJSON("functions.php?action=logout", {
					a: 1
				})
				.then(function(response) {
					if (response.status)
						window.location = response.redirect;
					else
						location.reload();
				})
				.catch(function(e) {

					console.log(e);
				});
		}

		SideBar.NavigateLeft();
	</script>
</body>

</html>