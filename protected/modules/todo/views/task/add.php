<?php

use app\modules\todo\widgets\TodoFormListWidget;

/* @var $this yii\web\View */
/* @var $model app\modules\todo\models\Task */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'TODO'),
    'url' => [
        '/todo/task'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Tasks'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Add');
?>

<div class="wrapper">

	<div class="content-section clearfix">
    	
    		<?php echo TodoFormListWidget::widget(['page'=>20]);?>
    	
	</div>
	
</div>


