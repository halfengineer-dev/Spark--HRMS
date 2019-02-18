<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\models\User;
use Yii;
use yii\web\Controller;
use yii\web\HttpException;

abstract class TBaseController extends Controller
{

    public $allowedIPs = [
        '127.0.0.1',
        '::1',
        '192.168.*.*'
    ];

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

    protected $_author = '@jiWebTech';

    // nav-left-medium';
    protected $_pageCaption = 'ProMIS.ONE - A powerful tool to recruit best candidates and build great teams.';

    protected $_pageDescription = 'ProMIS.ONE create a wonderful software platform that directly promote a commercial message to a group of people using email.';

    protected $_pageKeywords = 'ProMIS.ONE';

    public function beforeAction($action)
    {
        if (! file_exists(DB_CONFIG_FILE_PATH)) {
            if ($this->module->id != 'installer') {
                $this->redirect([
                    "/installer"
                ]);
                return false;
            }
        }
        if ('YII_ENV' == 'dev') {
            if (! $this->checkIPAccess() && ! in_array(\Yii::$app->controller->id, [
                'log',
                'candidate',
                'email-queue',
                'campaign-email'
            
            ])) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.' . Yii::$app->request->userIP));
            }
        }
        if (User::find()->count() == 0 && $this->id != 'user' && $action != 'add-admin') {
            return $this->redirect([
                '/user/add-admin'
            ]);
        }
        if (! \Yii::$app->user->isGuest) {
            $this->layout = 'main';
        }
        
        return parent::beforeAction($action);
    }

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
                'class' => 'menu-list nav-item'
            ];
            
            $item['items'] = $list;
        }
        
        return $item;
    }

    public function renderNav()
    {
        $this->nav_left = [
            
            self::addMenu(Yii::t('app', 'Dashboard'), '//dashboard/index', 'tachometer', (! User::isGuest())),
            'Review' => self::addMenu(Yii::t('app', 'HRIS'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//review/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//review/task/index', 'history', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//review/skill/index', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//review/platform/index', 'shield', (User::isAdmin()))
            
            ]),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::isManager(), [
                self::addMenu(Yii::t('app', 'Users'), '//user', 'user', (User::isManager())),
                self::addMenu(Yii::t('app', 'Feeds'), '//feed/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Files'), '//file/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Notices'), '//notice/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Pages'), '//page/index/', 'tasks', User::isManager()),
                self::addMenu(Yii::t('app', 'Company'), '//company/', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Settings'), '//setting/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Logs'), '//log/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login History'), '//login-history/', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Backup'), '//backup/', 'download', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Security'), '//security/rule/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Emails In Queue'), '//email-queue/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Currencies'), '//currency/index', 'money', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Seo manager'), '//seo/manager/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Seo analytics'), '//seo/analytics/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Seo redirect'), '//seo/redirect/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Skill'), '//pms/skill-type/index', 'graduation-cap', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Project'), '//pms/project-type/index', 'database', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//pms/task-type/index', 'tumblr-square', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Role'), '//pms/project-role/index', 'newspaper-o', (User::isAdmin()))
            
            ]),
            'PMS' => self::addMenu(Yii::t('app', 'PMS'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//pms/task/index', 'history', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//pms/skill/index', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//pms/platform/index', 'shield', (User::isAdmin()))
            
            ]),
            'HRIS' => self::addMenu(Yii::t('app', 'HRIS'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//pms/task/index', 'history', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//pms/skill/index', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//pms/platform/index', 'shield', (User::isAdmin()))
            
            ]),
            'QA' => self::addMenu(Yii::t('app', 'HRIS'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//test/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//test/task/index', 'history', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//test/skill/index', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//test/platform/index', 'shield', (User::isAdmin()))
            
            ]),
            'Reports' => self::addMenu(Yii::t('app', 'HRIS'), '#', 'database', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//report/project/index', 'file', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Task'), '//report/task/index', 'history', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Skills'), '//report/skill/index', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Platform'), '//report/platform/index', 'shield', (User::isAdmin()))
            
            ])
        
        ];
        if (yii::$app->hasModule('blog'))
            $this->nav_left[] = \app\modules\seo\Module::subNav();
        if (yii::$app->hasModule('massemailer'))
            $this->nav_left[] = \app\modules\massemailer\Module::subNav();
        if (yii::$app->hasModule('emailreader'))
            $this->nav_left[] = \app\modules\emailreader\Module::subNav();
        if (yii::$app->hasModule('wiki'))
            $this->nav_left[] = \app\modules\wiki\Module::subNav();
        if (yii::$app->hasModule('feature'))
            $this->nav_left[] = \app\modules\feature\Module::subNav();
        if (yii::$app->hasModule('fileshare'))
            $this->nav_left[] = \app\modules\fileshare\Module::subNav();
        if (yii::$app->hasModule('help'))
            $this->nav_left[] = \app\modules\help\Module::subNav();
        return $this->nav_left;
    }
}
