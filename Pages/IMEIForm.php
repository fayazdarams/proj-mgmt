<!-- Confirm Modal -->
<div class="modal fade" id="_IMEIForm"   tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header" style="background-color: #daebeb;">
				<h5 class="modal-title" data-id="title"></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div data-id="body" class="modal-body">
			    
				 <div class="imei-list-header">
				   <div class="">S.No</div><div data-id="imei1Header" class="item">IMEI-1</div><div data-id="imei2Header" class="item">IMEI-2</div>
				 </div>
			   
				<div class="imei-list" data-id="imeiList">
				</div>	
			</div>
			<div class="modal-footer">
			    <div data-id="messageBox" style="flex:1 font-size: 0.85em;"> </div> 
				<button type="button" data-id="cancel" class="btn btn-danger">Cancel</button>
				<button type="button" data-id="ok" class="btn btn-primary"  __data-dismiss="modal" >Save</button>
			</div>
		</div>
	</div>
</div>
<style type="text/css">

    .imei-list-header {
		display:flex; 
		flex-direction:row;
		background-color: #55a1a4;
		color: white;
		padding: 0px 7px;
		letter-spacing: 1px;
  	    text-shadow: 0px 0px 1px black;
	}
     .imei-list-header > .item {
		flex: 1;
    	text-align: center;
	 }
	.imei-list {
		min-height: 150px;
		max-height: 250px;
    	overflow: auto;
	}
	.imei-list.single {
		
	}
	.imei-list.double {
		
	}
	.imei-list > .item {
		display: flex;
		flex-direction: row;
		margin: 2px !important;
	}
	.imei-list > .item > .serial-no, .imei-list > .item > .delete {
		background-color: #cdd8d8;
		min-width: 35px;
		text-align: center;
		color: #0c5659;
		padding: 2px 10px;
	}
	.imei-list > .item > .delete {
		min-width: 30px;
		background-color: gainsboro;
		color: red;
		min-width: 25px;
	}
	.imei-list > .item > .imei {
		flex: 1;
    /* text-shadow: 0px 0px 2px black; */
		background-color: #e5e5e5;
		color: #3b3434;
		padding: 2px 10px;
	}
	
</style>

<script>


class IMEIMaster{
	constructor(){
	this.transactionId ="";
    this.transactionDate="";
	this.name="";
	this.contactNumber= "123";
	this.aadharNumber="123"; 
	}
	hastransactionId(){
	   return this.transactionId && this.transactionId.length>0;
   }

}

IMEIMaster.fromObject=function(obj){
    var master=new IMEIMaster();
	Object.keys(master).map(function(key, index) {
  		master[key] = obj[key];
	});

	return master;
}


class IMEI{
	
	constructor(imei1,imei2){
	 this.id="";
     this.transactionId ="";
	 this.serialNumber ="";
	 this.itemId= "";
	// this.name="";
	// this.contactNumber= "123";
	// this.aadharNumber="123";
	 this.imei1=imei1 || "";
	 this.imei2=imei2 || "";
	// this.transactionDate=""; 

	}
   getIMEI1(){
	   return this.imei1;
   }
   getIMEI2(){
	   return this.imei2;
   }
   setIMEI1(imei){
	    this.imei1=imei;
   }
   setIMEI2(imei){
	    this.imei2=imei;
   }
   containsIMEI(imei){
	   return  (this.imei1==imei && this.imei1) || (this.imei2==imei && this.imei2);
   }
   hasId(){
	   return this.id && this.id.length>0;
   }
   hasIMEI1(){
	   return this.imei1 && this.imei1.length>0;
   }
   hasIMEI2(){
	   return this.imei2 && this.imei2.length>0;
   }
   getIMEICount(){
	   var count=0;
	   if(this.hasIMEI1())
	     count++;
	   if(this.hasIMEI2())
	     count++;
		 return count;	 
   }
   
}
IMEI.fromObject=function(obj){
    var imei=new IMEI();
	Object.keys(imei).map(function(key, index) {
  		imei[key] = obj[key];
	});

	return imei;
}
IMEI.fromArray=function(arr){
	 var imeis=[];
	  arr.forEach((obj)=>{
		  imeis.push(IMEI.fromObject(obj));
	  });
	return imeis;
}



