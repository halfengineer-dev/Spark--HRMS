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
namespace app\modules\announcement\models;

use function Imagine\Gd\Layers\count;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\helpers\Html;

/**
 * This is the model class for table "tbl_announcement_post".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $is_sticky
 * @property integer $type_id
 * @property integer $state_id
 * @property string $end_time
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Category $type
 * @property PostUser[] $postUsers
 */
class Post extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return self::listData(Category::findActive()->all());
    }

    const STATE_DRAFT = 0;

    const STATE_PUBLISHED = 1;

    const STATE_PUBLISHING = 2;

    const STATE_DELETED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_PUBLISHED => "Published",
            self::STATE_PUBLISHING => "Publishing",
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
            self::STATE_DRAFT => "secondary",
            self::STATE_PUBLISHED => "success",
            self::STATE_PUBLISHING => "primary",
            self::STATE_DELETED => "danger"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_DRAFT => [
                self::STATE_PUBLISHED,
                self::STATE_PUBLISHING,
                self::STATE_DELETED
            ],
            self::STATE_PUBLISHED => [
                self::STATE_DRAFT,
                self::STATE_PUBLISHING,
                self::STATE_DELETED
            ],
            self::STATE_PUBLISHING => [
                self::STATE_DRAFT,
                self::STATE_PUBLISHED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_DRAFT,
                self::STATE_PUBLISHED,
                self::STATE_PUBLISHING
            ]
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCompany()
    {
        $list = self::getCompanyOptions();
        return isset($list[$this->company_id]) ? $list[$this->company_id] : 'Not Defined';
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
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%announcement_post}}';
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
                    'is_sticky',
                    'created_by_id'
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
                    'is_sticky',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'end_time',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'title'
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
                'targetClass' => Category::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'is_sticky'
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
            'content' => Yii::t('app', 'Content'),
            'is_sticky' => Yii::t('app', 'Is Sticky'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'end_time' => Yii::t('app', 'End Time'),
            'company_id' => Yii::t('app', 'Company'),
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

    public function getCompanies()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Category::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPostUsers()
    {
        return $this->hasMany(PostUser::class, [
            'announcement_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['PostUsers'] = [
            'postUsers',
            'PostUser',
            'id',
            'announcement_id'
        ];
        $relations['feeds'] = [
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
        $relations['company_id'] = [
            'companies',
            'Company',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'Category',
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
        PostUser::deleteRelatedAll([
            'announcement_id' => $this->id
        ]);
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->state_id == self::STATE_PUBLISHING) {

            $subject = $this->id . ' - ' . Html::encode($this->title);
            if ($this->postUsers != null) {
                foreach ($this->postUsers as $post) {
                    $user = User::findOne([
                        'id' => $post->user_id
                    ]);

                    if (! empty($user)) {
                        $to_mail = $user->email;
                        $message = TEmailTemplateHelper::renderFile('@app/modules/announcement/template/announcementList.php', [
                            'model' => $this,
                            'user' => $user
                        ]);
                        EmailQueue::add([
                            'to' => $to_mail,
                            'subject' => $subject,
                            'html' => $message
                        ], true);
                    }
                }
            }
        }
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['content'] = $this->content;
        $json['is_sticky'] = $this->is_sticky;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['end_time'] = $this->end_time;
        $json['company_id'] = $this->company_id;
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
                $json['createdBy'] = $list;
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
                $json['type'] = $list;
            }
            // postUsers
            $list = $this->postUsers;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['postUsers'] = $relationData;
            } else {
                $json['postUsers'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/announcement/' . parent::getControllerID();
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasDepartment("HR")) {
            return true;
        }

        if (User::hasRankGreaterThan(10000)) {
            return true;
        }
        if (User::hasRankGreaterThan(100)) {
            return true;
        }
        return false;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->content = $faker->text;
            $model->is_sticky = $faker->boolean;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->end_time = $faker->dateTime($max = 'now', $timezone = null);
            $model->company_id = 1;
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

            $model->content = isset($item['content']) ? $item['content'] : $faker->text;

            $model->is_sticky = isset($item['is_sticky']) ? $item['is_sticky'] : $faker->boolean;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->end_time = isset($item['end_time']) ? $item['end_time'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function isVisible()
    {
        if (! empty($this->postUsers)) {
            foreach ($this->postUsers as $user) {
                if ($user->user_id == null || User::hasRole("Directors")) {
                    return true;
                } elseif ($user->user_id == \Yii::$app->user->id) {
                    return true;
                }
            }
        }
        return false;
    }

    public static function addAnnouncement($title, $content, $user_id = null)
    {
        $model = new Post();
        $model->title = $title;
        $model->content = $content;
        $model->is_sticky = 1;
        $model->type_id = Category::TYPE_CRITICAL;
        $model->state_id = self::STATE_PUBLISHED;
        $model->end_time = date('Y-m-d 23:55:00');
        if ($model->save()) {
            $postUser = new PostUser();
            $postUser->loadDefaultValues();
            $postUser->announcement_id = $model->id;
            $postUser->state_id = PostUser::STATE_ACTIVE;
            if ($user_id) {
                $postUser->user_id = $user_id;
            }
            $postUser->save();
        }
        return $model;
    }
}
