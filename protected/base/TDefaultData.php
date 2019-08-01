<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\models\User;
use app\models\UserRole;
use app\modules\payroll\models\Head;
use app\modules\pms\models\Platform;
use app\modules\pms\models\ProjectType;
use app\modules\pms\models\TaskType;
use app\modules\qa\models\TestPlan;
use app\modules\skill\models\Type as SkillType;
use app\modules\support\models\SupportType;
use app\modules\feature\models\Feature;
use app\modules\feature\models\Type as FeatureType;
use app\modules\inventory\models\Type as InventoryType;
use app\modules\helpdesk\models\TicketType;
use app\modules\helpdesk\models\Type as HelpDeskType;
class TDefaultData
{

    public static function data()
    {
        User::log(__FUNCTION__);
        
        UserRole::addData([
            [
                'title' => 'Directors',
                'rank_id' => 100000
            ],
            
            [
                'title' => 'GeneralManager',
                'rank_id' => 10000
            ],
            [
                'title' => 'Manager',
                'rank_id' => 1000
            ],
            [
                'title' => 'TeamLead',
                'rank_id' => 500
            ],
            [
                'title' => 'Employee',
                'rank_id' => 100
            ],
            [
                'title' => 'Trainee',
                'rank_id' => 10
            ],
            [
                'title' => 'External',
                'rank_id' => 1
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
                'description' => 'PHP'
            ],
            [
                'title' => 'Android',
                'description' => 'Android'
            ],
            [
                'title' => 'IPhone',
                'description' => 'IOS'
            ],
            [
                'title' => 'Angular/Node',
                'description' => 'Angular/Node'
            ],
            [
                'title' => 'Hyprid',
                'description' => 'Hyprid'
            ],
            [
                'title' => '.net',
                'description' => '.net'
            ],
            [
                'title' => 'Java',
                'description' => 'Java'
            ],
            [
                'title' => 'Scripts/Shell/Python',
                'description' => 'Scripts/Shell/Python'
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
                'title' => 'Issues'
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
        Head::addData([
            [
                'title' => 'Basic'
            ],
            [
                'title' => 'HRA'
            ],
            [
                'title' => 'Convenience'
            ],
            
            [
                'title' => 'Medical'
            ],
            [
                'title' => 'Special Allowance'
            ],
            [
                'title' => 'LTA'
            ],
            
            [
                'title' => 'Bonus'
            ],
            [
                'title' => 'Gift'
            ],
            
            [
                'title' => 'Award'
            ],
            [
                'title' => 'TDS( Income Tax)',
                'type_id' => 1
            ],
            [
                'title' => 'PF Contribution',
                'type_id' => 1
            ],
            [
                'title' => 'ESI Contribution',
                'type_id' => 1
            ],
            [
                'title' => 'Professional Tax',
                'type_id' => 1
            ],
            [
                'title' => 'Employer PF Contribution',
                'type_id' => 1
            ],
            [
                'title' => 'Employer ESI Contribution',
                'type_id' => 1
            ],
            [
                'title' => 'Training Cost',
                'type_id' => 1
            ],
            [
                'title' => 'Loan',
                'type_id' => 1
            ],
            [
                'title' => 'Fine',
                'type_id' => 1
            ],
            [
                'title' => 'Recovery',
                'type_id' => 1
            ]
        ]);
        HelpDeskType::addData([
            [
                'title' => 'HR'
            ],
            [
                'title' => 'IT'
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
      
        
        if(\Yii::$app->hasModule('feature')){
            if(class_exists(\Yii::$app->modules['feature']['class'])){
                FeatureType::addData([
                    [
                        'title' => 'Features',
                    ],
                    
                ]);
                Feature::addData([
                    [
                        'title' => ' Project And Dashboard',
                        'icon' => 'expense',
                    ],
                    [
                        'title' => 'Reports And Finance',
                        'icon' => 'expense',
                    ],
                    [
                        'title' => 'Test Management System ( TMS)',
                        'icon' => 'expense',
                    ],
                    
                ]);
            } 
        }
      
        
        User::log(__FUNCTION__ . "End");
    }
}

