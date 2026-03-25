<?php
namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\modules\announcement\models\Post as AnnouncementPost;
use app\modules\attendance\models\Record;
use app\modules\employee\models\Award;
use app\modules\employee\models\HealthCard;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Roaster;
use app\modules\employee\models\SettingsForm;
use yii\console\ExitCode;

class ProfileController extends TConsoleController
{

    public $date = null;

    public $force = false;

    public function options($actionID)
    {
        return TArrayHelper::merge(parent::options($actionID), [
            'employee',
            'date',
            'force'
        ]);
    }

    public function optionAliases()
    {
        return TArrayHelper::merge(parent::optionAliases(), [
            'e' => 'employee',
            'd' => 'date',
            'f' => 'force'
        ]);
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
            if (!$user->isActive()) {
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
            // Adds Claim for Birthday Coupon
            // $user->addBirthdayClaim();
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
            if ($user->profile) {
                $user->profile->softDelete();
            }
        }

        return true;
    }

    /**
     * confirmation email
     *
     * @param number $m
     *            = 3 months
     */
    public function actionUserConfirmation($m = 3)
    {
        self::log(__FUNCTION__ . 'Sending Users Pending For Confirmation Letter');
        $query = User::find()->alias('u')
            ->joinWith('profile as p')
            ->andWhere([
                'u.state_id' => User::STATE_ACTIVE
            ])
            ->andWhere([
                '<=',
                'DATE(p.joining_date)',
                date('Y-m-d', strtotime("-$m months"))
            ])
            ->andWhere([
                'is',
                'p.probation_completed',
                null
            ]);

        if ($query->count() > 0) {
            $title = "Users Pending For Confirmation Letter" . ' !';
            $message = TEmailTemplateHelper::renderFile('@app/modules/employee/template/confirmation.php', [
                'users' => $query
            ]);
            $to = Department::findByTitle('HR')->email;
            EmailQueue::add([
                'to' => $to,
                'subject' => $title,
                'html' => $message
            ], true);
        }
    }

    public function actionExitFeedback()
    {
        $query = Relieve::find()->where([
            'not in',
            'state_id',
            [
                Relieve::STATE_CANCELLED
            ]
        ]);

        self::log('Relieve Found: ' . $query->count());
        foreach ($query->each() as $user) {
            self::log('user: ' . $user->employee);

            $user->feedback();
        }

        return true;
    }

    /**
     * Updates the meal_benefits and CTC in Employee Package
     * run only one time
     */
    public function actionAddMealCharges()
    {
        // finding active packages with meal benefit = 0 and employee joined before 01 June,2021
        $query = Package::find()->alias('p')
            ->joinWith('employee as e')
            ->where([
                'p.state_id' => Package::STATE_ACTIVE,
                'p.meal_benefits' => 0
            ])
            ->andWhere([
                'e.state_id' => Profile::STATE_ACTIVE
            ])
            ->andWhere([
                '<=',
                'DATE(e.created_on)',
                '2021-06-01'
            ]);
        self::log('Packages  Found: ' . $query->count());
        foreach ($query->each() as $package) {
            self::log($package->employee . ' (CTC- ' . $package->ctc . ' )');
            $package->meal_benefits = Package::MEAL_BENEFITS;
            $package->ctc += $package->meal_benefits;
            if (!$package->save()) {
                $package->getErrorsString();
                continue;
            }
            self::log('Updated Package: ' . $package->ctc);
        }
    }

    /**
     * State marked as Deleted for all active roasters
     */
    public function actionDeleteRoasters()
    {
        $query = User::find();
        self::log('Roasters Found: ' . $query->count());
        foreach ($query->each() as $user) {
            self::log(' user: ' . $user);
            if ($user->profile) {
                $roastersQuery = $user->profile->getRoasters();
                $count = $roastersQuery->count();
                self::log(' Roasters Count: ' . $count);
                foreach ($roastersQuery->each() as $roaster) {

                    self::log($count . ' :Roaster: ' . $roaster->id . ' [ ' . $user . ' ]');
                    if (!$roaster->isActive() && $count > 1) {

                        self::log('Deleted Roaster: ' . $roaster->id . ' [ ' . $roaster->user . ' ]');
                        $roaster->delete();
                    }

                    $count--;
                }
            }
        }
    }

