
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    

<div id="section-to-print" style="text-size:1.2em;" class="container bootdey bg-white">

<div class="row invoice row-printable">
    <div class="col-12">
        <!-- col-lg-12 start here -->
        <div class="panel panel-default plain" id="dash_0">
            <!-- Start .panel -->
            <div style="border:1px solid #D0D0D0; border-radius:5px; margin:5px 0px;" class="panel-body p-4">
                <div class="row">
                    <!-- Start .row -->
                    <div class="col-lg-6">
                        <!-- col-lg-6 start here -->
                        <div class="invoice-logo"><img width="100" src="Logo" alt="Invoice logo"></div>
                    </div>
                    <!-- col-lg-6 end here -->
                    <div class="col-lg-6">
                        <!-- col-lg-6 start here -->
                        <div class="invoice-from">
                            <ul class="list-unstyled text-right">
                                <li>NAME</li>
                                <li>ADDRESS</li>
                                <li>CONTACT NUMBER</li>
                                <li>VAT Number 26113958</li>
                            </ul>
                        </div>
                    </div>
                    <!-- col-lg-6 end here -->
                    <div class="col-lg-12">
                        <!-- col-lg-12 start here -->
                        <div class="invoice-details mt25">
                            <div class="well">
                                <ul class="list-unstyled mb0">
                                    <li><strong>Invoice</strong> #936988</li>
                                    <li><strong>Invoice Date:</strong> Monday, October 10th, 2015</li>
                                    <li><strong>Due Date:</strong> Thursday, December 1th, 2015</li>
                                    <li><strong>Status:</strong> <span class="badge badge-danger">UNPAID</span></li>
                                </ul>
                            </div>
                        </div>
                        <div class="invoice-to mt25">
                            <ul class="list-unstyled">
                                <li><strong>Invoiced To</strong></li>
                                <li>NAME</li>
                                <li>ADDRESS</li>
                                <li>CONTACT NO</li>
                                <li>STATE</li>
                            </ul>
                        </div>
                        <div class="invoice-items">
                            <div class="table-responsive" style="overflow: hidden; outline: none;" tabindex="0">
                            </div>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="per70 text-center">Item Description</th>
                                            <th class="per5 text-center">Qty</th>
                                            <th class="per25 text-center">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody dat-id="tbody">
                                        <tr>
                                            <td>102 MANNN (12/04/2021 - 01/08/2021)</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center"><i class="fas fa-rupee-sign"></i>25.00</td>
                                        </tr>
                                        <tr>
                                            <td>item</td>
                                            <td class="text-center">1</td>
                                            <td class="text-center"><i class="fas fa-rupee-sign"></i>200.00</td>
                                        </tr>
                                        <tr>
                                            <td>Backup - 1024MB Cloud 2.0 Server - elisium.dynamic.com</td>
                                            <td class="text-center">12</td>
                                            <td class="text-center"><i class="fas fa-rupee-sign"></i>12.00</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2" class="text-center">Sub Total :</th>
                                            <th class="text-center"><i class="fas fa-rupee-sign"></i>237.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="text-center">18% GST :</th>
                                            <th class="text-center"><i class="fas fa-rupee-sign"></i>47.40</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="text-center">Discount :</th>
                                            <th class="text-center"><i class="fas fa-rupee-sign"></i>00.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="text-center">Credit :</th>
                                            <th class="text-center"><i class="fas fa-rupee-sign"></i>00.00</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" class="text-center">Total :</th>
                                            <th class="text-center"><i class="fas fa-rupee-sign"></i>284.40</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                
                        </div>
                        
                        <div class="invoice-footer mt25">
                            <p class="text-center" onclick="myFunction()">Generated on <span id='date-time'></span> <a href="#" class="btn btn-default ml15"> Print Receipt</a></p>
                        </div>
                    </div>
                    <!-- col-lg-12 end here -->
                </div>
                <!-- End .row -->
            </div>
        </div>
        <!-- End .panel -->
    </div>
    <!-- col-lg-12 end here -->
</div>
</div>

<script type="text/javascript">
    function myFunction() {
   window.print();
}

    
var ReceiptPage=new DataForm("section-to-print");
ReceiptPage.init=function(){};
ReceiptPage.populate=function(party,sales,salesDetails,sundrySales){

                                           //  <tr>
                                          //  <td>102 MANNN (12/04/2021 - 01/08/2021)</td>
                                          //  <td class="text-center">1</td>
                                          //  <td class="text-center"><i class="fas fa-rupee-sign"></i>25.00</td>
                                        //</tr>
                                    

};
    ReceiptPage.show=function(){
    this.getRoot().style.display="block";
    }      
    ReceiptPage.hide=function(){
    this.getRoot().style.display="none";
    };


///
       // var dt = new Date();
      //  document.getElementById('date-time').innerHTML=dt;
</script>
