<?php
    if(!isset($include_all))
      exit();
?>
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

     
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Contact-Info</a>
        </li>

        
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="keysConfiguration-tab" data-toggle="tab" href="#keysConfiguration" role="tab" aria-controls="keysConfiguration-tab" aria-selected="false">Key Configuration</a>
        </li>
    
    </ul>
 
</div>
<div >
<div class="tab-content" id="myTabContent" style="color:#1d4db7;border:1px solid #3080FF; border-top:0px solid transparent; ">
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
                                        <input data-id="autoApplyGst" type="checkbox" class="custom-control-input" id="autoApplyGst" data-field="autoApplyGst">
                                        <label class="custom-control-label " for="autoApplyGst"></label>  
                                </div> 

                                <div class="col-4">Apply Discount automatically</div>
                                        <div class="col-1 custom-control custom-switch">   
                                                <input data-id="autoApplyDiscount" data-field="autoApplyDiscount" type="checkbox" class="custom-control-input " id="autoApplyDiscount" data-field="">
                                                <label class="custom-control-label " for="autoApplyDiscount"></label>  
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
                                        <input  data-focus=" " data-field="backupHistory" data-id="backupHistory" style="width:65px" type="text" value="1" class="form-control form-control-sm" placeholder="">
                                </div>
                                
                                <div    class="col-4">Delete Cash bills before</div>
                                <div    class="col-1">      
                                        <input  data-focus=" " data-field="cashHistory" data-id="cashHistory" style="width:65px;" type="text" value="1" class="form-control form-control-sm" placeholder="">
                                </div> 
                        
                </div>

                <div    class="row m-3">
                        
                                <div class="col-4">Lines per page</div>
                                <div class="col-1">
                                        <input min="1" max="46" data-focus=" " data-field="linesPerPage" data-id="linesPerPage" style="max-width:40px;" type="number" value="46" class="form-control form-control-sm" placeholder="">
                                </div>
                                
                                <div class="col-4">Check Stock Level</div>
                                        <div class="col-1 custom-control custom-switch ">   
                                                <input type="checkbox" class="custom-control-input " data-id="stockAlerts" id="stockAlerts" data-field="stockAlerts">
                                                <label class="custom-control-label " for="stockAlerts"></label>  
                                        </div> 
                </div>

        <div    class="row m-3">
                        <label for="Fontsize" class="form-label col-3" >Font Size</label>
                          <input type="range"  value="0" class="form-range " min="0.7" max="1.25" step="0.05" data-id="fontSize" data-field="fontSize">       
                                
        </div>   

          <div class="row m-3">
                        
                                <label  class="col-3 form-check-label" >Reposition Menu at</label>
                                        <div  class="col-4" >
                                                <div style="border:solid 1px;" class=" form-check form-check-inline">
                                                    <label class="form-check-label px-md-3" for="menuPositionLeft">Left</label>     
                                                    <input class="form-check-input" type="radio" name="Menuposition" data-id="menuPositionLeft" id="menuPositionLeft"  value="1">
                                                    
                                                    <label class="form-check-label  px-md-3" style="Margin:5;" for="menuPositionRight">Right</label>     
                                                    <input class="form-check-input" type="radio" name="Menuposition" data-id="menuPositionRight" id="menuPositionRight" value="1">
                                                </div>
                                        </div>
                        
          </div>
         

          <div class="text-center pt-4 pr-4">
                <button data-focus="" onclick="SettingsForm.updateOptions()" data-id="saveOptions" type="button" class="btn btn-success">Save</button>
                <button data-id="cancelOptions" type="button" class="btn btn-warning">Cancel</button>
           
         </div>
        
                
    </div>

   </div>

    <!-- CONTACT INFO START -->
    <div class="tab-pane fade p-4" id="contact" role="tabpanel" aria-labelledby="contact-tab">
        <div    class="contactContainer" data-id="contactContainer" style="color:#1d4db7;">
             
               <div class="row m-1 mt-0">
                      <div class="col">Store Name</div>
                      <div class="col-9"><input data-focus="" data-first-focus="" data-id="storeName" autocomplete="google-stop-doing-this" type="text" value="<?= $authData["storeName"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div> 
                </div>
  
              <div class="row m-1 mt-0">
                      <div class="col">Email</div>
                      <div class="col-9"><input data-focus="" data-id="email" autocomplete="google-stop-doing-this" type="email" value="<?= $authData["email"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div> 
                </div>

                <div class="row m-1">
                    <div class="col">Contact</div>
                    <div class="col-9"><input data-id="contact"  data-focus="" autocomplete="google-stop-doing-this" type="tel" value="<?= $authData["mobile"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div> 
              </div>

              <div class="row m-1">
                    <div class="col">WhatsApp</div>
                    <div class="col-9"><input data-id="whatsApp"  data-focus="" autocomplete="google-stop-doing-this" type="tel" value="<?= $authData["whatsApp"] ?>" style="max-width:200px;" class="form-control form-control-sm" placeholder=""></div> 
              </div>
             
    
    </div>





 <div class="text-center pt-4 pr-4">
                <button data-focus="" onclick="SettingsForm.updateContact()" data-id="saveContact" type="button" class="btn btn-success">Save</button>
                <button data-id="cancelContact" onclick="SettingsForm.restoreContactState()" type="button" class="btn btn-warning">Cancel</button>
           
         </div>
