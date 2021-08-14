
<div id="ItemLedgerPrintPage" style="text-size:1.2em;" class="container bootdey bg-white">

<style type="text/css">
        .ItemLedgerPrintPage { 
           // border-right:1px solid #c8c8c8;
            padding-left:4px;
          }
          .ItemLedgerPrintPage:first-child{
            border-left:0px solid #c8c8c8; 
          }
          .ItemLedgerPrintPage:last-child{
            border-right:0px solid #c8c8c8; 
          }

          .ItemLedgerPrintPage-heading{
            border-bottom:1px solid #c8c8c8;
            border-right:1px solid #c8c8c8; 
            border-top:#c8c8c8 1px solid;
            font-family:Verdana, Geneva, sans-serif;
            text-align:center;
            font-size:13px;
          }
          .ItemLedgerPrintPage-heading:first-child{
            border-left:0px solid #c8c8c8; 
          }
          .ItemLedgerPrintPage-heading:last-child{
            border-right:0px solid #c8c8c8; 
          }
</style>

<table style="box-sizing:border-box; border:1px dashed #c8c8c8;" width="100%" border="0" cellspacing="0" cellpadding="0">
  
    
  <tr>
          <td height="" style="text-align:center;" >
              <strong  style="text-align:center; font-size:1.5em; font-family:Verdana, Geneva, sans-serif;">Item Ledger</strong>
          </td>
  </tr>

  <tr>
          <td height="" style="text-align:center;" >
                <strong  style="text-align:center;font-size:1.3em; font-family:Verdana, Geneva, sans-serif;">Item :<span data-id="partyName"></span> </strong>
          </td>
  </tr>
  



  <tr> 
        <td align="center"  height="25"><strong>(From: To:)</strong></td>         
  </tr>


  <tr>
        <td style="padding:0px;" >
                <table width="100%" border="0" cellspacing="1" cellpadding="0">
                          <tr data-id="header">
                                <td width="15%" height="28" class="ItemLedgerPrintPage-heading"><strong>Date</strong></td>
                                <td width="10%" class="ItemLedgerPrintPage-heading"><strong>Vch No.</strong></td>
                                <td width="35%" class="ItemLedgerPrintPage-heading"><strong>Party</strong></td>
                                <td width="20%" class="ItemLedgerPrintPage-heading"><strong>Quantity In</strong></td>
                                <td width="20%" class="ItemLedgerPrintPage-heading"><strong>Quantity Out</strong></td>
                          </tr>
                                    calsc
                          <tr data-id="footer" height="35" style="border-top: #c8c8c8 1px solid;">
                                <td colspan="4" class="ItemLedgerPrintPage"></td>
                                <td colspan="1" align="center" class="ItemLedgerPrintPage"><strong>Total</strong></td>
                                <td align="right" colspan="1" class="ItemLedgerPrintPage"><strong data-id="debitTotal">0</strong></td>
                                <td align="right" colspan="1" class="ItemLedgerPrintPage"><strong data-id="creditTotal">0</strong></td>
                                <td colspan="1" class="ItemLedgerPrintPage"></td>
                          </tr> 

                          <tr height="35">
                          <td colspan="3" class="ItemLedgerPrintPage"><strong ></strong></td>
                                <td colspan="2" align="right" class="ItemLedgerPrintPage"><strong data-id="crDr"></strong></td>
                                <td colspan="2" align="center" class="ItemLedgerPrintPage"><strong data-id="balance">0</strong></td>
                                <td colspan="1" class="ItemLedgerPrintPage"><strong></strong></td>
                          </tr> 
                </table>
        </td>
  </tr>
</table>
</div>





<script type="text/javascript">

var ItemLedgerPrintPage=new DataForm("ItemLedgerPrintPage");

ItemLedgerPrintPage.init=function(){};

ItemLedgerPrintPage.populate=function(obj) 
{
    
    console.log(obj);
    var party;
    var ledger;    
      party=obj.party[0];  
      ledger= obj.accountLedger;        
    //  ItemLedgerPrintPage=obj.ItemLedgerPrintPage;
            
                                      
      this.header;
      var total=0;  
            
     this.partyName.innerText=party.printName;
     // ItemLedgerPrintPage.address.innerText=party.address;
     // ItemLedgerPrintPage.mobile.innerText=party.mobile;
      
     var tr=document.createElement("TR");
      var str="";
      var index=0;
       ledger.insert(0,{
             date: "",
             type: "",
             vchrNo: "",
             particulars:"Op. Balance",
             narration:"",
             debit:party.openingBalanceDr,
             credit:party.openingBalanceCr,
             balance:""
       });
      var length= ledger.length;

      var row, debitTotal=0, creditTotal=0;
      
      $(".ItemLedgerPrintPage_temp").remove();
      for(index=0;index<length;index++)
      {
        row=ledger[index];
          
                  str="";
                   if(row.date && row.date.indexOf(" ")>4)
                      row.date= row.date.split(" ")[0];
                      debitTotal+=Number(row.debit);
                      creditTotal+=Number(row.credit);
                      if( debitTotal- creditTotal>0)
                           row.balance= (debitTotal- creditTotal)+" Dr ";
                       else 
                       row.balance= (creditTotal - debitTotal)+" Cr ";

                  var tr=document.createElement("TR");
                  tr.setAttribute("class","ItemLedgerPrintPage_temp");
                  str+='<td align="left" class="ItemLedgerPrintPage">'+ row.date+"</td>";
                  str+='<td align="center" class="ItemLedgerPrintPage">'+ row.type+"</td>";
                  str+='<td align="left" class="ItemLedgerPrintPage">'+ row.vchrNo+"</td>";
                  str+='<td align="left" class="ItemLedgerPrintPage">'+ row.particulars+"</td>"; 
                  str+='<td align="center" class="ItemLedgerPrintPage">'+ row.narration+"</td>"; 
                  str+='<td align="right" class="ItemLedgerPrintPage">'+ row.debit+"</td>"; 
                  str+='<td align="right" class="ItemLedgerPrintPage">'+ row.credit+"</td>"; 
                  str+='<td align="right" class="ItemLedgerPrintPage">'+ row.balance+"</td>"; 
                  //str+='<td cell-padding="10" class="ItemLedgerPrintPage"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
                  tr.innerHTML=str;
                  ItemLedgerPrintPage.footer.parentNode.insertBefore(tr,ItemLedgerPrintPage.footer);
      }
      ItemLedgerPrintPage.debitTotal.innerText=debitTotal;   
      ItemLedgerPrintPage.creditTotal.innerText=creditTotal; 
              if( debitTotal- creditTotal>0){
                  ItemLedgerPrintPage.crDr.innerText="Debit Balance: ";     
                   ItemLedgerPrintPage.balance.innerText= (debitTotal- creditTotal);
                 }
            else  if( creditTotal - debitTotal >0) { 
               ItemLedgerPrintPage.crDr.innerText="Credit Balance: ";     
               ItemLedgerPrintPage.balance.innerText= (creditTotal-debitTotal);
              }
              else {  /// 0
              ItemLedgerPrintPage.crDr.innerText="Balance: ";     
               ItemLedgerPrintPage.balance.innerText= "0";
              }
     
};

ItemLedgerPrintPage.show=function()
{
      this.getRoot().style.display="block";
}      

ItemLedgerPrintPage.hide=function()
{
      this.getRoot().style.display="none";
};

</script>

