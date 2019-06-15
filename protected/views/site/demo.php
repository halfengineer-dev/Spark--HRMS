<?php

/* @var $this yii\web\View */

/*
 * $this->title = 'About';
 * $this->params ['breadcrumbs'] [] = $this->title;
 */
?>


<div class="vd_section vd_banner  clearfix slide-waypoint">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h2 class="h1 font-size-44 bottomline">
					<strong>Demonstration</strong>
				</h2>
			</div>
			<!-- col-md-12 -->
		</div>
		<!-- row -->
		<div class="row">
			<div class="col-md-6 col-sm-6">
				<div class="panel">
					<div class="vd_bg-white">
						<div class="login-info animated fadeInLeftBig">
							<div class="login-screen">
								<img
									src="<?php echo $this->theme->getUrl('img/front-screen-shot.png')?>">
								<div class="overlay">
									<div class="text">
										<h4 class="font-size-18 feature-text">Front End</h4>
										<p class=" font-size-14">First, visit our live demonstration
											site to get a feel for how invoice works.</p>
										<a class="btn vd_btn vd_bg-red btn-demo" href="#"> View Demo</a>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>

			<div class="col-md-6 col-sm-6">
				<div class="login-info animated fadeInRightBig">
					<div class="login-screen">
						<img
							src="<?php echo $this->theme->getUrl('img/admin-sreen-shot.png')?>">
						<div class="overlay">
							<div class="text">
								<h4 class="font-size-18 feature-text">Admin Login</h4>
								<p class="font-size-14">Now, log on to the administration
									section to see how the back-end works. The administration is
									restricted so no changes can be made unless the user has the
									correct privileges.</p>

								<a class="btn vd_btn vd_bg-red btn-demo" href="#"> View Demo</a>
								<br><br>
								<div claass="row">
									<div class="col-sm-6 text-left">
										<h5>
											<b> User Name: </b> admin
										</h5>
									</div>
									<div class="col-sm-6 text-right">
										<h5>
											<b> Password:</b> admin
										</h5>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
