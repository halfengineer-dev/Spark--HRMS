<?php
/* @var $this yii\web\View */
use app\modules\contact\widgets\ContactWidget;

// $this->title = "Contact Us ";

?>

<section id="contact-main" class="contact-main">
	<div class="container-fluid text-center">
		<h2 class="h1 bottomline-center">
			<strong>Get in </strong>
			<span class="font-light">touch</span>
		</h2>
		<p class="intro">We have a great customer support team who would love
		to hear from you.</p>
	</div>
</section>

<section class="contact-main-form">
	<div class="container-fluid">
		<div class="card-group contact-group d-lg-flex d-block">
			<div class="card">
				<div class="single-contact-option text-center">
					<h4>Email:</h4>
					<p>info@jiwebtech.com</p>
				</div>
			</div>
			<div class="card">
				<div class="single-contact-option text-center">
					<h4>Find Us at:</h4>
					<span>jiWeb Technologies Pvt. Ltd. C-127, 2nd Floor, Phase 8,
					Industrial Area, Sector 72 Mohali, Punjab</span>
				</div>
			</div>
			<div class="card">
				<div class="single-contact-option text-center">
					<h4 class="heading-title">Contact number:</h4>
					<p>
						Phone :+91 956 922 7788
					</p>
				</div>
			</div>
		</div>
		<div class="row">
			
			<div class="col-md-12">
				<div class="contact-form-bg">

					<div class="contact-form card">
						<div class="card-body">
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
		</div>
	</div>
</section>