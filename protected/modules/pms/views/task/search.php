<?php
use app\components\TActiveForm;
use app\components\grid\TGridView;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\tails\widgets\SpeechWidget;
?>

<div class="wrapper">
	<div class="card">

		<div class="task-create">
	<?=  \app\components\PageHeader::widget(["model"=>$searchModel->project]); ?>
</div>

	</div>
	<div class="container-fluid">
		<header class="card-header">
   <?php echo strtoupper(Yii::$app->controller->action->id); ?>
</header>

		<div class="card">
			<div class="card-body">

				<div class="row">
					<div class="col-md-6 offset-md-3">
                     <?php
                    $form = TActiveForm::begin([
                        'layout' => 'inline',
                        'id' => 'search-form',
                        'action' => Url::current([
                            'task[title]' => $searchModel->title
                        ]),
                        'method' => 'GET'
                    ]);
                    ?> 	
                      <div class="d-md-flex align-items-start w-100">
							<div class="flex-grow-1 position-relative">
					 <?php echo $form->field($searchModel, 'title')->widget(SpeechWidget::class,['options'=>['maxlength' => 256,'class' => 'form-control w-100']]) ?>
							 <br> <br> <br>
							</div>
							<div class="text-center me-sm-3 ms-2">
						<?= Html::submitButton( Yii::t('app', 'Search'), ['id'=> 'search-form-submit','class' =>  'btn btn-primary']) ?>
					</div>
                     <?php    TActiveForm::end();?> 
                     </div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- ---------Particular project data --------->
<section class="cx-blog-section">
	<div class="container-fluid ">
		<div class="card">

			<div class="card-header"> 
            You search : <?= Html::encode($searchModel->title) ?>
            </div>

			<div class="card-body">
				<div class="row">
					<div class="col-12">
		             <?php

            echo TGridView::widget([
                'id' => 'task-grid-view',
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    // ['class' => 'yii\grid\SerialColumn','header'=>'<a>S.No.<a/>'],

                    'id',
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getRelatedDataLink('title');
                        }
                    ],

                    [
                        'attribute' => 'project_id',
                        'format' => 'raw',
                        'value' => function ($data) {
                            return $data->getRelatedDataLink('project_id');
                        }
                    ],
                    [
                        'attribute' => 'platform_id',
                        'format' => 'raw',
                        'filter' => isset($searchModel) ? $searchModel->getPlatformOptions() : null,
                        'value' => function ($data) {
                            return $data->platform;
                        }
                    ],
                    [
                        'attribute' => 'state_id',
                        'format' => 'raw',
                        'filter' => isset($searchModel) ? $searchModel->getStateOptions() : null,
                        'value' => function ($data) {
                            return $data->getStateBadge();
                        }
                    ],
                    [
                        'attribute' => 'commits',

                        'value' => function ($data) {
                            return $data->getCommits()->count();
                        }
                    ],
                    [
                        'class' => 'app\components\TActionColumn',
                        'header' => '<a>Actions</a>',
                        'template' => '{view}{clone}',
                        'buttons' => [
                            'clone' => function ($url, $model, $key) {
                                $options = [
                                    'title' => Yii::t('yii', 'Clone'),
                                    'aria-label' => Yii::t('yii', 'Clone'),
                                    'class' => 'btn btn-warning'
                                ];
                                return Html::a('<span class="fa fa-clone"></span> Clone', Url::toRoute([
                                    '/pms/task/create',
                                    'id' => $model->id,
                                    'project_id' => Yii::$app->request->get('id')
                                ]), $options);
                            }
                        ]
                    ]
                ]
            ]);
            ?>
	
               </div>
				</div>
			</div>
			<div class="col-md-12 mt-3 mb-3">
				<div class="text-center me-sm-3 ms-2">
					<a
						href="<?=Url::toRoute(['/pms/task/add','id' => $id,'m' => $m,'ticket_id' => $ticket_id,'type' => $type,'bug' => $bug, 'q'=>$searchModel->title])?>">
						<button type="submit" class='btn btn-primary'>
							<i class="fa fa-plus"></i> Add
						</button>
					</a>
				</div>
			</div>
		</div>
	</div>

</section>
