<?php
use app\assets\AppAsset;
use app\components\ShadowWidget;
use app\components\TActiveForm;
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
<?php $styleHeader = 'bg-primary';?>  <!--background-class  such as bg-success, bg-warning, bg-primary , bg-purple , bg-info , bg-danger , bg-white , bg-dark , bg-azure , bg-light-green , bg-pink-->
<?php $styleSidebar = 'bg-white';?> <!-- background-color of sidebar bg-white , bg-dark -->
<?php $styleNavbrand ='bg-primary';?>  <!-- background-color of navbrand bg-success, bg-warning, bg-primary , bg-purple , bg-info , bg-danger , bg-white , bg-dark -->

<!DOCTYPE html>
<html lang="<?=Yii::$app->language?>">
<head>
<meta charset="<?=Yii::$app->charset?>" />
    <?=Html::csrfMetaTags ()?>
    <title><?=Html::encode ( $this->title )?></title>
    <?php
    
    $this->head()?>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<link rel="shortcut icon" href="<?=$this->theme->getUrl ( 'img/favicon.ico' )?>" type="image/png">

<!--common style-->

<link href="http://fonts.googleapis.com/css?family=Open+Sans:700,600,400" rel="stylesheet" type="text/css">

<!-- Needs images, font... therefore can not be part of main.css -->
<link href="<?php echo $this->theme->getUrl('css/font-awesome.css')?>" rel="stylesheet">

<!-- <link href="< ?php echo $this->theme->getUrl('css/bootstrap.min.css')?>" rel="stylesheet"> -->

<link href="<?php echo $this->theme->getUrl('css/main.css')?>" rel="stylesheet">
<link href="<?php //echo $this->theme->getUrl('/../new/css/style-admin.css')?>" rel="stylesheet">

</head>
<body class="sticky-header">
<?php

$this->beginBody()?>


	<div id="app" class="app">
	 <?php include_once 'navbar.php'; ?>
     <div class="main-container">
        	<?php include_once 'sidebar.php'; ?>
    	 <div id="content" class="content-container">	
    	 
    	<section id="settings" style="display:none;">
        <div class="pad-15 animated fadeInDown ">
            <div class="row">
                <div class="col-lg-12">
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/pages/directory">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">Users</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-users fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/mail/inbox">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">Inbox</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-envelope fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/pages/faq">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">FAQ</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-headphones fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/pages/profile">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">Settings</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-cogs fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/calender/calender">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">Calender</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-calendar fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-sm-6 col-md-6 col-xs-12">
                        <a href="#/pages/gallery">
                            <div class="panel panel-default nm">
                                <div class="panel-body">
                                    <div class="pull-left pv-5">
                                        <p class="setting-title text-bricky">Pictures</p>
                                    </div>
                                    <div class="pull-right text-bricky">
                                        <i class="fa fa-picture-o fa-4x"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
       </section>
        <div class="page">
        	<?=$content;?> 
        	</div>
         </div>
       </div>
	 </div>
    
    
<!-- <script src="< ?php echo $this->theme->getUrl ( 'js/jquery-2.1.1.min.js' )?>" type="text/javascript"></script> -->
	<!-- <script src="< ?php echo $this->theme->getUrl ( 'js/bootstrap.min.js' )?>" type="text/javascript"></script> -->
	 <!-- Morris -->
    <script src="<?php echo $this->theme->getUrl ( 'js/raphael-2.1.0.min.js' )?>"></script>
  

<script>
	$(document).ready(function(){
		
	    $( "#step3" ).on( "click", function() {
	        $( "#app" ).toggleClass( "nav-collapsed-min");
	      });
	    $( ".menu-button a i" ).on( "click", function() {
	        $( "#app" ).toggleClass( "on-canvas");
	      });

		
	    $( ".nav-left li.settings a" ).on( "click", function() {
	        $("#settings").toggle(400);
	      });
	   
	
	    /* Morris.Area({
	        element: 'morris-area-chart',
	        data: [{ period: '2010 Q1', iphone: 2666, ipad: null, itouch: 2647 },
	            { period: '2010 Q2', iphone: 2778, ipad: 2294, itouch: 2441 },
	            { period: '2010 Q3', iphone: 4912, ipad: 1969, itouch: 2501 },
	            { period: '2010 Q4', iphone: 3767, ipad: 3597, itouch: 5689 },
	            { period: '2011 Q1', iphone: 6810, ipad: 1914, itouch: 2293 },
	            { period: '2011 Q2', iphone: 5670, ipad: 4293, itouch: 1881 },
	            { period: '2011 Q3', iphone: 4820, ipad: 3795, itouch: 1588 },
	            { period: '2011 Q4', iphone: 15073, ipad: 5967, itouch: 5175 },
	            { period: '2012 Q1', iphone: 10687, ipad: 4460, itouch: 2028 },
	            { period: '2012 Q2', iphone: 8432, ipad: 5713, itouch: 1791 } ],
	        xkey: 'period',
	        ykeys: ['iphone', 'ipad', 'itouch'],
	        labels: ['iPhone', 'iPad', 'iPod Touch'],
	        pointSize: 2,
	        hideHover: 'auto',
	        resize: true,
	        lineColors: ['#87d6c6', '#54cdb4','#29B7D3'],
	        lineWidth:2,
	        pointSize:1,
	    }); 


	     Morris.Donut({
	        element: 'morris-donut-chart',
	        data: [{ label: "Download Sales", value: 12 },
	            { label: "In-Store Sales", value: 30 },
	            { label: "Mail-Order Sales", value: 20 },
	            { label: "online Sales", value: 12 } ],
	        resize: true,
	        pointSize: 2,
	        colors: ['#3CBC8D', '#29B7D3', '#FAC552','#E9422E'],    //  red  , green , yellow, blue   // blue, green, yellow, red 
	    }); 
	    }); */
		
	});


	

</script>







<?php

$this->endBody()?>

</body>
<?php

$this->endPage()?>

</html>

