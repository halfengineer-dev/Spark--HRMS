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
use app\components\TConsoleController;
use app\modules\employee\models\Award;
use app\modules\employee\models\Address;
use app\modules\employee\models\Reference;
use app\modules\employee\models\Family;
use app\modules\employee\models\Education;
use app\modules\employee\models\Bank;
use app\modules\pms\models\ClientFeedback;
use app\modules\pms\models\ClientStatus;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\SkillProject;
use app\modules\pms\models\Project;
use app\modules\employee\models\Identity;

class TMigrateDataController extends TConsoleController
{

    protected function saveTrainingFeedbacks($feedbacks)
    {
        foreach ($feedbacks as $feedback) {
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
           
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($client);
            }
        }
        
    }

    protected function saveTasks($tasks)
    {
        foreach ($tasks as $task) {
            if (defined('STATE_CHECK')) {
                if ($task['state_id'] >= Task::STATE_CLOSED) {
                    continue;
                }
            }
           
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
            $type = ["4", "5", "7", "8","9","10","12"];
            if(in_array($task['platform_id'],$type)){
                $model->platform_id = null;
            }
            $array = ["0"=>"1", "1"=>"2", "2"=>"3", "3"=>"4", "6"=>"5", "11"=>"7","13"=>"8","14"=>"9"];
            $model->platform_id = $array[$task['platform_id']];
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
                /* Get all feeds of the task */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Task/model_id/".$model->id);
                
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the task */
                
                /* Get all Comments of the task */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Task/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Task/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                } 
               } catch (Exception $e) {
                   self::log(__FUNCTION__ . $e->getTraceAsString());
            } 
            
        }
       
    }

    protected function saveProjectMilestones($projectMilestones)
    {
        foreach ($projectMilestones as $milestone) {

          
            $model = Milestone::findOne($milestone['id']);
            if ($model != null) {
                continue;
            }
            $model = new Milestone();
            $model->loadDefaultValues();
            $model->setAttributes($milestone);
            $model->id = $milestone['id'];
            $model->state_id = $milestone['state_id'];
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

            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
            /* Get all feeds of the Milestone */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectMilestone/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the Milestone */
            
            /* Get all Comments of the Milestone */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectMilestone/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            } 
            $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Project/ProjectMilestone/".$model->id);
            $files_data = json_decode($files_data_json, true);
            if ($files_data != null) {
                $files_data = $files_data['list'];
            }
            if (! empty($files_data)) {
                $this->saveFiles($files_data, $model);
            } 
        }
       
    }

    protected function saveProjectInvoices($projectInvoices,$project)

    {
        foreach ($projectInvoices as $invoice) {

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
                /* Get all feeds of the Project Invoice */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Projectinvoice/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the Project Invoice */
                
                /* Get all Comments of the Project Invoice */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Projectinvoice/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the Project Invoice */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Projectinvoice/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                } 
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
        }
       
    }
    protected function saveProjectFeedbacks($projectFeedbacks,$project)  
    {
        foreach ($projectFeedbacks as $feedbacks) {         
            $model = ClientFeedback::findOne($feedbacks['id']);
            if ($model != null) {
                continue;
            }
            
            $model = new ClientFeedback();
            $model->loadDefaultValues();
            $model->setAttributes($feedbacks);
            $model->id = $feedbacks['id'];     
            $model->created_on = $feedbacks['create_time'];
            $model->created_by_id = $feedbacks['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if(empty($model->content))
            {
                $model->content = $model->type;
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
                /* Get all feeds of the Client Feedback */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectFeedback/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the Client Feedback */
                
                /* Get all Comments of the Client Feedback */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectFeedback/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the Client Feedback */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ProjectFeedback/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                } 

            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
           
            }
           
        }
        
        protected function saveClientStatuses($clientStatuses,$project)
        {
            foreach ($clientStatuses as $clientStatus) {
                
                $model = ClientStatus::findOne($clientStatus['id']);
                if ($model != null) {
                    continue;
                }
                
                $model = new ClientStatus();
                $model->loadDefaultValues();
                $model->setAttributes($clientStatus);
                $model->id = $clientStatus['id'];
                $model->created_on = $clientStatus['create_time'];
                $model->created_by_id = $clientStatus['create_user_id'];
                $user = User::findOne($model->created_by_id);
                if ($user == null) {
                    $model->created_by_id = 3;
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
                    /* Get all feeds of the Client Status */
                    $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ClientStatus/model_id/".$model->id);
                    $feeds_data = json_decode($feeds_data_json, true);
                    
                    if ($feeds_data != null) {
                        $feeds_data = $feeds_data['list'];
                    }
                    
                    if (! empty($feeds_data)) {
                        $this->saveFeeds($feeds_data, $model);
                    }
                    /* End of Feed data of the Client Status */
                    
                    /* Get all Comments of the Client Status */
                    $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ClientStatus/model_id/".$model->id);
                    $comments_data = json_decode($comments_data_json, true);
                    if ($comments_data != null) {
                        $comments_data = $comments_data['list'];
                    }
                    
                    if (! empty($comments_data)) {
                        $this->saveComments($comments_data, $model);
                    }
                    /* End of Comments data of the Client Status */
                    $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ClientStatus/model_id/".$model->id);
                    $files_data = json_decode($files_data_json, true);
                    if ($files_data != null) {
                        $files_data = $files_data['list'];
                    }
                    if (! empty($files_data)) {
                        $this->saveFiles($files_data, $model);
                    }
                } catch (Exception $e) {
                    self::log(__FUNCTION__ . $e->getTraceAsString());
                }
            }
            
        }
            
   
    
    protected function saveCurrency($type)
    {
      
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
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($team);
                // return false;
            }
        }
        /* Get all feeds of the Project Team */
        $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectTeam/model_id/".$model->id);
        $feeds_data = json_decode($feeds_data_json, true);
        
        if ($feeds_data != null) {
            $feeds_data = $feeds_data['list'];
        }
        
        if (! empty($feeds_data)) {
            $this->saveFeeds($feeds_data, $model);
        }
        /* End of Feed data of the Project Team */
        
        /* Get all Comments of the Project Team */
        $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectTeam/model_id/".$model->id);
        $comments_data = json_decode($comments_data_json, true);
        if ($comments_data != null) {
            $comments_data = $comments_data['list'];
        }
        
        if (! empty($comments_data)) {
            $this->saveComments($comments_data, $model);
        }
        $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ProjectTeam/model_id/".$model->id);
        $files_data = json_decode($files_data_json, true);
        if ($files_data != null) {
            $files_data = $files_data['list'];
        }
        if (! empty($files_data)) {
            $this->saveFiles($files_data, $model);
        } 
        /* End of Comments data of the Project Team */
    }

    protected function saveTestRequests($testRequests)
    {
        foreach ($testRequests as $request) {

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
            $type = ["4", "5", "7", "8","9","10","12"];
            if(in_array($request['platform_id'],$type)){
                $model->platform_id = null;
            }
            $array = ["0"=>"1", "1"=>"2", "2"=>"3", "3"=>"4", "6"=>"5", "11"=>"7","13"=>"8","14"=>"9"];
            $model->platform_id = $array[$request['platform_id']];           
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

            try {

                if (! $model->save(false)) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($request);
                    // return false;
                }
                /* Get all feeds of the Test Request */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/TestRequest/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the Test Request */
                
                /* Get all Comments of the Test Request */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/TestRequest/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the Test Request */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/TestRequest/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                } 
             } catch (Exception $e) {
                 self::log(__FUNCTION__ . $e->getTraceAsString());
            } 
            
        }
    }

    protected function saveTestPlan($plan)
    {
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
        
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($plan);
                // return false;
            }
            /* Get all feeds of the Test Plan */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/TestPlan/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the Test Plan */
            
            /* Get all Comments of the Test Plan */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/TestPlan/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the Test Plan */
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
       
    }
    
    protected function saveTestType($type)
    {
        
        $model = Type::findOne($type['id']);
        if ($model != null) {
            return;
        }
        $model = new Type();
        $model->loadDefaultValues();
        $model->setAttributes($type);
        $model->id = $type['id'];
        $model->state_id = Type::STATE_ACTIVE;
       
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
            /* Get all feeds of the Test Plan */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/TestType/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the Test Plan */
            
            /* Get all Comments of the Test Plan */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/TestType/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the Test Plan */
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
        
    }
    

    protected function savePlatforms($platforms)
    {
        foreach ($platforms as $platform) {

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
           
            try {
                
                
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($platform);
                    // return false;
                }
                /* Get all feeds of the Project Platform */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectPlatform/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the Project Platform */
                
                /* Get all Comments of the Project Platform */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectPlatform/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the Project Platform */
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ProjectPlatform/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                } 
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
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
   
        $data_json = @file_get_contents(SERVER_URL . "/api/user/view/id/" . $id . '?full=' . $loadProfile);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['detail'])) {
            return false;
        }
        $data = $data['detail'];
        if (defined('STATE_CHECK') && $data['state_id'] != User::STATE_ACTIVE) {
            return false;
        }
        
         self::log( __FUNCTION__ . ":Loading User: ".$data['id'] . PHP_EOL);
        
        $user = new User();
        $user->loadDefaultValues();
        $user->setAttributes($data);
        $user->id = $data['id'];
        $user->full_name=  preg_replace('/s+/', '',$data["full_name"]); 
        $user->type_id = $data['department_id'];
        $user->created_on = $data['create_time'];
        //$user->setPassword("test");
        if(isset($user->created_on) && $user->created_on == "0000-00-00 00:00:00")
        {
            $user->created_on = null;
        }
        if(isset($user->last_action_time) && $user->last_action_time == "0000-00-00 00:00:00")
        {
            $user->last_action_time = null;
        }
        if(isset($user->last_visit_time) && $user->last_visit_time == "0000-00-00 00:00:00")
        {
            $user->last_visit_time = null;
        }
        if(isset($user->last_password_change) && $user->last_password_change == "0000-00-00 00:00:00")
        {
            $user->last_password_change = null;
        }
        $user->created_by_id = $data['create_user_id'];
        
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
        self::log( __FUNCTION__ . ":Saved User: " . $user->email . PHP_EOL);
        
      
        if (! empty($data['company'])) {
            $this->saveCompany($data['company']);
        }
        if (! empty($data['department'])) {
            $this->saveDepartment($data['department']);
        } 
        
        $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/id/".$user->id."type/User");
        $files_data = json_decode($files_data_json, true);
        if ($files_data != null) {
            $files_data = $files_data['list'];
        }  
        if (! empty($files_data)) {
            $this->saveFiles($files_data, $user);
        } 
        /* Get all feeds of the user */
       $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/id/".$user->id."type/User");
        $feeds_data = json_decode($feeds_data_json, true);
      
        if ($feeds_data != null) {
            $feeds_data = $feeds_data['list'];
        }
        
        if (! empty($feeds_data)) {
            $this->saveFeeds($feeds_data, $user);
        }   
        /* End of Feed data of the user */
        
        /* Get all commments of the user */
         $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/id/" . $user->id."type/User");
        $comments_data = json_decode($comments_data_json, true);
        if ($comments_data != null) {
            $comments_data = $comments_data['list'];
        }
     
        if (! empty($comments_data)) {
            $this->saveComments($comments_data, $user);
        }   
        /* End of Comment data of the user */
 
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
           
            if (! $model->save()) {
                VarDumper::dump($model->errors);
            }
        }
        return $model;
    }

    protected function saveEmployee($data)
    {
        $profile = $data['profiles'];
        $c = Profile::findOne($profile['user_id']);
        if ($c == null) {
            $model = new Profile();

            $model->loadDefaultValues();
            $model->setAttributes($profile);
            $model->id = $profile['user_id'];
            $model->full_name = preg_replace("/ +/", ' ',$data["full_name"]);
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
            
            /* Get all feeds */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/Profile/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data  */
            
            /* Get all Comments  */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/Profile/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data */
            $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/Profile/model_id/".$model->id);
            $files_data = json_decode($files_data_json, true);
            if ($files_data != null) {
                $files_data = $files_data['list'];
            }
            if (! empty($files_data)) {
                $this->saveFiles($files_data, $model);
            }
     
            if(isset($profile['epf_no']) || isset($profile['esi_no']) || isset($profile['pan_no']) || isset($profile['adhaar_number'])|| isset($profile['passport_no'])){
                $identity = new Identity();
                $identity->loadDefaultValues();
                $identity->state_id = Identity::STATE_ACTIVE;
                $identity->employee_id = $profile['user_id'];
                $identity->created_on = date('Y-m-d H:i:s');
                $identity->adhaar_number = isset($profile['adhaar_number'])?$profile['adhaar_number']:"";
                $identity->pan_number =  isset($profile['pan_no'])?$profile['pan_no']:null;
                $identity->epf_number = isset($profile['epf_no'])?$profile['epf_no']:null;
                $identity->esi_number = isset($profile['esi_no'])?$profile['esi_no']:null;
                $identity->passport_no = isset($profile['passport_no'])?$profile['passport_no']:null;
                $identity->created_by_id = 3;
                $identity->contact_no	= $profile['contact_no'];
                if(empty($identity->adhaar_number)){
                    $identity->adhaar_number = "Not Set";
                }
                if (! $identity->save()) {
                    VarDumper::dump($identity);
                    VarDumper::dump($identity->errors);
                    return false;
                }
                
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
            if (isset($data['profileAddresses'])) {
                $this->saveProfileAddresses($data['profileAddresses']);
            } 
            if (isset($data['profileReferences'])) {
                $this->saveProfileReferences($data['profileReferences']);
            } 
            if (isset($data['profileFamilies'])) {
                $this->saveProfileFamilies($data['profileFamilies']);
            } 
            if (isset($data['profileEducations'])) {
                $this->saveProfileEducations($data['profileEducations']);
            } 
            if (isset($data['profileBankDetails'])) {
                $this->saveProfileBankDetails($data['profileBankDetails']);
            }
              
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
          
            try {
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
            
        }
    }

    protected function saveFeeds($feeds, $user)
    {     
        $modelType = $user;
        
        foreach ($feeds as $feed) {
            $model = Feed::findOne($feed['id']);
            if ($model != null) {
                continue;
            }
            $model = new Feed();
            $model->loadDefaultValues();
            $model->setAttributes($feed);
            $model->id = $feed['id'];
            $model->model_type = get_class($modelType);
            $model->model_id = $modelType->id;
            $model->content = $feed['content'];
            $model->created_on = $feed['create_time'];
            $model->created_by_id = $feed['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            };
            if (! $model->save()) {
                print_r($model->errors);
                VarDumper::dump($model->errors);
                // return false;
            }
        }
        
    }

    protected function saveComments($comments, $user)
    {
        $modelType = $user;
        
        foreach ($comments as $comment) {
         
            $model = Comment::findOne($comment['id']);
            if ($model != null || $user == null) {
                continue;
            }
            $model = new Comment();
            $model->loadDefaultValues();
            $model->setAttributes($comment);
            $model->id = $comment['id'];
            $model->model_type = get_class($modelType);
            $model->model_id = $modelType->id;
            $model->comment = $comment['comment'];
            $model->created_on = $comment['create_time'];
            $model->created_by_id = $comment['create_user_id'];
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

    protected function saveWorkHistory($profileWorkHistories)
    {
        foreach ($profileWorkHistories as $work) {

         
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
        
    }

    protected function saveSalary($salaries)
    {
        foreach ($salaries as $salary) {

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
         
            if (! $model->save()) {
                var_dump($salary);
                VarDumper::dump($model->errors);
                // return false;
            }
         
        }
      
    }
    
 
    protected function saveProfileAddresses($address)
    {
        $c = Address::findOne($address['id']);
        if ($c == null) {
            $model = new Address();
            $model->loadDefaultValues();
            $model->setAttributes($address);
            $model->id = $address['id'];
            $model->state_id = Address::STATE_ACTIVE;
            $model->created_on = $address['create_time'];
            $model->created_by_id = $address['user_id'];
            $model->employee_id = $address['user_id'];
            if($model->address1 == null && $model->address2 != null){
                $model->address1 = $model->address2;
            }
            $model->pin_code = isset($address['pin_code'])?$address['pin_code']:0;
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            
            try {
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                }
             } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            } 
            
        }  
    }
    
    protected function saveProfileReferences($profileReferences)
    {
        foreach ($profileReferences as $refrence) {
            
            
            $model = Reference::findOne($refrence['id']);
            if ($model != null) {
                continue;
            }
            $model = new Reference();
            $model->loadDefaultValues();
            $model->setAttributes($refrence);
            $model->id = $refrence['id'];
            $model->created_on = $refrence['create_time'];
            $model->created_by_id = $refrence['user_id'];
            $model->employee_id = $refrence['user_id'];
            $model->state_id = Reference::STATE_ACTIVE;
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if(isset($model->company ) && $model->company  == null)
            {
                $model->company = null;
            }
            if(isset($model->designation ) && $model->designation  == null)
            {
                $model->designation = null;
            }
            if(isset($model->relation ) && $model->relation  == null)
            {
                $model->relation = null;
            }
            if(isset($model->created_on ) && $model->created_on  == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
        }
        
    }
    
    protected function saveProfileEducations($profileEducations)
    {
        foreach ($profileEducations as $education) {
            
            
            $model = Education::findOne($education['id']);
            if ($model != null) {
                continue;
            }
            $model = new Education();
            $model->loadDefaultValues();
            $model->setAttributes($education);
            $model->id = $education['id'];
            $model->created_on = $education['create_time'];
            $model->created_by_id = $education['user_id'];
            $model->employee_id = $education['user_id'];
            $model->state_id = Education::STATE_ACTIVE;
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
         
            if(isset($model->marks ) && $model->marks  == null)
            {
                $model->marks = null;
            }
            
            if(isset($model->start_date ) && $model->start_date  == "0000-00-00")
            {
                $model->start_date = null;
            }
            
            if(isset($model->end_date ) && $model->end_date  == "0000-00-00")
            {
                $model->end_date = null;
            }
            
            if(isset($model->created_on ) && $model->created_on  == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }

        }
        
    }
    protected function saveProfileFamilies($profileFamilies)
    {
        foreach ($profileFamilies as $families) {
            
            
            $model = Family::findOne($families['id']);
            if ($model != null) {
                continue;
            }
            $model = new Family();
            $model->loadDefaultValues();
            $model->setAttributes($families);
            $model->id = $families['id'];
            $model->full_name = preg_replace('/s+|@|&|`|\(|\)|<|>|#/', '',$families["full_name"]);
            $model->created_on = $families['create_time'];
            $model->created_by_id = $families['user_id'];
            $model->employee_id = $families['user_id'];
            $model->address = ($families['address'] != null)?$families['address']:$model->full_name;
            $model->state_id = Family::STATE_ACTIVE;
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if(isset($model->contact ) && empty($model->contact))
            {
                $model->contact = null;
            }
            if(isset($model->created_on ) && $model->created_on  == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
  
        }
        
    }
    protected function saveprofileBankDetails($profileBankDetails)
    {
        foreach ($profileBankDetails as $bank) {
            
            
            $model = Bank::findOne($bank['id']);
            if ($model != null) {
                continue;
            }
            $model = new Bank();
            $model->loadDefaultValues();
            $model->setAttributes($bank);
            $model->id = $bank['id'];
            $model->name= $bank['bank'];
            $model->account= $bank['bank_account'];
            $model->created_by_id = $bank['user_id'];
            $model->employee_id = $bank['user_id'];
            $model->state_id = Bank::STATE_ACTIVE;
            $model->created_on = $bank['create_time'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            if(isset($model->contact ) && empty($model->contact))
            {
                $model->contact = null;
            }
            if(isset($model->created_on ) && $model->created_on  == "0000-00-00 00:00:00")
            {
                $model->created_on = null;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                // return false;
            }
         
        }
        
    }
    
    

    protected function saveFiles($files, $user)
    {
        $modelType = $user;
        
        foreach ($files as $file) {
          
            $attachment = File::findOne($file['id']);
            if ($attachment != null) {
                continue;
            }
            $attachment = new File();
            $attachment->loadDefaultValues();
            $attachment->setAttributes($file);
            $attachment->id = $file['id'];
            // $attachment->model_type = $file['model_type'];
            $attachment->project_id = isset($file['project_id'])? $file['project_id']:NULL;
            $attachment->model_id = $modelType->id;
            $attachment->model_type = get_class($modelType);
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
         
            if (! $attachment->save()) {
                VarDumper::dump($attachment->errors);
                // return null;
            }
        }
     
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
            if(isset($model->create_time ) && $model->create_time  == "0000-00-00 00:00:00")
            {
                $model->create_time = null;
            }
            $user = User::findOne($model->create_user_id);
            if ($user == null) {
                $model->create_user_id 	 = 3;
            }
         
           try {
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                }
           } catch (Exception $e) {
               self::log(__FUNCTION__ . $e->getTraceAsString());
           }
        }
       
    }
    
    protected  function saveSkillType($type)
    {
          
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
              
                if (! $skill->save()) {
                    VarDumper::dump($skill->errors);
                    return;
                }
              
 
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
      }
    
    

    protected function saveUserSkills($skills)
    {
        foreach ($skills as $skill) {

            $user = Profile::findOne([
                'id' => $skill['user_id']
            ]);
            if ($user == null) {
      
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
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($skill);
                // return false;
            }
        }
        
    }
    
    protected function saveProjectSkills($skills)
    {
        foreach ($skills as $skill) {
            
            $project = Project::findOne([
                'id' => $skill['project_id']
            ]);
            if ($project == null) {
                
                continue;
            }
            
            $model = SkillProject::findOne([
                'skill_id' => $skill['skill_id'],
                'project_id' => $skill['project_id']
            ]);
            if ($model != null) {
                continue;
            }
            $model = new SkillProject();
            $model->loadDefaultValues();
            $model->setAttributes($skill);
            $model->skill_id = $skill['skill_id'];
            $model->project_id = $skill['project_id'];
            $model->created_by_id = isset($skill['create_user_id'])?$skill['create_user_id']:null;
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($skill);
                // return false;
            }
            
            /* Get all feeds of the Project Skill */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ProjectSkill/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the Project Skill */
            
            /* Get all Comments of the Project Skill */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ProjectSkill/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the Project Skill */
        }
        
    }

    protected function savepollResponses($savepollResponses)
    {
        foreach ($savepollResponses as $savepollResponse) {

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
                /* Get all feeds of the  PollResponse */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/PollResponse/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the PollResponse */
                
                /* Get all Comments of the PollResponse */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/PollResponse/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the PollResponse */
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
        }
      
    }

    protected function saveReviewFeedbacks($reviewFeedbacks)
    {
        foreach ($reviewFeedbacks as $reviewFeedback) {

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
        
            try {

                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($reviewFeedback);
                    // return false;
                }
                /* Get all feeds of the Test Case */
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ReviewFeedback/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the Test Case */
                
                /* Get all Comments of the Test Case */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ReviewFeedback/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the Test Case */
                
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
           
        }
    }

    protected function saveReviewSelves($reviewSelves)
    {
        foreach ($reviewSelves as $reviewSelf) {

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

            try {

                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    VarDumper::dump($reviewSelf);
                    // return false;
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
        }
    }

    protected function actionTestCase()
    {
        $url = SERVER_URL . "/api/project/test-case";
       
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }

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

            try {

             
                if (! $case->save()) {
                    VarDumper::dump($case->errors);
                    continue;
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
                if (! empty($detail['files'])) {
                    $this->saveFiles($detail['files'], $case);
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
   
        
    }

    protected function saveTestCaseType($type)
    {
      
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
       
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
            /* Get all feeds of the Test Case Type*/
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/TestCaseType/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the Test Case Type*/
            
            /* Get all Comments of the Test Case Type */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/TestCaseType/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the Test Case Type*/
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }

    protected function saveInventoryHistories($inventoryHistories)
    {
        foreach ($inventoryHistories as $inventoryHistory) {
          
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
            /* Get all feeds of the InventoryHistory*/
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/InventoryHistory/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the InventoryHistory*/
            
            /* Get all Comments of the InventoryHistory */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/InventoryHistory/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the InventoryHistory*/
        }
       
    }

    protected function saveInventoryOrders($inventoryOrders)
    {
        foreach ($inventoryOrders as $inventoryOrder) {
            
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
            /* Get all feeds of the InventoryOrder*/
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/InventoryOrder/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the InventoryOrder*/
            
            /* Get all Comments of the InventoryOrder */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/InventoryOrder/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the InventoryOrder*/
        }
        
    }

    protected function saveDocumentTypes($type)
    {
      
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
       
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
            /* Get all feeds */
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/DocumentType/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data */
            
            /* Get all Comments  */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/DocumentType/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments */
            $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/DocumentType/model_id/".$model->id);
            $files_data = json_decode($files_data_json, true);
            if ($files_data != null) {
                $files_data = $files_data['list'];
            }
            if (! empty($files_data)) {
                $this->saveFiles($files_data, $model);
            }
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }

    protected function saveAssetTypes($type)
    {
       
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
            /* Get all feeds of the AssetType*/
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/AssetType/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the AssetType*/
            
            /* Get all Comments of the AssetType */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/AssetType/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the AssetType*/
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
      
    }

    protected function saveExpenseTypes($type)
    {
       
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
     
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
            /* Get all feeds of the ExpenseType*/
            $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ExpenseType/model_id/".$model->id);
            $feeds_data = json_decode($feeds_data_json, true);
            
            if ($feeds_data != null) {
                $feeds_data = $feeds_data['list'];
            }
            
            if (! empty($feeds_data)) {
                $this->saveFeeds($feeds_data, $model);
            }
            /* End of Feed data of the ExpenseType*/
            
            /* Get all Comments of the ExpenseType */
            $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ExpenseType/model_id/".$model->id);
            $comments_data = json_decode($comments_data_json, true);
            if ($comments_data != null) {
                $comments_data = $comments_data['list'];
            }
            
            if (! empty($comments_data)) {
                $this->saveComments($comments_data, $model);
            }
            /* End of Comments data of the ExpenseType*/
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }
    protected function saveVendorTypes($type)
    {
        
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
        
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }
    
    protected function saveAnnouncementCategory($type)
    {
        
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
       
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
              self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }
    
    protected function saveAnnouncementPostUser($departments,$post)
    {
        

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
                try {
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                        VarDumper::dump($post);
                        // return false;
                    }
                } catch (Exception $e) {
                    self::log(__FUNCTION__ . $e->getTraceAsString());
                } 
            }
       
        }  
        
    }
    
    protected function savePollTypes($type)
    {
        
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
        
        try {
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($type);
                // return false;
            }
        } catch (Exception $e) {
     
            self::log(__FUNCTION__ . $e->getTraceAsString());
        }
    }
    
    protected function saveAchievements($achievements)
    {
        foreach ($achievements as $achievement) {
            
            $user = User::findOne([
                'id' => $achievement['user_id'],
                'state_id' => User::STATE_ACTIVE
            ]);
            
            if ($user == null) {   
                continue;
            }
            
            $model = Award::findOne($achievement['id']);
            if ($model != null) {
                continue;
            }
            $model = new Award();
            $model->loadDefaultValues();
            $model->setAttributes($achievement);
            $model->employee_id = $achievement['user_id'];
            $model->content = $model->title;
            $model->created_on = $achievement['create_time'];
            $model->created_by_id = $achievement['create_user_id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }
            
            if (! $model->save()) {
                VarDumper::dump($model->errors);
                VarDumper::dump($achievement);
                // return false;
            }
        }
        
    }
    protected function saveReleaseSheet($releaseSheet)
    {
            
        $model = ReleaseSheet::findOne($releaseSheet['id']);
            if ($model == null) {
                $model = new ReleaseSheet();
                $model->loadDefaultValues();
                $model->setAttributes($releaseSheet);
                $model->id = $releaseSheet['id'];
                $user = User::findOne($model->created_by_id);
                if ($user == null) {
                    $model->created_by_id = 3;
                }
                if(isset($model->contact ) && empty($model->contact))
                {
                    $model->contact = null;
                }
                if(isset($model->created_on ) && $model->created_on  == "0000-00-00 00:00:00")
                {
                    $model->created_on = null;
                }
                
                if (! $model->save()) {
                    VarDumper::dump($model->errors);
                    // return false;
                }
                /* Get all feeds of the ReleaseSheet*/
                $feeds_data_json = @file_get_contents(SERVER_URL . "/api/project/user-feeds/type/ReleaseSheet/model_id/".$model->id);
                $feeds_data = json_decode($feeds_data_json, true);
                
                if ($feeds_data != null) {
                    $feeds_data = $feeds_data['list'];
                }
                
                if (! empty($feeds_data)) {
                    $this->saveFeeds($feeds_data, $model);
                }
                /* End of Feed data of the ReleaseSheete*/
                
                /* Get all Comments of the ReleaseSheet */
                $comments_data_json = @file_get_contents(SERVER_URL . "/api/project/user-comments/type/ReleaseSheet/model_id/".$model->id);
                $comments_data = json_decode($comments_data_json, true);
                if ($comments_data != null) {
                    $comments_data = $comments_data['list'];
                }
                
                if (! empty($comments_data)) {
                    $this->saveComments($comments_data, $model);
                }
                /* End of Comments data of the ReleaseSheet*/
                $files_data_json = @file_get_contents(SERVER_URL . "/api/project/user-files/type/ReleaseSheet/model_id/".$model->id);
                $files_data = json_decode($files_data_json, true);
                if ($files_data != null) {
                    $files_data = $files_data['list'];
                }
                if (! empty($files_data)) {
                    $this->saveFiles($files_data, $model);
                }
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