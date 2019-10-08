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
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use app\modules\favorite\models\Item;
use app\modules\pms\models\search\Agreement as AgreementSearch;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_pms_agreement".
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
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $project_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
class Agreement extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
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

    public static function getProjectOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public static function getClientOptions()
    {
        return ArrayHelper::Map(Client::findActive()->all(), 'id', 'name');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
        return '{{%pms_agreement}}';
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
                    'created_by_id',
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
                    'state_id',
                    'type_id',
                    'project_id',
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
                    'title',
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
                    'is_deliverable'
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
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'project_id' => Yii::t('app', 'Project'),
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
        $relations['project_id'] = [
            'project',
            'Project',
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
        // TODO : start here

        return true;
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
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['project_id'] = $this->project_id;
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

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/pms/' . $this->getControllerID() . '/' . $action
        ];
        if ($id != null)
            $params['id'] = $id;
        else
            $params['id'] = $this->id;
        // add the title parameter to the URL
        if ($this->hasAttribute('title'))
            $params['title'] = $this->title;
        else
            $params['title'] = (string) $this;
        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = \Helper::faker()->text(10);
            $model->content = \Helper::faker()->text;
            $model->is_scope = \Helper::faker()->boolean;
            $model->is_terms = \Helper::faker()->boolean;
            $model->is_confidential = \Helper::faker()->boolean;
            $model->is_warranty = \Helper::faker()->boolean;
            $model->is_liability = \Helper::faker()->boolean;
            $model->is_parties = \Helper::faker()->boolean;
            $model->is_mediation = \Helper::faker()->boolean;
            $model->is_miscellaneous = \Helper::faker()->boolean;
            $model->is_payment = \Helper::faker()->boolean;
            $model->is_task = \Helper::faker()->boolean;
            $model->is_deliverable = \Helper::faker()->boolean;
            $model->state_id = 0;
            $model->type_id = 0;
            $model->project_id = 1;
            $model->save();
        }
    }

    public static function favoriteAgreement()
    {
        $model = new Agreement();
        $searchModel = new AgreementSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $subQuery = Item::find()->select('model_id')->where([
            'created_by_id' => \Yii::$app->user->id,
            'state_id' => Item::STATE_ACTIVE,
            'model_type' => get_class($model)
        ]);

        $dataProvider->query->andWhere([
            'in',
            'id',
            $subQuery
        ]);

        return $dataProvider;
    }
}
