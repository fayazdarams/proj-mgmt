
'use strict'; 

class DataForm{
  constructor(root){
   var e; 
   if((typeof root == "string") && (e=document.getElementById(root)))
     root=e; 
   else if(!(root instanceof Node)){
     throw("Illegal Argument Exception. Expected Node/Id, provided ("+ typeof root+")");
   }    
  var ref=this;
  this.root=root;
  this.children=root.querySelectorAll("[data-id]");
  this.dataFields=root.querySelectorAll("[data-field]"); 
  this.children.forEach(function(el){
    Object.defineProperty(ref,el.getAttribute("data-id"),{value:el,writable:false});
    });
  }
  
}
DataForm.prototype.getRoot=function(){
    return this.root;
}
  DataForm.prototype.getDataFieldsAsObject=function(){
    var obj={};
    this.dataFields.forEach(function(el){
      var key=el.getAttribute("data-field");
      var value="";
        if(el.type=="checkbox")
          value=el.checked?1:0;
         else
         value=el.value; 
      var keyVal={};
      keyVal[key]=value;
      Object.assign(obj,keyVal);

    });  
   return obj;
  } 
  DataForm.prototype.objectToUrl=function(obj){
     var link="";
      for(var k in obj){
        link+=k+"="+encodeURIComponent(obj[k])+"&";
      }
      return link;
}

  DataForm.prototype.sendData=function(url){
    var ref=this;
    var promise=new Promise(function(resolve,reject){
         var fields=ref.getDataFieldsAsObject();
         var dataUrl=ref.objectToUrl(fields);
         var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if(this.status == 200)
                    resolve(this.responseText);
                    else
                    reject(this.status);
                
                  };
              }
          xhttp.open("GET", url+"&"+dataUrl, true);
          xhttp.send();


    });
   return promise;
  }

  DataForm.prototype.queryServer=function(url){
    var ref=this;
    var promise=new Promise(function(resolve,reject){
         var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4) {
                    if(this.status == 200)
                    resolve(this.responseText);
                    else
                    reject(this.status);
                
                  }
              };
          xhttp.open("GET", url, true);
          xhttp.send();


    });
   return promise;
  }

  DataForm.prototype.sendJSON=function(_url,_data){
   return $.ajax({
    url: _url,
    type: 'POST',
    dataType: 'text',//no need for setting this to JSON if you don't receive a json response.
    data: _data
   });
  }
