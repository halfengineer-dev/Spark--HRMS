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

namespace app\modules\poll\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_poll_post".
 *
 * @property integer $id
 * @property string $question
 * @property string $option_1
 * @property string $option_2
 * @property string $option_3
 * @property string $option_4
 * @property string $option_5
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Type $type
 * @property Response[] $responses
 */
class Post extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->question;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_COMPLETED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_COMPLETED => "success",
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
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED,
                self::STATE_COMPLETED
            ],
            self::STATE_COMPLETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_COMPLETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED,
                self::STATE_COMPLETED
            ],

        ];
    }

    public static function getTypeOptions()
    {
        return self::listData(Type::findActive()->all());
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
        return '{{%poll_post}}';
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
                    'question',
                    'option_1',
                    'option_2',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    // 'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'type_id',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'question',
                    'option_1',
                    'option_2',
                    'option_3',
                    'option_4',
                    'option_5'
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'question',
                    'option_1',
                    'option_2',
                    'option_3',
                    'option_4',
                    'option_5'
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
            'question' => Yii::t('app', 'Question'),
            'option_1' => Yii::t('app', 'Option 1'),
            'option_2' => Yii::t('app', 'Option 2'),
            'option_3' => Yii::t('app', 'Option 3'),
            'option_4' => Yii::t('app', 'Option 4'),
            'option_5' => Yii::t('app', 'Option 5'),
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
    public function getType()
    {
        return $this->hasOne(Type::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResponses()
    {
        return $this->hasMany(Response::class, [
            'question_id' => 'id'
        ]);
    }

    public function getUsers()
    {
        return $this->hasMany(PollUser::class, [
            'poll_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Responses'] = [
            'responses',
            'Response',
            'id',
            'question_id'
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
        $relations['type_id'] = [
            'type',
            'Type',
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
        Response::deleteRelatedAll([
            'question_id' => $this->id
        ]);

        PollUser::deleteRelatedAll([
            'poll_id' => $this->id
        ]);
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
        $json['question'] = $this->question;
        $json['option_1'] = $this->option_1;
        $json['option_2'] = $this->option_2;
        $json['option_3'] = $this->option_3;
        $json['option_4'] = $this->option_4;
        $json['option_5'] = $this->option_5;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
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
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['Type'] = $list;
            }
            // responses
            $list = $this->responses;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['responses'] = $relationData;
            } else {
                $json['Responses'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/poll/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $types = array_keys(self::getTypeOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->question = $faker->text(10);
            $model->option_1 = $faker->text(10);
            $model->option_2 = $faker->text(10);
            $model->option_3 = $faker->text(10);
            $model->option_4 = $faker->text(10);
            $model->option_5 = $faker->text(10);

            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = $types[rand(0, count($types) - 1)];
            $model->created_by_id = User::getCurrentUser();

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

            $model->question = isset($item['question']) ? $item['question'] : $faker->text(10);
            $model->option_1 = isset($item['option_1']) ? $item['option_1'] : $faker->text(10);
            $model->option_2 = isset($item['option_2']) ? $item['option_2'] : $faker->text(10);
            $model->option_3 = isset($item['option_3']) ? $item['option_3'] : $faker->text(10);
            $model->option_4 = isset($item['option_4']) ? $item['option_4'] : $faker->text(10);
            $model->option_5 = isset($item['option_5']) ? $item['option_5'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 1;

            $model->save();
        }
    }

    public function closed()
    {
        if ($this->state_id == self::STATE_DELETED) {
            return true;
        } else {
            return false;
        }
    }

    public function getResponse()
    {
        return $this->hasMany(Response::class, [
            'question_id' => 'id'
        ]);
    }

    public function isAllowed()
    {
        return true;
    }
}
