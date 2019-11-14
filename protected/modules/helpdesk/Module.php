<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk;

use app\components\TModule;
use app\models\User;
use app\modules\helpdesk\assets\HelpdeskAsset;
use app\components\TController;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Permission;

/**
 * helpdesk module definition class
 */
class Module extends TModule
{

    const NAME = 'helpdesk';

    public $controllerNamespace = 'app\modules\helpdesk\controllers';

    public function init()
    {
        parent::init();

        if (\Yii::$app instanceof \yii\web\Application) {
            HelpdeskAsset::register(\Yii::$app->getView());
        }
        // custom initialization code goes here
    }

    public static function subNav()
    {
        return self::addMenu(\Yii::t('app', 'Helpdesk'), '#', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tickets'), '//helpdesk/ticket', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'My Tickets'), '//helpdesk/ticket/my', 'lock', User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Pending Tickets'), '//helpdesk/ticket/pending', 'lock', (User::hasDepartment('IT') || User::hasDepartment('HR'))),
            // self::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', Module::isAdmin()),
            // self::addMenu(\Yii::t('app', 'Type'), '//helpdesk/type', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Permissions'), '//helpdesk/permission', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'My Permissions'), '//helpdesk/permission/my', 'lock', User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Pending Perimissions'), '//helpdesk/permission/pending', 'lock', (User::hasDepartment('IT') || User::hasDepartment('HR')))
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'helpdesk/<id:\d+>/<title>' => 'helpdesk/post/view'
            // 'helpdesk/post/<id:\d+>/<file>' => 'helpdesk/post/image',
            // 'helpdesk/category/<id:\d+>/<title>' => 'helpdesk/category/type'
        ];
    }

    public static function transfer($from_user_id, $to_user_id = null)
    {
        $data = [];

        // / get created ticket
        $ticketCreated = Ticket::find()->where([
            'created_by_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_REJECTED
            ]
        ]);

        if ($to_user_id != null) {
            foreach ($ticketCreated->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['Ticket Created'] = $ticketCreated->count();

        // / get assigned ticket
        $ticketAssigned = Ticket::find()->where([
            'assign_to_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_REJECTED
            ]
        ]);

        if ($to_user_id != null) {
            foreach ($ticketAssigned->each() as $model) {
                $model->assign_to_id = $to_user_id;
                $model->updateAttributes([
                    'assign_to_id'
                ]);
            }
        }

        $data['Ticket Assigned'] = $ticketAssigned->count();

        // / get assigned permission
        $permissionCreated = Permission::find()->where([
            'created_by_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Permission::STATE_FIXED,
                Permission::STATE_REJECTED
            ]
        ]);

        if ($to_user_id != null) {
            foreach ($permissionCreated->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }
        $data['Permission Created'] = $permissionCreated->count();

        // / get assigned permission
        $permissionAssigned = Permission::find()->where([
            'assign_to_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Permission::STATE_FIXED,
                Permission::STATE_REJECTED
            ]
        ]);

        if ($to_user_id != null) {
            foreach ($permissionAssigned->each() as $model) {
                $model->assign_to_id = $to_user_id;
                $model->updateAttributes([
                    'assign_to_id'
                ]);
            }
        }

        $data['Permission Assigned'] = $permissionAssigned->count();

        // // delete fixed and rejected ticket and permission assigned or created

        $deleteTicket = Ticket::find()->where([
            'or',
            [
                'created_by_id' => $from_user_id
            ],
            [
                'assign_to_id' => $from_user_id
            ]
        ])->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_REJECTED
            ]
        ]);

        foreach ($deleteTicket->each() as $model) {
            $model->delete();
        }

        $deletePermission = Permission::find()->where([
            'or',
            [
                'created_by_id' => $from_user_id
            ],
            [
                'assign_to_id' => $from_user_id
            ]
        ])->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_REJECTED
            ]
        ]);

        foreach ($deletePermission->each() as $model) {
            $model->delete();
        }

        return $data;
    }
}
