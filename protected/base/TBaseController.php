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

use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\pms\models\Client;
use Yii;
use yii\helpers\StringHelper;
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
    protected $_pageCaption = '';

    protected $_pageDescription = 'ProMIS.ONE ERP software for managing projects, tasks, employees, payroll, helpdesk and more.';

    protected $_pageKeywords = 'ProMIS.ONE';

    public function beforeAction($action)
    {
        $this->layout = 'main';
        if (Yii::$app->user->isGuest) {
            $this->layout = 'guest-main';
        }

        if (YII_ENV == 'prod' && defined('ENABLE_LDAP') && ! Yii::$app->user->isGuest) {

            $user = Yii::$app->user->identity;
            if (! empty($user) && ! empty($user->profile)) {
                $roaster = $user->profile->getCurrentRoaster();
                if (! $user->hasRank(100000) && ! empty($roaster)) {
                    // check if user not local and onsite not set
                    $ip = Yii::$app->getRequest()->getUserIP();
                    if (! StringHelper::startsWith($ip, '192.168.') && ! $roaster->is_on_site) {
                        // Stopp access;
                        Yii::$app->user->logout();
                        throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page outside office.'));
                    }
                }
            }
        }

        if (defined('ENABLE_IP_LOCK') && Yii::$app->hasModule('security')) {
            if (! Yii::$app->getModule('security')->ipAccessAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page outside office.'));
            }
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

        // checks if local access control file exists
        $access = $this->checkLocalAccess();
        if ($access) {
            $this->detachBehavior('access');
            $this->attachBehavior('access', [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => $access
            ]);
        }

        return parent::beforeAction($action);
    }

    public function checkLocalAccess()
    {
        $class = '\\app\\access\\' . $this->module->id . '\\' . ucfirst($this->id);
        if (class_exists($class)) {
            return $class::getAccessFilters();
        }
        return null;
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
        $item['visible'] = $visible;
        // $item['visible'] = Yii::$app->authManager->isAllowedRoute($link) && $visible;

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
        if (YII_ENV == 'dev') {
            return $this->renderNavUpdate();
        }
        return Yii::$app->cache->getOrSet('menu_user_id_' . Yii::$app->user->id, function () {
            return $this->renderNavUpdate();
        });
    }

    public function renderNavUpdate()
    {
        $nav_left = [
            'Dashboard' => self::addMenu(Yii::t('app', 'Dashboard'), '//dashboard/index', 'dashboard', true),
            'MY' => self::addMenu(Yii::t('app', 'MY'), '#', 'user', User::isUser(), [
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project/my', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task/my', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'Timers'), '//pms/timer/my', 'clock', User::isUser()),
                self::addMenu(Yii::t('app', 'Project Status'), '//pms/project-status/pending', 'check-square', User::isUser()),
                self::addMenu(Yii::t('app', 'Daily Status'), '//user-status/pending', 'list-alt', User::isUser()),
                self::addMenu(Yii::t('app', 'TODO'), '//pms/team/my-todo', 'pencil', User::isUser()),
                self::addMenu(Yii::t('app', 'Vehicles'), '//employee/vehicle/my', 'car', User::isUser()),
                self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/my', 'calendar-o', User::isUser()),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request/pending', 'calendar', User::isUser()),
                self::addMenu(Yii::t('app', 'Reviews'), '//review/goal/my', 'flag', User::isUser()),
                self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/ticket/my', 'ticket', User::isUser()),
                self::addMenu(Yii::t('app', 'Permissions'), '//helpdesk/permission/my', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'WFH Requests'), '//hris/wfh-request/my', 'th-list', User::isUser()),
                self::addMenu(\Yii::t('app', 'YTD'), '//ytd/investment/my', 'th-list', User::isUser())
            ]),
            'Team' => self::addMenu(Yii::t('app', 'Team'), '#', 'users', User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Rejected Project Status'), '//pms/project-status/rejected', 'ban', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Rejected Daily Status'), '//pms/team/user-status', 'ban', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Team TODO'), '//pms/team/todo', 'pencil', User::isUser()),
                self::addMenu(Yii::t('app', 'Team Project Status'), '//pms/team/project-status', 'check-square', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'All Pending Project Status'), '//pms/project-status/pending-team-status', 'check-square', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Team Claims'), '//hris/claim/claims', 'check', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Managed Tasks'), '//pms/task/managed-tasks', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Team User Status'), '//pms/team/user-status', 'check-square-o', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Timers'), '//pms/report/timer', 'clock-o', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Monthly Feedback'), '///review/feedback/team-monthly-review', 'flag', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calendar-o', User::isUser())
            ]),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', User::hasAccess(5000, 'HR'), [
                self::addMenu(Yii::t('app', 'Users'), '//user', 'user', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Departments'), '//department', 'building', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Activities'), '//feed/index/', 'feed', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Files'), '//file/index/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Pages'), '//page/index/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/post', 'newspaper-o', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Logger'), '//logger/log/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login History'), '//login-history/', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Backup'), '//backup/', 'download', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Emails'), '//smtp/email-queue/', 'envelope', (User::isAdmin())),
                self::addMenu(\Yii::t('app', 'Settings'), '/settings/variable/', 'th-list', User::isUser())
            ]),
            'ManageTypes' => self::addMenu(Yii::t('app', 'Manage Types'), '#', 'list', User::hasAccess(5000, 'HR'), [
                self::addMenu(Yii::t('app', 'Users'), '//user-role', 'user', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Departments'), '//department', 'building', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Skills'), '//skill/type/index', 'graduation-cap', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project-type/index', 'th', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task-type/index', 'tumblr-square', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/category/index', 'newspaper-o', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/type/index', 'ioxhost', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/type/index', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award-type/index', 'user', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Expenses'), '//finance/expense-type', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income-type', 'money', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Assets'), '//asset/type/index', 'bars', User::isAdmin()),
                self::addMenu(Yii::t('app', 'QA'), '//qa/type', 'question', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor-type', 'question', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'ticket', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Tickets'), '//helpdesk/type', 'ticket', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Categories'), '//todo/category', 'lock', User::isAdmin())
            ])
        ];

        if (Yii::$app->hasModule('pms')) {
            $nav_left['pms'] = self::addMenu(Yii::t('app', 'PMS'), '#', 'bars ', User::isUser(), [
                self::addMenu(Yii::t('app', 'Home'), '//pms', 'home', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'High Priority Projects'), '//pms/project/high-priority', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task', 'th', User::isAdmin()),
                self::addMenu(Yii::t('app', 'My Managed Tasks'), '//pms/task/managed-tasks', 'list-ul', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Meetings'), '//pms/meeting', 'handshake', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Leads'), '//pms/lead', 'list', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'TODO All'), '//pms/team/todo-all', 'list-ol', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'My Projects'), '//pms/project/my', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'My Tasks'), '//pms/task/my', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'Today InReview Tasks'), '//pms/task/today-inreview', 'list-ul', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'All InReview Tasks'), '//pms/task/all-inreview', 'list-ul', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Todays Releases'), '//pms/release-sheet-item/today', 'th-list', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Missing Work'), '//pms/report/missing-work', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'Project Rooms'), '//pms/project-room', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Client-Feedbacks'), '//pms/client-feedback', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Clients'), '//pms/client', 'user', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Invoices'), '//pms/invoice', 'money', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Commits'), '//gitlab/commit', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/index', 'calendar-o', (User::hasRankGreaterThan(9000))),
                self::addMenu(Yii::t('app', 'Milestones'), '//pms/report/milestone', 'history', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Calendar'), '//pms/project/calendar', 'calendar', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Withdrawals'), '//pms/withdrawal', 'money ', User::hasRankGreaterThan(9000))
            ]);
        }

        $nav_left['reports'] = self::addMenu(Yii::t('app', 'Reports'), '#', 'table ', User::hasRankGreaterThan(5000), [
            self::addMenu(Yii::t('app', 'Projects Report'), '//pms/report', 'file', User::hasRankGreaterThan(9000)),
            self::addMenu(Yii::t('app', 'Hold Report'), '//pms/report/hold', 'book', User::hasRankGreaterThan(9000)),
            self::addMenu(Yii::t('app', 'Inhouse Report'), '//pms/report/' . Client::INHOUSE, 'table', User::hasRankGreaterThan(9000)),
            self::addMenu(Yii::t('app', 'Missing Payments Report'), '//pms/report/missing', 'server', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Performance Report'), '//pms/report/performance', 'file-text-o', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Project Status Report'), '//pms/report/effort', 'file-text-o', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'PC Team'), '//pms/report/pc', 'group', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'QA Team'), '//pms/report/qa', 'group', User::hasRankGreaterThan(5000)),
            self::addMenu(Yii::t('app', 'Work Summary'), '//pms/report/work', 'briefcase', User::hasRankGreaterThan(9000)),
            self::addMenu(Yii::t('app', 'Missing Work'), '//pms/report/missing-work', 'th-list', User::isUser()),
            self::addMenu(Yii::t('app', 'Summary'), '//report/summary', 'align-justify', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Balance Sheet'), '//report/summary/balance-sheet', 'balance-scale', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Missing Invoices'), '//pms/report/missing-invoices', 'money', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Invoices'), '//pms/report/invoice', 'money', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Milestones'), '//pms/report/milestone', 'history', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Test Requests'), '//qa/report', 'outdent', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Projects'), '//pms/report/project', 'file', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Expenses'), '//finance/report', 'money', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Employees'), '//report/user/report', 'users', User::isAdmin()),
            self::addMenu(Yii::t('app', 'WFH Report'), '//report/user/wfh', 'users', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'th', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Tasks'), '//pms/report/task', 'tasks', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Clients'), '//pms/report/client', 'users', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assignments'), '//pms/report/assignment', 'list', User::hasRankGreaterThan(5000)),
            self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/report/ticket', 'ticket', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assets'), '//asset/report/', 'folder', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assets Summary'), '//asset/report/summary', 'folder-open', User::isAdmin())
        ]);

        if (yii::$app->hasModule('qa')) {
            $nav_left['qa'] = self::addMenu(Yii::t('app', 'QMS'), '#', 'check ', User::isUser(), [
                self::addMenu(Yii::t('app', 'Home'), '//qa', 'check', User::isUser()),
                self::addMenu(Yii::t('app', 'All Requests'), '//qa/request/', 'align-left', User::isUser()),
                self::addMenu(Yii::t('app', 'InReview Requests'), '//qa/request/inreview', 'list-ul', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'My'), '//qa/request/my', 'align-right', User::isUser()),
                self::addMenu(Yii::t('app', 'Bugs'), '//qa/issue', 'bug', User::isUser())
            ]);
        }
        if (yii::$app->hasModule('hris')) {
            $nav_left['hris'] = self::addMenu(Yii::t('app', 'HRIS'), '#', 'clipboard ', User::isUser(), [
                self::addMenu(Yii::t('app', 'Profiles'), '//employee/profile', 'user', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Packages'), '//employee/package ', 'users', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Users Pending For Confirmation'), '//employee/profile/user-confirmation', 'users', User::hasDepartment("HR") || User::isAdmin()),
                self::addMenu(Yii::t('app', 'Gratuity'), '//employee/gratuity ', 'users', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'User Exits'), '//employee/relieve', 'users', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Clearance Overdue'), '//employee/relieve/clearance-overdue', 'folder-open', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'UnderClearance'), '//employee/relieve/underclearance', 'folder-open', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Probation Pending'), '//employee/profile/probation-pending', 'users', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Project Status'), '//pms/project-status/', 'check-square-o', User::hasDepartment("HR") && User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Rejected User Status'), '//user-status/all-rejected', 'check-square-o', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'th', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Designations'), '//employee/designation', 'user-plus', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Vehicles'), '//employee/vehicle', 'car', User::hasDepartment("HR") || User::isAdmin()),
                self::addMenu(Yii::t('app', 'WFH Requests'), '//hris/wfh-request', 'th-list', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Roasters'), '//employee/roaster', 'file-text-o', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award/index', 'trophy', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Award Events'), '//employee/award-event/index', 'trophy', User::hasRankGreaterThan(5000) || User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Awards Types'), '//employee/award-type/index', 'trophy', User::hasAccess(5000, "HR")),
                self::addMenu(Yii::t('app', 'Warnings'), '//employee/warning', 'warning', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Active Bond Users'), '//employee/bond/active', 'file-text-o', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Expired Bond Users'), '//employee/bond/expired', 'hourglass-end', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'User HealthCards'), '//employee/health-card', 'briefcase', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/post/index/', 'key', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Templates'), '//employee/template', 'envelope', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Announcements'), '//announcement/post', 'bullhorn', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Calendar'), '//hris/calendar', 'calendar-plus-o', User::hasDepartment("HR") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Benefits'), '//hris/benefit', 'plus-square', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Benefits'), '//hris/benefit/active', 'plus-square', User::hasRankGreaterThan(100) && ! User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Claims'), '//hris/claim', 'check', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Insurance Users'), '//employee/package/insurance-users', 'money', User::hasAccess(1000, 'HR')),
                self::addMenu(Yii::t('app', 'Fine'), '//hris/fine', 'circle-thin', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Categories'), '//announcement/category', 'list-ul', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Policies'), '//policy', 'trophy', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Processes'), '//policy/process', 'trophy', ! User::isGuest())
            ]);
        }

        if (yii::$app->hasModule('review'))
            $nav_left['review'] = \app\modules\review\Module::subNav();
        if (yii::$app->hasModule('attendance')) {
            $nav_left['attendance'] = self::addMenu(Yii::t('app', 'Attendance'), '#', 'clock-o ', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Home'), '//attendance/', 'home', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Access-Cards'), '//attendance/access-card', 'id-card', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Events'), '//attendance/event', 'calendar-check-o', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Holidays'), '//attendance/holiday', 'calendar-minus-o', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Records'), '//attendance/record', 'file', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Machines'), '//attendance/machine', 'industry', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calendar-minus-o', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Absent Reports'), '//attendance/record/absent-report', 'bars', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Updation Reports'), '//attendance/record/updation-report', 'list-ul', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Calendar'), '//attendance/calendar', 'calendar-times-o', User::hasDepartment("HR"))
            ]);
        }

        if (yii::$app->hasModule('vaccination'))
            $nav_left['vaccination'] = \app\modules\vaccination\Module::subNav();
        if (yii::$app->hasModule('overtime'))
            $nav_left['overtime'] = \app\modules\overtime\Module::subNav();
        if (yii::$app->hasModule('meal'))
            $nav_left['meal'] = \app\modules\meal\Module::subNav();

        if (yii::$app->hasModule('training'))
            $nav_left['training'] = \app\modules\training\Module::subNav();

        if (yii::$app->hasModule('skill')) {
            $nav_left['skill'] = self::addMenu(\Yii::t('app', 'Skills'), '#', 'key ', User::isUser(), [
                self::addMenu(\Yii::t('app', 'Home'), '//skill', 'lock', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Type'), '/skill/type/index', 'lock', User::isUser()),
                self::addMenu(\Yii::t('app', 'Skill'), '/skill/index', 'lock', User::isUser())
            ]);
        }
        if (yii::$app->hasModule('target')) {
            $nav_left['target'] = self::addMenu(\Yii::t('app', 'Targets'), '#', 'key ', User::hasRankGreaterThan(9000), [
                self::addMenu(\Yii::t('app', 'Home'), '//target', 'tachometer', User::hasRankGreaterThan(10000)),
                self::addMenu(\Yii::t('app', 'Types'), '//target/type', 'envelope-o', User::hasRankGreaterThan(9000)),
                self::addMenu(\Yii::t('app', 'Goals'), '//target/goal', 'tasks', User::hasRankGreaterThan(9000)),
                self::addMenu(\Yii::t('app', 'Records'), '//target/record', 'money', User::hasRankGreaterThan(9000)),
                self::addMenu(\Yii::t('app', 'Summary'), '//target/report/summary', 'tasks', User::hasRankGreaterThan(9000)),
                self::addMenu(\Yii::t('app', 'Month-wise Summary'), '//target/report/monthly-summary', 'tasks', User::hasRankGreaterThan(9000))
            ]);
        }
        if (Yii::$app->hasModule('company')) {
            $nav_left['company'] = \app\modules\company\Module::subNav();
        }
        if (yii::$app->hasModule('finance')) {
            $nav_left['finance'] = self::addMenu(Yii::t('app', 'Finances'), '#', 'money ', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Home'), '//finance', 'home', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Bank Summary'), '//finance/bank-summary', 'bank', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Projections'), '//finance/projection', 'columns', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income', 'money', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Expenses'), '//finance/expense', 'life-ring', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Currencies'), '//finance/currency', 'money', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Transactions'), '//finance/transaction', 'money', User::isAdmin() || User::hasDepartment("Finance")),
                self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor', 'building-o', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Cheque'), '//finance/cheque', 'credit-card ', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Cheque Template'), '//finance/cheque-template', 'credit-card ', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Inventory'), '//inventory', 'list-alt', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Inventory Types'), '//inventory/type', 'list-alt', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Inventory Items'), '//inventory/item', 'list-alt', User::hasDepartment("Finance") && User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Withdrawals'), '//pms/withdrawal', 'money ', User::hasDepartment("Finance") && User::hasRankGreaterThan(5000))
            ]);
        }
        if (yii::$app->hasModule('payroll'))
            $nav_left['payroll'] = \app\modules\payroll\Module::subNav();
        if (yii::$app->hasModule('ytd'))
            $nav_left['ytd'] = \app\modules\ytd\Module::subNav();

        if (yii::$app->hasModule('wiki'))
            $nav_left['wiki'] = \app\modules\wiki\Module::subNav();
        if (yii::$app->hasModule('fileshare'))
            $nav_left['fileshare'] = \app\modules\fileshare\Module::subNav();

        if (yii::$app->hasModule('help')) {
            $nav_left['help'] = \app\modules\help\Module::subNav();
        }
        if (yii::$app->hasModule('asset')) {
            $nav_left['asset'] = \app\modules\asset\Module::subNav();
        }
        if (yii::$app->hasModule('helpdesk'))
            $nav_left['helpdesk'] = \app\modules\helpdesk\Module::subNav();

        if (User::isAdmin()) {
            if (yii::$app->hasModule('smtp')) {
                $nav_left['smtp'] = \app\modules\smtp\Module::subNav();
            }
            if (yii::$app->hasModule('emailreader')) {
                $nav_left['emailreader'] = \app\modules\emailreader\Module::subNav();
            }
            if (yii::$app->hasModule('seo'))
                $nav_left['seo'] = \app\modules\seo\Module::subNav();
            if (yii::$app->hasModule('mailer'))
                $nav_left['mailer'] = \app\modules\mailer\Module::subNav();
            if (yii::$app->hasModule('rbac')) {
                $nav_left['rbac'] = \app\modules\rbac\Module::subNav();
            }
            if (yii::$app->hasModule('workflow')) {
                $nav_left['workflow'] = \app\modules\workflow\Module::subNav();
            }
            if (yii::$app->hasModule('deployer')) {
                $nav_left['deployer'] = \app\modules\deployer\Module::subNav();
            }
            if (yii::$app->hasModule('security')) {
                $nav_left['security'] = \app\modules\security\Module::subNav();
            }
            if (yii::$app->hasModule('calling')) {
                $nav_left['calling'] = \app\modules\calling\Module::subNav();
            }
            if (Yii::$app->hasModule('paypal')) {
                $nav_left['paypal'] = \app\modules\paypal\Module::subNav();
            }
            if (Yii::$app->hasModule('scheduler')) {
                $nav_left['scheduler'] = \app\modules\scheduler\Module::subNav();
            }
        }
        // if (isset($this->module) && $this->module->id != Yii::$app->id && isset($nav_left[$this->module->id])) {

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