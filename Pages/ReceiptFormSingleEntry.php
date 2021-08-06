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
        const numberOfRows=20;
      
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
                    
                for(var i=1;i<=numberOfRows;i++)
                      rows.push( {serialNo: i,accountName: "", mode: "",receiptDate: "",amount: "",remarks: "", ac:"",filled:false,} );
                ReceiptFormSingleEntry.table.setData(rows);
            }
        
            
            var clearNotFilledFormatter=function(cell, formatterParams, onRendered){
                 var  rowData=cell.getRow().getData();
                 if(rowData.filled)
                      return cell.getValue();
                      else
                      return "";
                 };     
            
    

            var editAccountCheck = function(cell)
            {
                if (!cell.getRow().getPosition() ) //If it is the first row the cell is editable
                {
                    return true;
                }
                else //If the Previous Record is filled then only is the row editable
                {
                        var data = cell.getRow().getPrevRow().getData();
                        if (data.amount > 0)
                        return true;
                }
                ReceiptFormSingleEntry.showError("Enter the previous row properly");  
                
                 return false;
            }

            var editCheck = function(cell)
            {
                var data = cell.getRow().getData();
                return data.accountName; // only allow other cells of the row to be  edited if account is filled
            }
            
            var nameEditorParams = 
            {
                showListOnEmpty: false, //show all values when the list is empty,
                freetext: false, //allow the user to set the value of the cell to a free text entry
                allowEmpty: false, //allow empty string values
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

  var dateEditor = function(cell, onRendered, success, cancel, editorParams){

    
    var editor = document.createElement("input");
    editor.setAttribute("type", "date");
    //create and style input
    editor.style.padding = "3px";
    editor.style.width = "100%";
    editor.style.boxSizing = "border-box";

    //Set value of editor to the current value of the cell
    //console.log(cell.getValue());
   // console.log( moment(cell.getValue(), "DD/MM/YYYY").format("DD/MM/YYYY"));
    editor.value =   moment(cell.getValue(), "DD/MM/YYYY").format("YYYY-MM-DD");
    onRendered(function(){
        editor.focus();
        editor.style.css = "100%";
    });

    //when the value has been set, trigger the cell to update
    function successFunc(e){
         // success(editor.value);
        success(moment(editor.value, "YYYY-MM-DD").format("DD/MM/YYYY"));   // DD/MM/YYYY
        
    }
   editor.addEventListener("keydown", function(e){  //  change
       e.stopPropagation();
   });

    editor.addEventListener("keyup", function(e){  //  change
       
        if(e.keyCode==13 || e.keyCode==9)
        { 
                validate(e);
        }
    });
  
  function validate(e){
    enteredDate =   moment(e.target.value, "YYYYMMDD").format("YYYYMMDD");
        today= moment(new Date(),"YYYYMMDD").format("YYYYMMDD");
        
        if (enteredDate=="Invalid date")
        {
            ReceiptFormSingleEntry.showError("Please correct date"); 
            editor.focus(); 
        }
        else  if (enteredDate > today)
        {
            ReceiptFormSingleEntry.showError("Future date not accepted"); 
            editor.focus(); 
              
        }
        else {
              successFunc(e);
               cell.nav().next();
        }
        

  }
    editor.addEventListener("blur",  function(e)
    {
                    validate(e);
  
    
    });  //successFunc
   // editor.addEventListener("change", function(e){console.log("ch")});

    return editor;
};
//Validate Amount
var myEditor = function(cell, onRendered, success, cancel, editorParams)
{
        console.log ("I am Here ")
        var editor = document.createElement("input");
        editor.setAttribute("type", "number");
        
        editor.value =   cell.getValue()
        onRendered(function()
        {
                editor.focus();
                editor.style.css = "100%";
        });
        function successFunc(e){
         // success(editor.value);
        success(editor.value);   // DD/MM/YYYY
        
    }

        editor.addEventListener("keydown", function(e)    {  e.stopPropagation();  });

        editor.addEventListener("keyup", function(e)
        {
                if(e.keyCode==13 || e.keyCode==9)
                { 
                    validates(e);
                }
        });
        editor.addEventListener("blur",  function(e){  validates(e);});  //successFunc





        function validates(e)
        {
            console.log(e.target.value);
    
            if (e.target.value<1)
            {
                ReceiptFormSingleEntry.showError("Amount can not be 0"); 
                editor.focus(); 
            }
            else
            {
                successFunc(e);
                cell.nav().next();
            }
        }
        return editor;
};






            this.table = new Tabulator(this.tableContainer,
            {
                layout: "fitColumns", //fit columns to width of table
                height: 430,
                paginationSize: 10, //allow 7 rows per page of data
                headerSort: false,
                responsiveLayout:"hide",
                movableColumns: true,
                tabEndNewRow: function(row)
                {
                        return {serialNo:row.getData().serialNo+1, accountName: "", mode: "",receiptDate: "",amount: "",remarks: "", ac:"",filled:false}; 
                },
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
                
                    { title: "Account",field: "accountName",validator:"required", width: 300, editable:editAccountCheck,editor: "autocomplete",
                        cellEdited: function(cell) 
                        {
                            var val = cell.getValue();
                            var rowData = cell.getRow().getData();
                            var accounts = ReceiptFormSingleEntry.table.getColumnDefinitions()[1].editorParams.values;
                            accounts.forEach(function(a)
                            {
                                if(a.name==val)
                                {
                                    rowData.accountId=a.id;
                                    rowData.filled=true;
                                    ReceiptFormSingleEntry.table.updateRow(cell.getRow(),{mode:0,receiptDate:moment(new Date(),"DD/MM/YYYY").format("DD/MM/YYYY")});
                                    //ReceiptFormSingleEntry.table.redraw(true);
                                    cell.nav().next();
                                    
                                    //  console.log(a);
                                }
                                  
                            });
                           
                        }, editorParams: nameEditorParams
                        
                    },
                    

                    
                
                    { title: "Mode", field: "mode", validator:"required", width: 70,  editable:editCheck, editor:"select", 
                        editorParams:
                        {
                            values:
                            [ { label:"Cash",value:0}, 
                             { label:"Bank", value:1},
                              { label:"Cheque", value:2} 
                              ]  
                              
                        },
                        formatter:function(cell, formatterParams, onRendered)
                        {
                          //  console.log("Invoked before");
                                 if(!cell.getRow().getData().filled)
                                     return "";

                                  //   console.log("Invoked");
                               var p= cell.getColumn().getDefinition().editorParams.values; 
                               
                               var rval="";
                                for(var i=0;i<p.length;i++)
                                    if(p[i].value==cell.getValue()){
                                        rval =p[i].label;
                                        break;
                                    }
                                    cell.nav().next();  
                                    return rval;  
                                               

                        },
                        
                    },

                    { title: "Date", field: "receiptDate", validator:"required",  width: 160, editable:editCheck ,editor:dateEditor,
                       formatter:clearNotFilledFormatter
                    },
                    
                    {
                    title: "Amount", field: "amount",  width:100, editable:editCheck, editor: myEditor , 
                    formatter:clearNotFilledFormatter
                    /*formatter:"money", formatterParams: { decimal:".", thousand:","},                 
                    bottomCalc:"sum", bottomCalcParams :{ precision:2},*/
                    },
                    
                    {
                    title: "short  Narration", field: "remarks",    editor: "input",  editable:editCheck
                    },
                   
                    {width:70,
                    formatter:function(cell, formatterParams, onRendered){
                  
                    var p=document.createElement("span");
                    p.setAttribute("class","text-danger pl-1");
                    p.innerHTML='<i class="fa fa-trash fa-fw"></i>';
                    p.onclick=function(e)
                         {
                                rowValues=cell.getRow().getData(); // Get the data of the row to be deleted
                                var cellValue=rowValues.serialNo;  // Get Serail Number of that row
                                
                                if (cellValue != numberOfRows ) row=cell.getRow().getNextRow(); //Fetch next row only if the to be deleted row is not the last one.
                                else row=cell.getRow(); //Fetch the to be deleted row if the it is the last one.
                                
                                ReceiptFormSingleEntry.table.deleteRow(cell.getRow()) //Delete the Current Row , Row will shift up
                                .then(function()
                                {
                                    
                                    for(var i=cellValue;i<=ReceiptFormSingleEntry.table.getRows().length;i++)  // Renumber all rows which were shifted up due to deletion
                                    {
                                           ReceiptFormSingleEntry.table.updateRow(row, {serialNo:i});    
                                            row=row.getNextRow();
                                    }       
                
                                })      
                                .catch(function(error)
                                {
                                        console.log("Error Deleting Row");
                                });
                                
                                
                                ReceiptFormSingleEntry.table.addRow({serialNo: ReceiptFormSingleEntry.table.getRows().length,accountName: "", mode: "",receiptDate: "",amount: "",remarks: "", ac:"",filled:false} ,false) // Add New row at the bottom
                                .then(function()
                                {
                                     
                                })
                                .catch(function(error)
                                {
                                    console.log("Error Inserting Row");
                                });
                                
                                
                        };
                
                   var  rowData=cell.getRow().getData();
                    if(rowData.filled)
                     return p;
                     else
                     return "";
             }, align:"center", title:"", headerSort:false,
                        
                    }
                ]
            });
            
    }; //End init function

    ReceiptFormSingleEntry.autoFillReceiptRow=function(cell)
    {
<<<<<<< HEAD
       
        
=======
        ReceiptFormSingleEntry.table.updateRow(cell.getRow(),{mode:0,amount:0,receiptDate:moment(new Date(),"DD/MM/YYYY").format("DD/MM/YYYY")});
       // ReceiptFormSingleEntry.table.navigateRight();
       cell.nav().next();
        ReceiptFormSingleEntry.table.redraw(true);
>>>>>>> ca12ef5d384deeb385d17c050fbc8f3d220a751f
    }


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
            // alert("Nothing to save!");
             ReceiptFormSingleEntry.showError("Nothing to save!"); 
             return;
        }
           
        data.forEach(function(row)
        {
           
            var obj=
            {
                accountId:row.accountId, //Todo Account Id to be collected Here
                entryDate: row.receiptDate,
                receiptDate:  moment(row.receiptDate, "DD/MM/YYYY").format("YYYY-MM-DD"), // row.receiptDate,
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
            res=JSON.parse(res);
            if(res.success)
            {
                ReceiptFormSingleEntry.showSuccess(res.message);
                ReceiptFormSingleEntry.newReceipt();
            }
            else
            ReceiptFormSingleEntry.showError(res.message); 
        } );
    }
     
</script>