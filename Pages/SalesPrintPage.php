<div id="SalesPrintPage" style="text-size:1.2em;" class="container bootdey bg-white">

<style type="text/css">
.invoice-item { 
     border-right:1px solid #707070;
     padding-left:3px;
     font-size:1.2em;
     
  }
  .invoice-item:first-child{
    border-left:0px solid #707070; 
  }
  .invoice-item:last-child{
    border-right:0px solid #707070; 
  }

  .invoice-item-heading{
    border-bottom:1px solid #707070;
     border-right:1px solid #707070; 
     border-top:#707070 1px solid;
     font-family:Verdana, Geneva, sans-serif;
     text-align:center;
     font-size:1.1em;
     padding:3px;
     
  }
  .invoice-item-heading:first-child{
    border-left:0px solid #707070; 
  }
  .invoice-item-heading:last-child{
    border-right:0px solid #707070; 
  }

</style>

<table style="box-sizing:border-box; border:1px solid #707070;font-family:sans-serif;" width="100%"  cellspacing="0" cellpadding="0">
    <colgroup>
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
        <col width="5%"><col width="5%">
    </colgroup>

<thead>
 <tr>
    <td style="text-align:center;" colspan="20">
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
    <td colspan="10" height="28">
      <table style="box-sizing:border-box;margin:10px;font-size:1.2em;" width="80%" border="0" cellspacing="0" cellpadding="0">
        <tr>
        <td align="left" height="25" colspan="2"><strong>Party Details: </strong></td>
      </tr>
        <tr>
        <td align="left" width="40%" height="25"><strong>Name :</strong></td>  <td align=left data-id="partyName">Samsung</td>
      </tr>
      <tr>
        <td align="left"  height="25"><strong>Address :</strong></td> <td align="left" data-id="partyAddress">KP Roas</td>
      </tr>
      <tr>
        <td align="left" width="40%" height="25"><strong>Cell :</strong></td>  <td align="left" data-id="partyCell">4567</td>
      </tr>  
    </table></td>
    <td colspan="10" align="right">
        <table style="box-sizing:border-box; margin:10px;font-size:1.2em;" width="70%" border="0" cellspacing="0" cellpadding="0">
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
  
</thead>


  
   <!-- 
       <table  style="table-layout: fixed;" width="100%" border="0" cellspacing="0" cellpadding="0">
-->   
    <thead>
    <tr data-id="headerkkk">
        <td colspan="1"  height="28" class="invoice-item-heading"><strong>S.NO</strong></td>
        <td colspan="8"  class="invoice-item-heading"><strong>ITEM DESCRIPTION </strong></td>
        <td colspan="2"  class="invoice-item-heading"><strong>QUANTITY</strong></td>
        <td colspan="2" class="invoice-item-heading"><strong>UNIT</strong></td>
        <td colspan="3"  class="invoice-item-heading"><strong>PRICE</strong></td>
        <td colspan="4"  class="invoice-item-heading"><strong>AMOUNT</strong></td>
      </tr>
     </thead>
  
    <tr data-id="header">
      </tr>
      <tr data-id="footer" height="35">
          <td  colspan="13" class="invoice-item-heading"><strong data-id="itemsCount">Total Quantity</strong></td>
          <td colspan="7" class="invoice-item-heading"><strong data-id="total">86767</strong></td>
     </tr> 

   <!-- </table>
-->
       
   
  <tr>
    <td colspan="12" style="padding:10px">
       <div style=font-size:1.2em;>Total Payable Amount:</div>
       <div data-id="amountInFigures"></div> 
     </td>
    <td colspan="8" style="padding:5px;">
            <table  style= font-size:1.4em width="100%" border="0" cellspacing="0" cellpadding="0">
              <tr>
                <td >Discount </td><td align="left" data-id="discount">200</td>
              </tr> 
              <tr>
                <td >Net Amount </td><td align="left" data-id="netAmount">200</td>
              </tr> 
              <tr>
                <td>GST </td><td align="left" data-id="gst">200</td>
              </tr>
              <tr>
                <td >Grand Total</td> <td align="left" data-id="grandAmount">200</td>
              </tr>
            </table>
     </td>
  </tr>
  <tr style="border-top:1px solid #c8c8c8;">
        <td colspan="8">
            <u class="ml-1">Terms and Conditions</u><br>
              <span class="ml-2">E.& O.E.</span> 
            <ul>
            <li>Goods once sold will not be taken back.</li>
            <li>Subject to 'Anantnag' Jurisdiction only.</li>
          </ul>
        </td>
        <td colspan="12" style="border-left:1px solid #c8c8c8;">
          <div class="row">
            <div class="col text-center offset-0" data-id="lastPayment"> 
            </div>
            <div class="col text-center offset-0" data-id="lastBalance"> 
            </div>
           <!-- <div class="col text-center offset-0" data-id="thisBill"> 
            </div> -->
            <div class="col text-center offset-0" data-id="netBalance"> 
            </div> 
          </div> 
          <div class="p-1 text-center" style="border-top:1px solid #c8c8c8;">Authorised Signatory </div>  
        </td> 
  </tr>
 
