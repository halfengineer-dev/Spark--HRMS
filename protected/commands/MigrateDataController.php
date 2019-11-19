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
use app\modules\asset\models\Information;
use app\modules\asset\models\Log;
use app\modules\asset\models\Type;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Designation;
use app\modules\employee\models\Document as EmployeeDocument;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Template;
use app\modules\employee\models\Warning;
use app\modules\finance\models\Expense;
use app\modules\finance\models\Vendor;
use app\modules\inventory\models\Consume;
use app\modules\inventory\models\Item;
use app\modules\inventory\models\Order;
use app\modules\pms\models\Agreement;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\ReleaseSheet;
use app\modules\poll\models\Post;
use app\modules\qa\models\Device as QaDevice;
use app\modules\qa\models\TestCase;
use app\modules\review\models\Goal;
use app\modules\skill\models\Skill;
use app\modules\training\models\Feedback;
use app\modules\training\models\Session;
use app\modules\wiki\models\Document;
use yii\base\Exception;
use yii\helpers\Console;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;

/**
 * Import data from another server
 *
 * @return string
 */
define('SERVER_URL', 'http://192.168.10.133/');
// define('SERVER_URL', 'http://localhost/promis-one_old/');
// define('STATE_CHECK', true);
define('MIGRATION_IN_PROGRESS', 1);
ini_set('memory_limit', '-1');

class MigrateDataController extends TMigrateDataController
{

    const MAX_PROJECTS = 1300;

    const MAX_USERS = 750;

    public function actionIndex()
    {
        self::log(__FUNCTION__);
        $this->actionDesignation();
        $this->actionUsers();
        $this->actionAwardType();
        $this->actionWarnings();
        $this->actionUserRelieve();
        $this->actionDepartment();
        $this->actionCompany();
        $this->actionClients();
        $this->actionProfiles();
        $this->actionTestCase();
        $this->actionProjects();
        $this->actionReleaseSheets();
        $this->actionProjectAgreements();
        $this->actionTrainings();
        $this->actionPolls();
        $this->actionSkills();
        $this->actionReviews();
        $this->actionVendors();
        $this->actionInventory();
        $this->actionWikis();
        $this->actionExpenses();
        $this->actionAssets();
        $this->actionAttendance();
        $this->actionHolidays();
        $this->actionLeaveRequest();
        $this->actionAnnoucements();
        $this->actionUserStatus();
        $this->actionProjectStatus();
        $this->actionQaDevices();
        $this->actionTemplate();
        $this->actionEmployeeDocuments();
        $this->actionTemplate();
        $this->actionUpdateProfiles();
    }

    public function actionDepartment()
    {
        self::log(__FUNCTION__);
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
            // $department->created_by_id = 1;

            try {
                if (! empty($detail['manager_id'])) {
                    $this->saveUserId($detail['manager_id']);
                }

                if (! $department->save(false)) {
                    self::log(VarDumper::dumpAsString($department));
                    continue;
                }
                $this->getFeedCommentFiles($department, 'Department');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionCompany()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/company";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        foreach ($data['list'] as $detail) {
            $this->saveCompany($detail);
        }
    }

