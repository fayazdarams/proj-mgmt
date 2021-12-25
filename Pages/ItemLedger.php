<?php
if (!isset($include_all))
	exit();
?>
<div id="ItemLedger" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-2 pt-1 form-border">
		<div class="row my-0" style="">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ITEM LEDGER </b> </div>
		</div>

		

    <!-- TABS --> 
	 <div class="row mt-1">
	 <div class="nav-tabs" > 
	   
			<div class="input-group input-group mb-0 ">
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<div class="mr-4" style="display:inline-block; width:250px; position:relative;">
					<input data-id="itemName" data-autocomplete-key="name"
						data-autocomplete-url="../functions.php?action=getitemlistname&key="
						autocomplete="google-stop-doing-this" style="max-width:300px;" type="text"
						class="form-control form-control-sm" placeholder="Search by Product Name">
				</div>
				

			</div>
		 
	   
	 </div>	 
	 <ul class="col nav nav-tabs " id="myTab" role="tablist">
			<li class="nav-item ml-2" role="presentation">
					<a class="nav-link active"  data-toggle="tab" href="#_ledger" role="tab"  aria-selected="true">Ledger</a>
			</li>
				<li class="nav-item" role="presentation">
					<a onclick="" class="nav-link"  data-toggle="tab" href="#_trend" role="tab"  aria-selected="false">Trend</a>
				</li>
		</ul>			
	 </div>	  

	 <div class="tab-content" id="myTabContent" style=" ">
			<div class="tab-pane fade show active p-1" id="_ledger" role="tabpanel">
				<div id="ItemLedgerContainer" class="" style="margin-bottom:3px;"></div>
				<div class="row p-0">
					<div class="col-6"></div>
					<div data-id="total" class="col-4"></div>
					<div class="col-2">
						<button data-id="print" type="button" class="fw btn btn-sm btn-success py-1 float-right"><i
						class="fa fa-print faw"></i>&nbsp;Print</button>
					 </div>
				</div>
			</div>

			<div class="tab-pane fade show active p-1" id="_trend" role="tabpanel" >
				<div id="" class="" style="height: 500px;">
				<canvas data-id="ItemsTrendCanvas"></canvas>
				</div>
				
			</div>

	</div>

	</div>
</div>


<script>
var ItemLedger = new DataForm("ItemLedger");

ItemLedger.onSaveInstanceState = function() {
	this.table.saveScroll();
}

ItemLedger.onRestoreInstanceState = function() {
		//this.table.redraw(true);
		if (this.itemName.selectedAutocompleteData) {
			this.showLedgerOf(this.itemName.selectedAutocompleteData, function() {
				ItemLedger.table.restoreScroll();
			})
		}

	}




ItemLedger.onP = function() {
	this.print.click();
}

ItemLedger.refresh = function() {
	ItemLedger.table.clearData();
	ItemLedger.itemName.selectedAutocompleteData = null;
	ItemLedger.itemName.value = "";
	ItemLedger.total.innerHTML = "";
	this.focus();
	// this.table.s

	return;

};

ItemLedger.showLedgerOf = function(item, callback) {
	var _this=this;
	if (item && item.id != undefined && item.id >= 0) {
		ItemLedger.itemName.selectedAutocompleteData = item;
		ItemLedger.itemName.value = item.name;

		this.sendJSON("../functions.php?action=getitemledger&id=" + item.id, {})
			.then(function(response) {
				if (response.status) {
					//console.log(response);
					ItemLedger.print.printData = response;
					response = ItemLedgerPrintPage.modify(response);
					//console.log("back", response);
					ItemLedger.table.setData(response.data);
					ItemLedger.total.innerHTML = "<b>" + response.metadata.balanceText + "&nbsp;&nbsp; " +
						response.metadata.balance + "</b>";
					ItemLedger.table.focus();
					if (callback) {
						callback();
					}
				} else
					DataForm.showError(response.message);

			}).catch(function(e) {
				console.log(e);
			});

			this.LOCKED=false;
			this.sendJSON("../functions.php?action=getitemtrend&id=" + item.id, {})
            .then(function(response) {

                if (response.status) {
                   var len=response.data.length;
                   var _data=[0,0,0,0,0,0,0,0,0,0,0,0];
                   var _months=[];

                   var cMonth=  (new Date()).getMonth();

                    for(var i=0;i<len;i++){
                        var _row=response.data[i];
                        _data[_row.mon-1]=_row.total;
                    }
                   var __data=[];
                     for(var i=0;i<12;i++){
                        cMonth++; 
                        if(cMonth>11)
                             cMonth=0; 
                        _months.push(_this.months[cMonth]);
                        __data.push(_data[cMonth]);
                     }

                    _this.chart.data.datasets[0].data=__data;
                    _this.chart.data.labels=_months;
                    _this.chart.update();

                } else
                    DataForm.showError(response.message);
            }).catch(function(e) {
                console.log(e)
            });



	}

}


ItemLedger.init = function() {
	this.tabRef = SideBar.itemLedger;
	this.print.onclick = function(e) {
		if (ItemLedger.itemName.selectedAutocompleteData && this.printData)
			showItemLedgerPrintPage(this.printData);
	};

	this.itemName._onselect = function(p) {
		ItemLedger.showLedgerOf(p);
	};
	this.table = new Tabulator("#ItemLedgerContainer", {
		layout: "fitColumns", //fit columns to width of table
		paginationSize: 14, //allow 7 rows per page of data
		height: 480,
		placeholder: "No Data!..",
		columnDefaults: {
			headerSort: false,
		},
		selectable: 1,
		columns: [ //Define Table Columns
			{
				title: "Date",
				field: "date",
				formatter: function(cell, formatterParams, onRendered) {
					if (cell.getValue())
						return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
					else
						return "";
				},
			},
			{
				title: "Type",
				field: "type",
			},
			{
				title: "Vch No.",
				field: "vchrNo",

			}, //width:890
			{
				title: "Party",
				field: "party",
			}, //width:890
			{
				title: "Quantity In",
				field: "quantityIn",
				bottomCalc: "sum",
				formatter: function(cell, formatterParams, onRendered) {
					if (Number(cell.getValue()) == 0)
						return "";
					else
						return cell.getValue();
				}
			},
			{
				title: "Quantity Out",
				field: "quantityOut",
				bottomCalc: "sum",
				formatter: function(cell, formatterParams, onRendered) {
					if (Number(cell.getValue()) == 0)
						return "";
					else
						return cell.getValue();
				}
			},

		]

	});


	this.table.setRowSelectListener(function(row) {
		var rowData = row.getData();
		var type = rowData.type.toLowerCase();
		if (type == "sale")
			showSalesForm(rowData.vchrNo);
		else if (type == "purc")
			showPurchaseForm(rowData.vchrNo);
		else if (type == "op.bal") { // account
			showItem(ItemLedger.itemName.selectedAutocompleteData.id);
		}

	});


	this.months=['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

	this.chart=   new Chart( this.ItemsTrendCanvas, {
								type: 'line',
								data: {
									labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
									datasets: [{
										label: 'Items Sold ',
										data: [0, 0, 0, 0, 0, 0,0,0,0,0,0,0],
										fill:false, 
									   borderColor: 'blue',
										borderWidth: 1
									}]
								},
								options: {
									responsive:true,
									maintainAspectRatio:false,
									scales: {
										y: {
											beginAtZero: true
										},
										 /* xAxes: [
												{
												ticks: {
													autoSkip: false,
													maxRotation: 90,
													minRotation: 90,
													padding: -110,
													display:'top'
												}
												}
											]
										 */

									}
								}
							});



};
</script>