</table>
</div>

<script type="text/javascript">
   
var SalesPrintPage=new DataForm("SalesPrintPage");
SalesPrintPage.init=function(){

  this.queryServer("../functions.php?action=getsettings")
    .then(function(response){
                
                var obj=JSON.parse(response);
                SalesPrintPage.NumberOfItemsPerpage=obj.linesPerPage.length>0?obj.linesPerPage[0]["linesPerPage"]:46;
                
    })
    .catch(function(e){ 
      console.log(e);
     });
};

SalesPrintPage.populate=function(obj){

  var party,sale,salesDetail,salesSundry,prevDetails;
      party=obj.party;  
      sale=obj.sale;
      salesDetail=obj.salesDetail;
      salesSundry=obj.salesSundry;
      prevDetails=obj.prevDetails;    
                               
   this.header;
 var total=0;  
 var grandTotal=0;
 var itemsCount=0;    
   SalesPrintPage.partyName.innerText=party.name;
   SalesPrintPage.partyAddress.innerText=party.address;
   SalesPrintPage.partyCell.innerText=party.mobile;
   SalesPrintPage.invoiceNumber.innerText=sale.id;
   SalesPrintPage.invoiceDate.innerText=sale.date;


    var tr=document.createElement("TR");
    var str="";
    var i=0;
    var j=0;
    var totalItemsToPrint=salesDetail.length;
    var NumberOfItemsPerpage=SalesPrintPage.NumberOfItemsPerpage; //Maximum Number of items user wants to print per page. (This can not exceed 34 for the last page and 44 for leading pages) 
    var NumberOfItemsWithFooter=33; //Number of items that can be printed on a page with footer --Fixed untill font/size is changed
    var NumberOfItemsWithoutFooter=46; //Number of items that can be printed on a page without footer --Fixed untill font/size is changed
    var pageLength=NumberOfItemsWithoutFooter;
    var length=0;
    var numberOfPages=1;
    var serialnumber=0;

    
   if  ( ( SalesPrintPage.NumberOfItemsPerpage < 1 )  || ( NumberOfItemsPerpage > NumberOfItemsWithoutFooter ) )
        NumberOfItemsPerpage = NumberOfItemsWithoutFooter //Default
   
   if (totalItemsToPrint >= NumberOfItemsPerpage) // Bill will be printed on more than one page
    {
        if  ( NumberOfItemsPerpage >  NumberOfItemsWithFooter ) 
             length =  totalItemsToPrint - NumberOfItemsWithFooter ;     
        else  
             length =  totalItemsToPrint - NumberOfItemsPerpage ;     
        while  ( length >  0)
        {
            numberOfPages++;
            length =  length - NumberOfItemsPerpage ;  
        }
    }
    else
    {
      if (totalItemsToPrint > NumberOfItemsWithFooter)
          numberOfPages++;

    }
    
    var row;
    var sno;
    
    
   $(".invoice-item_temp").remove();
    for(i=1;i<=numberOfPages;i++)
    {
      if (i==numberOfPages) //Last page is being printed
      {   
          pageLength=NumberOfItemsWithFooter;
          NumberOfItemsPerpage=NumberOfItemsWithFooter;
      }
          
       
          for(j=0;j<pageLength;j++)
          {
               
               if  (  ( j > NumberOfItemsPerpage - 1 ) || ( serialnumber > totalItemsToPrint - 1 ) )
               {
                      row={};
                     row.name=" "
                     row.quantity=" ";
                     row.unitName=" ";
                      row.price=" ";
                      row.printName="";
                      row.amount=" ";
                      sno="&nbsp;";
              } 
              else
              {
                      
                      row=salesDetail[serialnumber];
                      sno=(serialnumber+1)+".";
                      total+= (row.quantity* row.price); 
                      itemsCount+=parseInt(row.quantity);
                      serialnumber++;
              }
              var tr=document.createElement("TR");
              tr.setAttribute("class","invoice-item_temp");
              str='<td colspan="1" align="center" class="invoice-item">'+ sno +'</td>';
              str+='<td colspan="8" class="invoice-item">'+ row.printName+"</td>";
              str+='<td colspan="2" align="center" class="invoice-item">'+ row.quantity+"</td>";
              str+='<td colspan="2" align="center" class="invoice-item">'+ row.unitName+"</td>";
              str+='<td colspan="3" align="center" class="invoice-item">'+ row.price+"</td>";
              str+='<td colspan="4" class="invoice-item">'+ row.amount+"</td>"; 
              tr.innerHTML=str;
              SalesPrintPage.header.parentNode.insertBefore(tr,SalesPrintPage.footer);
              //document.body.appendChild(tr);
              tr.setAttribute('style', 'page-break-after:always');
          }
    }

   // Total Quantity    
   SalesPrintPage.itemsCount.innerText="Total Quantity:  "+itemsCount;
   SalesPrintPage.total.innerText="Total Amount: "+total;   ///
  
//Footer starts Here

  var tax=0;
  var discount=0;
    salesSundry.forEach(function(s){
          if(s.type==6)
             discount+=parseInt(s.value);  
            else if(s.type==7)
              tax+=parseInt(s.value);  
    });
   
   var discountAmount,taxableAmount,netAmount;
    discountAmount= (discount*total/100);
    netAmount=total-discountAmount;
    taxableAmount = (tax*(netAmount)/100);
    grandTotal= total- discountAmount+ taxableAmount;   // apply tax
     

   SalesPrintPage.discount.innerText=Number(discountAmount).toFixed(2)+" ("+discount+"%)";
   SalesPrintPage.netAmount.innerText=Number(netAmount).toFixed(2);   //netAmount
   SalesPrintPage.gst.innerText=Number(taxableAmount).toFixed(2)+" ("+tax+"%)";
   
   SalesPrintPage.grandAmount.innerHTML="<b>"+Number(grandTotal).toFixed(2)+"</b>";
   SalesPrintPage.amountInFigures.innerHTML="<b>Rupees " + numToString(Math.round(grandTotal))+" Only</b>";
   
   this.lastPayment.innerHTML="";
   this.lastBalance.innerHTML="";
   this.netBalance.innerHTML="";
   if(prevDetails && !prevDetails.isCash){
      if(prevDetails.newSale){
        this.lastPayment.innerHTML="[Last Payment]<br> "+prevDetails.lastPayment;
        var lBalance= Math.abs((prevDetails.debit-Math.round(grandTotal))-prevDetails.credit);
        var lBalanceSign=(prevDetails.debit-Math.round(grandTotal))>prevDetails.credit?" Dr": " Cr";
        this.lastBalance.innerHTML="[Last Balance]<br> "+lBalance+lBalanceSign;
       // this.thisBill.innerHTML="[This Bill]<br> "+Math.round(grandTotal);
      }
      this.netBalance.innerHTML="[Net Balance]<br> "+prevDetails.netBalance+prevDetails.netBalanceSign;
   }

};
  
  
    SalesPrintPage.show=function(){
    this.getRoot().style.display="block";
    }      
    SalesPrintPage.hide=function(){
    this.getRoot().style.display="none";
    };




