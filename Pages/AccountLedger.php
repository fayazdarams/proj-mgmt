<?php
if (!isset($include_all))
	exit();
?>
<div id="AccountLedger" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-2 pt-1 form-border">
		<div class="row mb-0 mt-0" style="display:flex; flex-direction:row;">
			<div class="text-center  text-primary" style="flex-grow:1;font-size:1.2em; "> <b>ACCOUNT LEDGER </b> </div>
			<div data-id="fromTo" style="color:crimson;"> </div>
		</div>

		<!-- TABS -->
		<div class="row mt-1">
			<div class="nav-tabs">

				<div class="input-group input-group-sm  btn-group-sm mb-0">
					<div class="input-group-prepend">
						<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
					</div>
					<div class="" style="display:inline-block; width:220px; position:relative;">
						<input data-focus="" data-id="partyName" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getaccountlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;font-weight: 600;color: darkslateblue;" type="text" class="form-control form-control-sm" placeholder="Search by Account Name">
					</div>
					
				 <div class="input-group-prepend ml-2">	<span class="input-group-text">From</span></div>
				 <input style="min-width:130px; max-width:130px;" data-focus=""  class="form-control" type="date" data-id="fromDate" value="2020-01-01">
				 <div class="input-group-prepend ml-2"><span class="input-group-text">To</span></div>
				 <input style="min-width:130px; max-width:130px;" data-focus="" class="form-control mr-4"  type="date" data-id="toDate" value="<?php echo date("Y-m-d"); ?>">

			    </div>
			</div>
			<ul class="nav nav-tabs " style="flex-grow:1" id="myTab" role="tablist">
				<li class="nav-item ml-2" role="presentation">
					<a class="nav-link active" data-toggle="tab" href="#_ledger" role="tab" aria-selected="true">Ledger</a>
				</li>
				<li class="nav-item" role="presentation">
					<a onclick="" class="nav-link" data-toggle="tab" href="#_trend" role="tab" aria-selected="false">Trend</a>
				</li>
			</ul>
		</div>


		<div class="tab-content" id="myTabContent" style=" ">
			<div class="tab-pane fade show active p-1" id="_ledger" role="tabpanel">
				<div id="AccountLedgerContainer" class="" style="margin-bottom:3px;"></div>
				<div class="row p-0">
					<div class="col-6"></div>
					<div data-id="total" class="col-4"></div>
					<div class="col-2">
						<button data-id="print" type="button" class="fw btn btn-sm btn-success py-1 float-right"><i class="fa fa-print faw"></i>&nbsp;Print</button>
					</div>
				</div>
			</div>

			<div class="tab-pane fade p-1" id="_trend" role="tabpanel">
				<div id="" class="" style="height: 500px;">
					<canvas data-id="AccountsTrendCanvas"></canvas>
				</div>

			</div>

		</div>
	</div>
</div>

