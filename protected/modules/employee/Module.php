<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee;

use app\components\TController;
use app\components\TModule;
use app\models\User;
use app\modules\employee\models\Address;
use app\modules\employee\models\Award;
use app\modules\employee\models\Attributes;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Bank;
use app\modules\employee\models\Designation;
use app\modules\employee\models\Document;
use app\modules\employee\models\Education;
use app\modules\employee\models\Family;
use app\modules\employee\models\Fitness;
use app\modules\employee\models\HealthCard;
use app\modules\employee\models\Identity;
use app\modules\employee\models\Reference;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Skill;
use app\modules\employee\models\Warning;
use app\modules\employee\models\WorkHistory;
use app\modules\employee\models\Profile;

/**
 * employee module definition class
 */
class Module extends TModule
{

    const NAME = 'employee';

    public $controllerNamespace = 'app\modules\employee\controllers';

    //public $defaultRoute = 'profile';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Employees'), '#', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//employee', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Profile'), '//employee/profile', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Address'), '//employee/address', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Designation'), '//employee/designation', 'lock', Module::isAdmin()),
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'employee/<id:\d+>/<title>' => 'employee/profile/view'
            // 'employee/post/<id:\d+>/<file>' => 'employee/post/image',
            // 'employee/category/<id:\d+>/<title>' => 'employee/category/type'
        
        ];
    }
    public static function beforeDelete($user_id)
    {
        Profile::deleteRelatedAll([
            'id' => $user_id
        ]);
        AwardType::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
        Designation::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }
    
}
