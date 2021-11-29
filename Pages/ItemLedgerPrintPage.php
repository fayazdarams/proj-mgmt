<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemLedgerPrintPage" style="" class="printDialog container bootdey bg-white">

	<style type="text/css">
	.ItemLedgerPrintPage {
		/* border-right:1px solid #c8c8c8; */
		padding-left: 4px;
	}

	.ItemLedgerPrintPage:first-child {
		border-left: 0px solid #c8c8c8;
	}

	.ItemLedgerPrintPage:last-child {
		border-right: 0px solid #c8c8c8;
	}

	.ItemLedgerPrintPage-heading {
		border-bottom: 1px solid #c8c8c8;
		border-right: 1px solid #c8c8c8;
		border-top: #c8c8c8 1px solid;
		font-family: Verdana, Geneva, sans-serif;
		text-align: center;
		font-size: 13px;
	}

	.ItemLedgerPrintPage-heading:first-child {
		border-left: 0px solid #c8c8c8;
	}

	.ItemLedgerPrintPage-heading:last-child {
		border-right: 0px solid #c8c8c8;
	}
	</style>

	<table style="box-sizing:border-box; border:1px dashed #c8c8c8;" width="100%" border="0" cellspacing="0"
		cellpadding="0">
		<tr>
			<td height="" style="text-align:center;">
				<strong style="text-align:center; font-size:1.5em; font-family:Verdana, Geneva, sans-serif;">Item
					Ledger</strong>
			</td>
		</tr>

		<tr>
			<td height="" style="text-align:center;">
				<strong style="text-align:center;font-size:1.3em; font-family:Verdana, Geneva, sans-serif;">Item :<span
						data-id="itemName"></span> </strong>
			</td>
		</tr>

		<!--
  <tr> 
        <td align="center"  height="25"><strong>(From: To:)</strong></td>         
  </tr>
        -->

		<tr>
			<td style="padding:0px;">
				<table width="100%" border="0" cellspacing="1" cellpadding="0">
					<tr data-id="header">
						<td width="15%" height="28" class="ItemLedgerPrintPage-heading"><strong>Date</strong></td>
						<td width="10%" class="ItemLedgerPrintPage-heading"><strong>Type</strong></td>
						<td width="15%" class="ItemLedgerPrintPage-heading"><strong>Vch No.</strong></td>
						<td width="40%" class="ItemLedgerPrintPage-heading"><strong>Party</strong></td>
						<td width="10%" class="ItemLedgerPrintPage-heading"><strong>Quantity In</strong></td>
						<td width="10%" class="ItemLedgerPrintPage-heading"><strong>Quantity Out</strong></td>
					</tr>

					<tr data-id="footer" height="35" style="border-top: #c8c8c8 1px solid;">
						<td colspan="3" class="ItemLedgerPrintPage"></td>
						<td colspan="1" align="right" class="ItemLedgerPrintPage"><strong>Total</strong></td>
						<td align="right" colspan="1" class="ItemLedgerPrintPage"><strong data-id="totQtyIn">0</strong>
						</td>
						<td align="right" colspan="1" class="ItemLedgerPrintPage"><strong data-id="totQtyOut">0</strong>
						</td>
						<td align="right" colspan="1" class="ItemLedgerPrintPage"><strong></strong></td>

					</tr>

					<tr height="35">
						<td colspan="3" class="ItemLedgerPrintPage"><strong></strong></td>
						<td colspan="1" align="right" class="ItemLedgerPrintPage"><strong>Available</strong></td>
						<td colspan="1" align="right" class="ItemLedgerPrintPage"><strong
								data-id="totalQuantity">0</strong></td>
						<td colspan="1" class="ItemLedgerPrintPage"><strong></strong></td>
					</tr>
				</table>
			</td>
		</tr>
	</table>
</div>

<script type="text/javascript">
var ItemLedgerPrintPage = new DataForm("ItemLedgerPrintPage");

ItemLedgerPrintPage.init = function() {};

