<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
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
use Exception;
use yii\console\Controller;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\qa\models\Type;
use app\modules\finance\models\Currency;
use app\modules\skill\models\Skill;
use app\modules\skill\models\Type as SkillType;
use app\modules\employee\models\Skill as EmployeeSkill;
use app\modules\training\models\Feedback;
define('SERVER_URL', 'http://localhost/promis-api');

define('STATE_CHECK', true);

class MigrateDataController extends Controller
{

    const MAX = 1200;
    const MAX_TRAINING = 10;

    public function actionIndex()
    {
        $this->actionDesignation();
        $this->actionUsers();
        $this->actionDepartment();
        $this->actionCompany();
        $this->actionClients();
        $this->actionProfiles();
        $this->actionProjects();
        $this->actionTraining();
        $this->actionSkills();
        $this->actionSkillType();
        $this->actionTrainingFeedback();
     
        // TODO:
   
        // $this->actionAssets();
        // $this->actionPolls();
        // $this->actionTickets();
        // $this->actionAnnoucement();
        // $this->actionVendors();
        // $this->actionReviews();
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
            // $department->created_by_id = $detail['create_user_id'];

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
            } catch (\Exception $e) {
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
            } catch (\Exception $e) {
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
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
    public function actionTraining()
    {
        $i = 0;
        while ($i < self::MAX_TRAINING) {
            $i ++;
            $url = SERVER_URL . "/api/training/view/id/" . $i;
            echo __FUNCTION__ . ":Loading :" . $url . PHP_EOL;
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                echo __FUNCTION__ . ":Loading  failed:" . $url . PHP_EOL;
                continue;
            }
           
            $detail = $data['detail'];
            $trainingSession = Session::find()->where([
                'id' => $detail['id']
            ])->one();
            
            if ($trainingSession == null) {
                $trainingSession = new Session();
            }
            
            $trainingSession->loadDefaultValues();
            $trainingSession->setAttributes($detail);
            
            $trainingSession->room_id = 0;
            
            if (! $trainingSession->save()) {
                
                VarDumper::dump($trainingSession->errors);
                VarDumper::dump($detail);
                
                continue;
            } 
           
        }
    }
    
    public function actionTrainingFeedback()
    {
        $url = SERVER_URL . "/api/training/feedback";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        
        $data = json_decode($data_json, true);
      
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        foreach ($data['list'] as $detail) {
            $feedback = Feedback::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($feedback != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['id'] . PHP_EOL;
            
            $feedback = new Feedback();
            $feedback->loadDefaultValues();
            $feedback->setAttributes($detail);
            $feedback->id = $detail['id'];
            $feedback->knowledge = $detail['knowledge'];
            $feedback->content	 = $detail['content	'];
            $feedback->communication = $detail['communication'];
            $feedback->confidence = $detail['confidence'];
            $feedback->comment = $detail['comment'];
            $feedback->training_id = $detail['training_id'];
            $feedback->created_on = $detail['create_time'];
            $feedback->created_by_id = $detail['create_user_id'];
            
            try {
                
                echo __FUNCTION__ . ":Saving : " . $feedback . PHP_EOL;
                if (! $feedback->save()) {
                    VarDumper::dump($feedback->errors);
                    continue;
                }
                echo __FUNCTION__ . ":Saved : " . $feedback . PHP_EOL;
                
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $feedback);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $feedback);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $feedback);
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }

    public function actionProjects()
    {
        $i = 947;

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
            $model->build_access = $request['release_build'];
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
        } catch (\Exception $e) {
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

        if (! empty($data['comments'])) {
            $this->saveComments($data['comments'], $user);
        }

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
            // $model->created_on = $role['create_time'];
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
//             $model->created_by_id = $company['create_user_id'];
//             $user = User::findOne($model->created_by_id);
//             if ($user == null) {
//                 $model->created_by_id = 3;
//             }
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
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    public function actionSkillType()
    {
        $url = SERVER_URL . "/api/project/skill-type";
        echo __FUNCTION__ . ":Loading : $url" . PHP_EOL;
        $data_json = @file_get_contents($url);
        
        $data = json_decode($data_json, true);
        
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        foreach ($data['list'] as $detail) {
            $skill = SkillType::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($skill != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
            
            $skill = new SkillType();
            $skill->loadDefaultValues();
            $skill->setAttributes($detail);
            $skill->id = $detail['id'];
            $skill->created_on = $detail['create_time'];
            //  $skill->created_by_id = $detail['create_user_id'];
            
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
            } catch (\Exception $e) {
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
            } catch (\Exception $e) {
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
        foreach ($data['list'] as $detail) {
            $poll = \app\modules\poll\models\Post::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($poll != null) {
                continue;
            }
            echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;

            $poll = new \app\modules\poll\models\Post();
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

                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $poll);
                }
                if (! empty($detail['comments'])) {
                    $this->saveComments($detail['comments'], $poll);
                }
                if (! empty($detail['feeds'])) {
                    $this->saveFeeds($detail['feeds'], $poll);
                }
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
    
   
}