<script>
	var AccountLedger = new DataForm("AccountLedger");

	AccountLedger.onSaveInstanceState = function() {
		this.table.saveScroll();

	}

	AccountLedger.onRestoreInstanceState = function() {
		//this.table.redraw(true);
		if (this.partyName.selectedAutocompleteData) {
			this.showLedgerOf(this.partyName.selectedAutocompleteData, function() {
				AccountLedger.table.restoreScroll();
			})
		}

	}



	AccountLedger.onP = function() {
		this.print.click();
	};

	AccountLedger.refresh = function() {
		AccountLedger.table.clearData();
		AccountLedger.partyName.selectedAutocompleteData = null;
		AccountLedger.partyName.value = "";
		AccountLedger.total.innerHTML = "";
		this.toDate.value=moment(new Date()).format("YYYY-MM-DD");
		var d=new Date();
		d.setMonth(0);
		d.setDate(1);   // Day
		this.fromDate.value=moment(d).format("YYYY-MM-DD");
		this.fromTo="";
		this.focus();
		// this.table.s

		return;

	};

	AccountLedger.showLedgerOf = function(party, callback) {
		var _this = this;
		if (party && party.id != undefined && party.id >= 0) {
			AccountLedger.partyName.selectedAutocompleteData = party;
			AccountLedger.partyName.value = party.name;

			this.sendJSON("../functions.php?action=getaccountledger&id=" + party.id, {from:_this.fromDate.value, to:_this.toDate.value})
				.then(function(response) {
					if (response.status) {
						
						AccountLedger.print.printData = response;
						 var party=response.party[0];
						party.fromDate = moment(_this.fromDate.value , "YYYY-MM-DD").format("DD-MMM-YYYY"); 
						party.toDate =  moment(_this.toDate.value , "YYYY-MM-DD").format("DD-MMM-YYYY"); ;
						_this.fromTo.innerHTML="<b>From:</b> "+party.fromDate +" &nbsp; &nbsp;<b>To:</b> "+party.toDate;	
						 console.log(response);
						response = AccountLedgerPrintPage.modify(response);
						//	console.log(response);
						AccountLedger.table.setData(response.data);
						AccountLedger.total.innerHTML = "<b>" + response.metadata.balanceText + "&nbsp;&nbsp; " + response.metadata.balance + "</b>";
						AccountLedger.table.focus();
						if (callback) {
							callback();
						}
					} else {
						DataForm.showError(response.message);
						_this.fromTo.innerHTML="";
					}

				}).catch(function(e) {
					console.log(e);
					_this.fromTo.innerHTML="";
				});


			this.LOCKED = false; //This will be handeled in near future when more than one request can be sent to the server paralley.
			this.sendJSON("../functions.php?action=getaccounttrend&id=" + party.id, {})
				.then(function(response) {

					if (response.status) {
						var len = response.data.length;
						var _data = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
						var _months = [];

						var cMonth = (new Date()).getMonth();

						for (var i = 0; i < len; i++) {
							var _row = response.data[i];
							_data[_row.mon - 1] = _row.total;
						}
						var __data = [];
						for (var i = 0; i < 12; i++) {
							cMonth++;
							if (cMonth > 11)
								cMonth = 0;
							_months.push(_this.months[cMonth]);
							__data.push(_data[cMonth]);
						}

						_this.chart.data.datasets[0].data = __data;
						_this.chart.data.labels = _months;
						_this.chart.update();

					} else
						DataForm.showError(response.message);
				}).catch(function(e) {
					console.log(e)
				})

		}
	}

	AccountLedger.init = function() {
		var _this=this;
		this.tabRef = SideBar.accountLedger;
		this.print.onclick = function(e) {
			if (AccountLedger.partyName.selectedAutocompleteData)
				showAccountLedgerPrintPage(this.printData);
		};

		this.partyName._onselect = function(p) {
			 if(p)
			 this.party=p;
			 else 
			 p=this.party;
			AccountLedger.showLedgerOf(p);

		};
		this.fromDate._onselect = this.toDate._onselect =function() {
			 _this.partyName._onselect();
		};

		
		AccountLedger.table = new Tabulator("#AccountLedgerContainer", {
			layout: "fitColumns", //fit columns to width of table
			paginationSize: 14, //allow 7 rows per page of data
			height: 480,
			placeholder: "No Data!..",
			columnDefaults: {
				headerSort: false,
			},
			selectable: 1,
			//  keybindings:false, //disable all key bindings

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
					title: "type",
					field: "type",
					hozAlign: "left"
				},
				{
					title: "Vch No.",
					field: "vchrNo"
				},
				{
					title: "Particulars",
					field: "particulars"
				},
				{
					title: "Narration",
					field: "narration"
				},
				{
					title: "Debit",
					field: "debit",
					bottomCalc: "sum",
					bottomCalcParams: {
						precision: 2
					}
				}, // #ffebeb
				{
					title: "Credit",
					field: "credit",
					bottomCalc: "sum",
					bottomCalcParams: {
						precision: 2
					}
				},
				{
					title: "Balance",
					field: "balance"
				}


			]

		});

		//  AccountLedger.table.element._table= AccountLedger.table;


		AccountLedger.table.setRowSelectListener(function(row) {
			var rowData = row.getData();
			var type = rowData.type.toLowerCase();
			if (type == "sale")
				showSalesForm(rowData.vchrNo);
			else if (type == "purc")
				showPurchaseForm(rowData.vchrNo);
			else if (type == "rcpt")
				showReceiptForm(rowData.vchrNo);
			else if (type == "pymt")
				showPaymentForm(rowData.vchrNo);
			else if (type == "op.bal") { // account
				showAccount(AccountLedger.partyName.selectedAutocompleteData.id);
			}



		});


		this.months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

		this.chart = new Chart(this.AccountsTrendCanvas, {
			type: 'line',
			data: {
				labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
				datasets: [{
					label: 'Revenue ',
					data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
					fill: false,
					borderColor: 'blue',
					borderWidth: 1
				}]
			},
			options: {
				responsive: true,
				maintainAspectRatio: false,
				scales: {
					y: {
						beginAtZero: true
					}
				}
			}
		});
	};
</script>