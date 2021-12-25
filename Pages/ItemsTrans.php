<div id="ItemsTrans" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ItemsTrans</b> </div>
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
                        <option value=2>Sale Return</option>
                        <option value=3>Purchase</option>
                        <option value=4>Purchase Return</option>
                    </select>
                </div>

                <input class="form-control form-control-sm" data-id="searchOnItem" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Item Name">
                                                   
                <div class="col" style="">
                <input class="form-control form-control-sm" data-id="searchOnAccount" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Account Name">
                </div>

            </div>
        </div>
        <div id="allItemsTransContainer" data-focus="" tab-index="0" class="" style="">
        </div>

    </div>
</div>


<script>
    var ItemsTrans = new DataForm("ItemsTrans");


    ItemsTrans.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    ItemsTrans.onRestoreInstanceState = function() {
        this.refresh(function() {
            ItemsTrans.table.restoreScroll();
            ItemsTrans.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    ItemsTrans.init = function() {
        this.tabRef = SideBar.ItemsTrans;


        ItemsTrans.table = new Tabulator("#allItemsTransContainer", {
            layout: "fitColumns", //fit columns to width of table
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            height: 490,
            dataTree: true,
            dataTreeStartExpanded: true,
            selectable: 1,
            columnDefaults: {
                headerSort: false,
            },
            //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
            dataTreeChildIndent: 75, //indent child rows by 15 px
            //  rowClick:function(e,row){ row.treeToggle();}, 
            columns: [ //Define Table Columns

                {
                    title: "VchrNo",
                    field: "id",
                    headerSort: true,
                    sorter: "string",
                    hozAlign: "left"
                },
                {
                    title: "Date",
                    field: "date",
                    headerSort: true,
                    sorter: "string", // remove the formatter to achieve smooth rendering
                    formatter: function(cell, formatterParams, onRendered) {
                        if (cell.getValue())
                            return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
                        else
                            return "";
                    },
                },
                {
                    title: "Account",
                    field: "accountName",
                    headerSort: true,
                    sorter: "string"
                },
                {
                    title: "Item",
                    field: "itemName",
                    headerSort: true,
                    sorter: "string"
                },
                {
                    title: "Quantity",
                    field: "quantity",
                    bottomCalc: "sum"
                },
                {
                    title: "Total",
                    field: "total",
                    bottomCalc: "sum"
                },
            ]
        });



        this.searchOnItem.oninput = function() {
            var searchOnItemVal = ItemsTrans.searchOnItem.value.trim();
            var searchOnAccountVal = ItemsTrans.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemsTrans.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemsTrans.table.setFilter("itemName", "like", val);
            else
                ItemsTrans.table.clearFilter();
        }



        this.searchOnAccount.oninput = function() {
            var searchOnItemVal = ItemsTrans.searchOnItem.value.trim();
            var searchOnAccountVal = ItemsTrans.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemsTrans.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemsTrans.table.setFilter("itemName", "like", val);
            else
                ItemsTrans.table.clearFilter();
        }


        this.table.setRowSelectListener(function(row) {
            var rowData = row.getData();
            var type = rowData.type.toLowerCase();
            if (type == "sale")
                showSalesForm(rowData.id);
            else if (type == "purc")
                showPurchaseForm(rowData.id);

        });

        this.fromDate._onselect = function() {
            ItemsTrans.notifyDataChanged();
            ItemsTrans.refresh(function() {});
        };

        this.toDate._onselect = function() {
            ItemsTrans.notifyDataChanged();
            ItemsTrans.refresh(function() {});
        };


        this.dataType.onchange = function() {
            ItemsTrans.notifyDataChanged();
            ItemsTrans.refresh(function() {})
        };

    };

    ItemsTrans.refresh = function(callback) {
        var from = ItemsTrans.fromDate.value;
        var to = ItemsTrans.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        if (this.dataType.value == 1) // Sale 
            $ac = "../functions.php?action=getsalesreturnlist&from=" + from + "&to=" + to + "&type=" + 1;
        else if (this.dataType.value == 2) // Sale return
            $ac = "../functions.php?action=getsalesreturnlist&from=" + from + "&to=" + to + "&type=" + 2;
        else if (this.dataType.value == 3) // Purchase
            $ac = "../functions.php?action=getpurchasereturnlist&from=" + from + "&to=" + to + "&type=" + 1;
        else if (this.dataType.value == 4) // Purchase return
            $ac = "../functions.php?action=getpurchasereturnlist&from=" + from + "&to=" + to + "&type=" + 2;

        this.sendJSON($ac, {})
            .then(function(response) {
                if (response.status) {
                    ItemsTrans.table.setData(response.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                ItemsTrans.focus();
                            ItemsTrans.notifyDataChanged(false);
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