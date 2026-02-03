<?php
use app\models\User;
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\components\TRichTextEditor;
/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\Benefit */

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Employee'),
    'url' => [
        '/employee'
    ]
];
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Benefits'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class="card">

		<div class="benefit-view">
			<?php echo  \app\components\PageHeader::widget(['model'=>$model]); ?>

		</div>
	</div>

	<div class="card">
		<div class="card-body">
    <?php

    echo \app\components\TDetailView::widget([
        'id' => 'benefit-detail-view',
        'columns' => 2,
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'terms_and_conditions',
            'validity',
            'amount',
           /*  [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => $model->getStateBadge()
            ], */
            // [
            // 'attribute' => 'type_id',
            // 'value' => $model->getType()
            // ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>


<?php  echo TRichTextEditor::process($model->description);?>


	
		</div>
	</div>
    <?php

    echo UserAction::widget([
        'model' => $model,
        'attribute' => 'state_id',
        'states' => $model->getStateOptions(),
        'visible' => User::isAdmin()
        // 'visible' => (User::isAdmin() && User::hasDepartment("HR") )
    ]);

    ?>



	<div class="card">
		<div class="card-body">
			<div class="benefit-panel">

<?php
if (User::isAdmin() || User::hasDepartment('HR')) {
    $this->context->startPanel();
    $this->context->addPanel('Claims', 'claim', 'Claim', $model, null, false);
    $this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
    $this->context->endPanel();
}
$this->context->startPanel();
$this->context->addPanel('Activities', 'feeds', 'Feed', $model /* ,null,true */);
$this->context->endPanel();
?>
				</div>
		</div>
	</div>
<?php echo CommentsWidget::widget(['model'=>$model]); ?>
</div>
