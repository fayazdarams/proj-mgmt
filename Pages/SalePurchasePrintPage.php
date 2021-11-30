<?php
if (!isset($include_all))
	exit();
?>
<div id="SalePurchasePrintPage" style="text-size:1.2em;" class="printDialog bg-white">
	<style type="text/css">
		.invoice-item {
			border-right: 1px solid #707070;
			padding-left: 3px;
			font-size: 1.2em;
		}

		.invoice-item:first-child {
			border-left: 0px solid #707070;
		}

		.invoice-item:last-child {
			border-right: 0px solid #707070;
		}

		.invoice-item-heading {
			border-bottom: 1px solid #707070;
			border-right: 1px solid #707070;
			border-top: #707070 1px solid;
			font-family: Verdana, Geneva, sans-serif;
			text-align: center;
			font-size: 1.1em;
			padding: 3px;

		}

		.invoice-item-heading:first-child {
			border-left: 0px solid #707070;
		}

		.invoice-item-heading:last-child {
			border-right: 0px solid #707070;
		}
	</style>

	<table style="box-sizing:border-box; border:1px solid #707070;font-family:sans-serif;" width="100%" cellspacing="0" cellpadding="0">
		<colgroup>
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
			<col width="5%">
		</colgroup>

		<thead>
			<tr>
				<td style="text-align:center;" colspan="20">
					<div data-id="statusText" style="transform: rotate(-45deg); opacity:0.3;font-weight:800; display:flex; justify-content: center;  align-items: center;  font-size:5em; position:fixed; padding:auto; width:100%; height:100%; margin:auto;"></div>
					<strong data-id="title" style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">INVOICE</strong>
				</td>
			</tr>
			<!--
       <tr>
            <td style="text-align:center;" colspan="2" >
            K.P Road, General Bus Stand, Anantnag<br>
            <b style="font-size:0.8em">Tel.: +91 0000000000 | +91 0000000000 Email: xyz@gmail.com</b> 
            </td>
     </tr> 
-->


			<tr>
				<td colspan="10" height="28">
					<table style="box-sizing:border-box;margin:10px;font-size:1.2em;" width="80%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td align="left" height="25" colspan="2"><strong>Party Details: </strong></td>
						</tr>
						<tr>
							<td align="left" width="40%" height="25"><strong>Name :</strong></td>
							<td align=left data-id="partyName">Samsung</td>
						</tr>
						<tr>
							<td align="left" height="25"><strong>Address :</strong></td>
							<td align="left" data-id="partyAddress">KP Road</td>
						</tr>
						<tr>
							<td align="left" width="40%" height="25"><strong>Cell :</strong></td>
							<td align="left" data-id="partyCell">4567</td>
						</tr>
					</table>
				</td>
				<td colspan="10" align="right">
					<table style="box-sizing:border-box; margin:10px;font-size:1.2em;" width="70%" border="0" cellspacing="0" cellpadding="0">
						<tr>
							<td height="25" align="left"><strong>Invoice No : </strong></td>
							<td height="25" align="left" data-id="invoiceNumber">#202104011</td>
						</tr>
						<td height="25" align="left"><strong>Date : </strong></td>
						<td height="25" align="left" data-id="invoiceDate">20/1/2021</td>
			</tr>
			</tr>
			<td height="25" align="left"><strong>GR/RR No : </strong></td>
			<td height="25" align="left"></td>
			</tr>
	</table>
	</td>
	</tr>

	</thead>



	<!-- 
       <table  style="table-layout: fixed;" width="100%" border="0" cellspacing="0" cellpadding="0">
-->
	<thead>
		<tr data-id="headerkkk">
			<td colspan="1" height="28" class="invoice-item-heading"><strong>S.NO</strong></td>
			<td colspan="8" class="invoice-item-heading"><strong>ITEM DESCRIPTION </strong></td>
			<td colspan="2" class="invoice-item-heading"><strong>QUANTITY</strong></td>
			<td colspan="2" class="invoice-item-heading"><strong>UNIT</strong></td>
			<td colspan="3" class="invoice-item-heading"><strong>PRICE</strong></td>
			<td colspan="4" class="invoice-item-heading"><strong>AMOUNT</strong></td>
		</tr>
		<div data-id="status" style=font-size:1.2em;></div>

	</thead>

	<tr data-id="header">
	</tr>
	<tr data-id="footer" height="35">
		<td colspan="13" class="invoice-item-heading"><strong data-id="itemsCount">Total Quantity</strong></td>
		<td colspan="7" class="invoice-item-heading"><strong align="right" data-id="salesAmount">86767</strong> </td>
	</tr>


	<!-- </table>
