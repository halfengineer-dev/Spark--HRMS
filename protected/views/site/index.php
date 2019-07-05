<?php
use app\assets\AppAsset;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\blog\models\Post;
use app\components\gdpr\Gdpr;

/* @var $this \yii\web\View */
/* @var $content string */

AppAsset::register($this);
?>
<div id="front-1-banner" class="vd_banner clearfix slide-waypoint"
	data-waypoint="home">
	<div id="layerslider" style="width: 100%; height: 500px;">



		<!-- -second layer -->

		<div class="ls-slide" data-ls="transition2d:8; slidedelay:9000;">
			<img src="<?php echo $this->theme->getUrl ('img/banner/fw-1.jpg' )?>"
				class="ls-bg" alt="Slide background" /> <img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-center-macbook.png' )?>"
				class="ls-l" style="top: 165px; left: 670px;"
				data-ls="delayin: 5600;easingin:easeOutQuart; offsetyin:-50; offsetxin:0; durationin:2000;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-center-desktop.png' )?>"
				class="ls-l" style="top: 40px; left: 425px;"
				data-ls="delayin: 200;easingin:easeOutQuart; offsetyin:-200; offsetxin:0; durationin:2000;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-right-desktop.png' )?>"
				class="ls-l" style="top: 40px; left: 800px;"
				data-ls="delayin: 800;easingin:easeOutQuart; offsetyin:-0; offsetxin:0; rotateyin:-90; durationin:2000; showuntil:1200; offsetyout:210; offsetxout:360; durationout:620; easingout:linear; scaleyout:1.5; scalexout:1.5;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-left-desktop.png' )?>"
				class="ls-l" style="top: 40px; left: 50px;"
				data-ls="delayin: 800; easingin:easeOutQuart; offsetyin:-0; offsetxin:0; rotateyin:90; durationin:2000; showuntil:1200; offsetyout:210; offsetxout:-400; durationout:600; easingout:linear; scaleyout:1.5; scalexout:1.5;" />

			<p class="ls-l font-semibold"
				style="top: 420px; left: 540px; font-weight: 300; font-size: 18px; color: #666; white-space: nowrap;"
				data-ls="offsetxin:0; durationin:1500; offsetyin: 120; delayin:2800; offsetxout:400;durationout:100;skewxout:60; showuntil:1000;">
				ProMIS.ONE</p>
			<p class="ls-l font-semibold"
				style="top: 420px; left: 540px; font-weight: 300; font-size: 18px; color: #666; white-space: nowrap;"
				data-ls="offsetxin:0; durationin:1500; offsetyin: 120; delayin:2800; offsetxout:400;durationout:100;skewxout:60; showuntil:1000;">
				ProMIS.ONE</p>
			<p class="ls-l"
				style="top: 420px; left: 420px; font-weight: 300; height: 40px; padding-right: 10px; padding-left: 10px; font-size: 30px; line-height: 37px; color: #ffffff; background: #1FAE66; border-radius: 3px; white-space: nowrap;"
				data-ls="offsetxin:0;durationin:2000;delayin:5800;easingin:easeOutElastic;rotatexin:-90;transformoriginin:50% top 0;offsetxout:-200;durationout:1000;">
				Project Management Information System.</p>
			<p class="ls-l"
				style="top: 420px; left: 705px; font-weight: 300; height: 40px; padding-right: 10px; padding-left: 10px; font-size: 30px; line-height: 37px; white-space: nowrap;"
				data-ls="offsetxin:100;durationin:2000;delayin:5800;easingin:easeOutElastic;offsetxout:-200;durationout:1000;">
			</p>
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-right-desktop-big.png' )?>"
				class="ls-l" style="top: 150px; left: 1100px;"
				data-ls="delayin: 4000;easingin:easeOutQuart; offsetyin:-220; offsetxin:-450;  durationin:2000; scalexin:.5; scaleyin:.5;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-left-desktop-big.png' )?>"
				class="ls-l" style="top: 150px; left: -500px;"
				data-ls="delayin: 4000;easingin:easeOutQuart; offsetyin:-220; offsetxin:450;  durationin:2000; scalexin:.5; scaleyin:.5;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-center-tab.png' )?>"
				class="ls-l" style="top: 185px; left: 345px;"
				data-ls="delayin: 5800;easingin:easeOutQuart; offsetyin:-50; offsetxin:0; durationin:2000;" />
			<img
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-2-logo-center-phone.png' )?>"
				class="ls-l" style="top: 262px; left: 460px;"
				data-ls="delayin: 6000;easingin:easeOutQuart; offsetyin:-50; offsetxin:0; durationin:2000;" />
			<img class="ls-l ls-linkto-1"
				style="top: 40px; left: 600px; white-space: nowrap;"
				data-ls="offsetxin:-50;delayin:6500;offsetxout:-50;"
				src="<?php echo $this->theme->getUrl ('img/banner/left.png' )?>"><img
				class="ls-l ls-linkto-3"
				style="top: 40px; left: 650px; white-space: nowrap;"
				data-ls="offsetxin:50;delayin:6500;offsetxout:50;"
				src="<?php echo $this->theme->getUrl ('img/banner/right.png' )?>">

		</div>



		<!-- -second layer -->


		<!-- -third layer -->


		<div class="ls-slide" data-ls="transition2d:8; slidedelay:9000;">
			<img src="<?php echo $this->theme->getUrl ('img/banner/fw-1.jpg' )?>"
				class="ls-bg" alt="Slide background" /> <img class="ls-l"
				style="top: 50px; left: 500px; white-space: nowrap;"
				data-ls="offsetxin:0; offsetyin: 100; durationin:1500; delayin:800; offsetxout:-300;parallaxlevel:-10;"
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-3-desktop-1.png' )?>">
			<img class="ls-l"
				style="top: 130px; left: 600px; white-space: nowrap;"
				data-ls="offsetxin:0; offsetyin: 100; durationin:1500; delayin:1300; offsetxout:-300;parallaxlevel:1;"
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-3-desktop-2.png' )?>">
			<img class="ls-l"
				style="top: 220px; left: 700px; white-space: nowrap;"
				data-ls="offsetxin:0; offsetyin: 100; durationin:1500; delayin:1800; offsetxout:-300;parallaxlevel:10;"
				src="<?php echo $this->theme->getUrl ('img/banner/banner-front-2-page-3-desktop-3.png' )?>">

			<p class="ls-l vd_red"
				style="top: 100px; left: 80px; font-weight: 300; height: 40px; padding-right: 10px; padding-left: 10px; font-size: 26px; line-height: 28px; white-space: nowrap;"
				data-ls="offsetxin:50;durationin:1000;delayin:200;easingin:easeOutCubic;offsetxout:-200;durationout:1000;">
				<strong class="font-semibold">Powerful Functionality </strong>
			</p>


			<p class="ls-l"
				style="top: 150px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:2500;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>
			<p class="ls-l"
				style="top: 150px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:2500;easingin:easeOutCubic;offsetxout:-400;">
				Project and Dashboard</p>
			<p class="ls-l"
				style="top: 180px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:3000;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>
			<p class="ls-l"
				style="top: 180px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:3000;easingin:easeOutCubic;offsetxout:-400;">
				Wiki Documents</p>
			<p class="ls-l"
				style="top: 210px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:3500;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>
			<p class="ls-l"
				style="top: 210px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:3500;easingin:easeOutCubic;offsetxout:-400;">
				Test Management System</p>
			<p class="ls-l"
				style="top: 240px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:4000;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>
			<p class="ls-l"
				style="top: 240px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:4500;easingin:easeOutCubic;offsetxout:-400;">
				Status Report</p>

			<p class="ls-l"
				style="top: 270px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:5000;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>

			<p class="ls-l"
				style="top: 270px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:5500;easingin:easeOutCubic;offsetxout:-400;">
				Employee Panel</p>



			<p class="ls-l"
				style="top: 300px; left: 90px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:-20;durationin:1500;delayin:6000;easingin:easeOutCubic;offsetxout:-400;">
				<i class="fa fa-check vd_green"></i>
			</p>

			<p class="ls-l"
				style="top: 300px; left: 120px; font-size: 18px; white-space: nowrap;"
				data-ls="offsetxin:20;durationin:1500;delayin:6500;easingin:easeOutCubic;offsetxout:-400;">
				and many more..</p>




			<img class="ls-l ls-linkto-2"
				style="top: 410px; left: 100px; white-space: nowrap;"
				data-ls="offsetxin:-50;delayin:5200;offsetxout:-50;"
				src="<?php echo $this->theme->getUrl ('img/banner/left.png')?>"><img
				class="ls-l ls-linkto-1"
				style="top: 410px; left: 150px; white-space: nowrap;"
				data-ls="offsetxin:50;delayin:5200;offsetxout:50;"
				src="<?php echo $this->theme->getUrl ('img/banner/right.png' )?>">
		</div>

		<!-- -third layer -->


		<!-- -first layer -->

		<!-- -first layer -->






	</div>
