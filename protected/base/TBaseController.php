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
use app\modules\pms\models\Client;
use Yii;
use yii\web\Controller;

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
        if (! Yii::$app->user->isGuest) {
            $this->layout = 'main';
        }

        if (\Yii::$app->controller->route != '/dashboard/index') {

            $this->menu[] = array(
                'label' => '<i class="fa fa-backward"> </i> Back',
                'title' => 'Back',
                'url' => null,
                'htmlOptions' => [
                    'onclick' => 'window.history.back()'
                ],
                'icon' => 'fa fa-backward',
                'id' => 'back_btn'
            );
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
            'Dashboard' => self::addMenu(Yii::t('app', 'Dashboard'), '//dashboard/index', 'dashboard', true),
            'MY' => self::addMenu(Yii::t('app', 'MY'), '#', 'user', User::hasRole('Employee'), [
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project/my', 'th-list', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task/my', 'th-list', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Project Status'), '//pms/project-status/pending', 'check-square', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Daily Status'), '//user-status/pending', 'check-square-o', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'TODO'), '//pms/team/my-todo', 'pencil', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/today', 'calendar-o', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request/pending', 'calendar-o', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Reviews'), '//review/goal/my', 'flag', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/ticket/my', 'lock', User::hasRole('Employee'))
            ]),
            'Team' => self::addMenu(Yii::t('app', 'Team'), '#', 'users', User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Rejected Project Status'), '//pms/project-status/rejected', 'ban', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Rejected Daily Status'), '//pms/team/user-status', 'ban', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Team TODO'), '//pms/team/todo', 'pencil', (! User::isGuest())),
                self::addMenu(Yii::t('app', 'Team Project Status'), '//pms/team/project-status', 'check-square', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Managed Tasks'), '//pms/task/managed-tasks', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Team User Status'), '//pms/team/user-status', 'check-square-o', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Timers'), '//pms/report/timer', 'clock-o', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Monthly Feedback'), '///review/feedback/team-monthly-review', 'flag', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calendar-o', (! User::isGuest()))
            ]),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::hasDepartment("HR") && User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Users'), '//user', 'user', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Feeds'), '//feed/index/', 'feed', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Files'), '//file/index/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Pages'), '//page/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/post', 'key', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/post/index/', 'key', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Logger'), '//logger/log/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login History'), '//login-history/', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Backup'), '//backup/', 'download', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Security'), '//security/rule/', 'retweet', (User::isAdmin())),
                self::addMenu(Yii::t('app', 'Emails'), '//email-queue/', 'envelope', (User::isAdmin()))
            ]),
            'ManageTypes' => self::addMenu(Yii::t('app', 'Manage Types'), '#', 'list', User::isAdmin(), [
                self::addMenu(Yii::t('app', 'Users'), '//user-role', 'user', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Departments'), '//department', 'building', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Companies'), '//company', 'industry', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Skills'), '//skill/type/index', 'graduation-cap', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project-type/index', 'th', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task-type/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/category/index', 'newspaper-o', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/type/index', 'ioxhost', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/type/index', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award-type/index', 'user', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Expenses'), '//finance/expense-type', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income-type', 'money', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Assets'), '//asset/type/index', 'bars', User::isAdmin()),
                self::addMenu(Yii::t('app', 'QA'), '//qa/type', 'question', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor-type', 'question', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Tickets'), '//helpdesk/type', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Categories'), '//todo/category', 'lock', User::isAdmin())
            ])
        ];
        if (yii::$app->hasModule('company')) {
            $nav_left['company'] = \app\modules\company\Module::subNav();
        }
        if (yii::$app->hasModule('pms')) {
            $nav_left['pms'] = self::addMenu(Yii::t('app', 'PMS'), '#', 'key ', User::hasRole('Employee'), [
                self::addMenu(Yii::t('app', 'Home'), '//pms', 'home', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task', 'th', User::isAdmin()),
                self::addMenu(Yii::t('app', 'My Managed Tasks'), '//pms/task/managed-tasks', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Meetings'), '//pms/meeting', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'TODO All'), '//pms/team/todo-all', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'My Projects'), '//pms/project/my', 'th-list', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'My Tasks'), '//pms/task/my', 'th-list', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Clients'), '//pms/client', 'user', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Invoices'), '//pms/invoice', 'money', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Commits'), '//gitlab/commit', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/index', 'calendar-o', (User::hasRankGreaterThan(9000))),
                self::addMenu(Yii::t('app', 'Projects Report'), '//pms/report', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Hold Report'), '//pms/report/hold', 'lock', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Inhouse Report'), '//pms/report/' . Client::INHOUSE, 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Missing Payments Report'), '//pms/report/missing', 'lock', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Performance Report'), '//pms/report/performance', 'lock', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Team'), '//pms/report/team', 'lock', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Work Summary'), '//pms/report/work', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Invoices Report'), '//pms/report/invoice', 'money', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Milestones'), '//pms/report/milestone', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Assignment'), '//report/user/assignment', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Calendar'), '//pms/project/calendar', 'calendar', User::hasRankGreaterThan(9000))
            ]);
        }
        if (yii::$app->hasModule('qa')) {
            $nav_left['qa'] = self::addMenu(Yii::t('app', 'QA'), '#', 'key ', User::isUser(), [
                self::addMenu(Yii::t('app', 'Home'), '//qa', 'lock', User::isUser()),
                self::addMenu(Yii::t('app', 'All Requests'), '//qa/request/', 'lock', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Requests'), '//qa/request/my', 'lock', User::isUser()),
                self::addMenu(Yii::t('app', 'Bugs'), '//qa/issue', 'lock', User::isUser())
            ]);
        }
        if (yii::$app->hasModule('asset')) {
            $nav_left['asset'] = \app\modules\asset\Module::subNav();
        }

        $nav_left['report'] = self::addMenu(Yii::t('app', 'Reports'), '#', 'key ', (User::isAdmin()), [
            self::addMenu(Yii::t('app', 'Projects Report'), '//pms/report', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Hold Report'), '//pms/report/hold', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Inhouse Report'), '//pms/report/' . Client::INHOUSE, 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Missing Payments Report'), '//pms/report/missing', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Performance Report'), '//pms/report/performance', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Team'), '//pms/report/team', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Summary'), '//report/summary', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Balance Sheet'), '//report/summary/balance-sheet', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Invoices'), '//pms/report/invoice', 'money', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Milestones'), '//pms/report/milestone', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Test Requests'), '//qa/report', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Projects'), '//pms/report/project', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Expenses'), '//finance/report', 'money', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Employees'), '//report/user/report', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Tasks'), '//pms/report/task', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Clients'), '//pms/report/client', 'users', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Timers'), '//pms/report/timer', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assignment'), '//report/user/assignment', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/report/ticket', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assets'), '//asset/report/', 'lock', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assets Summary'), '//asset/report/summary', 'lock', User::isAdmin())
        ]);

        if (yii::$app->hasModule('hris')) {
            $nav_left['hris'] = self::addMenu(Yii::t('app', 'HRIS'), '#', 'key ', (! User::isGuest()), [
                self::addMenu(Yii::t('app', 'Profiles'), '//employee/profile', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'User Exits'), '//employee/relieve', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Rejected User Status'), '//user-status/all-rejected', 'check-square-o', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Designations'), '//employee/designation', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award/index', 'user', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Warnings'), '//employee/warning', 'user', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Templates'), '//employee/template', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Announcements'), '//announcement/post', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Calendar'), '//hris/calendar', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Benefits'), '//hris/benefit', 'lock', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Benefits'), '//hris/benefit/active', 'lock', User::hasRankGreaterThan(100) && ! User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Claims'), '//hris/claim', 'lock', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Fine'), '//hris/fine', 'lock', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Categories'), '//announcement/category', 'lock', User::isAdmin())
            ]);
        }
        if (yii::$app->hasModule('finance')) {
            $nav_left['finance'] = self::addMenu(Yii::t('app', 'Finances'), '#', 'key ', User::hasDepartment("HR") && User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Home'), '//finance', 'lock', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Bank Summary'), '//finance/bank-summary', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Projections'), '//finance/projection', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Expenses'), '//finance/expense', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Currencies'), '//finance/currency', 'lock', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Cheque'), '//finance/cheque', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Cheque Template'), '//finance/cheque-template', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Inventory'), '//inventory', 'lock', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Inventory Types'), '//inventory/type', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Inventory Items'), '//inventory/item', 'lock', User::hasDepartment("HR") && User::hasRankGreaterThan(1000))
            ]);
        }

        if (yii::$app->hasModule('attendance')) {
            $nav_left['attendance'] = self::addMenu(Yii::t('app', 'Attendance'), '#', 'key ', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Home'), '//attendance/', 'lock', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Access-Cards'), '//attendance/access-card', 'file', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Events'), '//attendance/event', 'lock', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Holidays'), '//attendance/holiday', 'lock', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Records'), '//attendance/record', 'lock', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Machines'), '//attendance/machine', 'lock', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'lock', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Absent Reports'), '//attendance/record/absent-report', 'lock', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Updation Reports'), '//attendance/record/updation-report', 'lock', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Calendar'), '//attendance/calendar', 'lock', User::hasDepartment("HR"))
            ]);
        }

        if (yii::$app->hasModule('review'))
            $nav_left['review'] = \app\modules\review\Module::subNav();
        if (yii::$app->hasModule('payroll'))
            $nav_left['payroll'] = \app\modules\payroll\Module::subNav();
        if (yii::$app->hasModule('training'))
            $nav_left['training'] = \app\modules\training\Module::subNav();
        if (yii::$app->hasModule('wiki'))
            $nav_left['wiki'] = \app\modules\wiki\Module::subNav();
        // if (yii::$app->hasModule('fileshare'))
        // $nav_left['fileshare'] = \app\modules\fileshare\Module::subNav();
        if (yii::$app->hasModule('help'))
            $nav_left['help'] = \app\modules\help\Module::subNav();
        if (yii::$app->hasModule('helpdesk'))
            $nav_left['helpdesk'] = \app\modules\helpdesk\Module::subNav();

        if (User::isAdmin()) {
            if (yii::$app->hasModule('seo'))
                $nav_left['seo'] = \app\modules\seo\Module::subNav();
            if (yii::$app->hasModule('massemailer'))
                $nav_left['massemailer'] = \app\modules\massemailer\Module::subNav();
            if (yii::$app->hasModule('emailreader'))
                $nav_left['emailreader'] = \app\modules\emailreader\Module::subNav();
            if (yii::$app->hasModule('rbac'))
                $nav_left['rbac'] = \app\modules\rbac\Module::subNav();
            if (yii::$app->hasModule('workflow'))
                $nav_left['workflow'] = \app\modules\workflow\Module::subNav();
        }

        // if (isset($this->module) && $this->module->id != Yii::$app->id && isset($nav_left[$this->module->id])) {
        // // VarDumper::dump($nav_left[$this->module->id]['items']);
        // $this->nav_left = $nav_left[$this->module->id]['items'];
        // if (! empty($this->nav_left)) {
        // $this->nav_left[] = self::addMenu(Yii::t('app', 'Main Menu'), '/', 'lock', User::isUser());
        // return $this->nav_left;
        // }
        // }

        $this->nav_left = $nav_left;
        return $this->nav_left;
    }

    public static function moduleList()
    {
        $config = include (DB_CONFIG_PATH . 'web.php');
        // $configConsole = include (DB_CONFIG_PATH . 'console.php');

        $modules = $config['modules'];

        return $modules;
    }
}
