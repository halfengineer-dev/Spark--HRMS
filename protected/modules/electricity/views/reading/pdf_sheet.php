<?php
use yii\helpers\Html;
/** @var \app\modules\electricity\models\Meter $meter */
/** @var \app\modules\electricity\models\Reading[] $readings */
/** @var string $startDate */
/** @var string $duration */
?>

<div>
    <h3 style="text-align:center; margin:0;"><strong><u>Electricity Reading Sheet</u></strong></h3>
</div>
<br>

<table align="center" width="100%" border="1" cellspacing="0" cellpadding="5">
    <tr bgcolor="#ccc">
        <td colspan="5" align="center">
            <b>Meter Number: <?=Html::encode($meter->meter_number)?></b>
        </td>
    </tr>
    <tr bgcolor="#ccc">
        <td colspan="5" align="center">
            <b>
                <?php
                if ($duration == '1') {
                    echo date('d F Y', strtotime($startDate)) . " (" . date('l', strtotime($startDate)) . ")";
                } else {
                    echo date('d F Y', strtotime($startDate)) . " - " . date('d F Y');
                }
                ?>
            </b>
        </td>
    </tr>
    <tr style="background-color:#eee;" align="center">
        <th>Date</th>
        <th>Time</th>
        <th>Reading</th>
        <th>Remark</th>
        <th>Signature</th>
    </tr>

        <?php

        foreach ($readings as $reading) :
            ?>
            <tr align="center">
                <td><?=Html::encode($reading->date ?? '')?></td>
                <td><?=Html::encode($reading->time ?? '')?></td>
                <td><?=Html::encode($reading->value ?? '')?></td>
                <td><?=Html::encode($reading->remark ?? '')?></td>
                <td></td>
            </tr>
        <?php
        endforeach
        ;
        ?>

</table>