</div>

 <!-- CONTACT INFO -->

 <!-- BEGIN KEY Config -->
 <div class="tab-pane fade p-4" id="keysConfiguration" role="tabpanel" aria-labelledby="keysConfiguration-tab">
  <div    class="keysConfigurationContainer" data-id="keysConfigurationContainer" style="color:#1d4db7; border: 1px solid #A0A0FF; max-width:600px;  border-radius:3px; ">
  <div class="row m-0" style="background-color:#90A0FF;color:#FFFFFF; text-shadow: 0px 1px 1px black;">
          <div class="col-6 p-0"><b class="ml-2"> KEYS</b></div>
          <div class="col-6 p-0"><b class="ml-2"> FUNCTIONALITY</b></div>
</div>        
  <div class="row m-0">
  <div class="col-6 p-0" style="border-right:1px solid #A0B0FF;" data-id="keyNameContainer"></div>
         <div class="col-6 p-0"  data-id="keyFunctionContainer"></div> 
 
     </div>   
     

</div>
<div class="text-center pt-4 pr-4">
                <button data-focus="" onclick="SettingsForm.updateKeyConfiguration()" data-id="saveKeys" type="button" class="btn btn-success">Save</button>
                <button data-id="cancelKeys" onclick="SettingsForm.populateKeyConfiguration(),eventStack.restoreState()" type="button" class="btn btn-warning">Cancel</button>
           
         </div>
</div>
<style type="text/css">
 [draggable='true'] {
     cursor:move !important;
 } 
</style>
<script>
  var dragSource=null; 

     function dragEnter(e){
            if(e.target!=dragSource){
                e.target.style.color="red";
                e.target.style.borderLeft="1px solid red";
            }
     } 
     function dragLeave(e){
         if(e.target!=dragSource){
        e.target.style.color="";
        e.target.style.borderLeft="";
        }
        } 

     function dragStart(e){
       //  e.preventDefault();
        dragSource=e.target;
        e.target.style.color="green";
        e.target.style.borderLeft="1px solid green";
      //  e.dataTransfer.setData("d",e.target.id);
     }
     function dragEnd(e){
        dragSource.style.color="";
        dragSource.style.borderLeft="";
       // console.log(e.target);
    }
    function drop(e){
       var s=dragSource;//document.getElementById( e.dataTransfer.getData("d"));
       var t= e.target;
     //  console.log(s.innerHTML+" : "+ t.innerHTML);
          if(s!=null && s!=t)
        swap(s,t);
        t.style.color="";
        t.style.borderLeft="";
    }

    function swap(node1, node2) {
   // var afterNode2 = node2.nextElementSibling;
    var parent = node1.parentNode;
   // node1.replaceWith(node2);
    

    var t= document.createElement("hr");
    parent.insertBefore(t, node1);
    parent.insertBefore(node1, node2);
    parent.insertBefore(node2, t);
    parent.removeChild(t);


}

</script>

 <!-- END KEY Config  -->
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

.my, .my1 {
color:#0050EF;
background-color:rgb(235,235,250);
font-size:1em;
border-bottom: 1px solid #C0D0FF;
border-left:1px solid transparent;
margin-top: 0px;
padding:5px 8px 5px 8px;
cursor:default;
    }

 .my1{
     color:#0050EF;border-bottom: 1px solid #C0D0FF;
     border-left:1px solid transparent;
     padding:5px 8px 5px 8px;
     margin-top: 1px;
   
 }
 .my1:nth-child(odd) {
    background-color:rgb(240,240,250);
}

