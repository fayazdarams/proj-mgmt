<script>
'use strict';

class DataForm {
	constructor(root) {
		var e;
		if ((typeof root == "string") && (e = document.getElementById(root)))
			root = e;
		else if (!(root instanceof Node)) {
			throw ("Illegal Argument Exception. Expected Node/Id, provided (" + typeof root + ")");
		}
		let ref = this;

		Object.defineProperty(root, "_form", {
			value: ref,
			writable: false
		});
		Object.defineProperty(root, "_getForm", {
			value: function() {
				return ref;
			},
			writable: false
		});
		this.DATA_CHANGED=true;
		this.root = root;
		this.children = root.querySelectorAll("[data-id]");
		this.dataFields = root.querySelectorAll("[data-field]");
		this.focusFields = root.querySelectorAll("[data-focus]");
		this.clearableFields = root.querySelectorAll("[data-clear]");
		this.firstFocus = root.querySelectorAll("[data-first-focus]");
		let _this = this;
		this.children.forEach(function(el) {
			Object.defineProperty(ref, el.getAttribute("data-id"), {
				value: el,
				writable: false
			});
			/// Register element methods
			Object.defineProperty(el, "_enable", {
				value: function() {
					this.removeAttribute("disabled");
				},
				writable: false
			});
			Object.defineProperty(el, "_disable", {
				value: function() {
					this.setAttribute("disabled", "true");
				},
				writable: false
			});
			Object.defineProperty(el, "_isEnabled", {
				value: function() {
					return !this.hasAttribute("disabled");
				},
				writable: false
			});
			Object.defineProperty(el, "_isDisabled", {
				value: function() {
					return this.hasAttribute("disabled");
				},
				writable: false
			});
			Object.defineProperty(el, "_show", {
				value: function() {
					this.style.display = "";
				},
				writable: false
			});
			Object.defineProperty(el, "_hide", {
				value: function() {
					this.style.display = "none";
				},
				writable: false
			});
			Object.defineProperty(el, "_visible", {
				value: function() {
					this.style.visibility = "visible";
				},
				writable: false
			});
			Object.defineProperty(el, "_invisible", {
				value: function() {
					this.style.visibility = "hidden";
				},
				writable: false
			});
			Object.defineProperty(el, "_isVisible", {
				value: function() {
					var rect = this.getBoundingClientRect();
					return rect.width > 0 || rect.height > 0;
				},
				writable: false
			});
			Object.defineProperty(el, "_isHidden", {
				value: function() {
					return !this._isVisible();
				},
				writable: false
			});

		});
		var len = this.focusFields.length ;   ///  removed  -1
		for (var i = 0; i < len; i++) {
			this.focusFields[i].nextFocusField = this.focusFields[i + 1];
			this.focusFields[i].addEventListener("keydown", function(e) {
				if (!e.shiftKey && !e.ctrlKey && e.which == 13) {
					// e.stopPropagation();
					//  e.preventDefault();
					//  e.stopImmediatePropagation();   /// Don't capture events
					
					var _callback = e.target._onselect;
					if (_callback && typeof _callback == "function") {
						_callback(null);

					}

					var nxt = e.target.nextFocusField;
					if (nxt) {
						while (nxt.hasAttribute("disabled") && nxt.nextFocusField)
							nxt = nxt.nextFocusField;
						if (nxt.hasAttribute("data-focus-name") && nxt.getAttribute("data-focus-name") ==
							"table")
							ref.focusOnTable(nxt);
						else {
							setTimeout(() => {
								nxt.focus();
								if (nxt.nodeName.toLowerCase() == "input")
									nxt.select();

							}, 50);

						}
					}

				}

			});
		}

		// registerAutocomplete
		//var _this = this;
		root.querySelectorAll("[data-autocomplete-url]").forEach(function(el) {
			_this.registerAutocomplete(el);

		});
		/// Register element methods
		this.children.forEach(function(el) {

		});
	}


}

