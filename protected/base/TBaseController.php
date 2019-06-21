<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\base;

use app\models\User;
use Yii;
use yii\web\Controller;
use yii\web\HttpException;
use yii\helpers\ArrayHelper;
use yii\helpers\VarDumper;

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
        $nav_left = [
            'Dashboard' => self::addMenu(Yii::t('app', 'Dashboard'), '#', 'dashboard', User::isUser(), [
                self::addMenu(Yii::t('app', 'Developer'), '//dashboard/index', 'tachometer', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'IT'), '//dashboard/it', 'tachometer', User::isAdmin()),
                self::addMenu(Yii::t('app', 'BDE'), '//dashboard/bde', 'tachometer', User::isAdmin()),
                self::addMenu(Yii::t('app', 'HR'), '//dashboard/hr', 'tachometer', User::isAdmin()),
           ]),
            'MY' => self::addMenu(Yii::t('app', 'MY'), '#', 'user', User::isUser(), [
                self::addMenu(Yii::t('app', 'Rejected Project Status'), '//pms/project-status/rejected', 'ban', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Rejected Daily Status'), '//user-status/rejected', 'ban', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Project Status'), '//pms/project-status', 'check-square', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Daily Status'), '//user-status', 'check-square-o', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Team TODO'), '//pms/team/todo', 'pencil', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Team Project Status'), '//pms/team/project-status', 'check-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Team User Status'), '//pms/team/user-status', 'check-square-o', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Team Timers'), '//pms/report/timer', 'clock-o', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Team Goal'), '//review/default/teamReview', 'flag', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calender-o', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Reviews'), '//review/goal/my', 'flag', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Tickets'), '//support/ticket', 'ticket', (! User::isGuest())),
            ]),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::isManager(), [
                self::addMenu(Yii::t('app', 'Users'), '//user', 'user', User::isManager()),
                self::addMenu(Yii::t('app', 'Feeds'), '//feed/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Files'), '//file/index/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Notices'), '//notice/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Pages'), '//page/index/', 'tasks', User::isManager()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/post', 'blog', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/post/index/', 'poll', User::isManager()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/index/', 'tasks', User::isManager()),
                self::addMenu(Yii::t('app', 'Settings'), '//setting/index/', 'cog', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Logger'), '//logger/log/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login History'), '//login-history/', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Backup'), '//backup/', 'download', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Security'), '//security/rule/', 'retweet', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Emails'), '//email-queue/', 'retweet', (! User::isGuest()))
            ]),
            'ManageTypes' => self::addMenu(Yii::t('app', 'Manage Types'), '#', 'tasks', User::isManager(), [
                self::addMenu(Yii::t('app', 'Users'), '//user-role', 'user', User::isManager()),
                self::addMenu(Yii::t('app', 'Department'), '//department', 'user', User::isManager()),
                self::addMenu(Yii::t('app', 'Companies'), '//company', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Skill'), '//skill/type/index', 'graduation-cap', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Project'), '//pms/project-type/index', 'database', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Task'), '//pms/task-type/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/category/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Poll'), '//poll/type/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/category/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Award'), '//employee/award-type/index', 'king', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Expense'), '//finance/expense/type', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income/type', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Asset'), '//asset/type/index', 'tasks', User::isManager()),
                self::addMenu(\Yii::t('app', 'QA Types'), '//qa/type', 'lock', User::isUser())
            ])
        ];
        if (yii::$app->hasModule('pms')) {
            $nav_left['pms'] = self::addMenu(\Yii::t('app', 'PMS'), '#', 'key ', User::isUser(), [
                self::addMenu(\Yii::t('app', 'Home'), '//pms', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Projects'), '//pms/project', 'th-list', User::isManager()),
                self::addMenu(\Yii::t('app', 'Projects'), '//pms/project/my-projects', 'th-list', User::isUser()&& !User::isManager()),
                self::addMenu(\Yii::t('app', 'Tasks'), '//pms/task', 'th-list', User::isUser()),
                self::addMenu(\Yii::t('app', 'Clients'), '//pms/client', 'user', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Invoices'), '//pms/invoice', 'money', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Commits'), '//gitlab/commit', 'lock', User::isManager())
            ]);
        }
        if (yii::$app->hasModule('qa')) {
            $nav_left['qa'] = self::addMenu(\Yii::t('app', 'QA'), '#', 'key ', User::isUser(), [
                self::addMenu(\Yii::t('app', 'Home'), '//qa', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Requests'), '//qa/request', 'lock', User::isUser()),

                self::addMenu(\Yii::t('app', 'Types'), '//qa/type', 'lock', User::isUser())
            ]);
        }
        if (yii::$app->hasModule('gitlab')) {
            $nav_left['it'] = self::addMenu(\Yii::t('app', 'IT'), '#', 'key ', User::isAdmin(), [
                self::addMenu(\Yii::t('app', 'Home'), '//qa', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Tickets'), '//support/ticket/it', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Devices'), '//asset/device', 'th-list', User::isManager()),
                self::addMenu(\Yii::t('app', 'Asset Types'), '//asset/type', 'lock', User::isManager()),
                self::addMenu(\Yii::t('app', 'Connections'), '//asset/connection', 'plug', User::isManager()),
                self::addMenu(\Yii::t('app', 'Providers'), '//asset/provider', 'link', User::isManager()),
                self::addMenu(\Yii::t('app', 'Commits'), '//gitlab/commit', 'lock', User::isManager())
            ]);
        }
        if (yii::$app->hasModule('report')) {
            $nav_left['report'] = self::addMenu(\Yii::t('app', 'Reports'), '#', 'key ', User::isAdmin(), [
                self::addMenu(\Yii::t('app', 'Projects Summary'), '//pms/report', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Invoices'), '//pms/report/invoice', 'money', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Milestones'), '//pms/report/milestone', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Test Requests'), '//qa/report', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Projects'), '//pms/report/project', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Expenses'), '//finance/report', 'money', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Employees'), '//report/employee', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Tasks'), '//pms/report/task', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Clients'), '//pms/report/client', 'users', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Timer'), '//pms/report/timer', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Assignment'), '//report/user/assignment', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Tickets'), '//report/ticket', 'lock', User::isAdmin())
            ]);
        }
        if (yii::$app->hasModule('hris')) {
            $nav_left['hris'] = self::addMenu(\Yii::t('app', 'HRIS'), '#', 'key ', User::isAdmin(), [
                self::addMenu(\Yii::t('app', 'Profile'), '//employee/profile', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Address'), '//employee/address', 'lock', User::isAdmin())
            ]);
        }
        if (yii::$app->hasModule('finance')) {
            $nav_left['finance'] = self::addMenu(\Yii::t('app', 'Finances'), '#', 'key ', User::isAdmin(), [
                self::addMenu(\Yii::t('app', 'Home'), '//finance', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Projections'), '//finance/projection', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Income'), '//finance/income', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Expense'), '//finance/expense', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Currencies'), '//finance/currency', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Inventory'), '//inventory', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Inventory Types'), '//inventory/type', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Inventory Items'), '//inventory/item', 'lock', User::isAdmin())
            ]);
        }
        if (yii::$app->hasModule('helpdesk')) {
            $nav_left['helpdesk'] = self::addMenu(\Yii::t('app', 'Helpdesk'), '#', 'key ', User::isUser(), [
                self::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Ticket'), '//helpdesk/ticket', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Type'), '//helpdesk/type', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Permission'), '//helpdesk/permission', 'lock', User::isUser()),
            ]);
        }
        if (yii::$app->hasModule('attendance'))
            $nav_left['attendance'] = \app\modules\attendance\Module::subNav();
        if (yii::$app->hasModule('review'))
            $nav_left['review'] = \app\modules\review\Module::subNav();
        if (yii::$app->hasModule('payroll'))
            $nav_left['payroll'] = \app\modules\payroll\Module::subNav();
        if (yii::$app->hasModule('training'))
            $nav_left['training'] = \app\modules\training\Module::subNav();
        if (yii::$app->hasModule('employee'))
            $nav_left['employee'] = \app\modules\employee\Module::subNav();
        if (yii::$app->hasModule('wiki'))
            $nav_left['wiki'] = \app\modules\wiki\Module::subNav();
        if (yii::$app->hasModule('fileshare'))
            $nav_left['fileshare'] = \app\modules\fileshare\Module::subNav();
        if (yii::$app->hasModule('help'))
            $nav_left['help'] = \app\modules\help\Module::subNav();

        if (User::isAdmin()) {
            if (yii::$app->hasModule('massemailer'))
                $nav_left['massemailer'] = \app\modules\massemailer\Module::subNav();
            if (yii::$app->hasModule('emailreader'))
                $nav_left['emailreader'] = \app\modules\emailreader\Module::subNav();
            if (yii::$app->hasModule('rbac'))
                $nav_left['rbac'] = \app\modules\rbac\Module::subNav();
            if (yii::$app->hasModule('workflow'))
                $nav_left['workflow'] = \app\modules\workflow\Module::subNav();
        }

        /*
         * if (isset($this->module) && $this->module->id != \Yii::$app->id && isset($nav_left[$this->module->id])) {
         * // VarDumper::dump($nav_left[$this->module->id]['items']);
         * $this->nav_left = $nav_left[$this->module->id]['items'];
         * if (! empty($this->nav_left)) {
         * $this->nav_left[] = self::addMenu(\Yii::t('app', 'Main Menu'), '/', 'lock', User::isUser());
         * return $this->nav_left;
         * }
         * }
         */

        $this->nav_left = $nav_left;
        return $this->nav_left;
    }
}
