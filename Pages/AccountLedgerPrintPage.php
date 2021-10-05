<?php
    if(!isset($include_all))
      exit();
?>
<div id="AccountLedgerPrintPage" style="text-size:1.2em;" class="container bootdey bg-white">

    <style type="text/css">
            .AccountLedgerPrintPage { 
               // border-right:1px solid #c8c8c8;
                padding-left:4px;
              }
              .AccountLedgerPrintPage:first-child{
                border-left:0px solid #c8c8c8; 
              }
              .AccountLedgerPrintPage:last-child{
                border-right:0px solid #c8c8c8; 
              }

              .AccountLedgerPrintPage-heading{
                border-bottom:1px solid #c8c8c8;
                border-right:1px solid #c8c8c8; 
                border-top:#c8c8c8 1px solid;
                font-family:Verdana, Geneva, sans-serif;
                text-align:center;
                font-size:13px;
              }
              .AccountLedgerPrintPage-heading:first-child{
                border-left:0px solid #c8c8c8; 
              }
              .AccountLedgerPrintPage-heading:last-child{
                border-right:0px solid #c8c8c8; 
              }
    </style>

    <table style="box-sizing:border-box; border:1px dashed #c8c8c8;" width="100%" border="0" cellspacing="0" cellpadding="0">
      
        
      <tr>
              <td height="" style="text-align:center;" >
                  <strong  style="text-align:center; font-size:1.5em; font-family:Verdana, Geneva, sans-serif;">Account Ledger</strong>
              </td>
      </tr>

      <tr>
              <td height="" style="text-align:center;" >
                    <strong  style="text-align:center;font-size:1.3em; font-family:Verdana, Geneva, sans-serif;">Account :<span data-id="partyName"></span> </strong>
              </td>
      </tr>
      
  <!--
      <tr> 
            <td align="center"  height="25"><strong>(From: To:)</strong></td>         
      </tr>
            -->

      <tr>
            <td style="padding:0px;" >
                    <table width="100%" border="0" cellspacing="1" cellpadding="0">
                              <tr data-id="header">
                                    <td width="10%" height="28" class="AccountLedgerPrintPage-heading"><strong>Date</strong></td>
                                    <td width="10%" class="AccountLedgerPrintPage-heading"><strong>Type</strong></td>
                                    <td width="10%" class="AccountLedgerPrintPage-heading"><strong>Vch No.</strong></td>
                                    <td width="13%" class="AccountLedgerPrintPage-heading"><strong>Particulars</strong></td>
                                    <td width="22%" class="AccountLedgerPrintPage-heading"><strong>Narration</strong></td>
                                    <td width="10%" class="AccountLedgerPrintPage-heading"><strong>Debit (₹)</strong></td>
                                    <td width="10%" class="AccountLedgerPrintPage-heading"><strong>Credit (₹)</strong></td>
                                    <td width="15%" class="AccountLedgerPrintPage-heading"><strong>Balance (₹)</strong></td>
                              </tr>

                              <tr data-id="footer" height="35" style="border-top: #c8c8c8 1px solid;">
                                    <td colspan="4" class="AccountLedgerPrintPage"></td>
                                    <td colspan="1" align="center" class="AccountLedgerPrintPage"><strong>Total</strong></td>
                                    <td align="right" colspan="1" class="AccountLedgerPrintPage"><strong data-id="debitTotal">0</strong></td>
                                    <td align="right" colspan="1" class="AccountLedgerPrintPage"><strong data-id="creditTotal">0</strong></td>
                                    <td colspan="1" class="AccountLedgerPrintPage"></td>
                              </tr> 

                              <tr height="35">
                              <td colspan="3" class="AccountLedgerPrintPage"><strong ></strong></td>
                                    <td colspan="2" align="right" class="AccountLedgerPrintPage"><strong data-id="crDr"></strong></td>
                                    <td colspan="2" align="center" class="AccountLedgerPrintPage"><strong data-id="balance">0</strong></td>
                                    <td colspan="1" class="AccountLedgerPrintPage"><strong></strong></td>
                              </tr> 
                    </table>
            </td>
      </tr>
    </table>
</div>

  
  


