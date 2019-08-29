<?php
use yii\jui\Tabs;

?>
<div class="wrapper">
	<div class="user-index">
		<div class=" panel ">

			<div class="task-index panel-body">
				<h3>
<?php echo Yii::t('app','Balance Sheet Report');?>
</h3>

			</div>

		</div>
		<div class="panel panel-margin">
			<div class="panel-body">
			<div class="balance-sheet-tab">
			<div class="row ">
    			<div class="col-md-12">
    				<div class="well pull-right extended-summary">
                    		Total Expense: <?php echo $total['expense'];?><br>
                    		Total Income: <?php echo $total['income'];?><br>
                    		Total Invoiced: <?php echo $total['gross'];?><br>
                    		Total Projects Projection: <?php echo $total['project'];?><br>
    				</div>
    			</div>

			</div>
		
			<?php

echo Tabs::widget([
    'items' => [
        [
            'label' => 'Chart',
            'content' => $this->render('chart',[
                'new_project' => $new_project,
                'gross_income' => $gross_income,
                'income' =>$income,
                'expense' =>$expense,
                'projected_projects' =>$projected_projects,
                'projected_income' =>$projected_income,
                'projected_expenses' => $projected_expenses
            ])
        ],
        [
            'label' => 'Grid',
            'content' => $this->render('grid',[
                'items' => $items
            ]),
            
        ]
    ]
]);
?>		
</div>
	</div>
			<div class="panel">
				<div class="panel-body"></div>
			</div>


		</div>
	</div>
</div>
