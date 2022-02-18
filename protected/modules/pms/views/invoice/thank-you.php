<?php
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Trainings'),
    'url' => [
        '/training'
    ]
];
?>

<div class="wrapper">
	<div class="card">
		<div class="card-body">
			<div class="col-md-6 offset-md-3">
			<h4>Thank-You</h4>
			Transaction Id: <?= $transaction->id?>
			</div>
		</div>
	</div>
</div>

