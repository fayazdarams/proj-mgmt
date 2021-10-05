<?php
    if(!isset($include_all))
      exit();
?>
<div id="ReceiptPrintPage" style="text-size:1.2em;" class="container bootdey bg-white">

      <style type="text/css">
            .receipt { 
            border-right:1px solid #c8c8c8;
            padding-left:4px;
            }
            .receipt:first-child{
            border-left:0px solid #c8c8c8; 
            }
            .receipt:last-child{
            border-right:0px solid #c8c8c8; 
            }

            .receipt-heading{
            border-bottom:1px solid #c8c8c8;
            border-right:1px solid #c8c8c8; 
            border-top:#c8c8c8 1px solid;
            font-family:Verdana, Geneva, sans-serif;
            text-align:center;
            font-size:13px;
            }
            .receipt-heading:first-child{
            border-left:0px solid #c8c8c8; 
            }
            .receipt-heading:last-child{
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
                                    <td width="10%" height="28" class="receipt-heading"><strong>S.NO</strong></td>
                                    <td width="10%" class="receipt-heading"><strong>Entered on </strong></td>
                                    <td width="10%" class="receipt-heading"><strong>Received on </strong></td>
                                    <td width="10%" class="receipt-heading"><strong>Mode</strong></td>
                                    <td width="10%" class="receipt-heading"><strong>Amount</strong></td>
                                    <td width="30%" class="receipt-heading"><strong>Remarks</strong></td>
                              </tr>

                              <tr data-id="footer" height="35">
                                    <td colspan="0" class="receipt-heading"><strong >Total</strong></td>
                                    <td colspan="6" class="receipt-heading"><strong data-id="total">0</strong></td>
                              </tr> 
                  </table>
                  </td>
            </tr>

      </table>
</div>
  


<script type="text/javascript">
    
    
    var ReceiptPrintPage=new DataForm("ReceiptPrintPage"); 

    ReceiptPrintPage.init=function(){};

    ReceiptPrintPage.populate=function(obj)
    {
        
        var party,receipt;

          party=obj.party;  
          receipt=obj.receipt;
                
                                          
          this.header;
          var total=0;  
                
          ReceiptPrintPage.partyName.innerText=party.printName;
          ReceiptPrintPage.address.innerText=party.address;
          ReceiptPrintPage.mobile.innerText=party.mobile;
          
         var tr=document.createElement("TR");
          var str="";
          var index=0;
         // var length= receipt.length;
          var length= Math.max(35,receipt.length);
            var actualLength=receipt.length;
          var row;
          var sno;
          $(".receipt_temp").remove();
          for(;index<length;index++){
                      if(index>actualLength-1)
                      {
                                row={};
                                row.name=" "
                                row.entryDate=" ";
                                row.receiptDate=" ";
                                row.mode=" ";
                                row.amount=" ";
                                row.remarks=" "
                                sno="&nbsp;";
                      } 
                      else
                      {
                                row=receipt[index];
                                sno=(index+1)+".";
                                total+=Number(row.amount); 
                                if(row.remarks==null ||  row.remarks=="null")
                                row.remarks="";
                      }
                      var tr=document.createElement("TR");
                      tr.setAttribute("class","receipt_temp");
                      str='<td align="center" class="receipt">'+ sno +'</td>';
                      str+='<td align="center" class="receipt">'+ row.entryDate+"</td>";
                      str+='<td align="center" class="receipt">'+ row.receiptDate+"</td>";
                      str+='<td align="center" class="receipt">'+ row.mode+"</td>";
                      str+='<td align="right" class="receipt">'+ row.amount+"</td>"; 
                      str+='<td cell-padding="10" class="receipt"> &nbsp;&nbsp;'+ row.remarks+"</td>"; 
                      tr.innerHTML=str;
                      ReceiptPrintPage.header.parentNode.insertBefore(tr,ReceiptPrintPage.footer);
          }
          ReceiptPrintPage.total.innerText=total;   
    };

    ReceiptPrintPage.show=function()
    {
          this.getRoot().style.display="block";
    }      

    ReceiptPrintPage.hide=function()
    {
          this.getRoot().style.display="none";
    };

</script>

