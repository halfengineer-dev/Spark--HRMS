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
namespace app\modules\employee\models;

use app\models\User;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Record;
use app\modules\employee\Module;
use app\modules\payroll\models\SalarySheet;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\VarDumper;
use yii\httpclient\Client;
use app\modules\asset\models\Log;

/**
 * This is the model class for table "tbl_employee_relieve".
 *
 * @property integer $id
 * @property string $title
 * @property integer $employee_id
 * @property string $submit_date
 * @property string $reason
 * @property string $last_working_date
 * @property string $settlement_date
 * @property string $settlement_amount
 * @property string $settlement_mode
 * @property string $reference_no
 * @property string $clearance_list
 * @property string $notice_served_days
 * @property integer $type_id
 * @property integer $state_id
 * @property string $conclusion
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Relieve extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return [
            "Formal",
            "Informal"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_SUBMITTED = 0;

    const STATE_REJECTED = 1;

    const STATE_ACCEPTED = 2;

    const STATE_CANCELLED = 3;

    const STATE_EXIT = 4;

    const STATE_UNDERCLEARANCE = 5;

    const STATE_NOTICE_PERIOD = 6;

    const TYPE_FORMAL = 0;

    const TYPE_INFORMAL = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_SUBMITTED => "Submitted",
            self::STATE_REJECTED => "Rejected",
            self::STATE_ACCEPTED => "Accepted",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_EXIT => "Exit",
            self::STATE_UNDERCLEARANCE => "UnderClearance",
            self::STATE_NOTICE_PERIOD => "In Notice Period"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_SUBMITTED => "secondary",
            self::STATE_REJECTED => "success",
            self::STATE_ACCEPTED => "danger",
            self::STATE_CANCELLED => "warning",
            self::STATE_EXIT => "info",
            self::STATE_UNDERCLEARANCE => "primary",
            self::STATE_NOTICE_PERIOD => "secondary"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_SUBMITTED => [
                self::STATE_ACCEPTED,
                self::STATE_REJECTED
            ],
            self::STATE_ACCEPTED => [
                self::STATE_EXIT,
                self::STATE_CANCELLED,
                self::STATE_NOTICE_PERIOD,
                self::STATE_UNDERCLEARANCE
            ],
            self::STATE_EXIT => [
                self::STATE_NOTICE_PERIOD,
                self::STATE_UNDERCLEARANCE,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_REJECTED,
                self::STATE_NOTICE_PERIOD
            ],
            self::STATE_REJECTED => [
                self::STATE_NOTICE_PERIOD,
                self::STATE_CANCELLED
            ],
            self::STATE_UNDERCLEARANCE => [
                self::STATE_EXIT,
                self::STATE_CANCELLED
            ],
            self::STATE_NOTICE_PERIOD => [
                self::STATE_UNDERCLEARANCE,
                self::STATE_EXIT,
                self::STATE_CANCELLED
            ]
        ];
    }

    public function getActionOptions()
    {
        $states = self::getStateOptions();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->submit_date)) {
                $this->submit_date = date('Y-m-d');
            }
            if (empty($this->last_working_date)) {
                $this->last_working_date = date('Y-m-d');
            }
            if (empty($this->settlement_date)) {
                $this->settlement_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_relieve}}';
    }

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'title',
                    'employee_id',
                    'submit_date',
                    'reason',
                    'last_working_date',
                    'settlement_date',
                    'type_id',
                    'state_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'submit_date',
                    'last_working_date',
                    'settlement_date'
                ],
                'date'
            ],

            [
                'submit_date',
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && ($this->$attribute > date('Y-m-d', strtotime('+32 days')) || $this->$attribute < date('Y-m-d', strtotime('-32 days')))) {
                        $this->addError($attribute, 'Please enter valid submit date');
                    }
                }
            ],

            [
                'settlement_date',
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && ($this->$attribute > date('Y-m-d', strtotime('+93 days')) || $this->$attribute < date('Y-m-d', strtotime('-93 days')))) {
                        $this->addError($attribute, 'Please enter valid settlement Date ');
                    }
                }
            ],

            [
                [
                    'last_working_date'
                ],
                'compare',
                'compareAttribute' => 'submit_date',
                'operator' => '>='
            ],

            [
                'settlement_amount',
                'required',
                'when' => function ($model) {
                    return (! defined('MIGRATION_IN_PROGRESS'));
                }
            ],
            [
                'settlement_mode',
                'required',
                'when' => function ($model) {
                    return (! defined('MIGRATION_IN_PROGRESS'));
                }
            ],
            [
                'reference_no',
                'required',
                'when' => function ($model) {
                    return (! defined('MIGRATION_IN_PROGRESS'));
                }
            ],
            [
                'conclusion',
                'required',
                'when' => function ($model) {
                    return (! defined('MIGRATION_IN_PROGRESS'));
                }
            ],
            [
                [
                    'employee_id',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'settlement_amount'
                ],
                'integer'
            ],
            [
                [
                    'submit_date',
                    'last_working_date',
                    'notice_served_days',
                    'settlement_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'reason',
                    'conclusion'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'settlement_mode',
                    'reference_no'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'clearance_list'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'settlement_amount',
                    'settlement_mode',
                    'reference_no',
                    'clearance_list'
                ],
                'trim'
            ],
            [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ],
            [
                [
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
            ]
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
            'employee_id' => Yii::t('app', 'Employee'),
            'submit_date' => Yii::t('app', 'Submit Date'),
            'reason' => Yii::t('app', 'Reason'),
            'last_working_date' => Yii::t('app', 'Last Working Date'),
            'settlement_date' => Yii::t('app', 'Settlement Date'),
            'settlement_amount' => Yii::t('app', 'Settlement Amount'),
            'settlement_mode' => Yii::t('app', 'Settlement Mode'),
            'reference_no' => Yii::t('app', 'Reference No'),
            'clearance_list' => Yii::t('app', 'Clearance List'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['employee_id'] = [
            'salary',
            'SalarySheet',
            'employee_id'
        ];
        $relations['id'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['employee_id'] = [
            'employee',
            'Profile',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }

        if (! User::hasAccess(1000, 'HR')) {
            return false;
        }

        if ($this->state_id == self::STATE_UNDERCLEARANCE) {
            $this->notice_served_days = $this->getNoticeServedDays();
        }
        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['employee_id'] = $this->employee_id;
        $json['submit_date'] = $this->submit_date;
        $json['reason'] = $this->reason;
        $json['last_working_date'] = $this->last_working_date;
        $json['settlement_date'] = $this->settlement_date;
        $json['settlement_amount'] = $this->settlement_amount;
        $json['settlement_mode'] = $this->settlement_mode;
        $json['reference_no'] = $this->reference_no;
        $json['clearance_list'] = $this->clearance_list;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['conclusion'] = $this->conclusion;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/employee/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
            $model->submit_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->reason = $faker->text;
            $model->last_working_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->settlement_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->settlement_amount = $faker->numerify();
            $model->settlement_mode = $faker->text(10);
            $model->reference_no = $faker->creditCardNumber();
            $model->clearance_list = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->conclusion = $faker->text;
            $model->save();
        }
    }

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->submit_date = isset($item['submit_date']) ? $item['submit_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->reason = isset($item['reason']) ? $item['reason'] : $faker->text;

            $model->last_working_date = isset($item['last_working_date']) ? $item['last_working_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->settlement_date = isset($item['settlement_date']) ? $item['settlement_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->settlement_amount = isset($item['settlement_amount']) ? $item['settlement_amount'] : $faker->text(10);

            $model->settlement_mode = isset($item['settlement_mode']) ? $item['settlement_mode'] : $faker->text(10);

            $model->reference_no = isset($item['reference_no']) ? $item['reference_no'] : $faker->text(10);

            $model->clearance_list = isset($item['clearance_list']) ? $item['clearance_list'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_SUBMITTED;

            $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR') || User::hasDepartment('Finance')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return parent::isAllowed();
    }

    public function feedback()
    {

        // use settings first
        //
        $host = Yii::$app->settings->getValue('emp-host');
        $access_key = Yii::$app->settings->getValue('emp-access-key');
        if (empty($host) || empty($access_key)) {
            if (empty(Module::self()->empastConfig)) {
                throw new \InvalidArgumentException('empastConfig not set ptoperly');
            }
            $host = Module::self()->empastConfig['host'];
            $access_key = Module::self()->empastConfig['access_key'];
            Yii::$app->settings->setValue('emp-host', $host);
            Yii::$app->settings->setValue('emp-access-key', $access_key);
        }

        $client = new Client();
        $request = $client->createRequest()
            ->setOptions([
            'followLocation' => true
        ])
            ->setMethod('POST')
            ->setUrl($host . '/api/feedback/add')
            ->setHeaders([
            'Authorization' => 'Bearer ' . $access_key
        ])
            ->setFormat(Client::FORMAT_URLENCODED)
            ->setData([
            'email' => $this->employee->private_email,
            'adhaar_number' => $this->employee->identity->adhaar_number ?? null,
            'pan_number' => $this->employee->identity->pan_number ?? null,
            'company_name' => 'TOXSL TECHNOLOGIES PRIVATE LIMITED',
            'Profile' => $this->employee->asJson(true)
        ]);

        $response = $request->send();

        if (! $response->isOk) {
            self::log($response->content);
            return false;
        }
        return true;
    }

    public static function getTemplateOptions()
    {
        return ArrayHelper::map(Template::findActive()->all(), 'id', 'title');
    }

    public function updateContent($template)
    {
        return preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
    }

    public function getfull_name()
    {
        return $this->employee->full_name;
    }

    public function getRelievingDate()
    {
        return date('j<\s\up>S</\s\up>  F Y', strtotime($this->last_working_date));
    }

    public function getdesignation()
    {
        $user = User::findOne([
            'id' => $this->employee_id
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null && $user->profile->designation != null) {
                return Html::encode($user->profile->designation);
            }
        }
        return $user->profile->designation;
    }

    public function getSalary()
    {
        $query = SalarySheet::find()->where([
            'employee_id' => $this->employee_id,
            'state_id' => SalarySheet::STATE_ACTIVE
            // 'type_id' => SalarySheet::TYPE_HOLD
        ]);
        $query->orderBy('id DESC');

        return $query;
    }

    public function settlement()
    {
        if ($this->type_id == self::TYPE_INFORMAL) {
            return false;
        }
        $salary = $this->getSalary()->one();
        if (! $salary) {
            // Nothing to settle
            $this->state_id = self::STATE_EXIT;
            $this->conclusion = "Nothing to settle";
            $this->updateHistory($this->conclusion);
            if (! $this->save()) {
                VarDumper::dump($this->errors);
                exit();
            }
            return true;
        }
        $transfer = $salary->transfer();
        if ($transfer) {
            $this->settlement_amount = $transfer->amount;
            $this->state_id = self::STATE_EXIT;
            $this->conclusion = "Final Settlement amount : " . $transfer->amount . " transfered to bank :" . $transfer->bank_account;
            $this->updateHistory($this->conclusion);
            if (! $this->save()) {
                VarDumper::dump($this->errors);
                exit();
            }
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_UNDERCLEARANCE:
                    $user = $this->employee->user;
                    $user->state_id = User::STATE_DELETED;
                    Url::remember($this->getUrl(), 'relieve');
                    $user->save();
                case self::STATE_EXIT:
                    $this->feedback();
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getNoticePeriodLessDays()
    {
        $reliving = $this->employee->getUserExitDoneQuery()->one();

        if (! $reliving) {
            return 0;
        }

        $begin = new \DateTime($reliving->submit_date);
        $end = new \DateTime($reliving->last_working_date);

        $interval = \DateInterval::createFromDateString('1 day');
        $period = new \DatePeriod($begin, $interval, $end);

        $lessDays = 0;

        foreach ($period as $dt) {
            $day = $dt->format("Y-m-d");
            $attendance = Record::find()->andWhere([
                'user_id' => $this->employee_id,
                'day' => $day
            ])->one();

            if (! $attendance) {
                $lessDays ++;
                continue;
            }

            if (in_array($attendance->state_id, [
                Record::STATE_ABSENT,
                Record::STATE_LEAVE
            ])) {
                $lessDays ++;
                continue;
            }

            if (in_array($attendance->state_id, [
                Record::STATE_UNAPPROVED_HD,
                Record::STATE_HALFDAY
            ])) {
                $lessDays = $lessDays + 1 / 2;
                continue;
            }
        }

        return $lessDays;
    }

    public function getNoticeServedDays()
    {
        $submit_date = new \DateTime($this->submit_date);
        $last_working_date = new \DateTime($this->last_working_date);
        $interval = $submit_date->diff($last_working_date);

        $served_days = $interval->days - $this->getNoticePeriodLessDays();

        if ($served_days != 0) {
            $served_days = $served_days + 1;
        }
        return $served_days;
    }

    public function isOverdue()
    {
        $now = strtotime(date('Y-m-d'));
        $settlement_date = $this->settlement_date ? strtotime($this->settlement_date) : time();
        if ($now > $settlement_date && $this->state_id == self::STATE_UNDERCLEARANCE)
            return true;

        return false;
    }

    public static function getNoticePeriodUserIds($state = self::STATE_NOTICE_PERIOD)
    {
        return Relieve::findActive($state)->select('employee_id')
            ->distinct()
            ->column();
    }

    public function getActiveAccessCard()
    {
        $accessCardQuery = AccessCard::find()->where([
            'user_id' => $this->employee_id
        ])->andWhere([
            'state_id' => AccessCard::STATE_ACTIVE
        ]);
        if ($accessCardQuery->count() > 0) {
            foreach ($accessCardQuery->each() as $asset) {
                echo $asset->card_id;
                echo '<br/>' . PHP_EOL;
            }
        }
    }

    public function getAssignedAssets()
    {
        $assets = Log::find()->where([
            'user_id' => $this->employee_id
        ])->andWhere([
            'state_id' => Log::STATE_ACTIVE
        ]);
        if ($assets->count() > 0) {
            foreach ($assets->each() as $asset) {
                echo $asset->device;
                echo '<br/>' . PHP_EOL;
            }
        }
    }
}
