<?php
namespace app\modules\review\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\modules\review\models\Goal;

class TimerController extends TConsoleController
{

    public function actionPendingReviews()
    {
        if ($this->force || date('l') == 'Monday') {

            self::log(' Sending Pending Reviews Summary');
            $date = date('Y-m-d');
            $query = Goal::find()->where([
                'in',
                'state_id',
                [
                    Goal::STATE_DEFINED
                ]
            ])->andwhere([
                'DATE(end_date)' => $date
            ]);

            $html = TEmailTemplateHelper::renderFile('@app/modules/review/template/pending-reviews.php', [
                'query' => $query
            ]);
            $to = Department::findByTitle('HR')->email;
            $sub = '[Report]' . "Pending Reviews Summary" . ' [ ' . $date . ' ]';
            EmailQueue::add([
                'to' => $to,
                'subject' => $sub,
                'html' => $html
            ], true);
        }
    }
}






