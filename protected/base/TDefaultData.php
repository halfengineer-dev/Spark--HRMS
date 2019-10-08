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
use app\modules\attendance\models\Machine;
use app\modules\company\models\Company;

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
                'title' => 'Regression',
                'description' => 'Regression testing is a type of software testing which ensures that previously developed and tested software application working in the same way as it was working before recent code/configuration changes done.'
            ],
            [
                'title' => 'Sanity',
                'description' => 'Sanity testing is the surface level testing where QA engineer verifies that all the menus, functions, commands available in the product and project are working fine.'
            ],
            [
                'title' => 'Bugs Resolved',
                'decsription' => 'Bug Resolved is a state when all the bug stated by qa are fixed.'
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
                'title' => 'Issue',
                'description' => 'Select to generate a bug report while any error or bug found in coding.'
            ],
            [
                'title' => 'Functionality',
                'description' => 'Select from the drop-down list to assign a task related to functionality.'
            ],
            [
                'title' => 'Change Request',
                'description' => 'Change Reques'
            ],
            [
                'title' => 'Test',
                'description' => 'Select Test to generate a test request for testing after development.'
            ],
            [
                'title' => 'Features',
                'description' => 'Features'
            ],
            [
                'title' => 'Activity',
                'description' => 'Select Activity to review the activities performed on the task.'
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
                'description' => 'Some PC Hardware include Computer would not Start. Slow Internet.Computer is Slow.',
                'type_id' => 6
            ],
            [
                'title' => 'Software Problems',
                'description' => 'Some common software computer problems include, Peripheral commands interpreted incorrectly. Computer freezes.Computer is slow',
                'type_id' => 6
            ],
            [
                'title' => 'Internet Related Problems',
                'description' => 'Some common internet related problem like internet not working.',
                'type_id' => 6
            ],
            [
                'title' => 'Server Maintenance',
                'description' => 'Server maintenance is process of keeping a server software updated and running so that a computer network can operate smoothly and avoid downtime or loss of data.',
                'type_id' => 6
            ],
            [
                'title' => 'Webhosting',
                'description' => "Some common Webhosting problems include Web server is slow. Contact data is hard to find in hosting companys website.Everything is down, you are unable to log in to hosting panel.",
                'type_id' => 6
            ],
            [
                'title' => 'App Store Management',
                'description' => 'App Store Management',
                'type_id' => 6
            ],
            [
                'title' => 'HR / Admin',
                'description' => 'Select to raise a ticket for any query regarding GIT Workflow, Web Hosting, Network or Internet,Leaves, Salary, Attendance, Work environment or Management',
                'type_id' => 5
            ],
            [
                'title' => 'Email Problems',
                'description' => 'Email problems can arise with your account itself or with the configuration of your email.',
                'type_id' => 6
            ],
            [
                'title' => 'GIT WorkFlow',
                'description' => 'Select If you faced any problems related to Git.',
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
        Company::addData([
            [
                'title' => 'ToXSL',
                'legal_name' => 'ToXSL Technologies Private Limited',
                'address' => 'C-127, 2nd Floor, Phase 8 Industrial Area, Mohali, Punjab 160071',
                'country' => 'India',
                
            ]
        ]);
        Machine::addData([
            [
                'title' => "Gate 1",
                'gate_no' => 1,
                'company_id' => 1,
                'ip_address' => '192.168.10.115',
                'unique_id' => '192.168.10.115',
                'message' => "No one in the brief history of computing has ever written a piece of perfect software. It\'s unlikely that you\'ll be the first."
            ],
            [
                'title' => "Gate 2",
                'gate_no' => 2,
                'company_id' => 1,
                'ip_address' => '192.168.10.116',
                'unique_id' => '192.168.10.116',
                'message' => "Every great developer you know got there by solving problems they were unqualified to solve until they actually did it."
            ]
        ]);

        User::log(__FUNCTION__ . "End");
    }
}

