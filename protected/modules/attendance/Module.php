<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance;

use app\components\TModule;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;

/**
 * attendance module definition class
 */
class Module extends TModule
{

    const NAME = 'attendance';

    public $controllerNamespace = 'app\modules\attendance\controllers';

    // public $defaultRoute = 'attendance';
    public static function subNav()
    {
        return self::addMenu(\Yii::t('app', 'Attendance'), '#', 'key ', Module::isAdmin(), [
            self::addMenu(\Yii::t('app', 'Home'), '//attendance/', 'lock', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Access-Cards'), '//attendance/access-card', 'file', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Events'), '//attendance/event', 'lock', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Holidays'), '//attendance/holiday', 'lock', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Records'), '//attendance/record', 'lock', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Machines'), '//attendance/machine', 'lock', Module::isAdmin()),
            self::addMenu(\Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'attendance/<id:\d+>/<title>' => 'attendance/post/view'
            // 'attendance/post/<id:\d+>/<file>' => 'attendance/post/image',
            // 'attendance/category/<id:\d+>/<title>' => 'attendance/category/type'
        ];
    }

    public static function beforeDelete($user_id)
    {
        Record::deleteRelatedAll([
            'user_id' => $user_id
        ]);

        LeaveRequest::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);

        Event::deleteRelatedAll([
            'user_id' => $user_id
        ]);
    }

    public static function transfer($from_user_id, $to_user_id = null)
    {
        $data = [];
        // /deleting all attendance record of the user deleting
        $records = Record::find()->where([
            'user_id' => $from_user_id
        ]);

        foreach ($records->each() as $record) {
            $record->delete();
        }

        $data['Attendance Records'] = $records->count();
        // / deleting all events of the user deleting

        $events = Event::find()->where([
            'user_id' => $from_user_id
        ]);

        foreach ($events->each() as $event) {
            $event->delete();
        }

        // / deleting all leave request of the user deleting

        $leaves = LeaveRequest::find()->where([
            'created_by_id' => $from_user_id
        ]);

        foreach ($leaves->each() as $leave) {
            $leave->delete();
        }

        $data['Attendance Events'] = $events->count();

        return $data;
    }
}
