<div id="ItemTrend" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>Item Trend</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">Product Name:</span>
                </div>
                <div style="display:inline-block; width:250px; position:relative;">

                    <input data-focus="" data-first-focus="" data-id="itemName" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getitemlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="Search by Product Name">
                </div>
                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">From</span>
                </div>
                <input data-focus="" class="form-control " style="max-width:180px" type="date" data-id="fromDate" value=<?php echo date('Y-m-d', strtotime('first day of January')); ?>>
                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">To</span>
                </div>
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d', strtotime('last day of December')); ?>>
            </div>
        </div>
        <div data-id="ItemsTrendContainer" class="mx-0 mt-1" style="height:460px; overflow-y:hide;"></div>
    </div>
</div>

<script>
    var ItemTrend = new DataForm("ItemTrend");

    ItemTrend.onRestoreInstanceState = function() {
        this.refresh(function() {
            ItemTrend.table.restoreScroll();
            ItemTrend.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    ItemTrend.init = function() {
        this.tabRef = SideBar.itemTrend;


        ItemTrend.table = new Tabulator(this.ItemsTrendContainer, {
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
                    title: "Month",
                    field: "mon",
                    width: 250,
                },
                {
                    title: "Total Sold",
                    field: "total",
                    width: 80,
                    hozAlign: "right"
                },

            ]
        });


        this.fromDate._onselect = function() {
            inputDate = new Date(ItemTrend.fromDate.value);

            var firstday = new Date(inputDate.getFullYear(), 0, 1);
            var lastday = new Date(inputDate.getFullYear(), 11, 31);
            ItemTrend.fromDate.value = moment(firstday, "YYYY-MM-DD").format("YYYY-MM-DD");
            ItemTrend.toDate.value = moment(lastday, "YYYY-MM-DD").format("YYYY-MM-DD");
            ItemTrend.notifyDataChanged();
            ItemTrend.refresh(function() {})
        };

        this.toDate._onselect = function() {
            ItemTrend.notifyDataChanged();
            ItemTrend.refresh(function() {})
        };

    };

    ItemTrend.refresh = function(callback) {
        var from = ItemTrend.fromDate.value;
        var to = ItemTrend.toDate.value;
        if (ItemTrend.itemName.selectedAutocompleteData)
            var id = ItemTrend.itemName.selectedAutocompleteData.id;
        else
            return;
        

        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=getitemtrend&id=" + id + "&from=" + from + "&to=" + to, {})
            .then(function(response) {

                if (response.status) {
                    ItemTrend.table.setData(response.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                ItemTrend.focus();
                            ItemTrend.notifyDataChanged(false);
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