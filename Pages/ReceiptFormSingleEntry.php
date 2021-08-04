<div id="ReceiptFormSingleEntry" class="container shadow card  p-0 m-0 pt-1 ">
    <div class="row-1  m-0">
        <fieldset class="cardb px-2 py-1 pb-2">
            <div class="ml-1 text-center text-primary" style=" display:block; font-size:1em; width:inherit;"> <b mark data-id="title">ADD Receipt Voucher</b> </div>
            <div class="col-8">
                <div class="row">
                    <input type="hidden" data-field="_1" value="<?php echo time(); ?>">
                    <div class="col-4">Date:&nbsp;&nbsp; <span><?php $t = time();echo date("Y-m-d", $t);  ?></span></div>
                    <div class="col-4">Time:&nbsp; &nbsp;<span><?php $t = time();echo date("H:i", $t);  ?></span></div>
                </div>
            </div>
            <style type="text/css">
                .tabulator-row {border-bottom: 1px solid rgba(34, 36, 38, .3);}
                .tabulator-row .tabulator-cell {border-right: 1px solid rgba(34, 36, 38, .3);padding: 2px 4px;}
            </style>
            <div class="wrapper">
                <div data-id="tableContainer" class="mx-0"></div>
            </div>
            <div class="text-center m-2">
                <button data-id="save" type="button" class="btn btn-success">Save</button>
                <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
            </div>
            <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>
        </fieldset>
    </div>
</div>

<style>
      /* Chrome, Safari, Edge, Opera */
      input::-webkit-outer-spin-button,
      input::-webkit-inner-spin-button {-webkit-appearance: none; margin: 0; }
      input[type=number] { -moz-appearance: textfield; }
</style>

