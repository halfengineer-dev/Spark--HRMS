<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\announcement;

use app\components\TController;
use app\components\TModule;
use app\modules\announcement\models\PostUser;

/**
 * announcement module definition class
 */
class Module extends TModule
{

    const NAME = 'announcement';

    public $controllerNamespace = 'app\modules\announcement\controllers';

    // public $defaultRoute = 'announcement';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Announcement'), '#', 'key ', Module::isAdmin(), [ // TController::addMenu(\Yii::t('app', 'Home'), '//announcement', 'lock', Module::isAdmin()),
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'announcement/<id:\d+>/<title>' => 'announcement/post/view',
     * // 'announcement/post/<id:\d+>/<file>' => 'announcement/post/image',
     * //'announcement/category/<id:\d+>/<title>' => 'announcement/category/type'
     *
     * ];
     * }
     */
    
    public static function beforeDelete($user_id)
    {
        PostUser::deleteRelatedAll([
            'user_id' => $user_id
        ]);
    }
}
