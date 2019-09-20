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
namespace app\commands;

use app\models\Department;
use app\models\User;
use app\models\UserStatus;
use app\modules\announcement\models\Post as AnnouncementPost;
use app\modules\asset\models\Device;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\company\models\Company;
use app\modules\employee\models\Designation;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Vendor;
use app\modules\inventory\models\Consume;
use app\modules\inventory\models\Item;
use app\modules\inventory\models\Order;
use app\modules\pms\models\Client;
use app\modules\pms\models\Project;
use app\modules\poll\models\Post;
use app\modules\qa\models\TestCase;
use app\modules\review\models\Goal;
use app\modules\skill\models\Skill;
use app\modules\training\models\Feedback;
use app\modules\training\models\Session;
use app\modules\wiki\models\Document;
use yii\base\Exception;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\employee\models\Warning;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Profile;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Agreement;
use app\modules\qa\models\Device as QaDevice;
use app\modules\employee\models\Document as EmployeeDocument;
use app\modules\employee\models\Template;
use app\modules\pms\models\Task;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Team;
use app\modules\qa\models\Request;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\ClientStatus;

/**
 * Import data from another server
 * @return string
 */
define('SERVER_URL', 'http://192.168.10.33/');
//define('SERVER_URL', 'http://localhost/promis-api/');
define('STATE_CHECK', true);
define('MIGRATION_IN_PROGRESS', 1 );
class MigrateDataController extends TMigrateDataController
{

    const MAX_PROJECTS = 1300;
	const MAX_USERS = 750;
    public function actionIndex()
    {

        $this->actionDesignation();
        $this->actionUsers();
        $this->actionAwardType();
        $this->actionWarnings();
        $this->actionUserRelieve();
        $this->actionDepartment();
        $this->actionCompany();
        $this->actionClients();
        $this->actionProfiles(); 
        $this->actionProjects();
        $this->actionReleaseSheetItems();
        $this->actionProjectAgreements();
        $this->actionTrainings();
        $this->actionPolls();
        $this->actionSkills();
        $this->actionReviews();
        $this->actionTestCase();
        $this->actionVendors();
        $this->actionInventory();
        $this->actionWikis();
        $this->actionExpenses();
        $this->actionAssets();
        $this->actionAttendanceEvent();
        $this->actionAttendance();
        $this->actionHolidays();
        $this->actionLeaveRequest();
        // $this->actionAnnoucements();
        $this->actionUserStatus();
        $this->actionQaDevices();
        $this->actionTemplate();
        $this->actionEmployeeDocuments(); 
    }

