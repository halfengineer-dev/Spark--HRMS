<?php
namespace app\modules\review\commands;

use app\components\TConsoleController;
use app\modules\review\models\Feedback;
use app\models\User;
use app\models\EmailQueue;

class RatingController extends TConsoleController
{

    /**
     * Auto approve after 15 days
     */
    public function actionApprove()
    {
        $query = Feedback::find()->where([
            'state_id' => Feedback::STATE_PENDING_HR_REVIEW
        ])->andWhere([
            '<',
            'DATE(created_on)',
            date('Y-m-d', strtotime('-15 days'))
        ]);

        foreach ($query->each() as $feedback) {
            if ($feedback->rating >= 5) {
                $feedback->state_id = feedback::STATE_COMPLETED;
                $feedback->updateAttributes([
                    'state_id'
                ]);
            }
        }
    }
}

?>