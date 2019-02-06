<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers\admin;

use app\controllers\DashboardController as BaseDashboardController;
use app\models\Platform;
use app\models\ProjectRole;
use app\models\ProjectType;
use app\models\SkillType;
use app\models\TaskType;
use app\models\User;
use app\modules\support\models\SupportType;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use app\models\Project;

class DashboardController extends BaseDashboardController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'welcome',
                            'default-data'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ]
                
                ]
            ]
        ];
    }

    public function actionIndex()
    {
        $this->updateMenuItems();
        if (User::isAdmin()) {
            return $this->render('index');
        } elseif (User::isManager()) {
            return $this->render('dashboard_manager');
        } else {
            $data = Project::MonthlyProjects();
            if (! \Yii::$app->user->identity->email_verified && ! User::isAdmin())
                \Yii::$app->getSession()->setFlash('error', 'Your email is not verified yet. Kindly check your email.');
            return $this->render('dashboard_user', [
                'data' => $data
            ]);
        }
    }

    public function actionWelcome()
    {
        return $this->render('welcome', [
            'user' => \Yii::$app->user->identity
        ]);
    }

    public static function MonthlySignups()
    {
        $date = new \DateTime();
        $date->modify('-12 months');
        $last = $date;
        $dates = array();
        $count = array();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');
            
            $count[$month] = (int) User::find()->where([
                'like',
                'created_on',
                $month
            ])->count();
        }
        return $count;
    }

    public function actionDefaultData()
    {
        Platform::addPlatForm([
            [
                'id' => Platform::PLATFORM_DESIGNING,
                'title' => 'Designing',
                'description' => 'Designing'
            ],
            [
                'id' => Platform::PLATFORM_PHP,
                'title' => 'PHP',
                'description' => 'PHP'
            ],
            [
                'id' => Platform::PLATFORM_ANDROID,
                'title' => 'Android',
                'description' => 'Android'
            ],
            [
                'id' => Platform::PLATFORM_IOS,
                'title' => 'IPhone',
                'description' => 'IOS'
            ],
            [
                'id' => Platform::PLATFORM_ANGULAR_NODE,
                'title' => 'Angular/Node',
                'description' => 'Angular/Node'
            ],
            [
                'id' => Platform::PLATFORM_HYBRID,
                'title' => 'Hyprid',
                'description' => 'Hyprid'
            ],
            [
                'id' => Platform::PLATFORM_DOTNET,
                'title' => '.net',
                'description' => '.net'
            ],
            [
                'id' => Platform::PLATFORM_JAVA,
                'title' => 'Java',
                'description' => 'Java'
            ],
            [
                'id' => Platform::PLATFORM_SCRIPTS,
                'title' => 'Scripts/Shell/Python',
                'description' => 'Scripts/Shell/Python'
            ]
        
        ]);
        ProjectRole::addProjectRole([
            [
                'id' => ProjectRole::OWNER,
                'title' => 'Owner',
                'description' => 'Owner'
            ],
            [
                'id' => ProjectRole::PARTNER,
                'title' => 'Partner',
                'description' => 'Partner'
            ],
            [
                'id' => ProjectRole::MANAGER,
                'title' => 'Manager',
                'description' => 'Manager'
            ],
            [
                'id' => ProjectRole::DEVELOPER,
                'title' => 'Developer',
                'description' => 'Developer'
            ],
            [
                'id' => ProjectRole::QA,
                'title' => 'QA',
                'description' => 'QA'
            ]
        
        ]);
        ProjectType::addProjectType([
            [
                'id' => ProjectType::OTHERS,
                'title' => 'Others',
                'description' => 'Others'
            ],
            [
                'id' => ProjectType::TESTING,
                'title' => 'Testing',
                'description' => 'Testing'
            ],
            [
                'id' => ProjectType::MOBILE_APP,
                'title' => 'Mobile Apps',
                'description' => 'Mobile Apps'
            ],
            [
                'id' => ProjectType::WEB,
                'title' => 'WebSite',
                'description' => 'WebSite'
            ]
        
        ]);
        SkillType::addSkillType([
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
            ]
        
        ]);
        TaskType::addTaskType([
            [
                'title' => 'Testing'
            ],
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
        SupportType::addSupportType([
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
        $msg = 'Done !! Add Data for platform , project role,project type and Skill type';
        \Yii::$app->session->setFlash('success', 'Done !!!');
        return $this->redirect(\Yii::$app->request->referrer);
    }
}
