
<div id="AccountForm" class="container shadow card px-4 pb-4 pt-1 my-4">
<div class="row p-2">
<div class="col-12 text-center  text-primary" style="">
   <b data-id="title">ADD NEW Account </b>
  </div>
 </div>

  <div class="row">
    <div class="col-5">

   <!-- ITEM DETAILS --> 
    <fieldset class="cardb px-2 pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> General Details </legend>
    <div class="row m-1">
            <div class="col">name</div>
              <div class="col-8"> 
              <input autocomplete="off" data-id="name" data-field="_2" type="text" class="form-control form-control-sm" placeholder="">
              </div>  
    </div>

    <div class="row m-1">
            <div class="col">Print Name</div>
              <div class="col-8">
              <input autocomplete="off" data-id="printName" data-field="_3" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
  
  
    <div class="row m-1">
            <div class="col">Alias  </div>
              <div class="col-8">
              <input autocomplete="off" data-id="alias" data-field="_4" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
    
  
    <div class="row m-1">
            <div class="col">Address</div>
              <div class="col-8">
              <input autocomplete="off" data-id="address" data-field="_5" type="text" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

     

    <div class="row m-1">
            <div class="col-4">Mobile</div>
              <div class="col-8">
              <input data-id="mobile" data-field="_6" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
               </div> 
               
    </div>

    <div class="row m-1">
    <div class="col-4">WhatsApp</div>
         <div class="col-8">
          <input data-id="whatsapp" data-field="_7" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
           </div> 
     </div>


     <div class="row m-1">
            <div class="col"> Email</div>
              <div class="col-8">
              <input data-id="email" data-field="_8" style="max-width:200px" type="email" class="form-control form-control-sm" placeholder="">
               </div>   
    </div>
    <div class="row m-1">
    <div class="col">Fax</div>
              <div class="col-8">
              <input data-id="fax" data-field="_9" style="max-width:200px" type="fax" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>        

    <div class="row m-1">
            <div class="col"> Aadhaar No</div>
              <div class="col-8">
              <input autocomplete="off" data-id="aadhaar" data-field="_10" style="max-width:200px" type="number" class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
   

  
 

  </fieldset>
<!-- ITEM DETAILS END -->


    <style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
</style>


   


    </div>
    
    <div class="col">

<!-- ITEM PRICE INFO  -->
<fieldset class=" px-2  pb-2" style="">
    <legend class="ml-2 p-1  text-left" style=" display:inline-block; font-size:1em; width:inherit;"> Other Details </legend>
    

    <div class="row m-1">
            <div class="col"> Type of Account </div>
              <div class="col-7">
              <select data-id="group" data-field="_11" style="max-width:150px;" class="form-control form-control-sm" >
              <?php
           // include "../user.php";
            unset($u);
            $u=new User();
            $u->initConnection();
            $con=$u->getConnection();
            $rs=mysqli_query($con,"SELECT * FROM account_types");
             while($row = mysqli_fetch_row($rs)){
               echo "<option value=$row[0]>" . $row[1] . "</option>"; 
             }
             $u->closeConnection();
            
          ?>
            </select>
               </div>  
    </div>


    <div class="row m-2">
       <div class="col-5" >Opening Balance</div>
       <div class="col-4"> <input autocomplete="off" data-id="openingBalance"  style="max-width: 150px;" value=0 type="number" class="form-control form-control-sm" placeholder=""></div>
       <div class="col" style="max-width: 90px;" >
          <select class="form-control form-control-sm" data-id="openingBalanceCrDr"> 
              <option value="1">Cr.</option>
              <option value="2">Dr.</option>
          </select>
        </div>
    </div>

   
   
    <div class="row m-1">
            <div class="col">GSTIN/UIN Number</div>
            <div class="col-7"> 
              <input data-id="gstin" data-field="_14" style="max-width: 150px;" type="number"  class="form-control form-control-sm" placeholder="">
              </div>
    </div>
    <div class="row m-1">
              <div class="col">TIN/CST/VAT Number</div>
              <div class="col-7">
              <input data-id="tin" data-field="_15" style="max-width: 150px;" type="number"  class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
              <div class="col">LST Number</div>
              <div class="col-7">
              <input data-id="lst" data-field="_16" style="max-width: 150px;" type="number"  class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
              <div class="col">PAN Number</div>
              <div class="col-7">
              <input data-id="pan" data-field="_17" style="max-width: 150px;" type="text"  class="form-control form-control-sm" placeholder="">
               </div>  
    </div>

    <div class="row m-1">
            <div class="col">Ward</div>
              <div class="col-7">
              <input data-id="ward"  data-field="_18" style="max-width: 150px;" type="text"  class="form-control form-control-sm" placeholder="">
               </div>  
    </div>
      


    
    

   </fieldset>
<!--  ITEM PRICE INFO  END -->



    <div class="text-center pt-4 pr-4">
      <button data-id="save" type="button" class="btn btn-success">Save</button>
      <button data-id="cancel" type="button" class="btn btn-warning">Cancel</button>
    </div>
     <div style="visibility:hidden;" data-id="messageBox" class="alert alert-success mt-2 p-2">
       Indicates a successful action
    </div>        

    </div>
    
  </div>
