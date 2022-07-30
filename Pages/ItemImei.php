<div id="_ItemImei" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ItemImei</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">From</span>
                </div>
                <input data-focus="" data-first-focus="" class="form-control " style="max-width:180px" type="date" data-id="fromDate" value=<?php echo date('Y-m-d', strtotime('first day of January')); ?>>

                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">To</span>
                </div>
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>

                <div class="col" style="max-width:190px">
                    <select data-focus=" " class="form-control form-control-sm" data-id="dataType">
                        <option value=1>Sale</option>
                        <option value=2>Purchase</option>
                    </select>
                </div>

                <input class="form-control form-control-sm" data-id="searchOnItem" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Item Name">
                                                   
                <div class="col" style="">
                <input class="form-control form-control-sm" data-id="searchOnAccount" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Name">
                </div>

            </div>

            
        </div>
        <div id="allItemImeiContainer" data-focus="" tab-index="0" class="" style="">
        </div>
                 <div class="row p-0">
					<div class="col-9"></div>
					<div class="col-3">
						<button data-id="print" type="button" class="fw btn btn-sm btn-success py-1 float-right"><i class="fa fa-print faw"></i>&nbsp;Print</button>
					</div>
				</div>
    </div>
</div>


<script>
    var ItemImei = new DataForm("_ItemImei");


    ItemImei.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    ItemImei.onRestoreInstanceState = function() {
        this.refresh(function() {
            ItemImei.table.restoreScroll();
            ItemImei.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    ItemImei.init = function() {
        this.tabRef = SideBar.itemImei;
        var _this=this;
       
        this.print.onclick = function(e) {
			_this.table.print(false, true);
		};


         _this.table = new Tabulator("#allItemImeiContainer", {
            layout: "fitColumns", //fit columns to width of table
            printAsHtml:true,
            printStyled:true,
            printRowRange:'active',
    		printHeader: function(){
                var from= moment(_this.fromDate.value, "YYYY-MM-DD").format("DD-MMM-YYYY");
                var to=  moment(_this.toDate.value, "YYYY-MM-DD").format("DD-MMM-YYYY");
                var h=document.createElement("div"); 
                 h.setAttribute("style", "display:flex; flex-direction:column;");
                 h.innerHTML='<div style="text-align:center;"><h3>IMEI List</h3></div>';
                 h.innerHTML+='<div style="flex:1; text-align:center; margin-bottom:7px;"> From: '+ from +' &nbsp;&nbsp;To: '+to+'</div>'; 
                 
                 return h; 
            } ,
    		//printFooter:"<h2>Example Table Footer<h2>",
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            height: 490,
            //dataTree: true,
           // dataTreeStartExpanded: true,
            selectable: 1,
            columnDefaults: {
                headerSort: false,
            },
            //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
            dataTreeChildIndent: 75, //indent child rows by 15 px
            //  rowClick:function(e,row){ row.treeToggle();}, 
            columns: [ //Define Table Columns

               
                {
                    title: "Imei1",
                    field: "imei1",
                    headerSort: false,
                },
                
                {
                    title: "Imei2",
                    field: "imei2",
                    headerSort: false,
                },
                
                {
                    title: "ItemName",
                    field: "itemName",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "Party",
                    field: "accountName",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "PhoneNumber",
                    field: "phoneNumber",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "aadharNumber",
                    field: "aadharNumber",
                    headerSort: true,
                    sorter: "string"
                },
              {
                    title: "Date",
                    field: "transactionDate",
                    headerSort: true,
                    sorter: "string", // remove the formatter to achieve smooth rendering
                  //  width:100,
                    formatter: function(cell, formatterParams, onRendered) {
                        if (cell.getValue())
                            return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
                        else
                            return "";
                    },
                },
            ]
        });


        this.searchOnItem.oninput = function() {
            var searchOnItemVal = ItemImei.searchOnItem.value.trim();
            var searchOnAccountVal = ItemImei.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemImei.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemImei.table.setFilter("itemName", "like", val);
            else
                ItemImei.table.clearFilter();
        }



        this.searchOnAccount.oninput = function() {
            var searchOnItemVal = ItemImei.searchOnItem.value.trim();
            var searchOnAccountVal = ItemImei.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemImei.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemImei.table.setFilter("itemName", "like", val);
            else
                ItemImei.table.clearFilter();
        }


       /* this.table.setRowSelectListener(function(row) {
            var rowData = row.getData();
            var type = rowData.type.toLowerCase();
            if (type == "sale")
                showSalesForm(rowData.id);
            else if (type == "purc")
                showPurchaseForm(rowData.id);

        });
        */

        this.fromDate._onselect = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {});
        };

        this.toDate._onselect = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {});
        };


        this.dataType.onchange = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {})
        };

    };

    ItemImei.refresh = function(callback) {
        var from = ItemImei.fromDate.value;
        var to = ItemImei.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        if (this.dataType.value == 1) // Sale 
            $ac = "../functions.php?action=getsalesimeilist&from=" + from + "&to=" + to ;
        else if (this.dataType.value == 2) // Purchase
            $ac = "../functions.php?action=getpurchaseimeilist&from=" + from + "&to=" + to ;
        

        this.sendJSON($ac, {})
            .then(function(response) {
                if (response.status) {
                    ItemImei.table.setData(response.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                ItemImei.focus();
                            ItemImei.notifyDataChanged(false);
                        }).catch(function(e) {
                            console.log(e);
                        });
                } else
                    DataForm.showError(response.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>