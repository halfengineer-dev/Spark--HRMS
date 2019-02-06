<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\models\Project;
use app\models\User;
use app\modules\security\models\Rule;
use Yii;
use yii\web\Controller;

class TBaseController extends Controller
{

    public $layout = '//guest-main';

    public $menu = [];

    public $top_menu = [];

    public $side_menu = [];

    public $user_menu = [];

    public $tabs_data = null;

    public $tabs_name = null;

    public $dryRun = false;

    public $assetsDir = '@webroot/assets';

    public $ignoreDirs = [];

    public $nav_left = [];

    protected $_author = '@ToXSL';
    // nav-left-medium';
    protected $_pageCaption = '';

    protected $_pageDescription = '';

    protected $_pageKeywords = '';

    public static function addmenu($label, $link, $icon, $visible = null, $list = null)
    {
        if (! $visible)
            return null;
        $item = [
            'label' => '<i
							class="fa fa-' . $icon . '"></i> <span>' . $label . '</span>',
            'url' => [
                $link
            ]
        ];
        if ($list != null) {
            $item['options'] = [
                'class' => 'menu-list'
            ];
            
            $item['items'] = $list;
        }
        
        return $item;
    }

    public function renderNav()
    {
        $this->nav_left = [
            self::addMenu(Yii::t('app', 'Dashboard'), '//dashboard/index', 'tachometer', (! User::isGuest())),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::isManager(), [
                self::addMenu(Yii::t('app', 'Pages'), '//page/index', 'user', (User::isManager())),
                self::addMenu(Yii::t('app', 'SEO'), '//seo', 'check', (User::isManager()))
            ]),
            'Projects' => self::addMenu(Yii::t('app', 'My'), '#', 'user', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//project/index', 'database', (User::isUser())),
                self::addMenu(Yii::t('app', 'Tasks'), '//task/index', 'tumblr-square', (User::isUser()))
            ])
            
            // self::addMenu(Yii::t('app', 'Share Files'), '//file/share', 'tachometer', (! User::isGuest())),
        
        ];
        if (yii::$app->hasModule('fileshare'))
            $this->nav_left[] = \app\modules\fileshare\Module::subNav();
        if (yii::$app->hasModule('blog'))
            $this->nav_left[] = \app\modules\blog\Module::subNav();
        if (yii::$app->hasModule('support')) {
            $this->nav_left[] = \app\modules\support\Module::subNav();
        }
        if (yii::$app->hasModule('wiki'))
            $this->nav_left[] = \app\modules\wiki\Module::subNav();
        
        if (yii::$app->hasModule('security'))
            $this->nav_left[] = \app\modules\security\Module::subNav();
        
        return $this->nav_left;
    }

    public function actionAjaxView($view, $id)
    {
        $model = Project::find()->where([
            'id' => $id
        ])->one();
        echo $this->renderPartial('/project/' . $view, [
            'model' => $model
        ], false, true);
    }

    public function beforeAction($action)
    {
        if (! Rule::securityCheck())
            return false;
        
        if (! Yii::$app->user->isGuest) {
            if (Yii::$app->user->isAdminMode)
                $this->layout = 'admin-main';
            else
                $this->layout = 'main';
        }
        return parent::beforeAction($action);
    }

    public function renderAdminNav()
    {
        $this->nav_left = [
            self::addMenu(Yii::t('app', 'Dashboard'), '//admin/dashboard/index', 'tachometer', User::isAdmin()),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::isAdmin(), [
                self::addMenu(Yii::t('app', 'Users'), '//admin/user/index', 'user', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Feeds'), '//admin/feed/index', 'tasks', User::isAdmin()),
                // self::addMenu(Yii::t('app', 'Backups'), '//backup', 'download', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Logs'), '//admin/log/index', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login Histories'), '//admin/login-history/index', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Settings'), '//admin/setting/index', 'gear', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Emails In Queue'), '//admin/email-queue/index', 'envelope', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Currencies'), '//admin/currency/index', 'money', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Social'), '//social/admin/provider/index', 'retweet', (User::isAdmin()))
            ]),
            'Projects' => self::addMenu(Yii::t('app', 'Projects'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//admin/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//admin/task/index', 'history', (User::isAdmin()))
            
            ]),
            'Manage Types' => self::addMenu(Yii::t('app', 'Manage Types'), '#', 'file', User::isManager(), [
                self::addMenu(Yii::t('app', 'Project'), '//admin/project-type/index', 'database', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//admin/task-type/index', 'tumblr-square', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Role'), '//admin/project-role/index', 'newspaper-o', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//admin/platform/index', 'shield', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skill'), '//admin/skill-type/index', 'graduation-cap', (User::isAdmin()))
            
            ]),
            'Manage Content' => self::addMenu(Yii::t('app', 'Manage Content'), '#', 'align-justify', User::isManager(), [
                self::addMenu(Yii::t('app', 'Contacts'), '//admin/contact/index', 'phone', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Pages'), '//admin/page/index', 'user', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//admin/skill/index', 'retweet', (User::isAdmin()))
            ])
        
        ];
        
        if (yii::$app->hasModule('emailreader'))
            $this->nav_left[] = \app\modules\emailreader\Module::subNav();
        
        if (yii::$app->hasModule('blog'))
            $this->nav_left[] = \app\modules\blog\Module::subNav();
        
        if (yii::$app->hasModule('seo'))
            $this->nav_left[] = \app\modules\seo\Module::subNav();
        
        if (yii::$app->hasModule('massemailer'))
            $this->nav_left[] = \app\modules\massemailer\Module::subNav();
        
        if (yii::$app->hasModule('backup'))
            $this->nav_left[] = \app\modules\backup\Module::subNav();
        
        if (yii::$app->hasModule('support'))
            $this->nav_left[] = \app\modules\support\Module::subNav();
        
        if (yii::$app->hasModule('wiki'))
            $this->nav_left[] = \app\modules\wiki\Module::subNav();
        
        if (yii::$app->hasModule('fileshare'))
            $this->nav_left[] = \app\modules\fileshare\Module::subNav();
        
        if (yii::$app->hasModule('security'))
            $this->nav_left[] = \app\modules\security\Module::subNav();
        
        return $this->nav_left;
    }
}
