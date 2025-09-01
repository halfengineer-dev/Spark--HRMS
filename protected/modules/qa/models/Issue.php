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
namespace app\modules\qa\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_qa_issue".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $frequency
 * @property string $url
 * @property integer $steps_to_reproduce
 * @property integer $test_request_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property Request $testRequest
 * @property User $createdBy
 */
class Issue extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_ALWAYS = 0;

    const STATE_SOMETIMES = 1;

    const STATE_RARE = 2;

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_DISCARD = 3;

    const STATE_ACCEPTED = 4;

    const STATE_DEFERRED = 5;

    public static function getStateOptions()
    {
        return [
            self::STATE_ACTIVE => "New",
            self::STATE_DISCARD => "Invalid",
            self::STATE_ACCEPTED => "Will Be Fixed",
            self::STATE_DEFERRED => "Deferred"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getFrequencyOptions()
    {
        return [
            self::STATE_ALWAYS => "Always",
            self::STATE_SOMETIMES => "Sometimes",
            self::STATE_RARE => "Rare"
        ];
    }

    public function getFrequency()
    {
        $list = self::getFrequencyOptions();
        return isset($list[$this->frequency]) ? $list[$this->frequency] : 'Not Defined';
    }
   
    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_ACTIVE => "secondary",
            self::STATE_DISCARD => "danger",
            self::STATE_ACCEPTED => "success",
            self::STATE_DEFERRED => "warning"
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
            self::STATE_ACTIVE => [
                self::STATE_DISCARD,
                self::STATE_DEFERRED,
                self::STATE_ACCEPTED
            ],
            self::STATE_ACCEPTED => [
                self::STATE_DEFERRED
            ],
            self::STATE_DEFERRED => [
                self::STATE_ACCEPTED
            ],
            self::STATE_DISCARD => [
                self::STATE_ACCEPTED,
                self::STATE_DEFERRED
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

    const PRIORITY_MEDIUM = 0;

    const PRIORITY_LOW = 1;

    const PRIORITY_HIGH = 2;

    const PRIORITY_CRITICAL = 3;

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_HIGH => "High",
            self::PRIORITY_CRITICAL => "Critical"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getTestRequestOptions()
    {
        return self::listData(Request::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%qa_issue}}';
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
                    'state_id',
                    'test_request_id'
                ],
                'required'
            ],
            [
                [
                    'description',
                    'steps_to_reproduce'
                ],
                'string'
            ],
            [
                [
                    'url'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'frequency',
                    'test_request_id',
                    'created_by_id',
                    'priority_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on'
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
                    'test_request_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Request::class,
                'targetAttribute' => [
                    'test_request_id' => 'id'
                ]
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
                    'url'
                ],
                'trim'
            ],
            [
                [
                    'frequency'
                ],
                'in',
                'range' => array_keys(self::getFrequencyOptions())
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
            'description' => Yii::t('app', 'Description'),
            'priority_id' => Yii::t('app', 'Priority'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'steps_to_reproduce' => Yii::t('app', 'Steps To Reproduce'),
            'url' => Yii::t('app', 'Url'),
            'frequency' => Yii::t('app', 'Frequency'),
            'test_request_id' => Yii::t('app', 'Test Request'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTestRequest()
    {
        return $this->hasOne(Request::class, [
            'id' => 'test_request_id'
        ]);
    }

    public static function getPendingIssues()
    {
        $query = Issue::find()->where([
            'in',
            'state_id',
            [
                Issue::STATE_ACTIVE
            ]
        ]);
        return $query;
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
        $relations['test_request_id'] = [
            'testRequest',
            'Request',
            'id'
        ];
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
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['progress_id'] = $this->progress_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['frequency'] = $this->frequency;
        $json['url'] = $this->url;
        $json['steps_to_reproduce'] = $this->steps_to_reproduce;
        $json['test_request_id'] = $this->test_request_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // testRequest
            $list = $this->testRequest;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['testRequest'] = $relationData;
            } else {
                $json['testRequest'] = $list;
            }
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/qa/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->priority_id = 1;
            $model->type_id = 0;
            $model->frequency = 0;
            $model->url = $faker->text(10);
            $model->steps_to_reproduce = $faker->text;
            $model->state_id = $states[rand(0, count($states))];
            $model->test_request_id = 1;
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->state_id = self::STATE_SOMETIMES;
            $model->steps_to_reproduce = isset($item['steps_to_reproduce']) ? $item['steps_to_reproduce'] : $faker->text;

            $model->url = isset($item['url']) ? $item['url'] : $faker->text(10);

            $model->test_request_id = isset($item['test_request_id']) ? $item['test_request_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment("QA"))
            return true;

        if (User::hasRankGreaterThan(100))
            return true;

        return parent::isAllowed();
    }
}
