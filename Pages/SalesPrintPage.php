
-- query to create report for opening balance and ledger records  --
select a.id,CURRENT_DATE date, " " typ , "" TransactionId,""Particulars,""Narration,
openingBalanceCr Credit ,openingBalanceDr debit from accounts a where id=51
union
select * from account_ledger;

-- query to create report for Item Ledger
select a.*,IFNULL(b.name,'unknown')as itemName  from
item_ledger a left join items b
on  a.itemid=b.id ;


Future views

create or replace view receipts_sequence as select `a`.`accountId` AS `accountid`,concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` from (`test`.`receipts` `a` join `test`.`auth` `b`) where date_format(`a`.`entryDate`,'%Y%m%d') = curdate() group by `a`.`accountId`;

create or replace view receipts_series as select `a`.`accountId` AS `accountid`,concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` from (`test`.`receipts` `a` join `test`.`auth` `b`) where date_format(`a`.`entryDate`,'%Y%m%d') = curdate() group by `a`.`accountId`;






 -- Get the definiton of the view --
SELECT  concat('create or replace view ', table_name , ' as ' , VIEW_DEFINITION,';' ) as viewCreation
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL' 
    order by table_name



-- Drop all views at once

SELECT  concat('drop view ', table_name,';' ) as dropview
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL'
    order by table_name;


SELECT  view_definition
    FROM    INFORMATION_SCHEMA.VIEWS
    WHERE   TABLE_SCHEMA    = 'CQJKGZNZ_BILL' 
    and table_name='ACCOUNT_LEDGER' 
    order by table_name;



-- Display tables/views and column Definitions
select tab.table_schema as database_schema,
    tab.table_name as table_name,
    tab.table_type as table_type,
    col.ordinal_position as column_id,
    col.column_name as column_name,
    col.data_type as data_type,
    case when col.numeric_precision is not null
        then col.numeric_precision
        else col.character_maximum_length end as max_length,
    case when col.datetime_precision is not null
        then col.datetime_precision
        when col.numeric_scale is not null
        then col.numeric_scale
            else 0 end as 'precision'
from information_schema.tables as tab
    inner join information_schema.columns as col
        on col.table_schema = tab.table_schema
        and col.table_name = tab.table_name
where upper(tab.table_type) IN( 'BASE TABLE','VIEW')
            and upper(tab.table_schema) = 'TEST' 
order by tab.table_type,tab.table_name, col.ordinal_position;




 -- Break on table
select 
   ( CASE WHEN @prev_table_type != tab.table_type THEN @prev_table_type := tab.table_type ELSE '' END ) AS table_type  ,
      ( CASE WHEN @prev_table_name != tab.table_name THEN @prev_table_name := tab.table_name ELSE '' END ) AS table_name  ,
    col.ordinal_position as column_id,
    col.column_name as column_name,
    col.data_type as data_type,
    case when col.numeric_precision is not null
        then col.numeric_precision
        else col.character_maximum_length end as max_length,
    case when col.datetime_precision is not null
        then col.datetime_precision
        when col.numeric_scale is not null
        then col.numeric_scale
            else 0 end as 'precision'
from information_schema.tables as tab 
    inner join information_schema.columns as col
        on col.table_schema = tab.table_schema
        and col.table_name = tab.table_name , 
        ( SELECT @prev_table_type := '' ) AS init1,
         ( SELECT @prev_table_name := '' ) AS init2
          where upper(tab.table_type) IN( 'BASE TABLE','VIEW')
            and upper(tab.table_schema) = 'TEST' 
order by tab.table_type,tab.table_name, col.ordinal_position;

newsaledetails
$rs=$u->rawQuery("SELECT IFNULL(MAX(CAST(SUBSTR(id,9) AS SIGNED )) , 0) + 1   from sales  where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");
newpurchasedetails
$rs=$u->rawQuery("SELECT IFNULL(MAX(CAST(SUBSTR(id,9) AS SIGNED )) , 0) + 1   from purchase  where DATE_FORMAT(dateTimestamp, '%Y%m%d') = CURRENT_DATE");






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

<table style="box-sizing:border-box; border:1px solid #707070;" width="100%" border="0" cellspacing="0" cellpadding="0">
<thead>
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
        <table style="box-sizing:border-box;margin:10px;font-size:1.2em;" width="60%" border="0" cellspacing="0" cellpadding="0">
        <tr>
        <td  width="40%" height="25"><strong>Party Details: </strong></td>  <td width="75%"></td>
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




  
  <tr>
    <td style="padding:0px;" height="28" colspan="2">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <thead>
    <tr colspan="2" width="100%" data-id="headerkkk">
        <td width="6%" height="28" class="invoice-item-heading"><strong>S.NO</strong></td>
        <td width="35%" class="invoice-item-heading"><strong>ITEM DESCRIPTION </strong></td>
        <td width="8%" class="invoice-item-heading"><strong>QUANTITY</strong></td>
        <td width="7%" class="invoice-item-heading"><strong>UNIT</strong></td>
        <td width="9%" class="invoice-item-heading"><strong>PRICE</strong></td>
        <td width="10%" class="invoice-item-heading"><strong>AMOUNT</strong></td>
      </tr>
