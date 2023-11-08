<?php
use app\components\grid\TGridView;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\payroll\models\FinancialYear;
use app\modules\payroll\models\Verification;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;
/**
 *
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var app\modules\attendance\models\search\Record $searchModel
 */
?>
<div class="tab-content">
	<div id="leavetab" class=" tab-pane fade active in">
		<div class="card">
			<div class="card-body">

<?php Pjax::begin(['id'=>'attendance-pjax-grid']); ?>
    <?php

    echo TGridView::widget([
        'id' => 'attendance-grid-view',
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'enableRowClick' => false,
        'columns' => [
            'id',
            'full_name',
            [
                'label' => 'Sick',
                'value' => function ($data) use ($date) {
                    return Record::getSickRecordCount($data->id, $date);
                }
            ],
            [
                'label' => 'Absent',
                'value' => function ($data) use ($date) {
                    return Record::getRecordCount($data->id, Record::STATE_ABSENT, $date);
                }
            ],
            [
                'label' => 'Leave',
                'value' => function ($data) use ($date) {
                    return Record::getRecordCount($data->id, Record::STATE_LEAVE, $date);
                }
            ]
        ]
    ]);
    ?>
<?php Pjax::end(); ?>
                                           
   </div>
		</div>
	</div>
</div>
