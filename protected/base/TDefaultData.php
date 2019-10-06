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
use app\models\UserRole;
use app\modules\announcement\models\Category;
use app\modules\finance\models\Currency;
use app\modules\helpdesk\models\TicketType;
use app\modules\helpdesk\models\Type as HelpDeskType;
use app\modules\inventory\models\Type as InventoryType;
use app\modules\pms\models\Platform;
use app\modules\pms\models\ProjectType;
use app\modules\pms\models\TaskType;
use app\modules\qa\models\TestCaseType;
use app\modules\qa\models\TestPlan;
use app\modules\qa\models\Type;
use app\modules\skill\models\Type as SkillType;
use app\modules\support\models\SupportType;

class TDefaultData
{

    public static function data()
    {
        User::log(__FUNCTION__);

        Currency::sync();

        UserRole::addData([
            [
                'id' => 1,
                'title' => 'Directors',
                'rank_id' => 100000,
                'modules' => [
                    '*'
                ]
            ],

            [
                'id' => 2,
                'title' => 'GeneralManager',
                'rank_id' => 10000,
                'modules' => [
                    'attendance',
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training',
                    'review'
                ]
            ],
            [
                'id' => 3,
                'title' => 'Manager',
                'rank_id' => 1000,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training',
                    'review'
                ]
            ],
            [
                'id' => 4,
                'title' => 'TeamLead',
                'rank_id' => 500,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training'
                ]
            ],
            [
                'id' => 5,
                'title' => 'Employee',
                'rank_id' => 100,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training'
                ]
            ],
            [
                'id' => 6,
                'title' => 'Trainee',
                'rank_id' => 10
            ],
            [
                'id' => 7,
                'title' => 'External',
                'rank_id' => 1
            ],
            [
                'id' => 8,
                'title' => 'BDE',
                'rank_id' => 5000,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training',
                    'reports'
                ]
            ],
            [
                'id' => 9,
                'title' => 'Project Coordinator',
                'rank_id' => 9000,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training'
                ]
            ],
            [
                'id' => 10,
                'title' => 'IT Admins',
                'rank_id' => 50000,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training'
                ]
            ],
            [
                'id' => 11,
                'title' => 'HR Executive',
                'rank_id' => 2000,
                'modules' => [
                    'pms',
                    'favorite',
                    'qa',
                    'helpdesk',
                    'training',
                    'attendance',
                    'reviews'
                ]
            ]
        ]);

        User::addData([
            [
                'full_name' => 'admin',
                'email' => 'admin@toxsltech.com',
                'role_id' => User::ROLE_ADMIN,
                'password' => 'admin@123'
            ]
        ]);
        Type::addData([
            [
                'title' => 'Regression'
            ],
            [
                'title' => 'Sanity'
            ],
            [
                'title' => 'Bugs Resolved'
            ]
        ]);
        TestCaseType::addData([
            [
                'title' => 'Functionality Test Cases',
                'description' => 'Functionality Test Cases'
            ],
            [
                'title' => 'Database Test Cases',
                'description' => 'Database Test Cases'
            ]
        ]);
        TestPlan::addData([
            [
                'title' => 'All',
                'description' => 'All'
            ]
        ]);

        Platform::addData([
            [
                'title' => 'Designing',
                'description' => 'Designing'
            ],
            [
                'title' => 'PHP',
                'description' => 'PHP, Yii2, Web Development'
            ],
            [
                'title' => 'Android',
                'description' => 'Android'
            ],
            [
                'title' => 'IPhone',
                'description' => 'IOS, Swift, Objective C'
            ],
            [
                'title' => '.net',
                'description' => '.net, Microsoft tech'
            ],
            [
                'title' => 'Hybrid',
                'description' => 'Hybrid,Ionic'
            ],
            [
                'title' => 'Java/ROR',
                'description' => 'Java/ROR'
            ],
            [
                'title' => 'Scripts/Shell/Python',
                'description' => 'Scripts/Shell/Python'
            ],
            [
                'title' => 'Angular/Node',
                'description' => 'Angular/Node'
            ],
            [
                'title' => 'HR/Admin',
                'description' => 'HR/Admin/Non-IT'
            ],

            [
                'title' => 'Sales/Marketing',
                'description' => 'Sales/Marketing/Non-IT'
            ],
            [
                'title' => 'IT/Servers/Security',
                'description' => 'IT/Servers/Security'
            ]
        ]);

        ProjectType::addData([

            [
                'title' => 'Software Development',
                'description' => 'Software Development inlcuding Web, Mobile Apps'
            ],
            [
                'title' => 'SEO/Content',
                'description' => 'SEO/Content'
            ],
            [
                'title' => 'Marketing/Business/Sales',
                'description' => 'Marketing/Business/Sales'
            ],
            [
                'title' => 'IT/Hardware/Servers',
                'description' => 'IT/Hardware'
            ],

            [
                'title' => 'HR/Admin',
                'description' => 'Mobile Apps'
            ],
            [
                'title' => 'Finance/Accounting',
                'description' => 'Mobile Apps'
            ],
            [
                'title' => 'Others',
                'description' => 'Others'
            ]
        ]);
        SkillType::addData([
            [
                'title' => 'Mobile App Developement'
            ],
            [
                'title' => 'Web Developement'
            ],
            [
                'title' => 'Marketing'
            ],
            [
                'title' => 'Graphic Design'
            ],
            [
                'title' => 'IT Administration'
            ],
            [
                'title' => 'HR'
            ]
        ]);
        TaskType::addData([
            [
                'title' => 'Issue'
            ],
            [
                'title' => 'Functionality'
            ],
            [
                'title' => 'Change Request'
            ],
            [
                'title' => 'Test'
            ],
            [
                'title' => 'Features'
            ],
            [
                'title' => 'Activity'
            ]
        ]);
        SupportType::addData([
            [
                'title' => 'General'
            ],
            [
                'title' => 'Login/signup Problem'
            ],
            [
                'title' => 'Task Management'
            ],
            [
                'title' => 'Invoices'
            ],
            [
                'title' => 'Any other Problems'
            ]
        ]);

        HelpDeskType::addData([
            [
                'title' => 'HR',
                'description' => 'Click here to raise a ticket for any query regarding Leaves, Salary, Attendance, Work environment or Management.'
            ],
            [
                'title' => 'IT',
                'description' => 'Click here to raise a ticket for any issue or request regarding GIT Workflow, Web Hosting, Network or Internet 
                                  related problems, Server Maintenance, Computer Hardware and Software or any other IT related matter.'
            ]
        ]);
        TicketType::addData([
            [
                'title' => 'PC Hardware',
                'type_id' => 6
            ],
            [
                'title' => 'Software Problems',
                'type_id' => 6
            ],
            [
                'title' => 'Internet Related Problems',
                'type_id' => 6
            ],
            [
                'title' => 'Server maintenance',
                'type_id' => 6
            ],
            [
                'title' => 'Webhosting',
                'type_id' => 6
            ],
            [
                'title' => 'App Store  Management',
                'type_id' => 6
            ],
            [
                'title' => 'HR / Admin',
                'type_id' => 5
            ],
            [
                'title' => 'Email Problem',
                'type_id' => 6
            ],
            [
                'title' => 'GIT WorkFlow',
                'type_id' => 6
            ]
        ]);

        InventoryType::addData([
            [
                'title' => 'Packet'
            ],
            [
                'title' => 'Kilogram'
            ],
            [
                'title' => 'Other'
            ]
        ]);
        Category::addData([
            [
                'title' => 'General'
            ],
            [
                'title' => 'Event'
            ],
            [
                'title' => 'HR'
            ],
            [
                'title' => 'Critical'
            ]
        ]);

        User::log(__FUNCTION__ . "End");
    }
}