</div>





<div data-waypoint="services"
	class="vd_section clearfix slide-waypoint pt-0" id="front-1-services">
	<div class="vd_banner vd_bg-red clearfix pd-10 banner-bottom">
		<div class="container">
			<div class="vd_content clearfix">
				<div class="row">
					<div class="col-lg-12 col-md-12 mgbt-sm-12 mgbt-md-0">
						<div class="font-semibold font-md vd_white text-center">
							<h3>
								<strong> ProMIS.ONE is a powerful Project Management Information
									System. </strong>
							</h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<br><br>
	<div class="container">
		<div class="vd_content clearfix">
			<div class="row mgtp-20">
				<div class="col-md-4 mgbt-sm-20">
					<div
						class="single-service-area mb-80 text-center feature-1 animated fadeInRightBig">
						<!-- Service Icon -->
						<div class="service-icon">
							<img src="<?php echo $this->theme->getUrl ('img/icon1.png')?>">
						</div>
						<h5
							class="font-semibold mgbt-xs-15 content-font green-text font-size-24">Manage
							Tasks</h5>
						<p class="font-size-14">
							Manage your tasks like a pro with ProMIS.ONE and try exciting
							functionalities where you can add tasks, publish posts, share
							files, arrange meetings, and get a quick glance at your recent
							activities. Our <strong>online project management software</strong>
							runs smoothly both on Windows as well as Mac computers with no
							complexities. Get ready to start your projects quickly with our
							software and uplift your customer's experience. Plan, Manage
							Tasks, Collaborate, Manage teams, Track time and Reporting with
							ProMIS.ONE.
						</p>

					</div>
				</div>
				<div class="col-md-4 mgbt-sm-20">
					<div
						class="single-service-area mb-80 text-center feature-1 animated fadeInRightBig">
						<!-- Service Icon -->
						<div class="service-icon">
							<img src="<?php echo $this->theme->getUrl ('img/icon2.png')?>">
						</div>
						<h2
							class="font-semibold mgbt-xs-15 content-font green-text font-size-24">Project
							Planning</h2>
						<p class="font-size-14">Users can quickly add/import task list in
							ProMIS.ONE and create their own project plan. We have a wide set
							of project plan templates which can get you started. ProMIS.ONE
							allows the manager to create an unlimited number of projects,
							check project progress and even track the time spent on a
							particular task in real time. Users can even set due dates of the
							projects and meet the deadlines perfectly. Our tool helps the
							managers to inspect and evaluate the employee performance and
							keep a real-time track of their progress.</p>

					</div>
				</div>
				<div class="col-md-4 mgbt-sm-20">
					<div
						class="single-service-area mb-80 text-center feature-1 animated fadeInRightBig">
						<!-- Service Icon -->
						<div class="service-icon">
							<img src="<?php echo $this->theme->getUrl ('img/icon3.png')?>">
						</div>
						<h2
							class="font-semibold mgbt-xs-15 content-font green-text font-size-24">Collaborative
							Tools</h2>
						<p class="font-size-14">
							Once your projects are underway, it's our responsibility to keep
							you connected and updated. Our seamless <strong>Online Project</strong>
							Management system offers a wide set of collaboration tools which
							help in connecting the project teams and carry out a healthy
							communication. Users can share multiple documents with the team
							members and increase efficiency and productivity. Additionally,
							users can even track the past history and get a quick glance at
							all the previous tasks and projects.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>