<script type="text/javascript">
  
    var AccountLedgerPrintPage=new DataForm("AccountLedgerPrintPage");

    AccountLedgerPrintPage.init=function(){};

    AccountLedgerPrintPage.populate=function(obj) 
    {
        
        console.log(obj);
        var party;
        var ledger;  

        var modifiedData= AccountLedgerPrintPage.modify(obj); 
          party=obj.party[0];  
          ledger= modifiedData.data;        
        //  AccountLedgerPrintPage=obj.AccountLedgerPrintPage;
                
                                          
          this.header;
          var total=0;  
                
         this.partyName.innerText=party.printName;
         // AccountLedgerPrintPage.address.innerText=party.address;
         // AccountLedgerPrintPage.mobile.innerText=party.mobile;
          
         var tr=document.createElement("TR");
          var str="";
          var index=0;
         
          var length= ledger.length;

          var row, debitTotal= modifiedData.metadata.debitTotal, creditTotal= modifiedData.metadata.creditTotal;
          
          $(".AccountLedgerPrintPage_temp").remove();
          for(index=0;index<length;index++)
          {
            row=ledger[index];
              
                      str="";

                      var tr=document.createElement("TR");
                      tr.setAttribute("class","AccountLedgerPrintPage_temp");
                      str+='<td align="left" class="AccountLedgerPrintPage">'+ row.date+"</td>";
                      str+='<td align="center" class="AccountLedgerPrintPage">'+ row.type+"</td>";
                      str+='<td align="left" class="AccountLedgerPrintPage">'+ row.vchrNo+"</td>";
                      str+='<td align="left" class="AccountLedgerPrintPage">'+ row.particulars+"</td>"; 
                      str+='<td align="center" class="AccountLedgerPrintPage">'+ row.narration+"</td>"; 
                      str+='<td align="right" class="AccountLedgerPrintPage">'+ row.debit+"</td>"; 
                      str+='<td align="right" class="AccountLedgerPrintPage">'+ row.credit+"</td>"; 
                      str+='<td align="right" class="AccountLedgerPrintPage">'+ row.balance+"</td>"; 
                      //str+='<td cell-padding="10" class="AccountLedgerPrintPage"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
                      tr.innerHTML=str;
                      AccountLedgerPrintPage.footer.parentNode.insertBefore(tr,AccountLedgerPrintPage.footer);
          }
          AccountLedgerPrintPage.debitTotal.innerText=modifiedData.metadata.debitTotal;   
          AccountLedgerPrintPage.creditTotal.innerText=modifiedData.metadata.creditTotal; 
          AccountLedgerPrintPage.crDr.innerText= modifiedData.metadata.balanceText;    
          AccountLedgerPrintPage.balance.innerText=  modifiedData.metadata.balance;       
         
    };

AccountLedgerPrintPage.modify=function(data){
var ledger=data.accountLedger;
var party=data.party[0]; 
  
   var length= ledger.length;
var modifiedData={
    data:[],
    metadata:{}
};
ledger.forEach(function(el){
  var o={};
  Object.assign(o,el);
  modifiedData.data.push(o);  
});
modifiedData.data.insert(0,{
                 date: "",
                 type: "OP",
                 vchrNo: "",
                 particulars:"Op. Balance",
                 narration:"",
                 debit:party.openingBalanceDr==0?"":party.openingBalanceDr,
                 credit:party.openingBalanceCr==0?"":party.openingBalanceCr,
                 balance:""
           });

var  debitTotal=0, creditTotal=0;
modifiedData.data.forEach(function(row){
        // var  row=ledger[i];
               if(row.date && row.date.indexOf(" ")>4)
                  row.date= row.date.split(" ")[0];
                  debitTotal+=Number(row.debit);
                  creditTotal+=Number(row.credit);
                  if(row.debit !=0)
                  row.debit=NumberFormat(row.debit);
                  if( row.credit !=0)
                  row.credit=NumberFormat(row.credit);
                  if( debitTotal- creditTotal>0)
                       row.balance= NumberFormat(debitTotal- creditTotal)+" Dr ";
                   else 
                   row.balance= NumberFormat(creditTotal - debitTotal)+" Cr ";
            // modifiedData.data.push(row);      
      });

      if( debitTotal- creditTotal>0){
                    modifiedData.metadata.balanceText="Debit Balance: ";     
                      modifiedData.metadata.balance= NumberFormat(debitTotal- creditTotal);
                     }
                else  if( creditTotal - debitTotal >0) { 
                  modifiedData.metadata.balanceText="Credit Balance: ";     
                   modifiedData.metadata.balance= NumberFormat(creditTotal-debitTotal);
                  }
                  else {  /// 0
                    modifiedData.metadata.balanceText="Balance: ";     
                  modifiedData.metadata.balance= 0.00;
                  }


      modifiedData.metadata.debitTotal= NumberFormat(debitTotal);
      modifiedData.metadata.creditTotal= NumberFormat(creditTotal);
    return modifiedData;     

}

    AccountLedgerPrintPage.show=function()
    {
          this.getRoot().style.display="block";
    }      

    AccountLedgerPrintPage.hide=function()
    {
          this.getRoot().style.display="none";
    };

</script>

