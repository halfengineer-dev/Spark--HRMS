<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Service */

?>

<div class="vd_content-section clearfix">

	<div class=" panel widget light-widget ">
		<div
			class="service-view panel-body">
<div class="container">
<div class="row">
	<div class="col-md-12">
	<h2 class="heading">
   <?php 
     echo  $model->title ?></h2>
     <?php echo  $model->description?>
   <?php //echo  $model->icon?>
</div>
</div>
</div>
</div>
		
</div>
</div>