    public function actionDepartment()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/departments");
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Department::truncate();
        foreach ($data['list'] as $detail) {
            // var_dump($detail);
            $department = Department::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($department != null) {
                continue;
            }

            $department = new Department();
            $department->loadDefaultValues();
            $department->setAttributes($detail);
            $department->id = $detail['id'];
            $department->manager_id = $detail['manager_id'];
            $user = User::findOne($department->manager_id);
            if ($user == null) {
                $department->manager_id = 3;
            }
            $department->created_on = $detail['create_time'];
            // $department->created_by_id = $detail['create_user_id'];

            try {
                if (! empty($detail['manager_id'])) {
                    $this->saveUserId($detail['manager_id']);
                }

                if (! $department->save(false)) {
                    VarDumper::dump($department->errors);
                    continue;
                }
                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Department/model_id/".$department->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $department);
                }
                /* End of Feed data  */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Department/model_id/".$department->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $department);
                }
                /* End of Comments data */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Department/model_id/".$department->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $department);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionCompany()
    {
        $url = SERVER_URL . "/api/project/company";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        foreach ($data['list'] as $detail) {
            $company = Company::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($company != null) {
                continue;
            }

            $company = new Company();
            $company->loadDefaultValues();
            $company->setAttributes($detail);
            $company->id = $detail['id'];
            $company->title = current(explode(' ', $detail['name']));
            $company->legal_name = $detail['name'];
            $company->created_on = $detail['create_time'];
            $company->created_by_id = $detail['create_user_id'];
            $user = User::findOne($company->created_by_id);
            if ($user == null) {
                $company->created_by_id = 3;
            }

            try {

                if (! $company->save(false)) {
                    VarDumper::dump($company->errors);
                    VarDumper::dump($detail);
                    continue;
                }
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $company);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $company);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $company);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionDesignation()
    {
        $url = SERVER_URL . "/api/project/designations";
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        foreach ($data['list'] as $detail) {
            $designation = Designation::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($designation != null) {
                continue;
            }

            $designation = new Designation();
            $designation->loadDefaultValues();
            $designation->setAttributes($detail);
            $designation->id = $detail['id'];
            $designation->state_id = Designation::STATE_ACTIVE;
            $designation->created_on = $detail['create_time'];
            $designation->created_by_id = 1;

            try {

                if (! $designation->save(true)) {
                    VarDumper::dump($designation->errors);
                    continue;
                }
                
                /* Get all feeds of the designations */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Designation/model_id/".$designation->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $designation);
                }
                /* End of Feed data of the designations */
                
                /* Get all Comments of the designations */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Designation/model_id/".$designation->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $designation);
                }
                /* End of Comments data of the designations */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Designation/model_id/".$designation->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $designation);
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionTrainings()
    {
        $url = SERVER_URL . "/api/project/trainings";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/525.13 (KHTML, like Gecko) Chrome/0.A.B.C Safari/525.13");
        $data_json = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Session::truncate();
        Feedback::truncate();
        foreach ($data['list'] as $detail) {
            $trainingSession = Session::findOne([
                'id' => $detail['id']
            ]);
            if ($trainingSession != null) {
                continue;
            }

            $trainingSession = new Session();
            $trainingSession->loadDefaultValues();
            $trainingSession->setAttributes($detail);
            $trainingSession->id = $detail['id'];
            $trainingSession->room_id = 0;
            $trainingSession->trainer_id = isset($detail['trainer_id']) ? $detail['trainer_id'] : "";
            $trainer = User::findOne($trainingSession->trainer_id);
            if ($trainer == null) {
                $trainingSession->trainer_id = 3;
            }
            $trainingSession->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($trainingSession->created_by_id);
            if ($user == null) {
                $trainingSession->created_by_id = 3;
            }

            try {

                if (! $trainingSession->save()) {
                    VarDumper::dump($trainingSession->errors);
                    continue;
                }
                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Training/model_id/".$trainingSession->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $trainingSession);
                }
                /* End of Feed data */
                
                /* Get all Comments */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Training/model_id/".$trainingSession->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $trainingSession);
                }
                /* End of Comments data  */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Training/model_id/".$trainingSession->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $trainingSession);
                }
                if (! empty($detail['feedbacks'])) {
                    $this->saveTrainingFeedbacks($detail['feedbacks']);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionProjects()
    {
        $i = 0;
        while ($i < self::MAX_PROJECTS) {
            $i ++;
            $url = SERVER_URL . "/api/project/view/id/".$i;
            self::log( __FUNCTION__ . ":Loading :" . $url . PHP_EOL);
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                continue;
            }
            $detail = $data['detail'];
            $project = Project::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($project == null) {
                $project = new Project();
            }
            if (defined('STATE_CHECK')) {
                if ($detail['state_id'] >= Project::STATE_CLOSED) {
                    continue;
                }
            }

            $project->loadDefaultValues();
            $project->setAttributes($detail);

            // VarDumper::dump($detail);
            if (isset($project->actual_end_date) && $project->actual_end_date == "0000-00-00 00:00:00") {
                $project->actual_end_date = null;
            }
            if (isset($project->actual_start_date) && $project->actual_start_date == "0000-00-00 00:00:00") {
                $project->actual_start_date = null;
            }
            if (isset($project->planned_start_date) && $project->planned_start_date == "0000-00-00") {
                $project->planned_start_date = null;
            }
            if (isset($project->planned_end_date) && $project->planned_end_date == "0000-00-00") {
                $project->planned_end_date = null;
            }
            if ($project->planned_start_date == null && $project->planned_end_date != null) {
                $project->planned_start_date = $project->planned_end_date;
            }
            // return FALSE;
            if (isset($project->planned_end_date) && $project->planned_end_date != null) {
                if (strtotime($project->planned_start_date) > strtotime($project->planned_end_date)) {
                    $project->planned_end_date = $project->planned_start_date;
                }
            }

            $project->id = $detail['id'];
            $project->client_id = $detail['client_id'];
            $project->manager_id = $detail['manager_id'];
            $manager = User::findOne($project->manager_id);
            if ($manager == null) {
                $project->manager_id = 3;
            }
            $project->created_on = $detail['create_time'];
            $project->created_by_id = $detail['create_user_id'];

            if (! empty($detail['create_user_id'])) {
                $this->saveUserId($detail['create_user_id']);
                $user = User::findOne($project->created_by_id);
                if ($user == null) {
                    $project->created_by_id = 3;
                }
            }
            if (! empty($detail['company'])) {
                $this->saveCompany($detail['company']);
            }
            if (! empty($detail['client'])) {
                $this->saveClient($detail['client']);
            }
            if (! $project->save()) {

                VarDumper::dump($project->errors);
                VarDumper::dump($detail);
                continue;
            }

            self::log( __FUNCTION__ . ":Saved Project: " . $project . PHP_EOL);

            if (! empty($detail['tasks'])) {
                $this->saveTasks($detail['tasks']);
            } 
            if (! empty($detail['projectMilestones'])) {
                $this->saveProjectMilestones($detail['projectMilestones']);
            }
            if (! empty($detail['projectInvoices'])) {
                $this->saveProjectInvoices($detail['projectInvoices'], $project);
            }

             if (! empty($detail['team'])) {
                $this->saveTeam($detail['team']);
            }
            if (! empty($detail['testRequests'])) {
                $this->saveTestRequests($detail['testRequests']);
            } 
            self::log(__FUNCTION__ . ": testRequests saved: " . PHP_EOL);
            if (! empty($detail['platforms'])) {
                $this->savePlatforms($detail['platforms']);
            }
            self::log( __FUNCTION__ . ": platforms saved: " . PHP_EOL);
            if (! empty($detail['projectFeedbacks'])) {
                $this->saveprojectFeedbacks($detail['projectFeedbacks'],$project);
            }
            self::log( __FUNCTION__ . ": projectFeedbacks saved: " . PHP_EOL);
            
            if (! empty($detail['clientStatuses'])) {
                $this->saveClientStatuses($detail['clientStatuses'],$project);
            }
            self::log( __FUNCTION__ . ": clientStatuses saved: " . PHP_EOL);
            
            /* Get all feeds of the project */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Project/model_id/".$project->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $project);
            } 
            /* End of Feed data of the project */
            
            /* Get all Comments of the project */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Project/model_id/".$project->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $project);
            }
            $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Project/model_id/".$project->id);
            $files_data = json_decode($files_data_json, true);
            if ($files_data != null) {
                $files_data = $files_data['list'];
            }     
            if (! empty($files_data)) {
                $this->saveFiles($files_data, $project);
            } 
            /* End of Feed data of the project */
           
        }
    }

    public function actionUsers()
    {
        $i = 0;
        while ($i < self::MAX_USERS) {
            $i ++;
            $this->saveUserId($i, true);
        }
    }

    public function actionProfiles()
    {
        $query = User::find();

        foreach ($query->each() as $user) {

            $this->saveUserId($user->id, true);
        }
    }

    public function actionClients()
    {
        $url = SERVER_URL . "/api/project/clients";

        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        foreach ($data['list'] as $detail) {
            $client = Client::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($client != null) {
                continue;
            }

            $client = new Client();
            $client->loadDefaultValues();
            $client->setAttributes($detail);
            $client->id = $detail['id'];
            $client->email = isset($detail['contact_email']) ? $detail['contact_email'] : "none";
            $client->phone = isset($detail['contact_phone']) ? $detail['contact_phone'] : "none";
            $client->created_on = $detail['create_time'];
            $client->created_by_id = $detail['create_user_id'];


            $client->state_id = ($detail['state_id'] == 0)? Client::STATE_ACTIVE:Client::STATE_INACTIVE;
            $user = User::findOne($client->created_by_id);
            if ($user == null) {
                $client->created_by_id = 3;
            }
            if(isset($client->created_on) && $client->created_on == "0000-00-00 00:00:00")
            {
                $client->created_on = date('Y-m-d H:i:s');
            }
            try {

                if (! $client->save(false)) {
                    VarDumper::dump($client->errors);
                    continue;
                }

                /* Get all feeds of the project */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Project/model_id/".$client->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $client);
                }
                /* End of Feed data of the project */
                
                /* Get all Comments of the project */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Project/model_id/".$client->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $client);
                }
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Project/model_id/".$client->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $client);
                }
                /* End of Feed data of the project */
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionSkills()
    {
        $url = SERVER_URL . "/api/project/skills";

        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {

            return;
        }
        Skill::truncate();
        
        foreach ($data['list'] as $detail) {
            $skill = Skill::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($skill != null) {
                continue;
            }
            if (! empty($detail['type'])) {
                $this->saveSkillType($detail['type']);
            }
            $skill = new Skill();
            $skill->loadDefaultValues();
            $skill->setAttributes($detail);
            $skill->id = $detail['id'];
            $skill->type_id = $detail['type_id'];
            $skill->created_on = $detail['create_time'];
            $skill->created_by_id = $detail['create_user_id'];
            $user = User::findOne($skill->created_by_id);
            if ($user == null) {
                $skill->created_by_id = 3;
            }

            try {

                if (! $skill->save()) {
                    VarDumper::dump($skill->errors);
                    continue;
                }

                /* Get all feeds of the project */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Skill/model_id/".$skill->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $skill);
                }
                /* End of Feed data of the project */
                
                /* Get all Comments of the project */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Skill/model_id/".$skill->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $skill);
                }
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Skill/model_id/".$skill->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $skill);
                }
                if (! empty($detail['userSkills'])) {
                    $this->saveUserSkills($detail['userSkills']);
                }
                if (! empty($detail['projectSkills'])) {
                    $this->saveProjectSkills($detail['projectSkills']);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionPolls()
    {
        $url = SERVER_URL . "/api/project/polls";

        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }

        foreach ($data['list'] as $detail) {
            $poll = Post::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($poll != null) {
                continue;
            }

            if ($detail['type_id'] != null) {
                $this->savePollTypes($detail['type_id'] + 1);
            }
            $poll = new Post();
            $poll->loadDefaultValues();
            $poll->setAttributes($detail);
            $poll->id = $detail['id'];
            $poll->created_on = $detail['create_time'];
            $poll->created_by_id = $detail['create_user_id'];
            $user = User::findOne($poll->created_by_id);
            if ($user == null) {
                $poll->created_by_id = 3;
            }
            $poll->type_id = $detail['type_id'] + 1;
            try {

                if (! $poll->save()) {
                    VarDumper::dump($poll->errors);
                    continue;
                }

                if (! empty($detail['pollResponses'])) {
                    $this->savepollResponses($detail['pollResponses']);
                }
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $poll);
                }
                /* Get all feeds of the  PollResponse */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Poll/model_id/".$poll->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $poll);
                }
                /* End of Feed data of the PollResponse */
                
                /* Get all Comments of the PollResponse */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Poll/model_id/".$poll->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $poll);
                }
                /* End of Comments data of the PollResponse */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Poll/model_id/".$poll->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $poll);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionReviews()
    {
        $url = SERVER_URL . "/api/project/reviews";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Goal::truncate();

        foreach ($data['list'] as $detail) {
            $goal = Goal::findOne([
                'id' => $detail['id']
            ]);

            if ($goal != null) {
                continue;
            }
            if (defined('STATE_CHECK')) {
                if ($detail['state_id'] >= Goal::STATE_COMPLETED) {
                    continue;
                }
            }
            if ($detail['user_id']) {
                $user = User::findOne([
                    'id' => $detail['user_id'],
                    'state_id' => User::STATE_ACTIVE
                ]);
                if (empty($user)) {
                    continue;
                }
            }

            $goal = new Goal();
            $goal->loadDefaultValues();
            $goal->setAttributes($detail);
            $goal->id = $detail['id'];
            $goal->manager_id = $detail['manager_id'];
            $manager = User::findOne($goal->manager_id);
            if ($manager == null) {
                $goal->manager_id = 3;
            }
            $goal->user_id = $detail['user_id'];
            $goal->created_on = $detail['create_time'];
            $goal->created_by_id = $detail['create_user_id'];
            $user = User::findOne($goal->created_by_id);
            if ($user == null) {
                $goal->created_by_id = 3;
            }

            try {

                if (! $goal->save()) {
                    VarDumper::dump($goal->errors);
                    continue;
                }

                if (! empty($detail['reviewFeedbacks'])) {
                    $this->saveReviewFeedbacks($detail['reviewFeedbacks']);
                }
                if (! empty($detail['reviewSelves'])) {
                    $this->saveReviewSelves($detail['reviewSelves']);
                }
                /* Get all feeds of the  PollResponse */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ReviewGoal/model_id/".$goal->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $goal);
                }
                /* End of Feed data of the PollResponse */
                
                /* Get all Comments of the PollResponse */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ReviewGoal/model_id/".$goal->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $goal);
                }
                /* End of Comments data of the PollResponse */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ReviewGoal/model_id/".$goal->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $goal);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionTestCase()
    {
        $url = SERVER_URL . "/api/project/test-case";
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        TestCase::truncate();
        foreach ($data['list'] as $detail) {
            $case = TestCase::findOne([
                'id' => $detail['id']
            ]);
            if ($case != null) {
                continue;
            }

            if (! empty($detail['type'])) {
                $this->saveTestCaseType($detail['type']);
            }
            $case = new TestCase();
            $case->loadDefaultValues();
            $case->setAttributes($detail);
            $case->id = $detail['id'];
            if (! empty($detail['type'])) {
                $case->type_id = $detail['type']['id'];
            }
            $case->expected_result = empty($detail['expected_result']) ? "-" : $detail['expected_result'];
            $case->priority_id = empty($detail['priority_id']) ? "1" : $detail['priority_id'];
            $case->platform_id = empty($detail['platform_id']) ? "1" : $detail['platform_id'];
            $case->created_on = $detail['create_time'];
            $case->created_by_id = $detail['create_user_id'];
            $user = User::findOne($case->created_by_id);
            if ($user == null) {
                $case->created_by_id = 3;
            }
            try {

                if (! $case->save()) {
                    VarDumper::dump($case->errors);
                    continue;
                }

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $case);
                }
                /* Get all feeds of the Test Case */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/TestCase/model_id/".$case->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $case);
                }
                /* End of Feed data of the Test Case */
                
                /* Get all Comments of the Test Case */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/TestCase/model_id/".$case->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $case);
                }
                /* End of Comments data of the Test Case */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/TestCase/model_id/".$case->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $case);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }

    public function actionAttendance()
    {
        $year = "2019-01-01";
        $url = SERVER_URL . "/api/project/attendance/year/".$year;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        
        Record::truncate();
        foreach ($data['list'] as $detail) {
            $attendance = Record::findOne([
                'id' => $detail['id']
            ]);
            if ($attendance != null) {
                continue;
            }

            $userExist = User::findOne([
                'id' => $detail['user_id']
            ]);
            if ($userExist == null) {
                continue;
            }
            $attendance = new Record();
            $attendance->loadDefaultValues();
            $attendance->setAttributes($detail);
            $attendance->id = $detail['id'];
            $attendance->created_on = $detail['create_time'];
            $attendance->created_by_id = isset($detail['create_user_id'])?$detail['create_user_id']:"";
            $attendance->total_working_hours = isset($detail['total_working_hours']) ? $detail['total_working_hours'] : "00:00:00";
            $user = User::findOne($attendance->created_by_id);
            if ($user == null) {
                $attendance->created_by_id = 3;
            }

            try {

                if (! $attendance->save()) {
                    VarDumper::dump($attendance->errors);
                    continue;
                }

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $attendance);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $attendance);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $attendance);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionAttendanceEvent()
    {
        $year = "2019-01-01";
        $url = SERVER_URL . "/api/project/attendance-event/year/".$year;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Event::truncate();
        foreach ($data['list'] as $detail) {
            $event = Event::findOne([
                'id' => $detail['id']
            ]);
            if ($event != null) {
                continue;
            }
            $userExist = User::findOne($detail['user_id']);
            if ($userExist == null) {
                continue;
            }

            $event = new Event();
            $event->loadDefaultValues();
            $event->setAttributes($detail);
            $event->id = $detail['id'];
            $event->type_id = $detail['event_type_id'];
            $event->created_on = $detail['create_time'];
            $event->machine_event_id = isset($detail['machine_event_id']) ? $detail['machine_event_id'] : 0;
            $event->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($event->created_by_id);
            if ($user == null) {
                $event->created_by_id = 3;
            }

            try {

                if (! $event->save()) {
                    VarDumper::dump($event->errors);
                    continue;
                }

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $event);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $event);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $event);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionHolidays()
    {
        $url = SERVER_URL . "/api/project/holidays";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Holiday::truncate();
        foreach ($data['list'] as $detail) {
            $holiday = Holiday::findOne([
                'id' => $detail['id']
            ]);
            if ($holiday != null) {
                continue;
            }

            $holiday = new Holiday();
            $holiday->loadDefaultValues();
            $holiday->setAttributes($detail);
            $holiday->id = $detail['id'];
            $holiday->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($holiday->created_by_id);
            if ($user == null) {
                $holiday->created_by_id = 3;
            }

            try {

                if (! $holiday->save()) {
                    VarDumper::dump($holiday->errors);
                    continue;
                }

                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Holiday/model_id/".$holiday->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $holiday);
                }
                /* End of Feed data  */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Holiday/model_id/".$holiday->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $holiday);
                }
                /* End of Comments data */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Holiday/model_id/".$holiday->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $holiday);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionLeaveRequest()
    {
        $url = SERVER_URL . "/api/project/leave-requests";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/525.13 (KHTML, like Gecko) Chrome/0.A.B.C Safari/525.13");
        $data_json = curl_exec($ch);
        curl_close($ch);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        LeaveRequest::truncate();
        foreach ($data['list'] as $detail) {
            $leaveRequest = LeaveRequest::findOne([
                'id' => $detail['id']
            ]);
            if ($leaveRequest != null) {
                continue;
            }

            $user = User::findOne($detail['create_user_id']);
            if ($user == null) {
                continue;
            }
            $leaveRequest = new LeaveRequest();
            $leaveRequest->loadDefaultValues();
            $leaveRequest->setAttributes($detail);
            $leaveRequest->id = $detail['id'];
            $leaveRequest->start_date = isset($detail['start_date']) ? $detail['start_date'] : "";
            $leaveRequest->end_date = isset($detail['end_date']) ? $detail['end_date'] : "0000-00-00 00:00:00";
            $leaveRequest->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";

            if (isset($leaveRequest->created_on) && $leaveRequest->created_on == "0000-00-00 00:00:00") {
                $leaveRequest->created_on = null;
            }

            if (isset($leaveRequest->end_date) && $leaveRequest->end_date == "0000-00-00 00:00:00") {
                $leaveRequest->end_date = null;
            }
            try {

                if (! $leaveRequest->save()) {
                    VarDumper::dump($leaveRequest->errors);
                    continue;
                }

                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/LeaveApplication/model_id/".$leaveRequest->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $leaveRequest);
                }
                /* End of Feed data  */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/LeaveApplication/model_id/".$leaveRequest->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $leaveRequest);
                }
                /* End of Comments data */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/LeaveApplication/model_id/".$leaveRequest->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $leaveRequest);
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionInventory()
    {
        $url = SERVER_URL . "/api/project/inventory";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Item::truncate();
        Order::truncate();
        Consume::truncate();
        foreach ($data['list'] as $detail) {
            $item = Item::findOne([
                'id' => $detail['id']
            ]);
            if ($item != null) {
                continue;
            }

            $item = new Item();
            $item->loadDefaultValues();
            $item->setAttributes($detail);
            $item->id = $detail['id'];
            $item->type_id = $detail['type_id'] + 1;
            $item->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($item->created_by_id);
            if ($user == null) {
                $item->created_by_id = 3;
            }

            try {

                if (! $item->save()) {
                    VarDumper::dump($item->errors);
                    continue;
                }

                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Inventory/model_id/".$item->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $item);
                }
                /* End of Feed data */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Inventory/model_id/".$item->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $item);
                }
                /* End of Comments */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Inventory/model_id/".$item->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $item);
                }
                if (! empty($detail['inventoryOrders'])) {
                    $this->saveInventoryOrders($detail['inventoryOrders']);
                }
                if (! empty($detail['inventoryHistories'])) {
                    $this->saveInventoryHistories($detail['inventoryHistories']);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionWikis()
    {
        $url = SERVER_URL . "/api/project/wikis";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {

            return;
        }
        Document::truncate();
        foreach ($data['list'] as $detail) {
            $document = Document::findOne([
                'id' => $detail['id']
            ]);
            if ($document != null) {
                continue;
            }

            if (array_key_exists('type', $detail)) {
                if (! empty($detail['type'])) {
                    $this->saveDocumentTypes($detail['type']);
                }
            }

            $document = new Document();
            $document->loadDefaultValues();
            $document->setAttributes($detail);
            $document->id = $detail['id'];
            $document->security_type_id = ($detail['security_type_id'] == 2) ? 1 : 0;
            $document->created_on = $detail['create_time'];
            $document->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($document->created_by_id);
            if ($user == null) {
                $document->created_by_id = 3;
            }
            $document->type_id = (array_key_exists('type', $detail)) ? $detail['type']['id'] : "1";

            if (isset($document->content) && strlen($document->content) > 64000) {
                $document->content = strip_tags(StringHelper::truncate($document->content, 64000, '.'));
            }
            try {

                if (! $document->save()) {
                    VarDumper::dump($document->errors);
                    continue;
                }

                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Document/model_id/".$document->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $document);
                }
                /* End of Feed data */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Document/model_id/".$document->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $document);
                }
                /* End of Comments */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Document/model_id/".$document->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $document);
                }
          } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            } 
        }
    }

    public function actionExpenses()
    {
        $url = SERVER_URL . "/api/project/expenses";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {

            return;
        }
        Expense::truncate();
        foreach ($data['list'] as $detail) {
            $expense = Expense::findOne([
                'id' => $detail['id']
            ]);
            if ($expense != null) {
                continue;
            }

            if (! empty($detail['type'])) {
                $this->saveExpenseTypes($detail['type']);
            }
            $expense = new Expense();
            $expense->loadDefaultValues();
            $expense->setAttributes($detail);
            $expense->id = $detail['id'];
            $expense->created_on = $detail['create_time'];
            $expense->currency_id = 1;
            $expense->company_id = isset($detail['company']) ? $detail['company']['id'] : 1;
            $expense->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($expense->created_by_id);
            if ($user == null) {
                $expense->created_by_id = 3;
            }
            $expense->type_id = $detail['type_id'];

            try {

                if (! $expense->save()) {
                    VarDumper::dump($expense->errors);
                    continue;
                }

                /* Get all feeds of the Test Case */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Expense/model_id/".$expense->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $expense);
                }
                /* End of Feed data of the Test Case */
                
                /* Get all Comments of the Test Case */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Expense/model_id/".$expense->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $expense);
                }
                /* End of Comments data of the Test Case */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Expense/model_id/".$expense->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $expense);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionAssets()
    {
        $url = SERVER_URL . "/api/project/assets";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/525.13 (KHTML, like Gecko) Chrome/0.A.B.C Safari/525.13");
        $data_json = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Device::truncate();
        foreach ($data['list'] as $detail) {
            $device = Device::findOne([
                'id' => $detail['id']
            ]);
            if ($device != null) {
                continue;
            }

            if (! empty($detail['type'])) {
                $this->saveAssetTypes($detail['type']);
            }
            $device = new Device();
            $device->loadDefaultValues();
            $device->setAttributes($detail);
            $device->id = $detail['id'];
            $device->created_on = $detail['create_time'];
            $device->company_id = isset($detail['company']) ? $detail['company']['id'] : 1;
            $device->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($device->created_by_id);
            if ($user == null) {
                $device->created_by_id = 3;
            }
            if (isset($device->updated_on) && $device->updated_on == "0000-00-00 00:00:00") {
                $device->updated_on = null;
            }
            $device->type_id = $detail['type_id'];

            try {

                if (! $device->save()) {
                    VarDumper::dump($device->errors);
                    continue;
                }

                /* Get all feeds of the Test Case */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Asset/model_id/".$device->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $device);
                }
                /* End of Feed data of the Test Case */
                
                /* Get all Comments of the Test Case */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Asset/model_id/".$device->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $device);
                }
                /* End of Comments data of the Test Case */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Asset/model_id/".$device->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $device);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionAnnoucements()
    {
        $url = SERVER_URL . "/api/project/annoucements";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {

            return;
        }
        AnnouncementPost::truncate();
        foreach ($data['list'] as $detail) {
            $post = AnnouncementPost::findOne([
                'id' => $detail['id']
            ]);
            if ($post != null) {
                continue;
            }

            if (isset($detail['type_id']) && $detail['type_id'] != null) {
                $this->saveAnnouncementCategory($detail['type_id'] + 1);
            }
            $post = new AnnouncementPost();
            $post->loadDefaultValues();
            $post->setAttributes($detail);
            $post->id = $detail['id'];
            $post->created_on = $detail['create_time'];
            $post->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $post->type_id = isset($detail['type_id']) ? $detail['type_id'] + 1 : "";
            $user = User::findOne($post->created_by_id);
            if ($user == null) {
                $post->created_by_id = 3;
            }
            if (isset($post->created_on) && $post->created_on == "0000-00-00 00:00:00") {
                $post->created_on = null;
            }
            try {

                if (! $post->save()) {
                    VarDumper::dump($post->errors);
                    continue;
                }

                if (isset($detail['department_id']) && $detail['department_id'] != null) {
                    $this->saveAnnouncementPostUser($detail['department_id'], $post);
                }

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $post);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $post);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $post);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionVendors()
    {
        $url = SERVER_URL . "/api/project/vendors";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Vendor::truncate();
        foreach ($data['list'] as $detail) {
            $vendor = Vendor::findOne([
                'id' => $detail['id']
            ]);
            if ($vendor != null) {
                continue;
            }
            if ($detail['type_id'] != null) {
                $this->saveVendorTypes($detail['type_id'] + 1);
            }
            $vendor = new Vendor();
            $vendor->loadDefaultValues();
            $vendor->setAttributes($detail);
            $vendor->id = $detail['id'];
            $vendor->full_name = ($detail['full_name'] != null) ? $detail['full_name'] : "o";
            $vendor->state_id = ($detail['state_id'] == 0) ? Vendor::STATE_ACTIVE : Vendor::STATE_INACTIVE;
            $vendor->created_on = $detail['create_time'];
            if (! filter_var($vendor->email, FILTER_VALIDATE_EMAIL)) {
                $vendor->email = null;
            }
            $vendor->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($vendor->created_by_id);
            if ($user == null) {
                $vendor->created_by_id = 3;
            }
            if (isset($vendor->created_on) && $vendor->created_on == "0000-00-00 00:00:00") {
                $vendor->created_on = null;
            }
            $vendor->type_id = $detail['type_id'] + 1;
            try {

                if (! $vendor->save()) {
                    VarDumper::dump($vendor->errors);
                    continue;
                }

                /* Get all feeds of the Test Case */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Vendor/model_id/".$vendor->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $vendor);
                }
                /* End of Feed data of the Test Case */
                
                /* Get all Comments of the Test Case */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Vendor/model_id/".$vendor->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $vendor);
                }
                /* End of Comments data of the Test Case */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Vendor/model_id/".$vendor->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $vendor);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionUserStatus()
    {
        $url = SERVER_URL . "/api/project/user-status";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        UserStatus::truncate();
        foreach ($data['list'] as $detail) {
            $userStatus = UserStatus::findOne([
                'id' => $detail['id']
            ]);
            if ($userStatus != null) {
                continue;
            }

            $user = User::find()->where([
                'id' => $detail['create_user_id']
            ])->one();
            if ($user == null) {
                continue;
            }
            if ($user) {
                if (defined('STATE_CHECK')) {
                    if ($user['state_id'] != User::STATE_ACTIVE) {

                        continue;
                    }
                }
            }

            $userStatus = new UserStatus();
            $userStatus->loadDefaultValues();
            $userStatus->setAttributes($detail);
            $userStatus->id = $detail['id'];
            $userStatus->extra_time = isset($detail['extra_time']) ? $detail['extra_time'] : '0';
            $userStatus->final_time = isset($detail['final_time']) ? $detail['final_time'] : '0';
            $userStatus->work_time = isset($detail['work_time']) ? $detail['work_time'] : '0';
            $userStatus->created_on = $detail['create_time'];
            $userStatus->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($userStatus->created_by_id);
            if ($user == null) {
                $userStatus->created_by_id = 3;
            }
            if (isset($userStatus->created_on) && $userStatus->created_on == "0000-00-00 00:00:00") {
                $userStatus->created_on = null;
            }
            try {

                if (! $userStatus->save()) {
                    VarDumper::dump($userStatus->errors);
                    continue;
                }

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $userStatus);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $userStatus);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $userStatus);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionWarnings()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/warnings");
        $data = json_decode($data_json, true);
     
        if ($data == null || empty($data['list'])) {
            return;
        }
        Warning::truncate();
        foreach ($data['list'] as $detail) {
          
            $warning = Warning::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($warning != null) {
                continue;
            }
            $user = User::findOne($detail['user_id']);
            if ($user == null) {
                continue;
            }
         
            $warning = new Warning();
            $warning->loadDefaultValues();
            $warning->setAttributes($detail);
            $warning->id = $detail['id'];
            $warning->title = $warning->getType();
            $warning->content = $warning->getType();
            $warning->employee_id =  $detail['user_id'];
            $warning->created_on = $detail['create_time'];
            $warning->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($warning->created_by_id);
            if ($userCreated == null) {
                $warning->created_by_id = 3;
            }
            try {
                if (! $warning->save()) {
                    VarDumper::dump($warning->errors);
                    continue;
                }
                
                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Warning/model_id/".$warning->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $warning);
                }
                /* End of Feed data */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Warning/model_id/".$warning->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $warning);
                }
                /* End of Comments */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Warning/model_id/".$warning->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $warning);
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionAwardType()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/award-type");
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        AwardType::truncate();
        foreach ($data['list'] as $detail) {
            
            $awardType = AwardType::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($awardType != null) {
                continue;
            }
               
            $awardType = new AwardType();
            $awardType->loadDefaultValues();
            $awardType->setAttributes($detail);
            $awardType->id = $detail['id'];
            $awardType->state_id = ($detail['state_id'] == AwardType::STATE_INACTIVE)?AwardType::STATE_ACTIVE:AwardType::STATE_INACTIVE;
            $awardType->created_on = $detail['create_time'];
            $awardType->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($awardType->created_by_id);
            if ($userCreated == null) {
                $awardType->created_by_id = 3;
            }
            try {
                if (! $awardType->save()) {
                    VarDumper::dump($awardType->errors);
                    continue;
                }
                
                if (! empty($detail['achievements']) && is_array($detail['achievements'])) {
                    $this->saveAchievements($detail['achievements']);
                }
                /* Get all feeds */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/AwardType/model_id/".$awardType->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $awardType);
                }
                /* End of Feed data */
                
                /* Get all Comments  */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/AwardType/model_id/".$awardType->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $awardType);
                }
                /* End of Comments */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/AwardType/model_id/".$awardType->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $awardType);
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionUserRelieve()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/user-exit");
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        Relieve::truncate();
        foreach ($data['list'] as $detail) {
            
            $relieve = Relieve::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($relieve != null) {
                continue;
            }
            $profile= Profile::findOne([
                'id' =>$detail['user_id'],
                'state_id' => Profile::STATE_ACTIVE
            ]);
            if ($profile == null) {
                continue;
            }
            $relieve = new Relieve();
            $relieve->loadDefaultValues();
            $relieve->setAttributes($detail);
            $relieve->id = $detail['id'];
            $relieve->employee_id = $detail['user_id'];
            $relieve->title = $relieve->employee->full_name;
            $relieve->created_on = $detail['create_time'];
            $relieve->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($relieve->created_by_id);
            if ($userCreated == null) {
                $relieve->created_by_id = 3;
            }
            if(isset($relieve->settlement_date) && $relieve->settlement_date == "0000-00-00")
            {
                $relieve->settlement_date = date('Y-m-d');
            }
            if(empty($relieve->conclusion))
            {
                $relieve->conclusion = $relieve->reason;
            }
            try {
                if (! $relieve->save()) {
                    VarDumper::dump($relieve->errors);
                    continue;
                } 
              
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    public function actionReleaseSheetItems()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/release-sheet-items");
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        ReleaseSheetItem::truncate();
        
        foreach ($data['list'] as $detail) {
            
            $relieve = ReleaseSheetItem::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($relieve != null) {
                continue;
            }
            $project= Project::findOne([
                'id' =>$detail['project_id']
            ]);
            if ($project == null) {
                continue;
            }
            if (! empty($detail['releaseSheet']) && is_array($detail['releaseSheet'])) {
                $this->saveReleaseSheet($detail['releaseSheet']);
            }
            
            $releaseSheetItem = new ReleaseSheetItem();
            $releaseSheetItem->loadDefaultValues();
            $releaseSheetItem->setAttributes($detail);
            $releaseSheetItem->id = $detail['id'];
            $releaseSheetItem->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($releaseSheetItem->created_by_id);
            if ($userCreated == null) {
                $releaseSheetItem->created_by_id = 3;
            }
            try {
                if (! $releaseSheetItem->save()) {
                    VarDumper::dump($releaseSheetItem->errors);
                    continue;
                }
                /* Get all feeds of the ReleaseSheet*/
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ReleaseSheetItem/model_id/".$releaseSheetItem->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $releaseSheetItem);
                }
                /* End of Feed data of the ReleaseSheete*/
                
                /* Get all Comments of the ReleaseSheet */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ReleaseSheetItem/model_id/".$releaseSheetItem->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $releaseSheetItem);
                }
                /* End of Comments data of the ReleaseSheet*/
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ReleaseSheetItem/model_id/".$releaseSheetItem->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $releaseSheetItem);
                }
              
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionProjectAgreements()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/project-agreements");
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        Agreement::truncate();
        
        foreach ($data['list'] as $detail) {
            
            $projectAgreement = Agreement::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($projectAgreement != null) {
                continue;
            }
            $project= Project::findOne([
                'id' =>$detail['project_id']
            ]);
            if ($project == null) {
                continue;
            }
            
            $projectAgreement= new Agreement();
            $projectAgreement->loadDefaultValues();
            $projectAgreement->setAttributes($detail);
            $projectAgreement->id = $detail['id'];
            $projectAgreement->client_id = isset($detail['project'])?$detail['project']['client_id']:1;
            $projectAgreement->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($projectAgreement->created_by_id);
            if ($userCreated == null) {
                $projectAgreement->created_by_id = 3;
            }
            try {
                if (! $projectAgreement->save()) {
                    VarDumper::dump($projectAgreement->errors);
                    continue;
                }
                /* Get all feeds of the ReleaseSheet*/
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectAgreement/model_id/".$projectAgreement->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $projectAgreement);
                }
                /* End of Feed data of the ReleaseSheete*/
                
                /* Get all Comments of the ReleaseSheet */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectAgreement/model_id/".$projectAgreement->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $projectAgreement);
                }
                /* End of Comments data of the ReleaseSheet*/
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ProjectAgreement/model_id/".$projectAgreement->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $projectAgreement);
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionQaDevices()
    {
        $data_json = @file_get_contents(SERVER_URL . "/api/project/test-devices");
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        QaDevice::truncate();
        
        foreach ($data['list'] as $detail) {
            $device = QaDevice::find()->where([
                'id' => $detail['id']
            ])->one();
         
            if ($device != null) {
                continue;
            }
            $device= new QaDevice();
            $device->loadDefaultValues();
            $device->setAttributes($detail);
            $device->id = $detail['id'];
            $device->type_id = ($detail['type_id'] !=0)?$detail['type_id']:1;
            $device->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($device->created_by_id);

            if ($userCreated == null) {
                $device->created_by_id = 3;
            }
            try {
                if (! $device->save()) {
                    VarDumper::dump($device->errors);
                    continue;
                }
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionEmployeeDocuments()
    {
        $url = SERVER_URL . "/api/project/hr-letter";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
      
        if ($data == null || empty($data['list'])) {
            return;
        }

        foreach ($data['list'] as $detail) {
            $userExit= Profile::findActive()->andWhere([
                'resume_id' => $detail['user_id']
            ])->one();
            
            if ($userExit == null) {
                continue;
            }
            $employeeDocument = EmployeeDocument::find()->where([
                'id' => $detail['id']
            ])->one();
            
            if ($employeeDocument != null) {
                continue;
            }
            
            $employeeDocument = new EmployeeDocument();
            $employeeDocument->loadDefaultValues();
            $employeeDocument->setAttributes($detail);
            $employeeDocument->id = $detail['id'];
            $employeeDocument->employee_id = $detail['user_id'];
            $employeeDocument->created_on = $detail['create_time'];
            $employeeDocument->content = isset($detail['content'])?$detail['content']: $employeeDocument->type ;
            $employeeDocument->created_by_id = $detail['create_user_id'];
            $user = User::findOne($employeeDocument->created_by_id);
            if ($user == null) {
                $employeeDocument->created_by_id = 3;
            }
            if(isset($employeeDocument->created_on) && $employeeDocument->created_on == "0000-00-00 00:00:00")
            {
                $employeeDocument->created_on = null;
            }
            
            try {
                
                if (! $employeeDocument->save(false)) {
                    VarDumper::dump($employeeDocument->errors);
                    VarDumper::dump($detail);
                    continue;
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
    
    public function actionTemplate()
    {
        $url = SERVER_URL . "/api/project/template";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            return;
        }
        Template::truncate();
        foreach ($data['list'] as $detail) {
            $template = Template::findOne($detail['id']);       
            if ($template != null) {
                continue;
            }
            
            $template = new Template();
            $template->loadDefaultValues();
            $template->setAttributes($detail);
            $template->id = $detail['id'];
            $template->created_on = $detail['create_time'];
            $template->created_by_id = $detail['create_user_id'];
            $user = User::findOne($template->created_by_id);
            if ($user == null) {
                $template->created_by_id = 3;
            }
            if(isset($template->created_on) && $template->created_on == "0000-00-00 00:00:00")
            {
                $template->created_on = null;
            }
            /* Get all feeds */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Template/model_id/".$template->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $template);
            }
            /* End of Feed data */
            
            /* Get all Comments  */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Template/model_id/".$template->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $template);
            }
            /* End of Comments */
            $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Template/model_id/".$template->id);
            $files_data = json_decode($files_data_json, true);
            if ($files_data != null) {
                $files_data = $files_data['list'];
            }
            if (! empty($files_data)) {
                $this->saveFiles($files_data, $template);
            }
            try {
                
                if (! $template->save(false)) {
                    VarDumper::dump($template->errors);
                    VarDumper::dump($detail);
                    continue;
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }
}