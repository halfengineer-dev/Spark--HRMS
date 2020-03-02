<?php
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\helpdesk\models\search\Type */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesk'),
    'url' => [
        '/helpdesk'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Types'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
;
?>

<div class="wrapper">
	<div class="card">
		<div class="card-body">
			<div class="page-head">
				<h1 class="pull-left"><?php echo Yii::t('app','Helpdesk');?> </h1>
			</div>
			<div class="text-right">
        		<?php if(User::isAdmin()){?> <?php echo Html::a('',Url::toRoute(['type/add']),['class'=>'fa fa-plus btn-warning btn mb-20','id'=>"bulk_delete_session-grid"])?>
        			 <?php }?>	
        </div>
		</div>
	</div>
	<?php foreach($items as $item){?>
	<div class="card">
		<div class="card-body">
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