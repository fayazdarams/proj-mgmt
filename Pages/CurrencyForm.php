
    <!--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabulator/4.9.3/css/semantic-ui/tabulator_semantic-ui.min.css"/>
    
   
    
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  
    
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
 
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  
  <script src="https://momentjs.com/downloads/moment-with-locales.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="style.css?a=2">
  
-->
 <style type="text/css">
  
  .notesHeader, .notesFooter{
    background-color:#fffabe; 
  }
  .notes-border-t {
    border-top: 1px solid #d5c188;
  }
  .notes-border-r {
    border-right: 1px solid #d5c188;
  }
  .notes-border-b {
    border-bottom: 1px solid #d5c188;
  }
  .notes-border-l {
    border-left: 1px solid #d5c188;
  }
  .notes-border-x {
    border-right: 1px solid #d5c188;
    border-left: 1px solid #d5c188;
  }
  .notes-border-y {
    border-top: 1px solid #d5c188;
    border-bottom: 1px solid #d5c188;
  }

  .note {
      background-color:#fffabe;
      text-align:center;
      border-bottom: 1px solid #d5c188;
      border-right: 1px solid #d5c188;
      cursor:pointer;
  }
  .note:hover {
    background-color:#efe9be; 
    transform: scale(1.09);
    position:relative;
  }
  .notesContainer {
    height:200px; 
    overflow-y:auto;
    border: 1px dashed #d5c188;
  }
  .notesContainer > div {
    display:flex;
    color:red;
    
  }
  .notesContainer > div:hover{
      background-color:rgba(0,0,0,0.1);
      cursor:default;
     
  }
  .notesContainer > div > .info-node {
    flex-grow:1;
  }
 </style>

    <div id="cashForm" class="modal fade mt-4" id="_cash" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width:650px;" role="document">
            <div class="modal-content">
                  <div style=" background-color:#fffbcb;" class="container shadow card px-4 pb-0 pt-1">
                   <div class="row p-2">
                    <div class="col-12 text-center  text-primary" style="font-size:1.2em;">
                     <b data-id="Dar">Cash</b>
                        
                     </div>
                   </div>
                <div class="text-center notesHeader notes-border-t notes-border-x ">Amount To Pay : <span data-id="amountToPay" class="amountToPay">2323</span></div>   
                <div class="modal-bodyyyyy mx-10">
                    <!--  BODY-->

                       <div class="wrapper" style="border:1px solid #d5c188;">
                           <div style="height:100%; width:100px;" class="">
                            <div class="note"> 5</div>
                            <div class="note"> 10</div>
                            <div class="note"> 20</div>
                            <div class="note"> 50</div>
                            <div class="note"> 100</div>
                            <div class="note"> 200</div>
                            <div class="note"> 500</div>
                            <div class="note"> 1000</div>
                            <div class="note"> 2000</div>
                          </div>
                           <div class="" style="width:100%;background-color: #fffbce">
                               <div data-id="notesContainer" class="notesContainer m-2 p-1"></div>
                          </div>
                       </div> 
                       <div class="wrapper pr-2 py-1 notesFooter notes-border-b notes-border-x"> 
                            <input data-id="manualAmount" type="number" class="form-control manualAmount notes-border-x notes-border-y ml-1 mr-4" style="width:90px;height:30px;" />
                            <div data-id="paidContainer" class="paidContainer"> Paid:</div>
                            <div data-id="balanceContainer" class="balanceContainer ml-4">Balance:</div>
                            <div data-id="changeAmountContainer" class="changeAmountContainer ml-4">Change Amount:</div>
                       </div> 

                        <div class="cardb px-2 pb-2" style="">
                       
                            <div class="row mt-2 mr-2">
                                <div class="col">
                                </div>
                                <div class="col-2">
                                 <button  data-focus=" " data-id="submit"  class="btn btn-success">Submit</button>
                                </div>
                            </div>

                        </div>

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

                    <!--  BODY END-->
                </div>
            </div>
        </div>
    </div>
   <?php 
    // include "DataForm.php";
   ?> 

  
   <script>

var CurrencyForm= new DataForm("cashForm");
CurrencyForm.show=function(amount){
  this.clear();
  if(amount)
     this.setAmountToPay(amount);
  $(this.getRoot()).modal("show");
} 
CurrencyForm.hide=function(){
  $(this.getRoot()).modal("hide");
} 
CurrencyForm.setOnSubmit=function(callback){
   this.submitCallback=callback;
}

