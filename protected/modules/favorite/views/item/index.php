<?php
use app\base\TPageHeader;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\favorite\models\Item;
use app\modules\inventory\models\Item as InventoryItem;
use app\modules\pms\models\Agreement;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\review\models\Goal;
use app\modules\training\models\Session;
use yii\jui\Tabs;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\Favorite */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Favorites'),
    'url' => [
        '/favorite'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Item'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Index');
?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="favorite-index">

<?=  TPageHeader::widget(['title' => 'All Starred']); ?>


  </div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
				<div class="content-section clearfix">
					<header class="panel-heading head-border">   <?php echo strtoupper(Yii::$app->controller->action->id); ?> </header>
			
		<?php echo $this->render('_grid', ['dataProvider' => $dataProvider, 'searchModel' => $searchModel]); ?>
</div>
			</div>
		</div>
	</div>

</div>

