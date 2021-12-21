<div id="TopAccounts" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>TopAccounts</b> </div>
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
           
            <h6 class="col-6 text-center">Top Frequent Accounts</h6>
            <h6 class="col-6 text-center">Top Revenue Generating Accounts</h6>
        </div>
        <div class="row">

            <div data-id="tableContainerParent" class="col-6 mt-0">
                <div data-id="allTopAccountsContainer" class="mx-0 mt-1" style="height:485px; overflow-y:hide;"></div>
            </div>
            <span Top Selling Products></span>
            <div class="col-6" style="">
                <div data-id="allTopRevenueAccountsContainer" class="mx-0 mt-1" style="height:485px; overflow-y:hide;"></div>

            </div>


        </div>

    </div>
</div>


<script>
    var TopAccounts = new DataForm("TopAccounts");

    TopAccounts.onRestoreInstanceState = function() {
        this.refresh(function() {
            TopAccounts.table.restoreScroll();
            TopAccounts.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    TopAccounts.init = function() {
        this.tabRef = SideBar.topAccounts;


        TopAccounts.topBuyingFrequencyAccountsTable = new Tabulator(this.allTopAccountsContainer, {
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
                    title: "Account Name",
                    field: "name",
                    width:250,
                },
                {
                    title: "Visits",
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

        TopAccounts.topRevenueAccountsTable = new Tabulator(this.allTopRevenueAccountsContainer, {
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
                    title: "Account Name",
                    field: "name",
                    width: 250,
                },
                {
                    title: "Visits",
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
            TopAccounts.notifyDataChanged();
            TopAccounts.refresh(function() {});
        };

        this.toDate._onselect = function() {
            TopAccounts.notifyDataChanged();
            TopAccounts.refresh(function() {});
        };

    };

    TopAccounts.refresh = function(callback) {
        var from = TopAccounts.fromDate.value;
        var to = TopAccounts.toDate.value;
        if (!this.hasDataChanged()) {
            this.topBuyingFrequencyAccountsTable.redraw(true);
            this.topRevenueAccounts.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=gettopaccounts&from=" + from + "&to=" + to, {})
            .then(function(response) {
                if (response.topBuyingFrequencyAccounts.status) {
                    TopAccounts.topBuyingFrequencyAccountsTable.setData(response.topBuyingFrequencyAccounts.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                TopAccounts.focus();
                            TopAccounts.notifyDataChanged(false);
                        }).catch(function(e) {
                            console.log(e);
                        });
                } else
                    DataForm.showError(response.topBuyingFrequencyAccounts.message);
                if (response.topRevenueAccounts.status) {
                    TopAccounts.topRevenueAccountsTable.setData(response.topRevenueAccounts.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                TopAccounts.focus();
                            TopAccounts.notifyDataChanged(false);
                        }).catch(function(e) {
                            console.log(e);
                        });
                } else
                    DataForm.showError(response.topRevenueAccounts.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>