DataForm.FUNCTIONS_URL="/busy/pages/functions.php?";
DataForm.prototype.notifyDataChanged=function(){
	this.DATA_CHANGED=(arguments.length>0?arguments[0]:true);
}
DataForm.prototype.hasDataChanged=function(){
	return this.DATA_CHANGED;
}
DataForm.prototype.showProgress = function() {
	var progress = this.getRoot().querySelector("._progress");
	if (!progress) {
		progress = document.createElement("DIV");
		progress.setAttribute("class", "_progress");
		progress.setAttribute("style",
			"background-color:rgba(0,0,0,0.1); color:#6a6aff; display:flex; justify-content: center;  align-items: center;  font-size:5em; position:absolute; left:0px; top:0px; padding:auto; width:100%; height:100%; margin:auto;"
		);
		progress.innerHTML = '<div><i class="fa fa-spinner fa-pulse"></i></div>';
		this.getRoot().appendChild(progress);

	}


}

DataForm.prototype.hideProgress = function() {
	var progress = this.getRoot().querySelector("._progress");
	if (progress)
		progress.parentNode.removeChild(progress);

}

DataForm.emptyFunction = function() {};

DataForm.prototype.addKeyConfigurationFunction = function(keyFunctionality) {

	var keyConfig = this.getKeyConfiguarationOf(keyFunctionality);
	if (keyConfig) {
		var methodName = this.getKeyConfigurationFunctionName(keyConfig);
		if (!this[methodName]) {
			this[methodName] = DataForm.emptyFunction; // new Fun
		}
	}

}
DataForm.prototype.clearKeyConfigFunctions = function() {
	var methodName;
	for (var code = 65; code < 91; code++) {
		methodName = "on" + String.fromCharCode(code).toUpperCase();
		if (this[methodName] === DataForm.emptyFunction)
			delete this[methodName];
	}
}
DataForm.prototype.getKeyConfiguarationOf = function(name) {
	name = name.toLowerCase().trim();
	var res = null;
	if (SettingsForm.DATA && Array.isArray(SettingsForm.DATA.keyConfiguration.data)) {
		var keys = SettingsForm.DATA.keyConfiguration.data;
		for (var i = 0; i < keys.length; i++) {
			if (keys[i].functionality.toLowerCase().indexOf(name) >= 0) {

				res = keys[i];
				break;
			}
		}

	}

	return res;

}

DataForm.prototype.getKeyConfigurationFunctionName = function(keyConfig) {
	var methodName = "on" + String.fromCharCode(keyConfig.keyCode).toUpperCase();
	return methodName;
}

DataForm.prototype.keyCodeToMethod = function(keyCode) {
	return "on" + String.fromCharCode(keyCode).toUpperCase();
}

DataForm.prototype.showShortcutBanner = function(overridenKeys, clearKeys) {
	var _this = this;
	this.clearKeyConfigFunctions();
	if (clearKeys) {
		if (!Array.isArray(clearKeys))
			clearKeys = [clearKeys];
		clearKeys.forEach(function(k) {
			_this.addKeyConfigurationFunction(k);
		});
	}
	if (arguments.length == 0) {
		overridenKeys = {};
	}
	if (typeof overridenKeys != "object") {
		console.error(_this.getRoot().id + " Shortcut Banner: Mismatching parameter type");
		return;
	}

	var allKeys = [];
	var keys = Object.keys(overridenKeys);
	keys.forEach(function(r) {
		allKeys.push({
			"key": r,
			"functionality": overridenKeys[r]
		});
	});
	if (typeof SettingsForm != "undefined" && SettingsForm.DATA && SettingsForm.DATA.keyConfiguration.data) {
		var keyConfiguration = SettingsForm.DATA.keyConfiguration.data;
		keyConfiguration.forEach(function(r) {
			var k = r.key.trim();
			if (!keys.includes(k) && !(_this[eventStack.keyCodeToMethod(r.keyCode)]))
				allKeys.push(r);
		});
	}

	if (allKeys.length > 0) {
		var banner = this.root.querySelector(".shortcut-banner");
		if (!banner) {
			banner = document.createElement("DIV");
			banner.setAttribute("class", "shortcut-banner");
			banner.setAttribute("data-id", "shortcutBanner");
		}
		var inner = "";
		var index = 0;
		allKeys.forEach(function(r) {
			if (index++ != 0)
				inner += '&nbsp;<b class="pipe">|</b>&nbsp;';
			inner += '<span style="font-weight:550;">' + r.key + "</span> : " + r.functionality;
		});
		banner.innerHTML = inner;
		this.root.appendChild(banner);

	}

}

