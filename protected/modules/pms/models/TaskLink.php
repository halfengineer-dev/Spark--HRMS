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
use Yii;

/**
 * This is the model class for table "tbl_pms_task_link".
 *
 * @property integer $id
 * @property integer $task_id
 * @property integer $link_type_id
 * @property integer $link_task_id
 * @property string $description === Related data ===
 * @property Task $linkTask
 * @property Task $task
 */
class TaskLink extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->task_id;
    }

    public static function getTaskOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public static function getLinkTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getLinkType()
    {
        $list = self::getLinkTypeOptions();
        return isset($list[$this->link_type_id]) ? $list[$this->link_type_id] : 'Not Defined';
    }

    public static function getLinkTaskOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_task_link}}';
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
                    'task_id',
                    'link_type_id',
                    'link_task_id'
                ],
                'required'
            ],
            [
                [
                    'task_id',
                    'link_type_id',
                    'link_task_id'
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
                    'link_task_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Task::className(),
                'targetAttribute' => [
                    'link_task_id' => 'id'
                ]
            ],
            [
                [
                    'task_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Task::className(),
                'targetAttribute' => [
                    'task_id' => 'id'
                ]
            ],
            [
                [
                    'link_type_id'
                ],
                'in',
                'range' => array_keys(self::getLinkTypeOptions())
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
            'task_id' => Yii::t('app', 'Task'),
            'link_type_id' => Yii::t('app', 'Link Type'),
            'link_task_id' => Yii::t('app', 'Link Task'),
            'description' => Yii::t('app', 'Description')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinkTask()
    {
        return $this->hasOne(Task::className(), [
            'id' => 'link_task_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Task::className(), [
            'id' => 'task_id'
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
        $relations['link_task_id'] = [
            'linkTask',
            'Task',
            'id'
        ];
        $relations['task_id'] = [
            'task',
            'Task',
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
        $json['task_id'] = $this->task_id;
        $json['link_type_id'] = $this->link_type_id;
        $json['link_task_id'] = $this->link_task_id;
        $json['description'] = $this->description;
        if ($with_relations) {
            // linkTask
            $list = $this->linkTask;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['linkTask'] = $relationData;
            } else {
                $json['LinkTask'] = $list;
            }
            // task
            $list = $this->task;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['task'] = $relationData;
            } else {
                $json['Task'] = $list;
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

            $model->task_id = 1;
            $model->link_type_id = 0;
            $model->link_task_id = 1;
            $model->description = \Helper::faker()->text;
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

            $model->task_id = isset($item['task_id']) ? $item['task_id'] : 1;

            $model->link_type_id = isset($item['link_type_id']) ? $item['link_type_id'] : 0;

            $model->link_task_id = isset($item['link_task_id']) ? $item['link_task_id'] : 1;

            $model->description = isset($item['description']) ? $item['description'] : \Helper::faker()->text;
            $model->save();
        }
    }
}
