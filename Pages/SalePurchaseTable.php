<div id="%FormName%" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1 " style="border-color:#766dff">
		<div class="row mb-1" style="">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>%Title%</b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button %NewButtonDisabled% onclick="eventStack.saveState(),%NewButtonClick%" data-id="vbv" type="button" class="btn btn-success">%NewButtonText%</button>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text">From</span>
				</div>
				<input data-focus="" data-first-focus="" class="form-control" style="" type="date" data-id="fromDate" value=<?php echo date('Y-m-d'); ?>>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text">To</span>
				</div>
				<input data-focus="" class="form-control" style="" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>
				<div class="input-group-prepend ml-2">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-focus="" data-id="search" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by name">

			</div>

		</div>

		<div data-id="tableContainer" data-focus="" tab-index="0" class="" style="">
		</div>

	</div>
</div>



<script>
			var %FormName% = new DataForm("%FormName%");

			%FormName%.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			%FormName%.onRestoreInstanceState = function() {
				this.refresh(function() {
					%FormName%.table.restoreScroll();
					//%FormName%.table.redraw();
					%FormName%.table.focus();
				});
			}

	%FormName%.init = function() {
				this.tabRef = %TabRef%; //SideBar.purchase;
				this.table = new Tabulator(this.tableContainer, {
					//renderHorizontal:"virtual",
					renderVertical:"virtual",    // basic
  					//renderVerticalBuffer:50,
					placeholder: "No Data",
					//ajaxURL:"../functions.php?action=getallitems",
					// height:120, // set height of table to enable virtual DOM
					// data:tabledata, //load initial data into table
					//layout:"fitData", //fit columns to width of table (optional)
					layout: "fitColumns", //fit columns to width of table
					//responsiveLayout:"hide",  //hide columns that dont fit on the table
					// tooltips:true,            //show tool tips on cells
					//  addRowPos:"top",          //when adding a new row, add it to the top of the table
					//  autoColumns:true,
					// pagination:"local",       //paginate the data
					paginationSize: 15, //allow 7 rows per page of data
					height: 490,
					dataTree: true,
					dataTreeStartExpanded: true,
					selectable: 1,
					// dataTreeBranchElement:'<i class="fa fa-angle-right"></i>',
					// rowClick:function(e,row){ row.treeToggle();}, 
					columns: [ //Define Table Columns
						{
							title: "Date",
							field: "Date"
						}, //width:890
						{
							title: "VchrNo",
							field: "VchrNo",
							sorter: "string",
							hozAlign: "left"
						},
						{
							title: "Account",
							field: "Account Name",
							sorter: "string"
						},
						{
							title: "Item",
							field: "Item Name",
							sorter: "string"
						},
						{
							title: "Quantity",
							field: "quantity",
							sorter: "string"
						},
						{
							title: "Price",
							field: "overridenPrice",    //price
							sorter: "string"
						},
						/*{
							title: "Action",
							field: "id",
							formatter: function(cell, formatterParams, onRendered) {
								//  console.log(cell);
								if (!cell.getRow().getData().isParent)
									return "";
								var p = document.createElement("hr");
								return %FormName%.getActionField(cell, formatterParams, onRendered);



							}
						}*/

					]

				});
				this.search.oninput = function(e) {
					%FormName%.table.setFilter("_name", "like", this.value);
				}
				this.search._onselect = function() {
					%FormName%.table.focus();
				}
				this.fromDate._onselect = function() {
					%FormName%.refresh(function() {})
				};
				this.toDate._onselect = function() {
					%FormName%.refresh(function() {})
				};
				this.table.setRowSelectListener(function(row) {
					%RowEnter%(row.getData().id);
				});
			};
			/*
			%FormName%.getActionField = function(cell, formatterParams, onRendered) {
				var div = document.createElement("div");
				var edit = document.createElement("span");
				var print = document.createElement("span");
				//var del=document.createElement("span");
				edit.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				print.setAttribute("class", "tabulator-cell my-0 py-0 text-success pl-3");
				edit.setAttribute("title", "View/Edit");
				print.setAttribute("title", "Print");
				// del.setAttribute("title","Delete"); 
				edit.onclick = function(e) {
					e.stopPropagation();
                    %RowEnter%(cell.getRow().getData().id);
                    
					eventStack.saveState();
					var vno = cell.getRow().getData()["Vch/Bill No"];
					DataForm.prototype.sendJSON("../functions.php?action=getpurchase&vno=" + vno)
						.then(function(response) {
							response = JSON.parse(response);
							// console.log(response)
							showPurchaseForm(response);
						});
                       

				};
				print.onclick = function(e) {
					e.stopPropagation();
					var vno = cell.getRow().getData()["Vch/Bill No"];
					DataForm.prototype.sendJSON("../functions.php?action=getpurchase&vno=" + vno)
						.then(function(response) {
							response = JSON.parse(response);
							printReceipt(response);
						});

				};

				edit.innerHTML = '<i class="fa fa-edit fa-fw"></i>';
				print.innerHTML = '<i class="fa fa-print fa-fw"></i>';
				// del.innerHTML='<i class="fa fa-trash fa-fw"></i>';
				div.appendChild(edit);
				// div.appendChild(print);
				// div.appendChild(del);
				return div;
			};
			*/

			%FormName%.refresh = function(callback) {
				var _this=this;
				this.showShortcutBanner();
				var from = this.fromDate.value;
				var to = this.toDate.value;
				this.sendJSON("../functions.php?action=%ListCaseName%&from=" + from + "&to=" + to,{})  // purchaselist
					.then(
						function(response) {

							if (response.status)
							{
							var data = response.data; //JSON.parse(response);
							  //if(data.length>0)
							   //document.write(JSON.stringify(response));
							var rowsCount = data.length;
							var vno = null;
							var groups = [];
							var gno = 0;
							var _data;
							for (var i = 0; i < rowsCount; i++) {
								_data = data[i];
								_data.id = _data["VchrNo"];
								if (vno != _data["VchrNo"]) {
									vno = _data["VchrNo"];
									var p = Object.clone(_data);
									//Object.assign(p, _data);
									p.isParent = true;
									p["Item Name"] = "";
									p["quantity"] = "";
									p["overridenPrice"] = "";
									p["_name"] = _data["Account Name"]; // For searching                 
									p._children = [];
									groups.push(p);
								}
								_data["_name"] = _data["Account Name"]; /// for searching
								_data["Date"] = "";
								_data["VchrNo"] = "";
								_data["Account Name"] = "";
								groups[groups.length - 1]._children.push(_data);
							}
						
							_this.table.setData(groups)
							.then(function(e) {
								if (callback)
									callback();
								else
									_this.focus();
							  groups=undefined;
							  _data=undefined;	
							  callback=undefined;
							  _this=undefined;	
							 }).catch(function(e) {
								console.log(e);
							});  
						} else
							/*DAR this error should be dispalyed in a a global message box */
							_this.showError(response.message);
					}).catch(function(e) {
						console.log(e);
					});
			};
		</script>
