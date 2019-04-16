<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\models\Department;
use app\models\File;
use app\models\User;
use app\models\UserRole;
use app\modules\comment\models\Comment;
use app\modules\company\models\Company;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use yii\console\Controller;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use app\modules\pms\models\Client;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Team;
use app\modules\qa\models\Request;
use app\modules\pms\models\ProjectPlatform;
use app\modules\employee\models\WorkHistory;
define('SERVER_URL', 'http://localhost/promis.one');

class MigrateDataController extends Controller
{

    const MAX = 1200;

    public function actionProjects()
    {
        $last = Project::find()->select([
            'id'
        ])
            ->orderBy([
            'id' => SORT_DESC
        ])
            ->scalar();
        $i = 0;
        if ($last != null)
            $i = (int) $last;

        while ($i < self::MAX) {
            $i ++;
            echo "Loading :" . $i . PHP_EOL;
            $data_json = @file_get_contents(SERVER_URL . "/api/project/view/id/" . $i);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                continue;
            }
            $detail = $data['detail'];
            $project = Project::find()->where([
                'id' => $detail['id']
            ])->one();

            if ($project != null) {
                continue;
            }
            echo "Loaded :" . $detail['title'] . PHP_EOL;
            /*
             * if ($detail['state_id'] > Project::STATE_CLOSED) {
             * continue;
             * }
             */
            // VarDumper::dump ( $detail );

            $project = new Project();
            $project->loadDefaultValues();
            $project->setAttributes($detail);
            $project->id = $detail['id'];
            $project->client_id = $detail['client_id'];
            $project->manager_id = $detail['manager_id'];
            $project->created_on = $detail['create_time'];
            $project->created_by_id = $detail['create_user_id'];
            $transaction = \Yii::$app->db->beginTransaction();

            if (! empty($detail['company'])) {
                $company = $detail['company'];
                echo "Loading company: " . $company['title'] . PHP_EOL;
                $c = Company::findOne($company['id']);
                if ($c == null) {
                    $model = new Company();
                    $model->loadDefaultValues();
                    $model->setAttributes($company);
                    $model->title = $company['name'];
                    $model->legal_name = $company['name'];
                    $model->created_on = $company['create_time'];
                    $model->created_by_id = $company['create_user_id'];
                    echo "Saving Company: " . $model . PHP_EOL;
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                    }
                }
            }
            if (! empty($detail['client'])) {

                $client = $detail['client'];
                echo "Loading Client: " . $client['name'] . PHP_EOL;
                VarDumper::dump($client);
                $c = Client::findOne($client['id']);
                if ($c == null) {
                    $model = new Client();
                    $model->loadDefaultValues();
                    $model->setAttributes($client);
                    $model->email = $client['contact_email'];
                    $model->phone = $client['contact_phone'];
                    // $model->country = $client['country'];
                    $model->created_on = $client['create_time'];
                    $model->created_by_id = User::getCurrentUser();
                    // $model->manager_id = $client['manager_id'];
                    echo "Saving Client: " . $model . PHP_EOL;
                    if (! $model->save()) {
                        VarDumper::dump($model);
                    }
                }
            }

