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

class PackageController extends TConsoleController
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

    public function actionInsurance($m = null)
    {
        if ($m === null) {
            $m = \Yii::$app->settings->insurance_cost_per_card;
            self::log($m);
            if ($m == 0) {
                $m = 500; // default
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
            self::log(' count :  '.$count);
            $package = $employee->getCurrentPackage();
            if ($package == null) {
                self::log('Package  NOT Found: ' . $employee);
                continue;
            }
            if ( $count == 0 )
            {
                // soon will be issued cards
                $count = 1;
            }
            $package->insurance = $m * $count;
            $package->calculateInHand();
            $package->updateHistory('Updated Insurance amount');
            $package->save();
            self::log($package->insurance . ' :Package  updated : ' . $employee);
        }
    }

    /**
     * Updates the meal_benefits and CTC in Employee Package
     * run only one time
     */
    public function actionUpdateOldPending()
    {
        // finding active packages with meal benefit = 0 and employee joined before 01 June,2021
        $query = Package::find()->alias('p')
            ->joinWith('employee as e')
            ->where([
            'p.state_id' => Package::STATE_ACTIVE
        ])
            ->andWhere([
            'in',
            'e.state_id',
            [
                Profile::STATE_ACTIVE
            ]
        ]);
        self::log('Packages  Found: ' . $query->count());
        foreach ($query->each() as $package) {

            if ($package->meal_benefits == 1500) {
                self::log($package . ' Old:' . $package->gross);
                $package->gross += $package->meal_benefits;
                $package->calculateSalary(true);
                self::log($package . ' New:' . $package->gross);

                if ($this->force) {
                    $package->save();
                }
            }
        }
    }

    /**
     * Packages Auto accepted after seven days
     */
    public function actionAutoAccept()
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

