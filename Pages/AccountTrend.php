<div id="AccountTrend" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>Performance</b> </div>
        </div>
        <div id="tabulator-controls" class="table-controls  hidden-xs">
            <div class="input-group btn-group-sm input-group-sm mb-0">
                <div class="input-group-prepend ml-0">
                    <span class="input-group-text">Account Name:</span>
                </div>
                <div style="display:inline-block; width:250px; position:relative;">
                    <input data-focus="" data-first-focus="" data-id="accountName" data-autocomplete-key="name" data-autocomplete-url="../functions.php?action=getaccountlistname&key=" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control form-control-sm" placeholder="Search by Product Name">
                </div>
            </div>
        </div>
        </br>
        <div class="row">
            <div style="height:250px; max-width:800px;" class="col-12 mt-1 border border-primary rounded my-2 p-1">
                <canvas data-id="AccountPerformanceContainer"></canvas>
            </div>

            <div style="height:230px;" class="col-6 mx-0 mt-1 border border-primary rounded my-2 p-1">
                <canvas data-id="TopVisitsAccountContainer"></canvas>
            </div>
            <div style="height:230px;" class="col-6 mx-0 mt-1 border border-primary rounded my-2 p-1">
                <canvas data-id="ToprevenueAccountContainer"></canvas>
            </div>
        </div>

    </div>
</div>

<script>
    var AccountTrend = new DataForm("AccountTrend");

    AccountTrend.onRestoreInstanceState = function() {
        this.refresh(function() {});
    }


    AccountTrend.init = function() {
        this.tabRef = SideBar.accountTrend;
        this.months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        this.chart = new Chart(AccountTrend.AccountPerformanceContainer, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue',
                    data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                    fill: false,
                    borderColor: 'red',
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


        this.accountName._onselect = function(data, b) {
            if (data != null) {
                AccountTrend.notifyDataChanged();
                AccountTrend.refresh(function() {})
            }

        }

    };

    AccountTrend.refresh = function(callback) {

        if (AccountTrend.accountName.selectedAutocompleteData)
            var id = AccountTrend.accountName.selectedAutocompleteData.id;
        else
            return;

        if (!this.hasDataChanged()) {
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        this.sendJSON("../functions.php?action=getaccounttrend&id=" + id, {})
            .then(function(response) {

                if (response.status) {
                    var len = response.data.length;
                    var _data = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
                    var _months = [];

                    var cMonth = (new Date()).getMonth();

                    for (var i = 0; i < len; i++) {
                        var _row = response.data[i];
                        _data[_row.mon - 1] = _row.total;
                    }
                    var __data = [];
                    for (var i = 0; i < 12; i++) {
                        cMonth++;
                        if (cMonth > 11)
                            cMonth = 0;
                        _months.push(AccountTrend.months[cMonth]);
                        __data.push(_data[cMonth]);
                    }

                    AccountTrend.chart.data.datasets[0].data = __data;
                    AccountTrend.chart.data.labels = _months;
                    AccountTrend.chart.update();

                } else
                    DataForm.showError(response.message);
            }).catch(function(e) {
                console.log(e)
            })
    };
</script>