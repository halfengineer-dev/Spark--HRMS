<?php
   /* @var $this yii\web\View */
   use app\components\TActiveForm;
use app\modules\contact\widgets\ContactWidget;

   // $this->title = "Contact Us ";

   ?>
<section>
   <div id="heading">
      <div class="container">
         <div class="row">
            <div class="col-md-12">
               <div class="heading-content">
                  <h1>Contact Us</h1>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<section id="contact-main" class="contact-main section">
   <div class="container text-center">
      <!-- <div class="row mp-t3">
         <div class="col-sm-12">
           
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3430.1906504437534!2d76.707108215131!3d30.71304028164403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390fefefe8629d75%3A0x81486f2f5991b3fc!2sKingTasker!5e0!3m2!1sen!2sin!4v1537875013305" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
         </div>
      </div> -->
      <h2 class="title"> Get in touch </h2>
      <p class="intro"> We have a great customer support team who would love
         to hear from you.
      </p>
   </div>
</section>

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
                        <h4 class="heading-title">Email:</h4>
                        <p>info@jitalent.com</p>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-sm-4">
               <div class="item last">
                  <div class="item-inner">
                     <div class="icon">
                        <span class="pe-icon pe-7s-map-2"></span>
                     </div>
                     <div class="details">
                        <h4 class="heading-title">Find  Us at:</h4>
                        <p class="address">
                           jiWeb Technologies Pvt. Ltd. C-127, 4th floor,Phase 8, Industrial Area, Sector 72 
                           Mohali,Punjab
                        </p>
                     </div>
                  </div>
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
                        <h4 class="heading-title">Contact number:</h4>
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
        
         <div class="form-outer padd-lt">
            <h3 class="title text-center">Contact Form</h3>
            </div>
            <div class="contact-form">
      <?php echo ContactWidget::widget();?>
          </div>               
         
       
      </div>
   </div>
</section>