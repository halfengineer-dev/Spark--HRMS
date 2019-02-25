<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_pms_dev_platform".
 *
 * @property integer $id
 * @property integer $type_id
 * @property integer $project_id
 * @property integer $orientaion_type_id
 * @property integer $screen_type_id
 * @property integer $web_type_id
 * @property string $repo_url
 * @property integer $state_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
namespace app\modules\pms\models;

use Yii;
use app\models\Feed;
use app\models\User;
use app\models\Project;
use yii\helpers\ArrayHelper;

class DevPlatform extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->type_id;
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

    public static function getOrientaionTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getOrientaionType()
    {
        $list = self::getOrientaionTypeOptions();
        return isset($list[$this->orientaion_type_id]) ? $list[$this->orientaion_type_id] : 'Not Defined';
    }

    public static function getScreenTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getScreenType()
    {
        $list = self::getScreenTypeOptions();
        return isset($list[$this->screen_type_id]) ? $list[$this->screen_type_id] : 'Not Defined';
    }

    public static function getWebTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getWebType()
    {
        $list = self::getWebTypeOptions();
        return isset($list[$this->web_type_id]) ? $list[$this->web_type_id] : 'Not Defined';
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
        return '{{%pms_dev_platform}}';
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
                    'type_id',
                    'project_id',
                    'orientaion_type_id',
                    'screen_type_id',
                    'web_type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'project_id',
                    'repo_url',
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
                    'repo_url'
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
                    'repo_url'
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
                    'orientaion_type_id'
                ],
                'in',
                'range' => array_keys(self::getOrientaionTypeOptions())
            ],
            [
                [
                    'screen_type_id'
                ],
                'in',
                'range' => array_keys(self::getScreenTypeOptions())
            ],
            [
                [
                    'web_type_id'
                ],
                'in',
                'range' => array_keys(self::getWebTypeOptions())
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
            'type_id' => Yii::t('app', 'Type'),
            'project_id' => Yii::t('app', 'Project'),
            'orientaion_type_id' => Yii::t('app', 'Orientaion Type'),
            'screen_type_id' => Yii::t('app', 'Screen Type'),
            'web_type_id' => Yii::t('app', 'Web Type'),
            'repo_url' => Yii::t('app', 'Repo Url'),
            'state_id' => Yii::t('app', 'State'),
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
        return parent::beforeDelete();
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
        $json['type_id'] = $this->type_id;
        $json['project_id'] = $this->project_id;
        $json['orientaion_type_id'] = $this->orientaion_type_id;
        $json['screen_type_id'] = $this->screen_type_id;
        $json['web_type_id'] = $this->web_type_id;
        $json['repo_url'] = $this->repo_url;
        $json['state_id'] = $this->state_id;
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
            
            $model->type_id = 0;
            $model->project_id = 1;
            $model->orientaion_type_id = 0;
            $model->screen_type_id = 0;
            $model->web_type_id = 0;
            $model->repo_url = \Helper::faker()->text(10);
            $model->state_id = 0;
            $model->save();
        }
    }
}
