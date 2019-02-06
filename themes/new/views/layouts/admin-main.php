<?php
use app\assets\AppAsset;
use app\components\TActiveForm;
use app\components\notice\Notices;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Breadcrumbs;
use yii\widgets\Menu;
use app\modules\shadow\components\ShadowWidget;
use app\models\User;
use app\modules\notification\widgets\NotificationWidget;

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
    <?php
    
    $this->head()?>
    <meta name="viewport"
	content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<link rel="shortcut icon"
	href="<?=$this->theme->getUrl ( 'img/favicon.ico' )?>" type="image/png">
	
<link href="<?php echo $this->theme->getUrl('admin-style/css/style-admin.css')?>"
	rel="stylesheet">

<link
	href="<?php echo $this->theme->getUrl('admin-style/css/style-responsive.css')?>"
	rel="stylesheet">
<!--theme color layout-->
<link
	href="<?php echo $this->theme->getUrl('admin-style/css/layout-theme-two.css')?>"
	rel="stylesheet">
	<link rel="stylesheet"
	href="<?php echo $this->theme->getUrl('common-css/font-awesome.css')?>">

<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->
<!--common style-->


</head>
<body class="sticky-header">
<?php

$this->beginBody()?>

    <section>
		<!-- sidebar left start-->
		<div class="sidebar-left">
			<!--responsive view logo start-->
			<div class="logo theme-logo-bg visible-xs-* visible-sm-*">
				<a href="<?php
    
    echo Url::home();
    ?>"> <span class="brand-name"><?=Html::encode ( \yii::$app->name )?></span>
				</a>
			</div>
			<!--responsive view logo end-->

			<div class="sidebar-left-info">
				<!-- visible small devices start-->
				<div class=" search-field"></div>
				<!-- visible small devices start-->

				<!--sidebar nav start-->
		<?php

