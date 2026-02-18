<?php
use app\components\TActiveForm;
use yii\helpers\Html;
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
            <header class="card-header"> <?php echo Yii::t('app', 'Balance Sheet Report'); ?> </header>
            <div class="task-index card-body">
                <div class="mb-20">
                    <?php
                    $form = TActiveForm::begin([
                        'method' => "GET",
                        'action' => Url::toRoute([
                            'report'
                        ]),
                        'options' => [
                            'class' => 'row'
                        ]
                    ]);
                    ?>

                    <div class="col-sm-3">
                        <label>Select Year</label>
                        <?php
                        echo Html::dropDownList('years', Html::encode($years), $yearsList, [
                            'prompt' => 'Last 12 Months',
                            'class' => 'form-control',
                            'onchange' => 'this.form.submit()'
                        ]);
                        ?>
                    </div>
                    <?php TActiveForm::end(); ?>
                </div>
                <?php
                echo $this->render('_chart', [
                    'months' => $asc_months,
                    'request_count' => $request_count,
                    'expense_total' => $expense_total,
                    'booking_total' => $booking_total,
                    'accomodation_total' => $accomodation_total,
                    'event_total' => $event_total,
                    'currency_data' => $currency_data
                ]);
                ?>

                <?php
                echo $this->render('_grid', [
                    'items' => $items
                ]);
                ?>
            </div>

        </div>
    </div>
</div>