            try {
                echo "Saving Project: " . $project . PHP_EOL;
                if (! $project->save()) {
                    VarDumper::dump($project->errors);
                    continue;
                }
                echo "Saved Project: " . $project . PHP_EOL;
                if (! empty($detail['files'])) {
                    foreach ($detail['files'] as $file) {
                        echo "Loading File: " . $file['name'] . PHP_EOL;
                        $attachment = new File();
                        $attachment->loadDefaultValues();
                        $attachment->model_id = $project->id;
                        $attachment->model_type = get_class($project);
                        $attachment->type_id = 0;
                        $attachment->created_on = $file['create_time'];

                        $attachment->created_by_id = $file['create_user_id'];

                        if ($project instanceof Project) {
                            $attachment->project_id = $project->id;
                            $attachment->type_id = 1;
                        }

                        $attachment->name = basename($file['name']);
                        $filename = UPLOAD_PATH . StringHelper::basename($attachment->model_type) . '_' . $attachment->model_id . '_' . $attachment->name;
                        if (file_exists($filename))
                            unlink($filename);
                        @file_put_contents($filename, file_get_contents($file['key']));
                        $attachment->size = @filesize($filename);
                        $attachment->key = basename($filename);
                        echo "Saving File: " . $attachment->name . PHP_EOL;
                        if (! $attachment->save()) {
                            VarDumper::dump($attachment->errors);
                            // return null;
                        }
                    }
                }
                if (! empty($detail['comments'])) {
                    foreach ($detail['comments'] as $comment) {
                        echo "Loading comment: " . $comment['comment'] . PHP_EOL;
                        $model = new Comment();
                        $model->loadDefaultValues();
                        $model->setAttributes($comment);
                        $model->model_type = get_class($project);
                        $model->model_id = $project->id;
                        $model->comment = $comment['comment'];
                        $model->created_on = $comment['create_time'];
                        $model->created_by_id = $comment['create_user_id'];
                        echo "Saving Comment :" . $model->comment . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model->errors);
                            // return false;
                        }
                    }
                }

                if (! empty($detail['tasks'])) {
                    foreach ($detail['tasks'] as $task) {

                        if ($task['state_id'] == Task::STATE_CLOSED) {
                            continue;
                        }
                        echo "Reading Task :" . $model . PHP_EOL;
                        $model = new Task();
                        $model->loadDefaultValues();
                        $model->setAttributes($task);

                        $model->created_on = $task['create_time'];
                        $model->created_by_id = $task['create_user_id'];

                        echo "Saving Task :" . $model . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['projectMilestones'])) {
                    foreach ($detail['projectMilestones'] as $milestone) {

                        echo "Reading Task :" . $milestone['title'] . PHP_EOL;
                        $model = new Milestone();
                        $model->loadDefaultValues();
                        $model->setAttributes($milestone);

                        $model->created_on = $milestone['create_time'];
                        $model->created_by_id = $milestone['create_user_id'];

                        echo "Saving Task :" . $milestone['title'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['projectInvoices'])) {
                    foreach ($detail['projectInvoices'] as $invoice) {
                        
                        echo "Reading Task :" . $invoice['title'] . PHP_EOL;
                        $model = new Invoice();
                        $model->loadDefaultValues();
                        $model->setAttributes($milestone);
                        
                        $model->created_on = $invoice['create_time'];
                        $model->created_by_id = $invoice['create_user_id'];
                        
                        echo "Saving Task :" . $invoice['title'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['team'])) {
                    foreach ($detail['team'] as $team) {
                        
                        echo "Reading Task :" . $team['user_id'] . PHP_EOL;
                        $model = new Team();
                        $model->loadDefaultValues();
                        $model->setAttributes($team);
                        
                        $model->created_on = $team['create_time'];
                        $model->created_by_id = $team['create_user_id'];
                        
                        echo "Saving Task :" . $team['user_id'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['testRequests'])) {
                    foreach ($detail['testRequests'] as $request) {
                        
                        echo "Reading Task :" . $request['title'] . PHP_EOL;
                        $model = new Request();
                        $model->loadDefaultValues();
                        $model->setAttributes($request);
                        
                        $model->created_on = $request['create_time'];
                        $model->created_by_id = $request['create_user_id'];
                        
                        echo "Saving Task :" . $request['title'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['platforms'])) {
                    foreach ($detail['platforms'] as $platform) {
                        
                        echo "Reading Task :" . $platform['title'] . PHP_EOL;
                        $model = new ProjectPlatform();
                        $model->loadDefaultValues();
                        $model->setAttributes($platform);
                        
                        $model->created_on = $platform['create_time'];
                        $model->created_by_id = $platform['create_user_id'];
                        
                        echo "Saving Task :" . $platform['title'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                if (! empty($detail['platforms'])) {
                    foreach ($detail['platforms'] as $platform) {
                        
                        echo "Reading Task :" . $platform['title'] . PHP_EOL;
                        $model = new ProjectPlatform();
                        $model->loadDefaultValues();
                        $model->setAttributes($platform);
                        
                        $model->created_on = $platform['create_time'];
                        $model->created_by_id = $platform['create_user_id'];
                        
                        echo "Saving Task :" . $platform['title'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model);
                            // return false;
                        }
                    }
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }

    public function actionUsers()
    {
        $last = User::find()->select([
            'id'
        ])
            ->orderBy([
            'id' => SORT_DESC
        ])
            ->scalar();

        $i = 0;
        if ($last != null)
            $i = (int) $last;

        while ($i < 700) {
            $i ++;
            echo "Loading :" . $i . PHP_EOL;
            $data_json = @file_get_contents(SERVER_URL . "/api/user/view/id/" . $i);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['detail'])) {
                continue;
            }

            $data = $data['detail'];
            $user = User::find()->where([
                'id' => $data['id']
            ])->one();

            if ($user != null /* || $data['state_id'] != User::STATE_ACTIVE */) {
                continue;
            }
            echo "Loading User: " . $data['id'] . PHP_EOL;
            // VarDumper::dump($data);

            $user = new User();
            $user->loadDefaultValues();
            $user->setAttributes($data);
            $user->id = $data['id'];
            // $user->role_id = $data['role_id'];
            $user->type_id = $data['department_id'];
            $user->created_on = $data['create_time'];
            $user->created_by_id = $data['create_user_id'];

            $transaction = \Yii::$app->db->beginTransaction();

            if (! empty($data['role'])) {

                $role = $data['role'];
                $c = UserRole::findOne($role['id']);
                if ($c == null) {
                    $model = new UserRole();
                    $model->loadDefaultValues();
                    $model->setAttributes($role);
                    // $model->created_on = $role['create_time'];
                    // $model->created_by_id = $role['create_user_id'];
                    echo "Saving Role: " . $model . PHP_EOL;
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                    }
                }
            }
            if (! empty($data['company'])) {
                $company = $data['company'];
                $c = Company::findOne($company['id']);
                if ($c == null) {
                    $model = new Company();
                    $model->loadDefaultValues();
                    $model->setAttributes($company);
                    $model->title = $company['name'];
                    $model->legal_name = $company['name'];
                    $model->created_on = $company['create_time'];
                    $model->created_by_id = $company['create_user_id'];
                    echo "Saving Company: " . $model . PHP_EOL;
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                    }
                }
            }
            if (! empty($data['department'])) {
                $department = $data['department'];
                $c = Department::findOne($department['id']);
                if ($c == null) {
                    $model = new Department();
                    $model->loadDefaultValues();
                    $model->setAttributes($department);
                    $model->created_on = $department['create_time'];
                    $model->manager_id = $department['manager_id'];
                    echo "Saving Department: " . $model . PHP_EOL;
                    if (! $model->save()) {
                        VarDumper::dump($model->errors);
                    }
                }
            }

            try {
                echo "Saving User: " . $user->email . PHP_EOL;
                if (! $user->save()) {
                    VarDumper::dump($user->errors);
                    continue;
                }
                echo "Saved User: " . $user->email . PHP_EOL;
                if (! empty($data['files'])) {
                    foreach ($data['files'] as $file) {
                        echo "Loading File: " . $file['name'] . PHP_EOL;
                        $attachment = new File();
                        $attachment->loadDefaultValues();
                        $attachment->setAttributes($file);
                        // $attachment->model_type = $file['model_type'];
                        $attachment->project_id = $file['project_id'];
                        $attachment->model_id = $user->id;
                        $attachment->model_type = get_class($user);
                        $attachment->type_id = 0;
                        $attachment->created_on = $file['create_time'];
                        $attachment->created_by_id = $file['create_user_id'];

                        $attachment->name = basename($file['name']);
                        $filename = UPLOAD_PATH . StringHelper::basename($attachment->model_type) . '_' . $attachment->model_id . '_' . $attachment->name;
                        if (file_exists($filename))
                            unlink($filename);
                        @file_put_contents($filename, file_get_contents($file['key']));
                        $attachment->size = @filesize($filename);
                        $attachment->key = basename($filename);
                        echo "Saving File: " . $attachment->name . PHP_EOL;
                        if (! $attachment->save()) {
                            VarDumper::dump($attachment->errors);
                            // return null;
                        }
                    }
                }
                if (! empty($data['comments'])) {
                    foreach ($data['comments'] as $comment) {
                        echo "Reading Comment :" . $comment . PHP_EOL;
                        $model = new Comment();
                        $model->loadDefaultValues();
                        $model->setAttributes($comment);
                        $model->model_type = get_class($user);
                        $model->model_id = $user->id;
                        $model->comment = $comment['comment'];
                        $model->created_on = $comment['create_time'];
                        $model->created_by_id = $comment['create_user_id'];
                        echo "Saving Comment :" . $model->comment . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model->errors);
                            // return false;
                        }
                    }
                }
                if (! empty($data['profileWorkHistories'])) {
                    foreach ($data['profileWorkHistories'] as $work) {

                       
                        echo "Reading Task :" . $work['company_name'] . PHP_EOL;
                        $model = new WorkHistory();
                        $model->loadDefaultValues();
                        $model->setAttributes($work);

                        $model->created_on = $work['create_time'];
                        $model->created_by_id = $work['create_user_id'];

                        echo "Saving Task :" . $work['company_name'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model->errors);
                            // return false;
                        }
                    }
                }
                if (! empty($data['salaries'])) {
                    foreach ($data['salaries'] as $salary) {
                        
                        
                        echo "Reading Task :" . $salary['salary_package'] . PHP_EOL;
                        $model = new Sa();
                        $model->loadDefaultValues();
                        $model->setAttributes($salary);
                        
                        $model->created_on = $salary['create_time'];
                        $model->created_by_id = $salary['create_user_id'];
                        
                        echo "Saving Task :" . $salary['salary_package'] . PHP_EOL;
                        if (! $model->save()) {
                            VarDumper::dump($model->errors);
                            // return false;
                        }
                    }
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                echo $e->getMessage();
                echo $e->getTraceAsString();
                // return false;
            }
        }
    }
}