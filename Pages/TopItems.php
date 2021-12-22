<div id="TopItems" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>TopItems</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
            </div>
        </div>

        </br>

        <div class="row">
            <h6 class="col-6 text-center">Top Selling Products</h6>
            <h6 class="col-6 text-center">Top Revenue Generating Products</h6>
        </div>
        <div class="row">

            <div style="height:250px;" class=" col-6 mx-0 mt-1 border border-primary rounded my-2 p-1">
                <canvas data-id="topSellingItemsContainer"></canvas>
            </div>

            <span Top Selling Products></span>
            <div style="height:250px; " class="col-6 mx-0 mt-1 border border-primary rounded  my-2 p-1">
                <canvas data-id="topRevenueItemsContainer"></canvas>
            </div>

        </div>

    </div>
</div>


<script>
    var TopItems = new DataForm("TopItems");

    TopItems.onRestoreInstanceState = function() {
        this.refresh(function() {
            //  TopItems.table.restoreScroll();
            //TopItems.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    TopItems.init = function() {
        this.tabRef = SideBar.topItems;
        this.months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];


        this.chart = new Chart(TopItems.topSellingItemsContainer, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Items Sold ',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    fill: false,
                    //tension:0.0,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.5)',
                         'rgba(54, 162, 235, 0.5)',
                         'rgba(255, 206, 86, 0.5)',
                         'rgba(75, 192, 192, 0.5)',
                         'rgba(153, 102, 255, 0.5)',
                         'rgba(255, 159, 64, 0.5)',
                         'rgba(255, 99, 132, 0.5)',
                         'rgba(54, 162, 235, 0.5)',
                         'rgba(255, 206, 86, 0.5)',
                         'rgba(75, 192, 192, 0.5)',
                      ],
                    borderColor:  [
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
                      ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                 maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    },
                    xAxes: [
                                                    {
                                                    ticks: {
                                                        autoSkip: false,
                                                        maxRotation: 90,
                                                        minRotation: 90,
                                                        //padding: -110,
                                                       //display:'top'
                                                    }
                                                    }
                                                ]
                }
            }
        });

        this.chart2 = new Chart(TopItems.topRevenueItemsContainer, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Items Sold ',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    fill: false,
                    //tension:0.0,
                      backgroundColor: [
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
                      ],
                    borderColor: 'red',
                    /*
                     borderColor: [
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
                         'rgba(153, 102, 255, 1)',
                         'rgba(255, 159, 64, 1)'
                     ],  */
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                 maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });  


    };

    TopItems.refresh = function(callback) {
        if (!this.hasDataChanged()) {
            if (callback)
                callback();
            else
                this.focus();
            return;
        }

        this.sendJSON("../functions.php?action=gettopitems", {})
            .then(function(response) {
                console.log("Dt",response);
                if (response.topSellingItems.status) {

                    var len = response.topSellingItems.data.length;
                    var _data = [];
                    var _labels = [];
                    var responseData=response.topSellingItems.data;
                    responseData.forEach((e)=>{
                        _data.push(e.total);
                        _labels.push(e.name);
                        
                    });
                    TopItems.chart.data.datasets[0].data = _data;
                    TopItems.chart.data.labels = _labels;
                    TopItems.chart.update();

                } else
                    DataForm.showError(response.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>