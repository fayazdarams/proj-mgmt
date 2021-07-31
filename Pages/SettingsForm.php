<div id="SettingsForm" class="container shadow card px-4 pb-4 pt-1 my-4">
    <div class="row p-0">
        <div class="col-12 text-center  text-primary" style="">  <b data-id="title">Settings </b> </div>
    </div>
    <div>
        <fieldset class="card px-2 pb-2" style="">
            <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> General Settings </legend>     
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Apply Gst automatically</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="Gst">
                    <label class="custom-control-label" for="Gst"></label>   
                 </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Apply Discount automatically</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="Discount">
                    <label class="custom-control-label" for="Discount"></label>
                </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Allow Overwriting Price</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="PriceOverride">
                    <label class="custom-control-label" for="PriceOverride"></label>
                </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Show Currency Notes</label> 
                <div class="custom-control custom-switch">
                     <input type="checkbox" class="custom-control-input" id="ShowCurrencyNotes">
                     <label class="custom-control-label" for="ShowCurrencyNotes"></label>
                </div>
            </div>
            
            <div class="row m-1">
                <label for="Fontsize" class="form-label" style="width:180px;">Font Size</label>
                <input type="range" class="form-range" min="0" max="5" step="1" id="Fontsize">       
            </div>
            
            <div class="row m-1">
                <label class="form-check-label" style="width:180px;">Reposition Menu at</label>
                <div class="form-check form-check-inline" style="border:solid 1px;">
                     <label class="form-check-label col px-md-3" >Left</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" id="Left" value="1">
                     <label class="form-check-label" for="Left"></label>
                     <label class="form-check-label col px-md-3" style="Margin:5;" >Right</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" id="Right" value="1">
                     <label class="form-check-label" for="Right"></label>
                     <label class="form-check-label col px-md-3" style="Margin:5;" >Top</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" id="Top" value="1">
                     <label class="form-check-label" for="Top"></label>
                 </div>
            </div>
        </fieldset>
        
        <div>
            <fieldset>
                <legend class="ml-8  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Set Password </legend>     
                <div class="row m-1">
                      <div class="col">Old Password</div>
                      <div class="col-9"><input data-id="oldPswd" autocomplete="off" type="password" value="" style="max-width:120px;" class="form-control form-control-sm" placeholder="Old Password"></div> 
                </div>

                <div class="row m-1">
                    <div class="col">New Password</div>
                    <div class="col-9"><input data-id="newPswd" autocomplete="off" type="password" value="" style="max-width:120px;" class="form-control form-control-sm" placeholder="New Password"></div> 
              </div>

              <div class="row m-1">
                    <div class="col">Confirm Password</div>
                    <div class="col-9"><input data-id="confirmPswd" autocomplete="off" type="password" value="" style="max-width:120px;" class="form-control form-control-sm" placeholder="Confirm Password"></div> 
              </div>
            
            </fieldset>
        <div>
                
        <div class="text-center pt-4 pr-4">
            <button data-id="save" type="button" class="btn btn-success">Save</button>
            <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
        </div>
               <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>        
        </div>
</div>

<script>
  var SettingsForm=new DataForm("SettingsForm"); 

(
 function()
 { 
     SettingsForm.init = function() { };
    
    SettingsForm.editSettings=function(obj)
    {
        SettingsForm.item=obj;
        this.save.onclick=function()
        {
            SettingsForm.updateItem();
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= showAllItems;         
        }
        SettingsForm.setTitle= function(t)
        {
            this.title.innerHTML=t;
        };
        
        SettingsForm.populateWith=function(obj)
        {
            this.name.value=obj.name;
            this.alias.value=obj.alias;
            this.printName.value=obj.printName;
            this.description.value=obj.description;
            var ct=this.unit.children.length;
            var child;
            for(var i=0;i<ct;i++)
            {
                child=this.unit.children[i];
                if(child.value==obj.unitId)
                    child.setAttribute("selected","true");
                else
                    child.removeAttribute("selected");  
            }
            this.openingStockQuantity.value=obj.openingStockQuantity;
            this.openingStockValue.value=obj.openingStockValue;
            this.salesPrice.value=obj.salesPrice;
            this.purchasePrice.value=obj.purchasePrice;
            this.mrp.value=obj.mrp;
            this.minSalesPrice.value=obj.minSalesprice;
            this.selfValuePrice.value=obj.selfValuePrice;
            this.minStockLevel.value=obj.minimumStockLevel;
            this.minReorderLevel.value=obj.reorderStockLevel;
            this.messageBox.style.visibility="hidden";
        }
        SettingsForm.getFieldsAsObject=function()
        {
            var item =
            {
                "name": this.name.value,
                "alias": this.alias.value,
                "printName":this.printName.value,
                "description":this.description.value,
                "unit":this.unit.value,
                "openingStockQuantity": this.openingStockQuantity.value,
                "openingStockValue":this.openingStockValue.value,
                "salesPrice": this.salesPrice.value,
                "purchasePrice": this.purchasePrice.value,
                "mrp": this.mrp.value,
                "minSalesPrice": this.minSalesPrice.value,
                "selfValuePrice": this.selfValuePrice.value,
                "minStockLevel": this.minStockLevel.value,
                "minReorderLevel": this.minReorderLevel.value,
            };
            return item;
        }
        SettingsForm.updateItem= function()
        {
            var item =this.getFieldsAsObject();
            item.id=this.item.id;
            var link="";
            for(var k in item)
            {
                link+=k+"="+encodeURIComponent(item[k])+"&";
            }
            var xhttp = new XMLHttpRequest();
            
            xhttp.onreadystatechange = function() 
            {
                  if (this.readyState == 4 && this.status == 200) 
                {
                    // console.log(this.responseText);
                    var obj=JSON.parse(this.responseText);
                    //  var mb=document.getElementById("messageBox");
                    if(obj.success)
                          Settings.showSuccess(obj.message);
                    else
                        Settings.showError(obj.message);              
                };
            }
            xhttp.open("GET", "../functions.php?action=updateitem&"+link, true);
            xhttp.send();

        }
        
        SettingsForm.showError=function(msg)
        {
            this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
            this.messageBox.innerHTML=msg;
            this.messageBox.style.visibility="visible";
        }
        
        SettingsForm.showSuccess=function(msg)
        {
            this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
            this.messageBox.innerHTML=msg;
            this.messageBox.style.visibility="visible";
        };     
       
        SettingsForm.saveSetting= function()  //ToDo Fix
        {
            var Setting={  };   /// new obj
            fetchFieldsFromForm(Setting,this,this,this);
            Setting["_1"]= this.Gst.value;
            account["_2"]= this.Discount.value;
            var link="";
            for(var k in account)
            {
                link+=k+"="+encodeURIComponent(account[k])+"&";
            }
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() 
            {
                if (this.readyState == 4 && this.status == 200) 
                {
                    console.log(this.responseText);
                    var obj=JSON.parse(this.responseText);
                    if(obj.success)
                        AccountForm.showSuccess(obj.message);
                    else
                        AccountForm.showError(obj.message);   
                };
            }
            xhttp.open("GET", "../functions.php?action=saveaccount&"+link, true);
            xhttp.send();
        }

    }
    }
)();

</script>
