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
use app\modules\asset\models\Type as AssetType;
use app\modules\attendance\models\AccessCard;
use app\modules\comment\models\Comment;
use app\modules\company\models\Company;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Skill as EmployeeSkill;
use app\modules\employee\models\WorkHistory;
use app\modules\finance\models\Currency;
use app\modules\finance\models\ExpenseType;
use app\modules\inventory\models\Order;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\ProjectPlatform;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\poll\models\Response;
use app\modules\qa\models\Request;
use app\modules\qa\models\TestCase;
use app\modules\qa\models\TestCaseType;
use app\modules\qa\models\Type;
use app\modules\review\models\Feedback as ReviewFeedback;
use app\modules\review\models\My as MyFeedback;
use app\modules\training\models\Feedback;
use app\modules\wiki\models\DocumentType;
use yii\base\Exception;
use yii\console\Controller;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\finance\models\VendorType;
use app\modules\announcement\models\Category as AnnouncementCategory;
use app\modules\announcement\models\PostUser as PostUser;
use app\modules\poll\models\Type as PollType;
use app\modules\qa\models\TestPlan;
use app\modules\skill\models\Type as SkillType;
use app\modules\inventory\models\Consume;
class TMigrateDataController extends Controller
{

    protected function saveTrainingFeedbacks($feedbacks)
    {
        foreach ($feedbacks as $feedback) {
           // echo __FUNCTION__ . ":Reading  :" . $feedback['id'] . PHP_EOL;
            $model = Feedback::findOne($feedback['id']);
            if ($model != null) {
                continue;
            }
            $model = new Feedback();
            $model->loadDefaultValues();
            $model->setAttributes($feedback);

            $model->id = $feedback['id'];
            $model->knowledge = $feedback['knowledge'];
            $model->content = $feedback['content'];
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
        echo __FUNCTION__ . ":Saved  : Training Feedback". PHP_EOL;
    }

    /**
     *
     * @param
     *            client
     * @param
     *            model
     */
    protected function saveClient($client)
    {
       // echo __FUNCTION__ . ":Loading Client: " . $client['name'] . PHP_EOL;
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
            //echo __FUNCTION__ . ":Saving Client: " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($client);
            }
        }
        echo __FUNCTION__ . ":Saving Client: Clients". PHP_EOL;
    }

    protected function saveTasks($tasks)
    {
        foreach ($tasks as $task) {
            if (defined('STATE_CHECK')) {
                if ($task['state_id'] >= Task::STATE_CLOSED) {
                    continue;
                }
            }
            //echo __FUNCTION__ . ":Reading  :" . $task['id'] . PHP_EOL;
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
            $model->type_id = $task['type_id']+1;
            $model->actual_time = isset($task['actual_time'])?$task['actual_time']:'0';
            if (strtotime($model->start_date) > strtotime($model->end_date)) {
                $model->end_date = $model->start_date;
            }
            if(isset($model->start_date) && $model->start_date == "0000-00-00 00:00:00")
            {
                $model->start_date = null;
            }
            if(isset($model->end_date) && $model->end_date == "0000-00-00 00:00:00")
            {
                $model->end_date = null;
            }
            if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            if(isset($model->conclusion) && strlen($model->conclusion) > 256 ){
                $model->conclusion = strip_tags(StringHelper::truncate($model->conclusion, 256, '.'));
            }
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            $user = User::findOne($model->assign_to_id);
            if ($user == null) {
                $model->assign_to_id = $model->created_by_id;
            }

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
        echo __FUNCTION__ . ":Saving Task : Task". PHP_EOL;
    }

    protected function saveProjectMilestones($projectMilestones)
    {
        foreach ($projectMilestones as $milestone) {

          //  echo __FUNCTION__ . ":Reading  :" . $milestone['title'] . PHP_EOL;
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
            if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            if(isset($model->planned_start_date	) && $model->planned_start_date	 == "0000-00-00")
            {
                $model->planned_start_date = null;
            }
            if(isset($model->planned_end_date	) && $model->planned_end_date	 == "0000-00-00")
            {
                $model->planned_end_date = null;
            }
            if(isset($model->actual_end_date) && $model->actual_end_date == "0000-00-00 00:00:00")
            {
                $model->actual_end_date = null;
            }
            if(isset($model->actual_start_date) && $model->actual_start_date == "0000-00-00 00:00:00")
            {
                $model->actual_start_date = null;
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
        echo __FUNCTION__ . ":Saving  : MileStones". PHP_EOL;
    }

    protected function saveProjectInvoices($projectInvoices,$project)

    {
        foreach ($projectInvoices as $invoice) {

            //echo __FUNCTION__ . ":Reading  :" . $invoice['ammount'] . PHP_EOL;
            $model = Invoice::findOne($invoice['id']);
            if ($model != null) {
                continue;
            }
            $model = new Invoice();
            $model->loadDefaultValues();
            $model->setAttributes($invoice);
            $model->id = $invoice['id'];
            $model->amount = $invoice['ammount'];
            $model->client_id = isset($project['client_id'])?$project['client_id']:'1';
            $model->company_id = isset($invoice['project']['company_id'])?$invoice['project']['company_id']:'1';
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
            if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            
            try {
                if (! $model->save()) {
                    VarDumper::dump($model);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            } 
        }
        echo __FUNCTION__ . ":Saving  : Invoices". PHP_EOL;
    }

    protected function saveCurrency($type)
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

    protected function saveTeam($teams)
    {
        foreach ($teams as $team) {

            echo __FUNCTION__ . ":Reading  :" . $team['user_id'] . PHP_EOL;
            $user = User::findOne($team['user_id']);
            if ($user == null) {
                continue;
            }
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
            if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            echo __FUNCTION__ . ":Saving  :" . $team['user_id'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($team);
                // return false;
            }
        }
    }

    protected function saveTestRequests($testRequests)
    {
        foreach ($testRequests as $request) {

            echo __FUNCTION__ . ":Reading  :" . $request['title'] . PHP_EOL;
            $model = Request::findOne($request['id']);
            if ($model != null) {
                continue;
            }
            if (! empty($request['type'])) {
                $this->saveTestType($request['type']);
            }
            if (! empty($request['testPlan'])) {
                $this->saveTestPlan($request['testPlan']);
            }
            $model = new Request();
            $model->loadDefaultValues();
            $model->setAttributes($request);
            $model->id = $request['id'];
            $model->build_path = empty($request['path_info']) ? 'None' : $request['path_info'];
            $model->build_access = empty($request['release_build']) ? 'None' : $request['release_build'];
            $model->platform_id = $request['platform_id'];
            $model->test_plan_id = empty($request['test_plan_id']) ? 1 : $request['test_plan_id'];
            $model->type_id = $request['type_id'];
            $model->result = empty($request['result']) ? '0' : '1';
            if (! empty($request['type'])) {
                $model->type_id = $request['type']['id'];
            }

            $model->created_on = $request['create_time'];
            $model->created_by_id = $request['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if(isset($model->update_time) && $model->update_time == "0000-00-00 00:00:00")
            {
                $model->update_time = null;
            }
            if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            if(isset($model->start_date) && $model->start_date == "0000-00-00 00:00:00")
            {
                $model->start_date = null;
            }
            if(isset($model->end_date) && $model->end_date == "0000-00-00 00:00:00")
            {
                $model->end_date = null;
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

    protected function saveTestPlan($plan)
    {
        echo __FUNCTION__ . ":Reading  :" . $plan['title'] . PHP_EOL;
        $model = TestPlan::findOne($plan['id']);
        if ($model != null) {
            return;
        }
        $model = new TestPlan();
        $model->loadDefaultValues();
        $model->setAttributes($plan);
        $model->id = $plan['id'];
        $model->state_id = TestPlan::STATE_ACTIVE;
        $model->platform_id = isset($plan['platform_id']) ? $plan['platform_id'] : 1;
        $model->test_case_type_id = isset($plan['test_case_type_id']) ? $plan['test_case_type_id'] : '1';
        $model->created_on = $plan['create_time'];
        $model->created_by_id = $plan['create_user_id'];
        if($plan['type_id'] == '0' || $plan['type_id'] == 0){
            $model->type_id=1;
        }
        if($model['test_case_type_id'] == '0' || $model['test_case_type_id'] == 0){
            $model->test_case_type_id= '1';
        }
        $user = User::findOne($model->created_by_id);
        if ($user == null) {
            $model->created_by_id = 3;
        }
        echo __FUNCTION__ . ":Saving  :" . $plan['title'] . PHP_EOL;
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($plan);
                // return false;
            }
        } catch (Exception $e) {
            echo $e->getTraceAsString();
        }
    }
    
    protected function saveTestType($type)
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
    

    protected function savePlatforms($platforms)
    {
        foreach ($platforms as $platform) {

            echo __FUNCTION__ . ":Reading  :" . $platform['repo_url'] . PHP_EOL;
            $model = ProjectPlatform::findOne($platform['id']);
            if ($model != null) {
                continue;
            }
         
            $type = ["4", "5", "7", "8","9","10","12"];
            if(in_array($platform['type_id'],$type)){
                continue;
            }
            $model = new ProjectPlatform();
            $model->loadDefaultValues();
            $model->setAttributes($platform);
            $model->id = $platform['id'];
            $array = ["0"=>"1", "1"=>"2", "2"=>"3", "3"=>"4", "6"=>"5", "11"=>"7","13"=>"8","14"=>"9"];
            $model->type_id = $array[$platform['type_id']];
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

    /**
     *
     * @param
     *            data
     * @param
     *            e
     */
    protected  function saveUserId($id, $loadProfile = false)
    {
        $user = User::find()->where([
            'id' => $id
        ])->one();
        if ($user != null) {
            return false;
        }
        
        if($id == '3'){
            $loadProfile= false;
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
        
         echo __FUNCTION__ . ":Loading User: " .$id."data-id". $data['id'] . PHP_EOL;
        
        $user = new User();
        $user->loadDefaultValues();
        $user->setAttributes($data);
        $user->id = $data['id'];
        
        $user->type_id = $data['department_id'];
        $user->created_on = $data['create_time'];
        if(isset($user->created_on) && $user->created_on == "0000-00-00 00:00:00")
        {
            $user->created_on = null;
        }
        $user->created_by_id = $data['create_user_id'];
        
        echo __FUNCTION__ . ":Saving User: " . $user->email . PHP_EOL;
        if (! empty($data['role'])) {        
            $role = $this->saveRole($data['role']);
            $user->role_id = $role->id;
        }

        try {
            if (! $user->save()) {
                VarDumper::dump($user->errors);
                return false;
            }
        } catch (Exception $e) {
            echo $e->getMessage();
            echo $e->getTraceAsString();
            // return false;
        }
        echo __FUNCTION__ . ":Saved User: " . $user->email . PHP_EOL;
        
      
        if (! empty($data['company'])) {
            $this->saveCompany($data['company']);
        }
        if (! empty($data['department'])) {
            $this->saveDepartment($data['department']);
        } 
        /*
         * if (! empty($data['files'])) {
         * $this->saveFiles($data['files'], $user);
         * }
         * if (! empty($data['feeds'])) {
         * $this->saveFeeds($data['feeds'], $user);
         * }
         *
         * if (! empty($data['comments'])) {
         * $this->saveComments($data['comments'], $user);
         * }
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
    protected function saveRole($role)
    {
        $model = UserRole::findOne([
            'rank_id' => $role['rank_id']
        ]);
        if ($model == null) {
            $model = new UserRole();
            $model->loadDefaultValues();
            $model->setAttributes($role);
            $model->created_on = ! empty($role['create_time']) ? $role['create_time'] : "";
            // $model->created_by_id = $role['create_user_id'];
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
            }
        }
        return $model;
    }

    protected function saveEmployee($data)
    {
        $profile = $data['profiles'];
       
        $c = Profile::findOne($profile['id']);
        if ($c == null) {
            $model = new Profile();

            $model->loadDefaultValues();
            $model->setAttributes($profile);
            $model->id = $profile['user_id'];
            $model->full_name = $data['full_name'];
            $model->emp_code = isset($profile['emp_id'])? $profile['emp_id']:'null';
            $model->designation_id = empty($profile['offered_designation']) ? 4 : $profile['offered_designation'];
            $model->job_description = empty($profile['job_description']) ? "Yet to be defined" : $profile['job_description'];
            $model->date_of_birth = $profile['birthday_date'];
            $model->gender_type_id = $profile['gender'];
            $model->matrial_type_id = $profile['marital_status'];
            $model->company_id = $data['company_id'];
            $model->created_on = $profile['create_time'];
            $model->created_by_id = $profile['user_id'];
            $model->resume_id = $profile['user_id'];
            $model->state_id = Profile::STATE_ACTIVE;
            $model->exit_date = isset($profile['exit_date'])?$profile['exit_date']:null;
            if(isset($model->exit_date) && $model->exit_date == "0000-00-00")
            {
                $model->exit_date = null;
            }
            
            if (! empty($profile['manager_id'])) {
                $this->saveUserId($profile['manager_id']);
            }
           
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
            echo __FUNCTION__ . ":Saving : " . $model . PHP_EOL;
        }
        
    }

    protected function saveCompany($company)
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
    protected function saveDepartment($department)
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

    protected function saveFeeds($feeds, $user)
    {
        foreach ($feeds as $feed) {
           // echo __FUNCTION__ . ":Loading : " . $feed['content'] . PHP_EOL;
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
          
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saving  : Feed". PHP_EOL;
    }

    protected function saveComments($comments, $user)
    {
        foreach ($comments as $comment) {
           // echo __FUNCTION__ . ":Reading  :" . $comment['id'] . PHP_EOL;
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
           // echo __FUNCTION__ . ":Saving  :" . $model->comment . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
            echo __FUNCTION__ . ":Saving  : comment". PHP_EOL;
        }
    }

    protected function saveWorkHistory($profileWorkHistories)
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
            $model->company_name = str_replace(".","",$model->company_name);
            $model->created_on = $work['create_time'];
            $model->created_by_id = $work['user_id'];
            $model->employee_id = $work['user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saving  : Work Compnay name". PHP_EOL;
    }

    protected function saveSalary($salaries)
    {
        foreach ($salaries as $salary) {

            //echo __FUNCTION__ . ":Reading  :" . $salary['salary_package'] . PHP_EOL;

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
          // echo __FUNCTION__ . ":Saving  :" . $salary['salary_package'] . PHP_EOL;
            if (! $model->save()) {
                var_dump($salary);
                VarDumper::dump($model->errors);
                // return false;
            }
        }
       echo __FUNCTION__ . ":Saving  : salary". PHP_EOL;
    }

    protected function saveFiles($files, $user)
    {
        foreach ($files as $file) {
           // echo __FUNCTION__ . ":Loading : " . $file['name'] . PHP_EOL;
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
            $userExist = User::findOne($attachment->created_by_id);
            if ($userExist == null) {
                $attachment->created_by_id = 3;
            }
            $attachment->name = basename($file['name']);
            $filename = UPLOAD_PATH . StringHelper::basename($attachment->model_type) . '_' . $attachment->model_id . '_' . $attachment->name;
            if (file_exists($filename))
                unlink($filename);
            @file_put_contents($filename, file_get_contents($file['key']));
            $attachment->size = @filesize($filename);
            $attachment->key = basename($filename);
           // echo __FUNCTION__ . ":Saving : " . $attachment->name . PHP_EOL;
            if (! $attachment->save()) {
                VarDumper::dump($attachment->errors);
                // return null;
            }
        }
        echo __FUNCTION__ . ":Saving : Files". PHP_EOL;
    }

    protected function saveAccesscard($accessCard)
    {
        $c = AccessCard::findOne($accessCard['id']);
        if ($c == null) {
            $model = new AccessCard();
            $model->loadDefaultValues();
            $model->setAttributes($accessCard);
            $model->id = $accessCard['id'];
            $model->create_time  = $accessCard['create_time'];
            $model->valid_till  = $accessCard['valid_till'];
            if(isset($model->valid_till ) && $model->valid_till  == "0000-00-00")
            {
                $model->valid_till = date('Y-m-d', strtotime('+1 years'));
            }
            $model->create_user_id 	 = $accessCard['user_id'];
            if(isset($model->create_time ) && $model->create_time  == "0000-00-00")
            {
                $model->created_on = null;
            }
            $user = User::findOne($model->create_user_id);
            if ($user == null) {
                $model->create_user_id 	 = 3;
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
    
    protected  function saveSkillType($type)
    {
           // echo __FUNCTION__ . ":Loaded :" . $type['id'] . PHP_EOL;
            
            $skill = SkillType::find()->where([
                'id' => $type['id']
            ])->one();
            if ($skill != null) {
                return;
            }
            
            $skill = new SkillType();
            $skill->loadDefaultValues();
            $skill->setAttributes($type);
            $skill->id = $type['id'];
            $skill->created_on = $type['create_time'];     
            
            try {
                
                //echo __FUNCTION__ . ":Saving : " . $skill . PHP_EOL;
                if (! $skill->save()) {
                    VarDumper::dump($skill->errors);
                    return;
                }
                echo __FUNCTION__ . ":Saved : " . $skill . PHP_EOL;
 
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
      }
    
    

    protected function saveUserSkills($skills)
    {
        foreach ($skills as $skill) {

          //  echo __FUNCTION__ . ":Reading  User Skill :" . $skill['user_id'] . PHP_EOL;
            $user = Profile::findOne([
                'id' => $skill['user_id']
            ]);
            if ($user == null) {
              //  echo __FUNCTION__ . ":User Does Not Exist :" . $skill['user_id'] . PHP_EOL;
                continue;
            }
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
            //echo __FUNCTION__ . ":Saving User Skill :" . $skill['user_id'] . PHP_EOL;
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($skill);
                // return false;
            }
        }
        echo __FUNCTION__ . ":Saving User Skill :" . PHP_EOL;
    }

    protected function savepollResponses($savepollResponses)
    {
        foreach ($savepollResponses as $savepollResponse) {

           // echo __FUNCTION__ . ":Reading  :" . $savepollResponse['question_id'] . PHP_EOL;
            $user = User::findOne([
                'id' => $savepollResponse['create_user_id']
            ]);
            if ($user == null) {
                continue;
            }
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

           
            try {

                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($savepollResponse);
                    // return false;
                }
            } catch (Exception $e) {
                echo $e->getTraceAsString();
            }
        }
        echo __FUNCTION__ . ":Saving  : Poll Response" . PHP_EOL;
    }

    protected function saveReviewFeedbacks($reviewFeedbacks)
    {
        foreach ($reviewFeedbacks as $reviewFeedback) {

           // echo __FUNCTION__ . ":Reading  :" .$reviewFeedback['id']."  ". $reviewFeedback['month_year'] . PHP_EOL;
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
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }

           // echo __FUNCTION__ . ":Saving  :" . $reviewFeedback['month_year'] . PHP_EOL;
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
        echo __FUNCTION__ . ":Saved Feedback: Reviews". PHP_EOL;
    }

    protected function saveReviewSelves($reviewSelves)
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

    protected function actionTestCase()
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
           // echo __FUNCTION__ . ":Loaded :" . $detail['title'] . PHP_EOL;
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

            try {

                //echo __FUNCTION__ . ":Saving : " . $case . PHP_EOL;
                if (! $case->save()) {
                    VarDumper::dump($case->errors);
                    continue;
                }
              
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
        echo __FUNCTION__ . ":Saved : Test Case" . PHP_EOL;
        
    }

    protected function saveTestCaseType($type)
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

    protected function saveInventoryHistories($inventoryHistories)
    {
        foreach ($inventoryHistories as $inventoryHistory) {
           // echo __FUNCTION__ . ":Reading  :" . $inventoryHistory['id'] . PHP_EOL;
            $model = Consume::findOne($inventoryHistory['id']);
            if ($model != null) {
                continue;
            }
            $model = new Consume();
            $model->loadDefaultValues();
            $model->setAttributes($inventoryHistory);

            $model->id = $inventoryHistory['id'];
            $model->inventory_item_id = $inventoryHistory['inventory_id'];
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
        echo __FUNCTION__ . ":Saving  : Inventory History " . PHP_EOL;
    }

    protected function saveInventoryOrders($inventoryOrders)
    {
        foreach ($inventoryOrders as $inventoryOrder) {
            //echo __FUNCTION__ . ":Reading  :" . $inventoryOrder['id'] . PHP_EOL;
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
        echo __FUNCTION__ . ":Saving  : Inventory Order " . PHP_EOL;
    }

    protected function saveDocumentTypes($type)
    {
       // echo __FUNCTION__ . ":Reading  :" . $type['title'] . PHP_EOL;
        $model = DocumentType::findOne($type['id']);
        if ($model != null) {
            return;
        }
        $model = new DocumentType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = DocumentType::STATE_ACTIVE;
        $model->created_on = $type['create_time'];
        $model->created_by_id = isset($type['create_user_id']) ? $type['create_user_id'] : "";
        $user = User::findOne($model->created_by_id);
        if ($user == null) {
            $model->created_by_id = 3;
        }
        if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
        {
            $model->created_on = null;
        }
       // echo __FUNCTION__ . ":Saving  :" . $type['title'] . PHP_EOL;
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

    protected function saveAssetTypes($type)
    {
       // echo __FUNCTION__ . ":Reading  :" . $type['title'] . PHP_EOL;
        $model = AssetType::findOne($type['id']);
        if ($model != null) {
            return;
        }
        $model = new AssetType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = AssetType::STATE_ACTIVE;
        $model->created_on = $type['create_time'];
        $model->created_by_id = isset($type['create_user_id']) ? $type['create_user_id'] : "";
        $user = User::findOne($model->created_by_id);
        if ($user == null) {
            $model->created_by_id = 3;
        }
      
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
            echo $e->getTraceAsString();
        }
        echo __FUNCTION__ . ":Saving  :" . PHP_EOL;
    }

    protected function saveExpenseTypes($type)
    {
       // echo __FUNCTION__ . ":Reading  :" . $type['title'] . PHP_EOL;
        $model = ExpenseType::findOne($type['id']);
        if ($model != null) {
            return;
        }
        $model = new ExpenseType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = ExpenseType::STATE_ACTIVE;
        $model->created_on = $type['create_time'];
        $model->created_by_id = isset($type['create_user_id']) ? $type['create_user_id'] : "";
        $user = User::findOne($model->created_by_id);
        if ($user == null) {
            $model->created_by_id = 3;
        }
       // echo __FUNCTION__ . ":Saving  :" . $type['title'] . PHP_EOL;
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
    protected function saveVendorTypes($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type . PHP_EOL;
        $model = VendorType::findOne($type);
        if ($model != null) {
            return;
        }
        $model = new VendorType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type;
        $model->title = $this->getVendorTypeTitle($type);
        $model->state_id = VendorType::STATE_ACTIVE;
        $model->created_by_id = 3;
        
        echo __FUNCTION__ . ":Saving  :" . $type . PHP_EOL;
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
    
    protected function saveAnnouncementCategory($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type . PHP_EOL;
        $model = AnnouncementCategory::findOne($type);
        if ($model != null) {
            return;
        }
        $model = new AnnouncementCategory();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type;
        $model->title = $this->getAnnouncementCategory($type);
        $model->state_id = AnnouncementCategory::STATE_ACTIVE;
        $model->created_by_id = 3;
        
        echo __FUNCTION__ . ":Saving  :" . $type . PHP_EOL;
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
    
    protected function saveAnnouncementPostUser($departments,$post)
    {
        echo __FUNCTION__ . ":Reading  :" . $post . PHP_EOL;

        $dept_ids = explode(',', $departments);
        foreach ($dept_ids as $id) {
            $user = User::findOne([
                'id' => $id
            ]);
            if($user){
                $model = new PostUser();
                $model->loadDefaultValues();
                $model->announcement_id = $post->id;
                $model->user_id = $id;
                $model->department_id = $user->type_id;
                $model->created_by_id = $post->created_by_id;
                $user = User::findOne($model->created_by_id);
                if ($user == null) {
                    $model->created_by_id = 3;
                }
                if(isset($model->created_on) && $model->created_on == "0000-00-00 00:00:00")
                {
                    $model->created_on = null;
                }
                echo __FUNCTION__ . ":Saving  :" . $post . PHP_EOL;
                try {
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                        VarDumper::dump($post);
                        // return false;
                    }
                } catch (Exception $e) {
                    echo $e->getTraceAsString();
                } 
            }
       
        }   
    }
    
    protected function savePollTypes($type)
    {
        echo __FUNCTION__ . ":Reading  :" . $type . PHP_EOL;
        $model = PollType::findOne($type);
        if ($model != null) {
            return;
        }
        $model = new PollType();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type;
        $model->title = $this->getPollTitle($type);
        $model->state_id = PollType::STATE_ACTIVE;
        $model->created_by_id = 3;
        
        echo __FUNCTION__ . ":Saving  :" . $type . PHP_EOL;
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
    
    protected function getPollTitle($id=null){
        $list = [
            "",
            "HR",
            "Admin",
            "Technical"    
        ];
        if ($id === null)
            return "";
            if (is_numeric($id))
                return $list[$id];
                return $id;
                
    }
    
    protected function getAnnouncementCategory($id=null){
        $list = [
            "",
            "General",
            "Event",
            "HR",
            "Critical"
        ];
        if ($id === null)
            return "";
            if (is_numeric($id))
                return $list[$id];
                return $id;
                
    }
    
    protected function getVendorTypeTitle($id=null){
        $list = [
              "",
            "Water Supplier",
            "Internet Service Provider",
            "Electrician",
            "Computer Hardware",
            "Coffee Supplier",
            "House Keeping",
            "Repairs",
            "Others"
        ];
        if ($id === null)
            return "";
            if (is_numeric($id))
                return $list[$id];
                return $id;

    }
}