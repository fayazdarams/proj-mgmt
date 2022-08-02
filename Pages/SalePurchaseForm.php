<?php
//if (!isset($include_all))
//	exit();
?>
<div id="%FormName%" style="min-height:100%;  min-width:100%; " class="container shadow card px-4 pb-2 pt-1 m-0"> 

	<div class="row-12 p-0 m-0" style="">

		<fieldset class=" px-2 pb-2" style="display:inline-block; ">
			<legend class="ml-1 mb-0 p-0  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> <b class=" text-center  text-primary" data-id="title">ADD Sales Voucher </b> </legend>

			<div class="input-group input-group-sm mb-0">
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
				</div>
				<div style="display:inline-block; width:250px; position:relative;">
					<input data-first-focus=" " data-focus=" " data-id="account" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getaccountlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="Party Name">
				</div>
				<div class="input-group-append" data-id="transferOption">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu">
						<a class="dropdown-item" data-toggle="modal" data-target="#tranferBill" href="#"><i class="fa fa-exchange-alt fa-fw"></i> Transfer</a>
					</div>

				</div>
				<div class="input-group-prepend ml-3">
					<div class="balance-banner" data-id="balanceBanner" style=""></div>
				</div>


				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-receipt fa-fw"></i></span>
				</div>
				<div class="">
					<input disabled="true" data-id="invoice" data-field="_2" type="text" class="form-control form-control-sm" style="max-width:160px">
				</div>

				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-calendar-alt fa-fw"></i></span>
				</div>
				<div class="">
					<input disabled="true" data-id="dateTime" data-field="_4" type="datetime" class="form-control form-control-sm" value="" style="max-width:160px">
				</div>

			</div>

		</fieldset>

	</div>


	<!-- TABLE -->
	<div class="row">
		<div data-id="tableContainerParent" class="col-8 mt-0">
			<div data-id="tableContainer" data-focus-name="table" data-focus=" " class="mx-0 mt-1" style="height:450px; overflow-y:hide;"></div>
		    <div data-id="partyExtraDetails" style="display: flex; flex-direction: row; column-gap: 6px;  background-color: cadetblue;padding: 2px 4px;"> 

			  <input  data-focus=" " style="color:red;"  data-id="name" autocomplete="Nothing" type="text" class="form-control form-control-sm" placeholder="Full Name">
			  <input  data-focus=" " style="color:red; max-width:200px;"  data-id="contactNumber" type="text" class="form-control form-control-sm" placeholder="Contact No.">
			  <input  data-focus=" " style="color:red; max-width:220px;"  data-id="aadharNumber" type="text" class="form-control form-control-sm" placeholder="Aadhar No.">
			
			</div>
		</div>
		<div class="col-4" style="">
			<div data-id="sundryTableContainer" class=" mt-1" style=""></div>
			<div data-id="infoTableContainer" class="mt-1" style=""></div>


			<div class="text-center m-0">

				<button data-id="_save" type="button" class="btn btn-success">Save</button>
				<button data-id="refund" type="button" class="btn btn-success" style="display: none;">Refund</button>
				<button data-id="bank" type="button" class="btn btn-success" style="display: none;">Bank</button>
				<button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
				<button data-id="delete_" type="button" class="btn btn-danger">Delete</button>

			</div>

		</div>

	</div>


	<div class="modal fade mt-4" id="tranferBill" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header text-center">
					<h2 class="modal-title font-weight-bold">Transfer Bill</h2>
				</div>
				<div class="modal-body mx-10">
					<div class="md-form mb-10">

						<div class="input-group input-group mt-10 d-flex justify-content-center">
							<div class="input-group-prepend">
								<span class="input-group-text"><i class="fa fa-user fa-fw"></i></span>
							</div>
							<div style="display:inline-block; width:300px; position:relative;">
								<input data-focus=" " data-id="transferAccount" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getaccountlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Party Name">
							</div>
						</div>


					</div>

				</div>
				<div class="modal-footer d-flex justify-content-center">
					<button onclick="%FormName%.transferSale(%FormName%.transferAccount.selectedAutocompleteData)" class="btn btn-info">OK <i class="fa fa-paper-plane-o ml-1"></i></button>
					<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</div>
		</div>
	</div>
</div>


<style>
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
</style>