DataForm.prototype.focusOnTable = function(table) {
	//table.querySelectorAll("[role='gridcell']")[1].focus();
	setTimeout(function() {
		table.querySelectorAll("[role='gridcell']")[1].focus()
	}, 200);
}

DataForm.prototype.getRoot = function() {
	return this.root;
}

DataForm.prototype.focus = function() {
	var _this = this;
	setTimeout(function() {

		if (_this.firstFocus.length > 0) {
			_this.firstFocus[0].focus();
			if (_this.firstFocus[0].nodeName.toLowerCase() == "input")
				_this.firstFocus[0].select();
		} else if (_this.focusFields.length > 0)
			_this.focusFields[0].focus();
	}, 100);

}

DataForm.prototype.clear = function() {
	this.dataFields.forEach(function(tag) {
		switch (tag.nodeName.toLowerCase()) {
			case "input":
			case "textarea":
				tag.value = "";
				break;

			default:
				//  tag.innerHTML="";
				break;


		}

	});

}
DataForm.prototype.enableElement = function(element) {
	if (element instanceof Node && element.hasAttribute("disabled"))
		element.removeAttribute("disabled");
	else
		console.warn("Parameter must be of type Node");
}

DataForm.prototype.disableElement = function(element) {
	if (element instanceof Node)
		element.setAttribute("disabled", "true");
	else
		console.warn("Parameter must be of type Node");
}

DataForm.prototype.isElementEnabled = function(element) {
	if (element instanceof Node)
		return !element.hasAttribute("disabled");
	else
		console.warn("Parameter must be of type Node");
}
DataForm.prototype.isElementDisabled = function(element) {
	return !this.isElementEnable(element);
}

DataForm.ALERT_TYPE={
	 SUCCESS:{alertType:"alert-success",iconType:"fa-check-circle",borderColor:"green"},
	 INFO:{alertType:"alert-info",iconType:"fa-info-circle",borderColor:"#136572"},
	 WARNING:{alertType:"alert-warning",iconType:"fa-exclamation-triangle",borderColor:"#97730a"},
	 ERROR:{alertType:"alert-danger",iconType:"fa-times-circle",borderColor:"#89262f"} 
}
DataForm.showMessage=function(message,type){
  var tag=DataForm.globalMessageBox;
    if(!tag){
		tag=document.createElement("div");
		DataForm.globalMessageBox=tag;
		document.body.appendChild(tag);
	}
	tag.setAttribute("class", "global-message-box alert "+type.alertType+" mt-2 p-2");
	tag.setAttribute("style","border-left: 4px solid "+type.borderColor+"; border-bottom: 1px solid "+type.borderColor);
	tag.innerHTML = '<div class="wrapper"><div><i class="fas '+type.iconType+' fa-fw"></i></div> <div class="ml-1">' + message+"</div></div>";
	tag.style.display="block";
	//DataForm.beep();
	DataForm.pushTimeoutEvent(tag);
}
DataForm.pushTimeoutEvent = function(tag) {
	if (tag.timeoutRef)
		clearTimeout(tag.timeoutRef);
	tag.timeoutRef = setTimeout(function() {
		tag.style.display="none";
	}, 5000);
};

DataForm.showSuccess=function(m){
	DataForm.showMessage(m,DataForm.ALERT_TYPE.SUCCESS);
	DataForm.playAlert();
}
DataForm.showInfo=function(m){
	DataForm.showMessage(m,DataForm.ALERT_TYPE.INFO);
	DataForm.playAlert();
}

