<?php
use yii\helpers\Html;
/** @var $models app\modules\finance\models\Forex[] */
?>
<div style="font-family: Arial, sans-serif; color: #333; max-width: 800px; margin: 0 auto; border: 1px solid #eee; padding: 20px;">
    <div style="border-bottom: 3px solid #28a745; padding-bottom: 10px; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #2c3e50;">Active Forex Exposure Report</h2>
        <p style="font-size: 12px; color: #777;">Generated on: <?= date('Y-m-d H:i:s') ?></p>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <thead>
            <tr style="background-color: #f8f9fa; text-align: left; font-size: 13px;">
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6;">DEAL INFO</th>
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: right;">VALUATION</th>
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: right;">COMPANY</th>
                <th style="padding: 12px; border-bottom: 2px solid #dee2e6; text-align: right;">TYPE</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotal = 0;
            foreach ($models as $model): 
                $grandTotal += $model->converted_amount;
            ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px;">
                        <span style="font-weight: bold; display: block; color: #333;"><?= Html::encode($model->title) ?></span>
                        <small style="color: #888;">ID: <?= $model->deal_id ?? 'N/A' ?></small>
                    </td>
                    <td style="padding: 12px; text-align: right;">
                        <span style="font-weight: bold; color: #007bff; display: block;">
                            <?= Yii::$app->formatter->asCurrency($model->converted_amount, $model->currency->name ?? 'USD') ?>
                        </span>
                        <small style="color: #d9534f;">Taxes: <?= number_format($model->taxes, 2) ?></small>
                    </td>
                    <td style="padding: 12px; text-align: right; color: #555; font-size: 13px;">
                        <?= $model->company ?? 'N/A' ?>
                    </td>
                    <td style="padding: 12px; text-align: right;">
                        <span style="background: #e7f3ff; color: #007bff; padding: 2px 8px; border-radius: 4px; font-size: 11px;">
                            <?= $model->type ?? 'N/A' ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr style="background-color: #fdfdfe;">
                <td colspan="3" style="padding: 15px; text-align: right; font-weight: bold;">Grand Total Exposure:</td>
                <td style="padding: 15px; text-align: right; font-weight: bold; color: #28a745; font-size: 16px;">
                    <?= number_format($grandTotal, 2) ?>
                </td>
            </tr>
        </tfoot>
    </table>

    <div style="text-align: center; margin-top: 30px;">
        <a href="<?= Yii::$app->urlManager->createAbsoluteUrl(['/finance/forex/index']) ?>" 
           style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">
            Open Finance Dashboard
        </a>
    </div>
</div>