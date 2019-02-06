<?php

/* @var $this yii\web\View */
use app\components\TActiveForm;

// $this->title = "Contact Us ";

?>
<section id="contact-main" class="contact-main section">
	<div class="container text-center">
		<h1 class="title">Get in touch</h1>
		<p class="intro">We have a great customer support team who would love
			to hear from you.</p>


	</div>
	<!--//container-->
</section>

<!--//contact-->
<section class="container contact-form-section clearfix">
	<div class="col-md-12">
		

				<div class="contact-main section padding-0">
				<div class="row">


			<div class="col-sm-4">
					<div class="item">
						<div class="item-inner">
							<div class="icon">
								<!-- <i class="fa fa-envelope"></i> -->
								<span class="pe-icon pe-7s-mail-open-file"></span>
							</div>
							<div class="details">
								<h4>Email:</h4>
								<p>info@jiPanel.com</p>

							</div>
							<!--details-->
						</div>
						<!--//item-inner-->
					</div>
					</div>
					
					<!--//item-->

					<!--//item-->
					


			<div class="col-sm-4">
					<div class="item last">
						<div class="item-inner">
							<div class="icon">
								<!-- <i class="fa fa-map-marker"></i> -->
								<span class="pe-icon pe-7s-map-2"></span>
							</div>
							<div class="details">
								<h4>Find us at:</h4>
								<p class="address">
								jiWeb Technologies Pvt. Ltd. C-127, 4th floor,Phase 8, Industrial Area, Sector 72 
								Mohali,Punjab
								</p>
							</div>
							<!--details-->
						</div>
						<!--//item-inner-->
					</div>
					</div>
					


			<div class="col-sm-4">
					<div class="item">
						<div class="item-inner">
							<div class="icon">
								<!-- <i class="fa fa-envelope"></i> -->
								<span class="pe-icon pe-7s-mail-open-file"></span>
							</div>
							<div class="details">
								<h4>contact number:</h4>
								<p>
									Phone :+91 956 922 7788</br> Phone :+1 844 912 7788
								</p>

							</div>
							<!--details-->
						</div>
						<!--//item-inner-->
					</div>
					</div>
					<!--//item-->
				</div>
				<!--//row-->



			

		</div>
	
	<?php $this->endBody()?>
	</div>
	<div class="col-md-12">
		<div class="contact-form-bg">
			

			<?php if (Yii::$app->session->hasFlash('contactFormSubmitted')){ ?>
        	<div class="contact-success">Thank you for contacting us. We
				will respond to you as soon as possible.</div>
		
			<?php }else{ ?>
			
			 
					<div class="form-outer padd-lt">
				<h3 class="title text-center">Contact Form</h3>
							
				
							
							
							
			 <?php
    $form = TActiveForm::begin([
        'id' => 'contact-form',
/*         'layout' => 'horizontal',
 */        'fieldConfig' => [
            'template' => "{label}\n{beginWrapper}\n{input}\n{hint}\n{error}\n{endWrapper}",
            'horizontalCssClasses' => [
                'label' => 'col-sm-3',
                'offset' => 'col-sm-offset-4',
                'wrapper' => 'col-sm-9',
                'error' => '',
                'hint' => ''
            ]
        ]
    
    ]);
    ?>
            	<div class="row">
            	 <div class="col-md-6">
            	  <?php echo $form->field ( $model, 'name')->textInput()?>
                     <?php echo  $form->field($model, 'email')->textInput()?>
                     <?php echo  $form->field($model, 'subject')->textInput()?>
            	 
            	 </div>
            	  <div class="col-md-6">
            	   <?php echo $form->field ( $model, 'body' )->textArea(array('rows'=>7))?>
            	  </div>
                </div>	 
                    
					<div class="row">
					<div class="col-md-12 text-center"><?php
    
    echo \yii\helpers\Html::submitButton('Submit', [
        'class' => 'btn btn-success',
        'name' => 'submit-button'
    ])?>
	 </div>
				</div>
                    <?php TActiveForm::end(); ?>                
				
				</div>
	<?php }?>
			
			

		</div>
	</div>
</section>