<div id="front-1-features"
	class="vd_section vd_banner clearfix slide-waypoint istsection vd_bg-white"
	data-waypoint="features">
	<div class="container">
		<div class="vd_content clearfix">
			<div class="row">
				<div class="col-md-5 mgbt-xs-20">
					<h2 class="h1 font-size-44 bottomline">
						<strong>Why</strong> <span class="font-light">Us?</span>
					</h2>
									<p class="font-size-14">We deliver services and features that are
						easy to integrate and exclusively designed for all business
						segments, from startups to well-established businesses. ProMIS.ONE
						is an effective tool that streamlines all the tasks and projects
						at a single platform. This tool helps in managing all the tasks
						within your organization and offers an effective way for the
						managers and employees to work efficiently. We provide the
						flexible project management web application, multiple projects
						support, flexible role-based access control and flexible issue
						tracking system.</p>
					<br />
					<p>
						<a class="btn vd_btn vd_btn-bevel vd_bg-green btn-lg"
							href="https://promis.one/user/login"> Get Started Now </a> <br />
					</p>
				</div>
				<div class="col-md-6 col-md-offset-1">

					<div class="text-center shadowbox">
						<iframe width="100%" height="280"
							src="https://www.youtube.com/embed/mnqcVy3S1a4" frameborder="0"
							allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen></iframe>
					</div>
				</div>
			</div>
			<br /> <br />
			<hr />
			<br /> <br />
			<div class="row">
				<div class="col-md-6 mgbt-xs-20">
					<div class="text-center">
						<img
							src="<?php echo $this->theme->getUrl ('img/banner/responsive-device.png' )?>"
							class="fix-width" />
					</div>
				</div>
				<div class="col-md-6">
					<h2 class="h1 font-size-44 bottomline">
						<strong>ProMIS.ONE</strong> <span class="font-light"> is a simple
							and beautiful all-in-one solution</span>
					</h2>
					<br>
					<p class="font-size-14">ProMIS.ONE is a world-class software
						catering to global clients across the world. We combine powerful
						project planning and scheduling features with our influential
						collaboration teams. Our tool helps users to plan small as well as
						large complex projects and manage them in an interactive way. Our
						software is easy to onboard and offers a user-friendly panel for
						easy flow of information amongst the team. ProMIS.ONE takes
						project management and planning to the next level and assists
						businesses to reach their organizational goals in real time.</p>

				</div>
			</div>
			<br /> <br />
			<hr />

		</div>
	</div>
