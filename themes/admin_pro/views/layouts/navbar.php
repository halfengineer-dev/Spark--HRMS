<header id="header" class="header-container header-fixed <?php use yii\helpers\Url;

echo $styleHeader?>">
	<!-- Top Header -->
	<div class="top-header clearfix">
		<!--Brand logo & name-->
		<div class="logo <?php echo $styleNavbrand?>">
			<div class="logo-title">
				<i class="fa fa-cube ph-5 mr-5 fa-lg"></i>Base
				<strong>Theme</strong>
			</div>
			<div class="logo-icon">
				<i class="fa fa-cube ph-5"></i>
			</div>
		</div>
		<!-- End Brand logo & name-->
		<div class="menu-button">
			<a href="#">
				<i class="fa fa-fw fa-dedent"></i>
			</a>
		</div>
		<!--Navbar Dropdown-->
		<div class="top-nav">
			<ul class="nav-left list-unstyled">
				<li>
					<a href="#" class="toggle-min" id="step3">
						<i class="fa fa-bars fa-lg"></i>
					</a>
				</li>
				<!--Profile toogle button-->
				<li class="hidden-xs settings">
					<a href="#">
						<i class="fa fa-user fa-lg"></i>
					</a>
				</li>
				<li class="dropdown">
					<a href="#" class="dropdown-toggle" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
						<i class="fa fa-envelope fa-lg"></i>
						<span class="badge badge-header badge-warning">9</span>
					</a>
					<!--Message dropdown menu-->
					<div class="dropdown-menu panel with-arrow animated fadeInDown" aria-labelledby="dropdownMenu1">
						<div class="panel-heading">You have 4 mails.</div>
						<ul class="list-group">
							<!-- Dropdown list-->
							<li class="list-group-item nb">
								<a href="#" class="pull-left avatar">
									<img src="img/user1.png" alt="" class="img-circle img40_40">
										<i class="on bottom text-white"></i>
									</a>
									<div class="inline-block">
										<div class="text-small ph-10">Andy sent you a message</div>
										<small class="text-small ph-10">15 minutes ago</small>
									</div>
								</li>
								<!-- Dropdown list-->
							</ul>
							<!-- Dropdown Footer-->
							<div class="panel-footer">
								<a href="#">Show all mails.</a>
							</div>
						</div>
					</li>
					<!--End Message Dropdown-->
					<li class="dropdown">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<i class="fa fa-bell fa-lg"></i>
							<span class="badge badge-header badge-success">5</span>
						</a>
						<!--Notification dropdown menu-->
						<div class="dropdown-menu panel with-arrow animated fadeInDown">
							<div class="panel-heading">Notifications</div>
							<div class="scroll clearfix">
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-cube"></i>
										</div>
										<p class="widgetcomment-head">New Upload</p>
										<p>New file 
											<span class="text-red">document.doc</span> uploaded to the cloud 
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>There is 
											<span class="text-red">Server 10</span> is not working Properly 
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-info">
											<i class="fa fa-cube"></i>
										</div>
										<p class="widgetcomment-head">New Upload</p>
										<p>New file 
											<span class="text-red">document.doc</span> uploaded to the cloud
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>
                                        There is 
											<span class="text-red">Server 10</span> is not working Properly
                                    
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-info">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>
                                        There is 
											<span class="text-red">Server 6</span> is not working Properly
                                    
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>
                                        There is 
											<span class="text-red">Server 6</span> is not working Properly
                                    
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-cube"></i>
										</div>
										<p class="widgetcomment-head">New Upload</p>
										<p>
                                        New file 
											<span class="text-red">document.doc</span> uploaded to the cloud
                                    
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>
                                        There is 
											<span class="text-red">Server 10</span> is not working Properly
                                    
										</p>
									</div>
								</div>
								<!-- Dropdown list-->
								<div class="widget-comments">
									<div class="widgetcomment-item">
										<div class="counter-icon icon-sm bg-danger">
											<i class="fa fa-bell-o"></i>
										</div>
										<p class="widgetcomment-head">Important Notification</p>
										<p>
                                        There is 
											<span class="text-red">Server 12</span> is not working Properly
                                    
										</p>
									</div>
								</div>
							</div>
							<div class="panel-footer">
								<a href="#">Show all mails.</a>
							</div>
						</div>
					</li>
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<!--End Notification Dropdown-->
				</ul>
				<ul class="nav-right pull-right list-unstyled">
					<!--Fullscreen Toggle Button-->
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<li class="hidden-xs hidden-sm">
						<a href="#" class="expand" id="toggle-fullscreen">
							<i class="fa fa-expand fa-lg"></i>
						</a>
					</li>
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<!--End Fullscreen Toggle Button-->
					<!--Language Selector-->
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<li class="dropdown langs text-normal ">
						<a href="#" class="dropdown-toggle " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> English </a>
						<!--Language Selector Submenu-->
						<ul class="dropdown-menu with-arrow pull-right list-langs animated fadeInDown" role="menu">
							<li class="ng-hide">
								<a href="#">English</a>
							</li>
							<li>
								<a href="#">Deutsch</a>
							</li>
							<li>
								<a href="#">français</a>
							</li>
							<li>
								<a href="#">Italiano</a>
							</li>
							<li>
								<a href="#">Portugal</a>
							</li>
							<li>
								<a href="#">Русский язык</a>
							</li>
						</ul>
						<!--End Language Selector Submenu-->
					</li>
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<!--End Language Selector-->
					<!--User Dropdown-->
					<!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
					<li class="dropdown text-normal nav-profile">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
							<img src="img/user1.png" alt="" class="img-circle img40_40">
								<span class="hidden-xs ph-5">
									<span>Lisa Doe</span>
									<i class="fa fa-caret-down"></i>
								</span>
							</a>
							<!--User Dropdown Submenu-->
							<ul class="dropdown-menu with-arrow pull-right animated fadeInDown">
								<li>
									<a href="<?php
        
        echo Url::toRoute([
            '/user/view',
            'id' => Yii::$app->user->id
        ]);
        ?>">
										<i class="fa fa-user"></i>
										<span>Profile</span>
									</a>
								</li>
								<li>
									<a href="<?php
        
        echo Url::toRoute([
            '/user/changepassword',
            'id' => Yii::$app->user->id
        ]);
        ?>">
										<i class="fa fa-check"></i>
										<span>Change Password</span>
									</a>
								</li>
								<li>
									<a href="<?php
        
        echo Url::toRoute([
            '/user/update',
            'id' => Yii::$app->user->id
        ]);
        ?>">
										<i class="fa fa-lock"></i>
										<span>Update</span>
									</a>
								</li>
								<li>
									<a href="<?php
        
        echo Url::toRoute([
            '/user/logout'
        ]);
        ?>">
										<i class="fa fa-sign-out"></i>
										<span>Log Out</span>
									</a>
								</li>
								<li>
									<a href="http://192.168.10.33/task/report-bug/add?id=343">
										<i class="fa fa-sign-out"></i>
										<span>Report a Problem</span>
									</a>
								</li>
								
							</ul>
							<!--End User Dropdown Submenu-->
						</li>
					</ul>
				</div>
				<!--================================-->
				<!--End Navbar Dropdown-->
			</div>
			<!-- End Top Header -->
			<!--===================================================-->
		</header>