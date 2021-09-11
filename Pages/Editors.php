<script>
var Editors={};
 Editors.Number= function(cell, onRendered, success, cancel, editorParams){

var editor = document.createElement("input");
editor.setAttribute("type", "number");
editor.style.padding = "3px";
editor.style.width = "100%";
editor.style.boxSizing = "border-box";
editor.value = cell.getValue();

if(editorParams.properties){
    var keys=Object.keys(editorParams.properties);
      keys.forEach(function(k){
          editor.setAttribute(k,editorParams.properties[k]);
      });
}


onRendered(function(){
   
    editor.style.css = "100%";
    editor.focus();
    editor.select();
   // console.log(editorParams);
});

//when the value has been set, trigger the cell to update
function successFunc(e){
    success(editor.value);   
}
editor.addEventListener("keydown", function(e){  //  change
  
     if(e.keyCode==13 || e.keyCode==9){ 
    validate(e);
    }
    else 
    e.stopPropagation(); 
    
});

editor.addEventListener("keyup", function(e){  //  change

});

function validate(e){
  //e.target.value
          successFunc(e);
           cell.nav().next();
}
editor.addEventListener("blur",  function(e){
                validate(e);


}); 

return editor;
};

Editors.input= function(cell, onRendered, success, cancel, editorParams){

var editor = document.createElement("input");
//editor.setAttribute("type", "number");
editor.style.padding = "3px";
editor.style.width = "100%";
editor.style.boxSizing = "border-box";
editor.value = cell.getValue();

if(editorParams.properties){
    var keys=Object.keys(editorParams.properties);
      keys.forEach(function(k){
          editor.setAttribute(k,editorParams.properties[k]);
      });
 }


onRendered(function(){
    editor.style.css = "100%";
    editor.focus();
    editor.select();
   // console.log(editorParams);
});

editor.addEventListener("keydown", function(e){  //  change
 
     if(e.keyCode==13 || e.keyCode==9){ 
     // e.stopPropagation();  
     // e.preventDefault();
     validate(e);
    }
    else 
    e.stopPropagation(); 
    
});

//editor.addEventListener("change", function(e){  //  change
   // success(editor.value); 
//});

function validate(e){
          success(editor.value);   
           cell.nav().next();
}
editor.addEventListener("blur",  function(e){   // blur
  //  console.log("blur");
               // validate(e);
              // cancel();
              if(editorParams.onBlur)
             editorParams.onBlur(cell,editor.value);
               success(editor.value);  


}); 

return editor;
};

Editors.paintRow=function paint(row,cellNo){  /// Excluding
                        var cells=row.getCells();
                        var data=row.getData();
                       if(!data.filled)
                           return;
                        var def,c;
                        //cells[5].getElement().innerHTML=;
                         for(var i=1;i<cells.length;i++){  // Ignore first
                            c=cells[i];
                              if(c!=cellNo){
                               // console.log(c.getColumn().getDefinition());
                                c.setValue(data[c.getField()]);
                               // if(c.getColumn().getDefinition().formatter)
                               // c.getElement().innerHTML=c.getColumn().getDefinition().formatter(c); 
                               // else  
                             //  c.getElement().innerHTML=data[c.getField()];     
                              }
                         } 
                    };
  Editors.setValue=function(row,fieldName,value){  /// Excluding
         var cells=row.getCells();
       var data=row.getData();
         // console.log(cell.getColumn().getDefinition());
          var def,c;
            //cells[5].getElement().innerHTML=;
            for(var i=0;i<cells.length;i++){
               c=cells[i];
               if(c!=cellNo){
                //  c.setValue(data[c.getField()]);
                 c.getElement().innerHTML=data[c.getField()];     
                   }
              } 
   };                   

 </script>   