</div>
<section
	class=" vd_banner clearfix slide-waypoint vd_bg-white secondsection">
	<div class="container">
		<div class="col-md-12 text-center mgbt-xs-20">
			<div
				class="btn vd_btn vd_bg-white vd_round-btn  vd_bd-green vd_green btn-lg  mgbt-xs-15">
				<i class="fa  fa-camera fa-fw"></i>
			</div>
			<h2 class="font-semibold font-size-24">ProMIS.ONE Screen Shot</h2>
			<br>
		</div>
	</div>

	<div class="container">
		<div id="image-gallery">
			<div class="row">
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-1" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>"
							alt="" />
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-2" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>"
							alt="" />
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-3" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>"
							alt="" />
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-4" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>"
							alt="" />
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-5" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>"
							alt="" />
						</a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-6" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>"
							alt="" /></a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-7" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>"
							alt="" /></a>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 image">
					<div class="img-wrapper">
						<a href="#gallery-8" class="btn-gallery"> <img
							src="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>"
							alt="" /></a>
					</div>
				</div>
			</div>
			<!-- End row -->
			<div id="gallery-1" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a>
			</div>

			<div id="gallery-2" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a>
			</div>

			<div id="gallery-3" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a>
			</div>

			<div id="gallery-4" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a>
			</div>

			<div id="gallery-5" class="hidden">

				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a>
			</div>
			<div id="gallery-6" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a>
			</div>
			<div id="gallery-7" class="hidden">

				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a>
			</div>
			<div id="gallery-8" class="hidden">
				<a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-08.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-01.jpg' )?>">Image
					1</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-02.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-03.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-04.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-05.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-06.jpg' )?>">Image
					2</a> <a
					href="<?php echo $this->theme->getUrl ('img/screenshot/vendroid-07.jpg' )?>">Image
					2</a>
			</div>
		</div>
		<!-- End image gallery -->
	</div>
	<!-- End container -->
</section>

