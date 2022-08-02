<div id="_ItemImei" class="py-1" style="height:100%;">
    <div class="container shadow card px-4 pb-2 pt-1 form-border">
        <div class="row mb-0" style="">
            <div class="col-12 text-center  text-primary" style="font-size:1.2em; "> <b>ItemImei</b> </div>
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
                <input data-focus="" class="form-control" style="max-width:180px" type="date" data-id="toDate" value=<?php echo date('Y-m-d'); ?>>

                <div class="col" style="max-width:190px">
                    <select data-focus=" " class="form-control form-control-sm" data-id="dataType">
                        <option value=1>Sale</option>
                        <option value=2>Purchase</option>
                    </select>
                </div>
               
                <div class="input-group-append" style="border-left: 1px solid #9f9ffb;">
					<div type="button" class="input-group-text btn-outline-secondary " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						<i class="fa fa-angle-down fa-fw"></i>
					</div>
					<div class="dropdown-menu p-0 shadow" data-id="searchBy" style="border-left: 1px solid #9f9ffb;">
						<a class="dropdown-item pl-2" onclick="ItemImei.toggleSearchBy(this,'imei')" data-toggle="modal" href="#"><i class="fa fa-barcode fa-fw"></i> IMEI </a>
						<a class="dropdown-item pl-2" onclick="ItemImei.toggleSearchBy(this,'accountName')" data-toggle="modal" href="#"><i class="fa fa-user fa-fw"></i> Party Name </a>
						<a class="dropdown-item pl-2" onclick="ItemImei.toggleSearchBy(this,'itemName')" data-toggle="modal" href="#"><i class="fa fa-receipt fa-fw"></i> Item name</a>
					</div>
				</div>
				<input data-id="search" data-focus="" autocomplete="google-stop-doing-this" style="max-width:300px;" type="text" class="form-control" placeholder="Search by Name">
            </div>
        </div>
        <div id="allItemImeiContainer" data-focus="" tab-index="0" class="" style="">
        </div>
                 <div class="row p-0">
					<div class="col-9"></div>
					<div class="col-3">
						<button data-id="print" type="button" class="fw btn btn-sm btn-success py-1 float-right"><i class="fa fa-print faw"></i>&nbsp;Print</button>
					</div>
				</div>
    </div>
</div>


