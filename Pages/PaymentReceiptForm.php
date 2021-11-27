<div id="%FormName%" style="min-height:100%;  min-width:100%; " class="container shadow card  p-0 m-0 pt-1 ">
    

    <div class="container">
        

<div class="row-12 p-0 m-0" style="">
<fieldset class=" px-2 pb-2" style="display:inline-block; ">
    <legend class="ml-1 mb-0 p-0  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> <b class=" text-center  text-primary" data-id="title">NEW SALES VOUCHER</b> </legend>

    <div class="input-group input-group-sm mb-0">
    <div class="input-group-prepend ml-2">
            <span class="input-group-text"><i class="fa fa-calendar-alt fa-fw"></i></span>
        </div>
        <div class="">
        <input type="hidden" data-field="_1" value="<?php echo time(); ?>">
            <input value="<?php echo date("Y-m-d",time()); ?>" disabled="true" type="text" class="form-control form-control-sm">
        </div>

        <div class="input-group-prepend ml-2">
            <span class="input-group-text"><i class="fa fa-clock fa-fw"></i></span>
        </div>
        <div class="">
            <input value="<?php echo date("H:i",time()); ?>" disabled="true"   type="text" class="form-control form-control-sm">
        </div>
    </div>
</fieldset>
</div>


        <fieldset class="cardb px-2 py-1 pb-2">
            <div class="wrapper">
                <div data-id="tableContainer" class="mx-0"></div>
            </div>
            <div class="text-center m-0 row">
                <div class="col-8">
                </div>
                <div class="col-4">
                    <button data-id="_save" type="button" class="btn btn-success">Save</button>
                    <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
                    <button data-id="_delete" type="button" class="btn btn-danger">Delete</button>
                </div>
            </div>
        </fieldset>
    </div>
</div>


