<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Range");
header("Access-Control-Expose-Headers: Cache-Control, Content-Encoding, Content-Range");
header("Cache-Control: no-cache");
date_default_timezone_set("Asia/Kolkata");

include "user.php";

$include_all = true;
$u = new User();
$u->initConnection();
$row = null;
/////////////////////////
/*
if ( $res= $this->rawQuery("SELECT * from auth WHERE userId='".$u."' AND value='". $v ."';")){
  $count=mysqli_num_rows($res);
  $row=false;
   if($count>0)
     $row=mysqli_fetch_array($res,MYSQLI_ASSOC);
  return $row;
}
*/

////////////////////


//$ex=;
$expiryDays = null;
$authData = $u->getAuthData();
if (!$authData) {   /// Couldn't get data from cookies
	header("Location: ../index.php");
	exit();
}
$days = strtotime($authData["validUpTo"]) - time();
$days = $days / (60 * 60 * 24);
$expiryDays = $days;
// echo $expiryDays;


if (!($row = $u->authWithCookies()) || !$u->initUserConnection()) {
	header("Location: ../index.php");
	exit();
}
//echo $authData["role"];
$role = $authData["role"];
if ($expiryDays < -15)
	$role = 31407;
else if ($expiryDays < -10)
	$role = 31423;
else if ($expiryDays < -5)
	$role = 31487;
else  if ($expiryDays < 0)
	$role = 31743;

