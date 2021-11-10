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
                    <div style="visibility:hidden;max-width:400px;text-align:left;" data-id="messageBox" class="alert alert-success mt-1 p-0">Indicates a successful action</div>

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
	%FormName%.onS = function() {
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
			"Alt + S": "Save"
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
				serialNo: i,
				name: "",
				mode: 0,
				transactionDate: "", 
				amount: "",
				remarks: "",
				ac: "",
				filled: false,
			});

		this.table.setData(rows);
		this.prevTableData=Object.clone(this.table.getData());
	}

	%FormName%.edit = function(data) {
		//return;
		// this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account");     
		this.showShortcutBanner({
			"Alt + S": "Update"
		});
		if (!(data instanceof Object)) {
			this.sendJSON("../functions.php?action=%GetCase%&id=" + data,{})   // %GetCase% = getpayment 
 				.then(function(response) {
					 if (response.status)
					 	%FormName%.edit(response.data);
					else {
								/*DAR this error should be dispalyed in a a global message box */
								%FormName%.new();
								%FormName%.showError(response.message);
								setTimeout(function() {
									eventStack.restoreState();
								}, 500);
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
		
	}

   %FormName%.delete=function(){
   var id=%FormName%.vchrNo;
	ConfirmForm.show("Delete","Delete?",(BUTTON)=>{
			   if(BUTTON==ConfirmForm.BUTTON_YES){
				ReceiptSingleEntryForm.sendJSON("../functions.php?action=%DeleteCase%", {"id": id})
				.then(function(response) {
					if (response.status)    //// Global msg 
						 eventStack.restoreState(false);
					else
					%FormName%.showError(response.message);
				})
				.catch((e) =>{ console.log(e);});
             }
			
			});
   }

	%FormName%.init = function() {
		this.tabRef = %TabRef%;
		this.cancel.onclick = function() {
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
			%FormName%.showError("Enter the previous row properly");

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
					%FormName%.queryServer("../functions.php?action=getaccountlistname&key=" + term)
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


var dateEditor = function(cell, onRendered, success, cancel, editorParams) {
var editor = document.createElement("input");
editor.setAttribute("type", "date");
//create and style input
editor.style.padding = "3px";
editor.style.width = "100%";
editor.style.boxSizing = "border-box";
editor.value = moment(cell.getValue(), "DD-MMM-YYYY").format("YYYY-MM-DD");
onRendered(function() {
	editor.focus();
	editor.style.css = "100%";
});

//when the value has been set, trigger the cell to update
function successFunc(e,enterKeyFired) {
	// success(editor.value);
	success(moment(editor.value, "YYYY-MM-DD").format("DD-MMM-YYYY"),enterKeyFired); // DD/MM/YYYY

}
editor.addEventListener("keydown", function(e) { //  change

	// console.log("Key:"+e.keyCode);
	if (e.keyCode == 13 ) {
		successFunc(e,true);
	} 
	  else
		e.stopPropagation();

});

editor.addEventListener("keyup", function(e) { //  change

});

//function validate(e,enterKeyFired) {
//	successFunc(e,enterKeyFired);
	//if(cell.isValid())
	//	cell.nav().next();
//	   return;
//}

editor.addEventListener("blur", function(e) {
	successFunc(e);

}); //successFunc
// editor.addEventListener("change", function(e){console.log("ch")});

return editor;
};


var validateDate = function(cell, value) {
var enteredDate = moment(value, "DD-MMM-YYYY").format("YYYYMMDD");
var today = moment(new Date()).format("YYYYMMDD");

	if (enteredDate == "Invalid date") {
		%FormName%.showError("Please correct date");
		return false;
	} 
	 if (enteredDate > today) {
		%FormName%.showError("Future date not accepted");
		return false;
	}
return true;
}
		//Validate Amount
		var validateAmount = function(cell, value) {
			// console.log ( "Validation on amount",cell.getValue()+" "+cell.getOldValue()+" "+value);

			if (Number(value) < 1) {
				%FormName%.showError("Amount can not be empty or zero");
				document.body.focus();
				//cell.getElement().focus();
				return false;
			}

			return true;

		}
		this.table = new Tabulator(this.tableContainer, {
			layout: "fitColumns", //fit columns to width of table
			height: 430,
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
					editor: dateEditor,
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

						var p = document.createElement("span");
						p.setAttribute("class", "text-danger pl-1");
						p.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
						p.onclick = function(e) {
							rowValues = cell.getRow().getData(); // Get the data of the row to be deleted
							var cellValue = rowValues.serialNo; // Get Serail Number of that row

							if (cellValue != %FormName%.numberOfRows)
								row = cell.getRow().getNextRow(); //Fetch next row only if the to be deleted row is not the last one.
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
			this.showError("Nothing to save!");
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
					%FormName%.showSuccess(response.message);
					%FormName%.new();
				} else
					%FormName%.showError(response.message);
								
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
		var editedCells = this.table.getEditedCells();
		var rows = [];
		var row = [];
		editedCells.forEach(function(cell) {
			var row = cell.getRow();
			if (!rows.includes(row) && row.getData().filled)
				rows.push(row);
		});
		var paymentTableData = [];
		var obj;
		//   rows.forEach(function(r){
		var d = this.table.getData()[0];
		var obj = {
			id: d.id,
			accountId: d.accountId, //Todo Account Id to be collected Here
			entryDate: d.entryDate,
			transactionDate: moment(d.transactionDate, "DD-MMM-YYYY").format("YYYY-MM-DD"), // row.transactionDate,
			mode: d.mode,
			amount: d.amount,
			remarks: d.remarks
		};
		var totalData = {
			data: JSON.stringify(obj)
		};
		this.sendJSON("../functions.php?action=%UpdateCase%", totalData)
			.then(function(response) {
				// console.log(res);
				if (response.status) {
					_this.showSuccess(response.message);
					_this.prevTableData=Object.clone(_this.table.getData());
				} else
					_this.showError(response.message);
			}).catch(function(e) {
			console.log(e);
		});
	};
</script>