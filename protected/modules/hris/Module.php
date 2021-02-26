<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\hris;

use app\components\TController;
use app\components\TModule;
use app\models\User;
use app\modules\hris\models\Claim;
use app\modules\hris\models\Fine;

/**
 * hris module definition class
 */
class Module extends TModule
{

    const NAME = 'hris';

    public $controllerNamespace = 'app\modules\hris\controllers';

    // public $defaultRoute = 'hris';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Hris'), '#', 'key ', Module::isAdmin(), [ // TController::addMenu(\Yii::t('app', 'Home'), '//hris', 'lock', Module::isAdmin()),
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function beforeDelete($user_id)
    {
        Claim::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
        Fine::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }

    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'hris/<id:\d+>/<title>' => 'hris/post/view',
     * // 'hris/post/<id:\d+>/<file>' => 'hris/post/image',
     * //'hris/category/<id:\d+>/<title>' => 'hris/category/type'
     *
     * ];
     * }
     */
    public static function transfer($from_user_id, $to_user_id = null, $softdelete = false)
    {
        $data = [];

        if ($softdelete) {
            $query = Claim::find()->where([
                'user_id' => $from_user_id
            ])->andWhere([
                'not in',
                'state_id',
                [
                    Claim::STATE_PAID
                ]
            ]);

            foreach ($query->each() as $claim) {
                $claim->state_id = Claim::STATE_REJECTED;
                $claim->save();
            }
        }
        return $data;
    }
}
