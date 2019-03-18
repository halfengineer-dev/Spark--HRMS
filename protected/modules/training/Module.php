<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\training;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * training module definition class
 */
class Module extends TModule
{
    const NAME = 'training';

    public $controllerNamespace = 'app\modules\training\controllers';
	
	//public $defaultRoute = 'training';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Trainings'), '#', 'retweet', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//training', 'home', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Sessions'), '//training/session', 'plug', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Attendees'), '//training/attendee', 'graduation-cap', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Feedback'), '//training/feedback', 'database', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Skills'), '//training/skill', 'lock', Module::isAdmin()),
        ]);
    }
   
    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
 
    
   /* public static function getRules()
    {
        return [
            
            'training/<id:\d+>/<title>' => 'training/post/view',
           // 'training/post/<id:\d+>/<file>' => 'training/post/image',
           //'training/category/<id:\d+>/<title>' => 'training/category/type'
        
        ];
    }
    */
    
}
