<div id="SettingsForm" class="container shadow card px-4 pb-4 pt-1 my-1">
    <div class="row p-0">
        <div class="col-12 text-center  text-primary" style="">  <b data-id="title">Settings </b> </div>
    </div>
    
       <!--<fieldset class="card px-2 pb-2" style="">
            <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> General Settings </legend>     
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Apply Gst automatically</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" data-id="gst" data-field="_1">
                    <label class="custom-control-label" for="gst"></label>   
                 </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Apply Discount automatically</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" data-id="discount" data-field="_2">
                    <label class="custom-control-label" for="discount"></label>
                </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Allow Overwriting Price</label> 
                <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" data-id="priceOverride" data-field="_3">
                    <label class="custom-control-label" for="priceOverride"></label>
                </div>
            </div>
            <div class="row m-1">
                <label class="form-check-label" style="width:180px">Show Currency Notes</label> 
                <div class="custom-control custom-switch">
                     <input type="checkbox" class="custom-control-input" data-id="showCurrencyNotes" data-field="_4">
                     <label class="custom-control-label" for="showCurrencyNotes"></label>
                </div>
            </div>
            
            <div class="row m-1">
                <label for="Fontsize" class="form-label" style="width:180px;">Font Size</label>
                <input type="range" class="form-range" min="0" max="5" step="1" data-id="fontsize" data-field="_5">       
            </div>
            
            <div class="row m-1">
                <label class="form-check-label" style="width:180px;">Reposition Menu at</label>
                <div class="form-check form-check-inline" style="border:solid 1px;">
                     <label class="form-check-label col px-md-3" >Left</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" data-id="left" value="1">
                     <label class="form-check-label" for="left"></label>
                     <label class="form-check-label col px-md-3" style="Margin:5;" >Right</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" data-id="right" value="1">
                     <label class="form-check-label" for="right"></label>
                     <label class="form-check-label col px-md-3" style="Margin:5;" >Top</label>     
                     <input class="form-check-input" type="radio" name="Menuposition" data-id="top" value="1">
                     <label class="form-check-label" for="top"></label>
                 </div>
            </div>
        </fieldset>  -->
        
        <div>
            <fieldset class="pb-2">
                <legend class="ml-8  text-left" style=" display:inline-block; font-size:1em; width:inherit; margin-left:5px;"> <b class=" text-center  text-primary" >Change Password</b></legend>     
                <div class="row m-1">
                      <div class="col">Old Password</div>
                      <div class="col-9"><input data-focus="" data-first-focus="" data-id="oldPswd" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Old Password"></div> 
                </div>

                <div class="row m-1">
                    <div class="col">New Password</div>
                    <div class="col-9"><input data-id="newPswd"  data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="New Password"></div> 
              </div>

              <div class="row m-1">
                    <div class="col">Confirm Password</div>
                    <div class="col-9"><input data-id="confirmPswd"  data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Confirm Password"></div> 
              </div>
            
            </fieldset>
        <div>
                
        <div class="text-center pt-4 pr-4">
            <button data-focus="" onclick="SettingsForm.updatePassword()" data-id="save" type="button" class="btn btn-success">Save</button>
            <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
        </div>
               <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>        
        </div>
</div>
</div>
<script>


var SettingsForm=new DataForm("SettingsForm"); 
SettingsForm.init = function()
{
    this.tabRef=SideBar.settings;
    this.cancel.onclick=function(){eventStack.restoreState();};
};

SettingsForm.onSaveInstanceState=function(){
  
 }

 SettingsForm.onRestoreInstanceState=function(){
 
}

SettingsForm.updatePassword=function()
    {
                
                if(SettingsForm.newPswd.value.length<5)
                        {
                            alert("Password must be more than 4 characters");
                            return;
                        }
                    var obj={
                       "oldPswd": SettingsForm.oldPswd.value,
                       "newPswd": SettingsForm.newPswd.value,
                       "confirmPswd": SettingsForm.confirmPswd.value
                    };
                    SettingsForm.sendJSON("../functions.php?action=updatepassword",obj)
                    .then(function(res)
                    {
                         if(res.success)
                         {
                                alert ("Password updated Successfully");
                               // window.location="../index.php";
                                location.reload();
                                //SettingsForm.showSuccess("Password updated Successfully");
                                
                         }
                         else
                            alert (res.message)    ;
                         
                    } )
                    .catch(function(e){
                         console.log(e);
                    });
                
    }

</script>



