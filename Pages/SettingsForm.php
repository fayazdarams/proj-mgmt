<div id="SettingsForm" class="container shadow card px-4 pb-4 pt-1 my-2" style="min-height:550px;">
    <div class="row p-0">
        <div class="col-12 text-center  text-primary" style="font-size:1.2em;">  <b data-id="title">SETTINGS </b> </div>
    </div>
    

    <div >
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Change Password</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Backups</a>
        </li>
        
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="options-tab" data-toggle="tab" href="#options" role="tab" aria-controls="options" aria-selected="false">OPTIONS</a>
        </li>

       <!-- 
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact</a>
        </li>
        -->
    </ul>
 
</div>
<div >
<div class="tab-content" id="myTabContent" style="border:1px solid #3080FF; border-top:0px solid transparent; ">
  <div class="tab-pane fade show active p-4" id="home" role="tabpanel" aria-labelledby="home-tab">
             
               <div class="row m-1 mt-0">
                      <div class="col">Master Password</div>
                      <div class="col-9"><input data-focus="" data-first-focus="" data-id="masterPswd" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Master Password"></div> 
                </div>
  
              <div class="row m-1 mt-0">
                      <div class="col">Old Password</div>
                      <div class="col-9"><input data-focus="" data-id="oldPswd" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Old Password"></div> 
                </div>

                <div class="row m-1">
                    <div class="col">New Password</div>
                    <div class="col-9"><input data-id="newPswd"  data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="New Password"></div> 
              </div>

              <div class="row m-1">
                    <div class="col">Confirm Password</div>
                    <div class="col-9"><input data-id="confirmPswd"  data-focus="" autocomplete="google-stop-doing-this" type="password" value="" style="max-width:200px;" class="form-control form-control-sm" placeholder="Confirm Password"></div> 
              </div>
              <div class="text-center pt-4 pr-4">
                <button data-focus="" onclick="SettingsForm.updatePassword()" data-id="save" type="button" class="btn btn-success">Save</button>
                <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
           
             </div>
    
    </div>
    <div class="tab-pane fade p-4" id="profile" role="tabpanel" aria-labelledby="profile-tab">
      <div class="backupscontainer" data-id="backupsTableContainer" style="">
    </div>

   </div>

