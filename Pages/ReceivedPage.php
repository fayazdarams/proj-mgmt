

<div id="section-to-print" style="text-size:1.2em;" class="container bootdey bg-white">

<style type="text/css">
.invoice-item { 
     border-right:1px solid #c8c8c8;
     padding-left:3px;
  }
  .invoice-item:first-child{
    border-left:0px solid #c8c8c8; 
  }
  .invoice-item:last-child{
    border-right:0px solid #c8c8c8; 
  }

  .invoice-item-heading{
    border-bottom:1px solid #c8c8c8;
     border-right:1px solid #c8c8c8; 
     border-top:#c8c8c8 1px solid;
     font-family:Verdana, Geneva, sans-serif;
     text-align:center;
     font-size:13px;
  }
  .invoice-item-heading:first-child{
    border-left:0px solid #c8c8c8; 
  }
  .invoice-item-heading:last-child{
    border-right:0px solid #c8c8c8; 
  }
</style>

<table style="box-sizing:border-box; border:1px solid #c8c8c8;" width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="" style="text-align:center;" colspan="2">
          <strong  style="text-align:center;color:tomato; font-size:35px; font-family:Verdana, Geneva, sans-serif;">ESTIMATE</strong>
        </td>
  </tr>
     <!--
       <tr>
            <td style="text-align:center;" colspan="2" >
            K.P Road, General Bus Stand, Anantnag<br>
            <b style="font-size:0.8em">Tel.: +91 0000000000 | +91 0000000000 Email: xyz@gmail.com</b> 
            </td>
     </tr> 
-->
  

  <tr>
    <td width="61%" height="28">
        <table style="box-sizing:border-box;margin:10px;" width="60%" border="0" cellspacing="0" cellpadding="0">
        <tr>
        <td  width="40%" height="25"><strong>Party Details:: </strong></td>  <td width="75%"></td>
      </tr>
        <tr>
        <td  width="40%" height="25"><strong>Name :</strong></td>  <td width="75%" data-id="partyName">Samsung</td>
      </tr>
      <tr>
        <td  width="40%" height="25"><strong>Address :</strong></td>  <td width="75%" data-id="partyAddress">KP Roas</td>
      </tr>

      <tr>
        <td  width="40%" height="25"><strong>Cell :</strong></td>  <td width="75%" data-id="partyCell">4567</td>
      </tr>  
    </table></td>
    <td width="39%" align="right">
        <table style="box-sizing:border-box; margin:10px;" width="70%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                 <td height="25" align="left" ><strong>Invoice No : </strong></td>
                    <td height="25" align="left" data-id="invoiceNumber">#202104011</td>
                </tr>
                    <td height="25" align="left" ><strong>Date  : </strong></td>
                    <td height="25" align="left"  data-id="invoiceDate" >20/1/2021</td>
                </tr>
                </tr>
                    <td height="25" align="left" ><strong>GR/RR No  : </strong></td>
                    <td height="25" align="left" ></td>
                </tr>
  
        </table>
    </td>
  </tr>
  
  <tr>
    <td style="padding:0px;" height="28" colspan="2">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr data-id="header">
        <td width="6%" height="28" class="invoice-item-heading"><strong>S.NO</strong></td>
        <td width="35%" class="invoice-item-heading"><strong>Date </strong></td>
        <td width="8%" class="invoice-item-heading"><strong>Mode</strong></td>
        <td width="7%" class="invoice-item-heading"><strong>Amount</strong></td>
        <td width="9%" class="invoice-item-heading"><strong>Remarks</strong></td>
      </tr>

     
      
       
      <tr data-id="footer" height="35">
              <td colspan="2" class="invoice-item-heading"><strong data-id="total">86767</strong></td>
     </tr> 

     
    </table>
       
    </td>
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

    
    var printReceived=new DataForm("section-to-print");

    ReceivedPage.init=function(){};

    ReceivedPage.populate=function(obj)
    {
          var party,sale,
          party=obj.party;  
          received_detail=obj.received_detail;
                      
                                          
          this.header;
          var total=0;  
                
          ReceivedPage.partyName.innerText=party.name;
          ReceivedPage.partyAddress.innerText=party.address;
          ReceivedPage.partyCell.innerText=party.mobile;
          var tr=document.createElement("TR");
          var str="";
          var index=0;
          var length= received_detail.length;
          var row;
          var sno;
          $(".invoice-item_temp").remove();
          for(;index<35;index++)
          {
                      if(index>length-1)
                      {
                                row={};
                                row.name=" "
                                row.quantity=" ";
                                row.unitName=" ";
                                row.price=" ";
                                row.amount=" ";
                                sno="&nbsp;";
                      } 
                      else
                      {
                                row=received_detail[index];
                                sno=(index+1)+".";
                                total+= (row.quantity* row.price); 
                                itemsCount+=parseInt(row.quantity);
                      }
                      var tr=document.createElement("TR");
                      tr.setAttribute("class","invoice-item_temp");
                      str='<td align="center" class="invoice-item">'+ sno +'</td>';
                      str+='<td class="invoice-item">'+ row.name+"</td>";
                      str+='<td align="center" class="invoice-item">'+ row.quantity+"</td>";
                      str+='<td align="center" class="invoice-item">'+ row.unitName+"</td>";
                      str+='<td align="center" class="invoice-item">'+ row.price+"</td>";
                      str+='<td class="invoice-item">'+ row.amount+"</td>"; 
                      tr.innerHTML=str;
                      ReceivedPage.header.parentNode.insertBefore(tr,ReceivedPage.footer);
          }
          ReceivedPage.total.innerText="Total Amount: "+total;   ///
    };

    ReceivedPage.show=function()
    {
          this.getRoot().style.display="block";
    }      

    ReceivedPage.hide=function()
    {
          this.getRoot().style.display="none";
    };

</script>

