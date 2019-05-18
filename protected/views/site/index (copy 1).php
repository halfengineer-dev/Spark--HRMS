<?php

use app\modules\blog\models\Post;
use app\modules\feature\models\Feature;
use yii\helpers\Html;
use yii\helpers\StringHelper;

use yii\helpers\Url;
/* @var $this yii\web\View */
// $this->title = Yii::$app->name;
?>


<section id="promo" class="promo section">
	<div class="container intro">
		<h1 class="title">Talent Management System</h1>
		<p class="summary">A powerful tool to recruit best candidates and
			build great teams.</p>
		<div class="row">
			<div class="col-md-6">
				<ul class="list-unstyled carousel-list">
					<li><i class="fa fa-angle-right "></i><span> Artificial
							Intelligence based software </span></li>
					<li><i class="fa fa-angle-right "></i><span> Automatically download
							the attachments </span></li>
					<li><i class="fa fa-angle-right "></i><span> Automate recruitment
							workflow/process </span></li>
					<li><i class="fa fa-angle-right "></i><span> Interview schedule
							management </span></li>
					<li><i class="fa fa-angle-right"></i><span> In-built skill tests </span>
					</li>
					<li><i class="fa fa-angle-right"></i><span> Generate HR letters </span>
					</li>
					<li><i class="fa fa-angle-right"></i><span> Candidate performance
							history </span></li>
					<li><i class="fa fa-angle-right "></i><span> Digital (E-mail
							marketing) </span></li>
					<li><i class="fa fa-angle-right"></i><span> Store, track, segment
							and manage email contact lists </span></li>
					<li><i class="fa fa-angle-right"></i><span> Provide campaign-based
							reporting and analytics </span></li>
				</ul>
				<a class="btn btn-cta btn-cta-secondary"
					href="
            <?//=Url::to(['demo']);?>
            "> Learn More </a>
			</div>
			<div class="col-md-6 col-xs-12  hidden-xs hidden-sm">
				<iframe width="100%" height="400"
					src="https://www.youtube.com/embed/Vqd77JLjK1g?autoplay=1&rel=0;"
					frameborder="0"
					allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
					allowfullscreen></iframe>
			</div>
		</div>
	</div>
	<div class="bg-slider-wrapper">
		<div class="overlay"></div>
		<div id="bg-slider" class="flexslider bg-slider">
			<ul class="slides">
				<li class="slide slide-2"></li>
			</ul>
		</div>
	</div>
	<div class="clearfix"></div>
	<section id="why" class="why section">
		<div class="container">
			<h2 class="title text-center">All The Features That Work For You</h2>
      <?php
    
    $features = Feature::findActive()->orderBy('id desc')->limit(4);
    ?>
      <div class="row">
				<div class="benefits col-md-12 col-sm-12 col-xs-12">
					<div class="pd-1">
            
                        <?php
                        
                        foreach ($features->each() as $feature) {
                            ?>
         <?php
                            
                            $route = $feature->getUrl('view', [
                                'id' => $feature->id
                            ]);
                            ?>
            
            
               <div class="item  col-md-3">
							<a
								href="<?= $feature->getUrl() ?>">
								<div class="outer-main clearfix">
									<div class="icon text-center">
										<span class="pe-icon pe-7s-paperclip"></span>
									</div>
									<div class="content col-md-12 col-xs-12">
										<h3 class="title"><?php echo $feature->title;?></h3>
										<p class="desc"> 
                             <?=strip_tags(StringHelper::truncate($feature->description, 200, '...'))?>
                           </p>
									</div>
								</div>
							</a>
						</div>
            <?php }?>
               
             
               <div class="clearfix"></div>
						<a class="read-more greenbtn" href="<?=Url::to(['/feature']);?>">View
							more</a>
					</div>
				</div>
			</div>
		</div>
	</section>


	<div
		class="whychoose products--capability row white-text elements--no-v-margin elements--xl-v-padding elements--xl-h-padding"
		id="capability-predictive-analytics-and-platform-intelligence"
		style="background: url(<?= $this->theme->getUrl('img/s1.png');?>) no-repeat; -webkit-background-size: cover; background-size: cover;">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-sm-12 text-center">
					<h2>Why jiTalent</h2>
					<p>Choosing jiTalent as Your Talent Management Software.</p>
					<br>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-4">
					<div class="center-on-small-only text-center">
						<div class="icon_div">
							<img src="<?= $this->theme->getUrl('img/feature1.png');?>"
								style="width: 70px !important;">
						</div>
						<h3>Build great teams with our robust features</h3>
						<p>Power your talent management process and build strong teams
							with our product. With jiTalent, we let you enhance your employee
							experience, and boost up your employer brand.</p>
					</div>
				</div>

				<div class="col-sm-4">
					<div class="center-on-small-only text-center">
						<div class="icon_div">
							<img src="<?= $this->theme->getUrl('img/feature2.png');?>">
						</div>
						<h3>
							We are ready to assist you <br>24/7/365
						</h3>
						<p>We have a group of experts holding years of technical expertise
							in the hiring trends and techniques. As we offer 24/7/365
							assistance, you get technical support from jiTalent team at all
							times of the day.</p>
					</div>
				</div>

				<div class="col-sm-4">
					<div class="center-on-small-only text-center">
						<div class="icon_div">
							<img src="<?= $this->theme->getUrl('img/feature3.png');?>">
						</div>
						<h3>Rely on our secure &amp; trustworthy services</h3>
						<p>Enhance your recruitment experience as never before! jiTalent
							lets you enjoy all the robust features over a secure and reliable
							platform. We guarantee you the most genuine and trustworthy
							services at the most budget-friendly prices!</p>
					</div>
				</div>
			</div>
		</div>
	</div>




	<section class="why section bg-white">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<div class="jiWeb-section-title text-center" itemscope
						itemtype="http://schema.org/Product">
						<h4 itemprop="title" class="title-1">
							Our <span>Testimonials</span>
						</h4>
						<div class="jiWeb-title-bdr"></div>
					</div>
				</div>
				<div
					class="testimonials col-md-12 col-sm-12 col-xs-12 testimonials-wrapper owl-carousel">
					<div class="single-testimonial wow fadeIn animated item">
						<div class="quote-box">
							<i class="fa fa-quote-left"></i>
							<blockquote class="quote">After searching a lot of vendors, I
								found jiTalent as the best option which can tackle all-sized
								business requirements. I would definitely recommend jiTalent if
								you are searching for the best talent management software!!</blockquote>
						</div>
						<div class="bottom-content">
							<div class="testimonials-image">
								<img src="<?= $this->theme->getUrl('img/test2.jpg');?>">
							</div>
							<p class="details"></p>
							<div class="name">Steven Turner</div>
							<div class="title">Bristol, UK</div>
							<p></p>
						</div>
					</div>
					<div class="single-testimonial wow fadeIn animated item">
						<div class="quote-box">
							<i class="fa fa-quote-left"></i>
							<blockquote class="quote">jiTalent is the one-stop solution if
								you are having trouble with your hiring system. jiTalent
								transformed the way our team carried out hiring. Now hiring has
								become quick and easy for us! Keep it up jiTalent!</blockquote>
						</div>
						<div class="bottom-content">
							<div class="testimonials-image">
								<img src="<?= $this->theme->getUrl('img/test1.jpg');?>">
							</div>
							<p class="details"></p>
							<div class="name">Michelle Cheung</div>
							<div class="title">San Francisco, US</div>
							<p></p>
						</div>
					</div>

					<div class="single-testimonial wow fadeIn animated item">
						<div class="quote-box">
							<i class="fa fa-quote-left"></i>
							<blockquote class="quote">Right from the startup of my business,
								jiTalent has been the perfect vendor for hiring the right people
								in our company. If you are looking for a budget-friendly vendor,
								I would highly recommend you to go for jiTalent..</blockquote>
						</div>
						<div class="bottom-content">
							<div class="testimonials-image">
								<img src="<?= $this->theme->getUrl('img/test2.jpg');?>">
							</div>
							<p class="details"></p>
							<div class="name">Steven Turner</div>
							<div class="title">Bristol, UK</div>
							<p></p>
						</div>
					</div>
					<div class="single-testimonial wow fadeIn animated item">
						<div class="quote-box">
							<i class="fa fa-quote-left"></i>
							<blockquote class="quote">I feel recruitment became fun instead
								of tiring task as I got jiTalent implemented in my business. My
								hiring team is quite convinced and satisfied with all its
								services! Good Work jiTalent!</blockquote>
						</div>
						<div class="bottom-content">
							<div class="testimonials-image">
								<img src="<?= $this->theme->getUrl('img/test1.jpg');?>">
							</div>
							<p class="details"></p>
							<div class="name">Michelle Cheung</div>
							<div class="title">San Francisco, US</div>
							<p></p>
						</div>
					</div>

				</div>

			</div>
		</div>
	</section>

	<section class="blog-section bg">
<?php

$posts = Post::findActive()->orderBy('id desc')->limit(3);
?>
   <div class="">
			<div class="container">
				<div class="row">
					<div class="col-md-12 text-center">
						<div class="jiWeb-section-title text-center" itemscope=""
							itemtype="http://schema.org/Product">
							<h2 class="title text-center mg-30">Latest Updates</h2>
						</div>
					</div>
               <?php
            
            foreach ($posts->each() as $post) {
                ?>
         <?php
                
                $route = $post->getUrl('view', [
                    'id' => $post->id
                ]);
                ?>
            <div class=" col-md-4">
						<div class="single-blog">
							<div class="blog-img">
								<a href=""<?php echo $route;?>">
                     <?php
                
                echo Html::img($post->imageUrl, [
                    'class' => 'img-responsive',
                    'alt' => 'Image'
                ]);
                ?></a>
							</div>
							<h3>
								<a href="<?php echo $route;?>"><?php echo $post->title;?></a>
							</h3>
							<p><?=strip_tags(StringHelper::truncate($post->content, 300, '...'))?></p>
							<a class="read-more" href="<?php echo $route;?>">Read more</a>
						</div>
					</div>
          <?php }?>
         
         </div>
			</div>
		</div>
	</section>
