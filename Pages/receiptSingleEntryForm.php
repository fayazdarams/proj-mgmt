<?php
    if(!isset($include_all))
      exit();
?>
<div id="ReceiptSingleEntryForm" style="min-height:100%;  min-width:100%; " class="container shadow card  p-0 m-0 pt-1 ">
    <div class="row-1 container">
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
            <div class="text-center m-2 row">
                <div class="col-8">
                    <div style="visibility:hidden;max-width:400px;text-align:left;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>
     
                </div>   
                <div class="col-4">
                <button data-id="save" type="button" class="btn btn-success">Save</button>
                <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
                <button data-id="_delete" type="button" class="btn btn-danger">Delete</button>
                </div>
            </div>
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
        
  var ReceiptSingleEntryForm=new DataForm("ReceiptSingleEntryForm"); 
  const numberOfRows=20;
  ReceiptSingleEntryForm.onS=function(){
      this.save.onclick();
  } 
 ReceiptSingleEntryForm.newReceipt=function(){
    this.save._enable();
   // this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale");     
    this.showShortcutBanner({
        "Alt + S":"Save"
    },"new receipt");
    this._delete._hide();
    this.save.innerHTML="Save";          
    this.title.innerHTML="New Receipt Voucher";
    ReceiptSingleEntryForm.mode=0/// new receipt mode           
     ReceiptSingleEntryForm.save.onclick=function(){ReceiptSingleEntryForm.saveReceipt();};
      ReceiptSingleEntryForm.cancel.onclick=function(){eventStack.restoreState();};
      var colDef= ReceiptSingleEntryForm.table.getColumnDefinitions();
         colDef[1].editor="autocomplete";
        ReceiptSingleEntryForm.table.setColumns(colDef);
        var rows=[];
        for(var i=1;i<=numberOfRows;i++)
          rows.push( {serialNo: i,accountName: "", mode: 0,receiptDate: "",amount: "",remarks: "", ac:"",filled:false,} );
         ReceiptSingleEntryForm.table.setData(rows);
  }

ReceiptSingleEntryForm.editReceipt=function(data){
   // this.showShortcutBanner("Esc : Back/Cancel # Alt+L : Ledger  # Alt+I : Add Item # Alt+A : Add new Account # Alt+S : New Sale # Alt+R : New Receipt");     
   this.showShortcutBanner({
        "Alt + S":"Update"
    });
    if(!(data instanceof Object)){
      DataForm.prototype.queryServer("../functions.php?action=getreceipt&vchrNo="+data)
             .then(function(response){
                response=JSON.parse(response);
                ReceiptSingleEntryForm.editReceipt(response);
             });
           
        return;
     }

    this.save._enable(); 
    this._delete._show();
    this.save.innerHTML="Update";          
    this.title.innerHTML="Update Receipt Voucher";
    ReceiptSingleEntryForm.mode=1; /// edit mode 
   this.clear();
   this.save.onclick=function(){ReceiptSingleEntryForm.updateReceipt()}; 
   this._delete.onclick=function(){
       var vchrNo=data[0].vchrNo;
       if(confirm("Delete Receipt?"))
       ReceiptSingleEntryForm.sendJSON("../functions.php?action=deletereceipt",{"vchrNo":vchrNo})
       .then(function(res){
            if(res.success){
                ReceiptSingleEntryForm.cancel.click();     
            }
       })
       .catch(function(e){
            console.log(e);
       });

   };
    ReceiptSingleEntryForm.cancel.onclick=function(){eventStack.restoreState();};
     var rows=[];
      var el=data[0];
        el.mode=parseInt(el.mode);
        el.filled=true;

        var dt = el.receiptDate.split(" ")[0];
        dt =moment(dt, "YYYY-MM-DD").format("DD/MM/YYYY");
        el.receiptDate= dt;
        var colDef= ReceiptSingleEntryForm.table.getColumnDefinitions();
        delete colDef[1].editor;
        ReceiptSingleEntryForm.table.setColumns(colDef);
      ReceiptSingleEntryForm.table.setData(data); 
 }

