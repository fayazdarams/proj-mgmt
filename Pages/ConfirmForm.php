<!-- Confirm Modal -->
<div class="modal fade" id="_confirmForm"   tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" data-id="title">Do You Want To Save Changes</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div data-id="body" class="modal-body">
					
			</div>
			<div class="modal-footer">
				<button type="button" data-id="cancel" class="btn btn-danger">No</button>
				<button type="button" data-id="ok" class="btn btn-primary" data-dismiss="modal">Yes</button>
			</div>
		</div>
	</div>
</div>
<script>
var ConfirmForm =new DataForm("_confirmForm");
ConfirmForm.init=function(){
	this.BUTTON_YES=1;
	this.BUTTON_NO=2;
	this.BUTTON_ESC=3;
	this.escCallback=function(){
		if(eventStack)
			eventStack.unlock();
		if(ConfirmForm.callback)
		ConfirmForm.callback(ConfirmForm.BUTTON);
		//setTimeout(()=>{ConfirmForm.callback(ConfirmForm.BUTTON);},500);

		//$(".modal-backdrop.show").length

	};
	$(this.getRoot()).on('hidden.bs.modal',this.escCallback);
	$(this.getRoot()).on('shown.bs.modal',function(){
		ConfirmForm.cancel.focus();	
		//	setTimeout(()=>{ConfirmForm.cancel.focus();	},400);
			
		});
	
	this.ok.onclick=function(){
		ConfirmForm.BUTTON=ConfirmForm.BUTTON_YES;
		ConfirmForm.hide();
	}
	this.cancel.onclick=function(){
		ConfirmForm.BUTTON=ConfirmForm.BUTTON_NO;
		ConfirmForm.hide();
	}
	var keydownListener=function(e){
		 var _this=e.target;
		 var target=null;
			if(_this===ConfirmForm.ok)
			target=ConfirmForm.cancel;
			 else if(_this===ConfirmForm.cancel)
			target=ConfirmForm.ok;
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
	this.ok.addEventListener("keydown",keydownListener);
	this.cancel.addEventListener("keydown",keydownListener);
}
ConfirmForm.show = function(title,body,callback) {
	if(eventStack.isLocked())
	   return;
	   else {
		   if($(".modal-backdrop").length>0 && $(".modal.show").length==0)
		   $(".modal-backdrop").remove();
	   }

	//if($(".modal-backdrop.show").length>0)
	 //   return;
	this.callback=callback;
	this.title.innerHTML=title;
	this.body.innerHTML=body;
	this.BUTTON=this.BUTTON_ESC;
	if(eventStack)
	eventStack.lock();
		this.clear();
		$(this.getRoot()).modal({
 		   backdrop: 'static',
 		   keyboard: false
		});

	}
ConfirmForm.hide = function() {
		$(this.getRoot()).modal("hide");
	}
ConfirmForm.init();
</script>