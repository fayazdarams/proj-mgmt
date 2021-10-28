<?php
if (!isset($include_all))
	exit();
?>
<div id="PromotionGroupItemsTableTable" class="py-1" style="height:100%;">
	<div class="container shadow card px-4 pb-4 pt-1" style="border-color:#766dff">
		<div class="row mb-1">
			<div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>Group list </b> </div>
		</div>
		<div id="tabulator-controls" class="table-controls  hidden-xs">
			<div class="input-group input-group-sm  btn-group-sm mb-0">
				<button onclick=" eventStack.saveState(),showPromotionGroupItems()" data-id="vbvbvb" type="button" class="btn btn-success mr-3"> Create New Group </button>
				<div class="input-group-prepend">
					<span class="input-group-text"><i class="fa fa-search fa-fw"></i></span>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search Here">
			</div>

		</div>

		<div tab-index="0" id="allPromotionGroupItemsTableContainer" class="" style="">
		</div>


		<script>
			var PromotionGroupItemsTable = new DataForm("PromotionGroupItemsTableTable");

			PromotionGroupItemsTable.onSaveInstanceState = function() {
				this.table.saveScroll();
			}

			PromotionGroupItemsTable.onRestoreInstanceState = function() {
				this.refresh(function() {
					PromotionGroupItemsTable.table.restoreScroll();
					PromotionGroupItemsTable.table.focus();
				});

			}

			PromotionGroupItemsTable.init = function() {
				this.tabRef = SideBar.createGroup;
				this.table = new Tabulator("#allPromotionGroupItemsTableContainer", {
					//ajaxURL:"../functions.php?action=getallitems",
					//  layout:"fitData", //fit columns to width of table (optional)
					layout: "fitColumns", //fit columns to width of table
					//responsiveLayout:"hide",  //hide columns that dont fit on the table
					// tooltips:true,            //show tool tips on cells
					//  addRowPos:"top",          //when adding a new row, add it to the top of the table
					// history:true,             //allow undo and redo actions on the table
					// pagination:"local",       //paginate the data
					paginationSize: 10, //allow 7 rows per page of data
					height: 490,
					placeholder: "No Data!..",
					maxHeight: "100%",
					dataTree: true,
					dataTreeStartExpanded: true,
					selectable: 1,

					columns: [ //Define Table Columns

						{
							title: "Group Name",
							field: "groupName",
							sorter: "string",
							hozAlign: "left"

						},
						{
							title: "Item Name",
							field: "itemName",
							sorter: "string",
							hozAlign: "left"

						},
						{
							title: "Threshhold Quantity",
							field: "threshQuantity",
							sorter: "string"
						},
						{
							title: "Valid-From",
							field: "validFrom",
							sorter: "string"
						},
						{
							title: "Valid-To",
							field: "validTo",
							sorter: "string"
						},
					/*	{
							title: "Action",
							field: "groupId",
							width: 140,
							formatter: function(cell, formatterParams, onRendered) {
								//  console.log(cell);
								var p = document.createElement("hr");
								return PromotionGroupItemsTable.getActionField(cell, formatterParams, onRendered);
								var str = '<div><span onclick="showPromotionGroupItems(' + cell._cell.row.data.id + ')" class="text-primary pl-3"><i class="fa fa-edit fa-fw"></i></span>';
								str += '<span onclick="deleteGroup(' + cell._cell.row.data.id + ')" class="text-danger pl-3"><i class="fa fa-trash fa-fw"></i></span>';
								str += "</div>";
								return str;

							}
						}  */

					]

				});
				this.search.onkeyup = function(e) {
					if (e.which == 13)
						PromotionGroupItemsTable.table.focus();
					else
						PromotionGroupItemsTable.table.setFilter("name", "like", PromotionGroupItemsTable.search.value);
				}
				this.table.setRowSelectListener(function(row) {
					//console.log(row.getData());
					showPromotionGroupItems(row.getData().groupId);
				});


			};
		/*	PromotionGroupItemsTable.getActionField = function(cell, formatterParams, onRendered) {
				var div = document.createElement("div");
				var edit = document.createElement("span");
				var del = document.createElement("span");
				edit.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				//	var ledger = document.createElement("span");
				////ledger.setAttribute("class", "tabulator-cell my-0 py-0 text-primary pl-3");
				edit.setAttribute("title", "View/Edit");
				//ledger.setAttribute("title", "Print Account Ledger");
				del.setAttribute("title", "Delete");
				edit.onclick = function() {
					eventStack.saveState();
					showPromotionGroupItems(cell._cell.row.data);
				};
				del.onclick = function() {

					if (confirm("Delete group?")) {

						PromotionGroupItemsTable.deleteGroup(cell);
						this.innerHTML = '<i class="fa fa-spinner fa-pulse fa-fw"></i>';
					}
				};
			
				del.setAttribute("class", "text-danger pl-3");
				edit.innerHTML = '<i class="fa fa-edit fa-fw"></i>';
				del.innerHTML = '<i class="fa fa-trash fa-fw"></i>';
				//ledger.innerHTML = '<i class="fa fa-print fa-fw"></i>';
				div.appendChild(edit);
				//div.appendChild(ledger);
				div.appendChild(del);
				return div;
			};*/
			PromotionGroupItemsTable.refresh = function(callback) {
				PromotionGroupItemsTable.showShortcutBanner();
				//console.log(this)
				this.sendJSON("../functions.php?action=getpromogroupitems",{})
				.then(function(response) {
					var groups = [];
					var data;
					var groupId=null;
					//console.log(response);
					for(var i=0;i<response.length;i++){
						var data=response[i];
						if(data.groupId!=groupId){
							groupId=data.groupId;
							var p=Object.clone(data);

							p._children = [];
							groups.push(p);	
						}
						else{
							data.groupName="";
							groups[groups.length - 1]._children.push(data);
						}
						 
					}

					PromotionGroupItemsTable.table.setData(groups);
						if (callback)
							callback();
						else
							PromotionGroupItemsTable.focus();
					});

				//this.table.setData("../functions.php?action=getallgroups")
					
			};

		/*	PromotionGroupItemsTable.deleteGroup = function(cell) {


				this.sendJSON("../functions.php?action=deletegroup&id=" + cell.getRow().getData().groupId, {})
					.then(function(response) {
						//console.log(response);
						//var obj = response;//JSON.parse(response);
						if (response.success) {
							cell.getRow().delete();
							//	PromotionGroupItemsTable.table.deleteRow(promoId);
						} else {
							alert("Failed to Delete....");
						}
					}).
				catch(function(err) {
					//	console.log("Exception Occured" + err);
				});


			};*/
		</script>


	</div>
</div>