ReceiptSingleEntryForm.init = function() {
    this.tabRef=SideBar.receipt;       
       
            
            var clearNotFilledFormatter=function(cell, formatterParams, onRendered){
                 var  rowData=cell.getRow().getData();
                 if(rowData.filled)
                      return cell.getValue();
                      else
                      return "";
                 };     
            
    

            var editAccountCheck = function(cell)
            {       
                if(ReceiptSingleEntryForm.mode==1)   /// edit mode
                   return false;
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
                ReceiptSingleEntryForm.showError("Enter the previous row properly");  
                
                 return false;
            }

            var editCheck = function(cell)
            {
                var data = cell.getRow().getData();
                return data.filled; // only allow other cells of the row to be  edited if account is filled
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
                    if (ReceiptSingleEntryForm.prevTerm!=term){
                        ReceiptSingleEntryForm.prevTerm=term;
                        ReceiptSingleEntryForm.queryServer("../functions.php?action=accountlistname&key=" + term)
                        .then(function(response) 
                        {
                                var obj = JSON.parse(response);
                                if(obj.values.length>0){
                                   // _this.values=obj.values;
                                    _this.refreshList(obj.values);
                                }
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
      
      // console.log("Key:"+e.keyCode);
         if(e.keyCode==13 || e.keyCode==9)
        { 
        validate(e);
        }
        else 
        e.stopPropagation(); 
        
   });

    editor.addEventListener("keyup", function(e){  //  change

    });
  
  function validate(e){
     // console.log(e.target.value);
    enteredDate =   moment(e.target.value, "YYYY-MM-DD").format("YYYYMMDD");
    today= moment(new Date()).format("YYYYMMDD");
        

        if (enteredDate=="Invalid date")
        {
            ReceiptSingleEntryForm.showError("Please correct date"); 
            editor.focus(); 
             //  successFunc(e);
             //  cell.nav().next();
        }
        else  if (enteredDate > today)
        { 
            ReceiptSingleEntryForm.showError("Future date not accepted"); 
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
var validateAmount = function(cell,value)
{
    
    if (Number(value) < 1 )  
    { 
        ReceiptSingleEntryForm.showError("Amount can not be empty or zero");  
       // cell.getElement().focus();
        return false;
    }
   
    return true;
          
}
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
               
                columns:
                [
                    { title: "S# ",field: "serialNo", formatter:"rownum",hozAlign:"left",width:30 },
                
                    { title: "Account",field: "accountName",validator:"required", width: 300, editable:editAccountCheck,editor: "autocomplete",
                        cellEdited: function(cell) 
                        {
                            var val = cell.getValue();
                            var rowData = cell.getRow().getData();
                            var accounts = ReceiptSingleEntryForm.table.getColumnDefinitions()[1].editorParams.values;
                            accounts.forEach(function(a)
                            {
                                if(a.name==val)
                                {
                                    rowData.accountId=a.id;
                                    rowData.filled=true;
                                    rowData.mode=0;
                                    rowData.receiptDate=moment(new Date()).format("DD/MM/YYYY");
                                    cell.getRow().getCells()[3].setValue( rowData.receiptDate);
                                    cell.getRow().getCells()[2].setValue(rowData.mode); 
                                    cell.getRow().getCells()[6].setValue("---"); 
                                   // cell.getRow().getCells()[3].getElement().innerHTML= rowData.receiptDate;
                                    //ReceiptSingleEntryForm.table.updateRow(cell.getRow(),{receiptDate:rowData.receiptDate});
                                    //ReceiptSingleEntryForm.table.redraw(true);
                                   // cell.nav().next();
                                   // Editors.paintRow(cell.getRow(),cell);
                                    cell.getRow().getCells()[4].getElement().focus();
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
                              { label:"Cheque", value:2},
                              { label:"Waive off", value:3}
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
                        title: "Amount", field: "amount",  width:100, hozAlign:"right", editable:editCheck, editor: "number" , 
                       //formatter:clearNotFilledFormatter,
                         formatter:"money", formatterParams: { decimal:".", thousand:","},                 
                        bottomCalc:"sum", bottomCalcParams :{ precision:2},
                        validator: [ { type:validateAmount } ],
                        cellEdited:function(cell){ 
                            if(cell.getValue()>0)
                            cell.nav().next();
                            else
                            cell.getElement().focus();
                            },
                        cellEditCancelled:function(cell){ 
                           
                        }
                        
                    },
                    
                    {
                    title: "Remarks", field: "remarks", editor: Editors.input,editorParams:{

                        properties:{type:"text"}
                    },  editable:editCheck,
                       // cellEdited:function(cell){ cell.nav().next();},
                       // cellEditCancelled:function(cell){  cell.nav().next();  }
                    },
                   
                    {field:"ac",width:70, formatter:function(cell, formatterParams, onRendered){
                           
                    var p=document.createElement("span");
                    p.setAttribute("class","text-danger pl-1");
                    p.innerHTML='<i class="fa fa-trash fa-fw"></i>';
                    p.onclick=function(e)
                         {   
                                rowValues=cell.getRow().getData(); // Get the data of the row to be deleted
                                var cellValue=rowValues.serialNo;  // Get Serail Number of that row
                                
                                if (cellValue != numberOfRows )
                                 row=cell.getRow().getNextRow(); //Fetch next row only if the to be deleted row is not the last one.
                                else row=cell.getRow(); //Fetch the to be deleted row if the it is the last one.
                                
                                ReceiptSingleEntryForm.table.deleteRow(cell.getRow()) //Delete the Current Row , Row will shift up
                                .then(function()
                                {
                                    
                                    for(var i=cellValue;i<=ReceiptSingleEntryForm.table.getRows().length;i++)  // Renumber all rows which were shifted up due to deletion
                                    {
                                           ReceiptSingleEntryForm.table.updateRow(row, {serialNo:i});    
                                            row=row.getNextRow();
                                    }       
                
                                })      
                                .catch(function(error)
                                {
                                        console.log("Error Deleting Row");
                                });
                                
                                
                                ReceiptSingleEntryForm.table.addRow({serialNo: ReceiptSingleEntryForm.table.getRows().length,accountName: "", mode: "",receiptDate: "",amount: "",remarks: "", ac:"",filled:false} ,false) // Add New row at the bottom
                                .then(function()
                                {
                                     
                                })
                                .catch(function(error)
                                {
                                    console.log("Error Inserting Row");
                                });
                                
                                
                        };
                
                   var  rowData=cell.getRow().getData();
                   
                    if(rowData.filled && ReceiptSingleEntryForm.mode==0)
                     return p;
                     else
                     return "";
             },  title:"", headerSort:false,
                        
                    }
                ]
            });
            
    }; //End init function

    
    ReceiptSingleEntryForm.getFilledReceiptTableData=function()
    {
        var _data=[];
        var row;
        var currentData=ReceiptSingleEntryForm.table.getData();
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
   
ReceiptSingleEntryForm.saveReceipt=function()
    {
            if(ReceiptSingleEntryForm.LOCKED)
            return;  
             ReceiptSingleEntryForm.save._disable();

        var receiptTableData=[];
        var data=ReceiptSingleEntryForm.getFilledReceiptTableData();
        if(data.length==0) {
             ReceiptSingleEntryForm.showError("Nothing to save!"); 
             ReceiptSingleEntryForm.save.removeAttribute("disabled");
             return;
        }
           
        data.forEach(function(row)
        {
           
            var obj=
            {
                vchrNo :"",
                accountId:row.accountId, //Todo Account Id to be collected Here
                entryDate: "",
                receiptDate:  moment(row.receiptDate, "DD/MM/YYYY").format("YYYY-MM-DD"), // row.receiptDate,
                "mode": row.mode,
                amount: row.amount,
                remarks:row.remarks,
             };
             receiptTableData.push(obj);
           
        });

        ReceiptSingleEntryForm.sort(receiptTableData);
       // console.log(receiptTableData);       
        var totalData=
        {
            receiptData:JSON.stringify(receiptTableData)
        };
        
        ReceiptSingleEntryForm.sendJSON("../functions.php?action=savereceipt",totalData)
        .then(function(res)
        {
            ReceiptSingleEntryForm.save._enable();
            console.log(res);
            console.log("I am Here");
           // res=JSON.parse(res);
            if(res.success)
            {
                ReceiptSingleEntryForm.showSuccess(res.message);
                ReceiptSingleEntryForm.newReceipt();
            }
            else
            ReceiptSingleEntryForm.showError(res.message); 
           // ReceiptSingleEntryForm.showError(res.message); 



        } )
        .catch(function(e){
            ReceiptSingleEntryForm.save._enable();
            ReceiptSingleEntryForm.showError("Error!");
            console.log(e)
            });
    }


    ReceiptSingleEntryForm.sort=function(data){
            data.sort(function(a,b){
                
                if (a.accountId > b.accountId)
                         return 1 ;
                else if (a.accountId < b.accountId)
                          return -1
                else // If accountid is same sort on date
                {
                   if (a.receiptDate > b.receiptDate )
                           return 1;
                    else if (a.receiptDate < b.receiptDate )
                          return -1;
                }
                return 0;
            });
    }

    ReceiptSingleEntryForm.updateReceipt= function()
    {
          
            if(ReceiptSingleEntryForm.LOCKED)
               return;
            var editedCells= ReceiptSingleEntryForm.table.getEditedCells();
            var rows=[];
            var row=[];
            editedCells.forEach(function(cell)
            {
                var row=cell.getRow();
                if(!rows.includes(row)  && row.getData().filled)
                rows.push(row);
            });  
            var receiptTableData=[];
            var obj;
         //   rows.forEach(function(r){
            var d=ReceiptSingleEntryForm.table.getData()[0];
             obj=
            {
                vchrNo :d.vchrNo,
                accountId:d.accountId, //Todo Account Id to be collected Here
                entryDate: d.entryDate,
                receiptDate:  moment(d.receiptDate, "DD/MM/YYYY").format("YYYY-MM-DD"), // row.receiptDate,
                mode: d.mode,
                amount: d.amount,
                remarks:d.remarks
             };
            // receiptTableData.push(obj);
             
       // });

        var totalData=
        {
            receiptData:JSON.stringify(obj)
        };
      //  console.log("totalData:",totalData);
        ReceiptSingleEntryForm.sendJSON("../functions.php?action=updatereceipt",totalData)
        .then(function(res)
        {
             
                res=JSON.parse(res);
               // console.log(res);
                if(res.success)
                {
                    ReceiptSingleEntryForm.showSuccess(res.message);   
                }
                else
                    ReceiptSingleEntryForm.showError(res.message); 
        }).
        catch(function(e){console.log(e);});
   };
     
</script>