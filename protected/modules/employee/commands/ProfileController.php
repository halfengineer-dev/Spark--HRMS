<?php
namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\modules\announcement\models\Post as AnnouncementPost;
use app\modules\attendance\models\Record;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Roaster;
use yii\helpers\VarDumper;
use app\modules\employee\models\HealthCard;
use app\modules\employee\models\Award;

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
            // Adds Claim for Birthday Coupon
            $user->addBirthdayClaim();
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
            'in',
            'u.state_id',
            [
                User::STATE_ACTIVE
            ]
        ])
            ->andWhere([
            '=',
            'DATE(p.joining_date)',
            date('Y-m-d', strtotime("-$m months"))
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
            if (! $package->save()) {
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
                    if (! $roaster->isActive() && $count > 1) {

                        self::log('Deleted Roaster: ' . $roaster->id . ' [ ' . $roaster->user . ' ]');
                        $roaster->delete();
                    }

                    $count --;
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
            if (! $user->profile) {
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
        $users = User::findActive();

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
            $absent_count = 0;
            $records = $user->getAttendanceRecordsUser()
                ->andWhere([
                'not in',
                'DAYNAME(day)',
                [
                    'Saturday',
                    'Sunday'
                ]
            ])
                ->orderBy('id ASC')
                ->limit($days);
            foreach ($records->each() as $record) {
                if ($record->state_id == Record::STATE_ABSENT) {
                    $absent_count ++;
                } // set counter to 0 if Present
                else if ($record->state_id == Record::STATE_PRESENT) {
                    $absent_count = 0;
                }
            }
            self::log('Absent Counts: ' . $absent_count);
            if ($absent_count >= 3) {
                $user->state_id = User::STATE_BANNED;
                $user->updateHistory('Auto Ban after 3 days');
                $user->save();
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

    public function actionInsurance($m = null)
    {
        if ($m === null) {
            $m = \Yii::$app->settings->insurance_cost_per_card;
            if ($m == 0) {
                $m = 400; // default
                \Yii::$app->settings->insurance_cost_per_card = $m;
            }
        }
        $query = Profile::find()->alias('p')->where([
            'p.state_id' => Package::STATE_ACTIVE
        ]);
        self::log('Packages  Found: ' . $query->count());
        foreach ($query->each() as $employee) {
            self::log('Package  checking : ' . $employee);
            $count = $employee->getActiveHealthCards()->count();

            $package = $employee->getCurrentPackage();
            if ($package == null) {
                self::log('Package  NOT Found: ' . $employee);
                continue;
            }
            $package->insurance = $m * $count;
            $package->calculateInHand();
            $package->updateHistory('Updated Insurance amount');
            $package->save();
            self::log($package->insurance . ' :Package  updated : ' . $employee);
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
     * Packages Auto accepted after seven days
     */
    public function actionAcceptPackages()
    {
        $query = Package::find()->where([
            'state_id' => Package::STATE_APPROVED
        ])->andWhere([
            '<',
            'created_on',
            date('Y-m-d', strtotime('-7 days'))
        ]);

        self::log('Packages Found: ' . $query->count());

        foreach ($query->each() as $package) {
            $package->state_id = Package::STATE_ACTIVE;
            $package->updateHistory('AI Accepted after 7 days.');
            $package->save();
        }
    }
}