var IMEIForm =new DataForm("_IMEIForm");
IMEIForm.init=function(){
	var _this=this;
	this.BUTTON_YES=1;
	this.BUTTON_NO=2;
	this.BUTTON_ESC=3;
	this.escCallback=function(){
		if(eventStack)
			eventStack.unlock();
		if(IMEIForm.callback){
		var list=	_this.imeiList.querySelectorAll("div.item");
		var arr=[]; 
		list.forEach((l)=>{
			var imei=l.obj;
			 if(imei.hasIMEI1() || imei.hasIMEI2())
			 arr.push(imei);
		});	
		IMEIForm.callback(IMEIForm.BUTTON, arr,  _this.imeisDeleted); 
		}
	};
	$(this.getRoot()).on('hidden.bs.modal',this.escCallback);
	$(this.getRoot()).on('shown.bs.modal',function(){
	//	IMEIForm.cancel.focus();	
		//	setTimeout(()=>{IMEIForm.cancel.focus();	},400);
			
		});
	this.imeiList.updateUI=function(){
		  var list=	_this.imeiList.querySelectorAll("div.item > .serial-no");
		   var index=1;	
		   list.forEach((i)=>{
				i.innerHTML=index++;
			});
		}
	this.ok.onclick=function(){
		IMEIForm.BUTTON=IMEIForm.BUTTON_YES;
	     	if(true) //IMEIForm.getFilledIMEIs() == IMEIForm.getMaxIMEIs())
				IMEIForm.hide();
				else 
				  DataForm.showWarning("Please fill all IMEIs fields");	 

	}
	this.cancel.onclick=function(){
		IMEIForm.BUTTON=IMEIForm.BUTTON_NO;
		IMEIForm.hide();
	}
	var keydownListener=function(e){
		 var _this=e.target;
		 var target=null;
			if(_this===IMEIForm.ok)
			target=IMEIForm.cancel;
			 else if(_this===IMEIForm.cancel)
			target=IMEIForm.ok;
			if(target==null)
			   return;
		 switch(e.which){
			case 37: //Left
			// break;
			 case 38: //UP
			// break;
			 case 39: //Right
			// break;
			 case 40: //Down
			 target.focus();
			 e.preventDefault();

			 break;

			 case 13: //Enter
			 break;
			 
		 }

	}
//	this.ok.addEventListener("keydown",keydownListener);
//	this.cancel.addEventListener("keydown",keydownListener);
var _this=this;
this.containsIMEI=function(text){
	var list= _this.imeiList.querySelectorAll("div.item");
	var exists=false;  
	     for(var i=0;i<list.length;i++){
			 var imei=list[i].obj;
		       if(imei.containsIMEI(text)){
				   exists=true;
				   break;
			   }
			}
  return exists; 			
}

this.getNextField=function(field){
	var _this=this;
    var target=null;
	var list= _this.imeiList.querySelectorAll("div.item");
	for(var i=0;i<list.length;i++){
	    if(list[i]===field){
			if((i+1)<list.length)
			     target =list[i+1];
			break;
		}	
	}
	return target;
}

 var inputCallback=this.inputReceived = function(text){
	  var exists=false;  
	  var list= _this.imeiList.querySelectorAll("div.item");
	  var maxImeis= _this.config.productType * _this.config.quantity;	
	  var filledIMIESCount=0;
	  var target=null;
	  var ct;
	     for(var i=0;i<list.length;i++){
			 var imei=list[i].obj;
		       if(imei.containsIMEI(text)){
				   exists=true;
				   break;
			   }
			   ct= imei.getIMEICount();
			   filledIMIESCount+= ct;
			    if(!target && (ct==0 || (_this.config.productType==2 && ct==1))) 
				   target=list[i];
				   
			}
		 if(exists){
			DataForm.showWarning("Duplicate Entry!");
			return;
		 }	
		if( filledIMIESCount >= maxImeis)
		   return;	
	 	var filledIMEIsInOtherRows=_this.config.filledIMEIs;
		 var imei;
		  for(var i=0;i<filledIMEIsInOtherRows.length;i++){
			  imei=filledIMEIsInOtherRows[i];
			if(imei.containsIMEI(text)){
				exists=true;
				break;
			}
		  }
		    if(exists){
				IMEIForm.showWarning("Scanned IMEI already exists in another entry");
				return;
			}
	     if(Object.validateIMEI(text)){
			  if(target) {
				  var obj=target.obj;
				  if(obj.hasIMEI1())
			       obj.setIMEI2(text);   //update UI
					else 
					obj.setIMEI1(text);
				 target.updateUI();
				}
				
			  DataForm.beep();
			  _this.imeiList.updateUI();
		 _this.imeiList.lastChild.scrollIntoView(); 
		 // AUTO CLOSE 
		 if(IMEIForm.getFilledIMEIs() == IMEIForm.getMaxIMEIs())
				IMEIForm.ok.click();
	  }
     };	
this.getFilledIMEIs =function(){
   var count=0;
   var list= _this.imeiList.querySelectorAll("div.item");
    list.forEach((item)=>{
		 if(item.obj)
		  count+= item.obj.getIMEICount(); 
	});
	return count;
}
this.getMaxIMEIs =function(){
    return _this.config.productType * _this.config.quantity;
}
this.addIMEI=function(object){
	var _this=this;
	var imei=document.createElement("div");
	imei.setAttribute("class","item");
	//imei.innerHTML=object.getIMEI1();
	imei.obj=object;
	var keyDown=function(e){
		if(e.key=='Enter'){
			e.stopPropagation();
			e.target.blur(); 
		}
	}
	imei.updateUI=function(){
		 imei.innerHTML='<div class="serial-no"></div>';
		 var HAS_IMEI_1= object.hasIMEI1();
		 var HAS_IMEI_2= object.hasIMEI2();
		if(object.hasIMEI1() || true){
			var node=document.createElement("div");
			  node.setAttribute("class","imei single-line");
			  if(!(object.hasId())){
				node.setAttribute("contenteditable","true"); 
				node.addEventListener("keydown",keyDown);
				node.addEventListener("blur",function(){
					if(_this.containsIMEI(this.innerText) && object.getIMEI1()!=this.innerText){
							this.innerText=object.getIMEI1();
							DataForm.showWarning("Duplicate Entry!");
						}
					 if(!Object.validateIMEI(this.innerText)){
						this.innerText=object.getIMEI1();
					   DataForm.showWarning("Invalid IMEI!");
					 } 	
					object.setIMEI1(this.innerText);
					_this.getRoot().focus();
				});
			  }
			  node.innerHTML=object.getIMEI1();
			  imei.appendChild(node);  
		 }
		 if(object.hasIMEI2() || _this.config.productType==2){
			var node=document.createElement("div");
			  node.setAttribute("class","imei single-line");
			  if(!(object.hasId())) {
				node.setAttribute("contenteditable","true"); 
				node.addEventListener("keydown",keyDown);
				node.addEventListener("blur",function(){
					    if(_this.containsIMEI(this.innerText) && object.getIMEI2()!=this.innerText){
							this.innerText=object.getIMEI2();
							DataForm.showWarning("Duplicate Entry!");
						}
						if(!Object.validateIMEI(this.innerText)){
							this.innerText=object.getIMEI1();
					 	  DataForm.showWarning("Invalid IMEI!");
						 } 
						object.setIMEI2(this.innerText);
						_this.getRoot().focus();
					});	
			}
			  node.innerHTML=object.getIMEI2();
			  imei.appendChild(node);  
		 }
		 if(true || object.hasId()) {   /// enable delete for all imeis
		   var node=document.createElement("div");
			  node.setAttribute("class","delete");
			  node.innerHTML='<i class="fas fa-times-circle fa-fw"></i>';
			  node.addEventListener('click',()=>{
				  if(!_this.imeisDeleted)
				  _this.imeisDeleted=[];
				    if( object.hasId())
				    _this.imeisDeleted.push(object);  
				  imei.parentNode.removeChild(imei);
				  var list= _this.imeiList.querySelectorAll("div.item");
				  if(list.length<_this.config.quantity)
				     _this.addIMEI(new IMEI());
				  	 
				  _this.imeiList.updateUI();
			  });
			}
			  imei.appendChild(node);  
		 
	}
	 imei.updateUI();
	this.imeiList.appendChild(imei);
  }	 
 
	var tag=this.tag=""; 
	this.prevTimestamp=0;
	this.getRoot().addEventListener('keydown',function(e){
		 // console.log(e.target);
		  if(e.target && e.target.hasAttribute("contenteditable"))
		       return;
		if(e.key && e.key != "Shift" && e.key!="Enter")
			 tag+=e.key;
		 if((e.timeStamp-this.prevTimestamp)>10)   // 10ms
			tag='';				   //   reset scanned input
		if(e.key=='Enter' && tag && tag.length>0){
			inputCallback(tag);
		     tag='';
		}
		 switch(e.key){
			case "Escape": 
				IMEIForm.BUTTON=IMEIForm.BUTTON_ESC;
				//console.log(_this.getFilledIMEIs());
				  if(_this.getFilledIMEIs() == _this.getMaxIMEIs())
				    _this.hide();
				else 
				  console.log("Please fill IMEIs");	
				// validate then close
			 break;	
		 }
		 e.stopPropagation();
		// console.log(e.key);
		_this.prevTimestamp=e.timeStamp;
	});
	this.getRoot().focus();
  

}