DataForm.showWarning=function(m){
	DataForm.showMessage(m,DataForm.ALERT_TYPE.WARNING);
	DataForm.playWarning();
}
DataForm.showError=function(m){
	DataForm.showMessage(m,DataForm.ALERT_TYPE.ERROR);
	DataForm.playAlert();
}
DataForm.beep=function(){
	DataForm.playAlert();	
}

DataForm.prototype.showError = function(msg) {
	DataForm.showError(msg);
};
DataForm.prototype.showSuccess = function(msg) {
	DataForm.showSuccess(msg);
};
DataForm.prototype.showInfo = function(msg) {
	DataForm.showInfo(msg);
};
DataForm.prototype.showWarning = function(msg) {
	DataForm.showWarning(msg);
};

DataForm.prototype.beep=function(){
	DataForm.playAlert();	
}




DataForm.beep_alert = new Audio("data:audio/wav;base64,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qJrx4KOQjahZxWbcZgztj2c49nKmkId44S71j0c8eV9yDK6uPRzx5X18eDvjvQ6yKo9ZSS6l//8elePK/Lf//IInrOF/FvDoADYAGBMGb7FtErm5MXMlmPAJQVgWta7Zx2go+8xJ0UiCb8LHHdftWyLJE0QIAIsI+UbXu67dZMjmgDGCGl1H+vpF4NSDckSIkk7Vd+sxEhBQMRU8j/12UIRhzSaUdQ+rQU5kGeFxm+hb1oh6pWWmv3uvmReDl0UnvtapVaIzo1jZbf/pD6ElLqSX+rUmOQNpJFa/r+sa4e/pBlAABoAAAAA3CUgShLdGIxsY7AUABPRrgCABdDuQ5GC7DqPQCgbbJUAoRSUj+NIEig0YfyWUho1VBBBA//uQZB4ABZx5zfMakeAAAAmwAAAAF5F3P0w9GtAAACfAAAAAwLhMDmAYWMgVEG1U0FIGCBgXBXAtfMH10000EEEEEECUBYln03TTTdNBDZopopYvrTTdNa325mImNg3TTPV9q3pmY0xoO6bv3r00y+IDGid/9aaaZTGMuj9mpu9Mpio1dXrr5HERTZSmqU36A3CumzN/9Robv/Xx4v9ijkSRSNLQhAWumap82WRSBUqXStV/YcS+XVLnSS+WLDroqArFkMEsAS+eWmrUzrO0oEmE40RlMZ5+ODIkAyKAGUwZ3mVKmcamcJnMW26MRPgUw6j+LkhyHGVGYjSUUKNpuJUQoOIAyDvEyG8S5yfK6dhZc0Tx1KI/gviKL6qvvFs1+bWtaz58uUNnryq6kt5RzOCkPWlVqVX2a/EEBUdU1KrXLf40GoiiFXK///qpoiDXrOgqDR38JB0bw7SoL+ZB9o1RCkQjQ2CBYZKd/+VJxZRRZlqSkKiws0WFxUyCwsKiMy7hUVFhIaCrNQsKkTIsLivwKKigsj8XYlwt/WKi2N4d//uQRCSAAjURNIHpMZBGYiaQPSYyAAABLAAAAAAAACWAAAAApUF/Mg+0aohSIRobBAsMlO//Kk4soosy1JSFRYWaLC4qZBYWFRGZdwqKiwkNBVmoWFSJkWFxX4FFRQWR+LsS4W/rFRb/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////VEFHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAU291bmRib3kuZGUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMjAwNGh0dHA6Ly93d3cuc291bmRib3kuZGUAAAAAAAAAACU=");

DataForm.beep_warning=new Audio("http://freesoundeffect.net/sites/default/files/message-error-5-sound-effect-34265137.mp3");

