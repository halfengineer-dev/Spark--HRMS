<?php

/**
 * This is the model class for table "tbl_project_milestone".
 *
 * @property integer $id
 * @property string $title
 * @property integer $currency_id
 * @property integer $amount
 * @property string $description
 * @property integer $state_id
 * @property integer $type_id
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $actual_start_date
 * @property string $actual_end_date
 * @property string $avg_rate
 * @property string $total_time
 * @property integer $project_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 
 * === Related data ===
 * @property User $createdBy
 * @property Currency $currency
 * @property Project $project
 */
namespace app\models;

use Yii;
use yii\helpers\ArrayHelper;

class ProjectMilestone extends \app\components\TActiveRecord
{

    const STATE_NSY = 0;

    const STATE_COMPLETED = 1;

    const STATE_INCOMPLETE = 2;

    const STATE_ONGOING = 3;

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCurrencyOptions()
    {
        return ArrayHelper::Map(Currency::findActive()->all(), 'id', 'name');
    }
    
    public function getStateName($state_id)
    {
        $list = self::getStateOptions();
        return isset($list[$state_id]) ? $list[$state_id] : 'Not Defined';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_NSY => "Not Started Yet",
            self::STATE_COMPLETED => "Completed",
            self::STATE_INCOMPLETE => "In Completed",
            self::STATE_ONGOING => "On Going"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_NSY => "primary",
            self::STATE_COMPLETED => "success",
            self::STATE_INCOMPLETE => "danger",
            self::STATE_ONGOING => "success"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Type::findActive ()->all (), 'id', 'title' );
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::find()->all(), 'id', 'title');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->planned_start_date))
                $this->planned_start_date = date('Y-m-d');
            if (! isset($this->planned_end_date))
                $this->planned_end_date = date('Y-m-d');
            if (! isset($this->actual_start_date))
                $this->actual_start_date = date('Y-m-d');
            if (! isset($this->actual_end_date))
                $this->actual_end_date = date('Y-m-d');
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->updated_on))
                $this->updated_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%project_milestone}}';
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['add'] = [
            'planned_start_date',
            'planned_end_date',
            'title',
            'currency_id',
            'project_id',
            'created_on',
            'amount',
            'description'
        ];
        return $scenarios;
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'title',
                    'currency_id',
                    'project_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'currency_id',
                    'amount',
                    'state_id',
                    'type_id',
                    'project_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            
            [
                'planned_start_date',
                'compare',
                'compareValue' => date("Y-m-d"),
                'operator' => '>=',
                'on' => 'add'
            ],
            
            [
                'planned_end_date',
                'compare',
                'compareValue' => 'planned_start_date',
                'operator' => '<=',
                'on' => 'add'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'avg_rate',
                    'total_time'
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'currency_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Currency::className(),
                'targetAttribute' => [
                    'currency_id' => 'id'
                ]
            ],
            [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::className(),
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'avg_rate',
                    'total_time'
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
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
            'currency_id' => Yii::t('app', 'Currency'),
            'amount' => Yii::t('app', 'Amount'),
            'description' => Yii::t('app', 'Description'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'avg_rate' => Yii::t('app', 'Avg Rate'),
            'total_time' => Yii::t('app', 'Total Time'),
            'project_id' => Yii::t('app', 'Project'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(Currency::className(), [
            'id' => 'currency_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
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
        $relations['currency_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['currency_id'] = $this->currency_id;
        $json['amount'] = $this->amount;
        $json['description'] = $this->description;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['planned_start_date'] = $this->planned_start_date;
        $json['planned_end_date'] = $this->planned_end_date;
        $json['avg_rate'] = $this->avg_rate;
        $json['total_time'] = $this->total_time;
        $json['project_id'] = $this->project_id;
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
            // currency
            $list = $this->currency;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currency'] = $relationData;
            } else {
                $json['Currency'] = $list;
            }
            // project
            $list = $this->project;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['Project'] = $list;
            }
        }
        return $json;
    }

    public function beforeSave($insert)
    {
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NSY:
                    if (! $this->isAllowed())
                        return false;
                    break;
                case self::STATE_COMPLETED:
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    if (! $this->isAllowed())
                        return false;
                    break;
                case self::STATE_ONGOING:
                    $this->actual_start_date = date('Y-m-d H:i:s');
                    break;
            }
        }
        if ($this->isNewRecord) {
            $this->state_id = self::STATE_NSY;
        }
        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            $sub = $this->getSubject();
            $content = $this->getContent($old_state);
            switch ($this->state_id) {
                case self::STATE_NSY:
                    $sub = 'New Milestone : ' . $this->id . $this->title;
                    $content = 'A New Milestone[' . $this->id . ']' . $this->title . ' has been created ';
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_COMPLETED:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_INCOMPLETE:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_ONGOING:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getSubject()
    {
        $subject = 'Milestone: [' . $this->id . ']' . $this->title . $this->getState();
        return $subject;
    }

    public function getContent($old_state)
    {
        $msg = 'Milestone: [' . $this->id . ']' . $this->title . ' State Changed : from ' . $this->getStateName($old_state) . ' to ' . $this->getStateName($this->state_id);
        return $msg;
    }
}