<script>
    var ItemImei = new DataForm("_ItemImei");

    ItemImei.FILTER_MAP = {
		"imei": "Search by IMEI",
		//"imei2": "Search by IMEI2",
		"accountName": "Search by Party Name",
		"itemName": "Search by Item name"
	};


    ItemImei.onSaveInstanceState = function() {
        this.table.saveScroll();
    }

    ItemImei.onRestoreInstanceState = function() {
        this.refresh(function() {
            ItemImei.table.restoreScroll();
            ItemImei.table.focus();
        });
        // this.table.setVerticalScroll(Number(this.vs));
    }


    ItemImei.toggleSearchBy = function(t, filter) {
		this.FILTER_NAME = filter;
		this.search.setAttribute("placeholder", this.FILTER_MAP[filter]);
		this.search.value = "";
		ItemImei.table.clearFilter();
        this.search.focus();
        this.search.oninput();
	}


    ItemImei.init = function() {
        this.tabRef = SideBar.itemImei;
        var _this=this;
       
        this.print.onclick = function(e) {
			_this.table.print(false, true);
		};


         _this.table = new Tabulator("#allItemImeiContainer", {
            layout: "fitColumns", //fit columns to width of table
            printAsHtml:true,
            printStyled:true,
            printRowRange:'active',
    		printHeader: function(){
                var from= moment(_this.fromDate.value, "YYYY-MM-DD").format("DD-MMM-YYYY");
                var to=  moment(_this.toDate.value, "YYYY-MM-DD").format("DD-MMM-YYYY");
                var h=document.createElement("div"); 
                 h.setAttribute("style", "display:flex; flex-direction:column;");
                 h.innerHTML='<div style="text-align:center;"><h3>IMEI List</h3></div>';
                 h.innerHTML+='<div style="flex:1; text-align:center; margin-bottom:7px;"> From: '+ from +' &nbsp;&nbsp;To: '+to+'</div>'; 
                 
                 return h; 
            } ,
    		//printFooter:"<h2>Example Table Footer<h2>",
            placeholder: "No Data....",
            //  pagination:"local",       //paginate the data
            paginationSize: 14, //allow 7 rows per page of data
            height: 490,
            //dataTree: true,
           // dataTreeStartExpanded: true,
           // selectable: 1,
            columnDefaults: {
                headerSort: false,
            },
            //dataTreeBranchElement:"<img class='branch-icon' src='/branch.png'/>", //show image for branch element
            dataTreeChildIndent: 75, //indent child rows by 15 px
            //  rowClick:function(e,row){ row.treeToggle();}, 
            columns: [ //Define Table Columns

               
                {
                    title: "Imei1",
                    field: "imei1",
                    headerSort: false,
                },
                
                {
                    title: "Imei2",
                    field: "imei2",
                    headerSort: false,
                },
                
                {
                    title: "ItemName",
                    field: "itemName",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "Party",
                    field: "accountName",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "PhoneNumber",
                    field: "phoneNumber",
                    headerSort: true,
                    sorter: "string"
                },

                {
                    title: "aadharNumber",
                    field: "aadharNumber",
                    headerSort: true,
                    sorter: "string"
                },
              {
                    title: "Date",
                    field: "transactionDate",
                    headerSort: true,
                    sorter: "string", // remove the formatter to achieve smooth rendering
                  //  width:100,
                    formatter: function(cell, formatterParams, onRendered) {
                        if (cell.getValue())
                            return moment(cell.getValue(), "YYYY-MM-DD").format("DD-MMM-YYYY");
                        else
                            return "";
                    },
                },
            ]
        });

/*
        this.searchOnItem.oninput = function() {
            var searchOnItemVal = ItemImei.searchOnItem.value.trim();
            var searchOnAccountVal = ItemImei.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemImei.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemImei.table.setFilter("itemName", "like", val);
            else
                ItemImei.table.clearFilter();
        }



        this.searchOnAccount.oninput = function() {
            var searchOnItemVal = ItemImei.searchOnItem.value.trim();
            var searchOnAccountVal = ItemImei.searchOnAccount.value.trim();
            if (searchOnItemVal.length > 0 || searchOnAccountVal.length)
                ItemImei.table.setFilter([{
                        field: "itemName",
                        type: "like",
                        value: searchOnItemVal
                    }, {
                        field: "accountName",
                        type: "like",
                        value: searchOnAccountVal
                    }

                ]);

            //                ItemImei.table.setFilter("itemName", "like", val);
            else
                ItemImei.table.clearFilter();
        }
        */


       /* this.table.setRowSelectListener(function(row) {
            var rowData = row.getData();
            var type = rowData.type.toLowerCase();
            if (type == "sale")
                showSalesForm(rowData.id);
            else if (type == "purc")
                showPurchaseForm(rowData.id);

        });
        */

        ItemImei.table.setFilter(
                    function customFilter(data, filterParams){
                         console.log("filter");
                        var rval=false;
                        var val=  ItemImei.search.value; 
                        if(ItemImei.FILTER_NAME=="imei"){
                            if(data["imei1"].includes(val) || data["imei2"].includes(val) )
                              rval=true;
                        } 
                        else 
                        if(data[ItemImei.FILTER_NAME].includes(val))
                              rval=true;

                        return rval //must return a boolean, true if it passes the filter.
                    }
        ); 


        this.search._onselect = function(e) {
			ItemImei.table.focus();
		}
        this.search.oninput=function(){
            _this.table.setFilter(
                    function customFilter(data, filterParams){
                        var rval=false;
                        var val= _this.search.value; 
                           if(!val || val.length==0)
                               return true;
                          val=val.toLowerCase();
                        var fName= _this.FILTER_NAME;  
                        if(fName=="imei"){
                            if((data["imei1"] && data["imei1"].includes(val)) || (data["imei2"] && data["imei2"].includes(val) ) )
                              rval=true;
                        } 
                        else 
                        if(data[fName] && data[fName].toLowerCase().includes(val))
                              rval=true;

                        return rval //must return a boolean, true if it passes the filter.
                    }
        ); 

        }
   /*
        this.search.oninput = function() {
			var val = this.value.trim();
			if (val.length > 0) {
                if(ItemImei.FILTER_NAME=="imei"){
              //  ItemImei.table.setFilter([{"field":"imei1", "type": "like","value": val},{"field":"imei2", "type": "like","value": val}]); 
                 ItemImei.table.setFilter(
                    function customFilter(data, filterParams){
                        var rval=false;
                        if(ItemImei.FILTER_NAME=="imei"){
                            if(data["imei1"].includes(val) || data["imei2"].includes(val) )
                              rval=true;
                        } 
                        else 
                        if(data[ItemImei.FILTER_NAME].includes(val))
                              rval=true;

                        return rval //must return a boolean, true if it passes the filter.
                    }
                 ); 
               }
                else 
              ItemImei.table.setFilter(ItemImei.FILTER_NAME, "like", val); 
              
            }
			else
              ItemImei.table.clearFilter();
		}

        */
       
		this.toggleSearchBy(null, "imei"); /// Default Search filter 

        this.fromDate._onselect = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {});
        };

        this.toDate._onselect = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {});
        };


        this.dataType.onchange = function() {
            _this.notifyDataChanged();
            _this.refresh(function() {})
        };

    };

    ItemImei.refresh = function(callback) {
        var from = ItemImei.fromDate.value;
        var to = ItemImei.toDate.value;
        if (!this.hasDataChanged()) {
            this.table.redraw(true);
            if (callback)
                callback();
            else
                this.focus();
            return;
        }
        var action= this.dataType.value == 1?"getsalesimeilist":"getpurchaseimeilist";
        
        this.sendJSON("../functions.php?action="+action+"&from=" + from + "&to=" + to , {})
            .then(function(response) {
                if (response.status) {
                    ItemImei.table.setData(response.data)
                        .then(function(e) {
                            if (callback)
                                callback();
                            else
                                ItemImei.focus();
                            ItemImei.notifyDataChanged(false);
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