<?php
use app\components\TActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\electricity\models\Reading;
?>

<div class="wrapper">
    <div class="content-section">
        <div class="row">
            <div class="col-md-12">

                <!-- Filter Form -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <?php
                                $form = TActiveForm::begin([
                                    'options' => [
                                        'class' => 'row'
                                    ],
                                    'action' => Url::current(),
                                    'id' => 'electricity-form',
                                    'method' => 'GET'
                                ]);
                                ?>
                                <div class="col-md-6">
                                    <?=$form->field($model, 'reading_date')->widget(yii\jui\DatePicker::class, ['options' => ['class' => 'form-control'],'clientOptions' => ['changeMonth' => true,'changeYear' => true]])->label('Date')?>
                                </div>
                                <div class="col-md-6">
                                    <?=$form->field($model, 'meter_id')->dropDownList($model->getMeterOptions(), ['prompt' => 'Select Meter'])->label("Meter")?>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <?=Html::submitButton('OK', ['class' => 'btn btn-success btn-sm','type' => 'submit'])?>
                                </div>
                                <?php

                                TActiveForm::end();
                                ?>
                            </div>

                            <div class="col-md-4 ps-0">
                                <?php

                                if ($model->meter_id && $date) :
                                    ?>
                                    <a href="<?=Url::toRoute(['download-pdf','date' => $date,'id' => $model->meter_id])?>" class="btn btn-success vd_btn btn-sm mt-4">
                                        <i class="fa fa-download append-icon"></i> PDF
                                    </a>
                                <?php endif;

                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Electricity Sheet -->
                <div class="card">
                    <div class="card-header">Electricity Reading Sheet</div>
                    <div class="card-body">
                        <div id="page">
                            <div class="table-responsive">
                                <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table table-bordered">
                                    <tr bgcolor="#ccc">
                                        <td colspan="4" class="text-center">
                                            <b><?=$meter ? $meter->meter_number : 'All Meters'?></b>
                                        </td>
                                    </tr>
                                    <tr bgcolor="#ccc">
                                        <td colspan="4" class="text-center">
                                            <b>Date: <?=date('d F Y', strtotime($date)) . " (" . date('l', strtotime($date)) . ")"?></b>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th style="padding: 0.5rem">Meter ID</th>
                                        <th style="padding: 0.5rem">Reading</th>
                                        <th style="padding: 0.5rem">Remark</th>
                                        <th style="padding: 0.5rem">Signature</th>
                                    </tr>

                                    <?php
                                    $rows = ! empty($readings) ? $readings : [
                                        new Reading()
                                    ];
                                    foreach ($rows as $reading) :
                                        ?>
                                        <tr>
                                            <td style="padding: 0.5rem"><?=$meter->meter_number ?? $reading->meter_id?></td>
                                            <td style="padding: 0.5rem"><?=$reading->meter_reading ?? ''?></td>
                                            <td style="padding: 0.5rem"><?=$reading->remark ?? ''?></td>
                                            <td style="padding: 0.5rem"></td>
                                        </tr>
                                    <?php
                                    endforeach
                                    ;
                                    ?>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Sheet -->
            </div>
        </div>
    </div>
</div>
