<?php
namespace app\modules\ytd\commands;

use app\components\TConsoleController;
use app\models\User;
use app\modules\employee\models\Package;
use app\modules\ytd\models\Tax;

class TaxController extends TConsoleController
{

    public function actionCalculate()
    {
        self::log(__FUNCTION__);
        $query = User::findActive()->andWhere([
            '!=',
            'role_id',
            User::ROLE_ADMIN
        ]);
        foreach ($query->each() as $user) {
            self::log('Processing User: ' . $user->full_name);
            $package = $user->getEmployeePackages()
                ->andWhere([
                'state_id' => Package::STATE_ACTIVE
            ])
                ->one();
            if ($package) {
                self::log('Package Found: ' . $package->id);
                Tax::calculateTax($package->id);
            }
        }
    }
}
?>
    