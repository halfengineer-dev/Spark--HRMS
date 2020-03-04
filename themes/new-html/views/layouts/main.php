<?php
   use app\assets\AppAsset;
   use app\components\FlashMessage;
   use app\components\TActiveForm;
   use app\modules\announcement\widgets\Announcements;
   use app\modules\attendance\widgets\Summary;
   use app\modules\favorite\widgets\QuickLinks;
   use app\modules\help\widgets\RemoteHelpWidget;
   use app\modules\shadow\components\ShadowWidget;
   use app\modules\workflow\widgets\Workflow;
   use app\widgets\TopNavbar;
   use yii\helpers\Html;
   use yii\helpers\Url;
   use yii\widgets\Breadcrumbs;
   use yii\widgets\Menu;
   
   $user = Yii::$app->user->identity;
   
   /* @var $this \yii\web\View */
   /* @var $content string */
   // $this->title = yii::$app->name;
   
   AppAsset::register($this);
   ?>
<?php
   $this->beginPage()?>
<!DOCTYPE html>
<html lang="<?=Yii::$app->language?>">
   <head>
      <meta charset="<?=Yii::$app->charset?>" />
      <?=Html::csrfMetaTags ()?>
      <title><?=Html::encode ( $this->title )?></title>
      <script type="text/javascript">
         var base_url = "<?=Url::toRoute("/");?>";
         
      </script>
      <?php
         $this->head()?>
      <meta name="viewport"
         content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
      <link rel="shortcut icon"
         href="<?=$this->theme->getUrl ( 'img/favicon.png' )?>" type="image/png">
      <!--common style-->
      <link href="<?php echo $this->theme->getUrl('css/style-admin.css')?>"
         rel="stylesheet">
      <link
         href="<?php echo $this->theme->getUrl('css/material-design-iconic-font.min.css')?>"
         rel="stylesheet">
      <link
         href="<?php echo $this->theme->getUrl('css/style-responsive.css')?>"
         rel="stylesheet">
     
      <link href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>"
         rel="stylesheet">
          <link href="<?php echo $this->theme->getUrl('css/all.css')?>"
         rel="stylesheet">
      <link href="<?php echo $this->theme->getUrl('css/glyphicon.css')?>" rel="stylesheet">
   </head>
   <body
      class="sticky-header <?php echo Yii::$app->session->get('is_collapsed') ?>">
      <?php
         $this->beginBody()?>
      <section>
         <!-- sidebar left start-->
         <div class="sidebar-left">
            <!--responsive view logo start-->
            <div class="logo theme-logo-bg visible-xs-* visible-sm-*">
               <a href="<?= Url::home();?>"> ProMIS.<span>ONE</span></a>
            </div>
            <!--responsive view logo end-->
            <div class="sidebar-left-info">
               <!-- visible small devices start-->
               <div class=" search-field"></div>
               <!-- visible small devices start-->
               <!--sidebar nav start-->
               <?= Menu::widget ( [ 'encodeLabels' => false,'activateParents' => true,'items' => $this->context->renderNav (),'options' => [ 'class' => 'nav  nav-stacked side-navigation' ],'submenuTemplate' => "\n<ul class='child-list'>\n{items}\n</ul>\n" ] );?>
               <!--sidebar nav end-->
            </div>
         </div>
         <!-- sidebar left end-->
         <!-- body content start-->
         <div class="body-content">
            <!-- header section start-->
            <div class="header-section green light-color">
               <!--logo and logo icon start-->
               <div class="logo theme-logo-bg d-none d-xl-block">
                  <div class="panel-header">
                     <div class="logo">
                        <a href="<?= Url::home();?>"> ProMIS.<span>ONE</span>
                        </a>
                     </div>
                  </div>
               </div>
               <!--logo and logo icon end-->
               <!--toggle button start-->
               <a class="toggle-btn"><i class="fa fa-outdent"></i></a>
               <!--toggle button end-->
               <!--mega menu start-->
               <div class='pull-left'>
                  <div class="search-form">
                     <?php
                        $form = TActiveForm::begin([
                            'layout' => 'inline',
                            'id' => 'search-form',
                        
                            'action' => Url::toRoute('/search'),
                            'method' => 'get'
                        ]);
                        ?>
                     <?php echo Html::input('text','q', Yii::$app->request->getQueryParam('q'))?>
                     <?php   TActiveForm::end();  ?>
                  </div>
               </div>
               <?php echo TopNavbar::widget(['visible'=>true])?>
               <!--mega menu end-->
               <div class="notification-wrap">
                  <!--right notification start-->
                  <div class="right-notification d-flex">
                     <ul class="notification-menu mb-0">
                        <li class="dropdown">
                           <span class="d-none d-xl-block"> 
                           <a href="#" id="show-help" title="Help"><i class="fa fa-question-circle"></i> Help</a>
                           </span>
                           <span class="d-block d-xl-none"> 
                           <a href="#" id="show-help" title="Help"><i class="fa fa-question-circle f-20"></i></a>
                           </span>
                        </li>
                        <li>
                           <span class="d-none d-xl-block"> 
                           <a href="<?php  echo Url::toRoute(['/asset/intercom/list' ]); ?>" title="Intercom">
                           <i class="fab fa-intercom"></i> Intercom</a>
                        </span>
                         <span class="d-block d-xl-none"> 
                           <a href="<?php  echo Url::toRoute(['/asset/intercom/list' ]); ?>" title="Intercom">
                           <i class="fab fa-intercom f-20"></i></a>
                        </span>
                        </li>
                        <li><a
                           href="<?php
                              echo Url::toRoute([
                                  '/favorite/item'
                              ]);
                              ?>"> <span class="fa fa-star"></span>
                           </a>
                        </li>
                        <li><?php //echo NotificationWidget::widget();?></li>
                        <li><?php echo QuickLinks::widget(['visible'=>true]);?></li>
                        <li><a
                           href="<?php
                              echo Url::toRoute([
                                  '/calendar/index'
                              ]);
                              ?>"> <span class="zmdi zmdi-calendar mainicon"></span>
                           </a>
                        </li>
                        <li>
                           <a href="javascript:;"
                              class="dropdown-toggle user-drop"
                              data-toggle="dropdown">
                           <?php echo Yii::$app->user->identity->full_name;?>
                           <span class=" fa fa-angle-down"></span>
                           </a>
                           
                           <ul class="dropdown-menu dropdown-usermenu purple pull-right">
                              <li><a href="<?php echo $user->getUrl();?>"> <i
                                 class="fa fa-user pull-right"></i> Profile
                                 </a>
                              </li>
                              <li><a href="<?php  echo $user->getUrl('changepassword');?>"> <span
                                 class="fa fa-key pull-right"></span> <span>Change Password</span>
                                 </a>
                              </li>
                              <li><a href="<?php echo $user->getUrl('update');?>"> <span
                                 class="fa fa-pencil pull-right"></span> Update
                                 </a>
                              </li>
                              <li><a
                                 href="<?php
                                    echo Url::toRoute([
                                        '/user/logout'
                                    ]);
                                    ?>"> <i class="fa fa-sign-out pull-right"></i> Log Out
                                 </a>
                              </li>
                              <?php if( isset(Yii::$app->params['bug-report-link'])){?>
                              <li><a href="<?= Yii::$app->params['bug-report-link'];?>"> <i
                                 class="fa fa-sign-out pull-right"></i> Report a Problem
                                 </a>
                              </li>
                              <?php }?>									
                           </ul>
                        </li>
                     </ul>
                  </div>
                  <!--right notification end-->
               </div>
            </div>
            <!-- header section end-->
            <!-- page head start-->
            <?=Breadcrumbs::widget(['links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : []])?>
            <!--body wrapper start-->
            <section class="main_wrapper">
              
                  <?= ShadowWidget::widget ()?>
                  <div class="workflow-wrapper">
                      <?= Workflow::widget()?>
                  </div>
                  <div class="wrapper pb-0">
                  <?= Summary::Widget() ?>
                  <?= Announcements::widget() ?>	
                  </div>		
                 <div class="wrapper py-0"> <?= FlashMessage::widget(['type'=>'default','position'=>'bottom-right'])?> </div>
                  <?= RemoteHelpWidget::widget();?>
             
               <!--content section start-->
               <?=$content;?>
               <!--content section end-->
               <div class="clearfix"></div>
            </section>
            <!--footer section start-->
            <footer>
               <div class="row">
                  <div class="col-md-12 text-center">
                     <p>&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
                        href="<?= Url::home();?>"><?= Yii::$app->name ?></a> | All Rights
                        Reserved. Powered By <a target="_blank"
                           href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
                     </p>
                  </div>
               </div>
            </footer>
            <!--footer section end-->
            <!--body wrapper end-->
         </div>
         <!-- body content end-->
      </section>
      <!--common scripts for all pages-->
      <script src="<?php echo $this->theme->getUrl ('js/scripts.js')?>"></script>
      <script src="<?php echo $this->theme->getUrl ('js/custom-modal.js')?>"></script>
      <script>
         $(document).ready(function() {
         	function setHeight() {
         		windowHeight = $(window).innerHeight() -40;
         		$('.main_wrapper').css('min-height', windowHeight);
         	}
         	setHeight();
         	$(window).resize(function() {
         		setHeight();
         	});
         
         
         	$(document).delegate('#stop-btn','click',function(){
         		var id = $('#model-id').val();
         		 $.ajax({
         	         'url':  "<?php echo Url::toRoute(['/pms/timer/stop'])?>/"+id,
         	         'success':function(response) {
         	        	 if ( response.status == "OK" ) {
             	        	 
         	        		 $("#timer-run").html(response.html);
             				 location.reload();
         	}
         				 
         	             },
         	         'error':function(data){
         		         console.log('data'+data);
         	            // alert(data);
         	         }
         	     });
         	});
         });
      </script>
      <script>
         $(document).ready(function(){
         
         	changeActiveClass();
         	$(".child-list").find('span').contents().unwrap();
         	
         	$(document).on('click', '.header-section .toggle-btn', function(){
         		changeActiveClass();
         	})
         
         	function changeActiveClass() {
         		if($('body').hasClass('sidebar-collapsed')) {
         			var menu = $('.side-navigation .menu-list.active');
         			if(menu.length >= 1){
         				menu.removeClass('active');
         				menu.addClass('inactive');
         			}
         		}else{
         			var menu = $('.side-navigation .menu-list.inactive');
         			if(menu.length >= 1){
         				menu.removeClass('inactive');
         				menu.addClass('active');
         			}
         		}
         	}
         });
      </script>
      <?php
         $this->endBody()?>
   </body>
   <?php
      $this->endPage()?>
</html>