<script>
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

DataForm.prototype.clear=function(){
      if(this.messageBox)
      this.messageBox.style.visibility="hidden";
     this.dataFields.forEach(function(tag){
                switch(tag.nodeName.toLowerCase()){
                  case "input":
                     // if(tag.getAttribute("type"))
                  case "textarea":
                    tag.value="";
                 // case "email":
                 // case "address":
                 // case "number":
                 //   tag.value="";
                  break;

                 
                }
       
     }); 
  
}

DataForm.prototype.showError=function(msg){
    if(this.messageBox){
        this.messageBox.setAttribute("class","alert alert-danger mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
      }
       };
DataForm.prototype.showSuccess=function(msg){
  if(this.messageBox){
        this.messageBox.setAttribute("class","alert alert-success mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
     }     
};
DataForm.prototype.showInfo=function(msg){
  if(this.messageBox){
        this.messageBox.setAttribute("class","alert alert-info mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
     }     
 };  
 DataForm.prototype.showWarning=function(msg){
  if(this.messageBox){
        this.messageBox.setAttribute("class","alert alert-warning mt-2 p-2");
        this.messageBox.innerHTML=msg;
        this.messageBox.style.visibility="visible";
     }     
 };  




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

  DataForm.prototype.populateWith=function(obj){
      var keys=Object.keys(obj);
      var values=Object.values(obj);
      this.dataFields.forEach(
        function(node){
           var attr=node.getAttribute("data-field");
           if(keys.includes(attr)){   // ToDo
           var val=obj[attr];
             switch(node.nodeName.toLowerCase()){
               case  "input":
                 var type=node.getAttribute("type").toLowerCase();
                    if(type=="checkbox" || type=="radio")
                        node.checked=val;
                      else
                      node.value=val;    
                break;
                case "select":
                    console.log()
                break;

             }
           // node.value=obj[attr];
           }
               
        }
      );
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
    dataType: 'JSON',//no need for setting this to JSON if you don't receive a json response.
    data: _data
   });
  }

  DataForm.prototype.registerAutocomplete=function(input){

   var sup=this;
   var link;
    input.oninput=function(){
          if(input.hasAttribute("data-autocomplete-url"))
           link= input.getAttribute("data-autocomplete-url")
           else
             return;  
          // console.log(link+input.value);  
         sup.queryServer(link+input.value)
             .then(function(response){
              var obj=JSON.parse(response);  
             // console.log(obj);
             input.autocompleteData=obj.values;
             DataForm.prototype.autocomplete(input,obj.values);
             })
             .catch(function(ex){console.log("Data form QueryServer error: "+ex)});

             // xhttp.open("GET", "../functions.php?action=itemlistname&key="+ ItemPromotion.itemname.value, true);
           
         }

  }

  DataForm.prototype.autocomplete=function(inp, arrObj) {
    var arr=inp.autocompleteData;
   var k="";
      if(inp.hasAttribute("data-autocomplete-key"))
        k=inp.getAttribute("data-autocomplete-key")
    if( !arr || arr.length==0){
      closeAllLists();
      return;
    }
    
  var currentFocus;
  /*execute a function when someone writes in the text field:*/
    function populateList (e) {
      inp.selectedAutocompleteData=null;  
      var a, b, i, val = inp.value;
      closeAllLists();
      if (!val) { return false;}
      currentFocus = -1;
      a = document.createElement("DIV");
      a.setAttribute("id", inp.id + "autocomplete-list");

      a.setAttribute("class", "autocomplete-items");
      inp.parentNode.appendChild(a);
      inp.autocompleteList=a;
      for (i = 0; i < arr.length; i++) {
          
        var key=arr[i][k];
        if (key.substr(0, val.length).toUpperCase() == val.toUpperCase()) {
          b = document.createElement("DIV");
          b.innerHTML = "<strong>" + key.substr(0, val.length) + "</strong>";
          b.innerHTML += key.substr(val.length);
          b.autocompleteData=arr[i];
          b.onmousedown= function(e) {
            //if(e)
            e.preventDefault();
              inp.selectedAutocompleteData=this.autocompleteData;
              setFinalData();
              closeAllLists();
             
          };

          a.appendChild(b);
        }
      }
  }
 // inp.addEventListener("input",function(){populateList();});
  populateList();

  function setFinalData(){
    if(inp.selectedAutocompleteData)
         inp.value=inp.selectedAutocompleteData[k];
     else 
     inp.value="";   
  }
  inp.onblur= function(e) {
  //  e.preventDefault();
    closeAllLists();
   setFinalData();
  };
  /*execute a function presses a key on the keyboard:*/
  inp.onkeydown=function(e) {
      var x = this.autocompleteList;
     // console.log("as  "+x);
      if (x) x = x.getElementsByTagName("div");
      if (e.keyCode == 40) {  // DOWN key
        currentFocus++;
        addActive(x);
      } else if (e.keyCode == 38) { //up
        currentFocus--;
        addActive(x);
      } else if (e.keyCode == 13) {
        e.preventDefault();
        if (currentFocus > -1) {
          /*and simulate a click on the "active" item:*/
          // console.log( x[currentFocus]);
          if (x) x[currentFocus].onmousedown(event);
        }
      }
  };
  function addActive(x) {
    if (!x)
     return false;
    removeActive(x);
    if (currentFocus >= x.length) currentFocus = 0;
    if (currentFocus < 0) currentFocus = (x.length - 1);
    /*add class "autocomplete-active":*/
      if( x[currentFocus])
     x[currentFocus].classList.add("autocomplete-active");
  }
  function removeActive(x) {
    for (var i = 0; i < x.length; i++) {
      x[i].classList.remove("autocomplete-active");
    }
  }

  this.inp=inp;
  function closeAllLists(elmnt) {
     if(inp.autocompleteList){
     inp.autocompleteList.parentNode.removeChild( inp.autocompleteList);
     inp.autocompleteList=null;
     }
    return;
    var x = document.getElementsByClassName("autocomplete-items");
    for (var i = 0; i < x.length; i++) {
      if (elmnt != x[i] && elmnt != inp) 
        x[i].parentNode.removeChild(x[i]);
      
    }
  }


  /*execute a function when someone clicks in the document:*/
  //document.addEventListener("click", function (e) {
  //    closeAllLists(e.target);
  //});
};
</script>