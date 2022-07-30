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
				<button type="button" data-id="ok" class="btn btn-primary" data-dismiss="modal">Save</button>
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
			 arr.push(l.obj);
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
		IMEIForm.hide();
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

    var inputCallback=this.inputReceived = function(text){
	  var exists=false;  
	  var list= _this.imeiList.querySelectorAll("div.item");
	  var maxImeis= _this.config.productType * _this.config.quantity;	
	  var filledIMIESCount=0;
	  var target=null;
	  var ct;
	     for(var i=0;i<list.length;i++){
			 var obj=list[i].obj;
		       if(obj.containsIMEI(text)){
				   exists=true;
				   break;
			   }
			   ct= obj.getIMEICount();
			   filledIMIESCount+= ct;
			   if(ct==1 &&  _this.config.productType==2)
			     target=list[i];
			}
			
		if(exists || filledIMIESCount >= maxImeis)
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
			     obj.setIMEI2(text);   //update UI
				 target.updateUI();
				}
				else {
				 target=new IMEI(text);	
				_this.config.IMEIs.push(target);
				_this.addIMEI(target);
			  }
			  DataForm.beep();
			  _this.imeiList.updateUI();
		 _this.imeiList.lastChild.scrollIntoView();  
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
	var imei=document.createElement("div");
	imei.setAttribute("class","item");
	//imei.innerHTML=object.getIMEI1();
	imei.obj=object;
	imei.updateUI=function(){
		 imei.innerHTML='<div class="serial-no"></div>';
		if(object.hasIMEI1()){
			var node=document.createElement("div");
			  node.setAttribute("class","imei");
			  node.innerHTML=object.getIMEI1();
			  imei.appendChild(node);  
		 }
		 if(object.hasIMEI2()){
			var node=document.createElement("div");
			  node.setAttribute("class","imei");
			  node.innerHTML=object.getIMEI2();
			  imei.appendChild(node);  
		 }

		 var node=document.createElement("div");
			  node.setAttribute("class","delete");
			  node.innerHTML='<i class="fas fa-times-circle fa-fw"></i>';
			  node.addEventListener('click',()=>{
				  if(!_this.imeisDeleted)
				  _this.imeisDeleted=[];
				  // if(object.transactionId && object.transactionId.length>0)
				    _this.imeisDeleted.push(object);  
				  imei.parentNode.removeChild(imei);
				  _this.imeiList.updateUI();
			  });
			  imei.appendChild(node);  
		 
	}
	 imei.updateUI();
	this.imeiList.appendChild(imei);
  }	 
 
	var tag=this.tag=""; 
	this.prevTimestamp=0;
	this.getRoot().addEventListener('keydown',function(e){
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

class IMEI{
	
	constructor(imei1,imei2){
	 this.id="";
     this.transactionId ="";
	 this.serialNumber ="";
	 this.itemId= "";
	 this.name="";
	 this.contactNumber= "123";
	 this.aadharNumber="123";
	 this.imei1=imei1 || "";
	 this.imei2=imei2 || "";
	 this.transactionDate=""; 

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
	   return (this.imei1==imei) || (this.imei2==imei);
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

IMEIForm.createNewIMEIObject=function(){
	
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
	  _this.imeiList.updateUI();

	}

IMEIForm.hide = function() {
		$(this.getRoot()).modal("hide");
	}
IMEIForm.init();
</script>