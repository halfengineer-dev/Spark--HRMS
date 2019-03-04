<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */

namespace app\base;

use app\modules\pms\models\Platform;
use app\modules\pms\models\ProjectType;
use app\modules\pms\models\TaskType;
use app\modules\skill\models\Type as SkillType;
use app\modules\support\models\SupportType;
use app\modules\rbac\rules\UserRule;
use app\models\UserRole;



class TDefaultData
{
    public static function data()
    {
        UserRole::addData([
            [
                'title' => 'Directors',
                'rank_id' => 100000,
            ],
            [
                'title' => 'Business',
                'rank_id' => 1,
            ],
            [
                'title' => 'Users',
                'rank_id' => 1,
            ],
            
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
            ],
            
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
            ],
            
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
                'title' => 'Invoices '
            ],
            [
                'title' => 'Any other Problems'
            ]
            
        ]);
    }
}

