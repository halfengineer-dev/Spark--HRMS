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
 * This is the model class for table "tbl_poll_response".
 *
 * @property integer $id
 * @property integer $answer
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $question_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Post $question
 */
class Response extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->answer;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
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
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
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

    public static function getQuestionOptions($question_id)
    {
        $question = Post::findOne($question_id);

        $responseArray = [];
        if (! empty($question)) {
            ! empty($question->option_1) ? $responseArray[1] = $question->option_1 : "";
            ! empty($question->option_2) ? $responseArray[2] = $question->option_2 : "";
            ! empty($question->option_3) ? $responseArray[3] = $question->option_3 : "";
            ! empty($question->option_4) ? $responseArray[4] = $question->option_4 : "";
            ! empty($question->option_5) ? $responseArray[5] = $question->option_5 : "";
        }
        return $responseArray;
    }

    public function getQuestionResponse($question_id, $answer_id)
    {
        $list = self::getQuestionOptions($question_id);
        return isset($list[$answer_id]) ? $list[$answer_id] : 'Not Defined';
    }

    public static function total($question_id)
    {
        return Response::find()->where([
            'question_id' => $question_id
        ])->count();
    }

    public static function calculate($question_id, $answer_id)
    {
        return Response::find()->where([
            'question_id' => $question_id,
            'answer' => $answer_id
        ])->count();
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
        return '{{%poll_response}}';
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
                    'answer',
                    'created_on',
                    'question_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'answer',
                    'state_id',
                    'type_id',
                    'question_id',
                    'created_by_id'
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
                    'question_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Post::class,
                'targetAttribute' => [
                    'question_id' => 'id'
                ]
            ],
            [
                [
                    'question_id'
                ],
                'unique',
                'targetAttribute' => [
                    'question_id',
                    'created_by_id'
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
            'answer' => Yii::t('app', 'Answer'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'question_id' => Yii::t('app', 'Question'),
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
    public function getQuestion()
    {
        return $this->hasOne(Post::class, [
            'id' => 'question_id'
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
        $relations['question_id'] = [
            'question',
            'Post',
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
        $json['answer'] = $this->answer;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['question_id'] = $this->question_id;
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
            // question
            $list = $this->question;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['question'] = $relationData;
            } else {
                $json['Question'] = $list;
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
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->answer = $faker->randomDigit(2);
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = 0;
            $model->question_id = 1;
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

            $model->answer = isset($item['answer']) ? $item['answer'] : $faker->randomDigit(2);
            $model->state_id = self::STATE_ACTIVE;
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->question_id = isset($item['question_id']) ? $item['question_id'] : $faker->text(10);
            $model->save();
        }
    }
}
