<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\overtime\models;

use app\models\User;
use app\modules\attendance\models\Record as AttendanceRecord;
use Yii;
use yii\web\HttpException;

/**
 * This is the model class for table "tbl_overtime_record".
 *
 * @property integer $id
 * @property string $title
 * @property string $date
 * @property string $description
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Employee[] $employees
 */
class Record extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    const STATE_NEW = 0;

    const STATE_ACTIVE = 1;

    const STATE_COMPLETED = 2;

    const STATE_CANCELLED = 3;

    const STATE_DELETED = 4;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_COMPLETED => "Completed",
            self::STATE_CANCELLED => "Cancelled",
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
            self::STATE_NEW => "secondary",
            self::STATE_ACTIVE => "primary",
            self::STATE_COMPLETED => "success",
            self::STATE_CANCELLED => "info",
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

    public static function getActionOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_COMPLETED => "Completed",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public static function getTypeOptions()
    {
        return [
            "Weekend",
            "Holiday"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function day()
    {
        return date('l', strtotime($this->date));
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->title)) {
                $this->title = 'Overtime:' . $this->date . ':' . $this->day();
            }
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%overtime_record}}';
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
                    // 'title',
                    'date',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'date'
                ],
                'unique'
            ],
            [
                [
                    'description'
                ],
                'string',
                'max' => 32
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
                    'title',
                    'description'
                ],
                'trim'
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
            'title' => Yii::t('app', 'Title'),
            'date' => Yii::t('app', 'Date'),
            'description' => Yii::t('app', 'Description'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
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
    public function getEmployees()
    {
        return $this->hasMany(Employee::class, [
            'record_id' => 'id'
        ]);
    }

    public function getRequestedEmployees()
    {
        return $this->hasMany(Employee::class, [
            'record_id' => 'id'
        ])->andHaving([
            'type_id' => Employee::TYPE_REQUESTED
        ]);
    }

    public function getAddedEmployees()
    {
        return $this->hasMany(Employee::class, [
            'record_id' => 'id'
        ])->andHaving([
            'type_id' => Employee::TYPE_ADDED
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Employees'] = [
            'employees',
            'Employee',
            'id',
            'record_id'
        ];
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        Employee::deleteRelatedAll([
            'record_id' => $this->id
        ]);

        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (\Yii::$app instanceof yii\console\Application || defined('MIGRATION_IN_PROGRESS')) {
            return true;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_NEW:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_ACTIVE:
                    if ($this->employees == null) {
                        $this->addError('title', 'Employees Required');
                        return false;
                    }
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_COMPLETED:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_CANCELLED:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_DELETED:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['date'] = $this->date;
        $json['description'] = $this->description;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // employees
            $list = $this->employees;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['employees'] = $relationData;
            } else {
                $json['employees'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/overtime/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->date = \date('Y-m-d H:i:s');
            $model->description = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0) {
            return;
        }

        $faker = \Faker\Factory::create();
        foreach ($data as $item) {
            $model = new self();
            $model->loadDefaultValues();

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->date = isset($item['date']) ? $item['date'] : \date('Y-m-d H:i:s');

            $model->description = isset($item['description']) ? $item['description'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return User::isUser();
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->state_id == self::STATE_COMPLETED) {
            $this->updateAttendanceTiming();
        }
        if ($this->state_id == self::STATE_ACTIVE) {
            $this->sendInvitationMailToEmployees();
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_ACTIVE,
                self::STATE_CANCELLED
            ],
            self::STATE_ACTIVE => [
                self::STATE_COMPLETED,
                self::STATE_CANCELLED
            ],
            self::STATE_COMPLETED => [
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_CANCELLED => [
                self::STATE_NEW,
                self::STATE_ACTIVE
            ],
            self::STATE_DELETED => [
                self::STATE_CANCELLED
            ]
        ];
    }

    public function sendInvitationMailToEmployees()
    {
        foreach ($this->getEmployees()->each() as $employee) {
            if ($employee->type_id == Employee::TYPE_ADDED) {
                $employee->sendInvitationMailtoEmployee();
            }
            if ($employee->state_id == Employee::STATE_CONFIRMED && $employee->type_id == Employee::TYPE_REQUESTED) {
                $msg = 'Your request for extra-working day for ' . $employee->record . ' has been approved.';
                $employee->sendInvitationMailtoEmployee($msg, false);
            }
        }
    }

    public function canAddRequest()
    {
        if (! $this->isActive()) {
            return false;
        }
        $employee = $this->getEmployees()
            ->andWhere([
            'user_id' => \Yii::$app->user->identity->id
        ])
            ->one();
        if ($employee) {
            return false;
        }
        return true;
    }

    public function updateAttendanceTiming()
    {
        foreach ($this->getEmployees()->each() as $employee) {
            $attendance_record = AttendanceRecord::find()->where([
                'DATE(day)' => $this->date
            ])
                ->andWhere([
                'user_id' => $employee->user_id
            ])
                ->one();
            if ($attendance_record) {
                $in_time = $attendance_record->getInTimeOptions();
                $out_time = $attendance_record->getOutTimeOptions();
                $employee->in_time = $in_time;
                $employee->out_time = $out_time;
                $employee->save();
            } else {
                continue;
            }
        }
    }

    public static function addNew($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $model = self::find()->where([
            'date' => $date
        ]);
        if ($model) {
            return null;
        }
        if (date('l', strtotime($date)) != 'Saturday') {
            return null;
        }
        $model = new self();
        $model->loadDefaultValues();

        $model->date = $date;

        $model->description = 'Working Time';
        $model->state_id = self::STATE_ACTIVE;

        $model->type_id = 0;
        $model->save();
    }
}
