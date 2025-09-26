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


                            <!-- Duration Tabs -->
                            <div class="col-md-6">
                                <ul class="nav nav-tabs mb-3">
                                    <li class="<?=$duration == '1' ? 'active' : ''?>">
                                        <a href="<?=Url::to(['sheet','meter_id' => $meter->id,'duration' => '1'])?>">Daily</a>
                                    </li>
                                    <li class="<?=$duration == '30' ? 'active' : ''?>">
                                        <a href="<?=Url::to(['sheet','meter_id' => $meter->id,'duration' => '30'])?>">Last 30 Days</a>
                                    </li>
                                    <li class="<?=$duration == '365' ? 'active' : ''?>">
                                        <a href="<?=Url::to(['sheet','meter_id' => $meter->id,'duration' => '365'])?>">Last 365 Days</a>
                                    </li>
                                </ul>
                            </div>

                            <div class="col-md-12 my-2 text-end">
                                <?php

                                if ($meter->id) :
                                    ?>
                                    <a href="<?=Url::toRoute(['download-pdf','meter_id' => $meter->id,'duration' => $duration])?>"
                                       class="btn btn-success vd_btn btn-sm mt-2">
                                        <i class="fa fa-download append-icon"></i> PDF
                                    </a>
                                <?php endif;

                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Electricity Sheet Table -->
                <div class="card">
                    <div class="card-header text-center">Electricity Reading Sheet</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0" cellpadding="5">
                                <tr bgcolor="#ccc">
                                    <td colspan="5" class="text-center">
                                        <b><?=$meter ? $meter->meter_number : 'All Meters'?></b>
                                    </td>
                                </tr>
                          <tr bgcolor="#ccc">
    <td colspan="4" class="text-center">
        <b>
<?php
if ($startDate == $endDate) {
    echo date('d F Y', strtotime($startDate)) . " (" . date('l', strtotime($startDate)) . ")";
} else {
    echo date('d F Y', strtotime($startDate)) . " - " . date('d F Y', strtotime($endDate));
}
?>

        </b>
    </td>
</tr>
                             <tr style="background-color:#eee;" align="center">
        <th width="15%">Date</th>
        <th width="10%">Time</th>
        <th width="35%">Reading</th>
        <th width="30%">Remark</th>
        <th width="10%">Signature</th>
    </tr>


                                    <?php

                                    foreach ($readings as $reading) :
                                        ?>
                                        <tr>
                                            <td><?=$reading->date ?? ''?></td>
                                            <td><?=$reading->time ?? ''?></td>
                                            <td><?=$reading->value ?? ''?></td>
                                            <td><?=$reading->remark ?? ''?></td>
                                            <td></td>
                                        </tr>
                                    <?php
                                    endforeach
                                    ;
                                    ?>

                            </table>
                        </div>
                    </div>
                </div>
                <!-- End Sheet -->

            </div>
        </div>
    </div>
</div>
