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

            <div style="height:500px;" class=" col-6 mx-0 mt-1  my-2 p-1">
                <canvas data-id="topSellingItemsContainer" class="border border-primary rounded"></canvas>
            </div>
            <span Top Selling Products></span>
            <div style="height:500px; " class="col-6 mx-0 mt-1 my-2 p-1">
                <canvas data-id="topRevenueItemsContainer"  class="border border-primary rounded"></canvas>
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
        this.borderColor =[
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


        this.chart = new Chart(TopItems.topSellingItemsContainer, {
            type: 'bar',
            data: {
               // labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    type: 'bar',
                    label: 'Items Sold ',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    fill: false,
                    //tension:0.0,
                    backgroundColor:TopItems.backgroundColor,
                    borderColor: TopItems.borderColor,
                    borderWidth: 1
                }
               
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    yAxes:[ {

                       ticks:{ beginAtZero: true}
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
                    title: (items, data) => {
                           var  item=items[0];    // {}
                            return item.xLabel; },
                    label: (item, data) =>{
                        var revenue=" Sold : "+data.datasets[0].data[item.index];
                        return   revenue;
                       },
                       afterLabel: function(item, data) {
                        var revenue=" Revenue : "+data.datasets[0].revenue[item.index];
                        return   revenue;
                        }  
                    },
                   
                }

            }
        });

        this.chart2 = new Chart(this.topRevenueItemsContainer, {
            responsive: true,
            maintainAspectRatio: false,
            type: 'bar',
            data: {
               // labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    type: 'bar',
                    label: 'Items Revenue ',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    fill: false,
                    //tension:0.0,
                    backgroundColor:TopItems.backgroundColor,
                    borderColor: TopItems.borderColor,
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
                    title: (items, data) => {
                           var  item=items[0];    // {}
                            return item.xLabel; },
                    label: (item, data) =>{
                        var revenue=" Revenue : "+data.datasets[0].data[item.index];
                        return   revenue;
                       },
                       afterLabel: function(item, data) {
                        var revenue=" Sold : "+data.datasets[0].sold[item.index];
                        return   revenue;
                        }  
                    },
                   
                }

            }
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
                console.log("Dt", response);
                if (response.topSellingItems.status) {

                    var len = response.topSellingItems.data.length;
                    var _data = [];
                    var _labels = [];
                    var _rev=[];
                    var responseData = response.topSellingItems.data;
                   // console.log("response",responseData);
                    responseData.forEach((e) => {
                        _data.push(e.total);
                        _labels.push(e.name);
                        _rev.push(e.revenue);

                    });
                    TopItems.chart.data.datasets[0].data = _data;
                    TopItems.chart.data.datasets[0].revenue = _rev;
                    TopItems.chart.data.labels = _labels;
                    TopItems.chart.update();
                  }
                 else
                    DataForm.showError(response.topSellingItems.message);

                if (response.topRevenueItems.status) {

                    var len = response.topRevenueItems.data.length;
                    var _data = [];
                    var _labels = [];
                    var _sold=[];
                    var responseData = response.topRevenueItems.data;
                    responseData.forEach((e) => {
                        _data.push(e.revenue);
                        _labels.push(e.name);
                        _sold.push(e.total);

                    });
                    TopItems.chart2.data.datasets[0].data = _data;
                    TopItems.chart2.data.datasets[0].sold = _sold;
                    TopItems.chart2.data.labels = _labels;
                    TopItems.chart2.update();

                } else
                    DataForm.showError(response.topRevenueItems.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>