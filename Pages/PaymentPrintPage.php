
<?php
    if(!isset($include_all))
      exit();
?>
<div id="PaymentPrintPage" style="text-size:1.2em;" class="container bootdey bg-white">

      <style type="text/css">
            .payment { 
            border-right:1px solid #c8c8c8;
            padding-left:4px;
            }
            .payment:first-child{
            border-left:0px solid #c8c8c8; 
            }
            .payment:last-child{
            border-right:0px solid #c8c8c8; 
            }

            .payment-heading{
            border-bottom:1px solid #c8c8c8;
            border-right:1px solid #c8c8c8; 
            border-top:#c8c8c8 1px solid;
            font-family:Verdana, Geneva, sans-serif;
            text-align:center;
            font-size:13px;
            }
            .payment-heading:first-child{
            border-left:0px solid #c8c8c8; 
            }
            .payment-heading:last-child{
            border-right:0px solid #c8c8c8; 
            }
      </style>

      <table style="box-sizing:border-box; border:1px solid #c8c8c8;" width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                  <td height="" style="text-align:center;" >
                        <strong  style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">RECEIPTS</strong>
                  </td>
            </tr>
            
            <tr>
                  <td width="100%" height="10">
                        <table style="box-sizing:border-box;margin:0px;" width="60%" border="0" cellspacing="0" cellpadding="0">
                              <tr>
                                    <td  width="30%" height="25"><strong>Name :</strong></td>  
                                    <td width="70%" data-id="partyName"></td>
                              </tr>
                              <tr>
                                    <td  width="30%" height="25"><strong>Address :</strong></td> 
                                    <td width="70%" data-id="address"></td>
                              </tr>
                              
                              <tr>
                                    <td  width="30%" height="25"><strong>Cell :</strong></td>  
                                    <td width="70%" data-id="mobile"></td>
                              </tr>  
                        </table>
                 </td>
            </tr>
           
            <tr>
                  <td style="padding:0px;" >
                        <table width="100%" border="0" cellspacing="1" cellpadding="0">
                              <tr data-id="header">
                                    <td width="10%" height="28" class="payment-heading"><strong>S.NO</strong></td>
                                    <td width="10%" class="payment-heading"><strong>Entered on </strong></td>
                                    <td width="10%" class="payment-heading"><strong>Paid on </strong></td>
                                    <td width="10%" class="payment-heading"><strong>Mode</strong></td>
                                    <td width="10%" class="payment-heading"><strong>Amount</strong></td>
                                    <td width="30%" class="payment-heading"><strong>Remarks</strong></td>
                              </tr>

                              <tr data-id="footer" height="35">
                                    <td colspan="0" class="payment-heading"><strong >Total</strong></td>
                                    <td colspan="6" class="payment-heading"><strong data-id="total">0</strong></td>
                              </tr> 
                  </table>
                  </td>
            </tr>

      </table>
</div>
  


<script type="text/javascript">
  
    var PaymentPrintPage=new DataForm("PaymentPrintPage"); 

    PaymentPrintPage.init=function(){};

    PaymentPrintPage.populate=function(obj)
    {
        
      console.log(obj)
        var party,payment;

          party=obj.party;  
          payment=obj.payment;
                
                                          
          this.header;
          var total=0;  
                
          PaymentPrintPage.partyName.innerText=party.printName;
          PaymentPrintPage.address.innerText=party.address;
          PaymentPrintPage.mobile.innerText=party.mobile;
          
         var tr=document.createElement("TR");
          var str="";
          var index=0;
         // var length= payment.length;
          var length= Math.max(35,payment.length);
            var actualLength=payment.length;
          var row;
          var sno;
          $(".payment_temp").remove();
          for(;index<length;index++)
          {
                      if(index>actualLength-1)
                      {
                                row={};
                                row.name=" "
                                row.entryDate=" ";
                                row.paymentDate=" ";
                                row.mode=" ";
                                row.amount=" ";
                                row.remarks=" "
                                sno="&nbsp;";
                                
                      } 
                      else
                      {
                                row=payment[index];
                                sno=(index+1)+".";
                                total+=Number(row.amount); 
                                if(row.remarks==null || row.remarks=="null")
                                row.remarks="";
                      }
                      var tr=document.createElement("TR");
                      tr.setAttribute("class","payment_temp");
                      str='<td align="center" class="payment">'+ sno +'</td>';
                      str+='<td align="center" class="payment">'+ row.entryDate+"</td>";
                      str+='<td align="center" class="payment">'+ row.paymentDate+"</td>";
                      str+='<td align="center" class="payment">'+ row.mode+"</td>";
                      str+='<td align="right" class="payment">'+ row.amount+"</td>"; 
                      str+='<td cell-padding="10" class="payment"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
                      tr.innerHTML=str;
                      PaymentPrintPage.header.parentNode.insertBefore(tr,PaymentPrintPage.footer);
          }
          PaymentPrintPage.total.innerText=total;   
    };

    PaymentPrintPage.show=function()
    {
          this.getRoot().style.display="block";
    }      

    PaymentPrintPage.hide=function()
    {
          this.getRoot().style.display="none";
    };

</script>

