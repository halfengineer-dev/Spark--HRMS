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

use app\models\Feed;
use app\models\User;
use Yii;
use yii\helpers\Html;

/**
 * This is the model class for table "tbl_employee_warning".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $employee_id
 * @property string $end_date
 * @property integer $type_id
 * @property integer $state_id
 * @property string $remark
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Warning extends \app\components\TActiveRecord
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
        return self::listData(Template::findActive()->all());
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_ACTIVE = 0;

    const STATE_DELAYED = 1;

    const STATE_COMPLETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_ACTIVE => "Active",
            self::STATE_DELAYED => "Delayed",
            self::STATE_COMPLETED => "Completed"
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
                    self::STATE_ACTIVE => "success",
            self::STATE_DELAYED => "danger",
            self::STATE_COMPLETED => "success"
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

    public static function getStateWorkflow()
    {
        return [
            self::STATE_ACTIVE => [
                self::STATE_COMPLETED,
                self::STATE_DELAYED
            ],
            self::STATE_COMPLETED => [
                self::STATE_ACTIVE,
                self::STATE_DELAYED
            ],
            self::STATE_DELAYED => [
                self::STATE_COMPLETED,
                self::STATE_ACTIVE
            ]
        ];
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
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_warning}}';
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
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'end_date'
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
            'end_date' => Yii::t('app', 'End Date'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'remark' => Yii::t('app', 'Remark'),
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

    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::class
        ]);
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

        return true;
    }

    public function updateContent($template = null)
    {
        if ($template == null) {
            $template = Template::find()->where([
                'id' => $this->type_id
            ])->one();
        }
        $this->content = preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
        return $this->content;
    }

    public function updateTemplateContent($t)
    {
        $template = Template::find()->where([
            'id' => $t
        ])->one();

        return preg_replace_callback('/{(\w+)}/', function ($matches) {
            return $this->{$matches[1]};
        }, $template->content);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['content'] = $this->content;
        $json['employee_id'] = $this->employee_id;
        $json['end_date'] = $this->end_date;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['remark'] = $this->remark;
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
                $json['CreatedBy'] = $list;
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
                $json['Employee'] = $list;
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
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->content = $faker->text;
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
            $model->end_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->type_id = $types[rand(0, count($types) - 1)];
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->remark = $faker->text;
            $model->created_by_id = User::getCurrentUser();
            $model->save();
        }
    }

    public static function getKeys()
    {
        return [
            'full_name' => 'User Full Name',
            'Date' => 'Today\'s date',
            'department' => 'User Department',
            'designation' => 'User Designation',
            'completion_date' => 'Notice Completion date'
        ];
    }

    public function getfull_name()
    {
        $user = $this->employee;
        return Html::encode($user->full_name);
    }

    public function getCompletion_date()
    {
        return Html::encode($this->end_date);
    }

    public function getDate()
    {
        return date('j<\s\up>S</\s\up>  F Y');
    }

    public function getdepartment()
    {
        $user = User::findOne([
            'id' => $this->employee_id,
            'state_id' => User::STATE_ACTIVE
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null && $user->department != null) {
                return Html::encode($user->department);
            }
        }
        return $user->profile->department;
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

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->remark = isset($item['remark']) ? $item['remark'] : $faker->text;

            $model->created_by_id = isset($item['created_by_id']) ? $item['created_by_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return parent::isAllowed();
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
}
