<?php
use yii\helpers\Url;
/* @var $this yii\web\View */
// $this->title = Yii::$app->name;
?>

<!-- ******PROMO****** -->
<section id="promo" class="promo section">
	<div class="container intro">
		<h1 class="title">project management panel</h1>
		<p class="summary">An Intuitive Project and Task Management System.</p>
		<ul class="list-unstyled carousel-list">

			<li class=""><i
				class="fa fa-angle-right animated fadeIn animation-delay-11"></i><span
				class="animated fadeInRightBig animation-delay-13">Get Information
					at a Glance </span></li>
			<li class=""><i
				class="fa fa-angle-right animated fadeIn animation-delay-11"></i><span
				class="animated fadeInRightBig animation-delay-13">Work in Sync </span></li>
			<li class=""><i
				class="fa fa-angle-right animated fadeIn animation-delay-11"></i><span
				class="animated fadeInRightBig animation-delay-13">Access Tasks
					Everywhere Messaging</span></li>

			<li class=""><i
				class="fa fa-angle-right animated fadeIn animation-delay-11"></i><span
				class="animated fadeInRightBig animation-delay-13">Simplify Planning
			</span></li>

			<li class=""><i
				class="fa fa-angle-right animated fadeIn animation-delay-11"></i><span
				class="animated fadeInRightBig animation-delay-13">Simple and Easy
					to Use </span></li>


		</ul>
		<a class="btn btn-success" href="<?=Url::to(['/features']);?>">Learn
			More</a>
	</div>
	<!--//intro-->

	<div class="bg-slider-wrapper">
		<div class="overlay"></div>
		<div id="bg-slider" class="flexslider bg-slider">
			<ul class="slides">
				<li class="slide slide-2"></li>
				<li class="slide slide-3"></li>
			</ul>
		</div>
	</div>
	<!--//bg-slider-wrapper-->
</section>
<!--//promo-->


<section class="video-wrapper text-center  bg-white section-padding"
	id="features">
	<div class="container">
		<iframe width="750" height="400"
			src="https://www.youtube.com/embed/tBh-Svt9Ll8?autoplay=1&rel=0"
			frameborder="0"
			allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
			allowfullscreen></iframe>
	</div>
</section>



<!-- ******WHY****** -->
<section id="why" class="why section section-padding">
	<div class="container">
		<div class="benefits col-md-12 col-sm-12 col-xs-12">
			<h2 class="title text-center">Have A Look On the Statistics!</h2>
			<p class="intro text-center">Track the performance of the employees
				regularly and improve the productivity of your work.</p>
			<ul id="featured-companies" class="row">
				<li class="col-sm-6 col-md-3"><a href="#">
						<div class="clearfix">
							<div class="col-md-12 col-xs-12 text-center">
								<span class="">120+</span>
							</div>
							<!--//icon-->
							<div class=" col-md-12 col-xs-12 text-center pad-lt-0">
								<h3 class="title">Projects Managed</h3>
							</div>
							<!--//content-->
						</div>
				</a></li>
				<li class="col-sm-6 col-md-3"><a href="#">
						<div class="clearfix">
							<div class="col-md-12  col-xs-12 text-center">
								<span class="">100+</span>
							</div>
							<!--//icon-->
							<div class="col-md-12 col-xs-12 text-center pad-lt-0">
								<h3 class="title">Registered Users</h3>
							</div>
							<!--//content-->
						</div>
				</a></li>
				<li class="col-sm-6 col-md-3"><a href="#">
						<div class="clearfix">
							<div class=" col-md-12  col-xs-12 text-center">
								<span class="">79000</span>
							</div>
							<!--//icon-->
							<div class=" col-md-12 col-xs-12 text-center pad-lt-0">
								<h3 class="title">Hours Completed</h3>
							</div>
							<!--//content-->
						</div>
				</a></li>
				<li class="col-sm-6 col-md-3"><a href="#">
						<div class="clearfix">
							<div class="col-md-12  col-xs-12 text-center">
								<span class="">870</span>
							</div>
							<!--//icon-->
							<div class="col-md-12 col-xs-12 text-center pad-lt-0">
								<h3 class="title">Total Messages</h3>
							</div>
							<!--//content-->
						</div>
				</a></li>
			</ul>

				<?php
    /*
     * ?><div class="item clearfix">
     * <div class="icon col-md-3 col-xs-12 text-center">
     * <span class="pe-icon pe-7s-display2"></span>
     * </div>
     * <!--//icon-->
     * <div class="content col-md-9 col-xs-12">
     * <?php //echo PageWidget::widget(['title'=>'Project Management'])?>
     * </div>
     * <!--//content-->
     * </div>
     * <!--//item-->
     * <div class="item clearfix">
     * <div class="icon col-md-3 col-xs-12 text-center">
     * <span class="pe-icon pe-7s-graph2"></span>
     * </div>
     * <!--//icon-->
     * <div class="content col-md-9 col-xs-12">
     * <?php echo PageWidget::widget(['title'=>'Milestones and invoices'])?>
     * <h3 class="title">Milestones and invoices</h3>
     * <p class="desc">Flexible and customizable issue tracking with
     * user-defined workflows.</p>
     * </div>
     * <!--//content-->
     * </div>
     * <!--//item-->
     * <div class="item clearfix">
     * <div class="icon col-md-3 col-xs-12 text-center">
     * <span class="pe-icon pe-7s-clock"></span>
     * </div>
     * <!--//icon-->
     * <div class="content col-md-9 col-xs-12">
     * <?php echo PageWidget::widget(['title'=>'Task and Time Tracking'])?>
     * <h3 class="title">Task and Time Tracking</h3>
     * <p class="desc">It Allows users to record time spent on tasks.It
     * is Used for professionals who bill their customers on hourly
     * basis.</p>
     * </div>
     * <!--//content-->
     * </div>
     * <!--//item-->
     * <div class="item clearfix">
     * <div class="icon col-md-3 col-xs-12 text-center">
     * <span class="pe-icon pe-7s-global"></span>
     * </div>
     * <!--//icon-->
     * <div class="content col-md-9 col-xs-12">
     * <?php echo PageWidget::widget(['title'=>'Internal Messaging'])?>
     * <h3 class="title">Internal Messaging</h3>
     * <p class="desc">It Allows users to communicate from the system.It
     * is also Beneficial for online communication while working.</p>
     * </div>
     * <!--//content-->
     * </div>
     * <!--//item-->
     *
     * <div class="clearfix"></div>
     * <div class="text-center">
     * <a class="btn btn-cta btn-cta-secondary"
     * href="<?=Url::to(['features']);?>">See all features</a>
     * </div>
     */
    ?>
			</div>
	</div>

