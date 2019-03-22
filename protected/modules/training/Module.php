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
        return TController::addMenu(\Yii::t('app', 'Trainings'), '#', 'retweet', User::isUser(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//training', 'home', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Sessions'), '//training/session', 'plug', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Attendees'), '//training/attendee', 'graduation-cap', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Feedback'), '//training/feedback', 'database', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Skills'), '//training/skill', 'lock', User::isUser()),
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
