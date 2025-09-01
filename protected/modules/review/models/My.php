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

namespace app\modules\review\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_review_my".
 *
 * @property integer $id
 * @property integer $performance
 * @property integer $workload
 * @property integer $training_ability
 * @property integer $attitude
 * @property integer $communication
 * @property integer $punctuality
 * @property integer $manegerial_ability
 * @property string $others
 * @property string $training_required
 * @property string $data
 * @property string $new_skill
 * @property string $proactive_action
 * @property string $manager_review
 * @property string $suggestion
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $goal_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Goal $goal
 */
class My extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->getPerformance();
    }

    const STATE_PENDING = 0;

    const STATE_COMPLETED = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_COMPLETED => "Completed",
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
            self::STATE_PENDING => "secondary",
            self::STATE_COMPLETED => "success",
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
            self::STATE_PENDING => "Deactivate",
            self::STATE_COMPLETED => "Activate",
            self::STATE_DELETED => "Delete"
        ];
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

    public static function getPerformanceOptions()
    {
        return [
            0 => "Not Acceptable",
            3 => "Very Poor",
            4 => "Poor",
            5 => "Average",
            7 => "Good",
            10 => "Excellent"
        ];
    }

    public function getPerformance()
    {
        $list = self::getPerformanceOptions();
        if (isset($this->performance)) {
            if ($this->performance < 3) {
                return $list[0];
            } elseif ($this->performance < 4) {
                return $list[3];
            } elseif ($this->performance < 5) {
                return $list[4];
            } elseif ($this->performance < 7) {
                return $list[5];
            } elseif ($this->performance < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            return 'Not Defined';
        }
    }

    public static function getCommunicationOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getCommunication()
    {
        $list = self::getCommunicationOptions();
        if (isset($this->communication)) {
            if ($this->communication < 3) {
                return $list[0];
            } elseif ($this->communication < 5) {
                return $list[3];
            } elseif ($this->communication < 7) {
                return $list[5];
            } elseif ($this->communication < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            return 'Not Defined';
        }
    }

    public static function getManegerialAbilityOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getManegerialAbility()
    {
        $list = self::getManegerialAbilityOptions();
        if (isset($this->manegerial_ability)) {
            if ($this->manegerial_ability < 3) {
                return $list[0];
            } elseif ($this->manegerial_ability < 5) {
                return $list[3];
            } elseif ($this->manegerial_ability < 7) {
                return $list[5];
            } elseif ($this->manegerial_ability < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            return 'Not Defined';
        }
    }

    public static function getTrainingAbilityOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getTrainingAbility()
    {
        $list = self::getTrainingAbilityOptions();
        if (isset($this->training_ability)) {
            if ($this->training_ability < 3) {
                return $list[0];
            } elseif ($this->training_ability < 5) {
                return $list[3];
            } elseif ($this->training_ability < 7) {
                return $list[5];
            } elseif ($this->training_ability < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            'Not Defined';
        }
    }

    public static function getWorkLoadOptions()
    {
        return [
            0 => "Incredibly Heavy",
            3 => "Heavy",
            5 => "Not Heavy",
            7 => "Normal",
            10 => "Easy"
        ];
    }

    public function getWorkLoad()
    {
        $list = self::getWorkLoadOptions();
        if (isset($this->workload)) {
            if ($this->workload < 3) {
                return $list[0];
            } elseif ($this->workload < 5) {
                return $list[3];
            } elseif ($this->workload < 7) {
                return $list[5];
            } elseif ($this->workload < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            'Not Defined';
        }
    }

    public static function getPunctualityOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getPunctuality()
    {
        $list = self::getPunctualityOptions();
        if (isset($this->punctuality)) {
            if ($this->punctuality < 3) {
                return $list[0];
            } elseif ($this->punctuality < 5) {
                return $list[3];
            } elseif ($this->punctuality < 7) {
                return $list[5];
            } elseif ($this->punctuality < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            'Not Defined';
        }
    }

    public static function getAttitudeOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getAttitude()
    {
        $list = self::getAttitudeOptions();
        if (isset($this->attitude)) {
            if ($this->attitude < 3) {
                return $list[0];
            } elseif ($this->attitude < 5) {
                return $list[3];
            } elseif ($this->attitude < 7) {
                return $list[5];
            } elseif ($this->attitude < 10) {
                return $list[7];
            } else {
                return $list[10];
            }
        } else {
            'Not Defined';
        }
    }

    public static function getGoalOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Goal::findActive ()->all (), 'id', 'title' );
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
        return '{{%review_my}}';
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
                    'performance',
                    'workload',
                    'training_ability',
                    'attitude',
                    'communication',
                    'punctuality',
                    'manegerial_ability',
                    'state_id',
                    'type_id',
                    'goal_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'others',
                    'training_required',
                    'data',
                    'new_skill',
                    'proactive_action',
                    'manager_review',
                    'suggestion'
                ],
                'string'
            ],
            [
                [
                    'new_skill',
                    'proactive_action',
                    'manager_review',
                    'suggestion',
                    'goal_id',
                    'created_by_id',
                    'created_on'
                ],
                'required'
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
                    'goal_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Goal::class,
                'targetAttribute' => [
                    'goal_id' => 'id'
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
            'performance' => Yii::t('app', 'Performance'),
            'workload' => Yii::t('app', 'Workload'),
            'training_ability' => Yii::t('app', 'Training Ability'),
            'attitude' => Yii::t('app', 'Attitude'),
            'communication' => Yii::t('app', 'Communication'),
            'punctuality' => Yii::t('app', 'Punctuality'),
            'manegerial_ability' => Yii::t('app', 'Manegerial Ability'),
            'others' => Yii::t('app', 'Achievements'),
            'training_required' => Yii::t('app', 'Training Required'),
            'data' => Yii::t('app', 'Data'),
            'new_skill' => Yii::t('app', 'New Skill'),
            'proactive_action' => Yii::t('app', 'Proactive Action'),
            'manager_review' => Yii::t('app', 'Manager Review'),
            'suggestion' => Yii::t('app', 'Suggestion'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'goal_id' => Yii::t('app', 'Goal'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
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
    public function getGoal()
    {
        return $this->hasOne(Goal::class, [
            'id' => 'goal_id'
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
        $relations['goal_id'] = [
            'goal',
            'Goal',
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

    public function isAllowed()
    {
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return true;
        }

        return parent::isAllowed();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['performance'] = $this->performance;
        $json['workload'] = $this->workload;
        $json['training_ability'] = $this->training_ability;
        $json['attitude'] = $this->attitude;
        $json['communication'] = $this->communication;
        $json['punctuality'] = $this->punctuality;
        $json['manegerial_ability'] = $this->manegerial_ability;
        $json['others'] = $this->others;
        $json['training_required'] = $this->training_required;
        $json['data'] = $this->data;
        $json['new_skill'] = $this->new_skill;
        $json['proactive_action'] = $this->proactive_action;
        $json['manager_review'] = $this->manager_review;
        $json['suggestion'] = $this->suggestion;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['goal_id'] = $this->goal_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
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
            // goal
            $list = $this->goal;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['goal'] = $relationData;
            } else {
                $json['goal'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/review/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->performance = $faker->text(10);
            $model->workload = $faker->text(10);
            $model->training_ability = $faker->text(10);
            $model->attitude = $faker->text(10);
            $model->communication = $faker->text(10);
            $model->punctuality = $faker->text(10);
            $model->manegerial_ability = $faker->text(10);
            $model->others = $faker->text;
            $model->training_required = $faker->text;
            $model->data = $faker->text;
            $model->new_skill = $faker->text;
            $model->proactive_action = $faker->text;
            $model->manager_review = $faker->text;
            $model->suggestion = $faker->text;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->goal_id = 1;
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

            $model->performance = isset($item['performance']) ? $item['performance'] : $faker->text(10);

            $model->workload = isset($item['workload']) ? $item['workload'] : $faker->text(10);

            $model->training_ability = isset($item['training_ability']) ? $item['training_ability'] : $faker->text(10);

            $model->attitude = isset($item['attitude']) ? $item['attitude'] : $faker->text(10);

            $model->communication = isset($item['communication']) ? $item['communication'] : $faker->text(10);

            $model->punctuality = isset($item['punctuality']) ? $item['punctuality'] : $faker->text(10);

            $model->manegerial_ability = isset($item['manegerial_ability']) ? $item['manegerial_ability'] : $faker->text(10);

            $model->others = isset($item['others']) ? $item['others'] : $faker->text;

            $model->training_required = isset($item['training_required']) ? $item['training_required'] : $faker->text;

            $model->data = isset($item['data']) ? $item['data'] : $faker->text;

            $model->new_skill = isset($item['new_skill']) ? $item['new_skill'] : $faker->text;

            $model->proactive_action = isset($item['proactive_action']) ? $item['proactive_action'] : $faker->text;

            $model->manager_review = isset($item['manager_review']) ? $item['manager_review'] : $faker->text;

            $model->suggestion = isset($item['suggestion']) ? $item['suggestion'] : $faker->text;
            $model->state_id = self::STATE_PENDING;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->goal_id = isset($item['goal_id']) ? $item['goal_id'] : 1;
            $model->save();
        }
    }

    public function getOverallRate()
    {
        $performance = $this->performance;
        $attitude = $this->attitude;
        $communication = $this->communication;
        $punctuality = $this->punctuality;
        $training_ability = $this->training_ability;
        $workload = $this->workload;
        $overall = intval(($training_ability + $workload + $performance + $attitude + $communication + $punctuality) / 6);
        return $overall;
    }
}
