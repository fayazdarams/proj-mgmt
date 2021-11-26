
<div id="%FormName%" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1 " style="border-color:#766dff">
		<div class="row mb-1" style="">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>%Title% </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group btn-group-sm input-group-sm mb-0">
				<button %NewButtonDisabled% onclick="eventStack.saveState(),%NewButtonClick%" data-id="vbv" type="button" style="" class="btn btn-success">%NewButtonText%</button>
				<div class="input-group-prepend ml-1">
					<span class="input-group-text">From</span>
				</div>
				<input data-focus="" data-first-focus="" class="form-control " style="" type="date" data-id="fromDate" value=<?php echo date('Y-m-d'); ?>>

				<div class="input-group-prepend ml-2">
					<span class="input-group-text">To</span>
				</div>
				<input data-focus="" class="form-control" style="" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'id')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Vchr No</a>
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'searchTransactionDate')" data-toggle="modal" href="#"><i class="fa fa-calendar-alt fa-fw"></i> Date</a>
						<a class="dropdown-item pl-2" onclick="%FormName%.toggleSearchBy(this,'name')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Account Name</a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
				
			</div>

		</div>

		<div data-id="tableContainer" data-focus="" tab-index="0" class="" style="">
		</div>
		
	</div>   
</div>

<script>
			var %FormName% = new DataForm("%FormName%");

			%FormName%.FILTER_MAP={
				"name" : "Search by Account Name",
				"id" :"Search by VchrNo",
				"searchTransactionDate" :"Search by Date"
			};

	%FormName%.onL = function() {
	var pdata=null;
	   if(this.table.getSelectedRows().length>0){
	      pdata=this.table.getSelectedRows()[0].getData();
		  pdata=Object.clone(pdata);
		  pdata.id=pdata.accountId;
		  }
		showAccountLedger(pdata);
	}

			%FormName%.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			%FormName%.onRestoreInstanceState = function() {
				this.refresh(function() {
					%FormName%.table.restoreScroll();
					%FormName%.table.focus();
				});
				// this.table.setVerticalScroll(Number(this.vs));
			}
			%FormName%.toggleSearchBy=function(t,filter){
				this.FILTER_NAME=filter;
				this.search.setAttribute("placeholder",this.FILTER_MAP[filter]);
				this.search.value = "";
				this.table.clearFilter();
				this.search.oninput();

			}
			%FormName%.init = function() {
				this.tabRef = %TabRef%;
				%FormName%.table = new Tabulator(this.tableContainer, {
					//ajaxURL:"../functions.php?action=getallitems",
					// height:120, // set height of table to enable virtual DOM
					// data:tabledata, //load initial data into table
					//layout:"fitData", //fit columns to width of table (optional)
					layout: "fitColumns", //fit columns to width of table
					//responsiveLayout:"hide",  //hide columns that dont fit on the table
					// tooltips:true,            //show tool tips on cells
					//  addRowPos:"top",          //when adding a new row, add it to the top of the table
					//  autoColumns:true,
					placeholder: "No Data....",
					//  pagination:"local",       //paginate the data
					paginationSize: 14, //allow 7 rows per page of data
					height: 490,
					columnDefaults:{
					headerSort: false,
   			 		},
					dataTree: true,
					dataTreeStartExpanded: true,
					selectable: 1,
					data:[],
					//dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
					dataTreeChildIndent: 75, //indent child rows by 15 px
					//  rowClick:function(e,row){ row.treeToggle();}, 
					columns: [ //Define Table Columns
														
						{
							title: "AccountId",
							field: "accountId",
							width: 80,
							sorter: "string",
							visible: false
						},
						{
							title: "vchrNo",
							field: "id",
							hozAlign: "left",
							width: 100,
							headerSort: true,
							sorter: "string"
						},

						{
							title: "Date",
							field: "transactionDate",
							headerSort: true,
							sorter: "string",
							formatter: function(cell, formatterParams, onRendered) {
								if (cell.getValue())
									return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
								else
									return "";
							},
						},
						{
							title: "Name",
							field: "name",
							width: 250,
							headerSort: true,
							sorter: "string"
						},

						{
							title: "Mode",
							field: "mode",
							width: 80,
							headerSort: true,
							sorter: "string"
						},

						{
							title: "Amount",
							field: "amount",
							width: 100,
							formatter: "money",
							hozAlign: "right",
							formatterParams: {
								decimal: ".",
								thousand: ","
							},
						},
						
						{
							title: "Remarks",
							field: "remarks",
						},
						{
							title: "Action",
							field: "id",
							//width: 10,
							formatter: function(cell, formatterParams, onRendered) {
									return %FormName%.getActionFieldPrint(cell, formatterParams, onRendered);
							}
						}

					]

				});
				this.search._onselect = function(e) {
					%FormName%.table.focus();
				}
				this.search.oninput = function() {
					var val= this.value.trim();
					if(val.length>0)
					%FormName%.table.setFilter(%FormName%.FILTER_NAME, "like",val);
					else 
					%FormName%.table.clearFilter();
				}
				this.toDate._onselect = function() {
					%FormName%.notifyDataChanged();
					%FormName%.refresh(function() {});
				};
				this.fromDate._onselect = function() {
					%FormName%.notifyDataChanged();
					%FormName%.refresh(function() {});
				};
				this.table.setRowSelectListener(function(row) {
					%RowEnter%(row.getData().id);
					// console.log(row);
				});
				this.toggleSearchBy(null,"id");   /// Default Search filter 
			};
			%FormName%.getFieldEditDelete = function(cell, formatterParams, onRendered) {
				var div = document.createElement("div");
				var edit = document.createElement("span");
				//var del=document.createElement("span");
				edit.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				edit.setAttribute("title", "View/Edit");
				// del.setAttribute("title","Delete"); 
				edit.onclick = function(e) {
					e.stopPropagation();
                    %RowEnter%(cell.getRow().getData().id);
				};

				/* del.onclick=function(){
				       if(confirm("Delete Receipt?"))
				       {
				      %FormName%.deleteReceipt(cell.getRow(),this);
				      
				       }
				 };*/
				// del.setAttribute("class","text-danger pl-3");
				edit.innerHTML = '<i class="fa fa-edit fa-fw"></i>';
				// del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
				div.appendChild(edit);
				// div.appendChild(del);
				return div;
			};

			%FormName%.getActionFieldPrint = function(cell, formatterParams, onRendered) {
				var div = document.createElement("div");
				var print = document.createElement("span");

				print.setAttribute("class", "tabulator-cell my-0 py-0 text-success pl-3");
				print.setAttribute("title", "Print");

				print.onclick = function(e) {
					//e.preventDefault();
					// e.captureEvent();
					e.stopPropagation();
					var accountId = cell.getRow().getData().accountId;

					%FormName%.sendJSON("../functions.php?action=%GetCase%&accountId=" + accountId, {})
						.then(function(response) {
							if (response.status)
								showPaymentReceiptPrintPage(response,%IsPaymentTable%);
							else
							DataForm.showError(response.message);
						}).catch(function(e) {	console.log(e)	});
				};
				print.innerHTML = '<i class="fa fa-print fa-fw"></i>';
				div.appendChild(print);
				return div;
			};

	%FormName%.refresh = function(callback) {
		// return;
		this.showShortcutBanner({"Alt+L": "Account Ledger"} );
		 var from = this.fromDate.value;
		 var to = this.toDate.value;
		 if(!this.hasDataChanged()){
			//this.table.redraw(true);
			if (callback)
				callback();
			   else
			this.focus();
			return;
		}
		this.sendJSON("../functions.php?action=%GetCase%&from=" + from + "&to=" + to,{})
			.then(function(response) {
					if (response.status) {
						  var data=response.data;
						     data.forEach((r)=>{

								r.searchTransactionDate=moment(r.transactionDate, "YYYY-MM-DD").format("DD-MMM-YYYY");
							 });
							%FormName%.table.setData(response.data)
								.then(function(e) {
									if (callback)
										callback();
									else
									%FormName%.focus();
									%FormName%.notifyDataChanged(false);
								}).catch(function(e) {
									console.log(e);
								});
						} else
							DataForm.showError(response.message);
					}).catch(function(e) {
						console.log(e)
					});

	};
		</script>
