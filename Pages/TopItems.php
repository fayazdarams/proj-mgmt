<div id="TopItems" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>TopItems</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">From</span>
                </div>
                <input data-focus="" data-first-focus="" class="form-control " style="max-width:180px" type="date" data-id="fromDate" value=<?php echo date('Y-m-d'); ?>>

                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">To</span>
                </div>
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>
            </div>
        </div>

        </br>

        <div class="row">
            <h6 class="col-6 text-center">Top Selling Products</h6>
            <h6 class="col-6 text-center">Top Revenue Generating Products</h6>
        </div>
        <div class="row">

            <div data-id="tableContainerParent" class="col-6 mt-0">
                <div data-id="allTopItemsContainer" class="mx-0 mt-1" style="height:460px; overflow-y:hide;"></div>
            </div>
            <span Top Selling Products></span>
            <div class="col-6" style="">
                <div data-id="allTopRevenueItemsContainer" class="mx-0 mt-1" style="height:460px; overflow-y:hide;"></div>

            </div>


        </div>

    </div>
</div>


<script>
    var TopItems = new DataForm("TopItems");

    TopItems.onRestoreInstanceState = function() {
        this.refresh(function() {
            TopItems.table.restoreScroll();
            TopItems.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    TopItems.init = function() {
        this.tabRef = SideBar.topItems;


        TopItems.topSellingItemsTable = new Tabulator(this.allTopItemsContainer, {
            layout: "fitColumns", //fit columns to width of table
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            columnDefaults: {
                headerSort: false,
            },
            //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
            dataTreeChildIndent: 75, //indent child rows by 15 px
            //  rowClick:function(e,row){ row.treeToggle();}, 
            columns: [ //Define Table Columns
                {
                    title: "Item Name",
                    field: "name",
                    width: 250,
                },
                {
                    title: "Total Sold",
                    field: "total",
                    width: 80,
                    hozAlign: "right"
                },
                {
                    title: "Total Revenue",
                    field: "revenue",
                    width: 170,
                    hozAlign: "right"
                }

            ]
        });

        TopItems.topRevenueItemsTable = new Tabulator(this.allTopRevenueItemsContainer, {
            layout: "fitColumns", //fit columns to width of table
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            columnDefaults: {
                headerSort: false,
            },
            //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
            dataTreeChildIndent: 75, //indent child rows by 15 px
            //  rowClick:function(e,row){ row.treeToggle();}, 
            columns: [ //Define Table Columns
                {
                    title: "Item Name",
                    field: "name",
                    width: 250,
                },
                {
                    title: "Total Sold",
                    field: "total",
                    width: 80,
                    hozAlign: "right"
                },
                {
                    title: "Total Revenue",
                    field: "revenue",
                    width: 170,
                    hozAlign: "right"
                }

            ]
        });

        this.fromDate._onselect = function() {
            TopItems.notifyDataChanged();
            TopItems.refresh(function() {});
        };

        this.toDate._onselect = function() {
            TopItems.notifyDataChanged();
            TopItems.refresh(function() {});
        };

    };

    TopItems.refresh = function(callback) {
        var from = TopItems.fromDate.value;
        var to = TopItems.toDate.value;
        if (!this.hasDataChanged()) {
            this.topSellingItemsTable.redraw(true);
            this.topRevenueItemsTable.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=gettopitems&from=" + from + "&to=" + to, {})
            .then(function(response) {

                if (response.topSellingItems.status) {
                    TopItems.topSellingItemsTable.setData(response.topSellingItems.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                TopItems.focus();
                            TopItems.notifyDataChanged(false);
                        }).catch(function(e) {
                            console.log(e);
                        });
                } else
                    DataForm.showError(response.topSellingItems.message);
                if (response.topRevenueItems.status) {
                    TopItems.topRevenueItemsTable.setData(response.topRevenueItems.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                TopItems.focus();
                            TopItems.notifyDataChanged(false);
                        }).catch(function(e) {
                            console.log(e);
                        });
                } else
                    DataForm.showError(response.topRevenueItems.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>