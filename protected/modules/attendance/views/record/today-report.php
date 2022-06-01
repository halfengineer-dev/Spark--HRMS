<?php
use app\components\TActiveForm;
use yii\helpers\Url;
use yii\helpers\Html;

$this->params['breadcrumbs'][] = [
    'label' => Yii::t('app', 'Records'),
    'url' => [
        'index'
    ]
];
$this->params['breadcrumbs'][] = Yii::t('app', 'Todays Attendance Report');
;
?>

<div class="wrapper">
	<div class="content-section">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">Attendance Sheet</div>
					<div class="card-body">
					<div class="row">
					<div class="col-md-3">
                         <?php
                        $form = TActiveForm::begin([
                            'id' => 'my-submit-form',
                            'enableAjaxValidation' => false
                        ]);
                        echo $form->field($model, 'company_id')
                            ->dropDownList($model->getCompanyDropdown())
                            ->label("Company")?>
                            </div>
                        <?php
                        TActiveForm::end();
                        ?>
					</div>
						<a
							href="<?php

    echo Url::toRoute([
        'today',
        'company_id' => $company_id,
        'email' => Yii::$app->user->identity->email
    ])?>"
							class="btn btn-xs btn-success pull-right"><i
							class="fa fa-envelope"></i> Email </a>

						 <?php

    echo $output;
    ?>
					</div>
				</div>



			</div>
		</div>
	</div>
</div>
<script>
$('#record-company_id').on('change', function (e) {
    var optionSelected = $("option:selected", this);
    var valueSelected = this.value;
    var newUrl = "<?php

    echo Url::toRoute([
        'record/today?company_id='
    ])?>"+valueSelected;
    window.location.href = newUrl;
});
</script>