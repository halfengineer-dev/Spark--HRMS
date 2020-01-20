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

<div class="slider-container">
  <div class="slider-control left inactive"></div>
  <div class="slider-control right"></div>
  <ul class="slider-pagi"></ul>
  <div class="slider">
    <div class="slide slide-0 active">
      <div class="slide__bg"></div>
      <div class="slide__content">
        <svg class="slide__overlay" viewBox="0 0 720 405" preserveAspectRatio="xMaxYMax slice">
          <path class="slide__overlay-path" d="M0,0 150,0 500,405 0,405" />
        </svg>
        <div class="slide__text">
          <h2 class="slide__text-heading">Powerful Functionality</h2>
        	<ul class="slide_ul">
        		<li><i class="fa fa-check"></i>Project and Dashboard</li>
        		<li><i class="fa fa-check"></i>Wiki Documents</li>
        		<li><i class="fa fa-check"></i>Task Management System</li>
        		<li><i class="fa fa-check"></i>Status Report</li>
        	</ul>
         
        </div>
        <div class="slider-image">
       	 	<img src="<?php echo $this->theme->getUrl ('img/slide-vector-1.png')?>" class="slider-img" alt="slider1">
    	</div>
      </div>
    </div>
	<div class="slide slide-1">
      <div class="slide__bg"></div>
      <div class="slide__content">
        <svg class="slide__overlay" viewBox="0 0 720 405" preserveAspectRatio="xMaxYMax slice">
          <path class="slide__overlay-path" d="M0,0 150,0 500,405 0,405" />
        </svg>
        <div class="slide__text">
         <h2 class="slide__text-heading">Tool Highlights</h2>
        	<ul class="slide_ul">
        		<li><i class="fa fa-check"></i>Project Management</li>
        		<li><i class="fa fa-check"></i>HR Management</li>
        		<li><i class="fa fa-check"></i>Employee Management</li>
        		<li><i class="fa fa-check"></i>IT Management</li>
        	</ul>
          
        </div>
         <div class="slider-image">
        	<img src="<?php echo $this->theme->getUrl ('img/slide-vector-2.png')?>" class="slider-img" alt="slider2">
    </div>
      </div>
    </div>
 
   
  </div>
</div>




<div data-waypoint="services" class="inner-section clearfix slide-waypoint pt-0" id="front-1-services">
	<div class="background-banner bg-red clearfix pd-10 banner-bottom">
		<div class="container-fluid">
			<div class="content clearfix">
				<div class="row">
					<div class="col-lg-12 col-md-12 mgbt-sm-12 mgbt-md-0">
						<div class="font-semibold font-md color-white text-center">
							<h1>
								ProMIS.ONE is a Complete ERP Solution
							</h1>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<br>
	<br>
	<div class="container-fluid">
		<div class="content clearfix">
			<div class="row mgtp-20">
				<div class="col-md-4 mgbt-sm-20">
					<div class="single-service-area mb-80 text-center feature-1 animated fadeInRightBig">
						<!-- Service Icon -->
						<div class="service-icon">
							<img src="<?php echo $this->theme->getUrl ('img/icon1.png')?>">
						</div>
						<h5
							class="font-semibold mgbt-xs-15 content-font green-text font-size-24">Manage
							Tasks</h5>
						<p class="font-size-14">Manage your tasks like a pro with ProMIS.ONE and try 
						exciting functionalities where you can add tasks, publish posts, share files, 
						arrange meetings, and get a quick glance at your recent activities. Our online 
						ERP software solution runs smoothly both on Windows as well as Mac computers 
						with no complexities. Get ready to start your projects quickly with our 
						software and uplift your customer's experience. Plan, Manage Tasks, Collaborate, 
						Manage teams, Track time and Reporting with ProMIS.ONE.</p>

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
						<p class="font-size-14">Users can quickly add/import task list in ProMIS.ONE and
					    create their own project plan. We have a wide set of project plan templates which
					    can get you started. ProMIS.ONE allows the manager to create an unlimited number 
					    of projects, check project progress and even track the time spent on a 
					    particular task in real-time. Users can even set due dates of the projects and 
					    meet the deadlines perfectly. Our tool helps the managers to inspect and 
					    evaluate the employee performance and keep a real-time track of their progress.</p>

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
						<p class="font-size-14">Once your projects are underway, it's our responsibility 
						to keep you connected and updated. Our seamless ERP solution offers a wide set 
						of collaboration tools which help in connecting the project teams and carry out 
						a healthy communication. Users can share multiple documents with the team members
						and increase efficiency and productivity. Additionally, users can even track the
						past history and get a quick glance at all the previous tasks and projects.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>



<div id="front-1-features" 	class="inner-section background-banner clearfix slide-waypoint istsection bg-white"
	data-waypoint="features">
	<div class="container-fluid">
		<div class="content clearfix">
			<div class="row">
				<div class="col-md-5 mgbt-xs-20">
					<h2 class="h1 font-size-44 bottomline">
						<strong>Why Us?</strong>
					</h2>
					<p class="font-size-14">We deliver services and features that are easy to integrate 
					and exclusively designed for all business segments, from startups to well-established
					businesses. ProMIS.ONE is an effective tool that streamlines all the tasks and 
					projects at a single platform. This tool helps in managing all the tasks within your
					organization and offers an effective way for the managers and employees to work 
					efficiently. We provide the flexible project management web application, multiple 
					projects support, flexible role-based access control and flexible issue tracking 
					system.</p>
					<br />
					<p>
						<a class="btn btn-theme btn-theme-bevel bg-green btn-lg"
							href="https://promis.one/user/login"> Get Started Now </a> <br />
					</p>
				</div>
				<div class="col-md-6 offset-md-1">

					<div class="text-center shadowbox">
						<iframe width="100%" height="280"
							src="https://www.youtube.com/embed/mnqcVy3S1a4" frameborder="0"
							allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen></iframe>
					</div>
				</div>
			</div>
			
			</div>
	</div>
</div>
<section class="inner-section">
	<div class="container-fluid">
		<div class="row">
				<div class="col-md-6 mgbt-xs-20">
					<div class="text-center">
						<img class="img-fluid" src="<?php echo $this->theme->getUrl ('img/banner/responsive-device.png' )?>"class="fix-width" />
					</div>
				</div>
				<div class="col-md-6">
					<h2 class="h1  bottomline">
						<strong>ProMIS.ONE </strong><span class="font-light"> is a simple
						and innovative all-in-one </span><strong>Online ERP Software Solution</strong>
					</h2>
					<br>
					<p class="font-size-14">ProMIS.ONE is a world-class software catering to global 
					clients across the world. We combine powerful project planning and scheduling
					features with our influential collaboration teams. Our tool helps users to plan 
					small as well as large complex projects and manage them in an interactive way. 
					Our software is easy to onboard and offers a user-friendly card for easy flow 
					of information amongst the team. ProMIS.ONE takes project management and planning 
					to the next level and assists businesses to reach their organizational goals in 
					real-time.</p>

				</div>
			</div>
	</div>
</section>




