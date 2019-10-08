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

use app\models\User;
use app\modules\skill\models\Skill;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_pms_skill_project".
 *
 * @property integer $id
 * @property integer $project_id
 * @property integer $skill_id
 * @property integer $skill_level
 * @property string $created_on === Related data ===
 * @property Project $project
 * @property Skill $skill
 */
class SkillProject extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->project_id;
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::find()->all(), 'id', 'title');
    }

    public static function getSkillOptions($id)
    {
        $selected_skill = SkillProject::find()->select('skill_id')
            ->where([
            'project_id' => $id
        ])
            ->column();

        return ArrayHelper::Map(\app\modules\skill\models\Skill::findActive()->where([
            'not in',
            'id',
            $selected_skill
        ])->all(), 'id', 'title');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
        return '{{%pms_skill_project}}';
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
                    'project_id',
                    'skill_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'skill_level'
                ],
                'integer'
            ],
            [
                [
                    'skill_id',
                    'created_on'
                ],
                'safe'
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
            ]
            /*
         * [
         * [
         * 'skill_id'
         * ],
         * 'exist',
         * 'skipOnError' => true,
         * 'targetClass' => SkillProject::className(),
         * 'targetAttribute' => [
         * 'skill_id' => 'id'
         * ]
         * ]
         */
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
            'project_id' => Yii::t('app', 'Project'),
            'skill_id' => Yii::t('app', 'Skill'),
            'skill_level' => Yii::t('app', 'Skill Level'),
            'created_on' => Yii::t('app', 'Created On')
        ];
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
    public function getSkill()
    {
        return $this->hasOne(Skill::className(), [
            'id' => 'skill_id'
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
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        $relations['skill_id'] = [
            'skill',
            'Skill',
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
        $json['project_id'] = $this->project_id;
        $json['skill_id'] = $this->skill_id;
        $json['skill_level'] = $this->skill_level;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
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
            // skill
            $list = $this->skill;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skill'] = $relationData;
            } else {
                $json['Skill'] = $list;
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

            $model->project_id = 1;
            $model->skill_id = 1;
            $model->skill_level = $faker->text(10);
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

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->skill_id = isset($item['skill_id']) ? $item['skill_id'] : 1;

            $model->skill_level = isset($item['skill_level']) ? $item['skill_level'] : $faker->text(10);
            $model->save();
        }
    }
}
