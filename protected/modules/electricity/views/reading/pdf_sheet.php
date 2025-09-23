<?php
use yii\helpers\Html;
use app\modules\electricity\models\Reading;

/** @var string $selectedDate */
/** @var \app\modules\electricity\models\Meter $meter */
/** @var \app\modules\electricity\models\Reading[]|array $readings */
?>

<div>
    <h3 style="text-align:center; margin:0;"><strong><u>Electricity Reading Sheet</u></strong></h3>
</div>

<br>

<table align="center" width="100%" border="1" cellspacing="0" cellpadding="6">
    <tr bgcolor="#ccc">
        <td colspan="4" style="text-align:center;">
            <b>Meter Number: <?=Html::encode($meter->meter_number)?></b>
        </td>
    </tr>
    <tr bgcolor="#ccc">
        <td colspan="4" style="text-align:center;">
            <b>Date: <?=date('d F Y', strtotime($selectedDate)) . " (" . date('l', strtotime($selectedDate)) . ")"?></b>
        </td>
    </tr>
    <tr style="background-color:#eee;" align="center">
        <th width="20%">Meter ID</th>
        <th width="30%">Meter Reading</th>
        <th width="30%">Remark</th>
        <th width="20%">Signature</th>
    </tr>

    <?php
    // If readings exist, use them; otherwise, create one empty Reading for manual entry
    $rows = ! empty($readings) ? $readings : [
        new Reading()
    ];

    foreach ($rows as $reading) :
        ?>
        <tr align="center">
            <td><?=Html::encode($meter->meter_number ?? $reading->meter_id)?></td>
            <td><?=Html::encode($reading->meter_reading ?? '')?></td>
            <td><?=Html::encode($reading->remark ?? '')?></td>
            <td></td>
        </tr>
    <?php
    endforeach
    ;
    ?>
</table>
