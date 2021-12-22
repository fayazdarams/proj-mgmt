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
        <div  style="height:800px; width:500px;" class="mx-0 mt-1">
        <canvas data-id="ItemsTrendContainer"  ></canvas>
        </div>
    </div>
</div>

<script>
    var ItemTrend = new DataForm("ItemTrend");

    ItemTrend.onRestoreInstanceState = function() {
        this.refresh(function() {
          //  ItemTrend.table.restoreScroll();
           // ItemTrend.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    ItemTrend.init = function() {
        this.tabRef = SideBar.itemTrend;
        this.months=['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        /*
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

     */

    console.log( moment().add(1, 'months').format('MMM') ) ;

    this.chart=   new Chart( ItemTrend.ItemsTrendContainer, {
                                    type: 'line',
                                    data: {
                                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                                        datasets: [{
                                            label: 'Items Sold ',
                                            data: [0, 0, 0, 0, 0, 0,0,0,0,0,0,0],
                                            fill:false, 
                                            //tension:0.0,
                                          //  backgroundColor: 
                                           //     'rgba(255, 99, 132, 0.0)'
                                           // ,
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
                                        scales: {
                                            y: {
                                                beginAtZero: true
                                            }
                                        }
                                    }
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
         //   this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        
        this.sendJSON("../functions.php?action=getitemtrend&id=" + id + "&from=" + from + "&to=" + to, {})
            .then(function(response) {

                if (response.status) {

                  // console.log(response.data);  
                   var len=response.data.length;
                   var _data=[0,0,0,0,0,0,0,0,0,0,0,0];
                   var _months=[];

                   var cMonth= 4; // (new Date()).getMonth();

                    for(var i=0;i<len;i++){
                        var _row=response.data[i];
                        _data[_row.mon-1]=_row.total;
                       // _months[_row.mon-1]=_row.mon;
                    }
                   
                     for(var i=0;i<12;i++){
                        cMonth++; 
                        if(cMonth>11)
                             cMonth=0; 
                       
                        _months.push(ItemTrend.months[cMonth]);
                         
                           
                     }

                    ItemTrend.chart.data.datasets[0].data=_data;
                    ItemTrend.chart.data.labels=_months;
                    ItemTrend.chart.update();
                   
                    /*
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
                        */

                } else
                    DataForm.showError(response.message);
            }).catch(function(e) {
                console.log(e)
            })


    };
</script>