    /**
     * State marked as Deleted for all active roasters
     */
    public function actionRoastersUpdate()
    {
        $query = User::find();
        self::log('Roasters Found: ' . $query->count());
        foreach ($query->each() as $user) {
            self::log(' user: ' . $user);
            if (!$user->profile) {
                continue;
            }

            $roaster = $user->profile->getCurrentRoaster();

            if ($roaster && empty($roaster->no_saturday_working)) {
                if ($user->role->rank_id == 10) {
                    self::log('Update Roaster: ' . $roaster->id . ' [ ' . $roaster->user . ' ]');
                    $roaster->no_saturday_working = 2;
                    $roaster->save();
                }

                if ($user->role->rank_id > 10) {

                    self::log('Update Roaster: ' . $roaster->id . ' [ ' . $roaster->user . ' ]');
                    $roaster->is_payable = 1;
                    $roaster->save();
                }
            }
        }
    }

    /**
     * Mark User Banned if Absent continuously from N days
     */
    public function actionAutoBan($days = 7)
    {
        $moduleSettings = new SettingsForm();

        if (!$moduleSettings->enable) {
            self::log("Module not enabled");
            return ExitCode::OK;
        }

        $users = User::find()->andWhere([
            'in',
            'state_id',
            [
                User::STATE_ACTIVE,
                User::STATE_BANNED
            ]
        ]);
        if (!empty($this->emplyee)) {
            $users->andWhere([
                'in',
                'id',
                [
                    $this->emplyee
                ]
            ]);
        }
        // ignore users having 'is_attendance_required' false in roaster
        $external_users = Roaster::findActive()->andWhere([
            'is_attendance_required' => false
        ])
            ->select('user_id')
            ->column();

        $users->andWhere([
            'not in',
            'id',
            $external_users
        ]);
        self::log('Users Found: ' . $users->count());
        foreach ($users->each() as $user) {
            self::log($user->id . ':User: ' . $user);
            $absent = [];
            $records = $user->getAttendanceRecordsUser()
            ->andWhere([
                '<',
                'day',
                date('Y-m-d')
            ])
                ->orderBy('day DESC')
                ->limit($days);

            self::log($user->id . ':User: getAttendanceRecordsUser :' . $records->count());

            foreach ($records->each() as $record) {

                self::log($user->id . ':User: AttendanceRecordsUser :' . $record);

                if ($record->isToday()) {
                    self::log('isToday true');
                    continue;
                }
                if ($record->isWeekend()) {
                    self::log('isWeekend true');
                    continue;
                }
                if ($record->state_id == Record::STATE_ABSENT) {
                    $absent[] = $record;
                    self::log('STATE_ABSENT true');
                } // set counter to 0 if Present
                else if ($record->state_id == Record::STATE_PRESENT) {
                    if (count($absent) < 2) {
                        self::log('STATE_PRESENT true');
                        break;
                    }
                }
            }
            $absent_count = count($absent);

            self::log('Absent Counts: ' . $absent_count);

            if ($absent_count >= 3) {
                if ($user->state_id != User::STATE_BANNED) {
                    $user->state_id = User::STATE_BANNED;
                    $user->updateHistory('Auto Ban after 3 days' . implode(',', $absent));
                    $user->save();
                }
            }
        }
    }