<div class="tab-pane fade p-4" id="options" role="tabpanel" aria-labelledby="options-tab">
        <div    class="optionscontainer" data-id="optionsContainer" style="color:#1d4db7;">
                <div class="row m-3">
                       <!-- <div class="wrapper"> -->   
                                <div class="col-4">Apply Gst automatically</div>
                                <div class="col-1 custom-control custom-switch">   
                                        <input data-id="applyGst" type="checkbox" class="custom-control-input" id="applyGst" data-field="applyGst">
                                        <label class="custom-control-label " for="applyGst"></label>  
                                </div> 

                                <div class="col-4">Apply Discount automatically</div>
                                        <div class="col-1 custom-control custom-switch">   
                                                <input data-id="applyDiscount" data-field="applyDiscount" type="checkbox" class="custom-control-input " id="applyDiscount" data-field="">
                                                <label class="custom-control-label " for="applyDiscount"></label>  
                                        </div> 
                         <!-- </div> -->
                </div>

                <div    class="row m-3">
                       <!-- <div    class="wrapper">    -->
                                <div class="col-4">Allow Override price </div>
                                <div class="col-1 custom-control custom-switch">   
                                        <input type="checkbox" class="custom-control-input" id="overridePrice" data-id="overridePrice" data-field="overridePrice">
                                        <label class="custom-control-label " for="overridePrice"></label>  
                                </div> 

                                <div class="col-4">show Currency Notes</div>
                                        <div class="col-1 custom-control custom-switch">   
                                                <input type="checkbox" class="custom-control-input " data-id="showCurrencyNotes" data-field="showCurrencyNotes" id="showCurrencyNotes" data-field="">
                                                <label class="custom-control-label " for="showCurrencyNotes"></label>  
                                        </div> 
                      <!-- </div>  -->
                </div>
                    <hr />
                <div    class="row m-3">
                        
                                <div class="col-4">Delete backup before</div>
                                <div class="col-1">
                                        <input min="-1" max="999" data-focus=" " data-field="deleteBackup" data-id="deleteBackup" style="max-width:80px;" type="text" value="1" class="form-control form-control-sm" placeholder="">
                                </div>
                                
                                <div    class="col-4">Delete Cash bills before</div>
                                <div    class="col-1">      
                                        <input min="-1" max="999" data-focus=" " data-field="deleteCash" data-id="deleteCash" style="max-width:40px;" type="number" value="1" class="form-control form-control-sm" placeholder="">
                                </div> 
                        
                </div>

                <div    class="row m-3">
                        
                                <div class="col-4">Items per page</div>
                                <div class="col-1">
                                        <input min="1" max="46" data-focus=" " data-field="itemsPerPage" data-id="itemsPerPage" style="max-width:40px;" type="number" value="46" class="form-control form-control-sm" placeholder="">
                                </div>
                                
                                <div class="col-4">Check Stock Level</div>
                                        <div class="col-1 custom-control custom-switch ">   
                                                <input type="checkbox" class="custom-control-input " data-id="checkStockLevel" id="checkStockLevel" data-field="checkStockLevel">
                                                <label class="custom-control-label " for="checkStockLevel"></label>  
                                        </div> 
                </div>

        <div    class="row m-3">
                        <label for="Fontsize" class="form-label col-3" >Font Size</label>
                          <input type="range" class="form-range col-2" min="0" max="5" step="1" data-id="fontSize" data-field="fontSize">       
                                
        </div>   

          <div class="row m-3">
                        
                                <label  class="col-3 form-check-label" >Reposition Menu at</label>
                                        <div  class="col-4 form-check form-check-inline" style="border:solid 1px;">
                                                <label class="form-check-label col px-md-3" for="menuPositionLeft">Left</label>     
                                                <input class="form-check-input" type="radio" name="Menuposition" id="menuPositionLeft" data-id="left" value="1">
                                                <label class="form-check-label" for="left"></label>
                                                <label class="form-check-label col px-md-3" style="Margin:5;" for="menuPositionRight">Right</label>     
                                                <input class="form-check-input" type="radio" name="Menuposition" data-id="right" id="menuPositionRight" value="1">
                                                <label class="form-check-label" for="right"></label>
                                                <label class="form-check-label col px-md-3" style="Margin:5;" for="menuPositionTop" >Top</label>     
                                                <input class="form-check-input" type="radio" name="Menuposition" data-id="top" id="menuPositionTop" value="1">
                                                <label class="form-check-label" for="top"></label>
                                        </div>
                        
          </div>

          <div class="text-center pt-4 pr-4">
                <button data-focus="" onclick="SettingsForm.updateOptions()" data-id="saveOptions" type="button" class="btn btn-success">Save</button>
                <button data-id="cancelOptions" type="button" class="btn btn-warning">Cancel</button>
           
         </div>
                
    </div>

   </div>


  <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">...</div>
</div> 
</div>    


      
        <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">Indicates a successful action</div>        
         
       
</div>
<style type="text/css">
.nav-tabs {
    border-bottom: 1px solid #5080FF;
}

.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    color: #3080FF;
    background-color: #fff;
    border-color: #5080FF #5080FF #fff;
   text-shadow: 0px 1px 1px black;
}
.nav-link {
    color: #3080FF;
}
.nav-link:hover  {
  color: #3080FF;
  border:1px solid transparent;
}

.my {
color:#0050EF;
background-color:rgb(235,235,250);
font-size:1em;
border-bottom: 1px solid #C0D0FF;
margin-top: 0px;
padding:5px 8px 5px 8px;
cursor:default;
    }
 .my:nth-child(odd) {
    background-color:rgb(240,240,250);
}

.my:nth-child(even) {
    background-color:rgb(245,245,250);
}   
.my:hover {
    background-color:rgb(230,240,250);
}
  .my .download {
    color:#3080FF;
     padding:3px 8px 3px 8px;
     display:inline-block;
     float:right; 
  }  
  .my .download:hover {
    color:red;   
  }
  .backupscontainer {
   border: 1px solid #A0B0FF;
    height:300px;
     overflow:auto;
    padding:0px;
    border-radius: 5px;
    max-width:500px; 
   
    }
 </style>