<script>
        var ReceiptFormSingleEntry=new DataForm("ReceiptFormSingleEntry"); 
      
        ReceiptFormSingleEntry.init = function()
        {
            var clearNotFilledFormatter=function(cell, formatterParams, onRendered)
            {
                var  rowData=cell.getRow().getData();
            };
        
            ReceiptFormSingleEntry.newReceipt=function()
            {
                
                ReceiptFormSingleEntry.save.onclick=ReceiptFormSingleEntry.saveReceipt;
                ReceiptFormSingleEntry.cancel=function() { showSalesTable() };
                var rows=[];
                for(var i=1;i<20;i++)
                    rows.push( {serialNo: i,accountName: "", mode: 0,receiptDate: "",amount: "",remarks: "", ac:"",filled:false,} );
                    ReceiptFormSingleEntry.table.setData(rows);
            }
        
    
            var editCheck = function(cell)
            {
                var data = cell.getRow().getData();
                //console.log(data);
                return data.accountName; // only allow the name cell to be edited if account is filled
            }
            
            var nameEditorParams = 
            {
                showListOnEmpty: true, //show all values when the list is empty,
                freetext: false, //allow the user to set the value of the cell to a free text entry
                allowEmpty: true, //allow empty string values
                searchFunc: function(term, values)
                { //search for exact matches
                    var _this = this;
                    var matches = [];
                    values.forEach(function(o) 
                    {
                        if (o.name.toLowerCase().indexOf(term.toLowerCase()) == 0) 
                        {
                            matches.push(o.name);
                        }
                    });
                    if (matches.length == 0) 
                    {
                        ReceiptFormSingleEntry.queryServer("../functions.php?action=accountlistname&key=" + term)
                        .then(function(response) 
                        {
                                var obj = JSON.parse(response);
                                if(obj.values.length>0)
                                    _this.values=obj.values
                        }).catch(function(errorCode) {});
                    }
                    return matches;
                },
                searchingPlaceholder: "Filtering ...", //set the search placeholder
                //emptyPlaceholder: "(Not found)", //set the empty list placeholder
                values: []
            };
            
            this.table = new Tabulator(this.tableContainer,
            {
                layout: "fitColumns", //fit columns to width of table
                height: 430,
                paginationSize: 10, //allow 7 rows per page of data
                headerSort: false,
                responsiveLayout:"hide",
                rowFormatter:function(row)
                {
                        var data = row.getData(); //get data object for row
                        if(data.col == "blue")
                        {
                            row.getElement().style.backgroundColor = "#A6A6DF"; //apply css change to row element
                        }
                },
                columns:
                [
                    { title: "S# ",field: "serialNo", hozAlign:"right",width:30 },
                
                    { title: "Account",field: "accountName",width: 300,editor: "autocomplete",
                        cellEdited: function(cell) 
                        {
                            var val = cell.getValue();
                            var rowData = cell.getRow().getData();
                            var accounts = ReceiptFormSingleEntry.table.getColumnDefinitions()[1].editorParams.values;
                           
                            accounts.forEach(function(a){
                                if(a.name==val){
                                    cell.getRow().getData().accountId=a.id;
                                    cell.getRow().getData().filled=true;
                                  //  console.log(a);
                                }
                                  
                            });
                        }, editorParams: nameEditorParams
                    },
                                
                
                    { title: "Mode", field: "mode",  width: 70,  editable:editCheck, editor:"select", 
                        editorParams:
                        {
                            values:
                            [ { label:"Cash",value:0},  { label:"Bank", value:1}, { label:"Cheque", value:2} ]  
                        }
                        
                    },

                    { title: "Date", field: "receiptDate",  width: 100, editable:editCheck ,editor:"input", formatter:"datetime",   //datetime
                    formatterParams:{  inputFormat:"DD/MM/YYYY",    outputFormat:"DD/MM/YYYY", invalidPlaceholder:""},
                    },
                    
                    {
                    title: "Amount", field: "amount", width:100, editor: "number" , editable:editCheck,
                    formatter:"money", formatterParams: { decimal:".", thousand:","},                 
                    bottomCalc:"sum", bottomCalcParams :{ precision:2}
                    },
                    {
                    title: "short  Narration", field: "remarks",    editor: "input",  editable:editCheck
                    },
                    {
                    formatter:"buttonCross", align:"center", title:"", headerSort:false,
                        cellClick:function(e, cell) {cell.getRow().delete(); }
                    }
            ]

            });
            
    }; //End init function


    ReceiptFormSingleEntry.getFilledReceiptTableData=function()
    {
        var _data=[];
        var row;
        var currentData=ReceiptFormSingleEntry.table.getData();
        var rowsCount= currentData.length;
        
        var serialNo=1;
        for(var i=0;i<rowsCount;i++)
            if(currentData[i].filled)
            {
                row={};
                Object.assign(row, currentData[i]);
                _data.push(row);
            }
            return _data;     
    }
   
    ReceiptFormSingleEntry.saveReceipt=function()
    {
        
        var receiptTableData=[];
        var data=ReceiptFormSingleEntry.getFilledReceiptTableData();
        if(data.length==0) {
             alert("Nothing to save!");
             return;
        }
           
        data.forEach(function(row)
        {
            var obj=
            {
                accountId:row.accountId, //Todo Account Id to be collected Here
                entryDate: row.receiptDate,
                receiptDate: row.receiptDate,
                mode: row.mode,
                amount: row.amount,
                remarks:row.remarks,
             };
             receiptTableData.push(obj);
             console.log(obj);
        });
                
        var totalData=
        {
            receiptData:JSON.stringify(receiptTableData)
        };
        
        console.log(receiptTableData);
        console.log(totalData.receiptData);
        ReceiptFormSingleEntry.sendJSON("../functions.php?action=savereceipt",totalData)
        .done(function(res)
        {
            alert(res);
            res=JSON.parse(res);
            if(res.status)
            {
                ReceiptFormSingleEntry.showSuccess(res.message);
                ReceiptFormSingleEntry.newReceipt();
            }
            else
            ReceiptFormSingleEntry.showError(res.message); 
        } );
    }
     
</script>