</section>
<section id="why" class="why section bg-white section-padding">
	<div class="container">
		<h2 class="title text-center">Know What People Think About Us?</h2>
		<p class="intro text-center">With the continuous support from our
			loyal customers, we are able to improve the quality of our services.</p>

		<div class="row">
			<div class="testimonials col-md-12 col-sm-12  col-xs-12 ">
				<div class="col-md-4 col-sm-4 col-xs-12">
					<div class="item">
						<div class="quote-box">
							<blockquote class="quote">This project management tool is very
								powerful, yet very easy to use, adoption is very quick, and the
								interface is very modern and intuitive. All features and
								customization capabilities any team would need in a project,
								task, and collaboration management tool without the high cost or
								lengthy implementation process.</blockquote>
							<!--//quote-->
							<p class="details">
								<span class="name">ELIJAH </span> <span class="title">Abingdon-on-Thames,
									UK</span>
							</p>
							<i class="fa fa-quote-right"></i>
						</div>
						<!--//quote-box-->
						<!-- <div class="people text-center">
						<img class="img-rounded user-pic"
							src="<?= $this->theme->getUrl('assets/images/people/people-1.png');?>"
							alt="">
					</div> -->
						<!--//people-->
					</div>
				</div>
				<!--//item-->
				<div class="col-md-4 col-sm-4 col-xs-12">
					<div class="item">
						<div class="quote-box">
							<blockquote class="quote">The platform makes it easy to schedule
								and track the progress of any size of project from the
								multi-step, long-term and complex projects with multiple
								stakeholders to the small, one-step tasks.</blockquote>
							<!--//quote-->
							<p class="details">
								<span class="name">HENRY </span> <span class="title">Berwick-upon-Tweed,
									US</span>
							</p>
							<i class="fa fa-quote-right"></i>
						</div>
						<!--//quote-box-->
						<!-- <div class="people text-center">
						<img class="img-rounded user-pic"
							src="<?= $this->theme->getUrl('assets/images/people/people-2.png');?>"
							alt="">
					</div> -->
						<!--//people-->
					</div>
				</div>
				<div class="col-md-4 col-sm-4 col-xs-12">
					<div class="item">
						<div class="quote-box">
							<blockquote class="quote">It is very customizable and easy to use
								at the same time. All features of a great project management
								tool, but the interface is so well-designed, that if you do not
								need something - it does not clutter your workspace, unlike many
								other systems that try to look 'sophisticated'.</blockquote>
							<!--//quote-->
							<p class="details">
								<span class="name">NATHAN </span> <span class="title">Chapel-en-le-Frith
									, US</span>
							</p>
							<i class="fa fa-quote-right"></i>
						</div>
						<!--//quote-box-->
						<!-- <div class="people text-center">
						<img class="img-rounded user-pic"
							src="<?= $this->theme->getUrl('assets/images/people/people-2.png');?>"
							alt="">
					</div> -->
						<!--//people-->
					</div>
				</div>
				<!--//item-->

			</div>
		</div>
	</div>
	<!--//row-->

	<!--//container-->
</section>
<!--//why-->
