
<nav class="navba navbar-light p-3" style="display:none; background-image: linear-gradient(#a0a0ff, #8080ff);">

<div class="btn-group ">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Administration
  </button>
  <div class="dropdown-menu">
    <span onclick="$('#it2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Account
    </span>

  <div id="it2" style="display:none;">

    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>


 <span onclick="$('#item2').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Item
    </span>

  <div id="item2" style="display:none;">
    <div class="card card-body">
    <span class="dropdown-item" onclick="showItem()">Add</span>
    <span class="dropdown-item" onclick="showAllItems()">List</span>
    
      </div>
 </div>

  </div>
</div>



<div class="btn-group">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    Transactions
  </button>
  <div class="dropdown-menu">

  <span onclick="$('#item_sales').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales
    </span>
  <div id="item_sales" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase
    </span>
  <div id="item_purchase" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <div class="dropdown-divider"></div>
 <span onclick="$('#item_sales_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Sales Return
    </span>
  <div id="item_sales_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>

 <span onclick="$('#item_purchase_return').toggle(200),event.stopPropagation()" class="dropdown-item" >
       Purchase return
    </span>
  <div id="item_purchase_return" style="display:none;">
    <div class="card card-body">
    <a class="dropdown-item" href="#">Add</a>
    <a class="dropdown-item" href="#">Modify</a>
    <a class="dropdown-item" href="#">List</a>  
      </div>
 </div>



    <a class="dropdown-item" href="#">Action</a>
    <a class="dropdown-item" href="#">Another action</a>
    <a class="dropdown-item" href="#">Something else here</a>
    <div class="dropdown-divider"></div>
    <a class="dropdown-item" href="#">Separated link</a>
  </div>
</div>
</nav>