//simple function to convert from numbers to words from 1 to 999

       // var dt = new Date();
      //  document.getElementById('date-time').innerHTML=dt;




      
function numToString(x)
{
  x=String(x);
////////////////////////////////////////////////
function onlyDigit(n)
{
//Arrays to store the string equivalent of the number to convert in words
var units=['','One','Two','Three','Four','Five','Six','Seven','Eight','Nine'];
var randomer=['','Eleven','Twelve','Thirteen','Fourteen','Fifteen','Sixteen','Seventeen','Eighteen','Nineteen'];
var tens=['','Ten','Twenty','Thirty','Forty','Fifty','Sixty','Seventy','Eighty','Ninety'];
var r=0;
var num=parseInt(n);
var str="";
var pl="";
var tenser="";
while(num>=1)
{
r=parseInt(num%10);
tenser=r+tenser;
 if(tenser<=19 && tenser>10) //Logic for 10 to 19 numbers
 {
 str=randomer[tenser-10];
 }
 else
 {
  if(pl==0)        //If units place then call units array.
  {
  str=units[r];
  }
  else if(pl==1)    //If tens place then call tens array.
  {
  str=tens[r]+" "+str;
  }
 }
 if(pl==2)        //If hundreds place then call units array.
 {
 str=units[r]+" Hundred "+str;
 }
 
num=parseInt(num/10);
pl++;
}
return str;
} 
///////////////////////////////////////////////


var r=0;
var txter=x;
var sizer=txter.length;
var numStr="";
if(isNaN(txter))
{
alert(" Invalid number");
exit();
}
var n=parseInt(x);
var places=0;
var str="";
var entry=0;
while(n>=1)
{
r=parseInt(n%10);

if(places<3 && entry==0)
{
numStr=txter.substring(txter.length-0,txter.length-3) // Checks for 1 to 999.
str=onlyDigit(numStr); //Calls function for last 3 digits of the value.
entry=1;
}

if(places==3)
{
 numStr=txter.substring(txter.length-5,txter.length-3) 
 if(numStr!="")
 {
  str=onlyDigit(numStr)+ " Thousand "+str;
 }
}

if(places==5)
{
 numStr=txter.substring(txter.length-7,txter.length-5) //Substring for 5 place to 7 place of the string
 if(numStr!="")
 {
  str=onlyDigit(numStr)+ " Lakhs "+str; //Appends the word lakhs to it
 }
}

if(places==6)
{
 numStr=txter.substring(txter.length-9,txter.length-7)  //Substring for 7 place to 8 place of the string
 if(numStr!="")
 {
  str=onlyDigit(numStr)+ " Crores "+str;        //Appends the word Crores
 }
}

n=parseInt(n/10);
places++;
}
return str;
}





</script>





