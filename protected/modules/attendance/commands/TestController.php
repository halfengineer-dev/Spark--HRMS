<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\commands;

use app\components\TConsoleController;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;

class TestController extends TConsoleController
{

    /**
     * Test the apps added
     */
    public function actionEvent($id = null)
    {
        $gate = null;
        if ($id) {
            $gate = Machine::findActive()->cache()
                ->andWhere([
                'id' => $id
            ])
                ->one();
        }

        if (empty($gate)) {

            // testing perpose only
            $gate = Machine::findActive()->one();
        }
        $query = Event::find()->orderBy('id DESC');
        $query->andWhere([
            'machine_event_id' => $gate->id
        ]);
        $event = $query->one();
        if ($event) {
            $gate->notifyGate($event->id);
        }
        return 0;
    }
}