$options = [
	"linesPerPage"     =>  46, // Maximum number of items to be printed on a page
	"autoApplyGst"	   =>  0, // 0->Manually calculate and process gst. 1->Automatic  
	"autoApplyDiscount" =>  0, // 0->Manually calculate and process discount. 1->Automatic  
	"overridePrice"    =>  1, // 1 ->Allow overwriting price of items in sale form.   0-> Do not allow 
	"showCurrencyNotes" =>  0, // 0-> Do not show currency notes in sales form. 1->Show
	"fontSize"	         =>  5,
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

	<!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/tabulator_site.min.css"/>
    -->

	<!--
    <script type="text/javascript"  src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/5.0.0-alpha.0/js/tabulator.min.js"></script>

  -->
	<!-- 
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/js/tabulator.min.js"></script>
  -->

	<script src="https://apis.google.com/js/platform.js" async defer></script>



	<!--
  <script type="text/javascript" src="tabulator.js?a=<?= time() ?>"></script>
     
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css" />

-->
	<script type="text/javascript" src="tabulator5.0.js?a=<?= time() ?>"></script>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/5.0.7/css/tabulator_semanticui.min.css" />


	<!-- Bootstrap CSS -->

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<!--
	<script type="text/javascript" src="luxon.js"></script>
	-->
	<script src="moment.js"></script>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<!--
  <link rel="stylesheet" href="https://kit-pro.fontawesome.com/releases/v5.15.4/css/pro.min.css" />	
-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
	<link rel="stylesheet" href="style2.css?a=<?= time(); ?>">



	<style type="text/css">
		.printDialog {
			width: 100%;
			position: absolute;
			top: 0px;
			z-index: 100;
			margin: auto;
			display: none;
		}
		
		.tabulator-print-fullscreen {
		   	display: none;
		}
		
		@media print {
			body>*:not(.printDialog, .tabulator-print-fullscreen) {
				display: none!important;  
			}

		   .printDialog, div.tabulator-print-fullscreen {
			 	display: block!important;
			}

		.tabulator-print-fullscreen >  .tabulator-print-table {
			display: block;
			width: 100%!important;
			margin:0px !important;
	     }
		 .tabulator-print-fullscreen >  table > thead {
			 border-bottom: 1px solid rgba(0,0,0,0.5) !important; 
		 }
          
		
		}

		[contenteditable="true"].single-line {
			white-space: nowrap;
			width:200px;
			overflow: hidden;
		} 
		[contenteditable="true"].single-line br {
			display:none;

		}
		[contenteditable="true"].single-line * {
			display:inline;
			white-space:nowrap;
		}

		::-webkit-scrollbar {
			width: 16px;
			height: 16px;
		}

		::-webkit-scrollbar-track {
			width: 6px;
			background: rgba(200, 200, 200, 0.5);
			border-left: 1px solid rgba(0, 0, 100, 0.1);
		}

		::-webkit-scrollbar-thumb {
			/*	background-color: rgba(80, 80, 150, 0.4);*/
			background: #d0d0f0;
			background-image: linear-gradient(to right, #e0e0ff, #c0c0ff);
			border: 1px solid rgba(0, 0, 100, 0.1);
			border-width: 1px 0px 1px 1px;
			border-radius: 3px 0px 0px 3px;
		}

		html {
			height: 100%;
		}

		body {
			min-height: 100%;
			height: 100%;
			flex-flow: column;
			display: flex;
		}

		.form-border {
			border-color: #766dff;
		}

		.strip .tag {
			cursor: default;
			position: relative;
			z-index: 2;
			margin-bottom: -2px;
			display: inline-block;
			border-bottom: 3px solid #007bff;
			/*font-weight: bold; */

			font-size: 1.2em;
		}

		.strip>.tag:hover {
			border-bottom: 3px solid #5bBf00;
			transition: all 0.8s;
		}

		.strip .content {
			border-top: 1px solid #1da8bf;
			color: #606060;
		}

		[id='mainContainer']>div {
			/* MAIN CONTAINER */
			position: relative;
		}

		[draggable='true'] {
			cursor: move !important;
		}

		.progress {
			height: 5px;
			border-radius: 0px;
			position: absolute;
			left: 0px;
			top: 0px;
			width: 100%;
		}

		.shortcut-banner,
		.expiration-banner {
			box-shadow: -1px 0px 3px #5050A0;
			display: inline-block;
			color: #1d0404;
			border-left: 4px solid #4992ff;
			border-right: 4px solid #4992ff;
			/* 4px solid #ff7349; */
			border-top: 1px solid #ddf4fb;
			border-bottom: 1px solid #9696fe;
			background-color: #c7ddf0;
			/*#fffca7; */
			padding: 3px 10px 3px 3px;
			position: absolute;
			bottom: 1px;
			left: 2px;
			right: 0px;
			font-size: 0.9em;
			cursor: default;
		}
		.shortcut-banner {
			font-size: 0.65em !important;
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

		.global-title {
			background-image: linear-gradient(#ffffff, #f0f1ff);
			padding: 5px 2px;
			border-radius: 5px 5px 0px 0px;
			display: flex;
			flex-direction: row;
			align-items: flex-start;
			cursor: default;
			box-shadow: 0px 1px 5px rgba(0, 0, 255, 0.2);
		}

		.balance-banner {
			box-shadow: -1px 1px 2px #A0A0A0;
			display: flex;
			max-width: 320px;
			color: #101d7a;
			border-left: 4px solid #8080FF;
			background-color: #d0d0ff;
			padding: 3px;
			font-size: 0.9em;
			align-items: center;

		}



		.expiration-banner {
			/*top:1px;
  bottom:auto; 
  position:relative;  */
			position: fixed;
			width: 100%;
			z-index: 9999;
			left: 0px;
			top: 0px;
			bottom: auto;
			background-color: rgba(219, 65, 65, 0.9);
			color: #FFFFFF;
		}

		.pipe {
			color: #fb3a00;
		}

		.input-group-prepend,
		.input-group-text {
			background-image: linear-gradient(#d2d5fc, #97a0fd) !important;
			background-color: #D0D0FF;
			cursor: default;
		}

		.input-group-text {
			color: #1010A0;
		}

		.dropdown-item {
			color: #346aa1;
		}



		.tabulator {
			border: 1px solid rgba(34, 36, 78, 0.6);
			box-shadow: 0px 0px 1px black;
			overflow: hidden;
			font-size: 0.9em;
		}

		.tabulator .tabulator-tableHolder,
		.tabulator .tabulator-tableholder {
			overflow-x: hidden;
			overflow-y: auto;
		}

		.tabulator .tabulator-tableHolder .tabulator-placeholder span {
			color: #A0A0FF;
		}


		.tabulator-row {
			border-bottom: 1px solid rgba(34, 36, 38, .3);

		}

		.tabulator-row .tabulator-cell {
			border-right: 1px solid rgba(34, 36, 38, .3);
			padding: 3px 4px;
			cursor: default;
			/* padding: 8px 4px; */
		}

		.tabulator-edit-select-list-item.active {
			/* Tabulator active Item list*/
			background-image: linear-gradient(#6d93fa, #5858e7) !important;
		}

		.tabulator-edit-select-list-item:hover {
			background-color: white !important;
			color: black !important;
			font-weight: 500;
		}

		.tabulator-edit-select-list {
			border: 1px solid rgba(34, 36, 38, .5);
			box-shadow: 0px 0px 2px black;
			position: fixed;
			/* this property prevents the autocomplete list from disappearing */
		}


		.tabulator .tabulator-header {
			background: #d0d0f0;
			background-image: linear-gradient(#e2e2fc, #c8c8ff);
			font-weight: 500;
			/* Tabulator header   */
		}


		.tabulator .tabulator-header .tabulator-col {
			background: #d0d0f0;
			background-image: linear-gradient(#e2e2fc, #c8c8ff);
			/* Tabulator header col  */
		}

		.tabulator .tabulator-header .tabulator-col .tabulator-col-content {
			padding: .72857em .77571em;
		}

		.tabulator .tabulator-header .tabulator-col .tabulator-col-content .tabulator-col-title {
			color: #0404a0;
		}

		.tabulator .tabulator-header .tabulator-col.tabulator-sortable .tabulator-col-title {
			padding-right: 5px;
			color: #0404a0;
		}

		.tabulator .tabulator-header .tabulator-col.tabulator-sortable[aria-sort=none] .tabulator-col-content .tabulator-col-sorter .tabulator-arrow {
			border-bottom-color: #218832;

		}

		.tabulator .tabulator-footer {
			background: #e0e0f0;
		}

		.tabulator .tabulator-footer .tabulator-calcs-holder .tabulator-row {
			background: #e0e0f0 !important;
			margin: 0px;
		}

		.tabulator-footer .tabulator-paginator .tabulator-page {
			background-color: #a0a0f0 !;
		}

		.tabulator .tabulator-loader {
			background-color: rgba(255, 255, 2555, .7);
		}

		.tabulator .tabulator-loader .tabulator-loader-msg.tabulator-loading {
			border: 1px solid #D0D0FF;
		}

		.tabulator-row .tabulator-cell.tabulator-editing input[type='search'] {}

		.tabulator-row.tabulator-selected {
			background-image: linear-gradient(#CdC3ff, #A8A8FF) !important;
		}

		.tabulator-row.tabulator-selectable:not(.tabulator-selected):hover {
			background-color: #FFFFFF !important;
			color: black;
			font-weight: 500;
		}

		.tabulator-row.tabulator-selected:hover {
			background-image: linear-gradient(#CdC3ff, #A8A8FF) !important;
		}

		.tabulator .tabulator-cell.tabulator-editing input {
			/* Tabulator editor cell */
			background: #DEDEFF;
			border: 0px solid black !important;
		}

		.tabulator-row .tabulator-cell .tabulator-data-tree-branch {
			display: inline-block;
			vertical-align: middle;
			height: 9px;
			width: 12px;
			margin-top: -9px;
			margin-right: 5px;
			border-bottom-left-radius: 1px;
			border-left: 2px solid #8397a7;
			border-bottom: 2px solid #8397a7;
		}


		[data-id='infoTableContainer'] .tabulator-row .tabulator-cell {
			/*height: 20px; */
			/* padding: 1px 3px;  DAR Weired Problem with this validator is fired when  mouse is oved the info tabulator
		font-size: 0.95em;
	}


	[data-id='infoTableContainer'] .tabulator-col {
		margin: 0px 0;
		padding-top: 0px;
		height: 35px;
		font-size: 0.95em;
	}

	fieldset {
		border: 1px solid #a0a0F0;
		border-radius: 5px;
		/*background-color: #f9f9FF;  */
		}

		fieldset input {
			border: 1px solid #a0a0F0;
			border-radius: 5px;
			background-color: #f0f0FF;
		}



		.strike div {
			text-decoration: line-through;
		}

		/*  AUTOCOMPLETE START */
		.autocomplete {
			position: relative;
			display: inline-block;
		}

		.autocomplete-items {
			/*  Set Parent node's position to relative */
			position: absolute;
			border: 1px solid #d4d4d4;
			border-bottom: none;
			border-top: none;
			z-index: 99;
			width: inherit;
			/*position the autocomplete items to be the same width as the container:*/
			left: 0;
			right: 0;
			box-shadow: 0px 1px 4px black;
		}

		.autocomplete-items div {
			padding: 5px;
			cursor: pointer;
			background-color: #fff;
			border-bottom: 1px solid #d4d4d4;
		}

		/*when hovering an item:*/
		.autocomplete-items div:hover {
			background-color: #e9e9e9;
		}

		/*when navigating through the items using the arrow keys:*/
		.autocomplete-items .active {
			/*background-color: DodgerBlue !important; */
			background-image: linear-gradient(#6d93fa, #5858e7) !important;
			color: #ffffff;
		}

		/*  AUTOCOMPLETE END */

		.bounce {
			height: 50px;
			overflow: hidden;
			position: relative;
			background: #c4def1fc;
			color: #333;
		}

		.bounce p {
			font-size: 2.2em;
			color: #36acff;
			font-weight: 800;
			-moz-transform: translateX(50%);
			-webkit-transform: translateX(50%);
			transform: translateX(50%);
			-moz-animation: bouncing-text 5s linear infinite alternate;
			-webkit-animation: bouncing-text 5s linear infinite alternate;
			animation: bouncing-text 10s linear infinite alternate;
		}

		@-moz-keyframes bouncing-text {
			0% {
				-moz-transform: translateX(50%);
			}

			100% {
				-moz-transform: translateX(-50%);
			}
		}

		@-webkit-keyframes bouncing-text {
			0% {
				-webkit-transform: translateX(50%);
			}

			100% {
				-webkit-transform: translateX(-50%);
			}
		}

		@keyframes bouncing-text {
			0% {
				-moz-transform: translateX(50%);
				-webkit-transform: translateX(50%);
				transform: translateX(100%);
				text-shadow: 0px 0px 1px white, -7px 3px 5px black;

			}

			50% {}

			100% {
				-moz-transform: translateX(-50%);
				-webkit-transform: translateX(-50%);
				transform: translateX(-100%);
				text-shadow: 0px 0px 1px white, 7px 3px 5px black;

			}
		}


		li[disabled] {
			color: yellow;
		}
	</style>

	<title></title>
</head>

<body class="bg-ligh" style="background-color:#d0d0ff;font-size:<?= $options["fontSize"] . "em;" ?>">


	<div class="expiration-banner mr-3" style="display:<?= $expiryDays > 0 ? "none;" : "block;"; ?>">
		<i class="fa fw fa-exclamation-triangle"></i> Licence expired
		<div class="close ml-4">
			<span id='close' onclick="$(this.parentNode.parentNode).animate({marginTop:-40},500,function(){this.remove()})"><i class="fas fa-times-circle fa-fw"></i></span>
		</div>
	</div>


	<?php
	include "DataForm.php"; //   JS 
	include "Editors.php"; //   JS 
	?>

<script>
		var OPTIONS = {};
		Array.prototype.insert = function(index, item) {
			this.splice(index, 0, item);
		};

Object.validateIMEI=function validate(imei){
				var digit;
				var sum=0;
				imei=String(imei);
				imei=imei.trim();
				if(imei.length!=15)
					return false;
				for(i=0;i<imei.length;i++){
					digit=parseInt(imei[i]);
					if(isNaN(digit)){
						sum=1;
						break;
					}
					if(i%2!=0){
					var d=digit*2;
					if(d>9){
						var str=String(d);
						digit=  parseInt(str[0])+ parseInt(str[1]); 
					}
					else
						digit=d;
					}
						sum+=digit;
				}
			return sum%10==0;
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
Object.equals = function () {
		var i, l, leftChain, rightChain;

		function compare2Objects (x, y) {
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
				}
				else if (typeof y[p] !== typeof x[p]) {
					return false;
				}
			}

			for (p in x) {
				if (y.hasOwnProperty(p) !== x.hasOwnProperty(p)) {
					return false;
				}
				else if (typeof y[p] !== typeof x[p]) {
					return false;
				}

				switch (typeof (x[p])) {
					case 'object':
					case 'function':

						leftChain.push(x);
						rightChain.push(y);

						if (!compare2Objects (x[p], y[p])) {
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
			showDashboard();
			$("#mainProgress")
				.fadeOut(700, function() {
					this.remove();
				});
			$("#mainWrapper").animate({
				marginTop: 0,
				opacity: 1
			}, 800);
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

			if (false) { // GREETINGS OPTION
				var idleInterval = setInterval(timerIncrement, 60000); // 1 minute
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
				marginTop: 0,
				opacity: 1
			}, 800);
			$("#idle")[0].style.display = "none";
		}

		function timerIncrement() {
			idleTime++;
			if (idleTime > 1) { //  get time blah blah
				$("#mainWrapper").animate({
					marginTop: "-100%",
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
		        selectedRows
		        ,selectedRow
		        ,selectedRowElement
		        ;
		   selectedRows=this.getSelectedRows();      
		    if( selectedRows && selectedRows.length>0)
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


		var source = new EventSource("EventStream.php");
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
		//source.onerror=function(e){console.log("E stream Err")};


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


	<?php
	// include "navbar.php"; 
	?>


	<!--    Full Screen
	<span onclick="document.body.requestFullscreen().then(function(){adjustHeight();})" class=" fa expand-arrows-alt fa-awtext-center  text-primary" style="position:fixed; right:4px; bottom:4px; z-index:999;"><i class="fa fa-expand-arrows-alt"></i></span>
    -->

	<div class="mobileHeader">
		<div class="menu" onclick="toggleSidebar()" style=""><i class="fas fa-bars fa-fw"></i></div>
	</div>
	<!--
<div style="background-color:#7f44f5;color:#FFFFFF;" class="">
              abcd 
            </div>
-->
	<div id="mainProgress" style=" z-index:100; display:flex; justify-content: center;  align-items: center;  position:fixed; width:100%; height:100%; margin:auto;">
		<div class="progress" style="position:relative; height:20px;width:250px; border-radius:5px;">
			<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
		</div>
	</div>

	<div class="bounce" id="idle" style="z-index:100; display:none; justify-content: center;  align-items: center;  position:fixed; width:100%; height:100%; margin:auto;">
		<p> ------- IDLE ------- </p>
	</div>

	<div id="mainWrapper" class="wrapper" style="opacity:0;margin-top:-100%; height:100%;">

		<?php if ($options["menuPosition"] == 0)
			include "sidebar.php";
		?>
		<section id="mainContainer" class="" style="width:100%;overflow:hidden; height: calc(100% - (0px));">
			<?php include "Dashboard.php"; ?>
		</section>
		<?php if ($options["menuPosition"] == 1)
			include "sidebar.php";
		?>


	</div>




	<!--END OF MAIN CONTAINER-->


	<script>
		var AccountForm = null,
			AccountsTable = null,
			ItemForm = null,
			ItemsTable = null,
			SalesForm = null,
			SalesTable = null,
			PurchaseForm = null,
			PurchaseTable = null,
			ReceiptForm = null,
			ReceiptTable = null,
			PaymentForm = null,
			PaymentTable = null,
			AccountLedger = null,
			ItemLedger = null,
			ItemsTrans = null,
			TopItems = null,
			ItemImei=null,
			TopAccounts = null,
			Transactions = null,
			FootFallDaily = null,
			PromotionItem = null,
			PromotionItemTable = null,
			PromotionGroupItems = null,
			PromotionGroupItemsTable = null,
			PromotionGroup = null,
			PromotionGroupTable = null,
			PromotionReceipt = null,
			PromotionReceiptTable = null

		;
	</script>

	<div id="hiddenContainer" style="display:none;">
		<?php
		//// MAPS
		$purchaseTableMap = [
			"%FormName%" => "PurchaseTable",
			"%Title%" => "Purchase",
			"%NewButtonText%" => "New Purchase",
			"%NewButtonClick%" => "showPurchaseForm()",
			"%NewButtonDisabled%" => $expiryDays < -10 ? 'disabled="true"' : "",
			"%TabRef%" => "SideBar.purchase",
			"%RowEnter%" => "showPurchaseForm",
			"%ListCaseName%" => "getpurchaselist"
		];
		$salesTableMap = [
			"%FormName%" => "SalesTable",
			"%Title%"	=>	"Sales",
			"%NewButtonText%"	=>	"New Sale",
			"%NewButtonClick%"	=>	"showSalesForm()",
			"%NewButtonDisabled%" => $expiryDays < -15 ? 'disabled="true"' : "",
			"%TabRef%"		=>	"SideBar.sales",
			"%RowEnter%"	=>	"showSalesForm",
			"%ListCaseName%" =>	"getsaleslist"
		];
		$paymentTableMap = [
			"%FormName%" => "PaymentTable",
			"%Title%" => "Payments",
			"%NewButtonText%" => "New Payment",
			"%NewButtonClick%" => "showPaymentForm()",
			"%NewButtonDisabled%" => $expiryDays < 0 ? 'disabled="true"' : "",
			"%TabRef%" => "SideBar.payment",
			"%RowEnter%" => "showPaymentForm",
			"%GetCase%" => "getpayment",
			"%IsPaymentTable%" => true
		];
		$receiptTableMap = [
			"%FormName%" => "ReceiptTable",
			"%Title%" => "Receipts",
			"%NewButtonText%" => "New Receipt",
			"%NewButtonClick%" => "showReceiptForm()",
			"%NewButtonDisabled%" => $expiryDays < -5 ? 'disabled="true"' : "",
			"%TabRef%" => "SideBar.receipt",
			"%RowEnter%" => "showReceiptForm",
			"%GetCase%" => "getreceipt",
			"%IsPaymentTable%" => false
		];

		$paymentFormMap = [
			"%FormName%" => "PaymentForm",
			"%NewFormTitle%" => "New Payment Voucher",
			"%EditFormTitle%" => "Edit Payment Voucher",
			"%GetCase%" => "getpayment",
			"%SaveCase%" => "savepayment",
			"%DeleteCase%" => "deletepayment",
			"%TabRef%" => "SideBar.payment",
			"%UpdateCase%" => "updatepayment",
			"%ExcludeShortcut%" => "new payment",
			"%IsPaymentForm%" => "true"
		];
		$receiptFormMap = [
			"%FormName%" => "ReceiptForm",
			"%NewFormTitle%" => "New Receipt Voucher",
			"%EditFormTitle%" => "Edit Receipt Voucher",
			"%GetCase%" => "getreceipt",
			"%SaveCase%" => "savereceipt",
			"%DeleteCase%" => "deletereceipt",
			"%TabRef%" => "SideBar.receipt",
			"%UpdateCase%" => "updatereceipt",
			"%ExcludeShortcut%" => "new receipt",
			"%IsPaymentForm%" => "false"
		];

		$saleFormMap = [
			"%FormName%" => "SalesForm",
			"%NewFormTitle%" => "NEW SALES VOUCHER",
			"%EditFormTitle%" => "UPDATE SALES VOUCHER",  //
			"%NewDetailsCase%" => "getnewsaledetails",
			"%GetCase%" => "getsale",
			"%SaveCase%" => "savesale",
			"%DeleteCase%" => "deletesale",
			"%TabRef%" => "SideBar.sales",
			"%UpdateCase%" => "updatesale",
			"%ExcludeShortcut%" => "new sale",
			"%TransferCase%" => "transfersale",
			"%IsSaleForm%" => "true"
		];
		$purchaseFormMap = [
			"%FormName%" => "PurchaseForm",
			"%NewFormTitle%" => "NEW PURCHASE VOUCHER",
			"%EditFormTitle%" => "UPDATE PURCHASE VOUCHER",  //
			"%NewDetailsCase%" => "getnewpurchasedetails",
			"%GetCase%" => "getpurchase",
			"%SaveCase%" => "savepurchase",
			"%DeleteCase%" => "deletepurchase",
			"%TabRef%" => "SideBar.purchase",
			"%UpdateCase%" => "updatepurchase",
			"%ExcludeShortcut%" => "new purchase",
			"%TransferCase%" => "transferpurchase",
			"%IsSaleForm%" => "false"
		];

		function getFile($path, $arr)
		{
			$content = file_get_contents($path);
			$content = str_replace(array_keys($arr), array_values($arr), $content);
			return eval('?>' . $content . '<?php ');
		}



		if ($role & (1))
			include "AccountForm.php";
		if ($role & (1 << 1))
			include "AccountsTable.php";
		if ($role & (1 << 2))
			include "ItemForm.php";
		if ($role & (1 << 3))
			include "ItemsTable.php";
		if ($role & (1 << 4))
			echo getFile("SalePurchaseForm.php", $GLOBALS["saleFormMap"]);

		if ($role & (1 << 5))
			echo getFile("SalePurchaseTable.php", $GLOBALS["salesTableMap"]);

		if ($role & (1 << 6))
			echo getFile("SalePurchaseForm.php", $GLOBALS["purchaseFormMap"]);

		if ($role & (1 << 7))
			echo getFile("SalePurchaseTable.php", $GLOBALS["purchaseTableMap"]);

		if ($role & (1 << 8))
			echo  getFile("PaymentReceiptForm.php", $GLOBALS["receiptFormMap"]);

		if ($role & (1 << 9))
			echo  getFile("PaymentReceiptTable.php", $GLOBALS["receiptTableMap"]);

		if ($role & (1 << 10))
			echo  getFile("PaymentReceiptForm.php", $GLOBALS["paymentFormMap"]);

		if ($role & (1 << 11))
			echo  getFile("PaymentReceiptTable.php", $GLOBALS["paymentTableMap"]);

		if ($role & (1 << 12))
			include "AccountLedger.php";
		if ($role & (1 << 13))
			include "ItemLedger.php";
		if ($role & (1 << 14))
			include "Transactions.php";

		if ($role & (1 << 15)) {
			include "FootFallDaily.php";
			include "FootFallMonthly.php";
			include "ItemsTrans.php";
			include "TopItems.php";
			include "ItemImei.php";
			include "TopAccounts.php";
					}

		if ($role & (1 << 16))
			include "PromotionItemTable.php";

		if ($role & (1 << 17))
			include "PromotionItem.php";

		if ($role & (1 << 18)) {
			include "PromotionGroupItemsTable.php";
			include "PromotionGroupTable.php";
		}
		if ($role & (1 << 19)) {
			include "PromotionGroupItems.php";
			include "PromotionGroup.php";
		}
		if ($role & (1 << 20))
			include "PromotionReceiptTable.php";

		if ($role & (1 << 21))
			include "PromotionReceipt.php";

		include "SettingsForm.php";
		include "SalePurchasePrintPage.php";

		//include "PaymentPrintPage.php";
		include "PaymentReceiptPrintPage.php";
		include "AccountLedgerPrintPage.php";
		include "ItemLedgerPrintPage.php";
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

						function mapKeyCode(keyCode) {
							if (SettingsForm.DATA && SettingsForm.DATA.keyConfiguration.status) {
								var keyConfiguration = SettingsForm.DATA.keyConfiguration.data;
								var row = null;
								for (var i = 0; i < keyConfiguration.length; i++) {
									row = keyConfiguration[i];
									if (Number(row.keyCode) == Number(keyCode)) {
										keyCode = Number(row.functionalityCode);
										break;
									}
								}
							}
							// console.log("After mapping: "+keyCode); 
							return keyCode;
						}

						function performShortcutKey(e) {
							var element = _this.getMainContainerDataForm();
							var dataForm = null;
							if ((e.altKey) && element._getForm) {
								dataForm = element._getForm();
								var methodName = "on" + String.fromCharCode(e.which).toUpperCase();
								if (dataForm[methodName] && (typeof dataForm[methodName] == "function")) {
									dataForm[methodName]();
									captureEvent(e);
									return;
								}
							}
							//else if (!($(e.target).is('input,textarea')) && (e.ctrlKey || e.shiftKey) && element._getForm)
							//	dataForm = element._getForm();
							else
								return;

							var keyCode = mapKeyCode(e.which);
							switch (keyCode) {

								case 65: // A
									captureEvent(e);
									showAccount();
									break;
								case 70: // I
									captureEvent(e);
									//showItem();
									break;
								case 73: // I
									captureEvent(e);
									showItem();
									break;
								case 76: // L
									captureEvent(e);
									showAccountLedger();
									break;

								case 77: // M
									captureEvent(e);
									showItemLedger();
									break;
								case 78: // M
									captureEvent(e);
									//showItemLedger();
									break;

								case 80:
									captureEvent(e);
									showPurchaseForm();
									break;
								case 82: //R
									captureEvent(e);
									showReceiptForm();
									break;

								case 83: // S
									captureEvent(e);
									showSalesForm();
									break;

								case 84:
									captureEvent(e);
									showTransactions();
									break;

								case 88: //Y
									captureEvent(e);
									break;

								case 89: //Y
									captureEvent(e);
									showPaymentForm();
									break;

							}

						}

						// Cancel all shortcut keys if the client is offline 
						if ($(".offline").length > 0) {
							return;
						}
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
		/*
			EventStack.prototype.addKeyConfigurationMethod = function(dataForm, keyFunctionality) {
				var keyConfig = this.getKeyConfiguarationOf(keyFunctionality);
				if (keyConfig) {
					var methodName = this.getKeyConfigurationMethodName(keyConfig);
					if (dataForm instanceof DataForm && !dataForm[methodName]) {
						dataForm[methodName] = function() {}; // new Fun
					}
				}

			}
			*/
		EventStack.prototype.getKeyConfiguarationOf = function(name) {
			name = name.toLowerCase().trim();
			var res = null;
			if (SettingsForm.DATA && Array.isArray(SettingsForm.DATA.keyConfiguration.data)) {
				var keys = SettingsForm.DATA.keyConfiguration.data;
				for (var i = 0; i < keys.length; i++) {
					if (keys[i].functionality.toLowerCase().indexOf(name) >= 0) {
						res = keys[i];
						break;
					}
				}

			}
			return res;

		}

		EventStack.prototype.getKeyConfigurationMethodName = function(keyConfig) {
			var methodName = "on" + String.fromCharCode(keyConfig.keyCode).toUpperCase();
			return methodName;
		}

		EventStack.prototype.keyCodeToMethod = function(keyCode) {
			return "on" + String.fromCharCode(keyCode).toUpperCase();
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

		//var table;

		SideBar.init();
		if (ItemForm)
			ItemForm.init();
		if (ItemsTable)
			ItemsTable.init();
		if (AccountForm)
			AccountForm.init();
		if (AccountsTable)
			AccountsTable.init();
		if (SalesForm)
			SalesForm.init();
		if (SalesTable)
			SalesTable.init();

		if (PurchaseForm)
			PurchaseForm.init();
		if (PurchaseTable)
			PurchaseTable.init();
		if (ReceiptTable)
			ReceiptTable.init();
		if (ReceiptForm)
			ReceiptForm.init();
		if (PaymentTable)
			PaymentTable.init();
		if (PaymentForm)
			PaymentForm.init();
		if (AccountLedger)
			AccountLedger.init();
		if (ItemLedger)
			ItemLedger.init();
		if (ItemsTrans)
			ItemsTrans.init();
		
		if (TopItems)
			TopItems.init();

		if (ItemImei)
			ItemImei.init();
		
			
		
		if (TopAccounts)
			TopAccounts.init();
		
		if (Transactions)
			Transactions.init();
		if (FootFallDaily) {
			FootFallDaily.init();
			FootFallMonthly.init();
		}


		if (PromotionItem)
			PromotionItem.init();
		if (PromotionItemTable)
			PromotionItemTable.init();
		if (PromotionGroupItems)
			PromotionGroupItems.init();
		if (PromotionGroupItemsTable)
			PromotionGroupItemsTable.init();
		if (PromotionGroup)
			PromotionGroup.init();
		if (PromotionGroupTable)
			PromotionGroupTable.init();
		if (PromotionReceipt)
			PromotionReceipt.init();
		if (PromotionReceiptTable)
			PromotionReceiptTable.init();



		Dashboard.init();
		//Dashboard.refresh();	
		SettingsForm.init();
		SalePurchasePrintPage.init();
		//showDashboard();
		//SideBar.init();
		///////////////////////////////////////////////  CAPTURE FIRST EVENT  ///////////////////
		//eventStack.saveState();
		////////////////////////////////////////////////////////////////////////////////////////

		function showDashboard() {
			eventStack.saveState();
			clearMainContainer();
			Dashboard.refresh();
			mainContainer.appendChild(Dashboard.getRoot());
			SideBar.selectTab(Dashboard.tabRef);
		}

		function showAccountsTable() {
			if (!AccountsTable) // Feature disabled
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(AccountsTable.getRoot());
			AccountsTable.refresh();
			SideBar.selectTab(AccountsTable.tabRef);
		}


		function showAccount(item) {
			if (!AccountForm) // Disabled
				return;
			eventStack.saveState();
			clearMainContainer();
			if (item == null || item == undefined) {
				AccountForm.newAccount();
			} else {
				AccountForm.editAccount(item);
			}
			mainContainer.appendChild(AccountForm.getRoot());
			SideBar.selectTab(AccountForm.tabRef);
		}


		function showItemsTable() {
			if (!ItemsTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ItemsTable.getRoot());
			ItemsTable.refresh();
			SideBar.selectTab(ItemsTable.tabRef);
		}

		function showItem(item) {
			if (!ItemForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			if (item == null || item == undefined) {
				ItemForm.newItem();
			} else {
				ItemForm.editItem(item);
			}
			mainContainer.appendChild(ItemForm.root);
			SideBar.selectTab(ItemForm.tabRef);
		}

		function showSalesTable() {
			if (!SalesTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(SalesTable.getRoot());
			SalesTable.refresh();
			// eventStack.saveState();
			SideBar.selectTab(SalesTable.tabRef);
		}

		function showSalesForm(obj) {
			if (!SalesForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(SalesForm.getRoot());
			if (obj)
				SalesForm.edit(obj);
			else
				SalesForm.new();
			SideBar.selectTab(SalesForm.tabRef);
		}

		function showPurchaseTable() {
			if (!PurchaseTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PurchaseTable.getRoot());
			PurchaseTable.refresh();
			SideBar.selectTab(PurchaseTable.tabRef);
		}

		function showPurchaseForm(obj) {
			if (!PurchaseForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PurchaseForm.getRoot());
			if (obj)
				PurchaseForm.edit(obj);
			else
				PurchaseForm.new();
			SideBar.selectTab(PurchaseForm.tabRef);

		}


		function showReceiptTable() {
			if (!ReceiptTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ReceiptTable.getRoot());
			ReceiptTable.refresh();
			SideBar.selectTab(ReceiptTable.tabRef);
		}


		function showReceiptForm(obj) {
			if (!ReceiptForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ReceiptForm.getRoot());
			if (obj)
				ReceiptForm.edit(obj);
			else
				ReceiptForm.new();
			SideBar.selectTab(ReceiptForm.tabRef);
		}


		function showPaymentTable() {
			if (!PaymentTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PaymentTable.getRoot());
			PaymentTable.refresh();
			SideBar.selectTab(PaymentTable.tabRef);
		}


		function showPaymentForm(obj) {
			if (!PaymentForm)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PaymentForm.getRoot());
			if (obj)
				PaymentForm.edit(obj);
			else
				PaymentForm.new();
			SideBar.selectTab(PaymentForm.tabRef);
		}

		function showAccountLedger(party) {
			if (!AccountLedger)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(AccountLedger.getRoot());
			AccountLedger.refresh();
			if (party)
				AccountLedger.showLedgerOf(party);
			SideBar.selectTab(AccountLedger.tabRef);

		}

		function showItemLedger(item) {
			if (!ItemLedger)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ItemLedger.getRoot());
			ItemLedger.refresh();
			if (item)
				ItemLedger.showLedgerOf(item);
			SideBar.selectTab(ItemLedger.tabRef);
		}

		function showTopItems() {
			if (!TopItems)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(TopItems.getRoot());
			TopItems.refresh();
			SideBar.selectTab(TopItems.tabRef);
		}


		function showitemImei() {
			if (!ItemImei)
				return;
			
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ItemImei.getRoot());
			
			ItemImei.refresh();
			SideBar.selectTab(ItemImei.tabRef);
		}

	
		function showTopAccounts() {
			if (!TopAccounts)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(TopAccounts.getRoot());
			TopAccounts.refresh();
			SideBar.selectTab(TopAccounts.tabRef);
		}

	

		function showItemsTrans() {
			if (!ItemsTrans)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(ItemsTrans.getRoot());
			ItemsTrans.refresh();
			SideBar.selectTab(ItemsTrans.tabRef);
		}



		function showTransactions() {
			if (!Transactions)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(Transactions.getRoot());
			Transactions.refresh();
			SideBar.selectTab(Transactions.tabRef);
		}

		function showFootFallDaily() {
			if (!FootFallDaily)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(FootFallDaily.getRoot());
			FootFallDaily.refresh();
			SideBar.selectTab(FootFallDaily.tabRef);
		}


		function showFootFallMonthly() {
			if (!FootFallMonthly)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(FootFallMonthly.getRoot());
			FootFallMonthly.refresh();
			SideBar.selectTab(FootFallMonthly.tabRef);
		}


		function showPromotionItemTable() {
			if (!PromotionItemTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionItemTable.getRoot());
			PromotionItemTable.refresh();
			SideBar.selectTab(PromotionItemTable.tabRef);

		}

		function showPromotionItem(obj) {
			if (!PromotionItem)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionItem.getRoot());
			if (obj)
				PromotionItem.editPromo(obj);
			else
				PromotionItem.newPromo();
			SideBar.selectTab(PromotionItem.tabRef);
		}

		function showPromotionGroupItemsTable() {
			if (!PromotionGroupItemsTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionGroupItemsTable.getRoot());
			PromotionGroupItemsTable.refresh();
			SideBar.selectTab(PromotionGroupItemsTable.tabRef);
		}

		function showPromotionGroupItems(obj) {
			if (!PromotionGroupItems)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionGroupItems.getRoot());
			if (obj)
				PromotionGroupItems.editGroup(obj);
			else
				PromotionGroupItems.newGroup();
			SideBar.selectTab(PromotionGroupItems.tabRef);
		}

		function showPromotionGroupTable() {
			if (!PromotionGroupTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionGroupTable.getRoot());
			PromotionGroupTable.refresh();
			SideBar.selectTab(PromotionGroupTable.tabRef);
		}


		function showPromotionGroup(obj) {
			if (!PromotionGroup)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionGroup.getRoot());
			if (obj)
				PromotionGroup.editPromo(obj);
			else
				PromotionGroup.newPromo();
			SideBar.selectTab(PromotionGroup.tabRef);
		}


		function showPromotionReceiptTable() {
			if (!PromotionReceiptTable)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionReceiptTable.getRoot());
			PromotionReceiptTable.refresh();
			SideBar.selectTab(PromotionReceiptTable.tabRef);

		}

		function showPromotionReceipt(obj) {
			if (!PromotionReceipt)
				return;
			eventStack.saveState();
			clearMainContainer();
			mainContainer.appendChild(PromotionReceipt.getRoot());
			if (obj)
				PromotionReceipt.editPromo(obj);
			else
				PromotionReceipt.newPromo();
			SideBar.selectTab(PromotionReceipt.tabRef);
		}


		function showSettings(item) {
			eventStack.saveState();
			clearMainContainer();
			// SettingsForm.editSettings();
			mainContainer.appendChild(SettingsForm.getRoot());
			SideBar.selectTab(SettingsForm.tabRef);
		}


		function showSalePurchasePrintPage(data, isSale) {
			SalePurchasePrintPage.populate(data, isSale);
			printPage(SalePurchasePrintPage);
		}

		function showPaymentReceiptPrintPage(data, isPaymentTable) {
			PaymentReceiptPrintPage.populate(data, isPaymentTable);
			printPage(PaymentReceiptPrintPage);
		}

		function showAccountLedgerPrintPage(data) {
			AccountLedgerPrintPage.populate(data);
			printPage(AccountLedgerPrintPage);
		}

		function showItemLedgerPrintPage(data) {
			ItemLedgerPrintPage.populate(data);
			printPage(ItemLedgerPrintPage);
		}



		function clearMainContainer() {
			while (mainContainer.hasChildNodes()) {
				hiddenContainer.appendChild(mainContainer.firstChild);
			}

		}


		function printPage(page) {
			hiddenContainer.appendChild(AccountLedgerPrintPage.getRoot());
			hiddenContainer.appendChild(ItemLedgerPrintPage.getRoot());
			hiddenContainer.appendChild(PaymentReceiptPrintPage.getRoot());
			hiddenContainer.appendChild(SalePurchasePrintPage.getRoot());
			// var prtContent = document.getElementById("printshot");
			/*
          var WinPrint = window.open('', '', 'letf=10,top=10,width=900,height=500');
          WinPrint.document.write(page.getRoot().innerHTML);
          WinPrint.document.close();
          WinPrint.focus();
          WinPrint.print();
          WinPrint.close()   


return;
*/

			// page.populate(data); 
			//var c = document.createElement("DIV");
			//	c.setAttribute("id", "printDialog");
			//	c.setAttribute("style", " width:100%; position:absolute; top:0px; z-index:100; margin:auto; ");
			//	c.appendChild(page.getRoot());
			//page.show();
			document.body.appendChild(page.getRoot());
			activePrintPage = null;
			/*
			window.onafterprint = function() {
				page.hide();
				hiddenContainer.appendChild(page.getRoot());
				//var d = document.getElementById("printDialog");
				if (c) {
					c.parentNode.removeChild(c);
				}
			}
			*/
			window.print();
		}
		var activePrintPage = null;


		function logout() {
			SettingsForm.sendJSON("../functions.php?action=logout", {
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
	</script>
	<?php
	include "CurrencyForm.php";
	include "ConfirmForm.php";
	include "ImeiForm.php";
	?>
</body>

</html>