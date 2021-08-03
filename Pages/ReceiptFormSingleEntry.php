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
    var ReceiptFormSingleEntry = new DataForm("ReceiptFormSingleEntry");
    ReceiptFormSingleEntry.init = function() 
    {
        var clearNotFilledFormatter = function(cell, formatterParams, onRendered) 
        {
            var rowData = cell.getRow().getData();
            if (rowData.filled)       return cell.getValue();
            else    return "";
        };
        
 var editCheck = function(cell){
 var data = cell.getRow().getData();
return data.account; // only allow the name cell to be edited if account field is filled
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
               
                { title: "Account",field: "account",width: 300,editor: "autocomplete",
                    cellEdited: function(cell) 
                    {
                        var val = cell.getValue();
                        var rowData = cell.getRow().getData();
                        var accounts = ReceiptFormSingleEntry.table.getColumnDefinitions()[1].editorParams.values;
                        rowData.filled = false;

                    }, editorParams: nameEditorParams
                },
                              
               
                { title: "Mode", field: "mode",  width: 70,  editable:editCheck, editor:"select", 
                    editorParams:
                    {
                        values:
                        [ 
                          { label:"Cash",value:"Cash"},
                          { label:"Bank", value:"Bank"},
                          { label:"Cheque", value:"Cheque"}
                        ]  
                        
                    }
                    
                },
                { title: "Date", field: "DateTime",  width: 100, editable:editCheck ,editor:"input", formatter:"datetime",   //datetime
                  formatterParams:{  
                      inputFormat:"DD/MM/YYYY",    outputFormat:"DD/MM/YYYY", invalidPlaceholder:""
                         },
                         editable:editCheck,
                },
                                
                             
              {
                  title: "Amount", field: "amount", width:100, 
                  formatter:"money", formatterParams:
                  {
                    decimal:".",
                    thousand:",",

                  },
                 editor: "number" ,
                 editable:editCheck,
                 bottomCalc:"sum", bottomCalcParams :{ precision:2}
              },
                            
              {
                  title: "short  Narration",
                  field: "remarks",
                  editor: "number",
                  editable:editCheck,
              },
              
              {
                  formatter:"buttonCross", align:"center", title:"del", headerSort:false,
                cellClick:function(e, cell)
                            {
                                    cell.getRow().delete();
                            }
              }




          ]

        });
        var rows = [];
        for (var i = 1; i < 101; i++)
            rows.push( {serialNo: i,account: "", mode: "",Date: "",amount: "",remarks: "" } );
            this.table.setData(rows);
    }; //End init function
    ReceiptFormSingleEntry.getFilledSalesTableData = function() 
    {
      var _data = [];
      var row;
      var currentData = ReceiptFormSingleEntry.table.getData();
      var rowsCount = currentData.length;
      var serialNo = 1;
      for (var i = 0; i < rowsCount; i++)
      if (currentData[i].filled) 
      {
          row = {};
          Object.assign(row, currentData[i]);
          row.serialNo = serialNo++;
          row.transactionType = 1;
          _data.push(row);
      }
      return _data;
    }
    ReceiptFormSingleEntry.saveSale = function() 
    {
        var _data = [];
        var row;
        var currentData = ReceiptFormSingleEntry.table.getData();
        var rowsCount = currentData.length;
        var serialNo = 1;
        for (var i = 0; i < rowsCount; i++)
          if (currentData[i].filled) 
          {
              row = {};
              Object.assign(row, currentData[i]);
              row.serialNo = serialNo++;
              row.transactionType = 1;
              _data.push(row);
          }
          console.log(_data);
      }

     
</script>