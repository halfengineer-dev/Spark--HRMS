<?php
use app\components\grid\TGridView;
use app\models\User;
use yii\widgets\Pjax;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\pms\models\search\Timer */
/* @var $dataProvider yii\data\ActiveDataProvider */

/* $this->title = Yii::t('app', 'Index'); */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Timers'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="card">
		<div class="timer-index">
			<?=  \app\components\PageHeader::widget(); ?>
			</div>
	</div>
	<div class="card">
		<header class="card-header">   <?php echo strtoupper('Today'); ?> </header>
		<div class="card-body">
			<div class="content-section timer-tabs">
		<?php Pjax::begin(['id'=>'timer-pjax-grid','enablePushState'=>false,'enableReplaceState'=>false]); ?>
		<ul class="nav nav-tabs">
					<li><a class="<?= ($type == 'task') ? 'active' : ''?>"
						href="<?=Url::current(['type' => 'task'])?>">Task</a></li>
					<li><a class="<?= ($type == 'qa') ? 'active' : ''?>"
						href="<?=Url::current(['type' => 'qa'])?>">Test-Request</a></li>
					<li><a class="<?= ($type == 'ticket') ? 'active' : ''?>"
						href="<?=Url::current(['type' => 'ticket'])?>">Ticket</a></li>
				</ul>
				<?php if($type == 'task'){?>
				<?php echo $this->render('_task', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); }elseif($type == 'qa'){?>
				<?php echo $this->render('_qa', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); } else{?>
				<?php echo $this->render('_ticket', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); }?>
    
<?php Pjax::end(); ?>
</div>
		</div>
	</div>
</div>

