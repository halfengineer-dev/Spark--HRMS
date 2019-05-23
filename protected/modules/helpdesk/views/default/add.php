<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\helpdesk\models\Type */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Helpdesks'),
    'url' => [
        '/helpdesk'
    ]
];
// $this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Types'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">
	<div class="panel">

		<div class="type-create">
	<?=  \app\components\PageHeader::widget(); ?>
</div>

	</div>

	<div class="content-section clearfix panel">

		<?php echo Html::a('Ticket', ['ticket/add'], ['class'=>'btn btn-primary']);?>
		</div>
	<div class="content-section clearfix panel">

		<?php echo Html::a('Permission', ['permission/add'], ['class'=>'btn btn-primary']);?>
		</div>
</div>


