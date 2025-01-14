<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use Yii;
use app\modules\rbac\models\Rule;

/**
 * This is the model class for table "tbl_user_role".
 *
 * @property integer $id
 * @property string $title
 * @property integer $rank_id
 * @property integer $state_id
 * @property string $created_on
 */
class UserRole extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title . '[' . $this->rank_id . ']';
    }

    public static function findByTitle($title)
    {
        return static::find()->where([
            'title' => $title
        ])
            ->cache()
            ->one();
    }

    public static function findByRank($id)
    {
        return static::find()->where([
            'rank_id' => $id
        ])
            ->cache()
            ->one();
    }

    public function getRank()
    {
        return $this->rank_id;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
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
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ]
        ];
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }


    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%user_role}}';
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
                    'title'
                ],
                'required'
            ],
            [
                [
                    'rank_id',
                    'state_id'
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
                    'title'
                ],
                'trim'
            ],

            [
                [
                    'title',
                    'rank_id'
                ],
                'unique'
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
            'rank_id' => Yii::t('app', 'Rank'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    public function getUsers()
    {
        return $this->hasMany(User::class, [
            'role_id' => 'id'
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
        $relations['users'] = [
            'users',
            'User',
            'role_id'
        ];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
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
        $json['rank_id'] = $this->rank_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {}
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->rank_id = 1;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->rank_id = isset($item['rank_id']) ? $item['rank_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
            if (isset($item['modules'])) {
                foreach ($item['modules'] as $module) {
                    $rule = new Rule();
                    $rule->route = "*";

                    $rule->module = $module;

                    $rule->group_id = 0;

                    $rule->role_id = $model->id;

                    $rule->user_id = 0;
                    $rule->state_id = self::STATE_ACTIVE;
                    $rule->type_id = Rule::TYPE_ALLOW;
                    $rule->save();
                }
            }
        }
    }
}
