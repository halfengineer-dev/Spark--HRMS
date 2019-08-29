<?php
/* @var $this yii\web\View */
use app\modules\contact\widgets\ContactWidget;

// $this->title = "Contact Us ";

?>
<br>
<br>
<section id="contact-main" class="contact-main section">
	<div class="container text-center">
		<h2 class="h1 font-size-44 bottomline-center">
			<strong>Get in </strong>
			<span class="font-light">touch</span>
		</h2>
		<p class="intro">We have a great customer support team who would love
			to hear from you.</p>
	</div>
</section>

<section class="container contact-form-section clearfix">
	<div class="col-md-12">
		<div class="contact-main section padding-0">
			<div class="row">
				<div class="col-sm-4">
					<div class="single-contact-option text-center">
						<!-- <i class="fa fa-envelope"></i> -->
						<span class="pe-icon pe-7s-mail-open-file"></span>
						<h4>Email:</h4>
						<p>info@jiwebtech.com</p>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="single-contact-option text-center">
						<span class="pe-icon pe-7s-map-2"></span>
						<h4>Find Us at:</h4>
						<span>jiWeb Technologies Pvt. Ltd. C-127, 2nd Floor, Phase 8,
							Industrial Area, Sector 72 Mohali, Punjab</span>
					</div>
				</div>
				<div class="col-sm-4">
					<div class="single-contact-option text-center">
						<!-- <i class="fa fa-envelope"></i> -->
						<span class="pe-icon pe-7s-mail-open-file"></span>

						<h4 class="heading-title">Contact number:</h4>
						<p>
							Phone :+91 956 922 7788
						</p>
					</div>
				</div>
				<!--//item-->
			</div>
			<!--//row-->
		</div>
		<br>
      <?php $this->endBody()?>
   </div>
	<div class="col-md-12">
		<div class="contact-form-bg">


			<div class="contact-form panel">
				<div class="panel-body">
					<div class="form-outer padd-lt">
						<br>
						<h3 class="title text-center">Contact Form</h3>
						<br>
					</div>
      <?php echo ContactWidget::widget();?>
				</div>
			</div>


		</div>
	</div>
</section>