<?php
if (!isset($include_all))
	exit();
?>
<!--Menu-->
<nav onclick="sidebar.style.marginLeft='';" id="sidebar" style="height:100%">

	<ul data-id="menuContainer" class="list-unstyled components">
		<li data-id="dashBoard" class="active mt-1">
			<div class="item"><i class="icon fa fa-home fa-fw"></i> Dashboard</div>
		</li>

		<li data-id="changeRequests">
			<div class="item"><i class="icon fas fa-users fa-fw"></i> Change Requests</div>
		</li>

		<li data-id="issues">
			<div class="item"><i class="icon fas fa-table fa-fw"></i> Issues</div>
		</li>

	</ul>
	<div onclick="logout()" class="btn btn-info m-2" style="display:block; width:80%;">
		<span class="glyphicon glyphicon-log-out"><i class="fas fa-sign-out-alt"></i></span> Log out
	</div>

	<script>
		var SideBar = new DataForm("sidebar");

		SideBar.init = function() {

			this.dashBoard.onmousedown = function(e) {
				if (this._isEnabled())
					showDashboard();
			}
			this.changeRequests.onmousedown = function(e) {
				if (this._isEnabled())
					showChangeRequestsTable();
			}
			this.issues.onmousedown = function(e) {
				if (this._isEnabled())
					showIssuesTable();
			}

		}

		SideBar.selectTab = function(tab) {
			if (tab instanceof Node) {
				this.clearTabs();
				tab.classList.add("active")
			} else
				console.warn("SideBar - Invalid parameter type passed to the function");
		}
		SideBar.clearTabs = function() {
			this.children.forEach(function(t) {
				if (t.classList.contains("active"))
					t.classList.remove("active");
				// t.removeAttribute("class");

			});
		}
		SideBar.NavigateRight = function() {
			var root = this.getRoot();
			root.classList.remove("left");
			root.classList.add("right");
			$("#sidebar ul li .item .fa-chevron-right").each((i, e) => {
				e.classList.replace("fa-chevron-right", "fa-chevron-left");
			})
			console.log('this.root', root);
			console.log('SideBar.getRoot', SideBar.getRoot());

			mainWrapper.appendChild(SideBar.getRoot());

		}
		SideBar.NavigateLeft = function() {
			var root = this.getRoot();
			root.classList.remove("right");
			root.classList.add("left");
			$("#sidebar ul li .item .fa-chevron-left").each((i, e) => {
				e.classList.replace("fa-chevron-left", "fa-chevron-right");
			})
			mainWrapper.appendChild(mainContainer);
		}
	</script>
</nav>