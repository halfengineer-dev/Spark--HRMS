<?php
namespace app\modules\overtime\commands;

use app\components\TConsoleController;
use app\modules\overtime\models\Record;

class EmployeeController extends TConsoleController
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
     * auto create weekend data
     *
     * @return boolean
     */
    public function actionAuto()
    {
        self::log(__FUNCTION__ . 'Sync All weekend work');
        if (! $this->force && ! date('l') == 'Monday') {
            self::log(__FUNCTION__ . 'Nothing to do ');
            return;
        }

        $query = Record::find()->where([
            'in',
            'state_id',
            [
                Record::STATE_ACTIVE
            ]
        ]);
        $query->andWhere([
            '<',
            'date',
            date('Y-m-d')
        ]);

        self::log(' Found: ' . $query->count());

        foreach ($query->each() as $record) {
            self::log('record: ' . $record);
            $record->state_id = Record::STATE_COMPLETED;
            $record->save();
        }

        $dayNextSat = date('Y-m-d', strtotime('+5 days '));
        Record::addNew($dayNextSat);

        return true;
    }
}

