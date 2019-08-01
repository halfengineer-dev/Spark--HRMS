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
use app\models\Feed;
use app\models\File;
use app\models\User;
use app\models\UserRole;
use app\modules\attendance\models\AccessCard;
use app\modules\comment\models\Comment;
use app\modules\company\models\Company;
use app\modules\employee\models\Designation;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\WorkHistory;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\qa\models\Request;
use app\modules\training\models\Session;
use yii\console\Controller;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\qa\models\Type;
use app\modules\finance\models\Currency;
use app\modules\skill\models\Skill;
use app\modules\employee\models\Skill as EmployeeSkill;
use app\modules\training\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\review\models\Feedback as ReviewFeedback;
use app\modules\review\models\My as MyFeedback;
use app\modules\poll\models\Post;
use app\modules\poll\models\Response;
use app\modules\qa\models\TestCaseType;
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
//define('SERVER_URL', 'http://192.168.10.33/');
define('SERVER_URL', 'http://localhost/promis-api/');

define('STATE_CHECK', true);

class MigrateDataController extends Controller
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
        $this->actionAttendanceEvent();
        $this->actionAttendance();
        $this->actionHolidays();
        $this-->actionInventory();
        $this->actionTickets();
        $this->actionWiki();
        // TODO:
   
        // $this->actionAssets();
        // $this->actionAnnoucement();
        // $this->actionVendors();
        // $this->actionWikis();
    }

    public function actionDepartment()
    {
        echo __FUNCTION__ . ":Loading :" . __FUNCTION__ . PHP_EOL;
        $data_json = @file_get_contents(SERVER_URL . "/api/project/departments");
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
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
        $data_json = @file_get_contents($url);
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
            $trainingSession->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($trainingSession->created_by_id);
            if ($user == null) {
                $trainingSession->created_by_id = 3;
            }
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $trainingSession . PHP_EOL;
                if (! $trainingSession->save()) {
                    VarDumper::dump($trainingSession->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $trainingSession . PHP_EOL;
                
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
    }
    
    
    private function saveTrainingFeedbacks($feedbacks)
    {
        foreach ($feedbacks as $feedback) {
            echo __FUNCTION__ . ":Reading  :" . $feedback['id'] . PHP_EOL;
            $model = Feedback::findOne($feedback['id']);
            if ($model != null) {
                continue;
            }
            $model = new Feedback();
            $model->loadDefaultValues();
            $model->setAttributes($feedback);
         
            $model->id = $feedback['id'];
            $model->knowledge = $feedback['knowledge'];
            $model->content	 = $feedback['content'];
            $model->communication = $feedback['communication'];
            $model->confidence = $feedback['confidence'];
            $model->comment = $feedback['comment'];
            $model->training_id = $feedback['training_id'];
            $model->created_on = $feedback['create_time'];
            $model->created_by_id = $feedback['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
           
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    public function actionProjects()
    {
        $i = 946;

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
            //return FALSE; 
            
            $project->id = $detail['id'];
            $project->client_id = $detail['client_id'];
            $project->manager_id = $detail['manager_id'];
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
                $this->saveProjectInvoices($detail['projectInvoices']);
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
    
    


    /**
     *
     * @param
     *            client
     * @param
     *            model
     */
    private function saveClient($client)
    {
        echo __FUNCTION__ . ":Loading Client: " . $client['name'] . PHP_EOL;
        // VarDumper::dump($client);
        $c = Client::findOne($client['id']);
        if ($c == null) {
            $model = new Client();
            $model->loadDefaultValues();
            $model->setAttributes($client);
            $model->id = $client['id'];
            $model->email = $client['contact_email'];
            $model->phone = empty($client['contact_phone']) ? 'none' : $client['contact_phone'];
            $model->address = empty($client['address']) ? 'unknown' : $client['address'];
            $model->created_on = $client['create_time'];
            $model->created_by_id = $client['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving Client: " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($client);
            }
        }
    }

    private function saveTasks($tasks)
    {
        foreach ($tasks as $task) {
            if (defined('STATE_CHECK')) {
                if ($task['state_id'] >= Task::STATE_CLOSED) {
                    continue;
                }
            }
            echo __FUNCTION__ . ":Reading  :" . $task['id'] . PHP_EOL;
            $model = Task::findOne($task['id']);
            if ($model != null) {
                continue;
            }
            $model = new Task();
            $model->loadDefaultValues();
            $model->setAttributes($task);
            $model->id = $task['id'];
            $model->created_on = $task['create_time'];
            $model->created_by_id = $task['create_user_id'];

            if (strtotime($model->start_date) > strtotime($model->end_date)) {
                $model->end_date = $model->start_date;
            }

            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            $user = User::findOne($model->assign_to_id);
            if ($user == null) {
                $model->assign_to_id = $model->created_by_id;
            }
            echo __FUNCTION__ . ":Saving Task :" . $model . PHP_EOL;

            try {

                if (! $model->save(false)) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($task);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
    }

    private function saveProjectMilestones($projectMilestones)
    {
        foreach ($projectMilestones as $milestone) {

            echo __FUNCTION__ . ":Reading  :" . $milestone['title'] . PHP_EOL;
            $model = Milestone::findOne($milestone['id']);
            if ($model != null) {
                continue;
            }
            $model = new Milestone();
            $model->loadDefaultValues();
            $model->setAttributes($milestone);
            $model->id = $milestone['id'];
            $model->created_on = $milestone['create_time'];
            $model->created_by_id = $milestone['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if (! empty($milestone['currency'])) {
                $this->saveCurrency($milestone['currency']);
                $model->currency_type = Currency::getByName($milestone['currency']['name'])->id;
            }
            echo __FUNCTION__ . ":Saving  :" . $milestone['title'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    private function saveProjectInvoices($projectInvoices)

    {
        foreach ($projectInvoices as $invoice) {

            echo __FUNCTION__ . ":Reading  :" . $invoice['ammount'] . PHP_EOL;
            $model = Invoice::findOne($invoice['id']);
            if ($model != null) {
                continue;
            }
            $model = new Invoice();
            $model->loadDefaultValues();
            $model->setAttributes($invoice);
            $model->id = $invoice['id'];
            $model->amount = $invoice['ammount'];

            $model->created_on = $invoice['create_time'];
            $model->created_by_id = $invoice['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if (! empty($invoice['currency'])) {
                $this->saveCurrency($invoice['currency']);

                $model->currency_type_id = Currency::getByName($invoice['currency']['name'])->id;
            }
            echo __FUNCTION__ . ":Saving  :" . $invoice['ammount'] . PHP_EOL;
            try {
                if (! $model->save()) {
                    VarDumper::dump($model);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
    }

    private function saveCurrency($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type['name'] . PHP_EOL;
        $model = Currency::findOne([
            'name' => $type['name']
        ]);
        if ($model != null) {
            return;
        }
        $model = new Currency();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        // $model->id = $type['id'];
        $model->state_id = Type::STATE_ACTIVE;
        echo __FUNCTION__ . ":Saving  :" . $type['name'] . PHP_EOL;
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
            echo $e->getTraceAsString();
        }
    }

    private function saveTeam($teams)
    {
        foreach ($teams as $team) {

            echo __FUNCTION__ . ":Reading  :" . $team['user_id'] . PHP_EOL;
            $model = Team::findOne([
                'project_id' => $team['project_id'],
                'user_id' => $team['user_id']
            ]);
            if ($model != null) {
                continue;
            }
            $model = new Team();
            $model->loadDefaultValues();
            $model->setAttributes($team);
            $model->project_id = $team['project_id'];
            $model->created_on = $team['create_time'];
            $model->created_by_id = $team['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $team['user_id'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($team);
                // return false;
            }
        }
    }

    private function saveTestRequests($testRequests)
    {
        foreach ($testRequests as $request) {

            echo __FUNCTION__ . ":Reading  :" . $request['title'] . PHP_EOL;
            $model = Request::findOne($request['id']);
            if ($model != null) {
                continue;
            }
            $model = new Request();
            $model->loadDefaultValues();
            $model->setAttributes($request);
            $model->id = $request['id'];
            $model->build_path = empty($request['path_info']) ? 'None' : $request['path_info'];
            $model->build_access = empty ($request['release_build'])? 'None': $request['release_build'];
            $model->platform_id = $request['platform_id'];
            $model->test_plan_id = empty($request['test_plan_id']) ? 1 : $request['test_plan_id'];
            $model->type_id = $request['type_id'];
            $model->result = empty($request['result']) ? '0' : '1';

            if (! empty($request['type'])) {
                $this->saveTestType($request['type']);
                $model->type_id = $request['type']['id'];
            }

            $model->created_on = $request['create_time'];
            $model->created_by_id = $request['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $request['title'] . PHP_EOL;
            try {

                if (! $model->save(false)) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($request);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
    }

    private function saveTestType($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type['title'] . PHP_EOL;
        $model = Type::findOne($type['id']);
        if ($model != null) {
            return;
        }
        $model = new Type();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = Type::STATE_ACTIVE;
        echo __FUNCTION__ . ":Saving  :" . $type['title'] . PHP_EOL;
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
            echo $e->getTraceAsString();
        }
    }

    private function savePlatforms($platforms)
    {
        foreach ($platforms as $platform) {

            echo __FUNCTION__ . ":Reading  :" . $platform['repo_url'] . PHP_EOL;
            $model = ProjectPlatform::findOne($platform['id']);
            if ($model != null) {
                continue;
            }
            $model = new ProjectPlatform();
            $model->loadDefaultValues();
            $model->setAttributes($platform);
            $model->id = $platform['id'];
            $model->created_on = $platform['create_time'];
            $model->created_by_id = $platform['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $platform['repo_url'] . PHP_EOL;
            try {

                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($platform);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
    }

    public function actionUsers()
    {
        $i = 0;

        while ($i < 700) {
            $i ++;

            $this->saveUserId($i);
        }
    }

    public function actionProfiles()
    {
        $query = User::find();

        foreach ($query->each() as $user) {

            $this->saveUserId($user->id, true);
        }
    }

    /**
     *
     * @param
     *            data
     * @param
     *            e
     */
    private function saveUserId($id, $loadProfile = false)
    {
        $user = User::find()->where([
            'id' => $id
        ])->one();

        if ($user != null) {
            return false;
        }

        $data_json = @file_get_contents(SERVER_URL . "/api/user/view/id/" . $id . '?full=' . $loadProfile);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['detail'])) {
            return false;
        }
        $data = $data['detail'];

        if (defined('STATE_CHECK')) {
            if ($data['state_id'] != User::STATE_ACTIVE) {
                return false;
            }
        }

        echo __FUNCTION__ . ":Loading User: " . $data['id'] . PHP_EOL;

        $user = new User();
        $user->loadDefaultValues();
        
        
        if(isset($data["last_action_time"]) && $data["last_action_time"] == "0000-00-00 00:00:00")
        {
            $data["last_action_time"] = null;
        }
        
        if(isset($data["last_password_change"]) && $data["last_password_change"] == "0000-00-00 00:00:00")
        {
            $data["last_password_change"] = null;
        }
        
        if(isset($data["last_visit_time"]) && $data["last_visit_time"] == "0000-00-00 00:00:00")
        {
            $data["last_visit_time"] = null;
        }
        
        $user->setAttributes($data);
        $user->id = $data['id'];
      

        $user->type_id = $data['department_id'];
        $user->created_on = $data['create_time'];
        
        if(isset($data['create_time']) && $data['create_time'] == "0000-00-00 00:00:00")
        {
            $user->created_on = null;
        }
        
        $user->created_by_id = $data['create_user_id'];

        if (! empty($data['role'])) {

            $role = $this->saveRole($data['role']);
            $user->role_id = $role->id;
        }

        if (! empty($data['company'])) {
            $this->saveCompany($data['company']);
        }
        if (! empty($data['department'])) {
            $this->saveDepartment($data['department']);
        }
        echo __FUNCTION__ . ":Saving User: " . $user->email . PHP_EOL;

        try {
            if (! $user->save(false)) {
                VarDumper::dump($user->errors);
                return false;
            }
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
            // return false;
        }
        echo __FUNCTION__ . ":Saved User: " . $user->email . PHP_EOL;

        if (! empty($data['files'])) {
            $this->saveFiles($data['files'], $user);
        }
        if (! empty($data['feeds'])) {
            $this->saveFeeds($data['feeds'], $user);
        }

        if (! empty($data['comments'])) {
            $this->saveComments($data['comments'], $user);
        }

        /*
         * TODO:
         */

        if ($loadProfile && ! empty($data['profiles'])) {
            $this->saveEmployee($data);
        }
    }

    /**
     *
     * @param
     *            role
     * @param
     *            model
     */
    private function saveRole($role)
    {
        $model = UserRole::findOne([
            'rank_id' => $role['rank_id']
        ]);
        if ($model == null) {
            $model = new UserRole();
            $model->loadDefaultValues();
            $model->setAttributes($role);
            $model->created_on = !empty($role['create_time'])?$role['create_time']:"";
            // $model->created_by_id = $role['create_user_id'];
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
            }
        }
        return $model;
    }

    private function saveEmployee($data)
    {
        $profile = $data['profiles'];
        $c = Profile::findOne($profile['id']);
        if ($c == null) {
            $model = new Profile();

            $model->loadDefaultValues();
            $model->setAttributes($profile);
            $model->id = $profile['user_id'];
            $model->full_name = $data['full_name'];
            $model->designation_id = empty($profile['offered_designation']) ? 4 : $profile['offered_designation'];
            $model->job_description = empty($profile['job_description']) ? "Yet to be defined" : $profile['job_description'];
            $model->date_of_birth = $profile['birthday_date'];
            $model->gender_type_id = $profile['gender'];
            $model->matrial_type_id = $profile['marital_status'];
            $model->company_id = $data['company_id'];
            $model->created_on = $profile['create_time'];
            $model->created_by_id = $profile['user_id'];
            $model->resume_id = $profile['user_id'];
            if (! empty($profile['manager_id'])) {
                $this->saveUserId($profile['manager_id']);
            }
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($profile);
                VarDumper::dump($model->errors);
                return false;
            }
            if (! empty($data['salaries'])) {
                $this->saveSalary($data['salaries']);
            }
            if (! empty($data['profileWorkHistories'])) {
                $this->saveWorkHistory($data['profileWorkHistories']);
            }
            if (isset($data['accessCards'])) {
                $this->saveAccesscard($data['accessCards']);
            }
        }
    }

    private function saveCompany($company)
    {
        $c = Company::findOne($company['id']);
        if ($c == null) {
            $model = new Company();
            $model->loadDefaultValues();
            $model->setAttributes($company);
            $model->id = $company['id'];
            $model->title = $company['name'];
            $model->legal_name = $company['name'];
            $model->created_on = $company['create_time'];
            $model->created_by_id = $company['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            } 
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($company);
                VarDumper::dump($model->errors);
            }
        }
    }

    /**
     *
     * @param
     *            model
     * @param
     *            department
     */
    private function saveDepartment($department)
    {
        $c = Department::findOne($department['id']);
        if ($c == null) {
            $model = new Department();
            $model->loadDefaultValues();
            $model->setAttributes($department);
            $model->id = $department['id'];
            $model->created_on = $department['create_time'];
            $model->manager_id = $department['manager_id'];

            $user = User::findOne($model->manager_id);
            if ($user == null) {
                $model->manager_id = 3;
            }
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
            try {
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
            echo __FUNCTION__ . ":Saved : " . $model . PHP_EOL;
        }
    }

    private function saveFeeds($feeds, $user)
    {
        foreach ($feeds as $feed) {
            echo __FUNCTION__ . ":Loading : " . $feed['content'] . PHP_EOL;
            $model = Feed::findOne($feed['id']);
            if ($model != null) {
                continue;
            }
            $model = new Feed();
            $model->loadDefaultValues();
            $model->setAttributes($feed);
            $model->id = $feed['id'];
            $model->model_type = get_class($user);
            $model->model_id = $user->id;
            $model->content = $feed['content'];
            $model->created_on = $feed['create_time'];
            $model->created_by_id = $feed['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $model->content . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    private function saveComments($comments, $user)
    {
        foreach ($comments as $comment) {
            echo __FUNCTION__ . ":Reading  :" . $comment['id'] . PHP_EOL;
            $model = Comment::findOne($comment['id']);
            if ($model != null || $user == null) {
                echo __FUNCTION__ . ":exists  :" . $model . PHP_EOL;
                continue;
            }
            $model = new Comment();
            $model->loadDefaultValues();
            $model->setAttributes($comment);
            $model->id = $comment['id'];
            $model->model_type = get_class($user);
            $model->model_id = $user->id;
            $model->comment = $comment['comment'];
            $model->created_on = $comment['create_time'];
            $model->created_by_id = $comment['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $model->comment . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    private function saveWorkHistory($profileWorkHistories)
    {
        foreach ($profileWorkHistories as $work) {

            echo __FUNCTION__ . ":Reading  :" . $work['company_name'] . PHP_EOL;
            $model = Package::findOne($work['id']);
            if ($model != null) {
                continue;
            }
            $model = new WorkHistory();
            $model->loadDefaultValues();
            $model->setAttributes($work);
            $model->id = $work['id'];
            $model->created_on = $work['create_time'];
            $model->created_by_id = $work['user_id'];
            $model->employee_id = $work['user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $work['company_name'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    private function saveSalary($salaries)
    {
        foreach ($salaries as $salary) {

            echo __FUNCTION__ . ":Reading  :" . $salary['salary_package'] . PHP_EOL;

            $model = Package::findOne($salary['id']);
            if ($model != null) {
                continue;
            }
            $model = new Package();
            $model->loadDefaultValues();
            $model->setAttributes($salary);
            $model->id = $salary['id'];
            $model->ctc = (int) $salary['ctc'] * 12;
            $model->gross = (int) $salary['salary_package'] * 12;
            $model->basic = $salary['salary_package'];
            $model->created_on = $salary['create_time'];
            $model->employee_id = $salary['user_id'];

            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $salary['salary_package'] . PHP_EOL;
            if (! $model->save()) {
                var_dump($salary);
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }

    private function saveFiles($files, $user)
    {
        foreach ($files as $file) {
            echo __FUNCTION__ . ":Loading : " . $file['name'] . PHP_EOL;
            $attachment = File::findOne($file['id']);
            if ($attachment != null) {
                continue;
            }
            $attachment = new File();
            $attachment->loadDefaultValues();
            $attachment->setAttributes($file);
            $attachment->id = $file['id'];
            // $attachment->model_type = $file['model_type'];
            $attachment->project_id = $file['project_id'];
            $attachment->model_id = $user->id;
            $attachment->model_type = get_class($user);
            $attachment->type_id = 0;
            $attachment->created_on = $file['create_time'];
            $attachment->created_by_id = $file['create_user_id'];
            $user = User::findOne($attachment->created_by_id);
            if ($user == null) {
                $attachment->created_by_id = 3;
            }
            $attachment->name = basename($file['name']);
            $filename = UPLOAD_PATH . StringHelper::basename($attachment->model_type) . '_' . $attachment->model_id . '_' . $attachment->name;
            if (file_exists($filename))
                unlink($filename);
            @file_put_contents($filename, file_get_contents($file['key']));
            $attachment->size = @filesize($filename);
            $attachment->key = basename($filename);
            echo __FUNCTION__ . ":Saving : " . $attachment->name . PHP_EOL;
            if (! $attachment->save()) {
                VarDumper::dump($attachment->errors);
                // return null;
            }
        }
    }

    private function saveAccesscard($accessCard)
    {
        foreach ($accessCard as $card) {

            echo __FUNCTION__ . ":Reading  :" . $card['card_id'] . PHP_EOL;
            $model = AccessCard::findOne($card['id']);
            if ($model != null) {
                continue;
            }
            $model = new AccessCard();
            $model->loadDefaultValues();
            $model->setAttributes($card);
            $model->id = $card['id'];
            $model->created_on = $card['create_time'];
            $model->created_by_id = $card['user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving  :" . $card['card_id'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }
    public function actionClients()
    {
        $url = SERVER_URL . "/api/project/clients";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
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
            $client->created_on = $detail['create_time'];
            $client->created_by_id = $detail['create_user_id'];
            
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
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;

            $skill = new Skill();
            $skill->loadDefaultValues();
            $skill->setAttributes($detail);
            $skill->id = $detail['id'];
            $skill->type_id =  $detail['type_id'];
            $skill->created_on = $detail['create_time'];
            $skill->created_by_id = $detail['create_user_id'];
    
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
    
    
    private function saveUserSkills($skills)
    {
        foreach ($skills as $skill) {
            
            echo __FUNCTION__ . ":Reading  User Skill :" . $skill['user_id'] . PHP_EOL;
            $model = EmployeeSkill::findOne([
                'skill_id' => $skill['skill_id'],
                'employee_id' => $skill['user_id']
            ]);
            if ($model != null) {
                continue;
            }
            $model = new EmployeeSkill();
            $model->loadDefaultValues();
            $model->setAttributes($skill);
            $model->skill_id = $skill['skill_id'];
            $model->employee_id = $skill['user_id'];
            $model->created_by_id = $skill['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            echo __FUNCTION__ . ":Saving User Skill :" . $skill['user_id'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($skill);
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
        Post::truncate();
        foreach ($data['list'] as $detail) {
            $poll = Post::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($poll != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['question'] . PHP_EOL;

            $poll = new Post();
            $poll->loadDefaultValues();
            $poll->setAttributes($detail);
            $poll->id = $detail['id'];
            $poll->created_on = $detail['create_time'];
            $poll->created_by_id = $detail['create_user_id'];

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
    
    private function savepollResponses($savepollResponses)
    {
        foreach ($savepollResponses as $savepollResponse) {
            
            echo __FUNCTION__ . ":Reading  :" . $savepollResponse['question_id'] . PHP_EOL;
            $model = Response::findOne($savepollResponse['id']);
            if ($model != null) {
                continue;
            }
            $model = new Response();
            $model->loadDefaultValues();
            $model->setAttributes($savepollResponse);
            $model->id = $savepollResponse['id'];
            $model->created_on = $savepollResponse['create_time'];
            $model->created_by_id = $savepollResponse['create_user_id'];
            
            echo __FUNCTION__ . ":Saving  :" . $savepollResponse['question_id'] . PHP_EOL;
            try {
                
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($reviewFeedback);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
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
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
            $goal = new Goal();
            $goal->loadDefaultValues();
            $goal->setAttributes($detail);
            $goal->id = $detail['id'];
            $goal->manager_id = $detail['manager_id'];
            $goal->user_id = $detail['user_id'];
            $goal->created_on = $detail['create_time'];
            $goal->created_by_id = $detail['create_user_id'];
            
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
                    MyFeedback::truncate();
                    $this->saveReviewSelves($detail['reviewSelves']);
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
      
    private function saveReviewFeedbacks($reviewFeedbacks)
    {
        foreach ($reviewFeedbacks as $reviewFeedback) {
            
            echo __FUNCTION__ . ":Reading  :" . $reviewFeedback['month_year'] . PHP_EOL;
            $model = ReviewFeedback::findOne($reviewFeedback['id']);
            if ($model != null) {
                continue;
            }
            $model = new ReviewFeedback();
            $model->loadDefaultValues();
            $model->setAttributes($reviewFeedback);
            $model->id = $reviewFeedback['id'];
            $model->created_on = $reviewFeedback['create_time'];
            $model->created_by_id = $reviewFeedback['create_user_id'];
            
            echo __FUNCTION__ . ":Saving  :" . $reviewFeedback['month_year'] . PHP_EOL;
            try {
                
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($reviewFeedback);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
    }
    
    private function saveReviewSelves($reviewSelves)
    {
        foreach ($reviewSelves as $reviewSelf) {
            
            echo __FUNCTION__ . ":Reading  :" . $reviewSelf['month_year'] . PHP_EOL;
            $model = MyFeedback::findOne($reviewSelf['id']);
            if ($model != null) {
                continue;
            }
            $model = new MyFeedback();
            $model->loadDefaultValues();
            $model->setAttributes($reviewSelf);
            $model->id = $reviewSelf['id'];
            $model->goal_id = $reviewSelf['goal_id'];
            $model->type_id = $reviewSelf['type_id'];
            $model->created_on = $reviewSelf['create_time'];
            $model->created_by_id = $reviewSelf['create_user_id'];
            
            echo __FUNCTION__ . ":Saving  :" . $reviewSelf['month_year'] . PHP_EOL;
            try {
                
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($reviewSelf);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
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
       
        foreach ($data['list'] as $detail) {
            $case = TestCase::findOne([
                'id' => $detail['id']
            ]);
            if ($case != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
            
            $case = new TestCase();
            $case->loadDefaultValues();
            $case->setAttributes($detail); 
            $case->id = $detail['id'];
            if (!empty($detail['type'])) {
                $this->saveTestCaseType($detail['type']);
                $case->type_id = $detail['type']['id'];
            }
            $case->expected_result = empty($detail['expected_result']) ? "-" : $detail['expected_result']; 
            $case->priority_id = empty($detail['priority_id']) ? "1" : $detail['priority_id'];
            $case->platform_id = empty($detail['platform_id']) ? "1" : $detail['platform_id'];
            $case->created_on = $detail['create_time'];
            $case->created_by_id = $detail['create_user_id'];
            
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
    
    private function saveTestCaseType($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type['title'] . PHP_EOL;
        $model = TestCaseType::findOne($type['id']);

        if ($model != null) {
            return;
        }
        $model = new TestCaseType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = TestCaseType::STATE_ACTIVE;
        $model->type_id = empty($type['type_id']) ? 1 : $type['type_id'];
        echo __FUNCTION__ . ":Saving  :" . $type['title'] . PHP_EOL;
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
            echo $e->getTraceAsString();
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
            echo __FUNCTION__ . ":Loaded :" . $detail['user_id'] . PHP_EOL;
            
            $attendance = new Record();
            $attendance->loadDefaultValues();
            $attendance->setAttributes($detail);
            $attendance->id = $detail['id'];
            $attendance->created_on = $detail['create_time'];
            $attendance->created_by_id = $detail['create_user_id'];
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $attendance . PHP_EOL;
                if (! $attendance->save()) {
                    VarDumper::dump($attendance->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $attendance . PHP_EOL;
                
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
                    VarDumper::dump($event->errors);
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
            
            $leaveRequest = new LeaveRequest();
            $leaveRequest->loadDefaultValues();
            $leaveRequest->setAttributes($detail);
            $leaveRequest->id = $detail['id'];
            $leaveRequest->start_date = isset($detail['start_date'])?$detail['start_date']:"" ;
            $leaveRequest->end_date = isset($detail['end_date'])?$detail['end_date']: "0000-00-00 00:00:00";
            $leaveRequest->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($leaveRequest->created_by_id);
            if ($user == null) {
                $leaveRequest->created_by_id = 3;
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
            echo __FUNCTION__ . ":Loaded :" . $item['id'] . PHP_EOL;
            
            $item = new Item();
            $item->loadDefaultValues();
            $item->setAttributes($detail);
            $item->id = $detail['id'];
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
    
    private function saveInventoryHistories($inventoryHistories)
    {
        foreach ($inventoryHistories as $inventoryHistory) {
            echo __FUNCTION__ . ":Reading  :" . $inventoryHistory['id'] . PHP_EOL;
            $model = Order::findOne($inventoryHistory['id']);
            if ($model != null) {
                continue;
            }
            $model = new Order();
            $model->loadDefaultValues();
            $model->setAttributes($inventoryHistory);
            
            $model->id = $inventoryHistory['id'];
            $model->inventory_item_id = $inventoryOrder['inventory_id'];
            $model->created_on = $inventoryHistory['create_time'];
            $model->created_by_id = $inventoryHistory['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }         
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }
    
    private function saveInventoryOrders($inventoryOrders)
    {
        foreach ($inventoryOrders as $inventoryOrder) {
            echo __FUNCTION__ . ":Reading  :" . $inventoryOrder['id'] . PHP_EOL;
            $model = Order::findOne($inventoryOrder['id']);
            if ($model != null) {
                continue;
            }
            $model = new Order();
            $model->loadDefaultValues();
            $model->setAttributes($inventoryOrder);      
            $model->id = $inventoryOrder['id'];
            $model->inventory_item_id = $inventoryOrder['inventory_id'];
            $model->created_on = $inventoryOrder['create_time'];
            $model->created_by_id = $inventoryOrder['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
    }
    
    public function actionTickets()
    {
        $url = SERVER_URL . "/api/project/tickets";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        Ticket::truncate();
        foreach ($data['list'] as $detail) {
            $ticket= Ticket::findOne([
                'id' => $detail['id']
            ]);
            if ($ticket != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $ticket['id'] . PHP_EOL;
            
            $ticket = new Ticket();
            $ticket->loadDefaultValues();
            $ticket->setAttributes($detail);
            $ticket->id = $detail['id'];
            $ticket->estimated_time = 0;
            $ticket->helpdesk_id = $detail['department_id'];
            $ticket->created_by_id = isset($detail['create_user_id'])? $detail['create_user_id']:"";
            $user = User::findOne($ticket->created_by_id);
            if ($user == null) {
                $ticket->created_by_id = 3;
            }            
            try {
                echo __FUNCTION__ . ":Saving : " . $ticket . PHP_EOL;
                if (! $ticket->save()) {
                    VarDumper::dump($ticket->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $ticket . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $ticket);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $ticket);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $ticket);
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
}