DataForm.playAlert = function() {
	// var snd = new Audio("data:audio/wav;base64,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qJrx4KOQjahZxWbcZgztj2c49nKmkId44S71j0c8eV9yDK6uPRzx5X18eDvjvQ6yKo9ZSS6l//8elePK/Lf//IInrOF/FvDoADYAGBMGb7FtErm5MXMlmPAJQVgWta7Zx2go+8xJ0UiCb8LHHdftWyLJE0QIAIsI+UbXu67dZMjmgDGCGl1H+vpF4NSDckSIkk7Vd+sxEhBQMRU8j/12UIRhzSaUdQ+rQU5kGeFxm+hb1oh6pWWmv3uvmReDl0UnvtapVaIzo1jZbf/pD6ElLqSX+rUmOQNpJFa/r+sa4e/pBlAABoAAAAA3CUgShLdGIxsY7AUABPRrgCABdDuQ5GC7DqPQCgbbJUAoRSUj+NIEig0YfyWUho1VBBBA//uQZB4ABZx5zfMakeAAAAmwAAAAF5F3P0w9GtAAACfAAAAAwLhMDmAYWMgVEG1U0FIGCBgXBXAtfMH10000EEEEEECUBYln03TTTdNBDZopopYvrTTdNa325mImNg3TTPV9q3pmY0xoO6bv3r00y+IDGid/9aaaZTGMuj9mpu9Mpio1dXrr5HERTZSmqU36A3CumzN/9Robv/Xx4v9ijkSRSNLQhAWumap82WRSBUqXStV/YcS+XVLnSS+WLDroqArFkMEsAS+eWmrUzrO0oEmE40RlMZ5+ODIkAyKAGUwZ3mVKmcamcJnMW26MRPgUw6j+LkhyHGVGYjSUUKNpuJUQoOIAyDvEyG8S5yfK6dhZc0Tx1KI/gviKL6qvvFs1+bWtaz58uUNnryq6kt5RzOCkPWlVqVX2a/EEBUdU1KrXLf40GoiiFXK///qpoiDXrOgqDR38JB0bw7SoL+ZB9o1RCkQjQ2CBYZKd/+VJxZRRZlqSkKiws0WFxUyCwsKiMy7hUVFhIaCrNQsKkTIsLivwKKigsj8XYlwt/WKi2N4d//uQRCSAAjURNIHpMZBGYiaQPSYyAAABLAAAAAAAACWAAAAApUF/Mg+0aohSIRobBAsMlO//Kk4soosy1JSFRYWaLC4qZBYWFRGZdwqKiwkNBVmoWFSJkWFxX4FFRQWR+LsS4W/rFRb/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////VEFHAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAU291bmRib3kuZGUAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMjAwNGh0dHA6Ly93d3cuc291bmRib3kuZGUAAAAAAAAAACU=");  
	DataForm.beep_alert.volume = 0.3;
	DataForm.beep_alert.play();
};
DataForm.playWarning = function() {
	DataForm.beep_warning.volume = 0.3;
	DataForm.beep_warning.play();
};


DataForm.prototype.hideMessage = function() {
	if (this.messageBox) {
		this.messageBox.style.visibility = "hidden";
	}
};
DataForm.prototype.pushTimeoutEvent = function(t) {
	var _this = t;
	if (t.messageBox.timeoutRef)
		clearTimeout(t.messageBox.timeoutRef);
	this.messageBox.timeoutRef = setTimeout(function() {
		_this.hideMessage();
	}, 5000);
};

DataForm.prototype.getDataFieldsAsObject = function() {
	var obj = {};
	this.dataFields.forEach(function(el) {
		var key = el.getAttribute("data-field");
		var value = "";
		if (el.type == "checkbox")
			value = el.checked ? 1 : 0;
		else
			value = el.value;
		var keyVal = {};
		keyVal[key] = value;
		Object.assign(obj, keyVal);

	});
	return obj;
}

