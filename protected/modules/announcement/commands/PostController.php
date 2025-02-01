<?php
namespace app\modules\announcement\commands;

use app\components\TConsoleController;
use app\models\EmailQueue;
use app\modules\announcement\models\Post;
use app\modules\announcement\models\PostUser;

class PostController extends TConsoleController
{

    /**
     * This command is help to find your's employee's birthday dates and send greetings to the employee.
     */
    public function actionCheckEmails()
    {
        $mailQuery = EmailQueue::find()->where([
            'in',
            'state_id',
            EmailQueue::STATE_PENDING
        ]);

        $count = $mailQuery->count();

        if ($count >= 100) {

            $post = Post::find()->where([
                'state_id' => Post::STATE_PUBLISHED
            ])
                ->andwhere([
                'title' => "Emails are pending"
            ])
                ->all();

            if (empty($post)) {
                $announcement = new Post();
                $announcement->title = "Emails are pending";
                $announcement->company_id = 1;
                $announcement->type_id = 1;
                $announcement->state_id = Post::STATE_PUBLISHED;
                $announcement->is_sticky = 0;
                $announcement->end_time = date('Y-m-d', strtotime('+2 day'));
                $announcement->content = "In your email queue " . $count . " emails are pending.";
                $announcement->save();

                $postUser = new PostUser();
                $postUser->loadDefaultValues();
                $postUser->announcement_id = $announcement->id;
                $postUser->state_id = PostUser::STATE_ACTIVE;
                $postUser->save();
            }
        }
    }
}
?>