if (method_exists($this->context, 'renderAdminNav')) {
    
    ?>
			<?= Menu::widget ( [ 'encodeLabels' => false,'activateParents' => true,'items' => $this->context->renderAdminNav (),'options' => [ 'class' => 'nav sidebar-menu treeview side-navigation' ],'submenuTemplate' => "\n<ul class='child-list'>\n{items}\n</ul>\n" ] );?>
	<?php
}
?>
		<!--sidebar nav end-->

			</div>
		</div>
		<!-- sidebar left end-->

		<!-- body content start-->
		<div class="body-content">

			<!-- header section start-->
			<div class="header-section bg-main-color light-color">

				<!--logo and logo icon start-->
				<div class="logo theme-logo-bg hidden-xs hidden-sm">
					<a href="<?= Url::home();?>"> <img
						src="<?= $this->theme->getUrl('img/new.png');?>" width="100px"
						alt="jiPanel">
					</a>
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
        'action' => Url::toRoute('project/search'),
        'method' => 'get'
    ]);
    ?>

	  <?php echo Html::input('text','q', Yii::$app->request->getQueryParam('q',''),[ 'placeholder' => 'Search......' ])?>

	     <?php   TActiveForm::end();  ?>
							  </div>
				</div>
				
				
					
				<!--mega menu end-->
				<div class="notification-wrap">


					
					<!--right notification start-->
					<div class="right-notification">
						<ul class="notification-menu">
						
						<li><?php echo NotificationWidget::widget();?></li>
							<li><a href="javascript:;"
								class="btn btn-default dropdown-toggle" data-toggle="dropdown">
						<?php
    /*
     * echo Html::img ( [
     * '/user/download',
     * 'profile_file' => Yii::$app->user->identity->profile_file
     * ], [
     * 'height' => '50',
     * 'width' => '50'
     * ] )
     */
    ?>
                           <span class=" fa fa-plus"></span>
							</a>
								<ul class="dropdown-menu dropdown-usermenu purple pull-right">
								
									<li><a
										href="<?php
        
        echo Url::toRoute([
            '/admin/project/add'
        ]);
        ?>"><span class="fa fa-plus"></span> <i class="fa fa-database"></i>
											Project </a></li>
									<li><a
										href="<?php
        
        echo Url::toRoute([
            '/support/ticket/add'
        ]);
        ?>"><span class="fa fa-plus"></span> <i class="fa fa-ticket"></i>
											Ticket </a></li>


								</ul></li>


							<li><a href="javascript:;"
								class="btn btn-default dropdown-toggle" data-toggle="dropdown">
		                 <?php
                /*
                 * echo Html::img ( [
                 * '/user/download',
                 * 'profile_file' => Yii::$app->user->identity->profile_file
                 * ], [
                 * 'height' => '50',
                 * 'width' => '50'
                 * ] )
                 */
                ?>




                                <?php
                                
                                echo Yii::$app->user->identity->full_name;
                                ?>
                                <span class=" fa fa-angle-down"></span>
							</a>
								<ul class="dropdown-menu dropdown-usermenu purple pull-right">
									<?php 
			if(User::isAdmin()){
			?>
			<li><a
										href="<?php
        echo Url::toRoute([
            '/admin/user/view-site',
            'id' => Yii::$app->user->id
        ]);
        ?>"> <span class="fa fa-list pull-right"></span> Go To User Panel
									</a></li>
									
															
									
									
				<?php }?>
									
									
									
									<li><a
										href="<?php
        
        echo Url::toRoute([
            '/admin/user/view',
            'id' => Yii::$app->user->id
        ]);
        ?>"> <i class="fa fa-user pull-right"></i> Profile
									</a></li>
									<li><a
										href="<?php
        
        echo Url::toRoute([
            '/admin/user/changepassword',
            'id' => Yii::$app->user->id
        ]);
        ?>"> <span class="fa fa-key pull-right"></span> <span>Change
												Password</span>
									</a></li>
									<li><a
										href="<?php
        
        echo Url::toRoute([
            '/admin/user/update',
            'id' => Yii::$app->user->id
        ]);
        ?>"> <span class="fa fa-pencil pull-right"></span> Update
									</a></li>
									
								<li>
									<a
										href="<?php
        
        echo Url::toRoute([
            '/admin/user/logout'
        ]);
        ?>"> <i class="fa fa-sign-out pull-right"></i> Log Out
									</a></li>

									<li><a
										href="<?php echo Url::toRoute(['/support/ticket/add']);?>"> <i
											class="fa fa-question-circle pull-right"></i> Report a Problem
									</a></li>

								</ul></li>


						</ul>
					</div>
					<!--right notification end-->
				</div>
			</div>

			<!-- header section end-->

			<!-- page head start-->

			 <?=Breadcrumbs::widget ( [ 'links' => isset ( $this->params ['breadcrumbs'] ) ? $this->params ['breadcrumbs'] : [ ] ] )?>
			
			<!--body wrapper start-->
			<section class="main_wrapper">
				<div class="wrapper">
	
			<?=ShadowWidget::widget ()?>
			
			<?=Notices::widget(); ?>
			
            <?=$content;?>
</div>

			</section>

			<footer>

				<div class="row text-center">
					<p>&copy; 2016-<?php echo date('Y')?>  <a target="_blank"
							href="<?= Yii::$app->params['companyUrl'];?>"><?= Yii::$app->params['company']?></a>
						| All Rights Reserved.Hosted by<a href="//jiwebhosting.com/"
							target="_blank"> jiWebHosting.com</a>
					</p>
				</div>
			</footer>
		</div>
	</section>
	<script src="<?php echo $this->theme->getUrl ( 'admin-style/js/scripts.js' )?>"></script>
    <script src="<?php echo $this->theme->getUrl ( 'admin-style/js/custom-modal.js' )?>"></script>
	<script type="text/javascript">
$(document).ready(function(){
	$(".child-list").find('span').contents().unwrap();
});
$(document).on("click", ".ajaxDelete", function(e) {
	var ok = ( (typeof $(this).attr('confirm') != "undefined") ? $(this).attr('confirm') : 'Are you sure you want to delete this item?' );
	if (confirm(ok)) {
		var url = $(this).attr('data-url');
		var method = (typeof $(this).attr('data-method') != "undefined") ? $(this).attr('data-method') : 'POST';

		var option = {
			url : url,
			type : method,
			success : function(response) {
				location.reload();
			}
		};
		$.ajax(option);
	}
});
</script>
<?php
$this->endBody()?>
</body>
<?php
$this->endPage()?>
</html>