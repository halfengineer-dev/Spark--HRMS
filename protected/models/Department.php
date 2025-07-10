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
namespace app\models;

use app\modules\announcement\models\PostUser;
use app\modules\training\models\Session as TrainingSession;
use Yii;
use app\modules\employee\models\Package;
use yii\helpers\VarDumper;

/**
 * This is the model class for table "tbl_department".
 *
 * @property integer $id
 * @property string $title
 * @property string $email
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $manager_id
 * @property integer $parent_id
 * @property string $created_on === Related data ===
 * @property AnnouncementPostUser[] $announcementPostUsers
 * @property User $manager
 * @property TrainingSession[] $trainingSessions
 */
class Department extends \app\components\TActiveRecord
{

    public function __toString()
    {
        $p = $this->parent_id ? $this->parent . '-' : '';
        return (string) $p . $this->title;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const TYPE_TECHNICAL = 0;

    const TYPE_PARTNERS = 1;

    const TYPE_MARKETTING = 2;

    const TYPE_HR_AND_ADMIN = 3;

    public static function findByTitle($title)
    {
        return static::find()->where([
            'title' => $title
        ])
            ->cache()
            ->one();
    }

    public static function findByEmail($email)
    {
        return static::find()->where([
            'email' => $email
        ])
            ->cache()
            ->one();
    }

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
                self::STATE_INACTIVE
            ]
        ];
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_TECHNICAL => "Technical",
            self::TYPE_PARTNERS => "Partner",
            self::TYPE_MARKETTING => "Marketing",
            self::TYPE_HR_AND_ADMIN => "Hr & Admin"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getManagerOptions()
    {
        $query = User::getUsersByRank(1000);
        $users = $query->all();
        return self::listData($users);
    }

    public static function getDepartmentOptions()
    {
        $query = self::findActive();
        return self::listData($query->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->manager_id)) {
                $this->manager_id = self::getCurrentUser();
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
        return '{{%department}}';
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
                    'email',
                    'manager_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'manager_id',
                    'parent_id'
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
                'max' => 32
            ],
            [
                [
                    'email'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'manager_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'email'
                ],
                'trim'
            ],
            [
                [
                    'title',
                    'email'
                ],
                'unique'
            ],
            [
                [
                    'email'
                ],
                'email'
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
            'email' => Yii::t('app', 'Email'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'manager_id' => Yii::t('app', 'Manager'),
            'parent_id' => Yii::t('app', 'Parent'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManager()
    {
        return $this->hasOne(User::class, [
            'id' => 'manager_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return self::find()->where([
            'id' => $this->parent_id
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrainingSessions()
    {
        return $this->hasMany(TrainingSession::class, [
            'department_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubDepartments()
    {
        return self::find()->where([
            'parent_id' => $this->id
        ])->cache();
    }

    public function isAllowedSubDepartments($id)
    {
        if ($id == $this->id) {
            return true;
        }
        return $this->getSubDepartments()
            ->select('id')
            ->andWhere([
            'id' => $id
        ])
            ->count();
    }

    public function getSubDepartmentsIds()
    {
        $list = $this->getSubDepartments()
            ->select('id')
            ->column();
        $list[] = $this->id;
        return $list;
    }

    public function getUsers()
    {
        $listQuery = User::find()->alias('u')
            ->where([
            'u.state_id' => User::STATE_ACTIVE
        ])
            ->andWhere([
            'in',
            'u.type_id',
            $this->getSubDepartmentsIds()
        ]);

        $listQuery->joinWith('role as r')->andWhere([
            '>',
            'r.rank_id',
            1
        ]);

        return $listQuery;
    }

    public function getUserIds()
    {
        return $this->getUsers()
            ->select('u.id')
            ->column();
    }

    public function getExpense()
    {
        return Package::find()->active()
            ->andWhere([
            'employee_id' => $this->getUsers()
                ->select('u.id')
        ])
            ->sum('ctc');
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['TrainingSessions'] = [
            'trainingSessions',
            'TrainingSession',
            'id',
            'department_id'
        ];
        $relations['SubDepartments'] = [
            'subDepartments',
            'Department',
            'id',
            'parent_id'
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
        $relations['manager_id'] = [
            'manager',
            'User',
            'id'
        ];
        $relations['parent_id'] = [
            'parent',
            'Department',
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
        self::deleteRelatedAll([
            'parent_id' => $this->id
        ]);
        TrainingSession::deleteRelatedAll([
            'department_id' => $this->id
        ]);
        PostUser::deleteRelatedAll([
            'department_id' => $this->id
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
        $json['title'] = $this->title;
        $json['email'] = $this->email;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['manager_id'] = $this->manager_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // manager
            $list = $this->manager;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['manager'] = $relationData;
            } else {
                $json['manager'] = $list;
            }
            // trainingSessions
            $list = $this->trainingSessions;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['trainingSessions'] = $relationData;
            } else {
                $json['trainingSessions'] = $list;
            }
        }
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $manager = array_keys(self::getManagerOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->email = $faker->email;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->manager_id = $manager[rand(0, count($manager) - 1)];
            $model->parent_id = 0;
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

            $model->email = isset($item['email']) ? $item['email'] : $faker->email;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;
            $model->parent_id = 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasRankGreaterThan(5000) && User::hasDepartment('HR')) {
            return true;
        }

        return false;
    }
}