    /**
     * Creates announcement for Employee's Work anniversary
     *
     * @return string
     */
    public function actionWorkAnniversary()
    {
        self::log(__FUNCTION__ . ' Sending Work Anniversary Mail');
        $cur_mnth_date = '-' . date('m-d');

        $query = User::find()->alias('u')->joinWith('profile as p');
        $query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $query->andWhere([
            'like',
            'p.joining_date',
            $cur_mnth_date
        ]);

        foreach ($query->each() as $user) {
            $diff = date_diff(date_create($user->profile->joining_date), date_create(date('Y-m-d')));
            $years_count = $diff->y;
            $year_msg = ($years_count == 1) ? $years_count . ' Year' : $years_count . ' Years';
            $title = "Happy " . $year_msg . " Work Anniversary " . $user . ' !';
            self::log($title);
            $message = TEmailTemplateHelper::renderFile('@app/modules/employee/template/anniversary.php', [
                'user' => $user,
                'years_msg' => $year_msg
            ]);
            EmailQueue::add([
                'to' => $user->email,
                'subject' => $title,
                'html' => $message
            ], true);

            AnnouncementPost::addAnnouncement($title, $message);
        }
    }

    public function actionHealthCardExpire()
    {
        $queryCards = HealthCard::find()->andWhere([
            '<',
            'expiring_on',
            date('Y-m-d')
        ]);

        self::log('Package  getHealthCards : ' . $queryCards->count());

        foreach ($queryCards->each() as $card) {
            $card->state_id = HealthCard::STATE_DELETED;
            $card->updateHistory('Updated Insurance amount');
            $card->save();
            self::log($card . ' :Health Card expired : ' . $card->employee);
        }
    }

    public function actionHealthCardActivate()
    {
        $queryCards = HealthCard::find()->andWhere([
            '>',
            'expiring_on',
            date('Y-m-d')
        ])->andWhere([
                    'state_id' => HealthCard::STATE_INACTIVE
                ]);

        self::log('Package  getHealthCards : ' . $queryCards->count());

        foreach ($queryCards->each() as $card) {
            $card->state_id = HealthCard::STATE_ACTIVE;
            $card->updateHistory('Updated Insurance amount');
            $card->save();
            self::log($card . ' :Health Card Activated : ' . $card->employee);
        }
    }

    public function actionUpdateAwardState()
    {
        $awardsQuery = Award::find()->andWhere([
            'paid_on' => null
        ])->andWhere([
                    '<',
                    'created_on',
                    date('Y-m-d', strtotime('-1 month'))
                ]);

        self::log('Award Found in Completed State : ' . $awardsQuery->count());

        foreach ($awardsQuery->each() as $award) {
            $award->paid_on = $award->created_on;
            $award->state_id = Award::STATE_ACTIVE;
            $award->updateAttributes([
                'state_id',
                'paid_on'
            ]);
        }
    }

    /**
     * Sync User state with profile
     *
     * @return boolean
     */
    public function actionSyncUserState()
    {
        $query = User::find();

        self::log('User Sync  ' . $query->count());
        foreach ($query->each() as $user) {
            self::log('User :  ' . $user);
            $profile = $user->profile;

            if ($profile) {
                self::log('Profile State change  ' . $user);
                $profile->state_id = $user->state_id;

                $profile->updateAttributes([
                    'state_id'
                ]);
            }
        }

        return true;
    }

    /**
     * Sync probation for user on complete
     *
     * @return string
     */
    public function actionProbationComplete()
    {
        // Find profiles whose probation_till date is older than 6 months
        $profiles = Profile::find()->where([
            '<=',
            'DATE_ADD(probation_till, INTERVAL 6 MONTH)',
            date('Y-m-d')
        ]);

        self::log('Profiles found to mark probation complete: ' . $profiles->count());

        foreach ($profiles->each() as $profile) {
            if (!isset($profile->probation_completed)) {
                $profile->probation_completed = date('Y-m-d', strtotime($profile->probation_till . ' +6 months'));
                $profile->updateAttributes([
                    'probation_completed'
                ]);
            }
        }

        self::log('Probation completion process finished successfully.');
    }
}

