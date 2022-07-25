<?php
namespace app\modules\review\widgets;

use app\components\TBaseWidget;
use app\modules\review\models\Goal;
use app\modules\review\models\My;
use yii\helpers\Url;
use app\modules\employee\models\Package;

class ReviewPackage extends TBaseWidget
{

    public function init()
    {
        parent::init();
    }

    public function renderHtml()
    {
        $goal = Goal::find()->where([
            'state_id' => Goal::STATE_INREVIEW
        ])
            ->andWhere([
            'user_id' => \Yii::$app->user->id
        ])
            ->one();

        if ($goal) {
            if ($goal->activeMy) {
                if ($goal->activeMy->state_id == My::STATE_COMPLETED && $goal->activeMy->created_on > date('Y-m-d', strtotime('-1 months'))) {
                    $this->visible = false;
                }
            }
            if (! $goal->activeMy) {
                $this->visible = true;
            }
        }

        $revised_package = Package::find()->where([
            'state_id' => Package::STATE_APPROVED
        ])
            ->andWhere([
            'employee_id' => \Yii::$app->user->id
        ])
            ->one();

        if ($this->visible && $goal) {
            ?>

<div class="alert alert-info" style="text-align: center;">
	<h5>
		<b>Kindly submit your self feedback.</b>
	</h5>
	<a href="<?= Url::toRoute(['/review/my/add?id='.$goal->id])?>"
		class="btn btn-warning fa fa-plus"> Self Feedback </a>
</div>
<?php
        }
        if ($revised_package && ! $goal) {
            ?>

<div class="alert alert-info" style="text-align: center;">
	<h5>
		<b>Congratulations,Your review has been completed, You can check your
			salary changes.</b>
	</h5>
	<a
		href="<?= Url::toRoute(['employee/package/new-package','id'=>$revised_package->id])?>"
		class="btn btn-warning"> Review Salary </a>
</div>
<?php
        }
    }
}