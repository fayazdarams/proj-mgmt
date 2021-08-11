

<div id="accountLedger-print" style="text-size:1.2em;" class="container bootdey bg-white">

    <style type="text/css">
            .accountLedger { 
                border-right:1px solid #c8c8c8;
                padding-left:4px;
              }
              .accountLedger:first-child{
                border-left:0px solid #c8c8c8; 
              }
              .accountLedger:last-child{
                border-right:0px solid #c8c8c8; 
              }

              .accountLedger-heading{
                border-bottom:1px solid #c8c8c8;
                border-right:1px solid #c8c8c8; 
                border-top:#c8c8c8 1px solid;
                font-family:Verdana, Geneva, sans-serif;
                text-align:center;
                font-size:13px;
              }
              .accountLedger-heading:first-child{
                border-left:0px solid #c8c8c8; 
              }
              .accountLedger-heading:last-child{
                border-right:0px solid #c8c8c8; 
              }
    </style>

    <table style="box-sizing:border-box; border:1px solid #c8c8c8;" width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
              <td height="" style="text-align:center;" >
                    <strong  style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">ESTIMATE</strong>
              </td>
      </tr>
        
      <tr>
              <td height="" style="text-align:center;" >
                  <strong  style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">Account Ledger</strong>
              </td>
      </tr>

      <tr>
              <td height="" style="text-align:center;" >
                    <strong  style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">Account : </strong>
                    <td width="70%" data-id="partyName"></td>
              </td>
      </tr>
      
      <tr>
              <td height="" style="text-align:center;" >
                  <td width="70%" data-id="address"></td>
              </td>
      </tr>
  
      <tr>
            <td height="" style="text-align:center;" >
                <td width="70%" data-id="mobile"></td>
            </td>
      </tr>


      <tr>
            <td height="" style="text-align:center;" >
            <td  width="30%" height="25"><strong>"From "</strong></td>       
            <td width="70%" data-id="From"></td>
            <td  width="30%" height="25"><strong>"to "</strong></td>       
            <td width="70%" data-id="to"></td>
            </td>
      </tr>


      <tr>
            <td style="padding:0px;" >
                    <table width="100%" border="0" cellspacing="1" cellpadding="0">
                              <tr data-id="header">
                                    <td width="10%" height="28" class="accountLedger-heading"><strong>Date</strong></td>
                                    <td width="10%" class="accountLedger-heading"><strong>Type</strong></td>
                                    <td width="10%" class="accountLedger-heading"><strong>Vch No.</strong></td>
                                    <td width="10%" class="accountLedger-heading"><strong>Particulars</strong></td>
                                    <td width="10%" class="accountLedger-heading"><strong>Narration</strong></td>
                                    <td width="30%" class="accountLedger-heading"><strong>Debit (₹)</strong></td>
                                    <td width="30%" class="accountLedger-heading"><strong>Credit (₹)</strong></td>
                                    <td width="30%" class="accountLedger-heading"><strong>Balance (₹)</strong></td>
                              </tr>

                              <tr data-id="footer" height="35">
                                    <td colspan="0" class="accountLedger-heading"><strong >Total</strong></td>
                                    <td colspan="6" class="accountLedger-heading"><strong data-id="debitTotal">0</strong></td>
                                    <td colspan="8" class="accountLedger-heading"><strong data-id="creditTotal">0</strong></td>
                              </tr> 

                              <tr height="35">
                                    <td colspan="0" class="accountLedger-heading"><strong >Debit Balance</strong></td>
                                    <td colspan="6" class="accountLedger-heading"><strong data-id="Balance">0</strong></td>
                              </tr> 
                    </table>
            </td>
      </tr>
    </table>
</div>

  
  


<script type="text/javascript">
    function myFunction() 
    {
            window.print();
    }

    
    var accountLedger=new DataForm("accountLedger-print");

    accountLedger.init=function(){};

    accountLedger.populate=function(obj)
    {
        
        var party,accountLedger;

          party=obj.party;  
          accountLedger=obj.accountLedger;
                
                                          
          this.header;
          var total=0;  
                
          accountLedger.partyName.innerText=party.printName;
          accountLedger.address.innerText=party.address;
          accountLedger.mobile.innerText=party.mobile;
          
         var tr=document.createElement("TR");
          var str="";
          var index=0;
          var length= accountLedger.length;
          var row;
          
          $(".accountLedger_temp").remove();
          for(;index<50;index++)
          {
                      if(index>length-1)
                      {
                                row={};
                               
                                row.date=""
                                row.type=" "
                                row.vchrNo =" ";
                                row.particulars=" ";
                                row.narration=" ";
                                row.debit=" ";
                                row.credit=" "
                                row.balance=" "
                     } 
                      else
                      {
                                row=accountLedger[index];
                                debitTotal+=Number(row.debit); 
                                creditTotal+=Number(row.credit); 
                      }
                      var tr=document.createElement("TR");
                      tr.setAttribute("class","accountLedger_temp");
                      str+='<td align="center" class="accountLedger">'+ row.date+"</td>";
                      str+='<td align="center" class="accountLedger">'+ row.type+"</td>";
                      str+='<td align="center" class="accountLedger">'+ row.vchrNo+"</td>";
                      str+='<td align="right" class="accountLedger">'+ row.particulars+"</td>"; 
                      str+='<td align="right" class="accountLedger">'+ row.narration+"</td>"; 
                      str+='<td align="right" class="accountLedger">'+ row.debit+"</td>"; 
                      str+='<td align="right" class="accountLedger">'+ row.credit+"</td>"; 
                      str+='<td align="right" class="accountLedger">'+ row.balance+"</td>"; 
                      //str+='<td cell-padding="10" class="accountLedger"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
                      tr.innerHTML=str;
                      accountLedger.header.parentNode.insertBefore(tr,accountLedger.footer);
          }
          accountLedger.debitTotal.innerText=debitTotal;   
          accountLedger.creditTotal.innerText=creditTotal;   
    };

    accountLedger.show=function()
    {
          this.getRoot().style.display="block";
    }      

    accountLedger.hide=function()
    {
          this.getRoot().style.display="none";
    };

</script>