    public function actionDesignation()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/designations";
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            echo __FUNCTION__ . ":failed :" . PHP_EOL;
            return;
        }
        foreach ($data['list'] as $detail) {
            $designation = Designation::find()->where([
                'title' => $detail['title']
            ])->one();

            if ($designation != null) {
                continue;
            }

            $designation = new Designation();
            $designation->loadDefaultValues();
            $designation->setAttributes($detail);
            // $designation->id = $detail['id'];
            $designation->state_id = Designation::STATE_ACTIVE;
            $designation->created_on = $detail['create_time'];
            $designation->created_by_id = 1;

            try {

                if (! $designation->save()) {
                    self::log(VarDumper::dumpAsString($designation));
                    continue;
                }

                $this->getFeedCommentFiles($designation, 'Designation');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionTrainings()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/trainings";
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);

        if ($data == null || empty($data['list'])) {
            return;
        }
        Session::truncate();
        Feedback::truncate();
        $count = count($data['list']);
        Console::startProgress(0, $count, "Trainings");
        foreach ($data['list'] as $key => $detail) {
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
            $trainingSession->trainer_id = isset($detail['trainer_id']) ? $detail['trainer_id'] : "3";
            $trainer = User::findOne($trainingSession->trainer_id);
            if ($trainer == null) {
                $trainingSession->trainer_id = 3;
            }
            $trainingSession->created_on = $detail['create_time'];
            $trainingSession->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($trainingSession->created_by_id);
            if ($user == null) {
                $trainingSession->created_by_id = 3;
            }

            try {

                if (! $trainingSession->save()) {
                    self::log(VarDumper::dumpAsString($trainingSession));
                    continue;
                }
                if (! empty($detail['feedbacks'])) {
                    $this->saveTrainingFeedbacks($detail['feedbacks']);
                }
                $this->getFeedCommentFiles($trainingSession, 'Training');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionProjects()
    {
        self::log(__FUNCTION__);
        $i = 1180;
        Console::startProgress(0, self::MAX_PROJECTS, 'Projects');
        while ($i < self::MAX_PROJECTS) {
            $i ++;
            $url = SERVER_URL . "/api/project/view/id/" . $i;
            // self::log(__FUNCTION__ . ":Loading :" . $url . PHP_EOL);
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
            if (defined('STATE_CHECK') && date('Y', strtotime($detail['create_time'])) < 2019) {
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

                self::log(VarDumper::dumpAsString($project));
                continue;
            }

            // self::log(__FUNCTION__ . ":Saved Project: " . $project . PHP_EOL);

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
            // self::log(__FUNCTION__ . ": testRequests saved: " . PHP_EOL);
            if (! empty($detail['platforms'])) {
                $this->savePlatforms($detail['platforms']);
            }
            // self::log(__FUNCTION__ . ": platforms saved: " . PHP_EOL);
            if (! empty($detail['projectFeedbacks'])) {
                $this->saveprojectFeedbacks($detail['projectFeedbacks'], $project);
            }
            // self::log(__FUNCTION__ . ": projectFeedbacks saved: " . PHP_EOL);

            if (! empty($detail['clientStatuses'])) {
                $this->saveClientStatuses($detail['clientStatuses'], $project);
            }
            // self::log(__FUNCTION__ . ": clientStatuses saved: " . PHP_EOL);

            $this->getFeedCommentFiles($project, 'Project');

            Console::updateProgress($i, self::MAX_PROJECTS);
            /* End of Feed data of the project */
        }
        Console::endProgress();
    }

    public function actionUsers()
    {
        self::log(__FUNCTION__);
        $i = 0;
        Console::startProgress(0, self::MAX_USERS, "Users");

        while ($i < self::MAX_USERS) {
            $i ++;
            $this->saveUserId($i, true);
            Console::updateProgress($i, self::MAX_USERS);
        }
        Console::endProgress();
    }

    public function actionProfiles()
    {
        self::log(__FUNCTION__);
        $query = User::find();
        $count = $query->count();
        Console::startProgress(0, $count, "Profiles");
        foreach ($query->each() as $key => $user) {

            $this->saveUserId($user->id, true);
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionClients()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/clients";

        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }

        $count = count($data['list']);
        Console::startProgress(0, $count, "Clients");

        foreach ($data['list'] as $key => $detail) {
            $this->saveClient($detail);
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionSkills()
    {
        self::log(__FUNCTION__);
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
                    self::log(VarDumper::dumpAsString($skill));
                    continue;
                }

                $this->getFeedCommentFiles($skill, 'Skill');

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
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/polls";

        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        $count = count($data['list']);
        Console::startProgress(0, $count, "Poll");
        foreach ($data['list'] as $key => $detail) {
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
                    self::log(VarDumper::dumpAsString($poll));
                    continue;
                }

                if (! empty($detail['pollResponses'])) {
                    $this->savepollResponses($detail['pollResponses']);
                }

                $this->getFeedCommentFiles($poll, 'Poll');
                Console::updateProgress($key, $count);
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
        Console::endProgress();
    }

    public function actionReviews()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/reviews";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Goal::truncate();
        $count = count($data['list']);
        Console::startProgress(0, $count, "Reviews");

        foreach ($data['list'] as $key => $detail) {
            $goal = Goal::findOne([
                'id' => $detail['id']
            ]);

            if ($goal != null) {
                continue;
            }

            if ($detail['user_id']) {
                $user = User::findOne([
                    'id' => $detail['user_id']
                ]);
                if (empty($user)) {
                    continue;
                }
            }

            if (defined('STATE_CHECK') && date('Y', strtotime($detail['create_time'])) < 2019) {
                if ($detail['state_id'] >= Goal::STATE_COMPLETED) {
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
                    self::log(VarDumper::dumpAsString($goal));
                    continue;
                }

                if (! empty($detail['reviewFeedbacks'])) {
                    $this->saveReviewFeedbacks($detail['reviewFeedbacks']);
                }
                if (! empty($detail['reviewSelf'])) {
                    $this->saveReviewSelves($detail['reviewSelf']);
                }
                $this->getFeedCommentFiles($goal, 'ReviewGoal');
                Console::updateProgress($key, $count);
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
        Console::endProgress();
    }

    public function actionTestCase()
    {
        self::log(__FUNCTION__);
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
                    self::log(VarDumper::dumpAsString($case));
                    continue;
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
        self::log(__FUNCTION__);
        Record::truncate();
        for ($i = 1; $i <= 12; $i ++) {
            $date = "2019-" . $i . "-01";
            $yearMonth = date('Y-m-d', strtotime($date));
            $url = SERVER_URL . "/api/project/attendance/?year=" . $yearMonth;
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['list'])) {
                continue;
            }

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
                $attendance->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
                $attendance->total_working_hours = isset($detail['total_working_hours']) ? $detail['total_working_hours'] : "00:00:00";
                $user = User::findOne($attendance->created_by_id);
                if ($user == null) {
                    $attendance->created_by_id = 3;
                }

                try {

                    if (! $attendance->save()) {
                        self::log(VarDumper::dumpAsString($attendance));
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
    }

    public function actionAttendanceEvent()
    {
        self::log(__FUNCTION__);
        for ($i = 1; $i <= 12; $i ++) {
            $date = "2019-" . $i . "-01";
            $yearMonth = date('Y-m-d', strtotime($date));
            $url = SERVER_URL . "/api/project/attendance-event/?year=" . $yearMonth;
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
                        self::log(VarDumper::dumpAsString($event));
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
    }

    public function actionHolidays()
    {
        self::log(__FUNCTION__);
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
                    self::log(VarDumper::dumpAsString($holiday));
                    continue;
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
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/leave-requests";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        LeaveRequest::truncate();
        $count = count($data['list']);
        Console::startProgress(0, $count, "LeaveRequest");
        foreach ($data['list'] as $key => $detail) {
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
                    self::log(VarDumper::dumpAsString($leaveRequest));
                    continue;
                }

                $this->getFeedCommentFiles($leaveRequest, 'LeaveRequest');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionInventory()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/inventory";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        Item::truncate();
        Order::truncate();
        Consume::truncate();
        $count = count($data['list']);
        Console::startProgress(0, $count, "Inventory");
        foreach ($data['list'] as $key => $detail) {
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
                    self::log(VarDumper::dumpAsString($item));
                    continue;
                }
                $this->getFeedCommentFiles($item, 'Inventory');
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
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionWikis()
    {
        self::log(__FUNCTION__);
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
                    self::log(VarDumper::dumpAsString($document));
                    continue;
                }

                $this->getFeedCommentFiles($document, 'Document');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionExpenses()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/expenses";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {

            return;
        }
        Expense::truncate();
        $count = count($data['list']);
        Console::startProgress(0, $count, "Expenses");
        foreach ($data['list'] as $key => $detail) {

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
            $expense->currency_id = $detail['currency'];
            if (! empty($detail['currency'])) {
                $c = $this->saveCurrency($detail['currency']);
                $expense->currency_id = $c->id;
            }
            $expense->company_id = isset($detail['company']) ? $detail['company']['id'] : 1;
            $expense->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $user = User::findOne($expense->created_by_id);
            if ($user == null) {
                $expense->created_by_id = 3;
            }
            $expense->type_id = $detail['type_id'];

            try {

                if (! $expense->save()) {
                    self::log(VarDumper::dumpAsString($expense));
                    continue;
                }

                $this->getFeedCommentFiles($expense, 'Expense');
                Console::updateProgress($key, $count);
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
        Console::endProgress();
    }

    public function actionAssets()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/assets";
        $data_json = @file_get_contents($url);

        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }

        Type::truncate();
        Device::truncate();
        Information::truncate();
        Log::truncate();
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
            $device->description = isset($detail['description']) ? $detail['description'] : ' ';
            $device->created_on = $detail['create_time'];
            $device->company_id = isset($detail['company']) ? $detail['company']['id'] : 1;
            $device->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $device->type_id = $detail['type_id'];
            $user = User::findOne($device->created_by_id);

            if ($user == null) {
                $device->created_by_id = 3;
            }
            if (isset($device->updated_on) && $device->updated_on == "0000-00-00 00:00:00") {
                $device->updated_on = null;
            }

            try {

                if ($device->save()) {

                    $log = new Log();

                    $log->user_id = $detail['assigned_user_id'];
                    $log->description = $detail['title'];
                    $log->start_date = $detail['create_time'];
                    $log->device_id = $device->id;
                    $log->state_id = ($device->state_id == Device::STATE_INUSE) ? Log::STATE_ACTIVE : Log::STATE_DELETED;
                    $log->end_date = $detail['update_time'];
                    $log->created_on = $detail['create_time'];
                    $log->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
                    $user = User::findOne($log->created_by_id);
                    if ($user == null) {
                        $log->created_by_id = 3;
                    }

                    if (! $log->save()) {
                        print_r($log->getErrors());
                        die();
                    }

                    if (! empty($detail['ip_address'])) {
                        $info_ip = new Information();

                        $info_ip->device_id = $device->id;
                        $info_ip->type_id = Information::TYPE_IP;
                        $info_ip->value = $detail['ip_address'];
                        $info_ip->state_id = ($device->state_id == Device::STATE_INUSE) ? Information::STATE_ACTIVE : Information::STATE_DELETED;
                        $info_ip->created_on = $detail['create_time'];
                        $info_ip->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
                        $user = User::findOne($info_ip->created_by_id);
                        if ($user == null) {
                            $info_ip->created_by_id = 3;
                        }
                        if (isset($info_ip->updated_on) && $info_ip->updated_on == "0000-00-00 00:00:00") {
                            $info_ip->updated_on = null;
                        }

                        if (! $info_ip->save()) {
                            print_r($log->getErrors());
                            die();
                        }
                        // $info_ip->save();
                    }

                    if (! empty($detail['mac_address'])) {
                        $info_mac = new Information();

                        $info_mac->device_id = $device->id;
                        $info_mac->type_id = Information::TYPE_MAC;
                        $info_mac->value = $detail['mac_address'];
                        $info_mac->state_id = ($device->state_id == Device::STATE_INUSE) ? Information::STATE_ACTIVE : Information::STATE_DELETED;
                        $info_mac->created_on = $detail['create_time'];
                        $info_mac->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
                        $user = User::findOne($info_mac->created_by_id);
                        if ($user == null) {
                            $info_mac->created_by_id = 3;
                        }
                        if (isset($info_mac->updated_on) && $info_mac->updated_on == "0000-00-00 00:00:00") {
                            $info_mac->updated_on = null;
                        }
                        if (! $info_mac->save()) {
                            print_r($log->getErrors());
                            die();
                        }
                        $info_mac->save();
                    }
                    continue;
                }

                $this->getFeedCommentFiles($device, 'Asset');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
            }
        }
    }

    public function actionAnnoucements()
    {
        self::log(__FUNCTION__);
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
                    self::log(VarDumper::dumpAsString($post));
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
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/vendors";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        $count = count($data['list']);
        Console::startProgress(0, $count, "Vendors");

        Vendor::truncate();
        foreach ($data['list'] as $key => $detail) {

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
            $vendor->full_name = ($detail['full_name'] != null) ? $detail['full_name'] : "Not Set";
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
                    self::log(VarDumper::dumpAsString($vendor));
                    continue;
                }
                Console::endProgress();
                $this->getFeedCommentFiles($vendor, 'Vendor');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
            Console::updateProgress($key, $count);
        }
    }

    public function actionUserStatus()
    {
        self::log(__FUNCTION__);
        UserStatus::truncate();
        for ($i = 1; $i <= 12; $i ++) {
            $date = "2019-" . $i . "-01";
            $yearMonth = date('Y-m-d', strtotime($date));
            $url = SERVER_URL . "/api/project/user-status/?year=" . $yearMonth;
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['list'])) {
                return;
            }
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
                    if (defined('STATE_CHECK') && date('Y', strtotime($detail['create_time'])) < 2019) {
                        if ($user['state_id'] != User::STATE_ACTIVE) {
                            continue;
                        }
                    }
                }

                $userStatus = new UserStatus();
                $userStatus->loadDefaultValues();
                $userStatus->setAttributes($detail);
                $userStatus->id = $detail['id'];
                $userStatus->work_pending = isset($detail['work_pending']) ? $detail['work_pending'] : null;
                $userStatus->extra_time = isset($detail['extra_time']) ? $detail['extra_time'] : '00:00:00';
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
                if ($userStatus->work_time != "00:00:00") {
                    $userStatus->work_time = strtotime($userStatus->work_time) - strtotime("TODAY");
                }
                try {

                    if (! $userStatus->save()) {
                        self::log(VarDumper::dumpAsString($userStatus));
                        continue;
                    }
                    $this->getFeedCommentFiles($userStatus, 'UserStatus');
                } catch (Exception $e) {
                    self::log(__FUNCTION__ . $e->getMessage());
                    self::log(__FUNCTION__ . $e->getTraceAsString());
                    // return false;
                }
            }
        }
    }

    public function actionProjectStatus()
    {
        self::log(__FUNCTION__);
        ProjectStatus::truncate();
        for ($i = 1; $i <= 12; $i ++) {
            $date = "2019-" . $i . "-01";
            $yearMonth = date('Y-m-d', strtotime($date));
            $url = SERVER_URL . "/api/project/project-status/?year=" . $yearMonth;
            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);
            if ($data == null || empty($data['list'])) {
                return;
            }
            foreach ($data['list'] as $detail) {
                $projectStatus = ProjectStatus::findOne([
                    'id' => $detail['id']
                ]);
                if ($projectStatus != null) {
                    continue;
                }

                $user = User::find()->where([
                    'id' => $detail['create_user_id']
                ])->one();
                if ($user == null) {
                    continue;
                }
                if ($user) {
                    if (defined('STATE_CHECK') && date('Y', strtotime($detail['create_time'])) < 2019) {
                        if ($user['state_id'] != User::STATE_ACTIVE) {
                            continue;
                        }
                    }
                }
                $project = Project::find()->where([
                    'id' => $detail['project_id']
                ])->one();
                if ($project == null) {
                    continue;
                }
                $projectStatus = new ProjectStatus();
                $projectStatus->loadDefaultValues();
                $projectStatus->setAttributes($detail);
                $projectStatus->id = $detail['id'];
                $projectStatus->work_time = isset($detail['work_time']) ? $detail['work_time'] : "00:00:00";
                $projectStatus->created_on = $detail['create_time'];
                $projectStatus->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
                $user = User::findOne($projectStatus->created_by_id);
                if ($user == null) {
                    $projectStatus->created_by_id = 3;
                }
                if (isset($projectStatus->created_on) && $projectStatus->created_on == "0000-00-00 00:00:00") {
                    $projectStatus->created_on = null;
                }
                if ($projectStatus->work_time != "00:00:00") {
                    $projectStatus->work_time = strtotime($projectStatus->work_time) - strtotime('TODAY');
                }
                try {

                    if (! $projectStatus->save()) {
                        self::log(VarDumper::dumpAsString($projectStatus));
                        continue;
                    }
                    $this->getFeedCommentFiles($projectStatus, 'ProjectStatus');
                } catch (Exception $e) {
                    self::log(__FUNCTION__ . $e->getMessage());
                    self::log(__FUNCTION__ . $e->getTraceAsString());
                    // return false;
                }
            }
        }
    }

    public function actionWarnings()
    {
        self::log(__FUNCTION__);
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
            $warning->employee_id = $detail['user_id'];
            $warning->created_on = $detail['create_time'];
            $warning->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($warning->created_by_id);
            if ($userCreated == null) {
                $warning->created_by_id = 3;
            }
            try {
                if (! $warning->save()) {
                    self::log(VarDumper::dumpAsString($warning));
                    continue;
                }

                $this->getFeedCommentFiles($warning, 'Warning');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionAwardType()
    {
        self::log(__FUNCTION__);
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
            $awardType->state_id = ($detail['state_id'] == AwardType::STATE_INACTIVE) ? AwardType::STATE_ACTIVE : AwardType::STATE_INACTIVE;
            $awardType->created_on = $detail['create_time'];
            $awardType->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($awardType->created_by_id);
            if ($userCreated == null) {
                $awardType->created_by_id = 3;
            }
            try {
                if (! $awardType->save()) {
                    self::log(VarDumper::dumpAsString($awardType));
                    continue;
                }

                if (! empty($detail['achievements']) && is_array($detail['achievements'])) {
                    $this->saveAchievements($detail['achievements']);
                }
                $this->getFeedCommentFiles($awardType, 'AwardType');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionUserRelieve($clean = false)
    {
        self::log(__FUNCTION__);
        $data_json = @file_get_contents(SERVER_URL . "/api/project/user-exit");
        $data = json_decode($data_json, true);

        if ($data == null || empty($data['list'])) {
            return;
        }
        if ($clean) {
            Relieve::truncate();
        }
        foreach ($data['list'] as $detail) {

            $relieve = Relieve::find()->where([
                'id' => $detail['id']
            ])->one();
            if ($relieve != null) {
                continue;
            }
            $profile = Profile::findOne([
                'id' => $detail['user_id']
                // 'state_id' => Profile::STATE_ACTIVE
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
            if (isset($relieve->settlement_date) && $relieve->settlement_date == "0000-00-00") {
                $relieve->settlement_date = date('Y-m-d');
            }
            if (empty($relieve->conclusion)) {
                $relieve->conclusion = $relieve->reason;
            }
            try {
                if (! $relieve->save()) {
                    self::log(VarDumper::dumpAsString($relieve));
                    continue;
                }
                $this->getFeedCommentFiles($relieve, 'UserExit');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionReleaseSheets($clean = false)
    {
        self::log(__FUNCTION__);
        $data_json = @file_get_contents(SERVER_URL . "/api/project/release-sheets");
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        if ($clean) {
            ReleaseSheet::truncate();
        }

        foreach ($data['list'] as $detail) {

            $release = ReleaseSheet::findOne($detail['id']);

            if ($release != null || date('Y', strtotime($detail['date'])) < 2019) {
                continue;
            }

            $model = new ReleaseSheet();
            $model->loadDefaultValues();
            $model->setAttributes($detail);
            $model->id = $detail['id'];
            $user = User::findOne($model->created_by_id);
            if ($user == null) {
                $model->created_by_id = 3;
            }

            try {
                if (! $model->save()) {
                    self::log(VarDumper::dumpAsString($model));
                    // return false;
                }

                if (! empty($detail['releaseSheetItems']) && is_array($detail['releaseSheetItems'])) {
                    $this->saveReleaseSheetItems($detail['releaseSheetItems']);
                }

                $this->getFeedCommentFiles($model, 'ReleaseSheet');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionProjectAgreements()
    {
        self::log(__FUNCTION__);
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
            $project = Project::findOne([
                'id' => $detail['project_id']
            ]);
            if ($project == null) {
                continue;
            }

            $projectAgreement = new Agreement();
            $projectAgreement->loadDefaultValues();
            $projectAgreement->setAttributes($detail);
            $projectAgreement->id = $detail['id'];
            $projectAgreement->client_id = isset($detail['project']) ? $detail['project']['client_id'] : 1;
            $projectAgreement->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($projectAgreement->created_by_id);
            if ($userCreated == null) {
                $projectAgreement->created_by_id = 3;
            }
            try {
                if (! $projectAgreement->save()) {
                    self::log(VarDumper::dumpAsString($projectAgreement));
                    continue;
                }
                $this->getFeedCommentFiles($projectAgreement, 'ProjectAgreement');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionQaDevices()
    {
        self::log(__FUNCTION__);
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
            $device = new QaDevice();
            $device->loadDefaultValues();
            $device->setAttributes($detail);
            $device->id = $detail['id'];
            $device->type_id = ($detail['type_id'] != 0) ? $detail['type_id'] : 1;
            $device->created_by_id = isset($detail['create_user_id']) ? $detail['create_user_id'] : "";
            $userCreated = User::findOne($device->created_by_id);

            if ($userCreated == null) {
                $device->created_by_id = 3;
            }
            try {
                if (! $device->save()) {
                    self::log(VarDumper::dumpAsString($device));
                    continue;
                }
                $this->getFeedCommentFiles($device, 'TestDevice');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionEmployeeDocuments()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/hr-letter";
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);

        if ($data == null || empty($data['list'])) {
            return;
        }

        foreach ($data['list'] as $detail) {
            $userExit = Profile::findActive()->andWhere([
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
            $employeeDocument->content = isset($detail['content']) ? $detail['content'] : $employeeDocument->type;
            $employeeDocument->created_by_id = $detail['create_user_id'];
            $user = User::findOne($employeeDocument->created_by_id);
            if ($user == null) {
                $employeeDocument->created_by_id = 3;
            }
            if (isset($employeeDocument->created_on) && $employeeDocument->created_on == "0000-00-00 00:00:00") {
                $employeeDocument->created_on = null;
            }

            try {

                if (! $employeeDocument->save(false)) {
                    self::log(VarDumper::dumpAsString($employeeDocument));
                    continue;
                }
                $this->getFeedCommentFiles($employeeDocument, 'HrLetter');
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionTemplate()
    {
        self::log(__FUNCTION__);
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
            if (isset($template->created_on) && $template->created_on == "0000-00-00 00:00:00") {
                $template->created_on = null;
            }

            try {

                if (! $template->save(false)) {
                    self::log(VarDumper::dumpAsString($template));
                    continue;
                }
            } catch (Exception $e) {
                self::log(__FUNCTION__ . $e->getMessage());
                self::log(__FUNCTION__ . $e->getTraceAsString());
                // return false;
            }
        }
    }

    public function actionUpdateProfiles()
    {
        self::log(__FUNCTION__);
        $i = 0;
        $count = User::find()->count();
        $query = User::find();
        Console::startProgress(0, $count, "Profile");
        foreach ($query->each() as $key => $user) {
            $i ++;
            $this->saveProfileId($user->id, true);
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionUser($id = null)
    {
        if ($id == null) {
            $missingUserIds = [
                497,
                254,
                522,
                524,
                452,
                324,
                504,
                330,
                542,
                470
            ];
            foreach ($missingUserIds as $id) {
                $this->saveProfileId($id, true);
            }
        } else {
            $this->saveProfileId($id, true);
        }
    }

    public function actionUpdateExpenses()
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/expenses";

        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['list'])) {
            return;
        }
        $count = count($data['list']);
        Console::startProgress(0, $count, "Expenses");
        foreach ($data['list'] as $key => $detail) {
            $expense = Expense::findOne([
                'id' => $detail['id']
            ]);
            if ($expense != null) {
                $expense->check_no = isset($detail['check_no']) ? $detail['check_no'] : null;
                $expense->due_date = $detail['due_date'];
                $expense->company_id = isset($detail['company_id']) ? $detail['company_id'] : "1";
                if ($expense->due_date == '0000-00-00') {
                    $expense->due_date = date('Y-m-d');
                }
                $expense->updateAttributes([
                    'check_no',
                    'company_id',
                    'due_date'
                ]);
            }
            $this->getFeedCommentFiles($expense, 'Expense');
            Console::updateProgress($key, $count);
        }
        Console::endProgress();
    }

    public function actionUpdateAppraisal()
    {
        self::log(__FUNCTION__);
        $i = 0;
        $count = User::find()->count();
        $query = User::find();
        foreach ($query->each() as $key => $user) {
            $i ++;
            $url = SERVER_URL . "/api/user/view/id/" . $user->id;
            $url .= '?full=1';

            $data_json = @file_get_contents($url);
            $data = json_decode($data_json, true);

            if ($data != null) {
                if (! empty($data['detail']['salaries'])) {
                    self::log(__FUNCTION__ . ":UserId: " . $user->id . PHP_EOL);
                    if (! empty($data['detail']['salaries'])) {
                        $salaries = $data['detail']['salaries'];
                        foreach ($salaries as $salary) {
                            self::log(__FUNCTION__ . ": Updating Salary : " . $salary['id'] . PHP_EOL);
                            $model = Package::findOne($salary['id']);
                            if ($model == null) {
                                continue;
                            }
                            $model->effective_from_date = $salary['start_date'];
                            $model->next_review_date = $salary['next_date'];
                            $model->designation_id = $salary['designation_id'];

                            $model->updateAttributes([
                                'next_review_date',
                                'effective_from_date',
                                'designation_id'
                            ]);
                            $this->getFeedCommentFiles($model, 'Salary');
                        }
                    }
                }
            }
        }
    }

    public function actionMissingProject($id)
    {
        self::log(__FUNCTION__);
        $url = SERVER_URL . "/api/project/view/id/" . $id;
        // self::log(__FUNCTION__ . ":Loading :" . $url . PHP_EOL);
        $data_json = @file_get_contents($url);
        $data = json_decode($data_json, true);
        if ($data == null || empty($data['detail'])) {
            return;
        }
      //  print_r($data['detail']); die;
        $detail = $data['detail'];
        $project = Project::find()->where([
            'id' => $detail['id']
        ])->one();

        if ($project == null) {
            $project = new Project();
        }
        
       /// commented condition where project is created before 2019 
//         if (defined('STATE_CHECK') && date('Y', strtotime($detail['create_time'])) < 2019) {
//             if ($detail['state_id'] >= Project::STATE_CLOSED) {
//                 return;
//             }
//         }

        $project->loadDefaultValues();
        $project->setAttributes($detail);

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
            ////commented code where user is created if user not exist
//             $this->saveUserId($detail['create_user_id']);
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

            self::log(VarDumper::dumpAsString($project));
            
        }

        // self::log(__FUNCTION__ . ":Saved Project: " . $project . PHP_EOL);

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
        // self::log(__FUNCTION__ . ": testRequests saved: " . PHP_EOL);
        if (! empty($detail['platforms'])) {
            $this->savePlatforms($detail['platforms']);
        }
        // self::log(__FUNCTION__ . ": platforms saved: " . PHP_EOL);
        if (! empty($detail['projectFeedbacks'])) {
            $this->saveprojectFeedbacks($detail['projectFeedbacks'], $project);
        }
        // self::log(__FUNCTION__ . ": projectFeedbacks saved: " . PHP_EOL);

        if (! empty($detail['clientStatuses'])) {
            $this->saveClientStatuses($detail['clientStatuses'], $project);
        }
        // self::log(__FUNCTION__ . ": clientStatuses saved: " . PHP_EOL);

        $this->getFeedCommentFiles($project, 'Project');
    }
}