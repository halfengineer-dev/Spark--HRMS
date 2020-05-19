<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use app\modules\employee\models\Skill;
use yii\helpers\Html;

/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\pms\models\search\Team $searchModel
 */
?>
<div class="wrapper">
	<div class="card ">
		<div class="card-header">
         <?php echo strtoupper(Yii::$app->controller->action->id); ?>
      </div>
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
               <?php
            echo TGridView::widget([
                'id' => 'skill-grid-view',
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => [
                    'class' => 'table table-bordered'
                ],
                'columns' => [
                    [
                        'attribute' => 'skill_id',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getRelatedDataLink('skill_id');
                        }
                    ],
                    'level_id',
                    [
                        'class' => 'app\components\TActionColumn',
                        'header' => '<a>Actions</a>',
                        'template' => '{delete}'
                    ]
                ]
            ]);
            ?>
            </div>
				<div class="col-md-6">
                     <?php
                    $subQuery = Skill::find()->select('skill_id')->where([
                        'employee_id' => $model->employee_id
                    ]);
                    $query = \app\modules\skill\models\Skill::find()->where([
                        'not in',
                        'id',
                        $subQuery
                    ]);
                    ?>
                        <table width="100%" border="1" cellpadding="10"
						bordercolor=" #dee2e6" class="skill-table">
						<tr>
							<td><h6>Skill Name</h6></td>
							<td><h6>Level</h6></td>
							<td><h6>Action</h6></td>
						</tr>
                        	 <?php
                        foreach ($query->each() as $skill) {
                            ?>
                              <?php
                            $form = TActiveForm::begin([
                                // 'layout' => 'horizontal',
                                'id' => 'skill-form'
                            ]);
                            ?>
                            <tr>
							<td>
                            	<?=  $skill; ?>
                              <?php
                            $form->field($model, 'employee_id')->textInput([
                                'value' => $model->employee_id
                            ]);
                            ?>
                            	</td>
							<td>
                            	<?php
                            $items = [
                                '0' => '0',
                                '1' => '1',
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',
                                '5' => '5',
                                '6' => '6',
                                '7' => '7',
                                '8' => '8',
                                '9' => '9',
                                '10' => '10'
                            ];
                            echo $form->field($model, 'level_id')
                                ->inline(true)
                                ->radioList($items)
                                ->label(false);
                            ?>
                              <input type='hidden'
								name='Skill[skill_id]' value='<?= $skill->id?>'>
							</td>
							<td>
                            	  <?=Html::submitButton('Add', ['id' => 'skill-form-submit','class' => 'btn btn-primary'])?>
                            	</td>
						</tr>
                            
                             <?php TActiveForm::end(); ?>
                             <?php
                        }
                        ?>
                        </table>

				</div>
			</div>
		</div>
	</div>
</div>