.my1:nth-child(even) {
    background-color:rgb(245,245,250);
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
var keyDownFormatter=function(e){
         var target=e.target;
         var sVal= target.value.toLowerCase();
         switch(e.which){
             case 38:
             case 40:
               
                var val=Number(target.value);
               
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
                break;
             case 8: // Backspace  
                 if(sVal=="never" || sVal=="today"){
                    e.preventDefault();  
                    e.stopPropagation(); 
                 }
             break;
             default:
             e.preventDefault();  
             e.stopPropagation(); 

         }
     };
   var setValueFormatter=function(val){
        //val=val.toLowerCase();
        if(val==-1 || val=="-1")
           val="Never";
         else if(val==0 || val=="0")
         val="Today";
        this.value=val;
   } 

   var getValueFormatter=function(){
        var val=this.value.toLowerCase();
        if(val=="never")
           return -1;
         else if(val=="today")
         return 0;
         else
        return this.value;
   }  

SettingsForm.init = function()
{

    this.backupHistory.addEventListener("keydown",keyDownFormatter);
    this.cashHistory.addEventListener("keydown",keyDownFormatter);
     this.backupHistory.setValue=setValueFormatter;
     this.cashHistory.setValue=setValueFormatter;
     this.backupHistory.getValue=getValueFormatter;
     this.cashHistory.getValue=getValueFormatter;
    ///////////////////////////////////////
    var linesPerPage = 0 ;
    this.tabRef=SideBar.settings;
    this.saveContactState();
    this.cancelContact.onclick=function(){eventStack.restoreState()}
    this.cancelOptions.onclick=function(){
        SettingsForm.applySettings();
        eventStack.restoreState();
        
        };
    this.sendJSON("../functions.php?action=getsettings",{})
    .then(function(response) {
        SettingsForm.DATA=response;
        var _settings={};
          if(Array.isArray(response.settings))
               response.settings.forEach(function(r){
                   _settings[r.optionName]=r.value;
               });
        _settings["backupHistory"]=Number(_settings["backupHistory"]);
        _settings["cashHistory"]=Number(_settings["cashHistory"]);
        _settings["linesPerPage"]=Number(_settings["linesPerPage"]);
               //linesPerPage
        SETTINGS=_settings;
        SettingsForm.applySettings();
        SettingsForm.queryServer("../functions.php?action=init&days="+SETTINGS.cashHistory)
        .then(function(response){
        
        })  .catch(function(e){       console.log(e);     });
        Dashboard.showShortcutBanner({});
        SettingsForm.populateBackupFiles();
        SettingsForm.populateKeyConfiguration();
               
    })    .catch(function(e){       console.log(e);     });
    this.backupsTableContainer.innerHTML="";
};
SettingsForm.populateBackupFiles=function() {

         this.DATA.backups.forEach(function(row){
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

   
}
SettingsForm.updateKeyConfiguration=function(){
    var keyNameContainer=this.keyNameContainer;
    var keyFunctionContainer=this.keyFunctionContainer;
    var keys= JSON.parse(JSON.stringify(this.DATA.keyConfiguration)); 
     
  var c=  keyFunctionContainer.children;
    for(var i=0;i<keys.length;i++){
        keys[i].functionality=c[i].getAttribute("functionality");
        keys[i].functionalityCode=c[i].getAttribute("functionalityCode");
    } 
    console.log(keys);

    SettingsForm.sendJSON("../functions.php?action=updatekeyconfiguration",{"keys":keys})
       .then(function(res) {
            if(res.success) {
                SettingsForm.DATA.keyConfiguration=keys; 
              SettingsForm.showSuccess(res.message);
               }
            else
             SettingsForm.showError(res.message);
                         
         } )
       .catch(function(e){
          console.log();
         });
}

SettingsForm.populateKeyConfiguration=function() {
    var keyNameContainer=this.keyNameContainer;
    var keyFunctionContainer=this.keyFunctionContainer;
    keyNameContainer.innerHTML="";
    keyFunctionContainer.innerHTML="";
    this.DATA.keyConfiguration.forEach(function(r){
        var key=document.createElement("div");
         key.setAttribute("class","my1");
         key.setAttribute("key",r.key);
         key.setAttribute("keyCode",r.keyCode);
         key.innerHTML="<b>"+r.key+"</b>";
         keyNameContainer.appendChild(key);

         var keyFunction=document.createElement("div");
         keyFunction.setAttribute("class","my1");
         keyFunction.setAttribute("functionality",r.functionality);
         keyFunction.setAttribute("functionalityCode",r.functionalityCode);
         keyFunction.setAttribute("draggable","true");
         keyFunction.setAttribute("ondragenter","dragEnter(event)");
         keyFunction.setAttribute("ondragleave","dragLeave(event)");
         keyFunction.setAttribute("ondragstart","dragStart(event)");
         keyFunction.setAttribute("ondrop","drop(event)");
         keyFunction.setAttribute("ondragover","event.preventDefault();");
         keyFunction.setAttribute("ondragend","dragEnd(event)");
         keyFunction.innerHTML=r.functionality;
         keyFunctionContainer.appendChild(keyFunction);
    });
   // <div class="my1" > Alt + A</div>
   // <div ondragenter="dragEnter(event)" ondragleave="dragLeave(event)" ondragstart="dragStart(event)"   ondrop="drop(event)" ondragover="event.preventDefault();"  ondragend="dragEnd(event)" class="my1" draggable="true" > Add New Account</div>
               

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

SettingsForm.updateOptions=function(){
    var menuPos=SettingsForm.menuPositionLeft.checked?0:1;
  var options=[
        {a:"autoApplyGst",b:this.autoApplyGst.checked?1:0},
        {a:"autoApplyDiscount",b:this.autoApplyDiscount.checked?1:0},
        {a:"overridePrice",b:this.overridePrice.checked?1:0},
        {a:"showCurrencyNotes",b:this.showCurrencyNotes.checked?1:0},
        {a:"backupHistory",b:this.backupHistory.getValue()},    /// Must invoke custome getValue function
        {a:"cashHistory",b:this.cashHistory.getValue()},
        {a:"fontSize",b: this.fontSize.value},
        {a:"linesPerPage",b:this.linesPerPage.value},
        {a:"menuPosition",b:menuPos},
        {a:"stockAlerts",b:this.stockAlerts.checked?1:0} 

    ];
  // console.log(obj); 

   SettingsForm.sendJSON("../functions.php?action=updateoptions",{"options":options})
       .then(function(res) {
            if(res.success) {
              // SETTINGS=obj;
              SettingsForm.showSuccess("Settings updated Successfully");
                // UPDATE settings Field
                options.forEach(function(row){
                    SETTINGS[row.a]=row.b;
                   });
               }
            else{
             SettingsForm.showError(res.message);
            }
            SettingsForm.applySettings(); 
                         
         } )
       .catch(function(e){
          console.log();
         });

   

}
SettingsForm.updateContact=function(){
    var obj={
        "storeName":SettingsForm.storeName.value,
        "email":SettingsForm.email.value,
        "contact":SettingsForm.contact.value,
        "whatsApp":SettingsForm.whatsApp.value
       }
       SettingsForm.sendJSON("../functions.php?action=updatecontact",obj)
       .then(function(res){
                         if(res.success){
                            SettingsForm.showSuccess("Contacts updated Successfully");
                            SettingsForm.saveContactState();
                            if(Dashboard){
                                Dashboard.storeName.innerText=SettingsForm.storeName.value;
                            }    
                         }
                         else
                         SettingsForm.showError(res.message)    ;
                         
                    })
                    .catch(function(e){
                         console.log(e);
                    });
                
}

SettingsForm.applySettings=function(){
        SettingsForm.populateWith(SETTINGS);
        SettingsForm.backupHistory.setValue(SETTINGS.backupHistory);
        SettingsForm.cashHistory.setValue(SETTINGS.cashHistory);
        document.body.style.fontSize=SETTINGS.fontSize+"em";
        this.fontSize.setAttribute("title",SETTINGS.fontSize);
        var menuP=Number(SETTINGS.menuPosition); 
        if(menuP==0){
            SettingsForm.menuPositionLeft.checked=true
            SideBar.NavigateLeft();
        }
        else if(menuP==1){
            SettingsForm.menuPositionRight.checked=true
            SideBar.NavigateRight();
        }

}
SettingsForm.saveContactState=function(){
    this.contactState={
        "storeName":this.storeName.value,
        "email":this.email.value,
        "contact":this.contact.value,
        "whatsApp":this.whatsApp.value
       };
}

SettingsForm.restoreContactState=function(){
   if(this.contactState){
     var contactState=this.contactState;  
       this.storeName.value=contactState.storeName;
       this.email.value= contactState.email;
       this.contact.value = contactState.contact;
       this.whatsApp.value =contactState.whatsApp;
       }
}


</script>