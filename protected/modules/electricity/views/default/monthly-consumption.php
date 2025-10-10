<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\DatePicker;

?>
<?php
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Consumption');

?>
<div class="wrapper">
	<div class="card">
		<header class="card-header"> <?php echo Yii::t('app','Consumption Report');?> </header>
		<div class="task-index card-body">
			<ul class="nav nav-tabs">
				<li><a href="<?php echo Url::toRoute(['consumption'])?>">Daily
						Consumption</a></li>
				<li><a class="" href="<?php echo Url::toRoute(['weekly'])?>">Weekly
						Consumption</a></li>
				<li class="active"><a class=""
					href="<?php echo Url::toRoute(['monthly'])?>">Monthly Consumption</a></li>
				<li><a class="" href="<?php echo Url::toRoute(['yearly'])?>">Yearly
						Consumption</a></li>
			</ul>

			<div class="mb-20 mt-20">
            		<?php
            $form = TActiveForm::begin([
                'id' => 'daily-form',
                'method' => "GET",
                'options' => [
                    'class' => 'row'
                ]
            ]);

            ?>
			<div class="col-md-3">

                <?php
                echo DatePicker::widget([
                    'name' => 'date',
                    'value' => isset($month) ? $month : date('Y-m'),
                    'dateFormat' => 'yyyy-MM',
                    'options' => [
                        'autoclose' => true,
                        'minViewMode' => '1'
                    ],
                    'clientOptions' => [
                        'maxDate' => 'yyyy-MM',
                        'changeYear' => true,
                        'changeMonth' => true
                    ]
                ]);
                ?>
		</div>

				<div class="col-md-1">
        <?= Html::submitButton(Yii::t('app', 'Ok'), ['id'=> 'daily-form-submit','class' =>  'btn btn-success' ]) ?>
    </div>
   
					
 <?php TActiveForm::end(); ?>


		</div>
			<div class="row">
				<div class="col-md-12">
					<strong>
						<p>Data from  :  <?php echo $month.'-01 to '.date('Y-m-d');?></p>
					</strong>
				</div>
			</div>

		
			<?php

echo TGridView::widget([
    'id' => 'export-grid-view',
    'enableRowClick' => false,
    'dataProvider' => new ArrayDataProvider([
        'allModels' => $items,
        'pagination' => [
            'pageSize' => 10
        ]
    ])
]);
?>
</div>

	</div>

</div>

