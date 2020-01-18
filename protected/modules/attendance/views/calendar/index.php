<?php

use app\base\TDashboard;
use yii\helpers\Url;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Calendar */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */

?>

<div class="wrapper">
	<div class="card">		
		<?=  \app\components\PageHeader::widget(); ?>
	</div>
		<div class="card">
			<div class="card-body">
				<div class="calendar-index">
				 <?php
				    echo Tabs::widget([
				        'items' => $items
				    ]);
				    
				    ?>
			 </div>
			</div>
		</div>
	</div>

