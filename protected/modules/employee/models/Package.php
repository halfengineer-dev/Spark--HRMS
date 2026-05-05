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

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use Yii;
use yii\helpers\Html;
use app\modules\review\models\Goal;
use app\modules\payroll\models\SettingsForm;
use app\modules\employee\models\SettingsForm as EmployeeSettingsForm;
use yii\helpers\Url;

/**
 * This is the model class for table "tbl_employee_package".
 *
 * @property integer $id
 * @property integer $ctc
 * @property integer $basic
 * @property integer $in_hand
 * @property integer $hra
 * @property integer $others
 * @property integer $conveyance_allowance
 * @property integer $medical
 * @property integer $gross
 * @property integer $pf
 * @property integer $esi
 * @property integer $employer_pf
 * @property integer $employer_esi
 * @property integer $loyalty_bonus
 * @property integer $meal_benefits
 * @property integer $tds
 * @property integer $insurance
 * @property integer $pt
 * @property integer $gratuity
 * @property integer $night_shift_allowance
 * @property integer $stipend
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $employee_id
 * @property string $next_review_date
 * @property string $effective_from_date
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Package extends \app\components\TActiveRecord
{

    public $total;

    const TYPE_OFFERED = 0;

    const TYPE_APPRAISAL = 1;

    public function __toString()
    {
        return (string) $this->employee . ' =>Package - CTC:' . $this->ctc * 12 . ': Valid Till ' . $this->next_review_date;
    }

    public function getYearlyCTC()
    {
        if ($this->ctc > 100000) {
            return $this->ctc;
        }
        return $this->ctc * 12;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_APPROVED = 3;

    const STATE_REJECTED = 4;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_APPROVED => "Approved",
            self::STATE_REJECTED => "Rejected"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED,
                self::STATE_APPROVED,
                self::STATE_REJECTED
            ],
            self::STATE_ACTIVE => [
                self::STATE_DELETED,
                self::STATE_APPROVED,
                self::STATE_REJECTED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE
            ],
            self::STATE_APPROVED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_REJECTED
            ],
            self::STATE_REJECTED => [
                self::STATE_INACTIVE,
                self::STATE_APPROVED
            ]
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getDesignationOptions()
    {
        return self::listData(Designation::findActive()->orderBy('title ASC')->all());
    }

    public function getDesignation()
    {
        $list = self::getDesignationOptions();
        return isset($list[$this->designation_id]) ? $list[$this->designation_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_APPROVED => "warning",
            self::STATE_REJECTED => "primary"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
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

    public static function getTypeOptions()
    {
        return [
            "Offered",
            "Appraisal"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        }
        $this->updated_on = date('Y-m-d H:i:s');
        if (empty($this->effective_from_date)) {
            $this->effective_from_date = date('Y-m-d H:i:s');
        }
        if (empty($this->next_review_date)) {
            $this->next_review_date = Goal::updateEndDate($this->effective_from_date);
        }
        if (empty($this->lock_date)) {
            $this->lock_date = $this->next_review_date;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_package}}';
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
                    'ctc',
                    'basic',
                    'in_hand',
                    'hra',
                    'others',
                    'conveyance_allowance',
                    'medical',
                    'gross',
                    'esi',
                    'employer_pf',
                    'employer_esi',
                    'pt',
                    'gratuity',
                    'stipend',
                    'loyalty_bonus',
                    'meal_benefits',
                    'tds',
                    'insurance',
                    'employee_id',
                    'created_on',
                    'created_by_id',
                    'effective_from_date',
                    'next_review_date'
                ],
                'required'
            ],
            [
                [
                    'ctc',
                    'basic',
                    'in_hand',
                    'hra',
                    'others',
                    'conveyance_allowance',
                    'medical',
                    'gross',
                    'pf',
                    'esi',
                    'employer_pf',
                    'employer_esi',
                    'pt',
                    'gratuity',
                    'loyalty_bonus',
                    'meal_benefits',
                    'tds',
                    'insurance',
                    'state_id',
                    'type_id',
                    'employee_id',
                    'created_by_id',
                    'designation_id',
                    'night_shift_allowance'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'updated_on',
                    'gratuity',
                    'total'
                ],
                'safe'
            ],
            [
                [
                    'effective_from_date',
                    'next_review_date',
                    'lock_date'
                ],
                'string'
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
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
            ],
            [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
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
            'ctc' => Yii::t('app', 'CTC'),
            'basic' => Yii::t('app', 'Basic'),
            'in_hand' => Yii::t('app', 'In Hand'),
            'hra' => Yii::t('app', 'HRA'),
            'others' => Yii::t('app', 'Special Allowance'),
            'conveyance_allowance' => Yii::t('app', 'Conveyance Allowance'),
            'medical' => Yii::t('app', 'Medical'),
            'gross' => Yii::t('app', 'Gross'),
            'pf' => Yii::t('app', 'PF'),
            'esi' => Yii::t('app', 'ESI'),
            'employer_pf' => Yii::t('app', 'Employer PF'),
            'employer_esi' => Yii::t('app', 'Employer ESI'),
            'loyalty_bonus' => Yii::t('app', 'Loyalty Bonus'),
            'meal_benefits' => Yii::t('app', 'Meal Benefits'),
            'tds' => Yii::t('app', 'TDS'),
            'insurance' => Yii::t('app', 'Insurance'),
            'pt' => Yii::t('app', 'Professional Tax'),
            'designation_id' => Yii::t('app', 'Designation'),
            'gratuity' => Yii::t('app', 'Gratuity'),
            'night_shift_allowance' => \Yii::t('app', 'Night Shift Allowance'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'employee_id' => Yii::t('app', 'Employee'),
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

    public function getOldPackage()
    {
        return $this->getPreviousAll()
            ->orderBy('id DESC')
            ->one();
    }

    public function getDocuments()
    {
        return $this->hasOne(Document::class, [
            'employee_id' => 'employee_id'
        ])
            ->cache()
            ->orderBy('created_by_id DESC')
            ->onCondition([
            'type_id' => 30
        ]);
    }

    public function getPreviousAll()
    {
        return self::find()->where([
            'employee_id' => $this->employee_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['feeds'] = [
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
        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state == Package::STATE_ACTIVE && ! User::hasAccess(5000, 'HR')) {
            return false;
        }
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if (! User::hasAccess(5000, 'HR')) {
                        return false;
                    }
                    break;
                case self::STATE_DELETED:
                    if (! User::hasAccess(5000, 'HR')) {
                        return false;
                    }
                    break;
            }
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_INACTIVE:
                    break;
                case self::STATE_ACTIVE:
                    $employee = Profile::findOne($this->employee_id);
                    $employee->designation_id = $this->designation_id;
                    $employee->updateAttributes([
                        'designation_id'
                    ]);

                    Package::updateAll([
                        'state_id' => Package::STATE_DELETED
                    ], [
                        'AND',
                        [
                            'employee_id' => $this->employee_id
                        ],
                        [
                            '!=',
                            'id',
                            $this->id
                        ]
                    ]);
                    break;
                case self::STATE_APPROVED:
                    if ($this->getPreviousAll()->count() > 0) {
                        $this->userMail();
                    }
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function userMail()
    {
        $sub = 'Congratulations, Your new package is ready.';
        $link = $this->getAbsoluteUrl('new-package');
        $message = TEmailTemplateHelper::renderFile('@app/modules/employee/template/approval.php', [
            'model' => $this,
            'link' => $link
        ]);
        $to_mail = $this->employee->user->email;
        EmailQueue::add([
            'to' => $to_mail,
            'subject' => $sub,
            'html' => $message,
            'model' => $this
        ], false);
    }

    public function getActions()
    {
        $approvalLink = $this->getUrl('approval', [
            'id' => $this->id,
            'approval' => self::STATE_ACTIVE
        ], true);

        $rejectionLink = $this->getUrl('approval', [
            'id' => $this->id,
            'approval' => self::STATE_REJECTED
        ], true);

        $approveLink = $this->getUrl('approval', [
            'id' => $this->id,
            'approval' => self::STATE_APPROVED
        ], true);

        $ticketLink = Url::toRoute([
            '/helpdesk/ticket/my'
        ]);

        $updated_date = date('Y-m-d', strtotime($this->created_on . ' + 7 days'));

        $interval = Yii::$app->formatter->asRelativeTime($updated_date . ' 23:59:00');
        $out = " <h4>You have <b> $interval </b>to accept your new package. If you have any query raise a ticket.</h4><h5 class='text-danger'>Warning : Sharing your package details other than HR is not allowed.</h5>";
        $out .= '<p style="padding:20px">' . Html::a('Accept', $approvalLink, [
            'class' => 'accept'
        ]);
        $out .= Html::a('Reject', $rejectionLink, [
            'class' => 'reject'
        ]);
        if (User::isAdmin() && $this->state_id != Package::STATE_APPROVED) {
            $out .= Html::a('Approve', $approveLink, [
                'class' => 'approve'
            ]) . '</p>';
        }
        $out .= Html::a('<span class="fa fa-plus"></span> Raise Ticket', $ticketLink, [
            'class' => 'approve'
        ]);
        return $out;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['ctc'] = $this->ctc;
        $json['basic'] = $this->basic;
        $json['in_hand'] = $this->in_hand;
        $json['hra'] = $this->hra;
        $json['others'] = $this->others;
        $json['conveyance_allowance'] = $this->conveyance_allowance;
        $json['medical'] = $this->medical;
        $json['gross'] = $this->gross;
        $json['pf'] = $this->pf;
        $json['esi'] = $this->esi;
        $json['employer_pf'] = $this->employer_pf;
        $json['employer_esi'] = $this->employer_esi;
        $json['loyalty_bonus'] = $this->loyalty_bonus;
        $json['meal_benefits'] = $this->meal_benefits;
        $json['tds'] = $this->tds;
        $json['insurance'] = $this->insurance;
        $json['pt'] = $this->pt;
        $json['gratuity'] = $this->gratuity;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['employee_id'] = $this->employee_id;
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
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->ctc = $faker->text(10);
            $model->basic = $faker->text(10);
            $model->in_hand = $faker->text(10);
            $model->hra = $faker->text(10);
            $model->others = $faker->text(10);
            $model->conveyance_allowance = $faker->text(10);
            $model->medical = $faker->text(10);
            $model->gross = $faker->text(10);
            $model->pf = $faker->text(10);
            $model->esi = $faker->text(10);
            $model->employer_pf = $faker->text(10);
            $model->employer_esi = $faker->text(10);
            $model->loyalty_bonus = $faker->text(10);
            $model->meal_benefits = $faker->text(10);
            $model->tds = $faker->text(10);
            $model->insurance = $faker->text(10);
            $model->pt = $faker->text(10);
            $model->gratuity = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->employee_id = 1;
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

            $model->ctc = isset($item['ctc']) ? $item['ctc'] : $faker->text(10);

            $model->basic = isset($item['basic']) ? $item['basic'] : $faker->text(10);

            $model->in_hand = isset($item['in_hand']) ? $item['in_hand'] : $faker->text(10);

            $model->hra = isset($item['hra']) ? $item['hra'] : $faker->text(10);

            $model->others = isset($item['others']) ? $item['others'] : $faker->text(10);

            $model->conveyance_allowance = isset($item['conveyance_allowance']) ? $item['conveyance_allowance'] : $faker->text(10);

            $model->medical = isset($item['medical']) ? $item['medical'] : $faker->text(10);

            $model->gross = isset($item['gross']) ? $item['gross'] : $faker->text(10);

            $model->pf = isset($item['pf']) ? $item['pf'] : $faker->text(10);

            $model->esi = isset($item['esi']) ? $item['esi'] : $faker->text(10);

            $model->employer_pf = isset($item['employer_pf']) ? $item['employer_pf'] : $faker->text(10);

            $model->employer_esi = isset($item['employer_esi']) ? $item['employer_esi'] : $faker->text(10);

            $model->loyalty_bonus = isset($item['loyalty_bonus']) ? $item['loyalty_bonus'] : $faker->text(10);

            $model->meal_benefits = isset($item['meal_benefits']) ? $item['meal_benefits'] : $faker->text(10);

            $model->tds = isset($item['tds']) ? $item['tds'] : $faker->text(10);

            $model->insurance = isset($item['insurance']) ? $item['insurance'] : $faker->text(10);
            $model->pt = isset($item['pt']) ? $item['pt'] : $faker->text(10);
            $model->gratuity = isset($item['gratuity']) ? $item['gratuity'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function getTotalDeductions()
    {
        $payrollSettings = new SettingsForm();
        if ($payrollSettings->enable_meal) {
            return $this->pf + $this->esi + $this->loyalty_bonus + $this->tds + $this->insurance + $this->pt + $this->meal_benefits;
        } else {
            return $this->pf + $this->esi + $this->loyalty_bonus + $this->tds + $this->insurance + $this->pt;
        }
    }

    public function getInHand()
    {
        $payrollSettings = new SettingsForm();
        if ($payrollSettings->enable_meal) {
            return $this->in_hand;
        }
        return $this->in_hand + $this->meal_benefits;
    }

    public function isAllowed()
    {
        if (User::hasAccess(5000, 'HR') || User::hasDepartment('Finance')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id && $this->state_id != Package::STATE_INACTIVE) {
            return true;
        }
        return false;
    }

    public function calculateBasic()
    {
        $gross = $this->gross;
        if ($gross <= 22000) {
            $this->basic = $gross;
        } else {
            $basic = $gross * 51 / 100;
            if ($basic < 22000) {
                $this->basic = 22000;
            } else {
                $this->basic = round($basic);
            }
        }
    }

    public function calculateSalary($pf = false)
    {
        $this->calculateBasic();

        $diff = $this->gross - $this->basic;
        $gr = floor($this->gross * 30 / 100);
        $this->hra = ($diff > $gr) ? $gr : $diff;
        $sum = $this->basic + $this->hra;

        $difference = $this->gross - $sum;
        $g = floor($this->gross * 5 / 100);
        $this->medical = ($difference > $g) ? $g : $difference;

        $c = $sum + $this->medical;
        $balance = $this->gross - $c;

        $this->conveyance_allowance = $balance < 5000 ? $balance : 5000;

        $bal = $c + $this->conveyance_allowance;
        $this->others = floor($this->gross - $bal);

        if ($this->stipend) {

            $this->insurance = 0;
            $this->pt = 0;
            $this->employer_pf = 0;
            $this->pf = 0;
            $this->esi = 0;
            $this->employer_esi = 0;
        } else {
            $this->pt = 200;
            if ($this->basic <= 15000) {

                $this->employer_pf = floor($this->basic * 13 / 100);
                $this->pf = floor($this->basic * 12 / 100);

                $this->esi = floor($this->gross * 0.75 / 100);
                $this->employer_esi = floor($this->gross * 3.25 / 100);

                $this->insurance = 0;
                $this->pt = 0;
            }

            if ($this->basic >= 15001 && $this->basic <= 21000) {

                $this->employer_esi = floor($this->gross * 3.25 / 100);
                $this->esi = floor($this->gross * 0.75 / 100);

                $this->insurance = 0;
                $this->pt = 0;
            }
            if ($this->gross < 33333) {
                // session 2025-26 PT is changed
                $this->pt = 0;
            }

            if ($pf && $this->basic > 15000) {
                $this->employer_pf = floor(13 / 100 * 15000);
                $this->pf = floor(12 / 100 * 15000);
            }
        }

        // new formula
        $this->gratuity = floor($this->basic / 12);
        $this->calculateInHand();
    }

    public function loadDefaultValues($skipIfSet = true)
    {
        parent::loadDefaultValues($skipIfSet);
        $this->meal_benefits = 0;
        $this->insurance = self::syncInsuranceAmount();
        $this->pt = 200;
        $this->state_id = Package::STATE_INACTIVE;
        return $this;
    }

    public static function syncInsuranceAmount()
    {
        $moduleSettings = new EmployeeSettingsForm();

        $m = $moduleSettings->insurance_cost_per_card;
        if ($m == 0) {
            $m = 500; // default
            $moduleSettings->insurance_cost_per_card = $m;
            $moduleSettings->save();
        }
        return $m;
    }

    /**
     */
    public function calculateInHand()
    {
        // $this->gross = $this->basic + $this->hra + $this->others + $this->medical + $this->conveyance_allowance + $this->meal_benefits;
        $this->ctc = $this->gross + $this->employer_pf + $this->employer_esi + $this->gratuity;

        $payrollSettings = new SettingsForm();
        if ($payrollSettings->enable_meal) {
            $this->total = $this->pf + $this->esi + $this->loyalty_bonus + $this->tds + $this->insurance + $this->pt + $this->meal_benefits;
        } else {
            $this->total = $this->pf + $this->esi + $this->loyalty_bonus + $this->tds + $this->insurance + $this->pt;
        }

        $this->in_hand = $this->gross - $this->total;
    }

    public function getGrossFinal()
    {
        return $this->basic + $this->hra + $this->others + $this->medical + $this->conveyance_allowance + $this->meal_benefits;
    }

    public static function exportColumns()
    {
        return [

            'id',
            'ctc',
            'basic',
            'in_hand',
            'hra',
            'others',
            'conveyance_allowance',
            'medical',
            'gross',
            'pf',
            'esi',
            'employer_pf',
            'employer_esi',
            'loyalty_bonus',
            'meal_benefits',
            'tds',
            'insurance',
            'pt',
            'gratuity',
            'effective_from_date',
            'next_review_date',
            'lock_date',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getDesignation();
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            [
                'attribute' => 'type_id',
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'employee_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('employee_id');
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('created_by_id');
                }
            ]
        ];
    }
}
