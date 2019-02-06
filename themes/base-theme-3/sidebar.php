<aside id="nav-container" class="nav-container nav-fixed 
	<?php echo $styleSidebar?>">
	<div class="nav-wrapper ">
		<ul id="nav" class="nav ">
			<!--Category name-->
			<li class="nav-title" data-i18n="Navigation">Navigation</li>
			<!--Menu list item-->
			<li>
				<a href="index.php">
					<i class="fa fa-home mr-10"></i>
					<span>Dashboard</span>
				</a>
			</li>
			<!--Category name-->
			<li class="nav-title">Components</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-magic"></i>
					<span data-i18n="UI Kit">UI Kit</span>
				</a>
				<!--Submenu-->
				<ul style="">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>CSS3 Animation</span>
						</a>
					</li>
					<li>
						<a href="#/ui/timeline">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Timeline</span>
						</a>
					</li>
				</ul>
			</li>
			<!--Menu list item-->
			<li class="">
				<a href="#">
					<i class="fa fa-file-text-o"></i>
					<span>Pages</span>
				</a>
				<ul style="display: none;">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>FAQ</span>
						</a>
					</li>
				</ul>
			</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-table"></i>
					<span data-i18n="Tables">Tables</span>
				</a>
				<!--Submenu-->
				<ul style="">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Static Tables</span>
						</a>
					</li>
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Responsive Tables</span>
						</a>
					</li>
				</ul>
			</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-pencil"></i>
					<span data-i18n="Forms">Forms</span>
				</a>
				<!--Submenu-->
				<ul style="">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Form Layouts</span>
						</a>
					</li>
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Form Elements</span>
						</a>
					</li>
				</ul>
			</li>
			<!--Menu list item-->
			<li class="">
				<a href="#">
					<i class="fa fa-bar-chart-o"></i>
					<span>Charts</span>
				</a>
				<!--Submenu-->
				<ul style="display: none;">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Flot Charts</span>
						</a>
					</li>
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Morris Charts</span>
						</a>
					</li>
				</ul>
			</li>
			<li class="divider"></li>
			<!--Category name-->
			<li class="nav-title">Application</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-calendar"></i>
					<span>Calender</span>
				</a>
			</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-envelope-o"></i>
					<span data-i18n="Mail">Mail</span>
				</a>
				<!--Submenu-->
				<ul style="">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Inbox</span>
						</a>
					</li>
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Mail View</span>
						</a>
					</li>
				</ul>
			</li>
			<!--Menu list item-->
			<li class="nav-task">
				<a href="#">
					<i class="fa fa-tasks"></i>
					<span data-i18n="Tasks">Tasks</span>
				</a>
			</li>
			<!--Menu list item-->
			<li>
				<a href="#">
					<i class="fa fa-map-marker"></i>
					<span>Maps</span>
				</a>
				<!--Submenu-->
				<ul style="">
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Google Map</span>
						</a>
					</li>
					<li>
						<a href="#">
							<i class="fa fa-caret-right mr-10"></i>
							<span>Vector Map</span>
						</a>
					</li>
				</ul>
			</li>
			<li class="divider"></li>
			<!--Category name-->
			<li class="nav-title">Server Status</li>
			<!--Menu list item-->
			<li class="ph-15 nav-status">
				<p class="text-small pr-5">
					<i class="fa fa-dashboard text-primary mr-5"></i> CPU Usage 
					<span class="label label-primary pull-right">45%</span>
				</p>
				<div class="progress progressbar-xs">
					<div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 45%">
						<span class="sr-only">45% Complete</span>
					</div>
				</div>
			</li>
			<li class="ph-15 nav-status">
				<p class="text-small pr-5">
					<i class="fa fa-database text-danger mr-5"></i> Bandwidth 
					<span class="label label-danger pull-right">65%</span>
				</p>
				<div class="progress progressbar-xs">
					<div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100" style="width: 65%">
						<span class="sr-only">65% Complete</span>
					</div>
				</div>
			</li>
		</ul>
	</div>
</aside>