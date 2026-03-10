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

trait SidebarMenu
{

    public $side_menu = [];

    public $nav_left = [];

    public function getItems()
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
                self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/my', 'calendar', User::isUser()),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request/pending', 'calendar', User::isUser()),
                self::addMenu(Yii::t('app', 'Reviews'), '//review/goal/my', 'flag', User::isUser()),
                self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/ticket/my', 'ticket', User::isUser()),
                self::addMenu(\Yii::t('app', 'WFH Requests'), '//employee/wfh-request/my', 'th-list', User::isUser()),
                self::addMenu(\Yii::t('app', 'Travel Requests'), '//travel/request', 'plane', User::isUser()),
                self::addMenu(\Yii::t('app', 'YTD'), '//ytd/investment/my', 'th-list', User::isUser())
            ]),
            'Team' => self::addMenu(Yii::t('app', 'Team'), '#', 'users', User::hasRankGreaterThan(1000), [
                self::addMenu(Yii::t('app', 'Rejected Project Status'), '//pms/project-status/rejected', 'ban', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Rejected Daily Status'), '//pms/team/user-status', 'ban', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Team TODO'), '//pms/team/todo', 'pencil', User::isUser()),
                self::addMenu(Yii::t('app', 'Team Project Status'), '//pms/team/project-status', 'check-square', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'All Pending Project Status'), '//pms/project-status/pending-team-status', 'check-square', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Team Claims'), '//employee/claim/claims', 'check', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Managed Tasks'), '//pms/task/managed-tasks', 'th', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Team User Status'), '//pms/team/user-status', 'check-square', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Timers'), '//pms/report/timer', 'clock', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Team Monthly Feedback'), '///review/feedback/team-monthly-review', 'flag', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calendar', User::isUser())
            ]),
            'Manage' => self::addMenu(Yii::t('app', 'Manage'), '#', 'tasks', (User::hasAccess(5000, 'HR') || User::hasAccess(5000, 'Finance')), [
                self::addMenu(Yii::t('app', 'Users'), '//user', 'user', User::hasAccess(5000, 'HR') || User::hasAccess(5000, 'Finance')),
                self::addMenu(Yii::t('app', 'Departments'), '//department', 'building', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Activities'), '//feed/index/', 'feed', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Files'), '//file/index/', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Login History'), '//login-history/', 'history', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Emails'), '//smtp/email-queue/', 'envelope', (User::isAdmin())),
                self::addMenu(\Yii::t('app', 'Settings'), '//settings', 'th-list', User::isUser()),
                self::adddivider(),
                self::addModule('company'),
                self::adddivider(User::isAdmin()),
                self::addModule('backup'),
                self::adddivider(User::isAdmin()),
                self::addModule('logger'),
                self::adddivider(User::isAdmin()),
                self::addModule('gitlab'),
                self::adddivider(User::isAdmin()),
                self::addModule('rbac'),
                self::adddivider(User::isAdmin()),
                self::addModule('deployer'),
                self::adddivider(User::isAdmin()),
                self::addModule('security'),
                self::adddivider(User::isAdmin()),
                self::addModule('workflow'),
                self::adddivider(User::isAdmin()),
                self::addModule('scheduler'),
                self::adddivider(User::isAdmin()),
                self::addModule('storage'),
                self::adddivider(User::isAdmin()),
                self::addModule('tails'),
                self::adddivider(User::isAdmin()),
                self::addModule('ldap'),
                self::adddivider(User::isAdmin()),
                self::addModule("MQTT"),
                self::adddivider(User::isAdmin()),
                self::addModule('sdm'),
                self::adddivider()
            ], true),
            self::adddivider(User::hasAccess(5000, 'HR')),
            'ManageTypes' => self::addMenu(Yii::t('app', 'Manage Types'), '#', 'list', User::hasAccess(5000, 'Finance') || User::hasAccess(5000, 'HR'), [
                self::addMenu(Yii::t('app', 'Users'), '//user-role', 'user', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Departments'), '//department', 'building', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Skills'), '//skill/type/index', 'graduation-cap', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/project-type/index', 'th', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/task-type/index', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Blog'), '//blog/category/index', 'newspaper', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Polls'), '//poll/type/index', 'square-poll-vertical', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Features'), '//feature/type/index', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award-type/index', 'user', User::hasDepartment("HR") || User::hasDepartment("Finance")),
                self::addMenu(Yii::t('app', 'Expenses'), '//finance/expense-type', 'briefcase', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Income'), '//finance/income-type', 'money-bill', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Assets'), '//asset/type/index', 'bars', User::isAdmin()),
                self::addMenu(Yii::t('app', 'QA'), '//qa/type', 'question', User::hasRole('Employee')),
                self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor-type', 'question', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Categories'), '//todo/category', 'lock', User::isAdmin())
            ]),
            self::adddivider(User::hasAccess(9000)),
            'Communications' => self::addMenu(Yii::t('app', 'Communications'), '#', 'tasks', User::hasAccess(9000), [
                self::addModule('calling'),
                self::adddivider(),
                self::addMenu(Yii::t('app', 'Videocall'), '#', 'file-text', User::hasAccess(9000), [
                    self::addMenu(Yii::t('app', 'Home'), '//videocalle', 'file-text', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Server'), '/videocall/server', 'hourglass-end', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Session'), '/videocall/session', 'hourglass-end', User::hasRankGreaterThan(9000))
                ]),
                self::adddivider(),
                self::addModule('mailer'),
                self::adddivider(),
                self::addModule('emailreader'),
                self::adddivider(),
                self::addModule('smtp'),
                self::adddivider(),
                self::addModule('notification')
            ], true),
            self::adddivider(User::isAdmin())
        ];

        if (yii::$app->hasModule('pms')) {
            $nav_left['pms'] = self::addMenu(Yii::t('app', 'PMS'), '#', 'bars ', (User::isUser()), [
                self::addMenu(Yii::t('app', 'Home'), '//pms', 'home', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Projects'), '#', 'th', User::isUser(), [
                    self::addMenu(Yii::t('app', 'All Projects'), '//pms/project', 'th', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'High Priority Projects'), '//pms/project/high-priority', 'star', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'My Projects'), '//pms/project/my', 'th-list', User::isUser()),
                    self::addMenu(Yii::t('app', 'Project Rooms'), '//pms/project-room', 'door-open', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Meetings'), '//pms/meeting', 'handshake', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Milestones'), '//pms/milestone', 'history', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Invoices'), '//pms/invoice', 'money-bill', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Withdrawals'), '//pms/withdrawal', 'money-bill', User::hasRankGreaterThan(9000))
                ]),
                self::addMenu(Yii::t('app', 'Tasks'), '#', 'th', User::isUser(), [
                    self::addMenu(Yii::t('app', 'All Tasks'), '//pms/task', 'th', User::isAdmin()),
                    self::addMenu(Yii::t('app', 'My Managed Tasks'), '//pms/task/managed-tasks', 'list-ul', User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'My Tasks'), '//pms/task/my', 'th-list', User::isUser()),
                    self::addMenu(Yii::t('app', 'Today InReview Tasks'), '//pms/task/today-inreview', 'list-ul', User::hasRankGreaterThan(5000)),
                    self::addMenu(Yii::t('app', 'Today New Tasks'), '//pms/task/today-new', 'list-ul', User::hasRankGreaterThan(5000)),
                    self::addMenu(Yii::t('app', 'All InReview Tasks'), '//pms/task/all-inreview', 'list-ul', User::hasRankGreaterThan(5000))
                ]),
                self::addMenu(Yii::t('app', 'Releases'), '#', 'th', User::hasRankGreaterThan(5000), [
                    self::addMenu(Yii::t('app', 'Todays Releases'), '//pms/release-sheet-item/today', 'th-list', User::hasRankGreaterThan(5000)),
                    self::addMenu(Yii::t('app', 'Release Sheet'), '/pms/release-sheet-item/index', 'calendar', (User::hasRankGreaterThan(9000)))
                ]),
                self::addMenu(Yii::t('app', 'Clients'), '#', 'th', User::hasRankGreaterThan(9000), [
                    self::addMenu(Yii::t('app', 'Clients'), '//pms/client', 'user', User::hasRankGreaterThan(10000)),
                    self::addMenu(Yii::t('app', 'Client-Feedbacks'), '//pms/client-feedback', 'th', User::hasRankGreaterThan(9000))
                ]),
                self::addMenu(Yii::t('app', 'TODO All'), '//pms/team/todo-all', 'list-ol', User::hasRankGreaterThan(9000) || User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Leads'), '//pms/lead', 'list', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Missing Work'), '//pms/report/missing-work', 'th-list', User::isUser()),
                self::addMenu(Yii::t('app', 'Commits'), '//gitlab/commit', 'lock', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Calendar'), '//pms/calendar', 'calendar', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Templates'), '//pms/template', 'list', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Targets'), '#', 'bullseye', User::hasRankGreaterThan(10000), [
                    self::addMenu(\Yii::t('app', 'Home'), '//target', 'home', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Users'), '//target/user', 'tasks', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Types'), '//target/type', 'list', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Goals'), '//target/goal', 'tasks', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Records'), '//target/record', 'clipboard', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Summary'), '//target/report/summary', 'tasks', User::hasRankGreaterThan(10000)),
                    self::addMenu(\Yii::t('app', 'Month-wise Summary'), '//target/report/monthly-summary', 'calendar', User::hasRankGreaterThan(10000))
                ]),
                self::addMenu(Yii::t('app', 'Settings'), '//pms/default/settings', 'cog', User::isAdmin())
            ], true);
        }

        $nav_left['reports'] = self::addMenu(Yii::t('app', 'Reports'), '#', 'table ', (User::hasRankGreaterThan(5000)), [
            self::addMenu(Yii::t('app', 'Projects Report'), '#', 'th', User::hasRankGreaterThan(9000), [
                self::addMenu(Yii::t('app', 'Active Reports'), '//pms/report', 'file', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Projects'), '//pms/report/project', 'file', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Hold Report'), '//pms/report/hold', 'book', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Inhouse Report'), '//pms/report/' . Client::INHOUSE, 'table', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Missing Payments Report'), '//pms/report/missing', 'server', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Performance Report'), '//pms/report/performance', 'file-text', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Project Status Report'), '//pms/report/effort', 'file-text', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Milestones'), '//pms/report/milestone', 'history', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Invoices'), '//pms/report/invoice', 'money-bill', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'Missing Invoices'), '//pms/report/missing-invoices', 'money-bill', User::hasRankGreaterThan(10000))
            ]),
            self::addMenu(Yii::t('app', 'Team Report'), '#', 'th', User::hasRankGreaterThan(5000), [
                self::addMenu(Yii::t('app', 'Team Timers'), '//pms/report/timer', 'clock', User::hasRankGreaterThan(1000)),
                self::addMenu(Yii::t('app', 'PC Team'), '//pms/report/pc', 'users', User::hasRankGreaterThan(10000)),
                self::addMenu(Yii::t('app', 'QA Team'), '//pms/report/qa', 'users', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Employees'), '//report/user/report', 'users', User::isAdmin())
            ]),

            self::addMenu(Yii::t('app', 'Works Report'), '#', 'th', User::isUser(), [
                self::addMenu(Yii::t('app', 'WFH Report'), '//report/user/wfh', 'users', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Tasks'), '//pms/report/task', 'tasks', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Work Summary'), '//pms/report/work', 'briefcase', User::hasRankGreaterThan(9000)),
                self::addMenu(Yii::t('app', 'Missing Work'), '//pms/report/missing-work', 'th-list', User::isUser())
            ]),

            self::addMenu(Yii::t('app', 'Summary Report'), '#', 'th', User::isAdmin(), [
                self::addMenu(Yii::t('app', 'Summary'), '//report/summary', 'align-justify', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Balance Sheet'), '//report/summary/balance-sheet', 'balance-scale', User::isAdmin())
            ]),

            self::addMenu(Yii::t('app', 'Travel Report'), '//travel/report', 'line-chart', User::isAdmin()),

            self::addMenu(Yii::t('app', 'Assets'), '#', 'th', User::isAdmin(), [
                self::addMenu(Yii::t('app', 'Summary'), '//report/summary', 'align-justify', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Balance Sheet'), '//report/summary/balance-sheet', 'balance-scale', User::isAdmin())
            ]),

            self::addMenu(Yii::t('app', 'Clients'), '//pms/report/client', 'users', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Test Requests'), '//qa/report', 'outdent', User::hasRankGreaterThan(10000)),
            self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'th', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Assignments'), '//pms/report/assignment', 'list', User::hasRankGreaterThan(5000)),
            self::addMenu(Yii::t('app', 'Task and Status'), '//pms/report/assignment-status', 'list', User::hasRankGreaterThan(5000)),
            self::addMenu(Yii::t('app', 'Tickets'), '//helpdesk/report/ticket', 'ticket', User::isAdmin())
        ], true);

        $nav_left[] = self::adddivider(User::isUser());
        if (yii::$app->hasModule('qa')) {
            $nav_left['qa'] = self::addMenu(Yii::t('app', 'QMS'), '#', 'check ', User::isUser(), [
                self::addMenu(Yii::t('app', 'Home'), '//qa', 'check', User::isUser()),
                self::addMenu(Yii::t('app', 'All Requests'), '//qa/request/', 'align-left', User::isUser()),
                self::addMenu(Yii::t('app', 'InReview Requests'), '//qa/request/inreview', 'list-ul', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'My'), '//qa/request/my', 'align-right', User::isUser()),
                self::addMenu(Yii::t('app', 'Bugs'), '//qa/issue', 'bug', User::isUser())
            ]);
        }
        $nav_left[] = self::adddivider(User::isUser());
        $nav_left['hris'] = self::addMenu(Yii::t('app', 'HRIS'), '#', 'clipboard ', User::isUser(), [

            self::addMenu(Yii::t('app', 'Employees'), '#', 'user', User::hasAccess(1000, 'HR'), [
                self::addMenu(Yii::t('app', 'Profiles'), '//employee/profile', 'user', User::hasDepartment("Finance") || User::hasAccess(1000, 'HR')),
                self::addMenu(Yii::t('app', 'Users Pending For Confirmation'), '//employee/profile/user-confirmation', 'users', User::hasDepartment("HR") || User::isAdmin()),
                self::addMenu(Yii::t('app', 'Packages'), '//employee/package ', 'users', User::hasDepartment("Finance") || User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Gratuity'), '//employee/gratuity ', 'users', User::hasDepartment("Finance") || User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Designations'), '//employee/designation', 'user-plus', User::hasAccess(1000, 'HR')),
                self::addMenu(Yii::t('app', 'Vehicles'), '//employee/vehicle', 'car', User::hasDepartment("HR") || User::isAdmin()),
                self::addMenu(Yii::t('app', 'WFH Requests'), '//employee/wfh-request', 'th-list', User::hasRankGreaterThan(5000)),
                self::addMenu(Yii::t('app', 'Benefits'), '//employee/benefit', 'plus-square', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Benefits'), '//employee/benefit/active', 'plus-square', User::hasRankGreaterThan(100) && ! User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Claims'), '//employee/claim', 'check', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Travel Requests'), '//travel/request', 'bus', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Insurance Users'), '//employee/package/insurance-users', 'money-bill', User::hasAccess(1000, 'HR') || User::hasAccess(1000, 'Finance')),
                self::addMenu(Yii::t('app', 'Fine'), '//employee/fine', 'circle-dot', ! User::isGuest()),
                self::addMenu(Yii::t('app', 'Probation Pending'), '//employee/profile/probation-pending', 'users', User::hasAccess(5000, 'HR')),
                self::addMenu(Yii::t('app', 'Roasters'), '//employee/roaster', 'file-text', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Warnings'), '//employee/warning', 'warning', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'User HealthCards'), '//employee/health-card', 'briefcase', User::hasAccess(1000, 'HR')),
                self::addMenu(Yii::t('app', 'Templates'), '//employee/template', 'envelope', User::hasAccess(1000, 'HR')),

                self::addMenu(Yii::t('app', 'User Clearance'), '#', 'check-square', User::hasAccess(1000, 'HR'), [
                    self::addMenu(Yii::t('app', 'User Exits'), '//employee/relieve', 'users', User::hasAccess(1000, 'HR')),
                    self::addMenu(Yii::t('app', 'UnderClearance'), '//employee/relieve/underclearance', 'folder-open', User::hasAccess(5000, 'HR'))
                ])
            ]),
            self::addMenu(Yii::t('app', 'Policies'), '//policy', 'trophy', ! User::isGuest()),
            self::addMenu(Yii::t('app', 'Processes'), '//policy/process', 'trophy', ! User::isGuest()),

            self::addMenu(Yii::t('app', 'Polls'), '//poll/post/index/', 'key', User::hasAccess(1000, 'HR')),

            self::addMenu(Yii::t('app', 'Announcements'), '//announcement/post', 'bullhorn', User::hasAccess(1000, 'HR')),
            self::addMenu(Yii::t('app', 'Calendar'), '//employee/calendar', 'calendar-plus', User::hasAccess(1000, 'HR')),
            self::addMenu(Yii::t('app', 'Categories'), '//announcement/category', 'list-ul', User::isAdmin()),

            self::adddivider(User::hasDepartment("HR")),
            self::addMenu(Yii::t('app', 'Status'), '#', 'check-square', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Project Status'), '//pms/project-status/', 'check-square', User::hasAccess(5000, "HR")),
                self::addMenu(Yii::t('app', 'Rejected User Status'), '//user-status/all-rejected', 'check-square', User::hasAccess(5000, "HR")),
                self::addMenu(Yii::t('app', 'Status'), '//report/user/status', 'th', User::hasAccess(5000, "HR"))
            ]),
            self::adddivider(User::hasDepartment("HR")),
            self::addMenu(Yii::t('app', 'Awards'), '#', 'trophy', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Awards'), '//employee/award/index', 'trophy', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Award Events'), '//employee/award-event/index', 'trophy', User::hasAccess(5000, "HR")),
                self::addMenu(Yii::t('app', 'Awards Types'), '//employee/award-type/index', 'trophy', User::hasAccess(5000, "HR"))
            ]),
            self::adddivider(User::hasDepartment("HR")),
            self::addMenu(Yii::t('app', 'Gifts'), '#', 'gift', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Gifts'), '//employee/gift/index', 'gift', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Gift Types'), '//employee/gift-type/index', 'list', User::hasAccess(5000, "HR"))
            ]),
            self::adddivider(User::hasRankGreaterThan('1000')),
            self::addModule('review'),
            self::adddivider(User::hasDepartment("HR")),
            self::addMenu(Yii::t('app', 'Attendance'), '#', 'clock', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Home'), '//attendance/', 'home', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Access-Cards'), '//attendance/access-card', 'id-card', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Events'), '//attendance/event', 'calendar-check', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Holidays'), '//attendance/holiday', 'calendar-minus', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Records'), '//attendance/record', 'file', User::hasDepartment("HR")),
                self::addMenu(\Yii::t('app', 'Machines'), '//attendance/machine', 'industry', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Reports'), '#', 'money-bill', User::isAdmin() || User::hasDepartment("Finance"), [
                    self::addMenu(Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'calendar-minus', User::hasDepartment("HR")),
                    self::addMenu(\Yii::t('app', 'Absent Reports'), '//attendance/record/absent-report', 'bars', User::hasDepartment("HR")),
                    self::addMenu(\Yii::t('app', 'Attendance Report'), '//attendance/record/attendance-report', 'bars', User::hasDepartment("HR")),
                    self::addMenu(\Yii::t('app', 'Updation Reports'), '//attendance/record/updation-report', 'list-ul', User::hasDepartment("HR"))
                ]),
                self::addMenu(\Yii::t('app', 'Calendar'), '//attendance/calendar', 'calendar-times', User::hasDepartment("HR")),
                self::addMenu(Yii::t('app', 'Settings'), '//attendance/default/settings', 'cog', ! User::isGuest())
            ]),
            self::adddivider(User::hasDepartment("HR")),
            self::addModule('vaccination'),
            self::adddivider(User::hasRankGreaterThan(100)),
            self::addModule('overtime'),
            self::adddivider(),
            self::addModule('meal'),
            self::adddivider(User::hasDepartment("HR")),
            self::addMenu(Yii::t('app', 'Bond Users'), '#', 'file-text', User::hasDepartment("HR"), [
                self::addMenu(Yii::t('app', 'Active Bond Users'), '//employee/bond/active', 'file-text', User::hasAccess(1000, "HR")),
                self::addMenu(Yii::t('app', 'Expired Bond Users'), '//employee/bond/expired', 'hourglass-end', User::hasAccess(1000, "HR"))
            ]),
            self::addMenu(Yii::t('app', 'Settings'), '//employee/default/settings', 'cog', ! User::isGuest())
        ], true);
        $nav_left[] = self::adddivider(User::isUser());
        $nav_left['content-management'] = self::addMenu(Yii::t('app', 'Content Management'), '#', 'tasks', User::isUser(), [
            self::addMenu(Yii::t('app', 'Pages'), '//page/index/', 'tasks', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Blog'), '//blog/post', 'newspaper', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Features'), '//feature/', 'tasks', User::isAdmin()),
            self::addMenu(Yii::t('app', 'Sitemap'), '//sitemap/', 'sitemap', User::isAdmin()),
            self::addModule('seo', User::hasAccess(5000, 'HR')),
            self::addModule('help'),
            self::addModule('wiki'),
            self::addModule('contact')
        ], true);

        $nav_left[] = self::adddivider(User::isUser());

        $nav_left[] = self::addModule('training');

        if (yii::$app->hasModule('skill')) {
            $nav_left['skill'] = self::addMenu(\Yii::t('app', 'Skills'), '#', 'graduation-cap ', User::isUser(), [
                self::addMenu(\Yii::t('app', 'Home'), '//skill', 'home', User::isAdmin()),
                self::addMenu(\Yii::t('app', 'Type'), '/skill/type/index', 'file', User::isUser()),
                self::addMenu(\Yii::t('app', 'Skill'), '/skill/index', 'graduation-cap ', User::isUser())
            ]);
        }
        $nav_left[] = self::adddivider(User::isUser());
        if (yii::$app->hasModule('finance')) {
            $nav_left['finance'] = self::addMenu(Yii::t('app', 'Finance'), '#', 'money-bill ', User::hasDepartment("Finance") || User::hasRankGreaterThan(9000), [
                self::addMenu(Yii::t('app', 'Home'), '//finance', 'home', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Bank Summary'), '//finance/bank-summary', 'bank', User::hasDepartment("Finance")),
                self::addMenu(Yii::t('app', 'Projections'), '//finance/projection', 'columns', User::hasDepartment("Finance")),

                self::addMenu(Yii::t('app', 'Currencies'), '//finance/currency', 'money-bill', User::isAdmin()),
                self::addMenu(Yii::t('app', 'Income'), '#', 'money-bill', User::isAdmin() || User::hasDepartment("Finance"), [
                    self::addMenu(Yii::t('app', 'Income'), '//finance/income', 'money-bill', User::hasDepartment("Finance")),
                    self::addMenu(Yii::t('app', 'Withdrawals'), '//pms/withdrawal', 'money-bill', User::hasDepartment("Finance")),
                    self::addMenu(Yii::t('app', 'Forexes'), '//finance/forex', 'money-bill', User::hasDepartment("Finance"))
                ]),
                self::addMenu(Yii::t('app', 'Expenses'), '#', 'money-bill', User::isAdmin() || User::hasDepartment("Finance") || User::hasRankGreaterThan(9000), [
                    self::addMenu(Yii::t('app', 'Home'), '//finance/expense', 'life-ring', User::hasDepartment("Finance") || User::hasRankGreaterThan(9000)),
                    self::addMenu(Yii::t('app', 'Expenses Report'), '//finance/report', 'money-bill', User::isAdmin()),
                    self::addMenu(Yii::t('app', 'Transactions'), '//finance/transaction', 'money-bill', User::isAdmin() || User::hasDepartment("Finance")),
                    self::addMenu(Yii::t('app', 'Vendors'), '//finance/vendor', 'building', User::hasRankGreaterThan(9000) || User::hasDepartment("Finance"))
                ]),

                self::addMenu(Yii::t('app', 'Inventory'), '#', 'list-alt', User::isAdmin() || User::hasDepartment("Finance"), [
                    self::addMenu(Yii::t('app', 'Home'), '//inventory', 'list-alt', User::isAdmin()),
                    self::addMenu(Yii::t('app', 'Inventory Types'), '//inventory/type', 'list-alt', User::hasDepartment("Finance")),
                    self::addMenu(Yii::t('app', 'Inventory Items'), '//inventory/item', 'list-alt', User::hasDepartment("Finance"))
                ]),
                self::addMenu(Yii::t('app', 'Claims'), '//employee/claim', 'check', ! User::isGuest()),
                self::addModule('payroll'),
                self::addModule('payment'),
                self::addModule('ytd'),
                self::addModule('electricity'),
                self::addModule('travel')
            ], true);
            $nav_left[] = self::adddivider(User::hasDepartment("Finance"));
        }

        $nav_left[] = self::addModule('asset', User::hasDepartment("IT"));

        $nav_left[] = self::addMenu(Yii::t('app', 'Apps'), '//app', 'list', User::hasAccess(1000, 'IT'));

        $nav_left[] = self::addModule('helpdesk');

        $this->nav_left = $nav_left;
        return $this->nav_left;
    }

    public static function addmenu($label, $link, $icon, $visible = null, $list = null, $submenu = false)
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

        if ($submenu) {
            $item['options'] = [
                'class' => 'sub-menu-list nav-item'
            ];

            $item['items'] = $list;
        }

        return $item;
    }

    public static function addModule($m, $visible = true, $list = null, $setting = true)
    {
        if (! \Yii::$app->hasModule($m)) {
            return null;
        }
        if ($list == null && $visible) {
            $class = "\\app\\modules\\$m\\Module";
            if (class_exists($class) && method_exists($class, 'subNav')) {
                $list = $class::subNav();
            }
        }
        return $list;
    }

    public static function adddivider($visible = true)
    {
        $item = [];
        if ($visible) {
            $item = [
                'label' => '<div class="sidebar-divider"></div>'
            ];
        }
        return $item;
    }
}