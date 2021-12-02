<div id="FootFallMonthly" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>FootFallMonthly</b> </div>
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
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d', strtotime('last day of December')); ?>>
                <div class="col" style="max-width:190px">
                    <select data-focus=" " class="form-control form-control-sm" data-id="option">
                        <option value=1>No of Customers</option>
                        <option value=2>Revenue</option>
                    </select>
                </div>
            </div>
        </div>
        <div id="allFootFallMonthlyContainer" data-focus="" tab-index="0" class="" style="">
        </div>

    </div>
</div>


<script>
    var FootFallMonthly = new DataForm("FootFallMonthly");

    FootFallMonthly.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    FootFallMonthly.onRestoreInstanceState = function() {
        this.refresh(function() {
            FootFallMonthly.table.restoreScroll();
            FootFallMonthly.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    FootFallMonthly.init = function() {
        this.tabRef = SideBar.FootFallMonthly;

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


        FootFallMonthly.table = new Tabulator("#allFootFallMonthlyContainer", {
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
                    width: 100,

                },
                {
                    title: "Jan",
                    field: "jan",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Feb",
                    field: "feb",
                    width: 75,
                    bottomCalc: "sum",
                },
                {
                    title: "Mar",
                    field: "mar",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Apr",
                    field: "apr",
                    width: 75,
                    bottomCalc: "sum"

                },
                {
                    title: "May",
                    field: "may",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Jun",
                    field: "jun",
                    width: 75,
                    bottomCalc: "sum"

                },
                {
                    title: "Jul",
                    field: "jul",
                    width: 75,
                    bottomCalc: "sum"
                },

                {
                    title: "Aug",
                    field: "aug",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Sep",
                    field: "sep",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Oct",
                    field: "oct",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Nov",
                    field: "nov",
                    width: 75,
                    bottomCalc: "sum"
                },
                {
                    title: "Dec",
                    field: "dec",
                    width: 75,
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
            inputDate = new Date(FootFallMonthly.fromDate.value);

            var firstday = new Date(inputDate.getFullYear(), 0, 1);
            var lastday = new Date(inputDate.getFullYear(), 11, 31);
            FootFallMonthly.fromDate.value = moment(firstday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFallMonthly.toDate.value = moment(lastday, "YYYY-MM-DD").format("YYYY-MM-DD");
            FootFallMonthly.notifyDataChanged();
            FootFallMonthly.refresh(function() {})
        };

        this.toDate._onselect = function() {
            FootFallMonthly.notifyDataChanged();
            FootFallMonthly.refresh(function() {})
        };
        this.option._onselect = function() {
            FootFallMonthly.notifyDataChanged();
            FootFallMonthly.refresh(function() {});
            FootFallMonthly.table.focus();
        };
    };


    FootFallMonthly.refresh = function(callback) {
        var from = FootFallMonthly.fromDate.value;
        var to = FootFallMonthly.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=getfootfallmonthlylist&from=" + from + "&to=" + to, {})
            .then(function(response) {
                if (response.status) {
                    var data = FootFallMonthly.table.getData();
                    data.forEach((r) => {
                        r.jan = r.feb = r.mar = r.apr = r.may = r.jun = r.jul = r.aug = r.sep = r.oct = r.nov = r.dec = "";
                    });
                    var _i;
                    var _r;
                    var rest = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];

                    response.data.forEach(function(row) {
                        _i = row.Hour - 2;
                        if (FootFallMonthly.option.value == 1) {
                            var value = row.numberOfcustomers;
                        } else {
                            value = row.amount;
                        }
                      //  console.log(value);
                        if (_i >= 0) {
                            _r = data[_i];
                            if (row.month == 1)
                                _r.jan = value;
                            if (row.month == 2)
                                _r.feb = value;
                            if (row.month == 3)
                                _r.mar = value;
                            if (row.month == 4)
                                _r.apr = value;
                            if (row.month == 5)
                                _r.may = value;
                            if (row.month == 6)
                                _r.jun = value;
                            if (row.month == 7)
                                _r.jul = value;
                            if (row.month == 8)
                                _r.aug = value;
                            if (row.month == 9)
                                _r.sep = value;
                            if (row.month == 10)
                                _r.oct = value;
                            if (row.month == 11)
                                _r.nov = value;
                            if (row.month == 12)
                                _r.dec = value;
                        } else {
                            rest[row.month - 1] = Number(rest[row.month - 1]) + Number(row.numberOfcustomers);
                        }

                    });
                    rest[0] ? data[0].jan = rest[0] : "";
                    rest[1] ? data[0].feb = rest[1] : "";
                    rest[2] ? data[0].mar = rest[2] : "";
                    rest[3] ? data[0].apr = rest[3] : "";
                    rest[4] ? data[0].may = rest[4] : "";
                    rest[5] ? data[0].jun = rest[5] : "";
                    rest[6] ? data[0].jul = rest[6] : "";
                    rest[7] ? data[0].aug = rest[7] : "";
                    rest[8] ? data[0].sep = rest[8] : "";
                    rest[9] ? data[0].oct = rest[9] : "";
                    rest[10] ? data[0].nov = rest[10] : "";
                    rest[11] ? data[0].dec = rest[11] : "";
                    rest[12] ? data[0].dec = rest[12] : "";
                    for (i = 0; i < 10; i++) {
                        data[i].total = Number(data[i].jan) +
                            Number(data[i].feb) +
                            Number(data[i].mar) +
                            Number(data[i].apr) +
                            Number(data[i].may) +
                            Number(data[i].jun) +
                            Number(data[i].jul) +
                            Number(data[i].aug) +
                            Number(data[i].sep) +
                            Number(data[i].oct) +
                            Number(data[i].nov) +
                            Number(data[i].dec)
                    }
                    FootFallMonthly.table.setData(data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                FootFallMonthly.focus();
                            FootFallMonthly.notifyDataChanged(false);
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