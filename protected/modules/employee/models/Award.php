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
use Yii;

/**
 * This is the model class for table "tbl_employee_award".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $employee_id
 * @property string $amount
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $period_id
 * @property string $remark
 * @property string $event_id
 * @property string $created_on
 * @property string $paid_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 * @property AwardType $type
 */
class Award extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title . ":" . $this->employee;
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(AwardType::findActive()->all());
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_APPROVED = 3;

    const PERIOD_QUARTERLY = 0;

    const PERIOD_YEARLY = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Draft",
            self::STATE_APPROVED => "Approved",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_APPROVED => "warning",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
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
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_APPROVED,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED,
                self::STATE_APPROVED
            ],
            self::STATE_APPROVED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_APPROVED
            ],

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
    public static function getPeriodOptions()
    {
        return [
            self::PERIOD_QUARTERLY => "Quarterly",
            self::PERIOD_YEARLY => "Yearly"
        ];
    }

    public function getPeriod()
    {
        $list = self::getPeriodOptions();
        return isset($list[$this->period_id]) ? $list[$this->period_id] : 'Not Defined';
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
        } else {
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_award}}';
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
                    'content',
                    'employee_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'content',
                    'remark'
                ],
                'string'
            ],
            [
                [
                    'employee_id',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'period_id',
                    'event_id',
                    'amount'
                ],
                'integer'
            ],
            [
                'type_id',
                'unique',
                'targetAttribute' => [
                    'type_id',
                    'employee_id',
                    'event_id'
                ],
                'message' => 'This award type already been taken for selected employee and event'
            ],
            [
                [
                    'created_on',
                    'paid_on'
                ],
                'safe'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 256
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => AwardType::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title'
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
            ],
            [
                [
                    'period_id'
                ],
                'in',
                'range' => array_keys(self::getPeriodOptions())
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
            'content' => Yii::t('app', 'Content'),
            'employee_id' => Yii::t('app', 'Employee'),
            'amount' => Yii::t('app', 'Amount'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'event_id' => Yii::t('app', 'Event'),
            'period_id' => Yii::t('app', 'Period'),
            'remark' => Yii::t('app', 'Remark'),
            'created_on' => Yii::t('app', 'Created On'),
            'paid_on' => Yii::t('app', 'Paid On'),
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(AwardType::class, [
            'id' => 'type_id'
        ]);
    }

    public static function getEventOptions()
    {
        return self::listData(AwardEvent::findActive()->all());
    }

    public function getEvent()
    {
        return $this->hasOne(AwardEvent::class, [
            'id' => 'event_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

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
        $relations['event_id'] = [
            'event',
            'AwardEvent',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'AwardType',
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
        if (! User::hasAccess(1000, 'HR') && ! User::hasAccess(1000, 'Finance')) {
            return false;
        }
        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['content'] = $this->content;
        $json['employee_id'] = $this->employee_id;
        $json['amount'] = $this->amount;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['event_id'] = $this->event_id;
        $json['period_id'] = $this->period_id;
        $json['remark'] = $this->remark;
        $json['created_on'] = $this->created_on;
        $json['paid_on'] = $this->paid_on;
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
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['type'] = $list;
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
        $types = array_keys(self::getTypeOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->content = $faker->text;
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
            $model->type_id = $types[rand(0, count($types) - 1)];
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->remark = $faker->text;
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

            $model->content = isset($item['content']) ? $item['content'] : $faker->text;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->remark = isset($item['remark']) ? $item['remark'] : $faker->text;
            $model->save();
        }
    }

    public function isActive()
    {
        return in_array($this->state_id, [
            self::STATE_APPROVED,
            self::STATE_ACTIVE
        ]);
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id && $this->state_id == Award::STATE_ACTIVE) {
            return true;
        }
        return false;
    }

    public function getSimilar()
    {
        $query = self::find()->where([
            'type_id' => $this->type_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    public function getCertificateMsg()
    {
        $type = AwardType::findOne($this->type_id);

        switch ($type->title) {
            case 'Best Team of the Year':
                $msg['title'] = 'Award of Best Team';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Rising Star Award':
                $msg['title'] = 'Rising Star';
                $msg['msg'] = 'in recognition of the excellent performance demonstrated for the period of';
                break;
            case 'Innovation Award':
                $msg['title'] = 'Innovation Award';
                $msg['msg'] = 'in recognition of outstanding contribution in developing new process or technology for the period of';
                break;
            case 'Leadership Award':
                $msg['title'] = 'Leadership Award';
                $msg['msg'] = 'in recognition of exemplary leadership and direction for the period of';
                break;
            case 'Award of Excellence':
                $msg['title'] = 'Award of Excellence';
                $msg['msg'] = 'in recognition of excellent performance demonstrated for the period of';
                break;
            case 'Key Contributor Award':
                $msg['title'] = 'Key Contribution Award';
                $msg['msg'] = 'in recognition of your  in the success of product for the period of';
                break;
            case 'Best Coder':
                $msg['title'] = 'Best Coder';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Training Award':
                $msg['title'] = 'Training Award';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Best Performance Award ( Every 3 Months)':
                $msg['title'] = 'Best Performance Award';
                $msg['msg'] = 'in recognition of the excellent performance demonstrated for the period of';
                break;

            default:
                $msg['title'] = 'Certificate of Appreciation';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
        }
        return $msg;
    }
}