CurrencyForm.setAmountToPay=function(amount){
   this.amountToPay.innerHTML=amount;
}
CurrencyForm.clear=function(){
  this.notesContainer.innerHTML="";
  this.notesContainer._paint();
  this.manualAmount.value="";
  this.amountToPay.innerHTML="0";
  this.paidContainer.innerHTML="Paid :";
  this.balanceContainer.innerHTML="Balance :";
  this.changeAmountContainer.innerHTML="Change Amount :";
}
CurrencyForm.init=function(){
  var _this=this;
   this.submit.onclick=function(){
       if(typeof _this.submitCallback ==="function")
       _this.submitCallback(_this.getAmountToPay(), _this.getTotalPaidAmount());
       _this.hide();
   };
   
     this.notesContainer._paint=function(){
          var amountToPay=_this.getAmountToPay();   
           var paid= _this.getTotalPaidAmount();
         _this.paidContainer.innerHTML="Paid : "+paid;
           var bal=(amountToPay-paid);
            if(bal<0){
             _this.balanceContainer.innerHTML="Balance : 0";
              _this.changeAmountContainer.innerHTML="Change Amount : "+Math.abs(bal);
           }
          else{
           _this.balanceContainer.innerHTML="Balance : "+bal;
           _this.changeAmountContainer.innerHTML="Change Amount : 0";    
        }
     };
    this.manualAmount.onkeyup=function(){
        
         _this.notesContainer._paint();   
       }

  this.getTotalPaidAmount=function(){
    var _paid=Number(_this.manualAmount.value); 
     _this.notesContainer.childNodes.forEach(function(c){
       _paid+=  Number(c.getAttribute("val")) *Number(c.getAttribute("count"));
    });
    return _paid;
  };
  this.getAmountToPay=function(){
      return Number(_this.amountToPay.innerText.trim()); 
  }

$(".note").click(function(e){
          var amount= this.innerText.trim(); 
          var nc=$(".notesContainer")[0]; 
          var t= $(".notesContainer [val="+amount+"]");

          var _paid=_this.getTotalPaidAmount();
          var _amountToPay=_this.getAmountToPay();
            
             if(_paid>=_amountToPay){
                 return; 
             }

            if(t.length==0){
                var newNode=document.createElement("DIV");
                  newNode.setAttribute("val",amount);
                  newNode.setAttribute("count","1");
                 // newNode.innerHTML=amount+" x 1";
                  var infoNode=document.createElement("DIV");
                     infoNode.setAttribute("class"," p-1 info-node");
                     //infoNode.innerHTML=amount+" x 1";
                  newNode.appendChild(infoNode);   
                  var counterContainer=document.createElement("DIV");
                 // counterContainer.setAttribute("style","float:right;");
                  counterContainer.setAttribute("class","p-1");
                  var plusBtn=document.createElement("DIV");
                    plusBtn.setAttribute("class","d-inline-block mr-1");
                    plusBtn.onclick=function(){
                        if(_this.getTotalPaidAmount()>=_this.getAmountToPay())
                            return;
                        var parent=this.parentNode.parentNode;
                        parent.setAttribute("count",Number(parent.getAttribute("count"))+1);
                        parent._paint();
                    }
                    plusBtn.innerHTML='<i class="text-primary fa fw fa-plus-circle"></i>';
                 var minusBtn=document.createElement("DIV");
                    minusBtn.setAttribute("class","d-inline-block");
                    minusBtn.onclick=function(){
                        var parent=this.parentNode.parentNode;
                        var count=Number(parent.getAttribute("count"))-1;
                        if(count>0){
                        parent.setAttribute("count",count);
                        parent._paint();
                        }
                        else {
                            parent.parentNode.removeChild(parent);
                            nc._paint();
                        }
                    }
                    minusBtn.innerHTML='<i class="text-danger fa fw fa-minus-circle"></i>';
                    counterContainer.appendChild(plusBtn);
                    counterContainer.appendChild(minusBtn);  
                  newNode.appendChild(counterContainer);
                  newNode._paint=function(){
                      var infoNode= this.querySelector(".info-node");
                      infoNode.innerHTML= this.getAttribute("val")+" x "+this.getAttribute("count");
                      nc._paint();
                     // console.log(paid); 
                  };
                 
                 
               nc.appendChild(newNode);
               newNode._paint(); 
            }else{
               var tag= t[0];
               var count=Number(tag.getAttribute("count"));
                count++;
                tag.setAttribute("count",count);
                tag._paint();
                nc._paint();
               // tag.innerHTML=tag.getAttribute("val")+" x "+count;
                
            }
        }).mousedown(function(e){
            e.preventDefault();
        });


};

CurrencyForm.init();

CurrencyForm.setOnSubmit(function(amountToPay,paidAmount){
   console.log(amountToPay+" "+ paidAmount);
});
 

    </script>   

    <!--------  MODAL END -->