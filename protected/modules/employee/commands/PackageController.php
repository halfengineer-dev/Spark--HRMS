<?php
namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\modules\employee\models\Package;

class PackageController extends TConsoleController
{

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