</div>





<script>



   var AccountForm=document.getElementById("AccountForm"); 
   traceChildren(AccountForm,AccountForm,AccountForm);


   AccountForm
  .init = function(){
    this.name.onkeyup=function(e){
           AccountForm
          .printName.value=AccountForm
          .name.value; console.log(e);
            };
       // $('#name').tooltip({trigger:"manual",placement:"top"});
        
       };

       AccountForm.newItem = function(){
        this.save.onclick=function(){AccountForm.saveItem();};
       // this.clear(); 
        this.setTitle("Add New Account"); 
        //this.save.innerHTML="Save"; 
       // this.cancel.onclick=showDashboard;
       }
       AccountForm
      .editItem=function(obj){
            AccountForm
          .item=obj;
            this.populateWith(obj);
            this.save.onclick=function(){
                      AccountForm
                    .updateItem();
                     // confirm(AccountForm.item + "Update ele");
                      
                      };
            this.save.innerHTML="Update";          
            this.setTitle("Update Item");  
            this.cancel.onclick= showAllItems;         
       }
       AccountForm
      .setTitle= function(t){
           this.title.innerHTML=t;
       };
       AccountForm
      .clear=function(){
        this.name.value="";
        this.alias.value="";
        this.printName.value="";
        this.description.value="";
        this.openingStockQuantity.value="0";
        this.openingStockValue.value="0";
        this.salesPrice.value="0";
        this.purchasePrice.value="0";
        this.mrp.value="0";
        this.minSalesPrice.value="0";
        this.selfValuePrice.value="0";
        this.minStockLevel.value="0";
        this.minReorderLevel.value="0";
        this.messageBox.style.visibility="hidden";

       }; 
       AccountForm
      .validate=function(){
         var rval=true;
         if(this.name.value.length==0){
            rval=false;
            alert("Empty Item Name");
            this.name.focus();
         }
         else if(this.alias.value.length==0){
          rval=false;
            alert("Empty Alias Name");
            this.alias.focus(); 
         }
           return rval;
          
       }
       AccountForm
      .populateWith=function(obj){
        this.name.value=obj.name;
        this.alias.value=obj.alias;
        this.printName.value=obj.printName;
        this.description.value=obj.description;
     var ct=this.unit.children.length;
     var child;
     
        for(var i=0;i<ct;i++){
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
       AccountForm
      .getFieldsAsObject=function(){
       
          var item ={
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
 AccountForm
.updateItem= function(){
       if(!this.validate())
          return;
        var item =this.getFieldsAsObject();
        item.id=this.item.id;
        var link="";
      for(var k in item){
        link+=k+"="+encodeURIComponent(item[k])+"&";
      }

        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
             // console.log(this.responseText);
            var obj=JSON.parse(this.responseText);

           //  var mb=document.getElementById("messageBox");
              if(obj.success)
                AccountForm
              .showSuccess(obj.message);
              else
              AccountForm
            .showError(obj.message);              
              

          };
          }
          xhttp.open("GET", "../functions.php?action=updateitem&"+link, true);
          xhttp.send();

       };

 AccountForm
.showError=function(msg){
        this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };
 AccountForm
.showSuccess=function(msg){
        this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
       };     


   AccountForm.saveItem= function(){
    //if(!this.validate())
     //     return;
    

     var account={
                    _1:'',
                    _2:'',
                    _3:'',
                    _4:'',
                    _5:'',
                    _6:'',
                    _7:'',
                    _8:'',
                    _9:'',
                    _10:'',
                    _11:0,
                    _12:0,
                    _13:0,
                    _14:'',
                    _15:'',
                    _16:'',
                    _17:'',
                    _18:'',
                   };   /// new obj
     
    

     fetchFieldsFromForm(account,this,this,this);

     if(this.openingBalanceCrDr.value==1){
        account["_12"]= this.openingBalance.value;
     
     }
      else{
        account["_13"]= this.openingBalance.value;
      }
        var link="";
      for(var k in account){
        link+=k+"="+encodeURIComponent(account[k])+"&";
      }
        
        // return ;

        var xhttp = new XMLHttpRequest();
          xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
              console.log(this.responseText);
           var obj=JSON.parse(this.responseText);
           //  var mb=document.getElementById("messageBox");
              if(obj.success)
                AccountForm.showSuccess(obj.message);
              else
              AccountForm.showError(obj.message);   

              };
          }
          xhttp.open("GET", "../functions.php?action=saveaccount&"+link, true);
          xhttp.send();
}

        AccountForm
      .toggleThreshold=function(ch){
          var min_stock_level=document.getElementById("itemDetails_minStockLevel");
          var min_reorder_level=document.getElementById("itemDetails_minReorderLevel");
          if(ch){
            min_stock_level.removeAttribute("disabled");
            min_reorder_level.removeAttribute("disabled");

          }
          else{
            min_stock_level.setAttribute("disabled","true");
            min_reorder_level.setAttribute("disabled","true");
          }

}
   
 



</script>