<script>
	var %FormName% = new DataForm("%FormName%");

	%FormName%.onSInstanceState = function() {
		this.vs = this.table.getVerticalScroll();
	}

	%FormName%.onRestoreInstanceState = function() {
		//this.table.redraw(true);
		this.table.setVerticalScroll(Number(this.vs));
		//this.sundryTable.redraw(true);
	}
	%FormName%.onN = function(buttonText) {
	//	if(!%IsSaleForm%)  
	//	    return;
		var partyData = this.account.selectedAutocompleteData;
		if (!partyData)
			return;
		var vno = this.invoice.value;
		var isNewSale = this.isNew();
		var iscreditNote = false;
		var isrefund = false;
		var ispaid = false;

		if (buttonText) {
			iscreditNote = (buttonText == "creditnote");
			isrefund = (buttonText == "refund");
			ispaid = (buttonText == "cash") || (buttonText == "bank");
		}

		this.sendJSON("../functions.php?action=%GetCase%&id=" + vno, {})
			.then(function(response) {
				if (response.status) {
					var party=response.party[0];
					var prevDetails = {
						"isCash": partyData.name.toLowerCase() == "cash",
						"newSale": isNewSale,
						"credit": Number(party.credit) + Number(party.openingBalanceCr),
						"debit": Number(party.debit) + Number(party.openingBalanceDr),
						"lastPayment": Number(party.lastPayment)
					};
					prevDetails.netBalance = Math.abs(prevDetails.debit - prevDetails.credit);
					prevDetails.netBalanceSign = prevDetails.netBalance == 0 ? "" : prevDetails.debit > prevDetails.credit ? " Dr" : " Cr";
					response.prevDetails = prevDetails;
					var printInfo = {
						"header":  OPTIONS.billHeader,
						"specialMessage": OPTIONS.specialMessage,
						"statusText": ""
					};
					if (iscreditNote)
						printInfo.header = "CREDITNOTE";
					else if (isrefund)
						printInfo.statusText = "Refunded";
					else if (ispaid)
						printInfo.statusText = "Paid";

					response.printInfo = printInfo;
					showSalePurchasePrintPage(response,%IsSaleForm%);
				} else {
					DataForm.showError(response.message);
					eventStack.restoreState(false);
				}
			}).catch(function(e) {
				console.log(e);
			});
	};



	%FormName%.onF = function() {
		if (this.transferOption._isVisible())
			$("#tranferBill").modal({
 		   backdrop: 'static',
 		   keyboard: false
		});
	};

	%FormName%.onL = function() {
		var partyData = this.account.selectedAutocompleteData;
		showAccountLedger(partyData);
	}

	%FormName%.onX = function() {
		this._save.onclick(null, null);
	};

	%FormName%.onCancel = function() {
	  var _this=this;
		if (this.hasChanges()) {
			//&& confirm("Save Changes?")
			ConfirmForm.show("Save Changes","Do you want to save Changes?",(BUTTON)=>{
				if(BUTTON==ConfirmForm.BUTTON_YES){
					_this._save.onclick(null, function() {
					//eventStack.restoreState(false);
					});
				}
				else if(BUTTON==ConfirmForm.BUTTON_NO)
				eventStack.restoreState(false);  
			});
			return false;

		} else{
			return true;
		}
			
	};

	%FormName%.hasChanges = function() {
		var res = false;
		//%FormName%.newTableData = this.table.getData();
		this.newTableData =Object.clone(this.table.getData());
		this.newSundryTableData = Object.clone(this.sundryTable.getData());
		this.prepareforcomparison();
			
		var ret1 = Object.arrayEquals(this.newTableData, this.prevTableData);
		var ret2 = Object.arrayEquals(this.newSundryTableData, this.prevSundryTableData);
		//console.log("ret1 ",this.newTableData)
		//console.log("Ret2 ", this.prevTableData);
		if ( (!ret1) || (!ret2)  || ( Object.keys(this.salesDetailsDeleted).length > 0 ) || 
		(Object.keys(this.salesSundryDeleted).length > 0) )
			return true;
		else
			return false;
		if (this.DELETED) //DAR What to do with this
			return res;
	}

	%FormName%.isNew = function() {
		return this.transferOption._isHidden();
	}
	
	%FormName%.new = function() {
		let _this=this;
		
		this.focus();
		this.showProgress();
		this.clearForm();
		this.showShortcutBanner(this.NEW_BANNER_OBJECT, "%ExcludeShortcut%");
		this.invoice.value="";
		this.transferOption._hide();
		this.balanceBanner._hide();
		this.nameEditorParams.values = [];
		this.account.selectedAutocompleteData=null;
		this._save.innerHTML = "save";
		this.title.innerHTML = "%NewFormTitle%";
		this.delete_._hide();
		this.refund._hide();
		this.bank._hide();
		this.account._enable();

		this._save.onclick = function(e, callback) {
			var buttonText = this.innerHTML.toLowerCase();
			var netAmount = Number(_this.getNetAmount());
			var isCash = buttonText == "cash";
			if (isCash && OPTIONS.showCurrencyNotes == 1) {
				if (netAmount > 0) {
					CurrencyForm.setOnSubmit(function(netAmount, paidAmount) {
						if (paidAmount >= netAmount)
							_this.saveSale(callback, buttonText);
					});
					CurrencyForm.show(netAmount);
				} else
					_this.saveSale(callback, buttonText); //This will show error Empty Table
			} else
				_this.saveSale(callback, buttonText);
			//_this=undefined;	
		  };
		this.refund.onclick = function() {
			_this.saveSale(null, this.innerHTML.toLowerCase());
		};
		this.bank.onclick = function() {
			_this.saveSale(null, this.innerHTML.toLowerCase());
		};
		setTimeout(() => {
			_this.fillDummyData();
			_this.saveState();
			_this.hideProgress();
		}, 5);
		
    
	}
    %FormName%.saveState=function(){
		this.prevTableData =Object.clone(this.table.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));
		this.prevSundryTableData = Object.clone(this.sundryTable.getData()); // JSON.parse(JSON.stringify(%FormName%.sundr
	}
	%FormName%.clearForm = function() {
	//	%FormName%.balanceBanner._hide();
		this.DELETED = false;
		this.account.selectedAutocompleteData = null;
		this.account.value = "";
		this.nameEditorParams.values = [];
	//	this.fillDummyData();
		this.salesDetailsDeleted = {};
		this.salesSundryDeleted = {};
		this.table.setData([]);
		this.sundryTable.setData([]);
		this.infoTable.setData([]);
		this.deletedImeis=[];
		this.imeiMaster =new IMEIMaster();
		this.name.value="";
		this.contactNumber.value="";
		this.aadharNumber.value="";
		this.partyExtraDetails._invisible();
	};

	%FormName%.fillDummyData = function() {
		var rows = [];
		for (var i = 1; i < 101; i++)
			rows.push({
				serialNumber: "",
				type: "",
				name: "",
				quantity: 0,
				unit: 1,
				orgPrice: 0,
				overridenPrice: 0,
				amount: 0,
				ac: "",
				id: "",
				filled: false
			});
		
		var sundryRows = [];
		for (var i = 1; i < 17; i++)
			sundryRows.push({
				serialNumber: "",
				type: "",
				percent: "",
				amount: "",
				ac: "",
				id: "",
				filled: false
			});
		
		var infoRows = [];
        var infoRowsDescription=["Sale amt","Discount","Tot. amt","Tax. amt","Grd. tot","Ret. amt","Net. amt"];
        infoRowsDescription.forEach(function(d){
            infoRows.push({
			description: d,
			oldAmount: "",
			newAmount: "",
			variation: ""
		   });
        });
		this.table.setData(rows); // printElapsedTime("Elsapsed time 1");
		this.sundryTable.setData(sundryRows); // printElapsedTime("Elsapsed time 2");
       	this.infoTable.setData(infoRows); // printElapsedTime("Elsapsed time 3");
		 
		 }

	%FormName%.NEW_BANNER_OBJECT= {
			"Alt+X": "Save",
		//	"right Click": (%IsSaleForm%?"Toggle Sale/Return":"Toggle Purchase/Return"),
			"Alt+L": "Account Legder"
			
		}
	%FormName%.EDIT_BANNER_OBJECT= {
			"Alt+X": "Update",
		//	"Right Click": (%IsSaleForm%?"Toggle Sale/Return":"Toggle Purchase/Return"),
			"Alt+N": "Print",
			"Alt+F": "Transfer",
			"Alt+L": "Account Legder"
			};

	%FormName%.edit = function(obj) {
		//var toggleText=%IsSaleForm%?"Toggle Sale/Return":"Toggle Purchase/Return"; 
		
		this.showProgress();
		let _this=this;
		this.clear();
		this.clearForm();
		this.showShortcutBanner(this.EDIT_BANNER_OBJECT,"%ExcludeShortcut%");

		if (!(obj instanceof Object)) {
			this.sendJSON("../functions.php?action=%GetCase%&id=" + obj, {})
				.then(function(response) {
					if (response.status)
					_this.edit(response);
					else {
						DataForm.showError(response.message);
						eventStack.restoreState(false);
					}
					//_this=undefined;
				}).catch(function(e) {
					console.log(e);
				});
			return;
		}
		
		
		this.transferOption._show();
		this.balanceBanner._hide();
		this.refund._hide();
		this.bank._hide();
		this._save.innerHTML = "Update";
		this.title.innerHTML = "%EditFormTitle%";
		this.delete_.style.display = "inline-block"; 
		this._save.onclick = function(e, callback) {
			var buttonText = this.innerHTML.toLowerCase();
			var netAmount = Number( _this.getNetAmount());
			var isCash = buttonText == "cash";
			if (isCash && OPTIONS.showCurrencyNotes == 1) {
				if (netAmount > 0) {
					CurrencyForm.setOnSubmit(function(netAmount, paidAmount) {
						if (paidAmount >= netAmount)
						_this.update(callback, buttonText);
					});
					CurrencyForm.show(netAmount);
				} else
				_this.update(callback, buttonText); //This will show error No Changes
			} else
			_this.update(callback, buttonText);
			//_this=undefined;
		};

		this.refund.onclick = function() {
			_this.update(null, this.innerHTML.toLowerCase());
		};
		this.bank.onclick = function() {
			_this.update(null, this.innerHTML.toLowerCase());
		};
		this.nameEditorParams.values = [];
		this.account._disable();
		this.dateTime._disable();
	
		var party, sale, salesDetail, salesSundry;
		party = obj.party[0];
		sale = obj.master[0];
		_this.imeiMaster =  obj.imeiMaster[0]? IMEIMaster.fromObject(obj.imeiMaster[0]): new IMEIMaster(); 
		_this.fillIMEIMaster();
		salesDetail = obj.detail;
		salesSundry = obj.sundry;
		this.account.selectedAutocompleteData = party;
		this.account.value = party.name;
		this.invoice.value = sale.id;
		this.dateTime.value = sale.dateTimestamp;
		salesDetail.forEach(function(e) {
			e.filled = true;
			e.ac = "";
			e.type = parseInt(e.type);
			if (e.type == 2) //This is a return item
				e.amount = -e.amount;
			 if(Array.isArray(e.IMEIs)){
				 e.IMEIs= IMEI.fromArray(e.IMEIs);
			 }	
		});
		salesSundry.forEach(function(e) {
			e.filled = true;
			e.ac = "";
			e.type = parseInt(e.type);
			e.percent = (e.percent == null ? "" : e.percent);
		});
		for (var i = salesDetail.length; i < 100; i++)
			salesDetail.push({
				transactionId: sale.id,
				serialNumber: "",
				type: "",
				name: "",
				quantity: 0,
				unit: 1,
				orgPrice: 0,
				overridenPrice: 0,
				amount: 0,
				ac: "",
				id: "",
				filled: false
			});
		for (var i = salesSundry.length; i < 16; i++)
			salesSundry.push({
				transactionId: sale.id,
				serialNumber: "",
				type: "",
				percent: "",
				amount: "",
				ac: "",
				id: "",
				filled: false
			});
			
		
	
		var _totAmt=Math.round((sale.amount - sale.discount) * 100) / 100;
        var _grdAmt= Math.round((_totAmt + Number(sale.taxAmount)) * 100) / 100;
		var _netAmt=Math.round(_grdAmt - sale.retAmount);
	var data=[
		{description:"Sale amt",newAmount:sale.amount,oldAmount:sale.amount,variation: ""},
		{description:"Discount",newAmount:sale.discount,oldAmount:sale.discount,variation: ""},
		{description:"Tot. amt",newAmount:_totAmt,oldAmount:_totAmt,variation: ""},
		{description:"Tax. amt",newAmount:sale.taxAmount,oldAmount:sale.taxAmount,variation: ""},
		{description:"Grd. tot",newAmount:_grdAmt,oldAmount:_grdAmt,variation: ""},
		{description:"Ret. amt",newAmount:-sale.retAmount,oldAmount:-sale.retAmount,variation: ""},
		{description:"Net. amt",newAmount:_netAmt,oldAmount:_netAmt,variation: ""}];
   

	
	/*
	printElapsedTime("El time");
		var data = this.infoTable.getData();
		data[0].oldAmount = data[0].newAmount = sale.amount; //Sale amt
		data[1].oldAmount = data[1].newAmount = sale.discount; //Discount
		data[2].oldAmount = data[2].newAmount = Math.round((sale.amount - sale.discount) * 100) / 100; //Tot. Amt.
		data[3].oldAmount = data[3].newAmount = sale.taxAmount;
		data[4].oldAmount = data[4].newAmount = Math.round((data[2].newAmount + Number(data[3].newAmount)) * 100) / 100; //Grd.tot
		data[5].oldAmount = data[5].newAmount = -sale.retAmount; //Ret.amt
		data[6].oldAmount = data[6].newAmount = Math.round(data[4].newAmount + data[5].newAmount)
*/
		
		
		//this.newTableData = Object.clone(this.table.getData()); //JSON.parse(JSON.stringify(%FormName%.table.getData()));
		//this.prevTableData =Object.clone(this.table.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));
		//this.newSundryTableData = Object.clone(this.sundryTable.getData()); //JSON.parse(JSON.stringify(%FormName%.sundryTable.getData()));
		//this.prevSundryTableData = Object.clone(this.sundryTable.getData()); // JSON.parse(JSON.stringify(%FormName%.sundryTable.getData()));
		this.delete_.onclick = function() {
			_this.delete(sale.id);
		}
		setTimeout(() => {
		_this.table.setData(salesDetail);
		_this.sundryTable.setData(salesSundry);
		_this.infoTable.setData(data);
		_this.hideProgress();
		_this.table.focusOnCell(0,2);
		_this.saveState();	
		}, 5);
		
		
	}

	%FormName%.init = function() {
		
		this.tabRef = %TabRef%; //SideBar.sales;
	//	%FormName%.balanceBanner._hide();
		var _this=this;
			if(%IsSaleForm%){

			}else{
			//	delete this.onP;
			}
		this.account._onselect = function(e) {
			if (!e)
				return; /// May return null 

			_this.balanceBanner.innerHTML =  _this.getBalance(e);
			_this.balanceBanner._show();
			var data = _this.infoTable.getData();
			_this.resetbuttons(data[6].newAmount);
			_this.resolveExtraDetailsVisibility();
			_this.sendJSON("../functions.php?action=%NewDetailsCase%", {})
			.then(function(response) {
				if (response.status) {
					_this.invoice.value = response.vchrNo;
					_this.dateTime.value = response.date;
				} else
				DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
			});
			}

		this.cancel.onclick = function() {
			if (eventStack.restoreState())
				_this.clearForm();
		   };

		var validate = function(cell, value) {
			var field = cell.getField();
			var rowData= cell.getRow().getData();
			var IS_FILLED= rowData.filled;
			if (field == "percent") {
				if (IS_FILLED) {
					if (value === "")
						return true;
					else if (Number(value) < 0.01 || Number(value) > 100) {
						DataForm.showError("Percent should be between 0.01 and 100");
						return false;
					}
				}
			}
			if ((field == "amount") || (field == "overridenPrice")) {
				if (IS_FILLED && value < 0.01) {
					str = field + " can't be zero or negative";
					DataForm.showError(str);
					return false;
				}

			}

			if (field == "quantity") {
				if (IS_FILLED && Number(value) < 1) {
					str = field + " can't be zero or negative";
					DataForm.showError(str);
					return false;
				}
				if (rowData.type == 1) {
					if (Number(OPTIONS.stockAlerts)) {
						var name = rowData.name;
						var items = %FormName%.table.getColumnDefinitions()[1].editorParams.values;
						items.forEach(function(k) {
							if (k.name == name) {
								if (k.minStockLevel) {
									totalQuantity = 0;
									diffValue = value - cell.getValue(); // (New value - Old value)
									var data = %FormName%.getFilledSalesTableData();
									data.forEach(function(row) {
										if (row.name == name) {
											if (row.type == 1)
												totalQuantity = totalQuantity + Number(row.quantity);
											else
												totalQuantity = totalQuantity - Number(row.quantity);
										}

									});
									totalQuantity = totalQuantity + diffValue;
									if (k.stockBalance <= (totalQuantity + Number(k.minStockLevel)))
									DataForm.showWarning("Item is running out of stock. Threshhold =" + k.minStockLevel + " Remaining stock=" + (k.stockBalance - totalQuantity));
								}
							}
						})
					}
				}
			}

			return true;
		}

		var clearNotFilledFormatter = function(cell, formatterParams, onRendered) {
			var rowData = cell.getRow().getData();
			if (rowData.filled)
				return cell.getValue();
			else
				return "";
		};
		var myEvent = function(e) {
			alert();
		}
		var nameEditorParams;
		nameEditorParams = {
			showListOnEmpty: true,
			freetext: false,
			allowEmpty: true,
			searchFunc: function(term, values) {
				var _this = this;
				var matches = [];
				values
					.forEach(function(o) {
						if (o.name.toLowerCase().indexOf(term.toLowerCase()) >= 0) { /// FIX
							o.value = o.name;
							o.label = o.name;
							matches.push(o);
						}
					});
                   // console.log("values",values);
				if (%FormName%.prevTerm != term || values.length==0) {
					%FormName%.prevTerm = term;
					DataForm.searchRequest("../functions.php?action=getitemlistname&key=" + term)
						.then(function(response) {
							var obj = JSON.parse(response);
							//if (obj.status) 
								if (obj.values.length > 0) {
									obj.values.forEach(function(r) {
										r.value = r.name;
										r.label = r.name;
									});
									_this.refreshList(obj.values);
								}
							

						}).catch(function(errorCode) {});
				}
				return matches;
			},
			searchingPlaceholder: "Filtering ...",
			values: [],
			highlightFirst: true
		};

		var isPriceOverrideAllowed = function(cell) {
			return (OPTIONS.overridePrice == 1 )
		}

		%FormName%.nameEditorParams = nameEditorParams;
		var bl = function() {};
		this.table = new Tabulator(this.tableContainer, {
			layout: "fitColumns",
			//headerSort: false,
			columnDefaults:{
				headerSort: false,
   			 },
			rowContextMenu: function(row, e) {
				var menu = [];
				 if(!row._row.getData)  
				     return;
				var rowData = row.getData();
				//console.log(row.getCells());
				if(rowData.productType!=0 && rowData.quantity!=0){
					var cell=null;
				//	if(row.getCells)
				//	   cell=row.getCells()[2];   
					menu.push({
								label: "IMEI",
								action: function(e, column) {
									%FormName%.showIMEIDialogIfNeeded(rowData,cell);

								}
							})
				}
				if (!rowData.serialNumber) {
					if (rowData.filled) {

						if (rowData.type == 1) {
							menu.push({
								label: "Return",
								action: function(e, column) {
									rowData.type = 2;
									row.update({
										type: rowData.type,
										name: rowData.name,
										amount: -rowData.amount
									});
									row.reformat();
									%FormName%.updateAll();

								}
							})
						} else if (rowData.type == 2) {
							menu.push({
								label: %IsSaleForm% ==true ?"Sale":"Purchase",
								action: function(e, column) {
									rowData.type = 1;
									row.update({
										type: rowData.type,
										name: rowData.name,
										amount: -rowData.amount
									});
									row.reformat();
									%FormName%.updateAll();
								}
							})
						}

					}
				}
				return menu;
			},
			rowFormatter: function(row) {
				   if(! (row._row.data))
				      return;
				
				var rowData = row.getData();
				var element=row.getElement();

				if (rowData.type == 1){
					element.style.color = "black";
					element.classList.remove("strike");
					}
				if (rowData.type == 2){
					element.style.color = "#A6A6EF";
					element.classList.add("strike");
				   // element.style.textDecoration="line-through";
					}  
			},
			columns: [{
					title: "#",
					field: "serialNumber",
					width: 10,
					formatter: "rownum"
				},
				{
					title: "Product Name",
					field: "name",
					editor: "autocomplete",
					
					cellEdited: function(cell) {
						
						%FormName%.autoFillSalesRow(cell);
						//Editors.paintRow(cell.getRow(), cell);
					   // cell.navigate(cell,1);  // right
					   cell.navigate(cell,1);	
					   %FormName%.updateAll();
						
					},
					cellEditCancelled: function(cell) {
						//console.log("name cancelled");
						//if (cell.getRow().getData().filled && cell.getValue() && cell.getValue().length > 0)
						//	 cell.navigate(cell,1); 
					},
					cellEnterKeyFired:function(cell){
						if (cell.getRow().getData().filled && cell.getValue() && cell.getValue().length > 0)
							 cell.navigate(cell,1); 
					},
				
					editorParams: nameEditorParams,
				},
				{
					title: "Qty.",
					field: "quantity",
					width: 60,
					bottomCalc: "sum",
					hozAlign: "right",
					editor: "number",   //Editors.input,
					formatter: clearNotFilledFormatter,
					editorParams: {
						min:1
					},
					validator: [{
						type: validate
					}],
					cellEdited: function(cell) {
						
						var rowData = cell.getRow().getData();
						rowData.amount = rowData.overridenPrice * rowData.quantity;
						if (rowData.type == 2)
							rowData.amount = -rowData.amount;

						if (!rowData.filled)
							cell.getRow().update({
								quantity: 0
							});
						else
							cell.getRow().update({
								amount: rowData.amount
							});
						//Editors.paintRow(cell.getRow(), cell);						
						%FormName%.updateAll();

						//var selectedItem=this.getColumnDefinitions()[1].editorParams.selectedItem;
					 //	console.log(selectedItem);
					   %FormName%.showIMEIDialogIfNeeded(rowData,cell);
					  
					},
					cellEditCancelled: function(cell){
						cell.validate();
						var rowData = cell.getRow().getData();
						if(rowData.filled && !cell.isValid() && cell.getElement){
							cell.getElement().focus();
						}
						
					},
					cellEnterKeyFired:function(cell){
						cell.navigate(cell,1);
						
						
					}
				},
				{
					title: "Price(Rs)",
					field: "overridenPrice",
					width: 90,
					hozAlign: "right",
					editor: "number", //Editors.input,
					editorParams: {
						min: 1
					},
					editable:isPriceOverrideAllowed,
					formatter: clearNotFilledFormatter,
					validator: [{
						type: validate
					}],
					cellEdited: function(cell) {
						var rowData = cell.getRow().getData();
						if (!rowData.filled)
							return "";
						//rowData.overridenPrice= Math.floor(cell.getValue() * 100) /100; //Ignore Off all decimal digits beyond 2nd decimal digit.
						rowData.overridenPrice = Math.round(cell.getValue() * 100) / 100; //Round to two decimal digits
						rowData.amount = rowData.overridenPrice * rowData.quantity;
						if (rowData.type == 2)
							rowData.amount = -(rowData.amount);

						cell.getRow().update({
							overridenPrice: rowData.overridenPrice,
							amount: rowData.amount
						});
					//	Editors.paintRow(cell.getRow(), cell);
						
						//cell.navigate(cell,1);
						%FormName%.updateAll();
					},
					cellEnterKeyFired:function(cell){
						cell.navigate(cell,1);
					},
					
				},
				{
					title: "Amount(Rs)",
					field: "amount",
					width: 120,
					hozAlign: "right",
					formatter: clearNotFilledFormatter,
					bottomCalc: "sum",
					bottomCalcParams: {
						precision: 2
					}
				},
				{
					title: "",
					field: "ac",
					width: 40,
					formatter: function(cell, formatterParams, onRendered) {
						var rowData = cell.getRow().getData();
						var p = document.createElement("span");
						p.setAttribute("class", "text-danger");
						p.setAttribute("style", "width:100%;height:100%;");
						p.innerHTML = '<i class="fas fa-times-circle fa-fw"></i>';
						p.onclick = function(e) {
							%FormName%.addDeletedImei(rowData.IMEIs); 
							   
							if (%FormName%.getFilledSalesTableDataCount() <= 1 && rowData.serialNumber) {
								%FormName%.delete_.click();
								return;
							} /*else if (%FormName%.getFilledSalesTableDataCount() <= 1) {
								%FormName%.fillDummyData();
								return;
							}*/

							if (rowData.serialNumber) {
								%FormName%.salesDetailsDeleted[rowData.serialNumber] = rowData.serialNumber;
							}
							cell.getTable().deleteRow(cell.getRow());
							if (rowData.transactionId) //DAR why should we add a record with transactionId
								cell.getTable().addRow({
									transactionId: rowData.transactionId,
									serialNumber: "",
									type: "",
									name: "",
									quantity: 0,
									unit: 1,
									orgPrice: 0,
									overridenPrice: 0,
									amount: 0,
									ac: "",
									id: "",
									filled: false
								});
							else
								cell.getTable().addRow({
									serialNumber: "",
									type: "",
									name: "",
									quantity: 0,
									unit: 1,
									orgPrice: 0,
									overridenPrice: 0,
									amount: 0,
									ac: "",
									id: "",
									filled: false
								});
							%FormName%.updateAll();
						}
						if (rowData.filled)
							return p;
						else
							return "";
					}
				},
			]
		});
		/*
		this.table.redrawRow = function(cell) {
			var rowData = cell.getRow().getData();
			var table = cell.getTable();
			var cells = cell.getRow().getCells();
			var i = 0;
			var colNo = 0;
			var length = cells.length;
			for (i = 0; i < length; i++) {
				if (cells[i] === cell) {
					colNo = i;
					break;
				}
			}
			var rowNo = cell.getRow().getPosition();

			cell.getRow().reformat();
			table.getRowFromPosition(rowNo).getCells()[colNo].nav().next();
		};
		*/
		var editCheckType = function(cell) {

			if (!cell.getRow().getPosition()) //If it is the first row the cell is editable
			{
				var data = %FormName%.infoTable.getData();
				if (Number(data[0].newAmount) > 0) //If there is some sales amount
					return true;
			} else //If the Previous Record is filled (this also means sales amount will be > 0 )then only is the row editable
			{
				var data = cell.getRow().getPrevRow().getData();
				if (data.amount > 0)
					return true;
			}
			return false;
		}

		var editCheck = function(cell) {
			var data = cell.getRow().getData();
			return data.filled; // only allow other cells of the row to be  edited if account is filled
		}

		var sundryEditorParams = {
			showListOnEmpty: true,
			freetext: false,

			values: [{
					label: "Discount",
					value: 6
				},
				{
					label: "IGST",
					value: 7
				}

			]

		};

		this.sundryTable = new Tabulator(this.sundryTableContainer, {
			layout: "fitColumns",
			height: 180,
			paginationSize: 10,
			//headerSort: false,
			columnDefaults:{
				headerSort: false,
   			 },
			
			columns: [{
					title: "#",
					field: "serialNumber",
					formatter: "rownum",
					width: 10,
				//	headerSort: false
				},
				{
					title: "Bill Sundry",
					field: "type",
					width: 100,
					editor: "autocomplete",
					editable: editCheckType,
				
				cellEdited: function(cell) {
					var rowData = cell.getRow().getData();
						rowData.filled = true;
						cell.getRow().update({
							filled: true,
							percent: 1,
							amount: "",
							ac: Math.random()
						});
						
					  // var rowPosition = cell.getRow().getPosition(false);
						%FormName%.updateAll(cell.getRow());
						//this.focusOnCell(rowPosition,2);
						console.log("Edited")
					},
					cellEditCancelled: function(cell) {
						//console.log("name cancelled");
						//if (cell.getRow().getData().filled && cell.getValue() && cell.getValue().length > 0)
						//	 cell.navigate(cell,1); 
					},
					cellEnterKeyFired:function(cell){
						
						if (cell.getRow().getData().filled)
							 cell.navigate(cell,1); 
							
							
					},
				
					editorParams: sundryEditorParams,
					formatter: function(cell, r, p) {
						var rval = "";
						var options = cell.getColumn().getDefinition().editorParams.values;
						for (var i = 0; i < options.length; i++) {
							if (options[i].value == cell.getValue()) {
								rval = options[i].label;
								break;
							}

						}
						return rval;
					}

				},

				{
					title: "@",
					field: "percent",
					editor: "number",
					width: 45,
					editable: editCheck,
					validator: [{
						type: validate
					}],
					
					cellEdited: function(cell) {
						var rowData = cell.getRow().getData();
						var rowPosition = cell.getRow().getPosition(false);

						if (cell.getValue() == "") // If percent is made empty
						{
							/*if (!(rowData.amount == "")) // If amount is filled
								cell.getRow().update({
									amount: ""
								}); */
								rowData.amount = "";		
						} else
							rowData.percent = Math.round(cell.getValue() * 100) / 100;
						cell.getRow().update({
									amount: rowData.amount,
									percenr: rowData.percent
								});	

						if (this.CELL_ERROR=%FormName%.updateAll(cell.getRow())) //Error Occured
						{
							console.log("Error Occured");
						//	this.focusOnCell(rowPosition, 2);
						}
						else
						{
							console.log("All Good");
						//	this.focusOnCell(rowPosition, 3);  
						}

					},
					
					cellEnterKeyFired:function(cell){
						var val=Number(cell.getValue());
						if(this.CELL_ERROR || val < 0) 
							cell.getElement().focus();
						else
						 cell.navigate(cell,1);
					},
					editorParams: {
						min:0.01,
						max:99
					},					
					formatter: function(cell) {
						var rowData = cell.getRow().getData();
						if (rowData.filled && cell.getValue() > 0)
							return cell.getValue() + "%";
						else
							return "";
					}
				},

				{
					title: "Amount",
					field: "amount",
					hozAlign: "right",
					sorter: "string",
					editor: "number",
					editable: editCheck,
					validator: [{
						type: validate
					}],
					
					cellEdited: function(cell) {
						var rowData = cell.getRow().getData();
						var rowPosition = cell.getRow().getPosition(false);
						var amount = Number(%FormName%.getSalesAmountOfSalesTable());
						var totalDiscount = Number(%FormName%.getTotalDiscount());
						var rate = 0;
						rowData.amount = Math.round(cell.getValue() * 100) / 100;
						if (!(rowData.percent === "")) // If percent is filled , recalculate percent
						{
							rate = rowData.amount * 100 / (Number(amount));

							if (rowData.type == 7) //It is a tax record, Discount needs to be taken into consideration
								rate = rowData.amount * 100 / (amount - totalDiscount);

							rate = Math.round(rate * 100) / 100;
							cell.getRow().update({
								amount: rowData.amount,
								percent: rate
							});

						}
						

						if (this.CELL_ERROR=%FormName%.updateAll(cell.getRow())){ //Error Occured
						   console.log("Err occured in updateAll fun");
							//this.focusOnCell(rowPosition, 3);
							}
						else{
							//this.focusOnCell(rowPosition + 1, 1);
						}
						
						
					},
					
					cellEnterKeyFired:function(cell){
						if(this.CELL_ERROR || !cell.isValid())
							cell.getElement().focus();
						else
						 cell.navigate(cell,1);
					},
					editorParams: {
						min:0
					},	
					formatter: function(cell) {
						if (cell.getRow().getData().filled)
							return cell.getValue();
						else
							return "";
					}
				},

				{
					title: "",
					field: "ac",
					width: 40,
					formatter: function(cell, formatterParams, onRendered) {
						var rowData = cell.getRow().getData();
						var p = document.createElement("span");
						p.setAttribute("class", "text-danger");
						p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
						p.onclick = function(e) {

							if (rowData.serialNumber) {
								%FormName%.salesSundryDeleted[rowData.serialNumber] = rowData.serialNumber;

							}
							cell.getTable().deleteRow(cell.getRow());
							if (rowData.transactionId) //DAR why should we add a record with transactionId
								cell.getTable().addRow({
									transactionId: rowData.transactionId,
									serialNumber: "",
									type: "",
									percent: "",
									amount: "",
									ac: "",
									id: "",
									filled: false
								});
							else
								cell.getTable().addRow({
									serialNumber: "",
									type: "",
									percent: "",
									amount: "",
									ac: "",
									id: "",
									filled: false
								});
							%FormName%.updateAll();
						}
						if (rowData.filled)
							return p;
						else
							return "";
					}
				},
			]

		});

		this.infoTable = new Tabulator(this.infoTableContainer, {
			layout: "fitColumns",
           // layout: "fitData",
			//paginationSize: 10,
		//	headerSort: false,   // Deprecated in 4.9
			columnDefaults:{//// 5.0
				headerSort: false,
   			 },
			height: 240,
            //height:"auto",
			
			columns: [{
					title: "Desc",
					field: "description"
				},

				{
					title: "New",
					field: "newAmount",
					//width: 95,
					hozAlign: "right",
				 /*	formatter: function(cell, formatterParams, onRendered) {
						cell.getElement().style.fontWeight = "bold";
						return NumberFormat(cell.getValue());
					} */
				},

				{
					title: "Old",
					field: "oldAmount",
				//	width: 95,
					hozAlign: "right",
				 /*	formatter: function(cell, formatterParams, onRendered) {
						//cell.getElement().style.fontWeight = "bold";
						if (cell.getValue() === "")
							return "";
						else
							return NumberFormat(cell.getValue());

					} */
				},

				{
					title: "Variation",
					field: "variation",
					//width: 95,
					hozAlign: "right",
				/*	formatter: function(cell, formatterParams, onRendered) {

					//	cell.getElement().style.fontStyle = "italic";
						if (cell.getValue() === "")
							return "";
						else
							return NumberFormat(cell.getValue());
					} */

				}
			]

		});

		
		
		

	
	
	}; // End of init function 

    %FormName%.addDeletedImei = function(imeis){
		var _this=this;
        if(! Array.isArray(this.deletedImeis))
		    this.deletedImeis=[];
		if(Array.isArray(imeis))
		     imeis.forEach((i)=>{
				// if(i.transactionId && i.transactionId.length>0)
				_this.deletedImeis.push(i);
			 });
		else if(typeof imeis == 'object')
		_this.deletedImeis.push(imeis); 	
	}

   %FormName%.showIMEIDialogIfNeeded = function(rowData,cell){
	   var _this=this;
		var productType = rowData.productType;
		  if(productType!=0){
			  var current_imeis=rowData.IMEIs? IMEI.fromArray(rowData.IMEIs) : [];
			   var config={
					'productType':productType,
					quantity: cell ? cell.getValue():rowData.quantity,
					IMEIs: current_imeis,
					filledIMEIs: _this.getAllIMEIs(current_imeis)
					};
			IMEIForm.show("IMEI",config,(button, imeis,imeisDeleted)=>{
				// console.log(imeis,imeisDeleted);
				 if(button==IMEIForm.BUTTON_YES){
					_this.addDeletedImei(imeisDeleted);	 
					rowData.IMEIs=imeis;
				 }
				 if(cell)
				 cell.navigate(cell,1);
				 ////////////////////////////
				 _this.resolveExtraDetailsVisibility();
				 /////////////////////////////
			
			});
		  }
   }
  %FormName%.fillIMEIMaster=function(){
    var _this=this;
	_this.name.value = _this.imeiMaster.name;
	_this.contactNumber.value = _this.imeiMaster.contactNumber;
	_this.aadharNumber.value = _this.imeiMaster.aadharNumber;
  }  

  %FormName%.resolveExtraDetailsVisibility=function(){
	  var _this=this;
	  if(this.isCashParty()){
			var newImeis= this.getNewIMEIs();
			var oldImeis= this.getAllIMEIs(newImeis); 
			if(oldImeis.length==0 && newImeis.length>0){
				if(_this.imeiMaster.hastransactionId()){
					_this.fillIMEIMaster();
				  }
				  else
				this.partyExtraDetails._visible(); 
			}
			 else 
			 this.partyExtraDetails._invisible(); 
		}
		else 
		this.partyExtraDetails._invisible(); 
  }

	%FormName%.getFilledSalesTableData = function() {
		var _data = [];
		var row;
		var currentData = this.table.getData();
		var rowsCount = currentData.length;

		for (var i = 0; i < rowsCount; i++)
			if (currentData[i].filled) {
				row = {};
				Object.assign(row, currentData[i]);

				row.transactionType = 1;
				_data.push(row);
			}
		return _data;
	}

	%FormName%.getFilledSalesTableDataCount = function() {
		var currentData = this.table.getData();
		var count = Number(0);
		currentData.forEach(function(row) {
			if (row.filled)
				count++;
		});
		return count;
	}

	%FormName%.getNewIMEIs =function(excluding){
       return this._getAllIMEIs(excluding,true);   // GEt only new imeis
	};
    
	%FormName%.getAllIMEIs= function(excluding){
		return this._getAllIMEIs(excluding,false);
	}

   %FormName%._getAllIMEIs= function(excluding, onlyNew){  // 
	var data = this.getFilledSalesTableData();
	var imeis=[];
	var exclude=false;
	var ex;
	var rowIMEIs;
	  if(! Array.isArray(excluding))
	        excluding=[];
		data.forEach(function(row) {
			  (row.IMEIs || []).forEach((imei)=>{
				  if(!(imei instanceof IMEI))
				     imei=IMEI.fromObject(imei);
					 exclude=false;
					for(var i=0;i<excluding.length;i++){
						ex=excluding[i];
						  if(imei.containsIMEI(ex.getIMEI1()) || imei.containsIMEI(ex.getIMEI2())){
							  exclude=true;
							  break;
						  }
					}
					if(!exclude){
						if(onlyNew){
							if(!(imei.id && imei.id.length>0) )
							imeis.push(imei);
						} 
						else 
						  imeis.push(imei);
					}
				   
			
			  });
		});
		return imeis;
   }

   %FormName%.isCashParty=function(){
		var partyData = this.account.selectedAutocompleteData;
		 if(!partyData)
		      return false;
		var partyName= partyData.name || partyData.printName || "";
	 		partyName= partyName.trim().toLowerCase();
		   return partyName=='cash';
   }

   %FormName%.isPartyEligibleForIMEIs=function(){
		   if(this.isCashParty()){
				 return this.name.value && this.name.value.length>1;
		   }
		   else 
		      return true;
   }

   /* 
   %FormName%.prepareIMEIs=function(){
	   var _this=this;
	var partyData = this.account.selectedAutocompleteData; 
	var newIMEIs=_this.getNewIMEIs();
      if(newIMEIs.length>0){
		  var partyName= partyData.name || partyData.printName;
		   partyName= partyName.trim().toLowerCase();
		   if(partyName=='cash'){
				 partyData={
					 name: _this.name.value,
					 mobile: _this.contactNumber.value,
					 aadhar: _this.aadharNumber.value
					 }
		      }
			   var name= (partyData.name || partyData.printName);
			   var contactNumber=partyData.mobile || partyData.whatsapp || "---";
			   var aadharNumber= partyData.aadhar || "---" ;
			   newIMEIs.forEach((imei)=>{
				   imei.name= name;
				   imei.contactNumber= contactNumber;
				   imei.aadharNumber= aadharNumber;
			   });
		
	  }
   }
  */
   %FormName%.resolveIMEIMaster=function(){
    var _this=this;
	var partyData = this.account.selectedAutocompleteData;     
	var partyName= partyData.name || partyData.printName;
	 if(_this.getNewIMEIs().length==0)
	      return true;
		   partyName= partyName.trim().toLowerCase();
		   if(partyName=='cash'){
			      
				 partyData={
					 name: _this.name.value,
					 mobile: _this.contactNumber.value,
					 aadhar: _this.aadharNumber.value
					 }
					 
			    if(!(partyData.name && partyData.name.length>0)){ 	
					DataForm.showWarning("Please enter details about Party");
					this.partyExtraDetails._visible();
					this.name.focus();
					return false;	 	
				}
				 	 
		    }
			   var name= (partyData.name || partyData.printName);
			   var contactNumber=partyData.mobile || partyData.whatsapp || "---";
			   var aadharNumber= partyData.aadhar || "---" ;
			   _this.imeiMaster.name=name;
			   _this.imeiMaster.contactNumber = contactNumber;
			   _this.imeiMaster.aadharNumber= aadharNumber;
		  return true;	   

   } 
  /*
   %FormName%.resolveIMEIs=function(){
	var newImeis= this.getNewIMEIs();
	//console.log("Not eg",newImeis);
		if(newImeis.length>0) {
		if(! this.isPartyEligibleForIMEIs()){
			var oldImeis= this.getAllIMEIs(newImeis);
			if(oldImeis.length==0){
				DataForm.showWarning("Please enter details about Party");
				this.partyExtraDetails._visible();
				this.name.focus();
				return false;
			} else {
				var imei= oldImeis[0];
				this.name.value= imei.name;
				this.contactNumber= imei.contactNumber;
				this.aadharNumber=imei.aadharNumber;	
			}
		}
		this.prepareIMEIs(); 

		}
		return true;
   }
 */
	%FormName%.saveSale = function(callback, buttonText) {
		var _this=this;
		this._save.focus();
		if (this.LOCKED)
			return;
			if(this.table.getInvalidCells().length>0)
				return;		
		var partyData = this.account.selectedAutocompleteData;
		var amount = Number(this.getSalesAmountOfSalesTable());
		var totalDiscount = Number(this.getTotalDiscount());
		if (!partyData) {
			DataForm.showError("Please specify Party Name");
			this.account.focus();
			return;
		}
				  

		if (totalDiscount > amount) {
			DataForm.showError("Weired Discount!! Please correct discounts and then save!");
			return;
		}

/////////////// IMEI  ////////////////
 //if(! this.resolveIMEIs()){
 //    return;
 //}
 if(! this.resolveIMEIMaster()){
     return;
 }
/////////////////////////////////////



		var data = this.infoTable.getData();
		var master = {
			id: _this.invoice.value,
			accountId: partyData.id,
			mode: 1,
			status: 1,
			dateTimestamp: "",
			amount: data[0].newAmount,
			discount: data[1].newAmount,
			taxAmount: data[3].newAmount,
			retAmount: Math.abs(data[5].newAmount)
		};
		var salesTableData = [];
		var sundryTableData = [];
		var data = _this.getFilledSalesTableData();
		data.forEach(function(row) {
			  (row.IMEIs || []).forEach((imei)=>{
				   
			  });
			var obj = {
				transactionId: master.id,      /// vchrNo
				serialNumber: "",
				type: row.type,
				itemId: row.itemId,
				promoId: 1,
				quantity: row.quantity,
				orgPrice: row.orgPrice,
				overridenPrice: row.overridenPrice,
				IMEIs: row.IMEIs

			};
			salesTableData.push(obj);
		});

		if (salesTableData.length == 0) {
			DataForm.showError("Empty Table!");
			return;
		}
		
		var data = _this.getFilledSundryTableData();
		data.forEach(function(row) {
			if (row.amount > 0) {
				var obj = {
					transactionId: master.id,
					serialNumber: "",
					type: row.type,
					percent: row.percent,
					amount: row.amount
				};
				sundryTableData.push(obj);
			}

		});
      
		var totalData = {
			"master": JSON.stringify(master),
			"details": JSON.stringify(salesTableData),
			"sundry": JSON.stringify(sundryTableData),
			"imeiMaster" : JSON.stringify(_this.imeiMaster),
		};
		
       //   console.log("Total data",totalData);
		_this.sendJSON("../functions.php?action=%SaveCase%", totalData)
			.then(function(response) {
				//console.log(response);
				if (response.status) {
					DataForm.showSuccess(response.message);
					//%FormName%.invoice.value = response.vno;
					_this.notifyTables();
					ConfirmForm.show("Print voucher","Do you want to print voucher?",(BUTTON)=>{
						if(%IsSaleForm%  && BUTTON==ConfirmForm.BUTTON_YES)
							_this.onN(buttonText);
							_this.new();
							if (callback)
								callback();  
						});	

				} else
				DataForm.showError(response.message);
			}).catch(function(e) {
				console.log(e);
			});
	}

	%FormName%.deleteUnwantedFields = function(arr) {
		var unWantedFields=this.unWantedFields;
		for (var i = 0; i < arr.length; i++) {
			unWantedFields.forEach(e=>{
				delete arr[i][e];
			});
			
			}
		}
	


	%FormName%.deleteDummyData = function(arr) {
		for (var i = 0; i < arr.length; i++) {
			if (!arr[i].filled) {
				arr.splice(i, 1); 
				i--;
			}
		}
	}


	%FormName%.deleteRows = function(arr,deletedRows) {
		Object.values(deletedRows).forEach(	val => 
		{	
				var index = arr.findIndex(function (e) {
					return e.serialNumber == val  ;
				});
				if (index != -1 )
						arr.splice(index, 1);
				
		});
	}



	%FormName%.fillRows = function(target,record,length) {
	for (var i = 0 ; i < length; i++)
		target.push(
		Object.clone(record) );
			
	}


	%FormName%.fillRowsInPrevTableData = function() {
	for (var i = this.prevTableData.length ; i < this.newTableData.length; i++)

		this.prevTableData.push({
			amount: "",
			filled: false,
			itemId: "",
			name: "",
			orgPrice: "",
			overridenPrice: "",
			quantity: "",
			serialNumber: "",
			transactionId: "",
			type: ""
			});
	}


	%FormName%.fillRowsInPrevSundryTableData = function() {
	for (var i = this.prevSundryTableData.length ;  i < this.newSundryTableData.length; i++)
		this.prevSundryTableData.push({
			amount: "",
			filled: false,
			id: "",
			percent: "",
			serialNumber: "",
			transactionId: "",
			type: "",
			});
		}



	%FormName%.prepareforcomparison = function() {	
		this.deleteDummyData(this.newTableData); //Delete all rows which are not filled
		this.deleteDummyData(this.prevTableData); //Delete all rows which are not filled
		this.deleteRows(this.prevTableData,this.salesDetailsDeleted); // Delete  Rows from previous copy which are deleted in the tabulator to make sure that correct and relevant records are comapred.		this.deleteUnwantedFields(this.newTableData); // Drop all unwanted fields
		this.fillRows(this.prevTableData,this.tableDataRecord,this.newTableData.length - this.prevTableData.length); // Fill PrevTableData to equalize the number of records with newTableData
		this.deleteUnwantedFields(this.newTableData);// Drop all unwanted fields
		this.deleteUnwantedFields(this.prevTableData);// Drop all unwanted fields
		
		
		this.deleteDummyData(this.newSundryTableData);//Delete all rows which are not filled
		this.deleteDummyData(this.prevSundryTableData);//Delete all rows which are not filled
		this.deleteRows(this.prevSundryTableData,this.salesSundryDeleted); // Delete  Rows from previous copy which are deleted in the tabulator to make sure that correct and relevant records are comapred.
		this.fillRows(this.prevSundryTableData,this.sundyTableDataRecord,this.newSundryTableData.length - this.prevSundryTableData.length); // Fill PrevTableData to equalize the number of records with newTableData
		this.deleteUnwantedFields(this.newSundryTableData);// Drop all unwanted fields
		this.deleteUnwantedFields(this.prevSundryTableData);// Drop all unwanted fields
	}


	%FormName%.unWantedFields=["promoId","printName","unit","unitName","name","ac"];



	%FormName%.tableDataRecord={
	amount: "",
			filled: false,
			itemId: "",
			name: "",
			orgPrice: "",
			overridenPrice: "",
			quantity: "",
			serialNumber: "",
			transactionId: "",
			type: "",
};

