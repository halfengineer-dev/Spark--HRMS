<?php

/**
 * This is the model class for table "tbl_project_agreement".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $is_scope
 * @property integer $is_terms
 * @property integer $is_confidential
 * @property integer $is_warranty
 * @property integer $is_liability
 * @property integer $is_parties
 * @property integer $is_mediation
 * @property integer $is_miscellaneous
 * @property integer $is_payment
 * @property integer $is_task
 * @property integer $is_deliverable
 * @property integer $project_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 
 * === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
namespace app\models;

use Yii;
use yii\helpers\ArrayHelper;

class ProjectAgreement extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getProjectOptions()
    {
        /*
         * return [
         * "TYPE1",
         * "TYPE2",
         * "TYPE3"
         * ];
         */
        return ArrayHelper::Map(Project::find()->all(), 'id', 'title');
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Archived"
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
            self::STATE_INACTIVE => "primary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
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

    public static function getCreatedByOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( CreatedBy::findActive ()->all (), 'id', 'title' );
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%project_agreement}}';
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
                    'content',
                    'project_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'content'
                ],
                'string'
            ],
            [
                [
                    'is_scope',
                    'is_terms',
                    'is_confidential',
                    'is_warranty',
                    'is_liability',
                    'is_parties',
                    'is_mediation',
                    'is_miscellaneous',
                    'is_payment',
                    'is_task',
                    'is_deliverable',
                    'project_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'updated_on'
                ],
                'safe'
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
                    'title'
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
            'content' => Yii::t('app', 'Content'),
            'is_scope' => Yii::t('app', 'Is Scope'),
            'is_terms' => Yii::t('app', 'Is Terms'),
            'is_confidential' => Yii::t('app', 'Is Confidential'),
            'is_warranty' => Yii::t('app', 'Is Warranty'),
            'is_liability' => Yii::t('app', 'Is Liability'),
            'is_parties' => Yii::t('app', 'Is Parties'),
            'is_mediation' => Yii::t('app', 'Is Mediation'),
            'is_miscellaneous' => Yii::t('app', 'Is Miscellaneous'),
            'is_payment' => Yii::t('app', 'Is Payment'),
            'is_task' => Yii::t('app', 'Is Task'),
            'is_deliverable' => Yii::t('app', 'Is Deliverable'),
            'project_id' => Yii::t('app', 'Project'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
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
        $json['content'] = $this->content;
        $json['is_scope'] = $this->is_scope;
        $json['is_terms'] = $this->is_terms;
        $json['is_confidential'] = $this->is_confidential;
        $json['is_warranty'] = $this->is_warranty;
        $json['is_liability'] = $this->is_liability;
        $json['is_parties'] = $this->is_parties;
        $json['is_mediation'] = $this->is_mediation;
        $json['is_miscellaneous'] = $this->is_miscellaneous;
        $json['is_payment'] = $this->is_payment;
        $json['is_task'] = $this->is_task;
        $json['is_deliverable'] = $this->is_deliverable;
        $json['project_id'] = $this->project_id;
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
}
