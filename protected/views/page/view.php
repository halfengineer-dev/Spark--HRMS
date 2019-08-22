<?php
use app\modules\comment\widgets\CommentsWidget;
use app\modules\workflow\widgets\UserAction;
use app\base\BasePageHeader;

/* @var $this yii\web\View */
/* @var $model app\models\Page */

/* $this->title = $model->label() .' : ' . $model->title; */
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Pages'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = (string) $model;
?>

<div class="wrapper">
	<div class=" panel ">

		<div class="page-view panel-body">
			<?php echo  BasePageHeader::widget(['model'=>$model]); ?>



		</div>
	</div>

	<div class=" panel ">
		<div class=" panel-body ">
		<div class="col-md-6">
						<p><strong>DESCRIPTION: </strong><?php echo $model->description; ?></p>
						</div>
						<div class="col-md-6">
    <?php
    
    echo \app\components\TDetailView::widget([
        'id' => 'page-detail-view',
        'model' => $model,
        'options' => [
            'class' => 'table table-bordered'
        ],
        'attributes' => [
            'id',
            // 'title',
            /* 'description:html', */
            /*
             * [
             * 'attribute' => 'state_id',
             * 'format' => 'raw',
             * 'value' => $model->getStateBadge()
             * ],
             */
            [
                'attribute' => 'type_id',
                'value' => $model->getType()
            ],
            'created_on:datetime',
            'updated_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => $model->getRelatedDataLink('created_by_id')
            ]
        ]
    ])?>
</div>
				<?php
    
    /*
     * TRichTextEditorInline::begin ( [
     * 'preset' => 'full',
     * 'id' => 'page-' . $model->id,
     * 'saveUrl' => $model->getUrl ( 'save' )
     * ] );
     */
    ?>
				
				<?php
    
    /* TRichTextEditorInline::end (); */
    ?>
 			<div>
		<?php

echo UserAction::widget([
    'model' => $model,
    'attribute' => 'state_id',
    'states' => $model->getStateOptions()
]);
?>

		</div>
		</div>
	</div>
	<div class=" panel ">
				<div class=" panel-body ">
<?php
$this->context->startPanel();
	$this->context->addPanel('Feeds', 'feeds', 'Feed',$model);

$this->context->endPanel();
?>
				</div>
				</div>
	<div class=" panel ">
		<div class=" panel-body ">

<?php echo CommentsWidget::widget(['model'=>$model]); ?>
			</div>
	</div>
</div>