<script>


var SettingsForm=new DataForm("SettingsForm"); 
SettingsForm.init = function()
{

     this.deleteBackup.addEventListener("keydown",function(e){
        // console.log(e.which);
         // 38 40
         var target=e.target;
         switch(e.which){
             case 38:
             case 40:
               
                var val=Number(target.value);
                var sVal= target.value.toLowerCase();
                if(val==0)
                    val=1;
                if(e.which==38){ 
                        if(isNaN(val)){
                            if(sVal=="never")
                                val="Today";
                            else  if(sVal=="today")
                                val=1;    
                        }
                        
                          else
                          val++;
                }
                else if(e.which==40){
                    if(isNaN(val)){
                       // var sValue= target.value.toLowerCase();
                            if(sVal=="today")
                                val="Never"; 
                             else  if(sVal=="never")
                                val="Never";      
                        }
                        else if(val==1)
                           val="Today";
                          else
                          val--;
                }
                target.value=val;
               // console.log("as");
             e.preventDefault();  
             e.stopPropagation();  
             break;
             case 48: //0
             case 49: //1
             case 50:
             case 51:
             case 52:   
             case 53:
             case 54:
             case 55:
             case 56:
             case 57: // 9
             case 8: // Backspace  
             break;
             default:
             e.preventDefault();  
             e.stopPropagation(); 

         }
     });

    ///////////////////////////////////////
    var linesPerPage = 0 ;
    this.tabRef=SideBar.settings;
    this.cancel.onclick=function(){eventStack.restoreState();};
    this.sendJSON("../functions.php?action=getsettings",{})
    .then(function(response)
    {
        
        SETTINGS=response;
        
      //  this.LOCKED=false;
        SettingsForm.queryServer("../functions.php?action=init&days="+response.cashHistory)
        .then(function(response)
        {
                null;
        
        })  .catch(function(e){       console.log(e);     });
        
        SettingsForm.getBackupFiles();
               
    })    .catch(function(e){       console.log(e);     });
    this.backupsTableContainer.innerHTML="";
};

SettingsForm.getBackupFiles=function() {
this.LOCKED=false;
     this.sendJSON("../functions.php?action=backupslist",{})
     .then(function(response){
        
         response.forEach(function(row){
            
             var el=document.createElement("DIV");
             el.setAttribute("class","my");
             var dw=document.createElement("DIV");
              dw.setAttribute("class","download");
              dw.innerHTML='<i class="fa fa-download fw"></i>';
              dw.onclick=function(e){
                SettingsForm.download("../functions.php?action=downloadfile&link="+row.link);   
              };  
              el.innerHTML=row.date;
              el.appendChild(dw);
            SettingsForm.backupsTableContainer.appendChild(el);
         });

     });
}



SettingsForm.onSaveInstanceState=function(){
  
 }

 SettingsForm.onRestoreInstanceState=function(){
 
}

SettingsForm.updatePassword=function()
    {
                
                if(SettingsForm.newPswd.value.length<5)
                        {
                            this.showWarning("Password must be more than 4 characters");
                            return;
                        }
                    var obj={
                       "oldPswd": SettingsForm.oldPswd.value,
                       "newPswd": SettingsForm.newPswd.value,
                       "confirmPswd": SettingsForm.confirmPswd.value,
                       "masterPswd" : SettingsForm.masterPswd.value
                    };
                    SettingsForm.sendJSON("../functions.php?action=updatepassword",obj)
                    .then(function(res)
                    {
                         if(res.success)
                         {
                            SettingsForm.showSuccess("Password updated Successfully");
                               // window.location="../index.php";
                                location.reload();
                                //SettingsForm.showSuccess("Password updated Successfully");
                                
                         }
                         else
                         SettingsForm.showError(res.message)    ;
                         
                    } )
                    .catch(function(e){
                         console.log(e);
                    });
                
    }

</script>