DataForm.prototype.populateWith = function(obj) {
	var keys = Object.keys(obj);
	var values = Object.values(obj);
	this.dataFields.forEach(
		function(node) {
			var attr = node.getAttribute("data-field");
			if (keys.includes(attr)) { // ToDo
				var val = obj[attr];
				switch (node.nodeName.toLowerCase()) {
					case "input":
						var type = node.getAttribute("type").toLowerCase();
						if (type == "checkbox" || type == "radio")
							node.checked = Number(val);
						else
							node.value = val;
						break;
					case "textarea":
						node.value = val;
						break;
					case "select":
						node.value = Number(val);
						break;



				}
				// node.value=obj[attr];
			}

		}
	);
}

DataForm.prototype.objectToUrl = function(obj) {
	var link = "";
	for (var k in obj) {
		link += k + "=" + encodeURIComponent(obj[k]) + "&";
	}
	return link;
}

DataForm.prototype.sendData = function(url) {
	var ref = this;
	var promise = new Promise(function(resolve, reject) {
		var fields = ref.getDataFieldsAsObject();
		var dataUrl = ref.objectToUrl(fields);
		var xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4) {
				if (this.status == 200)
					resolve(this.responseText);
				else
					reject(this.status);

			};
		}
		xhttp.open("GET", url + "&" + dataUrl, true);
		xhttp.send();


	});
	return promise;
}


DataForm.prototype.queryServer = function(url, async) {
	if (arguments.length == 1)
		async = true;
	var ref = this;
	var promise = new Promise(function(resolve, reject) {
		var xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4) {
				if (this.status == 200)
					resolve(this.responseText);
				else
					reject(this.status);

			}
		};
		xhttp.open("GET", url, async);
		xhttp.send();


	});
	return promise;
}

DataForm.prevSearchReq=null;
DataForm.searchRequest = function(url, async) {
	if (arguments.length == 1)
		async = true;
	var ref = this;
	url=DataForm.FUNCTIONS_URL+url.substr(url.indexOf("?")+1);
	var promise = new Promise(function(resolve, reject) {
		if(DataForm.prevSearchReq && DataForm.prevSearchReq.readyState!=4){
		DataForm.prevSearchReq.abort();
	    DataForm.prevSearchReq=null;
		console.log("Search request aborted");
	    }
		var xhttp = new XMLHttpRequest();
		xhttp.onreadystatechange = function() {
			if (this.readyState == 4) {
				if (this.status == 200)
					resolve(this.responseText);
				else
					reject(this.status);

			}
		};
		DataForm.prevSearchReq=xhttp;
		xhttp.open("GET", url, async);
		xhttp.send();


	});
	return promise;
}



DataForm.prototype.sendJSON = function(_url, _data) {
	_url=DataForm.FUNCTIONS_URL+_url.substr(_url.indexOf("?")+1);
	//console.log("url",_url);
	var _this = this;
	return $.ajax({
		url: _url,
		type: 'POST',
		dataType: 'JSON', //no need for setting this to JSON if you don't receive a json response.
		async: true,
		data: _data,
		beforeSend: function() {
			if (_this.LOCKED) {
				console.warn("LOCKED");
				return false;
			}
			_this.LOCKED = true;
			_this.showProgress();
			return true;
		},
		complete: function() {
			_this.LOCKED = false;
			_this.hideProgress();
			// console.log("complete ");
		}
	});
}


DataForm.prototype.download = function(urlToSend) {
	var req = new XMLHttpRequest();
	req.open("GET", urlToSend, true);
	req.responseType = "blob";
	req.onload = function(event) {
		var blob = req.response;
		var fileName = req.getResponseHeader("fileName") //if you have the fileName header available
		var link = document.createElement('a');
		link.href = window.URL.createObjectURL(blob);
		link.download = fileName;
		link.click();
	};

	req.send();
}

DataForm.prototype.downloadFile = function(_url) {
	var _this = this;
	return $.ajax({
		url: _url,
		type: 'POST',
		dataType: 'blob',
		beforeSend: function() {
			if (_this.LOCKED) {
				console.warn("LOCKED");
				return false;
			}
			_this.LOCKED = true;
			return true;
		},
		complete: function() {
			_this.LOCKED = false;
		}
	});
}