ItemLedgerPrintPage.populate = function(obj) {
	var item;
	var ledger;
	var modifiedData = ItemLedgerPrintPage.modify(obj);

	item = obj.itemDetails[0];
	ledger = modifiedData.data;
	console.log("ledger",ledger);

	this.header;
	var total = 0;

	this.itemName.innerText = item.printName;

	var tr = document.createElement("TR");
	var str = "";
	var index = 0;

	var length = ledger.length;

	var row, quantityIn = 0,
		quantityOut = 0;

	$(".ItemLedgerPrintPage_temp").remove();

/*	var tr = document.createElement("TR");
	tr.setAttribute("class", "ItemLedgerPrintPage_temp");
	str += '<td align="left" class="ItemLedgerPrintPage">' + "</td>";
	str += '<td align="center" class="ItemLedgerPrintPage">' + "Op.Bal" + "</td>";
	str += '<td align="left" class="ItemLedgerPrintPage">' + "</td>";
	str += '<td align="left" class="ItemLedgerPrintPage">' + "</td>";
	str += '<td align="right" class="ItemLedgerPrintPage">' + item.openingStockQuantity + "</td>";
	tr.innerHTML = str;
	ItemLedgerPrintPage.footer.parentNode.insertBefore(tr, ItemLedgerPrintPage.footer);
*/

	for (index = 0; index < length; index++) {
		row = ledger[index];
		str = "";
		if (row.date && row.date.indexOf(" ") > 4)
			row.date = row.date.split(" ")[0];
		quantityIn += Number(row.quantityIn);
		quantityOut += Number(row.quantityOut);

		var tr = document.createElement("TR");
		tr.setAttribute("class", "ItemLedgerPrintPage_temp");
		if (row.date)
			str += '<td align="left" class="ItemLedgerPrintPage">' + moment(row.date, "YYYY-MM-DD").format(
				"DD-MMM-YYYY") + "</td>";
		else
			str += '<td align="left" class="ItemLedgerPrintPage">' + row.date + "</td>";

		str += '<td align="center" class="ItemLedgerPrintPage">' + row.type + "</td>";
		str += '<td align="left" class="ItemLedgerPrintPage">' + row.vchrNo + "</td>";
		str += '<td align="left" class="ItemLedgerPrintPage">' + row.party + "</td>";
		if (Number(row.quantityIn) == 0)
			row.quantityIn = "";
		str += '<td align="right" class="ItemLedgerPrintPage">' + row.quantityIn + "</td>";

		if (Number(row.quantityOut) == 0)
			row.quantityOut = "";
		str += '<td align="right" class="ItemLedgerPrintPage">' + row.quantityOut + "</td>";
		//str+='<td cell-padding="10" class="ItemLedgerPrintPage"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
		tr.innerHTML = str;
		ItemLedgerPrintPage.footer.parentNode.insertBefore(tr, ItemLedgerPrintPage.footer);
	}
	//quantityIn = Number(quantityIn) + Number(item.openingStockQuantity);
	ItemLedgerPrintPage.totQtyIn.innerText = quantityIn;
	ItemLedgerPrintPage.totQtyOut.innerText = quantityOut;
	ItemLedgerPrintPage.totalQuantity.innerText = Number(quantityIn) - Number(quantityOut);


};



ItemLedgerPrintPage.modify = function(data) {
	var ledger = data.itemLedger;
	var item = data.itemDetails[0];
	var length = ledger.length;
	var modifiedData = {
		data: [],
		metadata: {}
	};

	ledger.forEach(function(el) {
		var o = {};
		Object.assign(o, el);
		modifiedData.data.push(o);
	});

	modifiedData.data.insert(0, {
		type: "Op.Bal",
		quantityIn: item.openingStockQuantity,
		quantityOut: "",
		party:"",
		date:"",
		vchrNo:""
	});

	var quantityInTotal = 0,
		quantityOutTotal = 0;
	modifiedData.data.forEach(function(row) {
		// var  row=ledger[i];
		if (row.date && row.date.indexOf(" ") > 4)
			row.date = row.date.split(" ")[0];
		quantityInTotal += Number(row.quantityIn);
		quantityOutTotal += Number(row.quantityOut);
		if (row.quantityIn != 0)
			row.quantityIn = NumberFormat(row.quantityIn);
		if (row.quantityOut != 0)
			row.quantityOut = NumberFormat(row.quantityOut);
		if (quantityInTotal - quantityOutTotal > 0)
			row.balance = NumberFormat(quantityInTotal - quantityOutTotal) + " Dr ";
		else
			row.balance = NumberFormat(quantityOutTotal - quantityInTotal) + " Cr ";
		// modifiedData.data.push(row);      
	});


	modifiedData.metadata.balanceText = "Available Quantity: ";
	modifiedData.metadata.balance = NumberFormat(quantityInTotal - quantityOutTotal);

	modifiedData.metadata.quantityInTotal = NumberFormat(quantityInTotal);
	modifiedData.metadata.quantityOutTotal = NumberFormat(quantityOutTotal);
	return modifiedData;

}


ItemLedgerPrintPage.show = function() {
	this.getRoot().style.display = "block";
}

ItemLedgerPrintPage.hide = function() {
	this.getRoot().style.display = "none";
};
</script>