%FormName%.sundyTableDataRecord =
{
	amount: "",
	filled: false,
	id: "",
	percent: "",
	serialNumber: "",
	transactionId: "",
	type: ""

};


%FormName%.update = function(callback, buttonText) {
   var _this=this;
		if (_this.LOCKED)
			return;
		this._save.focus();
		var amount = Number(this.getSalesAmountOfSalesTable());
		var totalDiscount = Number(this.getTotalDiscount());
		if (totalDiscount > amount) {
			DataForm.showError("Weired Discount!! Please correct discounts and then save!");
			return;
		}
	/////////////// IMEI  ////////////////
 	if(! this.resolveIMEIMaster()){
    	 return;
 	}
	/////////////////////////////////////

		//this.newTableData = this.table.getData();
		this.newTableData =Object.clone(this.table.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));
		this.newSundryTableData =Object.clone(this.sundryTable.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));
		
		this.prepareforcomparison();
				
		var salesDetailChanges = Object.getChangedData(this.newTableData, this.prevTableData);
		var salesSundryChanges = Object.getChangedData(this.newSundryTableData, this.prevSundryTableData);
		
		if (!salesDetailChanges || !salesSundryChanges) {
			DataForm.showError("Something went wrong!");
			return false;
		}
		if (!salesDetailChanges.length && !salesSundryChanges.length && 
		( Object.keys(_this.salesDetailsDeleted).length === 0 ) && 
		(Object.keys(_this.salesSundryDeleted).length === 0)  ){
			DataForm.showInfo("No Changes!");
			return false;
		}


		var salesDetails = [];
		var sundryDetails = [];
		//var newImeis = [];
		salesDetailChanges.forEach(function(r) {
			var d = r;
			
			var obj = {
				transactionId: d.transactionId,
				serialNumber: d.serialNumber,
				type: d.type,
				itemId: d.itemId,
				promoId: 1,
				quantity: d.quantity,
				price: d.orgPrice,
				overridenAmount: d.overridenPrice,
				IMEIs: d.IMEIs,
			};
		salesDetails.push(obj);
		});
		
		salesSundryChanges.forEach(function(r) {
			var d = r;

			if (d.amount > 0)
			{
				var obj = {
					transactionId: d.transactionId,
					serialNumber: d.serialNumber,
					type: d.type,
					percent: d.percent,
					amount: d.amount
				};
				sundryDetails.push(obj);
			} else {
				if (d.serialNumber && d.serialNumber.length > 0)
					_this.salesSundryDeleted[d.serialNumber] = d.serialNumber;
			}

		});
		
		var data = this.infoTable.getData();
		var partyData = {
			id: _this.invoice.value,
			accountId: _this.account.selectedAutocompleteData.id,
			mode: 1,
			status: 1,
			dateTimestamp: "",
			amount: data[0].newAmount,
			discount: data[1].newAmount,
			taxAmount: data[3].newAmount,
			retAmount: Math.abs(data[5].newAmount)
		};
		var imeisDeleted=[];
		 (_this.deletedImeis || []).forEach((imei)=>{
			   if(imei.serialNumber && imei.serialNumber.length>0)
			     imeisDeleted.push(imei.id);
		 });

		var totalData = {
			"master": JSON.stringify(partyData),
			"details": JSON.stringify(salesDetails),
			"sundry": JSON.stringify(sundryDetails),
			//"imeis": JSON.stringify(newImeis),
			"detailsDeleted": JSON.stringify(_this.salesDetailsDeleted),
			"sundryDeleted": JSON.stringify(_this.salesSundryDeleted),
			"imeisDeleted": JSON.stringify(imeisDeleted),
			"imeiMaster":    JSON.stringify( _this.imeiMaster )
		};
		
				
		_this.sendJSON("../functions.php?action=%UpdateCase%", totalData)
			.then(function(res) {
				if (res.status) {
					DataForm.showSuccess(res.message);
					var vno = _this.invoice.value;
					_this.sendJSON("../functions.php?action=%GetCase%&id=" + vno, {})
						.then(function(response) {
							if (response.status) {
								_this.edit(response);
							} else
							DataForm.showError(res.message);
						}).catch(function(e) {
							console.log(e);
						});
				
						_this.notifyTables(); 	
				} else
				DataForm.showError(res.message);
			}).catch(function(e) {
				console.log(e);
			});
	};

	

	%FormName%.transferSale = function(party) {
		if (party == null)
			return;
		var _this=this;	
		var vno = this.invoice.value;
		var accountId = party.id;
		this.sendJSON("../functions.php?action=%TransferCase%&id=" + vno + "&accountId=" + accountId)
			.then(function(res) {
				if (res.status) {
					DataForm.showSuccess(res.message);
					$('#tranferBill').modal('hide');
					_this.transferAccount.value = "";
					_this.transferAccount.selectedAutocompleteData = null;
					_this.account.selectedAutocompleteData = party;
					_this.account.value = party.name;
					_this.notifyTables();
				} else
				DataForm.showError(res.message);
			}).catch(function(e) {
				console.error("Error %FormName%.transfer ",e);
			});
	};

	%FormName%.autoFillSalesRow = function(cell) {
		var _this=this;
		var val = cell.getValue();
		var rowData = cell.getRow().getData();
		var cells = cell.getRow().getCells();
		// var items=%FormName%.table.getColumnDefinitions()[1].editorParams.values;
		var rval = null;
		var selectedItem = cell.getColumn().getDefinition().editorParams.selectedItem;
		
		var _price= ( %IsSaleForm% ? selectedItem.salesPrice : selectedItem.purchasePrice); // 11-06-2022
		
	//	console.log(selectedItem,_price);
		
		rowData.filled = false;
		if (!rowData.type) {
			rowData.type = 1;
		}
        var _quantity= (selectedItem.productType==0?1:0);
		if(rowData.itemId != selectedItem.id){
          _this.addDeletedImei(rowData.IMEIs); 
		  rowData.IMEIs=[]; 
	  }
		rval = cell.getRow().update({
				quantity: _quantity,
				orgPrice:  _price, // selectedItem.salesPrice,
				overridenPrice:  _price, // selectedItem.salesPrice,
				amount: _quantity * (rowData.type == 1 ?  _price : -_price),
				itemId: selectedItem.id,
				type: rowData.type,
				filled: true ,
				productType: selectedItem.productType,
				ac: Math.random()
			}

		);

	//	%FormName%.updateAll();
		return rval;
	}

	%FormName%.getFilledSundryTableDataCount = function() {
		var currentData = this.sundryTable.getData();
		var count = Number(0);
		currentData.forEach(function(row) {
			if (row.filled)
				count++;
		});
		return count;
	}


	%FormName%.getFilledSundryTableData = function() {
		var _data = [];
		var row;
		var currentData = this.sundryTable.getData();
		var rowsCount = currentData.length;
		var serialNumber = 1;
		for (var i = 0; i < rowsCount; i++)
			if (currentData[i].filled) {
				row = {};
				Object.assign(row, currentData[i]);

				_data.push(row);
			}
		return _data;
	}

	%FormName%.getSalesAmountOfSalesTable = function() {
		var data = this.getFilledSalesTableData();
		var amount = 0;
		data.forEach(function(row) {
			if (row.type == 1)
				amount += Number(row.amount);
		});

		return amount;
		//return Math.Round(amount;
	}

	%FormName%.getReturnedAmountOfSalesTable = function() {
		var data = this.getFilledSalesTableData();
		var amount = 0;
		data.forEach(function(row) {
			if (row.type == 2)
				amount += Number(row.amount);
		});

		return amount;
	}


	%FormName%.getTotalDiscount = function() {
		var data = this.infoTable.getData();
		return data[1].newAmount;
	}


	%FormName%.getTotalTax = function() {
		var data = this.infoTable.getData();
		return data[3].newAmount;
	}

	%FormName%.getNetAmount = function() {
		var data = this.infoTable.getData();
		return data[6].newAmount;
	}

	%FormName%.updateAll = function(exclude) { // Updates Sundrytable and info table 
		var _this=this;
		var data = this.sundryTable.getData();
		var totalSalesAmount = this.getSalesAmountOfSalesTable();
		var totalRetAmount = this.getReturnedAmountOfSalesTable();
		var rate = 0;
		var totalDiscount = 0;
		var totalTax = 0;
		var errorOccured = 0;
		var row="";
		for (var i = 0; i < data.length; i++) //Process Discount records and add it up  
		{
			row = data[i];
			if (row.filled) {
				if (row.type == 6) {
					if (!(row.percent === "")) //If Percent is filled
					{
						row.amount = (totalSalesAmount * row.percent) / 100;
						row.amount = Math.round(row.amount * 100) / 100;
						if (row.amount < 0.01) {

							DataForm.showError("Amount can not be 0!!");
							errorOccured++;
						}
					}

					if (totalDiscount + row.amount > totalSalesAmount) {
						row.percent = "";
						row.amount = "";
						DataForm.showError("Discount can not be higher than sales Amount!!");
						errorOccured++;
					} else {
						totalDiscount = Number(totalDiscount) + Number(row.amount);
					}

					/*var diffAmount = totalDiscount - totalSalesAmount;

					if (diffAmount >= 1) {
						totalDiscount = Number(totalDiscount) - Number(row.amount);
						row.percent = "";
						row.amount = "";
						DataForm.showError("Discount can not be higher than sales Amount!!");
					} else if (Math.abs(diffAmount) > 0 && Math.abs(diffAmount) < 1) {
						totalDiscount = Number(totalDiscount) - Number(row.amount);
						row.amount = NumberFormat(totalSalesAmount - totalDiscount);
						totalDiscount = totalSalesAmount;
						console.log("totalDiscount" + totalDiscount, row.amount);
					}
					*/
				}
			}
		};


		taxable_amount = Math.round((totalSalesAmount - totalDiscount) * 100) / 100;

		for (var i = 0; i < data.length; i++) //Process tax records and add it up  
		{
			row = data[i];
			if (row.filled) {
				if (row.type == 7) {

					if (taxable_amount <= 0) {
						row.percent = "";
						row.amount = "";
						DataForm.showError("There is no Taxable amount in the bill!!");
						errorOccured++;
					} else if (!(row.percent === "")) //If Percent is filled
					{

						row.amount = (taxable_amount * row.percent) / 100;
						row.amount = Math.round(row.amount * 100) / 100;
						if (row.amount < 0.01) {
							DataForm.showError("Amount can not be 0!!");
							errorOccured++;
						}
					}

					totalTax = totalTax + row.amount;
					if (totalTax > taxable_amount) {
						totalTax = Number(totalTax) - Number(row.amount);
						row.percent = "";
						row.amount = "";
						DataForm.showError("Tax can not be higher than taxable Amount!!");
						errorOccured++;
					}

				}
			}

		};
		var i=0;
		var rows=this.sundryTable.getRows();
		rows.forEach(function(r){
	//		data[i].ac=Math.random();
			r.update(data[i++]);    
			if(r!==exclude)
				r.reformat();
		});
	
	//	%FormName%.sundryTable.replaceData(data);

		var data = _this.infoTable.getData();
		data[0].newAmount = totalSalesAmount;
		data[1].newAmount = totalDiscount;
		data[2].newAmount = Math.round((totalSalesAmount - totalDiscount) * 100) / 100;
		data[3].newAmount = Math.round(totalTax * 100) / 100;
		data[4].newAmount = Math.round((data[2].newAmount + data[3].newAmount) * 100) / 100;
		data[5].newAmount = totalRetAmount;
		data[6].newAmount = Math.round(data[4].newAmount + data[5].newAmount);
		if (data[0].oldAmount) {
			if (data[0].oldAmount != data[0].newAmount)
				data[0].variation = Math.round((data[0].newAmount - data[0].oldAmount) * 100) / 100;
			else
				data[0].variation = "";
		}
		if (!(data[1].oldAmount === "")) {
			if (data[1].oldAmount != data[1].newAmount)
				data[1].variation = Math.round((data[1].newAmount - data[1].oldAmount) * 100) / 100;
			else
				data[1].variation = "";
		}
		if (!(data[2].oldAmount === "")) {

			if (data[2].oldAmount != data[2].newAmount)
				data[2].variation = Math.round((data[2].newAmount - data[2].oldAmount) * 100) / 100;
			else
				data[2].variation = "";
		}
		if (!(data[3].oldAmount === "")) {
			if (data[3].oldAmount != data[3].newAmount)
				data[3].variation = Math.round((data[3].newAmount - data[3].oldAmount) * 100) / 100;
			else
				data[3].variation = "";
		}
		if (!(data[4].oldAmount === "")) {
			if (data[4].oldAmount != data[4].newAmount)
				data[4].variation = Math.round((data[4].newAmount - data[4].oldAmount) * 100) / 100;
			else
				data[4].variation = "";
		}
		if (!(data[5].oldAmount === "")) {

			if (data[5].oldAmount != data[5].newAmount)
				data[5].variation = Math.round((data[5].newAmount - data[5].oldAmount) * 100) / 100;
			else
				data[5].variation = "";
		}
		if (!(data[6].oldAmount === "")) {
			if (data[6].oldAmount != data[6].newAmount)
				data[6].variation = Math.round(data[6].newAmount - data[6].oldAmount);
			else
				data[6].variation = "";
		}
		_this.infoTable.replaceData(data);
		_this.resetbuttons(data[6].newAmount);
		return errorOccured;
	}

	%FormName%.resetbuttons = function(netAmount) {
		if (this.account.value.toUpperCase() == "CASH") {
			if (Number(netAmount) < 0) {
				this._save.innerHTML = "creditNote";
				this.refund._show();
				this.bank._hide();
			} else {
				this._save.innerHTML = "Cash";
				this.refund._hide();
				//this.bank._show();
			}
		} else {
			this.refund._hide();
			this.bank._hide();
			this._save.innerHTML=this.isNew()?"Save":"Update";

		}
	}

	%FormName%.number = function(num) {

		return Number(num).toFixed(2);
	}

	%FormName%.delete = function(vno) {
		var _this=this;
		ConfirmForm.show("Delete","Delete "+(%IsSaleForm%?"Sale?":"Purchase?"),(BUTTON)=>{
				if(BUTTON==ConfirmForm.BUTTON_YES){
				_this.sendJSON("../functions.php?action=%DeleteCase%&id=" + vno, {})
					.then(function(response) {
						if (response.status) {
							_this.notifyTables(); 
							_this.clearForm();
							//All the data has been deleted and posted. So prevTableData and prevSundryTableData must be refreshed (i.e will have dummy data) 
							_this.prevTableData =Object.clone(_this.table.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));
							_this.prevSundryTableData = Object.clone(_this.sundryTable.getData()); // JSON.parse(JSON.stringify(%FormName%.sundr
							_this.cancel.click();
						} else
						DataForm.showError(response.message);
					}).catch(function(err) {
						console.log(err)
					});
				}
			});

	};

	%FormName%.getBalance = function(party) {
		var credit = Number(party.credit) + Number(party.openingBalanceCr);
		var debit = Number(party.debit) + Number(party.openingBalanceDr);
		if (credit - debit > 0) {
			return "Credit Balance: " + Number(credit - debit).toFixed(2);
		} else if (debit - credit > 0)
			return "Debit Balance: " + Number(debit - credit).toFixed(2);
		else
			return "Balance: 0.00";
	};


	%FormName%.notifyTables=function(){
		if(%IsSaleForm%){
			if(SalesTable)
			 SalesTable.notifyDataChanged();
		}
		else if(PurchaseTable)
		 PurchaseTable.notifyDataChanged();

		if(Transactions)
		Transactions.notifyDataChanged();
		if(AccountLedger)
		AccountLedger.notifyDataChanged();
		if(ItemLedger)
		ItemLedger.notifyDataChanged();
		if(AccountsTable)
		AccountsTable.notifyDataChanged();
		if(ItemsTable)
		ItemsTable.notifyDataChanged();
		if(ItemImei)
		ItemImei.notifyDataChanged();

	  }
</script>