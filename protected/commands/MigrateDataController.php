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
use app\modules\company\models\Company;
use app\modules\employee\models\Designation;
use app\modules\pms\models\Client;
use app\modules\training\models\Session;
use yii\console\Controller;
use yii\helpers\VarDumper;
use app\modules\skill\models\Skill;
use app\modules\training\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\poll\models\Post;
use yii\base\Exception;
use app\modules\qa\models\TestCase;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\inventory\models\Item;
use app\modules\inventory\models\Order;
use app\modules\inventory\models\Consume;
use app\modules\helpdesk\models\Ticket;
use app\modules\wiki\models\Document;
use app\modules\finance\models\Expense;
use app\modules\asset\models\Device;
use app\modules\pms\models\Project;
use app\modules\finance\models\Vendor;
use app\modules\pms\models\ProjectStatus;
use app\models\UserStatus;
use app\modules\announcement\models\Post as AnnouncementPost;
use app\modules\qa\models\Request;
use app\modules\qa\models\TestPlan;
use yii\helpers\StringHelper;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Package;
use app\modules\employee\models\WorkHistory;



define('SERVER_URL', 'http://192.168.10.33/');
//define('SERVER_URL', 'http://localhost/promis-api/');
define('STATE_CHECK', true);

class MigrateDataController extends TMigrateDataController
{

    const MAX = 1200;
    const MAX_TRAINING = 1000;

    public function actionIndex()
    {
         $this->actionDesignation();
        $this->actionUsers();
        $this->actionDepartment();
        $this->actionCompany();
        $this->actionClients();
        $this->actionProfiles();
        $this->actionProjects();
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
        $this->actionAnnoucements();   
        $this->actionProjectStatus();
        $this->actionUserStatus();
    
    }

    public function actionDepartment()
    {
        echo __FUNCTION__ . ":Loading :" . __FUNCTION__ . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;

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
            //$department->created_by_id = $detail['create_user_id'];

            try {
                if (! empty($detail['manager_id'])) {
                    $this->saveUserId($detail['manager_id']);
                }
                echo __FUNCTION__ . ":Saving : " . $department . PHP_EOL;
                if (! $department->save(false)) {
                    VarDumper::dump($department->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved Project: " . $department . PHP_EOL;
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $department);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $department);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $department);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }

    public function actionCompany()
    {
        $url = SERVER_URL . "/api/project/company";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['name'] . PHP_EOL;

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

                echo __FUNCTION__ . ":Saving : " . $company . PHP_EOL;
                if (! $company->save(false)) {
                    VarDumper::dump($company->errors);
                    VarDumper::dump($detail);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $company . PHP_EOL;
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
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }

    public function actionDesignation()
    {
        $url = SERVER_URL . "/api/project/designations";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;

            $designation = new Designation();
            $designation->loadDefaultValues();
            $designation->setAttributes($detail);
            $designation->id = $detail['id'];
            $designation->state_id = Designation::STATE_ACTIVE;
            $designation->created_on = $detail['create_time'];
            $designation->created_by_id = 1;

            try {

                echo __FUNCTION__ . ":Saving : " . $designation . PHP_EOL;
                if (! $designation->save(true)) {
                    VarDumper::dump($designation->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved Project: " . $designation . PHP_EOL;

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $designation);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $designation);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $designation);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionTrainings()
    {
        $url = SERVER_URL . "/api/project/trainings";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/525.13 (KHTML, like Gecko) Chrome/0.A.B.C Safari/525.13");
        $data_json = curl_exec($ch);
        curl_close($ch);
        
        //$data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Session::truncate();
        Feedback::truncate();
        foreach ($data['list'] as $detail) {
            $trainingSession= Session::findOne([
                'id' => $detail['id']
            ]);
            if ($trainingSession != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            $trainingSession = new Session();
            $trainingSession->loadDefaultValues();
            $trainingSession->setAttributes($detail);
            $trainingSession->id = $detail['id'];
            $trainingSession->room_id = 0;
            $trainingSession->trainer_id = isset($detail['trainer_id'])? $detail['trainer_id']:"";
            $trainer = User::findOne($trainingSession->trainer_id);
            if ($trainer == null) {
                $trainingSession->trainer_id = 3;
            }
            $trainingSession->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($trainingSession->created_by_id);
            if ($user == null) {
                $trainingSession->created_by_id = 3;
            }
            
            try {
                
                //echo __FUNCTION__ . ":Saving : " . $trainingSession . PHP_EOL;
                if (! $trainingSession->save()) {
                    VarDumper::dump($trainingSession->errors);
                    continue;
                }
               
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $trainingSession);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $trainingSession);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $trainingSession);
                }
                if (! empty($detail['feedbacks'])) {
                    $this->saveTrainingFeedbacks($detail['feedbacks']);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saved : training" . PHP_EOL;
    }
    

    public function actionProjects()
    {
        $i = 0;
        
        while ($i < self::MAX) {
            $i ++;
            $url = SERVER_URL . "/api/project/view/id/" . $i;
            echo __FUNCTION__ . ":Loading :" . $url . PHP_EOL;
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                echo __FUNCTION__ . ":Loading  failed:" . $url . PHP_EOL;
                continue;
            }
            $detail = $data['detail'];
            $project = Project::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($project == null) {
                $project = new Project();
            }

            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
            if (defined('STATE_CHECK')) {
                if ($detail['state_id'] >= Project::STATE_CLOSED) {
                    echo __FUNCTION__ . ":closed  :" . $i . PHP_EOL;
                    continue;
                }
            }
            
            $project->loadDefaultValues();
            $project->setAttributes($detail);
            
            //VarDumper::dump($detail);
            if(isset($project->actual_end_date) && $project->actual_end_date == "0000-00-00 00:00:00")
            {
                $project->actual_end_date = null;
            }
            if(isset($project->actual_start_date) && $project->actual_start_date == "0000-00-00 00:00:00")
            {
                $project->actual_start_date = null;
            }
            if(isset($project->planned_start_date) && $project->planned_start_date == "0000-00-00")
            {
                $project->planned_start_date = null;
            }
            if(isset($project->planned_end_date) && $project->planned_end_date == "0000-00-00")
            {
                $project->planned_end_date = null;
            }
            if($project->planned_start_date == null &&  $project->planned_end_date != null){
                $project->planned_start_date = $project->planned_end_date;
            }
            //return FALSE;
            if(isset($project->planned_end_date) && $project->planned_end_date != null)
            {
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
            echo __FUNCTION__ . ":Saving Project: " . $project . PHP_EOL;
            if (! $project->save()) {
                
                VarDumper::dump($project->errors);
                VarDumper::dump($detail);
                continue;
            }

            echo __FUNCTION__ . ":Saved Project: " . $project . PHP_EOL;

            if (! empty($detail['tasks'])) {
                $this->saveTasks($detail['tasks']);
            }
            if (! empty($detail['projectMilestones'])) {
                $this->saveProjectMilestones($detail['projectMilestones']);
            }
            if (! empty($detail['projectInvoices'])) {
                $this->saveProjectInvoices($detail['projectInvoices'],$project);
            }

            if (! empty($detail['team'])) {
                $this->saveTeam($detail['team']);
            }
            if (! empty($detail['testRequests'])) {
                $this->saveTestRequests($detail['testRequests']);
            }
            echo __FUNCTION__ . ": testRequests saved: " . PHP_EOL;
            if (! empty($detail['platforms'])) {
                $this->savePlatforms($detail['platforms']);
            }
            echo __FUNCTION__ . ": platforms saved: " . PHP_EOL;

            if (! empty($detail['comments'])) {
                $this->saveComments($detail['comments'], $project);
            }
            echo __FUNCTION__ . ": comments saved: " . PHP_EOL;
            if (! empty($detail['feeds'])) {
                $this->saveFeeds($detail['feeds'], $project);
            }
            echo __FUNCTION__ . ": feeds saved: " . PHP_EOL;
            if (! empty($detail['files'])) {
                $this->saveFiles($detail['files'], $project);
            }
        }
    }



    public function actionUsers()
    {
        $i = 0;
        while ($i < 720) {
            $i ++;
            $this->saveUserId($i,true);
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
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
           // echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        foreach ($data['list'] as $detail) {
            $client = Client::find()->where([
                'id' => $detail['id']
            ])->one();
            
            if ($client != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['name'] . PHP_EOL;
            
            $client = new Client();
            $client->loadDefaultValues();
            $client->setAttributes($detail);
            $client->id = $detail['id'];
            $client->email = isset($detail['contact_email'])?$detail['contact_email']:"none";
            $client->phone = isset($detail['contact_phone'])?$detail['contact_phone']:"none";
            $client->created_on = $detail['create_time'];
            $client->created_by_id = $detail['create_user_id'];
            $user = User::findOne($client->created_by_id);
            if ($user == null) {
                $client->created_by_id = 3;
            }
            try {
                
                echo __FUNCTION__ . ":Saving : " . $client . PHP_EOL;
                if (! $client->save(false)) {
                    VarDumper::dump($client->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $client . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $client);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $client);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $client);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionSkills()
    {
        $url = SERVER_URL . "/api/project/skills";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }

        foreach ($data['list'] as $detail) {
            $skill = Skill::find()->where([
                'id' => $detail['id']
            ])->one();
     
            if ($skill != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['id'].':'.$detail['title'] . PHP_EOL;
            if (! empty($detail['type'])) {
                $this->saveSkillType($detail['type']);
            }
            $skill = new Skill();
            $skill->loadDefaultValues();
            $skill->setAttributes($detail);
            $skill->id = $detail['id'];
            $skill->type_id =  $detail['type_id'];
            $skill->created_on = $detail['create_time'];
            $skill->created_by_id = $detail['create_user_id'];
            $user = User::findOne($skill->created_by_id);
            if ($user == null) {
                $skill->created_by_id = 3;
            }
    
            try {

                echo __FUNCTION__ . ":Saving : " . $skill . PHP_EOL;
                if (! $skill->save()) {
                    VarDumper::dump($skill->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $skill . PHP_EOL;

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $skill);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $skill);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $skill);
                }
                if (! empty($detail['userSkills'])) {
                    $this->saveUserSkills($detail['userSkills']);
                }
                echo __FUNCTION__ . ": user Skills saved: " . PHP_EOL;
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    

    public function actionPolls()
    {
        $url = SERVER_URL . "/api/project/polls";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }

        foreach ($data['list'] as $detail) {
            $poll = Post::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($poll != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['question'] . PHP_EOL;
            if ($detail['type_id'] != null){
                $this->savePollTypes($detail['type_id']+1);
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
            $poll->type_id =  $detail['type_id']+1;
            try {

                echo __FUNCTION__ . ":Saving : " . $poll . PHP_EOL;
                if (! $poll->save()) {
                    VarDumper::dump($poll->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $poll . PHP_EOL;
                
                if (! empty($detail['pollResponses'])) {
                    $this->savepollResponses($detail['pollResponses']);
                }
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $poll);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $poll);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $poll);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionReviews()
    {

        $url = SERVER_URL . "/api/project/reviews";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Goal::truncate();
        echo __FUNCTION__ . ":Deleting" . PHP_EOL;
        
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
                    'id'=>$detail['user_id'],
                    'state_id'=>User::STATE_ACTIVE         
                ]);
                if (empty($user)) {
                    continue;
                }
            }
            echo __FUNCTION__ . ":Loaded :" .$detail['id'] ."  ". $detail['title'] . PHP_EOL;
            $goal = new Goal();
            $goal->loadDefaultValues();
            $goal->setAttributes($detail);
            $goal->id = $detail['id'];
            $goal->manager_id = $detail['manager_id'];
            $manager = User::findOne($goal->manager_id);
            if ($manager == null) {
                $goal->manager_id  = 3;
            }
            $goal->user_id = $detail['user_id'];
            $goal->created_on = $detail['create_time'];
            $goal->created_by_id = $detail['create_user_id'];
            $user = User::findOne($goal->created_by_id);
            if ($user == null) {
                $goal->created_by_id = 3;
            }
            
            try {
                echo __FUNCTION__ . ":Saving : " . $goal . PHP_EOL;
                if (! $goal->save()) {
                    VarDumper::dump($goal->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $goal . PHP_EOL;
                
                if (! empty($detail['reviewFeedbacks'])) {
                    $this->saveReviewFeedbacks($detail['reviewFeedbacks']);
                }
                if (! empty($detail['reviewSelves'])) {
                    $this->saveReviewSelves($detail['reviewSelves']);
                }
                if (! empty($detail['comments']) && is_array($detail['comments'])) {
                    $this->saveComments($detail['comments'], $goal);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $goal);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
      
  
    public function actionTestCase()
    {
        $url = SERVER_URL . "/api/project/test-case";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
            if (!empty($detail['type'])) {
                $this->saveTestCaseType($detail['type']);
            }
            $case = new TestCase();
            $case->loadDefaultValues();
            $case->setAttributes($detail); 
            $case->id = $detail['id'];
            if (!empty($detail['type'])) {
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
                
                echo __FUNCTION__ . ":Saving : " . $case . PHP_EOL;
                if (! $case->save()) {
                    VarDumper::dump($case->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $case . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $case);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $case);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $case);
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
        $url = SERVER_URL . "/api/project/attendance";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
       
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
            //echo __FUNCTION__ . ":Loaded :" . $detail['user_id'] . PHP_EOL;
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
            $attendance->created_by_id = $detail['create_user_id'];
            $attendance->total_working_hours = isset($detail['total_working_hours'])?$detail['total_working_hours']:"00:00:00";
            $user = User::findOne($attendance->created_by_id);
            if ($user == null) {
                $attendance->created_by_id = 3;
            }
        
            
            try {
                
               // echo __FUNCTION__ . ":Saving : " . $attendance . PHP_EOL;
                if (! $attendance->save()) {
                    VarDumper::dump($attendance->errors);
                    continue;
                }
//echo __FUNCTION__ . ":Saved : " . $attendance . PHP_EOL;
                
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
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            } 
            echo __FUNCTION__ . ":Saved : Attendance"  . PHP_EOL;
        }
    }
    public function actionAttendanceEvent()
    {
        $url = SERVER_URL . "/api/project/attendance-event";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Event::truncate();
        foreach ($data['list'] as $detail) {
            $event= Event::findOne([
                'id' => $detail['id']
            ]);
            if ($event != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['user_id'] . PHP_EOL;
            
            $event = new Event();
            $event->loadDefaultValues();
            $event->setAttributes($detail);
            $event->id = $detail['id'];
            $event->type_id = $detail['event_type_id'];
            $event->created_on = $detail['create_time'];
            $event->machine_event_id = isset($detail['machine_event_id'])? $detail['machine_event_id']:0;
            $event->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($event->created_by_id);
            if ($user == null) {
                $event->created_by_id = 3;
            }
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $event . PHP_EOL;
                if (! $event->save()) {
                    VarDumper::dump($event->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $event . PHP_EOL;
                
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
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    public function actionHolidays()
    {
        $url = SERVER_URL . "/api/project/holidays";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Holiday::truncate();
        foreach ($data['list'] as $detail) {
            $holiday= Holiday::findOne([
                'id' => $detail['id']
            ]);
            if ($holiday != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $holiday['title'] . PHP_EOL;
            
            $holiday = new Holiday();
            $holiday->loadDefaultValues();
            $holiday->setAttributes($detail);
            $holiday->id = $detail['id'];
            $holiday->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($holiday->created_by_id);
            if ($user == null) {
                $holiday->created_by_id = 3;
            }
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $holiday . PHP_EOL;
                if (! $holiday->save()) {
                    VarDumper::dump($holiday->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $holiday . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $holiday);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $holiday);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $holiday);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    public function actionLeaveRequest()
    {
        $url = SERVER_URL . "/api/project/leave-requests";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        LeaveRequest::truncate();
        foreach ($data['list'] as $detail) {
            $leaveRequest= LeaveRequest::findOne([
                'id' => $detail['id']
            ]);
            if ($leaveRequest != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            $user = User::findOne($detail['create_user_id']);
            if ($user == null) {
                continue;
            } 
            $leaveRequest = new LeaveRequest();
            $leaveRequest->loadDefaultValues();
            $leaveRequest->setAttributes($detail);
            $leaveRequest->id = $detail['id'];
            $leaveRequest->start_date = isset($detail['start_date'])?$detail['start_date']:"" ;
            $leaveRequest->end_date = isset($detail['end_date'])?$detail['end_date']: "0000-00-00 00:00:00";
            $leaveRequest->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            
            if(isset($leaveRequest->created_on) && $leaveRequest->created_on == "0000-00-00 00:00:00")
            {
                $leaveRequest->created_on = null;
            }
            if(isset($leaveRequest->end_date) && $leaveRequest->end_date == "0000-00-00 00:00:00")
            {
                $leaveRequest->end_date = null;
            }
            try {
                
                echo __FUNCTION__ . ":Saving : " . $leaveRequest . PHP_EOL;
                if (! $leaveRequest->save()) {
                    VarDumper::dump($leaveRequest->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $leaveRequest . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $leaveRequest);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $leaveRequest);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $leaveRequest);
                } 
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionInventory()
    {
        $url = SERVER_URL . "/api/project/inventory";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Item::truncate();
        Order::truncate();
        Consume::truncate();
        foreach ($data['list'] as $detail) {
            $item= Item::findOne([
                'id' => $detail['id']
            ]);
            if ($item != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            $item = new Item();
            $item->loadDefaultValues();
            $item->setAttributes($detail);
            $item->id = $detail['id'];
            $item->type_id = $detail['type_id']+1;
            $item->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($item->created_by_id);
            if ($user == null) {
                $item->created_by_id = 3;
            }
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $item . PHP_EOL;
                if (! $item->save()) {
                    VarDumper::dump($item->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $item . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $item);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $item);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $item);
                }
                if (! empty($detail['inventoryOrders'])) {
                    $this->saveInventoryOrders($detail['inventoryOrders']);
                }
                if (! empty($detail['inventoryHistories'])) {
                    $this->saveInventoryHistories($detail['inventoryHistories']);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
      
    public function actionWikis()
    {
        $url = SERVER_URL . "/api/project/wikis";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
           // echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Document::truncate();
        foreach ($data['list'] as $detail) {
            $document= Document::findOne([
                'id' => $detail['id']
            ]);
            if ($document != null) {
                continue;
            }
          //  echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
           
            if(array_key_exists('type',$detail)){
                 if (!empty($detail['type'])) {
                    $this->saveDocumentTypes($detail['type']);
                } 
            }
           
            $document = new Document();
            $document->loadDefaultValues();
            $document->setAttributes($detail);
            $document->id = $detail['id'];
            $document->security_type_id = ($detail['security_type_id'] == 2)? 1:0;
            $document->created_on = $detail['create_time'];
            $document->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($document->created_by_id);
            if ($user == null) {
                $document->created_by_id = 3;
            }
            $document->type_id = (array_key_exists('type',$detail))?$detail['type']['id']:"1";
            if($document->type_id == 0){
                $document->type_id = 1;
            }
            if(isset($document->content) && strlen($document->content) > 64000 ){
                $document->content = strip_tags(StringHelper::truncate($document->content, 64000, '.'));
            }
            try {
                //echo __FUNCTION__ . ":Saving : " . $document . PHP_EOL;
                if (! $document->save()) {
                    VarDumper::dump($document->errors);
                    continue;
                }
               // echo __FUNCTION__ . ":Saved : " . $document . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $document);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $document);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $document);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saved :document " . PHP_EOL;
    }
 
    
    public function actionExpenses()
    {
        $url = SERVER_URL . "/api/project/expenses";
       // echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
           // echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }    
        Expense::truncate();
        foreach ($data['list'] as $detail) {
            $expense= Expense::findOne([
                'id' => $detail['id']
            ]);
            if ($expense != null) {
                continue;
            }
            //echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            if (! empty($detail['type'])) {
                $this->saveExpenseTypes($detail['type']);               
            }
            $expense = new Expense();
            $expense->loadDefaultValues();
            $expense->setAttributes($detail);
            $expense->id = $detail['id'];
            $expense->created_on = $detail['create_time'];
            $expense->currency_id = 1;
            $expense->company_id = isset($detail['company'])?$detail['company']['id']:1;
            $expense->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($expense->created_by_id);
            if ($user == null) {
                $expense->created_by_id = 3;
            }
            $expense->type_id = $detail['type_id'];
           
            try {
              //  echo __FUNCTION__ . ":Saving : " . $expense . PHP_EOL;
                if (! $expense->save()) {
                    VarDumper::dump($expense->errors);
                    continue;
                }
              //  echo __FUNCTION__ . ":Saved : " . $expense . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $expense);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $expense);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $expense);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saved : Expenses" . PHP_EOL;
    }

    public function actionAssets()
    {
        $url = SERVER_URL . "/api/project/assets";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
         $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch,CURLOPT_URL,$url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US) AppleWebKit/525.13 (KHTML, like Gecko) Chrome/0.A.B.C Safari/525.13");
        $data_json = curl_exec($ch);
        curl_close($ch);
       // $data_json = @file_get_contents($url); 
        $data = json_decode($data_json, true);
       if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Device::truncate();
        foreach ($data['list'] as $detail) {
            $device= Device::findOne([
                'id' => $detail['id']
            ]);
            if ($device != null) {
                continue;
            }
            //echo __FUNCTION__ . ":Loaded :" . $device['id'] . PHP_EOL;
            if (! empty($detail['type'])) {
                $this->saveAssetTypes($detail['type']);
                
            }
            $device = new Device();
            $device->loadDefaultValues();
            $device->setAttributes($detail);
            $device->id = $detail['id'];
            $device->created_on = $detail['create_time'];
            $device->company_id = isset($detail['company'])?$detail['company']['id']:1;
            $device->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($device->created_by_id);
            if ($user == null) {
                $device->created_by_id = 3;
            }
            if(isset($device->updated_on) && $device->updated_on == "0000-00-00 00:00:00")
            {
                $device->updated_on = null;
            }
            $device->type_id = $detail['type_id'];
         
            try {
             //   echo __FUNCTION__ . ":Saving : " . $device . PHP_EOL;
                if (! $device->save()) {
                    VarDumper::dump($device->errors);
                    continue;
                }
               // echo __FUNCTION__ . ":Saved : " . $device . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $device);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $device);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $device);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saved : Devices " . PHP_EOL;
    }
 
    public function actionAnnoucements()
    {
        $url = SERVER_URL . "/api/project/annoucements";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            if (isset($detail['type_id']) && $detail['type_id'] != null){
                $this->saveAnnouncementCategory($detail['type_id']+1);
            }
            $post = new AnnouncementPost();
            $post->loadDefaultValues();
            $post->setAttributes($detail);
            $post->id = $detail['id'];
            $post->created_on = $detail['create_time'];
            $post->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $post->type_id= isset($detail['type_id'])?$detail['type_id']+1:"";
            $user = User::findOne($post->created_by_id);
            if ($user == null) {
                $post->created_by_id = 3;
            }
            if(isset($post->created_on) && $post->created_on == "0000-00-00 00:00:00")
            {
                $post->created_on = null;
            }
            try {
                echo __FUNCTION__ . ":Saving : " . $post . PHP_EOL;
                if (! $post->save()) {
                    VarDumper::dump($post->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $post . PHP_EOL;
                
                if (isset($detail['department_id']) && $detail['department_id'] !=null) {
                    $this->saveAnnouncementPostUser($detail['department_id'],$post);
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
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionVendors()
    {
        $url = SERVER_URL . "/api/project/vendors";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            if ($detail['type_id'] != null){
                $this->saveVendorTypes($detail['type_id']+1);
            }
            $vendor = new Vendor();
            $vendor->loadDefaultValues();
            $vendor->setAttributes($detail);
            $vendor->id = $detail['id'];
            $vendor->full_name = ($detail['full_name'] != null)?$detail['full_name'] :"o";
            $vendor->state_id =  ($detail['state_id'] == 0)? Vendor::STATE_ACTIVE:Vendor::STATE_INACTIVE;
            $vendor->created_on = $detail['create_time'];
            $vendor->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($vendor->created_by_id);
            if ($user == null) {
                $vendor->created_by_id = 3;
            }
            $vendor->type_id= $detail['type_id']+1;
            try {
                echo __FUNCTION__ . ":Saving : " . $vendor . PHP_EOL;
                if (! $vendor->save()) {
                    VarDumper::dump($vendor->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $vendor . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $vendor);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $vendor);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $vendor);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    
    public function actionProjectStatus()
    {
        $url = SERVER_URL . "/api/project/project-status";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        ProjectStatus::truncate();
        foreach ($data['list'] as $detail) {
            $projectStatus = ProjectStatus::findOne([
                'id' => $detail['id']
            ]);
            if ($projectStatus != null) {
                continue;
            }
            //echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            $user = User::find()->where([
                'id' => $detail['create_user_id']
            ])->one();
            if($user == null ){
               // echo __FUNCTION__ . ":deleted  :" . $detail['create_user_id'] . PHP_EOL;
                continue;
            }
            if($user){
                if (defined('STATE_CHECK')) {
                    if ($user['state_id'] != User::STATE_ACTIVE) {
                        echo __FUNCTION__ . ":deleted  :" . $detail['create_user_id'] . PHP_EOL;
                        continue;
                    }
                }
            }
            $project = Project::findOne([
                'id' => $detail['project_id']
            ]);
            if($project  == null ){
                continue;
            }
             if( !empty ($detail['project'])){
                if (defined('STATE_CHECK')) {
                    if ($detail['project']['state_id'] >= Project::STATE_CLOSED) {
                        echo __FUNCTION__ . ":closed  :" . $detail['project_id'] . PHP_EOL;
                        continue;
                    }
                }
            }  
            $projectStatus = new ProjectStatus();
            $projectStatus->loadDefaultValues();
            $projectStatus->setAttributes($detail);
            $projectStatus->id = $detail['id'];
            $projectStatus->created_on = $detail['create_time'];
            $projectStatus->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($projectStatus->created_by_id);
            if ($user == null) {
                $projectStatus->created_by_id = 3;
            }
            if(isset($projectStatus->created_on) && $projectStatus->created_on == "0000-00-00 00:00:00")
            {
                $projectStatus->created_on = null;
            }
            try {
              //  echo __FUNCTION__ . ":Saving : " . $projectStatus . PHP_EOL;
                if (! $projectStatus->save()) {
                    VarDumper::dump($projectStatus->errors);
                    continue;
                }
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $projectStatus);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $projectStatus);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $projectStatus);
                }
                
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saved : Project Status". PHP_EOL;
    }
    
    public function actionUserStatus()
    {
        $url = SERVER_URL . "/api/project/user-status";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
           // echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            $user = User::find()->where([
                'id' => $detail['create_user_id']
            ])->one();
            if($user == null ){
                continue;
            }
            if($user){
                if (defined('STATE_CHECK')) {
                    if ($user['state_id'] != User::STATE_ACTIVE) {
                        echo __FUNCTION__ . ":deleted  :" . $detail['create_user_id'] . PHP_EOL;
                        continue;
                    }
                }
            }
           
            $userStatus = new UserStatus();
            $userStatus->loadDefaultValues();
            $userStatus->setAttributes($detail);
            $userStatus->id = $detail['id'];
            $userStatus->extra_time = isset($detail['extra_time'])? $detail['extra_time']:'0';
            $userStatus->final_time = isset($detail['final_time'])? $detail['final_time']:'0';
            $userStatus->work_time = isset($detail['work_time'])? $detail['work_time']:'0';
            $userStatus->created_on = $detail['create_time'];
            $userStatus->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($userStatus->created_by_id);
            if ($user == null) {
                $userStatus->created_by_id = 3;
            }
            if(isset($userStatus->created_on) && $userStatus->created_on == "0000-00-00 00:00:00")
            {
                $userStatus->created_on = null;
            }
            try {
              //  echo __FUNCTION__ . ":Saving : " . $userStatus . PHP_EOL;
                if (! $userStatus->save()) {
                    VarDumper::dump($userStatus->errors);
                    continue;
                }
                //echo __FUNCTION__ . ":Saved : " . $userStatus . PHP_EOL;
                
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
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }    
        echo __FUNCTION__ . ":Saved : user-status". PHP_EOL;
    }

}