</thead>
   
    <tr data-id="header">
         </tr>
     
      <tr data-id="footer" height="35">
          <td width="100%" colspan="4" class="invoice-item-heading"><strong data-id="itemsCount">Total Quantity</strong></td>
          
          <td colspan="2" class="invoice-item-heading"><strong data-id="total">86767</strong></td>
     </tr> 

     
    </table>
       
    </td>
  </tr>
  <tr>
    <td style="padding:10px" height="28" ;>
       <div style=font-size:1.2em;>Total Payable Amount:</div>
       <div data-id="amountInFigures"></div> 
     </td>
    <td style="padding:5px;" height="28";>
            <table  style= font-size:1.4em width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
                <td height="29">Discount </td>
                <td align="left" data-id="discount">200</td>
              </tr> 
              <tr>
                <td height="29">Net Amount </td>
                <td align="left" data-id="netAmount">200</td>
              </tr> 
            <tr>
                <td height="29">GST </td>
                <td align="left" data-id="gst">200</td>
              </tr>
             
              <tr>
                <td height="29">Grand Total</td>
                <td align="left" data-id="grandAmount">200</td>
              </tr>

            
            </table>
  </td>
  </tr>
  <tr style="border-top:1px solid #c8c8c8">
    <td height="28" rowspan="2" colspan="1">
         <u class="ml-1">Terms and Conditions</u><br>
          <span class="ml-2">E.& O.E.</span> 
        <ul>
         <li>Goods once sold will not be taken back.</li>
         <li>Subject to 'Anantnag' Jurisdiction only.</li>
       </ul>

    </td>
    <td style="border-left:1px solid #c8c8c8" rowspan="1" colspan="1">------------</td> 
  </tr>
   <tr>
   <td style="border-left:1px solid #c8c8c8"  rowspan="1" colspan="1" align="center">Authorised Signatory</td>   
</tr>
 
  
</table>
</div>

<script type="text/javascript">
   
var SalesPrintPage=new DataForm("SalesPrintPage");
SalesPrintPage.init=function(){};

SalesPrintPage.populate=function(obj){

  var party,sale,salesDetail,salesSundry;
      party=obj.party;  
      sale=obj.sale;
      salesDetail=obj.salesDetail;
      salesSundry=obj.salesSundry;    
                               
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
    var NumberOfItemsPerpage=44; //Maximum Number of items user wants to print per page. (This can not exceed 34 for the last page and 44 for leading pages) 
    var NumberOfItemsWithFooter=35; //Number of items that can be printed on a page with footer --Fixed untill font/size is changed
    var NumberOfItemsWithoutFooter=46; //Number of items that can be printed on a page without footer --Fixed untill font/size is changed
    var pageLength=NumberOfItemsWithoutFooter;
    var numberOfPages=1;
    var serialnumber=0;

    if (totalItemsToPrint > NumberOfItemsWithFooter) // Bill will be printed on more than one page
    {
          length =  totalItemsToPrint - NumberOfItemsWithFooter ;     
          while  ( length >  0)
          {
              numberOfPages++;
              length =  length - NumberOfItemsPerpage ;  
          }
    }
    
    var row;
    var sno;
    
    console.log(totalItemsToPrint, numberOfPages );
   $(".invoice-item_temp").remove();
    for(i=1;i<=numberOfPages;i++)
    {
      if (i==numberOfPages) //Last page is being printed
      {   
          pageLength=NumberOfItemsWithFooter;
          NumberOfItemsPerpage=pageLength;
      }
          
          for(j=0;j<pageLength;j++)
          {

            console.log("j:",j, "serialnumber:",serialnumber, "pageLenght:",pageLength) ;
    
               //if(serialnumber>totalItemsToPrint-1)
               
               if  (  ( j > NumberOfItemsPerpage ) || ( serialnumber > totalItemsToPrint - 1 ) )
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
                      
                      row=salesDetail[serialnumber];
                      sno=(serialnumber+1)+".";
                      total+= (row.quantity* row.price); 
                      itemsCount+=parseInt(row.quantity);
                      serialnumber++;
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
   //grandTotal-= (discount*total/100);  // apply discount
   

   SalesPrintPage.discount.innerText=Number(discountAmount).toFixed(2)+" ("+discount+"%)";
   SalesPrintPage.netAmount.innerText=Number(netAmount).toFixed(2);   //netAmount
   SalesPrintPage.gst.innerText=Number(taxableAmount).toFixed(2)+" ("+tax+"%)";
   
   SalesPrintPage.grandAmount.innerHTML="<b>"+Number(grandTotal).toFixed(2)+"</b>";
   SalesPrintPage.amountInFigures.innerHTML="<b>Rupees " + numToString(Math.round(grandTotal))+" Only</b>";
   
   // console.log("T: "+tax+ "   D: "+discount);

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





