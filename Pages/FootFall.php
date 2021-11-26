<div id="FootFall" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>FootFall</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">From</span>
                </div>
                <input data-focus="" data-first-focus="" class="form-control " style="" type="date" data-id="fromDate" value=<?php echo date('Y-m-d'); ?>>

                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">To</span>
                </div>
                <input data-focus="" class="form-control" style="" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>
            </div>
        </div>
        <div id="allFootFallContainer" data-focus="" tab-index="0" class="" style="">
        </div>


    </div>
</div>


<script>
    var FootFall = new DataForm("FootFall");

    FootFall.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    FootFall.onRestoreInstanceState = function() {
        this.refresh(function() {
            FootFall.table.restoreScroll();
            FootFall.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    FootFall.init = function() {
        this.tabRef = SideBar.FootFall;
        FootFall.table = new Tabulator("#allFootFallContainer", {
            layout: "fitColumns", //fit columns to width of table
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            height: 340,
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
                    title: "Time Interval",
                    field: "timeInterval",
                    width: 120,
                },
                {
                    title: "Mon",
                    field: "mon",
                    width: 90,
                    bottomCalc: "sum"
                },
                {
                    title: "Tue",
                    field: "tue",
                    width: 90,
                    bottomCalc: "sum",
                },
                {
                    title: "Wed",
                    field: "wed",
                    width: 90,
                    bottomCalc: "sum"
                },
                {
                    title: "Thu",
                    field: "thu",
                    width: 90,
                    bottomCalc: "sum"

                },
                {
                    title: "Fri",
                    field: "fri",
                    width: 90,
                    bottomCalc: "sum"
                },
                {
                    title: "Sat",
                    field: "sat",
                    width: 90,
                    bottomCalc: "sum"

                },
                {
                    title: "Sun",
                    field: "sun",
                    width: 90,
                    bottomCalc: "sum"
                },
                {
                    title: "Total",
                    field: "total",
                    bottomCalc: "sum"
                }
            ]

        });


        this.fromDate._onselect = function() {
            inputDate = new Date(FootFall.fromDate.value);
            if (inputDate.getDay() !=0)
                var firstday = new Date(inputDate.setDate(inputDate.getDate() - inputDate.getDay() + 1));
            else
                var firstday = new Date(inputDate.setDate(inputDate.getDate() - 6 ));
            var lastday = new Date(inputDate.setDate(inputDate.getDate() - inputDate.getDay() + 7));
            FootFall.fromDate.value = moment(firstday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFall.toDate.value = moment(lastday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFall.notifyDataChanged();
            FootFall.refresh(function() {})
        };

        this.toDate._onselect = function() {
            FootFall.notifyDataChanged();
            FootFall.refresh(function() {})
        };
        // this.fromDate=

    };


    FootFall.refresh = function(callback) {
        console.log("I am Here");
        var rows = [];
        var timeInterval = ["06:00-08:00", "08:00-10:00", "10:00-12:00", "12:00-14:00", "14:00-16:00", "16:00-18:00", "18:00-20:00", "20:00-22:00", "22:00-24:00"];
        timeInterval.forEach(function(d) {
            rows.push({
                timeInterval: d,
                mon: 100,
                tue: 150,
                wed: 200,
                thu: 250,
                fri: 300,
                sat: 350,
                sun: 400,
                total: 1750
            });
        });
        this.table.setData(rows);
        return;

        var from = FootFall.fromDate.value;
        var to = FootFall.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }

        this.sendJSON("../functions.php?action=getFootFalllist&from=" + from + "&to=" + to, {})
            .then(function(response) {
                if (response.status) {
                    var data = response.data;
                    data.forEach((r) => {
                        r.searchDate = moment(r.date, "YYYY-MM-DD").format("DD-MMM-YYYY");
                    });
                    FootFall.table.setData(response.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                FootFall.focus();
                            FootFall.notifyDataChanged(false);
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