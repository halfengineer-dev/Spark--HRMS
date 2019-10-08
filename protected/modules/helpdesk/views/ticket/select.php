<?php

use app\components\TDashBox;
use app\modules\helpdesk\models\Ticket;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Type */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Helpdesk'), 'url' => ['/helpdesk']];
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');;
?>

<div class="wrapper">
	<div class="panel">
		<div class="panel-body">
        	<div class="text-right">
        		<?php echo Html::a('',Url::toRoute(['type/add']),['class'=>'fa fa-plus btn-warning btn mb-20','id'=>"bulk_delete_session-grid"])?>
        	</div>
		</div>
	</div>
	<?php foreach($items as $item){?>
	<div class="panel">
        	<div class="panel-body">
        		<a href="<?=  $item['url']?>">
                		<div class="row mr0 green">
                    		<div class="left-section col-sm-2">
                    			<h1><?php echo $item['title']?></h1>
                    		</div>
                    		<div class="right-section col-sm-10">
                    			<p><?php echo ($item['description'] != "")?$item['description']: ""?></p>
                			</div>
                		</div>
                	</a>
        	</div>
        	  
		
 	 </div>
  	<?php }?>
</div>