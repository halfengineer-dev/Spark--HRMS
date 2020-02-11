<?php
namespace app\modules\review\commands;

use app\components\TConsoleController;
use app\modules\review\models\Feedback;

class FeedBackController extends TConsoleController
{

    public function actionUpdate()
    {
        $query = Feedback::find()->where([
            'state_id' => Feedback::STATE_COMPLETED
        ]);
        foreach ($query->each() as $feedback) {

            self::log('Updating feedback ' . $feedback->id);
            $feedback->rating = $feedback->getOverallRate();
            $feedback->updateAttributes([
                'rating'
            ]);
        }
    }
}

