<?php
namespace app\modules\finance\widgets;

use app\components\TBaseWidget;
use app\modules\finance\models\Forex;
use yii;

class ForexActive extends TBaseWidget
{

    const STATE_ACTIVE = 1;

    public function renderHtml()
    {
        // 1. Get the Big Total for the header
        $totalConverted = Forex::find()->where([
            'state_id' => self::STATE_ACTIVE
        ])->sum('converted_amount') ?? 0;

        // 2. Select ALL fields for active deals to show in the list
        // This gives you access to every column in tbl_finance_forex
        $activeModels = Forex::find()->where([
            'state_id' => self::STATE_ACTIVE
        ])
            ->orderBy([
            'created_on' => SORT_DESC
        ])
            ->all();

        ?>
        	<?php if (!empty($activeModels)){ ?>
<div class="card shadow-sm border-0"
	style="border-radius: 12px; border-top: 4px solid #28a745 !important;">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-start mb-3">
			<div>
				<h6 class="text-muted text-uppercase small">Active Exposure Summary</h6>
				<h2 class="font-weight-bold" style="color: #2c3e50;">
                    <?= number_format($totalConverted, 2) ?>
                </h2>
			</div>
			<div class="bg-light p-2 rounded text-success">
				<i class="fa fa-money fa-2x"></i>
			</div>
		</div>

		<div class="table-responsive">
			<table class="table table-sm table-hover">
				<thead>
					<tr class="text-muted"
						style="font-size: 12px; border-bottom: 2px solid #eee;">
						<th>DEAL INFO</th>
						<th class="text-right">RAW AMOUNT</th>
						<th class="text-right">Company</th>
						<th class="text-right">Type</th>
					</tr>
				</thead>
				<tbody>
                    <?php foreach ($activeModels as $model){ ?>
                        <tr>
						<td class="py-2"><span class="d-block"><?= $model->title ?></span>
							<small class="text-muted">Deal: <?= $model->deal_id ?? 'N/A' ?></small>

						</td>
						<td class="py-2 text-right align-middle"><span
							class="font-weight-bold d-block"><?= Yii::$app->formatter->asCurrency($model->converted_amount, $model->currency->name) ?></span>
							<small class="text-muted">Taxes: <?= $model->taxes ?? '0.00' ?></small>
						</td>

						<td
							class="py-2 text-right align-middle font-weight-bold text-primary">
                                <?= $model->company ?>
                            </td>

						<td
							class="py-2 text-right align-middle font-weight-bold text-primary">
                                <?= $model->type ?>
                            </td>
					</tr>
                    <?php } ?>
                </tbody>
			</table>
		</div>
	</div>
</div>
<?php }?>
<?php
    }
}