<div id="TopAccounts" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>TopAccounts</b> </div>
        </div>
        <!--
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
        -->
        </br>

        <div class="row">
            <h6 class="col-6 text-center">Top Frequent Accounts</h6>
            <h6 class="col-6 text-center">Top Revenue Generating Accounts</h6>
        </div>
        <div class="row">

            <div style="height:500px;" class=" col-md-6 col-xm-12">
                <canvas data-id="topFrequentAccountsContainer" class="border border-primary rounded"></canvas>
            </div>
            <span Top Selling Products></span>
            <div style="height:500px; " class="col-md-6 col-xm-12">
                <canvas data-id="topRevenueAccountsContainer" class="border border-primary rounded"></canvas>
            </div>


        </div>

    </div>
</div>


<script>
    var TopAccounts = new DataForm("TopAccounts");

    TopAccounts.onRestoreInstanceState = function() {}


    TopAccounts.init = function() {
        this.tabRef = SideBar.topAccounts;
        this.backgroundColor = [
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)',
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
        ];
        this.borderColor = [
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
            'rgba(153, 102, 255, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(255, 99, 132, 1)',
            'rgba(54, 162, 235, 1)',
            'rgba(255, 206, 86, 1)',
            'rgba(75, 192, 192, 1)',
        ];


        this.chart = new Chart(TopAccounts.topFrequentAccountsContainer, {
            type: 'bar',
            data: {
                // labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                        type: 'bar',
                        label: 'Account Visits',
                        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        fill: false,
                        //tension:0.0,
                        backgroundColor: TopAccounts.backgroundColor,
                        borderColor: TopAccounts.borderColor,
                        borderWidth: 1
                    }

                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{

                        ticks: {
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 90,
                            // padding: 510,
                            // display:'top'
                            fontColor: "black",
                            fontSize: 14,
                        }
                    }]
                },


                tooltips: {
                    callbacks: {
                        title: (accounts, data) => {
                            var account = accounts[0]; // {}
                            return account.xLabel;
                        },
                        label: (account, data) => {
                            var revenue = " Visits : " + data.datasets[0].data[account.index];
                            return revenue;
                        },
                        afterLabel: function(account, data) {
                            var revenue = " Revenue : " + data.datasets[0].revenue[account.index];
                            return revenue;
                        }
                    },

                }

            }
        });

        this.chart2 = new Chart(this.topRevenueAccountsContainer, {
            type: 'bar',
            data: {
                // labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                        type: 'bar',
                        label: 'Account Revenue ',
                        data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        fill: false,
                        //tension:0.0,
                        backgroundColor: TopAccounts.backgroundColor,
                        borderColor: TopAccounts.borderColor,
                        borderWidth: 1
                    }

                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    },
                    xAxes: [{
                        ticks: {
                            autoSkip: false,
                            maxRotation: 90,
                            minRotation: 90,
                            fontColor: "black",
                            fontSize: 14,

                        }
                    }]
                },
                tooltips: {
                    callbacks: {
                        title: (accounts, data) => {
                            var account = accounts[0]; // {}
                            return account.xLabel;
                        },
                        label: (account, data) => {
                            var revenue = " Revenue : " + data.datasets[0].data[account.index];
                            return revenue;
                        },
                        afterLabel: function(account, data) {
                            var revenue = " Visits : " + data.datasets[0].visits[account.index];
                            return revenue;
                        }
                    },

                }

            }
        });




        /*
                this.fromDate._onselect = function() {
                    TopAccounts.notifyDataChanged();
                    TopAccounts.refresh(function() {});
                };

                this.toDate._onselect = function() {
                    TopAccounts.notifyDataChanged();
                    TopAccounts.refresh(function() {});
                };
                */

    };

    TopAccounts.refresh = function(callback) {
        //    var from = TopAccounts.fromDate.value;
        //   var to = TopAccounts.toDate.value;
        if (!this.hasDataChanged()) {
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=gettopaccounts", {})
            .then(function(response) {
                if (response.topBuyingFrequencyAccounts.status) {
                    var len = response.topBuyingFrequencyAccounts.data.length;
                    var _data = [];
                    var _labels = [];
                    var _rev = [];
                    var responseData = response.topBuyingFrequencyAccounts.data;
                    // console.log("response",responseData);
                    responseData.forEach((e) => {
                        _data.push(e.total);
                        _labels.push(e.name);
                        _rev.push(e.revenue);

                    });
                    TopAccounts.chart.data.datasets[0].data = _data;
                    TopAccounts.chart.data.datasets[0].revenue = _rev;
                    TopAccounts.chart.data.labels = _labels;
                    TopAccounts.chart.update();
                } else
                    DataForm.showError(response.topBuyingFrequencyAccounts.message);

                if (response.topRevenueAccounts.status) {
                    var len = response.topRevenueAccounts.data.length;
                    var _data = [];
                    var _labels = [];
                    var _visits = [];
                    var responseData = response.topRevenueAccounts.data;
                    responseData.forEach((e) => {
                        _data.push(e.revenue);
                        _labels.push(e.name);
                        _visits.push(e.total);

                    });
                    TopAccounts.chart2.data.datasets[0].data = _data;
                    TopAccounts.chart2.data.datasets[0].visits = _visits;
                    TopAccounts.chart2.data.labels = _labels;
                    TopAccounts.chart2.update();
                } else
                    DataForm.showError(response.topRevenueAccounts.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>