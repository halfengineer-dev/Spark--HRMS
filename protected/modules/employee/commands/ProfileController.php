<?php
namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\announcement\models\Post as AnnouncementPost;
use app\modules\employee\models\Profile;

class ProfileController extends TConsoleController
{

    public $date = null;

    public $force = false;

    public function options($actionID)
    {
        return [
            'date',
            'force'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'date',
            'f' => 'force'
        ];
    }

    /**
     * create birthday post
     *
     * @return string
     */
    public function actionBirthdayPost()
    {
        self::log(__FUNCTION__ . 'Sending Birthday Mail');
        $cur_mnth_date = '-' . date('m-d');

        $query = User::find()->alias('u')
            ->active()
            ->joinWith('profile as p');
        $query->where([
            'like',
            'p.date_of_birth',
            $cur_mnth_date
        ]);

        foreach ($query->each() as $user) {
            if (! $user->isActive()) {
                continue;
            }
            $title = "Happy Birthday " . $user . ' !';
            self::log($title);
            $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/birthday.php', [
                'user' => $user
            ]);
            EmailQueue::add([
                'to' => $user->email,
                'subject' => $title,
                'html' => $message
            ], true);

            AnnouncementPost::addAnnouncement($title, $message);
        }
    }

    public function actionUserProfiles()
    {
        $query = User::find()->where([
            'in',
            'state_id',
            [
                User::STATE_DELETED
            ]
        ]);

        self::log('User Found: ' . $query->count());
        foreach ($query->each() as $user) {
            self::log('user: ' . $user);
            if ($user->profile && $user->profile->state_id != Profile::STATE_DELETED) {
                $user->profile->state_id = Profile::STATE_DELETED;
                $user->profile->save();
            }
        }

        return true;
    }

    public function actionCorrectProfile()
    {
        $query = User::find();

        foreach ($query->each() as $user) {

            $profile = $user->profile;

            if ($profile) {
                if ($profile->full_name != $user->full_name) {
                    self::log(" Name Not Macth User ID :" . $user->id . " Profile Id :" . $profile->id);
                    if ($profile->id != $profile->resume_id) {
                        self::log("Profile id" . $profile->id);
                        self::log("Profile resume_id  " . $profile->resume_id);
                    }
                }
            }
        }
    }
}

