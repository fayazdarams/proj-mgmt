<div id="FootFallDaily" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>FootFallDaily</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">From</span>
                </div>
                <input data-focus="" data-first-focus="" class="form-control " style="max-width:180px" type="date" data-id="fromDate" value=<?php echo date('Y-m-d', strtotime('monday this week')); ?>>

                <div class="input-group-prepend ml-2">
                    <span class="input-group-text">To</span>
                </div>
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d', strtotime('sunday this week')); ?>>
                <div class="col" style="max-width:190px">
                    <select data-focus=" " class="form-control form-control-sm" data-id="dataType">
                        <option value=1>No of Customers</option>
                        <option value=2>Revenue</option>
                    </select>
                </div>
            </div>
        </div>
        <div id="allFootFallDailyContainer" data-focus="" tab-index="0" class="" style="">
        </div>

    </div>
</div>


<script>
    var FootFallDaily = new DataForm("FootFallDaily");

    FootFallDaily.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    FootFallDaily.onRestoreInstanceState = function() {
        this.refresh(function() {
            FootFallDaily.table.restoreScroll();
            FootFallDaily.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    FootFallDaily.init = function() {
        this.tabRef = SideBar.FootFallDaily;

        var rows = [{
                timeInterval: "00:00-06:00"
            },
            {
                timeInterval: "06:00-08:00"
            },
            {
                timeInterval: "08:00-10:00"
            },
            {
                timeInterval: "10:00-12:00"
            },
            {
                timeInterval: "12:00-14:00"
            },
            {
                timeInterval: "14:00-16:00"
            },
            {
                timeInterval: "16:00-18:00"
            },
            {
                timeInterval: "18:00-20:00"
            },
            {
                timeInterval: "20:00-22:00"
            },
            {
                timeInterval: "22:00-24:00"
            }

        ]


        FootFallDaily.table = new Tabulator("#allFootFallDailyContainer", {
            layout: "fitColumns", //fit columns to width of table
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            height: 370,
            dataTree: true,
            dataTreeStartExpanded: true,
            selectable: 1,
            data: rows,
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
                    bottomCalc: "sum",
                    formatter: function(cell, formatterParams, onRendered) {
                        if (cell.getValue())
                            return cell.getValue();
                        else
                            return "";
                    },

                }
            ]

        });

        this.table.setRowSelectListener(function(row) {});

        this.fromDate._onselect = function() {
            inputDate = new Date(FootFallDaily.fromDate.value);
            if (inputDate.getDay() != 0)
                var firstday = new Date(inputDate.setDate(inputDate.getDate() - inputDate.getDay() + 1));
            else
                var firstday = new Date(inputDate.setDate(inputDate.getDate() - 6));
            var lastday = new Date(inputDate.setDate(inputDate.getDate() - inputDate.getDay() + 7));
            FootFallDaily.fromDate.value = moment(firstday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFallDaily.toDate.value = moment(lastday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFallDaily.notifyDataChanged();
            FootFallDaily.refresh(function() {})
        };

        this.toDate._onselect = function() {
            FootFallDaily.notifyDataChanged();
            FootFallDaily.refresh(function() {})
        };


        this.dataType.onchange = function() {
            FootFallDaily.notifyDataChanged();
            FootFallDaily.refresh(function() {})
        };

    };

    FootFallDaily.refresh = function(callback) {
        var from = FootFallDaily.fromDate.value;
        var to = FootFallDaily.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=getfootfalldailylist&from=" + from + "&to=" + to, {})
            .then(function(response) {
                if (response.status) {
                    console.log(response);
                    var data = FootFallDaily.table.getData();
                    data.forEach((r) => {
                        r.mon = r.tue = r.wed = r.thu = r.fri = r.sat = r.sun = "";
                    });
                    var _i;
                    var _r;
                    var rest = [0, 0, 0, 0, 0, 0, 0];

                    response.data.forEach(function(row) {
                        _i = row.Hour - 2;
                        if (FootFallDaily.dataType.value == 1) {
                            var value = row.numberOfcustomers;
                        } else 
                            value = row.amount;
                       
                        if (_i >= 0) {
                            _r = data[_i];
                            if (row.Day == 0)
                                _r.mon = value;
                            if (row.Day == 1)
                                _r.tue = value;
                            if (row.Day == 2)
                                _r.wed = value;
                            if (row.Day == 3)
                                _r.thu = value;
                            if (row.Day == 4)
                                _r.fri = value;
                            if (row.Day == 5)
                                _r.sat = value;
                            if (row.Day == 6)
                                _r.sun = value;
                        } else {
                            rest[row.Day] = Number(rest[row.Day]) + Number(value);
                        }

                    });
                    rest[0] ? data[0].mon = rest[0] : "";
                    rest[1] ? data[0].tue = rest[1] : "";
                    rest[2] ? data[0].wed = rest[2] : "";
                    rest[3] ? data[0].thu = rest[3] : "";
                    rest[4] ? data[0].fri = rest[4] : "";
                    rest[5] ? data[0].sat = rest[5] : "";
                    rest[6] ? data[0].sun = rest[6] : "";
                    for (i = 0; i < 10; i++) {
                        data[i].total = Number(data[i].mon) +
                            Number(data[i].tue) +
                            Number(data[i].wed) +
                            Number(data[i].thu) +
                            Number(data[i].fri) +
                            Number(data[i].sat) +
                            Number(data[i].sun);
                    }

                    console.log(data);

                    FootFallDaily.table.setData(data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                FootFallDaily.focus();
                            FootFallDaily.notifyDataChanged(false);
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