-->


	<tr>
		<td colspan="12" style="padding:10px">
		<div class="wrapper">  
		<canvas data-id="qrcode" id="qrcode" class="qrcode"></canvas>
		   <div class="pb-2 pl-2" style="display: flex; flex-direction: column; justify-content:end;">
		    <div style="font-size:1.3em;">Total Payable Amount:</div>
			<div style="font-size:1.2em;" data-id="amountInFigures"></div>
	      </div>
		</div>	
			<!--end class head -->
		</td>
		
		<td colspan="8" style="padding:5px;">
			<table style=font-size:1.4em width="100%" border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td data-id="discountPercent">0</td>
					<td align="right" data-id="discount">200</td>
				</tr>
				<tr>
					<td>Total Amt. </td>
					<td align="right" data-id="totAmount">200</td>
				</tr>
				<tr>
					<td data-id="gstPercent">0</td>
					<td align="right" data-id="taxAmount">200</td>
				</tr>
				<tr>
					<td>Grand Total</td>
					<td align="right" data-id="grandAmount">200</td>
				</tr>
				<tr>
					<td>Return Amt. </td>
					<td align="right" data-id="retAmount">200</td>
				</tr>
				<tr>
					<td>Net Amt. </td>
					<td align="right" data-id="netAmount">200</td>
				</tr>

			</table>
		</td>
	</tr>
	<tr style="border-top:1px solid #c8c8c8;">
		<td colspan="8">
			<u class="ml-1">Terms and Conditions</u><br>
			<span class="ml-2">E.& O.E.</span>
			<ul>
				<li>Goods once sold will not be taken back.</li>
				<li>Subject to 'Anantnag' Jurisdiction only.</li>
			</ul>
		</td>
		<td colspan="12" style="border-left:1px solid #c8c8c8;">
			<div class="row">
				<div class="col text-center offset-0" data-id="lastPayment">
				</div>
				<div class="col text-center offset-0" data-id="lastBalance">
				</div>
				<!-- <div class="col text-center offset-0" data-id="thisBill"> 
            </div> -->
				<div class="col text-center offset-0" data-id="netBalance">
				</div>
			</div>
			<div class="p-1 text-center" style="border-top:1px solid #c8c8c8;">Authorised Signatory </div>
		</td>
	</tr>

	</table>
	<div style="font-size:1.2em; text-align:center;" data-id="specialMessage"></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>