IMEIForm.show = function(title,config,callback) {
	var _this=this;
	_this.imeisDeleted=[];
	if(eventStack.isLocked())
	   return;
	   else {
		   if($(".modal-backdrop").length>0 && $(".modal.show").length==0)
		   $(".modal-backdrop").remove();
	   }
	 this.imeiList.innerHTML="";
	//if($(".modal-backdrop.show").length>0)
	 //   return;
	this.callback=callback;
	this.title.innerHTML=title;
	//this.body.innerHTML=body;
	this.BUTTON=this.BUTTON_ESC;
	if(eventStack)
	eventStack.lock();
		this.clear();
		$(this.getRoot()).modal({
 		   backdrop: 'static',
 		   keyboard: false
		});

	this.config=config;	
      if(config.productType==1){
		this.imei1Header._visible();   
		this.imei2Header._invisible();  
	  }
	  else if(config.productType==2){
		this.imei1Header._visible();   
		this.imei2Header._visible();  
	  }
      config.IMEIs.forEach((o)=>{
		_this.addIMEI(o);
	  });
	   for(var i=config.IMEIs.length;i<config.quantity;i++)
	     _this.addIMEI(new IMEI());
	  _this.imeiList.updateUI();

	}

IMEIForm.hide = function() {
		$(this.getRoot()).modal("hide");
	}
	
IMEIForm.createNewIMEIObject=function(){
	
}

IMEIForm.init();


</script>