<?php
use app\components\TActiveForm;
use app\modules\company\models\Company;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\jui\Tabs;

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
		<div class=" panel ">
			<header class="panel-heading head-border"> <?php echo Yii::t('app','Balance Sheet Report');?> </header>
			<div class="task-index panel-body">
				<div class=" row mb-20">
							 <?php
        $form = TActiveForm::begin([
            'method' => "GET"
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
		
<?php TActiveForm::end(); ?>


				</div>
				
			<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Chart',
            'content' => $this->render('_chart', [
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