<script type="text/javascript">
	var SalePurchasePrintPage = new DataForm("SalePurchasePrintPage");
	SalePurchasePrintPage.init = function() {

	};

	SalePurchasePrintPage.populate = function(obj, isSale) {

		/// process Is sale
		var _this=this;
		var party, sale, salesDetail, salesSundry, prevDetails;
		party = obj.party[0];
		sale = obj.master[0];
		salesDetail = obj.detail;
		salesSundry = obj.sundry;
		prevDetails = obj.prevDetails;
		this.header;
		var totAmount = Number(sale.amount) - Number(sale.discount);
		var grandAmount = totAmount + Number(sale.taxAmount);
		var netAmount = Math.round(grandAmount - sale.retAmount);;

		var itemsCount = 0;
		this.partyName.innerText = party.name;
		this.partyAddress.innerText = party.address;
		this.partyCell.innerText = party.mobile;
		this.invoiceNumber.innerText = sale.id;
		this.invoiceDate.innerText = sale.date;
		this.title.innerHTML = "Invoice";
		this.specialMessage.innerHTML = "";
		this.statusText.innerHTML = "";

		if (obj.printInfo.header)
			this.title.innerHTML = obj.printInfo.header;

		if (obj.printInfo.specialMessage)
			this.specialMessage.innerHTML = "<b>" + obj.printInfo.specialMessage + "</b>";

		if (obj.printInfo.statusText)
			this.statusText.innerHTML = "<b>" + obj.printInfo.statusText + "</b>";

		if (!isSale)
			this.title.innerHTML += "<small>(Purchase)</small>"

		this.qrcode.width = this.qrcode.width; //(Re)Update Property
		if (OPTIONS.printQRcode == 1) {
			var qrcode = "(" + sale.id + ") (" + netAmount + ")"; //+ "(" + sale.amount + ")" + "(" + sale.discount + ")"  +  "(" + sale.taxAmount + ")" + "(" + sale.returnAmount + ")" ;
			//var qrcodeContainer = document.getElementById("qrcode");
			//qrcodeContainer.innerHTML = "";
			this.qrcode._show();
			var qrcode = new QRious({
				element: _this.qrcode,
				backgroundAlpha: 1,
				foregroundAlpha: 1,
				level: 'H',
				padding: 0,
				size: 180,
				value: qrcode
			});
			//	document.getElementById("qrcode-container").style.display = "block";
		}
		else 
		this.qrcode._hide();

		var tr = document.createElement("TR");
		var str = "";
		var i = 0;
		var j = 0;
		var totalItemsToPrint = salesDetail.length;
		var NumberOfItemsPerpage = OPTIONS.linesPerPage; //Maximum Number of items user wants to print per page. (This can not exceed 34 for the last page and 44 for leading pages) 
		var NumberOfItemsWithFooter = 29; //Number of items that can be printed on a page with footer --Fixed untill font/size is changed
		var NumberOfItemsWithoutFooter = 46; //Number of items that can be printed on a page without footer --Fixed untill font/size is changed
		var pageLength = NumberOfItemsWithoutFooter;
		var length = 0;
		var numberOfPages = 1;
		var serialnumber = 0;

		if ((NumberOfItemsPerpage < 1) || (NumberOfItemsPerpage > NumberOfItemsWithoutFooter))
			NumberOfItemsPerpage = NumberOfItemsWithoutFooter //Default

		if (totalItemsToPrint >= NumberOfItemsPerpage) // Bill will be printed on more than one page
		{
			if (NumberOfItemsPerpage > NumberOfItemsWithFooter)
				length = totalItemsToPrint - NumberOfItemsWithFooter;
			else
				length = totalItemsToPrint - NumberOfItemsPerpage;
			while (length > 0) {
				numberOfPages++;
				length = length - NumberOfItemsPerpage;
			}
		} else {
			if (totalItemsToPrint > NumberOfItemsWithFooter)
				numberOfPages++;

		}

		var row;
		var sno;


		$(".invoice-item_temp").remove();
		for (i = 1; i <= numberOfPages; i++) {
			if (i == numberOfPages) //Last page is being printed
			{
				pageLength = NumberOfItemsWithFooter;
				NumberOfItemsPerpage = NumberOfItemsWithFooter;
			}


			for (j = 0; j < pageLength; j++) {

				if ((j > NumberOfItemsPerpage - 1) || (serialnumber > totalItemsToPrint - 1)) {
					row = {};
					row.name = " "
					row.quantity = " ";
					row.unitName = " ";
					row.overridenPrice = " ";
					row.printName = "";
					row.amount = " ";
					sno = "&nbsp;";
				} else {
					row = salesDetail[serialnumber];

					if (row.type == 2) {
						row.printName = '<del>' + row.printName + '</del>';
						row.amount = -row.amount;
					}
					sno = (serialnumber + 1) + ".";
					//total+= (row.quantity* row.price); 
					itemsCount += parseInt(row.quantity);
					serialnumber++;
				}


				var tr = document.createElement("TR");
				tr.setAttribute("class", "invoice-item_temp");
				str = '<td colspan="1" align="center" class="invoice-item">' + sno + '</td>';
				str += '<td colspan="8" class="invoice-item">' + row.printName + "</td>";
				str += '<td colspan="2" align="right" class="invoice-item">' + row.quantity + "</td>";
				str += '<td colspan="2" align="center" class="invoice-item">' + row.unitName + "</td>";
				if (row.overridenPrice > 0)
					str += '<td colspan="3" align="right" class="invoice-item">' + NumberFormat(row.overridenPrice) + "</td>";
				else
					str += '<td colspan="3" align="right" class="invoice-item">' + row.overridenPrice + "</td>";
				if (row.amount != 0)
					str += '<td colspan="4" align="right" class="invoice-item">' + NumberFormat(row.amount) + "</td>";
				else
					str += '<td colspan="4" align="right" class="invoice-item">' + row.amount + "</td>";
				tr.innerHTML = str;
				this.header.parentNode.insertBefore(tr, this.footer);
				//document.body.appendChild(tr);
				tr.setAttribute('style', 'page-break-after:always');
			}
		}

		// Total Quantity    
		this.itemsCount.innerText = "Total Quantity:  " + itemsCount;
		this.salesAmount.innerText = "Sales Amt: " + NumberFormat(sale.amount); ///

		//Footer starts Here

		var tax = 0;
		var discount = 0;
		salesSundry.forEach(function(s) {
			if (s.type == 6) {
				if (s.percent)
					discount += parseInt(s.percent);
			} else if (s.type == 7) {
				if (s.percent)
					tax += parseInt(s.percent);
			}
		});

		this.discountPercent.innerText = "Discount";
		if (Number(sale.discount) > 0) {
			if (Number(discount) > 0)
				this.discountPercent.innerText = "Discount(" + discount + "%)";
			else
				this.discountPercent.innerText = "Discount(Fixed)";
		}
		this.gstPercent.innerText = "Gst";
		if (Number(sale.taxAmount)) {
			if (Number(tax) > 0)
				this.gstPercent.innerText = "Gst(" + tax + "%)";
			else
				this.gstPercent.innerText = "Gst(Fixed)";
		}
		this.discount.innerText = NumberFormat(sale.discount);
		this.totAmount.innerText = NumberFormat(totAmount);
		this.taxAmount.innerText = NumberFormat(sale.taxAmount);
		this.grandAmount.innerText = NumberFormat(grandAmount);
		this.retAmount.innerText = NumberFormat(-(sale.retAmount));
		this.netAmount.innerHTML = "<b>" + NumberFormat(netAmount) + "</b>";
		var sign = '';
		if (netAmount < 0)
			sign = '-';
		this.amountInFigures.innerHTML = "<b>Rupees " + sign + " (" + numToString(Math.round(Math.abs(netAmount))) + " Only) </b>";
		this.lastPayment.innerHTML = "";
		this.lastBalance.innerHTML = "";
		this.netBalance.innerHTML = "";
		if (prevDetails && !prevDetails.isCash) {
			if (prevDetails.newSale) {
				this.lastPayment.innerHTML = "[Last Payment]<br> " + prevDetails.lastPayment;
				var lBalance = Math.abs((prevDetails.debit - Math.round(netAmount)) - prevDetails.credit);
				var lBalanceSign = (prevDetails.debit - Math.round(netAmount)) > prevDetails.credit ? " Dr" : " Cr";
				this.lastBalance.innerHTML = "[Last Balance]<br> " + lBalance + lBalanceSign;
				// this.thisBill.innerHTML="[This Bill]<br> "+Math.round(netAmount);
			}
			this.netBalance.innerHTML = "[Net Balance]<br> " + prevDetails.netBalance + prevDetails.netBalanceSign;
		}

		
	//  this.discount.parentNode.style.display=(this.discount.innerText==0?"none":"");
		this.taxAmount.parentNode.style.display=(this.taxAmount.innerText==0?"none":"");
		this.retAmount.parentNode.style.display=(this.retAmount.innerText==0?"none":"");

	};


	SalePurchasePrintPage.show = function() {
		this.getRoot().style.display = "block";
	}
	SalePurchasePrintPage.hide = function() {
		this.getRoot().style.display = "none";
	};




	//simple function to convert from numbers to words from 1 to 999

	// var dt = new Date();
	//  document.getElementById('date-time').innerHTML=dt;





	function numToString(x) {
		x = String(x);
		////////////////////////////////////////////////
		function onlyDigit(n) {
			//Arrays to store the string equivalent of the number to convert in words
			var units = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
			var randomer = ['', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
			var tens = ['', 'Ten', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
			var r = 0;
			var num = parseInt(n);
			var str = "";
			var pl = "";
			var tenser = "";
			while (num >= 1) {
				r = parseInt(num % 10);
				tenser = r + tenser;
				if (tenser <= 19 && tenser > 10) //Logic for 10 to 19 numbers
				{
					str = randomer[tenser - 10];
				} else {
					if (pl == 0) //If units place then call units array.
					{
						str = units[r];
					} else if (pl == 1) //If tens place then call tens array.
					{
						str = tens[r] + " " + str;
					}
				}
				if (pl == 2) //If hundreds place then call units array.
				{
					str = units[r] + " Hundred " + str;
				}

				num = parseInt(num / 10);
				pl++;
			}
			return str;
		}
		///////////////////////////////////////////////


		var r = 0;
		var txter = x;
		var sizer = txter.length;
		var numStr = "";
		if (isNaN(txter)) {
			alert(" Invalid number");
			exit();
		}
		var n = parseInt(x);
		var places = 0;
		var str = "";
		var entry = 0;
		while (n >= 1) {
			r = parseInt(n % 10);

			if (places < 3 && entry == 0) {
				numStr = txter.substring(txter.length - 0, txter.length - 3) // Checks for 1 to 999.
				str = onlyDigit(numStr); //Calls function for last 3 digits of the value.
				entry = 1;
			}

			if (places == 3) {
				numStr = txter.substring(txter.length - 5, txter.length - 3)
				if (numStr != "") {
					str = onlyDigit(numStr) + " Thousand " + str;
				}
			}

			if (places == 5) {
				numStr = txter.substring(txter.length - 7, txter.length - 5) //Substring for 5 place to 7 place of the string
				if (numStr != "") {
					str = onlyDigit(numStr) + " Lakhs " + str; //Appends the word lakhs to it
				}
			}

			if (places == 6) {
				numStr = txter.substring(txter.length - 9, txter.length - 7) //Substring for 7 place to 8 place of the string
				if (numStr != "") {
					str = onlyDigit(numStr) + " Crores " + str; //Appends the word Crores
				}
			}

			n = parseInt(n / 10);
			places++;
		}
		return str;
	}
</script>