DataForm.prototype.registerAutocomplete = function(input) {

	var sup = this;
	var link;
	input.oninput = function() {
		if (input.hasAttribute("data-autocomplete-url"))
			link = input.getAttribute("data-autocomplete-url")
		else
			return;
		DataForm.searchRequest(link + input.value)
		//sup.queryServer(link + input.value)
			.then(function(response) {
				var obj = JSON.parse(response);

				input.autocompleteData = obj.values;
				DataForm.prototype.autocomplete(input, obj.values);
			})
			.catch(function(ex) {
				console.log("Data form QueryServer error: " + ex)
			});


	}

}

DataForm.prototype.autocomplete = function(inp, arrObj) {
	var arr = inp.autocompleteData;
	var k = "";
	if (inp.hasAttribute("data-autocomplete-key"))
		k = inp.getAttribute("data-autocomplete-key")
	if (!arr || arr.length == 0) {
		closeAllLists();
		return;
	}

	var currentFocus;
	/*execute a function when someone writes in the text field:*/
	function populateList(e) {
		inp.selectedAutocompleteData = null;
		var a, b, i, val = inp.value;
		closeAllLists();
		if (!val) {
			return false;
		}
		// currentFocus = -1;
		a = document.createElement("DIV");
		a.setAttribute("id", inp.id + "autocomplete-list");
		a.setAttribute("class", "autocomplete-items"); //tabulator-edit-select-list-item active
		//a.setAttribute("class", "tabulator-edit-select-list-item");
		inp.parentNode.appendChild(a);
		inp.autocompleteList = a;
		var index;
		for (i = 0; i < arr.length; i++) {
			var key = arr[i][k]; /// key = name
			index = key.toUpperCase().indexOf(val.toUpperCase());
			if (index > -1) {
				b = document.createElement("DIV");
				b.innerHTML = key.substr(0, index);
				b.innerHTML += "<strong>" + key.substr(index, val.length) + "</strong>";
				b.innerHTML += key.substr(Number(index) + Number(val.length), key.length);
				b.autocompleteData = arr[i];
				b.onmousedown = function(e) {
					//if(e)
					e.preventDefault();
					inp.selectedAutocompleteData = this.autocompleteData;
					setFinalData();
					closeAllLists();

				};

				a.appendChild(b);
			}
			currentFocus = 0; /// Let the first element be selected one
			addActive(inp.autocompleteList.getElementsByTagName("div"));
		}
	}
	// inp.addEventListener("input",function(){populateList();});
	populateList();

	function setFinalData() {
		if (inp.selectedAutocompleteData) {
			inp.value = inp.selectedAutocompleteData[k];
			if (inp._onselect)
				inp._onselect(inp.selectedAutocompleteData);
		} else
			inp.value = "";
	}
	inp.onblur = function(e) {
		closeAllLists();
	};
	/*execute a function presses a key on the keyboard:*/
	inp.onkeydown = function(e) {
		var x = this.autocompleteList;

		if (x)
			x = x.getElementsByTagName("div");
		if (e.keyCode == 40) { // DOWN key
			currentFocus++;
			addActive(x);
		} else if (e.keyCode == 38) { //up
			currentFocus--;
			addActive(x);
		} else if (e.keyCode == 13) {
			e.preventDefault();
			if (currentFocus > -1) {
				if (x)
					x[currentFocus].onmousedown(event);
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
		if (x[currentFocus])
			x[currentFocus].classList.add("active");

	}

	function removeActive(x) {
		for (var i = 0; i < x.length; i++) {
			//x[i].classList.remove("autocomplete-active");
			x[i].classList.remove("active");
		}
	}

	this.inp = inp;

	function closeAllLists(elmnt) {
		if (inp.autocompleteList) {
			inp.autocompleteList.parentNode.removeChild(inp.autocompleteList);
			inp.autocompleteList = null;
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