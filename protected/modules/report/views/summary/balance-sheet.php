<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;
use yii\helpers\Url;

?>
<?php

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Report'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Balance Sheet');
?>
<div class="wrapper">
	<div class="user-index">
		<div class="card">
			<header class="card-header"> <?php echo Yii::t('app','Balance Sheet Report');?> </header>
			<div class="task-index card-body">
				<div class="mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET",
            'action' => Url::toRoute([
                '/report/summary/balance-sheet'
            ]),
            'options' => [
                'class' => 'row'
            ]
        ]);
        ?>
     	<div class="col-sm-6">
						<label>Company</label>
            <?php

            echo Html::dropDownList('company_id', Html::encode($company_id), ArrayHelper::map(Company::findActive()->all(), 'id', 'title'), [
                'prompt' => '---Select Company---',

                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
					<div class="col-sm-2">
						<label>Years</label>
            <?php

            echo Html::dropDownList('years', Html::encode($years), [
                0,
                1,
                2,
                3,
                4,
                5
            ], [
                'prompt' => '---Select Company---',

                'class' => 'form-control',
                'onchange' => 'this.form.submit()'
            ]);
            ?>
        </div>
<?php TActiveForm::end(); ?>


				</div>
				
			<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Chart',
            'content' => $this->render('_chart', [
                'months' => $months,
                'new_project' => $new_project,
                'gross_income' => $gross_income,
                'income' => $income,
                'expense' => $expense,
                'projected_projects' => $projected_projects,
                'projected_income' => $projected_income,
                'projected_expenses' => $projected_expenses
            ])
        ],
        [
            'label' => 'Table',
            'content' => $this->render('_grid', [
                'items' => $items
            ])
        ]
    ]
]);
?>		
			
			</div>

		</div>
	</div>
</div>
