<?php
namespace app\modules\employee\commands;

use app\components\TConsoleController;
use app\modules\employee\models\Roaster;

class RoasterController extends TConsoleController
{

    public function actionUpdateRoasters()
    {
        $query = Roaster::find()->where([
            'in',
            'state_id',
            [
                Roaster::STATE_ACTIVE
            ]
        ]);
        $query->andWhere([
            '=',
            'date(created_on)',
            date('Y-m-d', strtotime("+6 months"))
        ]);

        foreach ($query->each() as $roaster) {
            self::log('Roasters: ' . $roaster);
            if ($roaster->state_id != Roaster::STATE_DELETED) {
                $roaster->state_id = Roaster::STATE_DELETED;
                $roaster->save();
            }
        }
        return true;
    }
}