<script>
	var %FormName% = new DataForm("%FormName%");
	%FormName%.numberOfRows = 20;
	%FormName%.onX = function() {
		this._save.focus();
		this._save.onclick();
	}


	// table.getData()[0]
	%FormName%.onL = function() {
	var pdata=null;
	  // if(this.table.getSelectedRows().length>0){
	      pdata=this.table.getData()[0];
		if(pdata.accountId && pdata.accountId.length>0){
		  pdata=Object.clone(pdata);
		  pdata.id=pdata.accountId;
		  }
		  else 
		  pdata=null;
		showAccountLedger(pdata);
	}

	%FormName%.onCancel = function() {
		  this.cancel.focus();
		if (this.table.getInvalidCells().length > 0)
			return false;
				if (this.hasChanges()) {

				ConfirmForm.show("Save Changes","Do you want to save Changes?",(BUTTON)=>{
						if(BUTTON==ConfirmForm.BUTTON_YES){
							%FormName%._save.onclick();
						}
						else if(BUTTON==ConfirmForm.BUTTON_NO)
						eventStack.restoreState(false);  
					});				
					return false;
				}
				else{
					return true;
				}
				
	}



	%FormName%.hasChanges = function() {
		//var res = false;
		var newTableData = this.table.getData();
		return  !(Object.arrayEquals(newTableData, this.prevTableData));
		
	
	}


	%FormName%.new = function() {
		this._save.innerHTML = "Save";
		this.clear();
		this._delete._hide();       
		this.showShortcutBanner({
			"Alt+X": "Save",
			"Alt+L": "Account Legder",
		}, "%ExcludeShortcut%");
		this.title.innerHTML = "%NewFormTitle%";
		this.mode = 0 /// new payment mode 

		this._save.onclick = function(){ %FormName%.save();};
		
	//	var colDef = %FormName%.table.getColumnDefinitions();
	//	colDef[1].editor = "autocomplete";
	//	%FormName%.table.setColumns(colDef);
		var rows = [];
		for (var i = 1; i <= %FormName%.numberOfRows; i++)
			rows.push({
				serialNo: "",
				name: "",
				mode: 0,
				transactionDate: "", 
				amount: "",
				remarks: "",
				ac: "",
				filled: false,
			});

		this.table.setData(rows).then(()=>{
			%FormName%.table.focusOnCell(0,1);
		});
		this.prevTableData=Object.clone(this.table.getData());
		
	}

	%FormName%.edit = function(data) {
		//return;
		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account");     
		this.showShortcutBanner({
			"Alt+X": "Update",
			"Alt+L": "Account Legder",
		}, "%ExcludeShortcut%");
		if (!(data instanceof Object)) {
			this.sendJSON("../functions.php?action=%GetCase%&id=" + data,{})   // %GetCase% = getpayment 
 				.then(function(response) {
					 if (response.status)
					 	%FormName%.edit(response.data);
					else {
								DataForm.showError(response.message);
								eventStack.restoreState(false);
							}
				})
				.catch(function(err){
					console.log(err);
				});      
			return;
		}
		
		//console.log("data",data);
		this._save.innerHTML = "Update";
		this.title.innerHTML = "%EditFormTitle%";
		this._delete._show();
		
		this.mode = 1; /// edit mode 
		// %FormName%.save.onclick=%FormName%.save;
		this.clear();
		this._save.onclick = function() {
			%FormName%.update();
		};
		
		//var rows = [];
		var row = data[0];
		this.vchrNo=row.id;
		row.mode = parseInt(row.codeOfmode);
		row.filled = true;
		row.ac="";
		row.serialNo="";
		var dt = row.transactionDate.split(" ")[0];
		dt = moment(dt, "YYYY-MM-DD").format("DD-MMM-YYYY");
		row.transactionDate = dt;
		
		this.table.setData(data);
		this.prevTableData=Object.clone(this.table.getData()); //this.table.getData();
		this.table.focusOnCell(0,3);
		
	}

   %FormName%.delete=function(){
   var id=%FormName%.vchrNo;
	ConfirmForm.show("Delete","Delete?",(BUTTON)=>{
			   if(BUTTON==ConfirmForm.BUTTON_YES){
				ReceiptForm.sendJSON("../functions.php?action=%DeleteCase%", {"id": id})
				.then(function(response) {
					if (response.status){    //// Global msg 
						%FormName%.notifyTables();
						eventStack.restoreState(false);
						}
					else
					DataForm.showError(response.message);
				})
				.catch((e) =>{ console.log(e);});
             }
			
			});
   }

	%FormName%.init = function() {
		this.tabRef = %TabRef%;
		this.cancel.onclick = function() {
			if (%FormName%.table.getInvalidCells().length  > 0 )
				return;
			eventStack.restoreState();
		};
		this._delete.onclick =this.delete;
		var clearNotFilledFormatter = function(cell, formatterParams, onRendered) {
			var rowData = cell.getRow().getData();
			if (rowData.filled)
				return cell.getValue();
			else
				return "";
		};


		var editAccountCheck = function(cell) {
			if (%FormName%.mode == 1) /// edit mode
				return false;
		
			if (!cell.getRow().getPosition()) //If it is the first row the cell is editable
				return true;
			else //If the Previous Record is filled then only is the row editable
			{
				var data = cell.getRow().getPrevRow().getData();
				if (data.amount > 0)
					return true;
			}
			DataForm.showError("Enter the previous row properly");

			return false;
		}

		var editCheck = function(cell) {
			var data = cell.getRow().getData();
			return data.filled; // only allow other cells of the row to be  edited if account is filled
		}

		var nameEditorParams = {
			showListOnEmpty: false, //show all values when the list is empty,
			freetext: false, //allow the user to set the value of the cell to a free text entry
			allowEmpty: false, //allow empty string values
			searchFunc: function(term, values) { //search for exact matches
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
				if (%FormName%.prevTerm != term) {
					%FormName%.prevTerm = term;
					DataForm.searchRequest("../functions.php?action=getaccountlistname&key=" + term)
						.then(function(response) {
							var obj = JSON.parse(response);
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
			searchingPlaceholder: "Filtering ...", //set the search placeholder
			//emptyPlaceholder: "(Not found)", //set the empty list placeholder
			values: []
		};




var validateDate = function(cell, value) {
var enteredDate = moment(value, "DD-MMM-YYYY").format("YYYYMMDD");
var today = moment(new Date()).format("YYYYMMDD");

	if (enteredDate == "Invalid date") {
		DataForm.showError("Please correct date");
		return false;
	} 
	 if (enteredDate > today) {
		DataForm.showError("Future date not accepted");
		return false;
	}
return true;
}
		//Validate Amount
		var validateAmount = function(cell, value) {
			// console.log ( "Validation on amount",cell.getValue()+" "+cell.getOldValue()+" "+value);

			if (Number(value) < 1) {
				DataForm.showError("Amount can not be empty or zero");
				document.body.focus();
				//cell.getElement().focus();
				return false;
			}

			return true;

		}
		this.table = new Tabulator(this.tableContainer, {
			layout: "fitColumns", //fit columns to width of table
			height: 420,
			paginationSize: 10, //allow 7 rows per page of data
			//headerSort: false,
			//responsiveLayout: "hide",    /// This caused error
			columnDefaults:{
				headerSort: false,
   			 },
			//movableColumns: true,
			tabEndNewRow: function(row) {
				return {
					serialNo: row.getData().serialNo + 1,
					name: "",
					mode: "",
					transactionDate: "",
					amount: "",
					remarks: "",
					ac: "",
					filled: false
				};
			},

			columns: [{
					title: "S# ",
					field: "serialNo",
					formatter: "rownum",
					hozAlign: "left",
					width: 30
					
				},

				{
					title: "Account",
					field: "name",
					width: 300,
					editable: editAccountCheck,
					editor: "autocomplete",
					cellEdited: function(cell) {
						//var val = cell.getValue();
					//	var rowData = cell.getRow().getData();
						//var accounts = %FormName%.table.getColumnDefinitions()[1].editorParams.values;
						var account=cell.getColumn().getDefinition().editorParams.selectedItem;
						cell.getRow().update({
							accountId:account.id,
							filled:true,
							mode:0,
							amount:1,
							transactionDate : moment(new Date()).format("DD-MMM-YYYY")
						});
						cell.getRow().reformat();
						cell.getRow().getCells()[4].getElement().focus();
						/*	
						accounts.forEach(function(a) {
							if (a.name == val) {
								rowData.accountId = a.id;
								rowData.filled = true;
								rowData.mode = 0;
								rowData.transactionDate = moment(new Date()).format("DD-MMM-YYYY"),
								cell.getRow().getCells()[3].setValue(rowData.transactionDate);
								cell.getRow().getCells()[2].setValue(rowData.mode);
								cell.getRow().getCells()[6].setValue("---");
								// cell.getRow().getCells()[3].getElement().innerHTML= rowData.transactionDate;
								//%FormName%.table.updateRow(cell.getRow(),{transactionDate:rowData.transactionDate});
								//%FormName%.table.redraw(true);
								// cell.nav().next();
								// Editors.paintRow(cell.getRow(),cell);
								cell.getRow().getCells()[4].getElement().focus();
							}

						});
						*/

					},
					editorParams: nameEditorParams

				},

				{
					title: "Mode",
					field: "mode",
					validator: "required",
					width: 70,
					editable: editCheck,
					editor: "select",
					editorParams: {
						values: [{
								label: "Cash",
								value: 0
							},
							{
								label: "Bank",
								value: 1
							},
							{
								label: "Cheque",
								value: 2
							},
							{
								label: "Waive off",
								value: 3
							}
						]

					},
					cellEnterKeyFired:function(cell){
						cell.navigate(cell,1);
					},
					formatter: function(cell, formatterParams, onRendered) {
						//  console.log("Invoked",formatterParams);
						if (!cell.getRow().getData().filled)
							return "";
						var p = cell.getColumn().getDefinition().editorParams.values;

						var rval = "";
						for (var i = 0; i < p.length; i++)
							if (p[i].value == cell.getValue()) {
								rval = p[i].label;
								break;
							}
						//cell.nav().next();
						return rval;


					},

				},

				{
					title: "Date",
					field: "transactionDate",
					validator: "required",
					width: 160,
					editable: editCheck,
					editor: Editors.dateEditor,
					/*editorParams:{
						elementAttributes:{
							type:"date"
   							 }
					}, */
					validator: [{
						type: validateDate
					}],
					cellEnterKeyFired:function(cell){
						//if (cell.getValue() > 0)
							cell.navigate(cell,1);
					
					},
					formatter: clearNotFilledFormatter
				},

				{
					title: "Amount",
					field: "amount",
					width: 100,
					hozAlign: "right",
					editable: editCheck,
					editor: "number",
					//formatter:clearNotFilledFormatter,
					formatter: "money",
					formatterParams: {
						decimal: ".",
						thousand: ","
					},
					bottomCalc: "sum",
					bottomCalcParams: {
						precision: 2
					},
					validator: [{
						type: validateAmount
					}],
					editorParams: {
						min:1
					},
					cellEdited: function(cell) {
					//	if (cell.getValue() > 0)
					//		cell.navigate(cell,1);
					//	else
					//		cell.getElement().focus();
					},
					
					cellEnterKeyFired:function(cell){
						if (cell.getValue() > 0)
							cell.navigate(cell,1);
						//else
						//	cell.getElement().focus();
					}

				},

				{
					title: "Remarks",
					field: "remarks",
					editor: "input",
					//editorParams: {
					//	properties: {
					//		type: "text"
					//	}
					//},
					editable: editCheck,
					//cellEdited: function(cell) {
					//	cell.nav().next();
				//	},
				//	cellEditCancelled: function(cell) {
					//	cell.nav().next();
				//	},
					cellEnterKeyFired:function(cell){
						cell.navigate(cell,1);
					}
				},

				{
					field: "ac",
					width: 70,
					formatter: function(cell, formatterParams, onRendered) {
						var tableRef=this;
						var p = document.createElement("span");
						p.setAttribute("class", "text-danger pl-1");
						p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
						p.onclick = function(e) {
							var row=cell.getRow();
							var sn=row.getData().serialNo;
							row.delete();
							row.getTable().addRow({
								serialNo: "",
								name: "",
								mode: 0,
								transactionDate: "", 
								amount: "",
								remarks: "",
								ac: "",
								filled: false,
							},false);
						//var i=1;	
						// tableRef.getData().forEach((row)=>{
						//		row.
						// })
							/*
							var rowValues = cell.getRow().getData(); // Get the data of the row to be deleted
							var cellValue = rowValues.serialNo; // Get Serail Number of that row

							if (cellValue != %FormName%.numberOfRows)
								row = cell.getRow().getNextRow(); //Fetch next row only if the row to be deleted is not the last one.
							else row = cell.getRow(); //Fetch the to be deleted row if the it is the last one.

							%FormName%.table.deleteRow(cell.getRow()) //Delete the Current Row , Row will shift up
								.then(function() {

									for (var i = cellValue; i <= %FormName%.table.getRows().length; i++) // Renumber all rows which were shifted up due to deletion
									{
										%FormName%.table.updateRow(row, {
											serialNo: i
										});
										row = row.getNextRow();
									}

								})
								.catch(function(error) {
									console.log("Error Deleting Row");
								});


							%FormName%.table.addRow({
									serialNo: %FormName%.table.getRows().length,
									name: "",
									mode: "",
									transactionDate: "",
									amount: "",
									remarks: "",
									ac: "",
									filled: false
								}, false) // Add New row at the bottom
								.then(function() {

								})
								.catch(function(error) {
									console.log("Error Inserting Row");
								});

									*/
						};

						var rowData = cell.getRow().getData();

						if (rowData.filled && %FormName%.mode == 0)
							return p;
						else
							return "";
					},
					title: "",
					headerSort: false,

				}
			]
		});

	}; //End init function


	%FormName%.getTableData = function() {
		var _data = [];
		var row;
		var currentData = %FormName%.table.getData();
		var rowsCount = currentData.length;
		var serialNo = 1;
		for (var i = 0; i < rowsCount; i++)
			if (currentData[i].filled) {
				row = {};
				Object.assign(row, currentData[i]);
				_data.push(row);
			}
		return _data;
	}

	%FormName%.save = function() { 
		if (this.table.getInvalidCells().length  > 0 )
			return;
		var tableData = [];
		var data = this.getTableData();
		if (data.length == 0) {
			DataForm.showError("Empty Table!");
			return;
           }
		data.forEach(function(row) {

			var obj = {
				id: "",
				accountId: row.accountId, //Todo Account Id to be collected Here
				entryDate: "",
				transactionDate: moment(row.transactionDate, "DD-MMM-YYYY").format("YYYY-MM-DD"), // row.transactionDate,
				mode: row.mode,
				amount: row.amount,
				remarks: row.remarks,
			};
			tableData.push(obj);

		});
		
		this.sort(tableData);
		var totalData = {
			data: JSON.stringify(tableData)
		};
		

		// console.log(totalData.paymentData);
		this.sendJSON("../functions.php?action=%SaveCase%", totalData)
			.then(function(response) {
					if (response.status) {
						%FormName%.notifyTables();	
					DataForm.showSuccess(response.message);
					%FormName%.new();
				} else
					DataForm.showError(response.message);
								
			}).
		catch(function(e) {
			console.log(e);
		});
	}

%FormName%.sort = function(data) {
		data.sort(function(a, b) {

			if (a.accountId > b.accountId)
				return 1;
			else if (a.accountId < b.accountId)
				return -1
			else {
				if (a.transactionDate > b.transactionDate)
					return 1;
				else if (a.transactionDate < b.transactionDate)
					return -1;
			}
			//return comparison;
			return 0;
		});
	}


	%FormName%.update = function() {
		var _this=this;
		if (this.table.getInvalidCells().length  > 0 )
			return;
			
		if (!this.hasChanges())
		{
			DataForm.showInfo("No Changes!");
			return ;
		}
			
		this.newTableData =Object.clone(this.table.getData()); // JSON.parse(JSON.stringify(%FormName%.table.getData()));

		var dataChanges = Object.getChangedData(this.newTableData, this.prevTableData);	
		console.log("this.newTableData",this.newTableData);
		console.log("this.prevTableData",this.prevTableData);
		console.log("dataChanges",dataChanges);
					
		var data=[];
		dataChanges.forEach(function(r) {
			var d = r;
		var obj = {
			id: d.id,
			accountId: d.accountId, //Todo Account Id to be collected Here
			entryDate: d.entryDate,
			transactionDate: moment(d.transactionDate, "DD-MMM-YYYY").format("YYYY-MM-DD"), // row.transactionDate,
			mode: d.mode,
			amount: d.amount,
			remarks: d.remarks
		};
		data.push(obj);
	});
			var totalData = {
			data: JSON.stringify(data[0])
		};
		this.sendJSON("../functions.php?action=%UpdateCase%", totalData)
			.then(function(response) {
				// console.log(res);
				if (response.status) {
					%FormName%.notifyTables();
					DataForm.showSuccess(response.message);
					_this.prevTableData=Object.clone(_this.table.getData());
				} else
					DataForm.showError(response.message);
			}).catch(function(e) {
			console.log(e);
		});
	};

	%FormName%.notifyTables=function(){
		if("%FormName%"=="PaymentForm"){
			if(PaymentTable)
			PaymentTable.notifyDataChanged();
		}
		else if(ReceiptTable)
		ReceiptTable.notifyDataChanged();

		if(Transactions)
		Transactions.notifyDataChanged();
		if(AccountLedger)
		AccountLedger.notifyDataChanged();
		if(AccountsTable)
		AccountsTable.notifyDataChanged();
	  }
</script>