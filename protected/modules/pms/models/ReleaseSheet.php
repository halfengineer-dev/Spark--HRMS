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

/**
 * This is the model class for table "tbl_pms_release_sheet".
 *
 * @property integer $id
 * @property string $date
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property ReleaseSheetItem[] $releaseSheetItems
 */
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use app\modules\pms\models\search\ReleaseSheetItem;
use Yii;
use yii\data\ActiveDataProvider;
use app\models\EmailQueue;
use app\models\Department;
use app\models\File;


class ReleaseSheet extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->date;
    }

    public static function getTypeOptions()
    {
        return [
            "Commercial",
            "InHouse"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_NOT_RELEASED = 0;

    const STATE_RELEASED = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_NOT_RELEASED => "Not Released",
            self::STATE_RELEASED => "Released",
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
            self::STATE_NOT_RELEASED => "default",
            self::STATE_RELEASED => "success",
            self::STATE_DELETED => "primary"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_NOT_RELEASED => "Not Released",
            self::STATE_RELEASED => "Released",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%pms_release_sheet}}';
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
                    'date',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'date'
                ],
                'safe'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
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
            'date' => Yii::t('app', 'Date'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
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
    
    // public function getFiles()
    // {
    //     return $this->hasMany(File::className(), [
    //         'model_id' => 'id'
    //     ])->andWhere([
    //         'model_type' => self::className()
    //     ]);
    // }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReleaseSheetItems()
    {
        return $this->hasMany(ReleaseSheetItem::className(), [
            'release_sheet_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['ReleaseSheetItems'] = [
            'releaseSheetItems',
            'ReleaseSheetItem',
            'id',
            'release_sheet_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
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
         ReleaseSheetItem::deleteRelatedAll(['release_sheet_id'=>$this->id]);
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
    
    public function afterSave($insert, $changedAttributes)
    {
        // TODO : start here
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
   
            switch ($this->state_id) {
                case self::STATE_NOT_RELEASED:
                    break;
                case self::STATE_RELEASED:
                    $department = Department::findActive();
                    if(!empty($department)){
                        $subject = "ReleaseSheet - " . date ( 'Y.m.d' );
                        foreach ($department->each() as $department){
                            $to = $department->email;
                            $response = $this->sendMail ($to,$subject);
                        }
                    }                   
                    if ($response) {
                        Yii::$app->session->setFlash ( 'success', 'Thank you!!! ReleaseSheet has been sent.' );
                    }
                    break;
            }
        }
      
        
        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['date'] = $this->date;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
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
            // releaseSheetItems
            $list = $this->releaseSheetItems;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['releaseSheetItems'] = $relationData;
            } else {
                $json['ReleaseSheetItems'] = $list;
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

            $model->date = \Helper::faker()->date($format = 'Y-m-d', $max = 'now');
            $model->type_id = 0;
            $model->state_id = 0;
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

            $model->date = isset($item['date']) ? $item['date'] : \Helper::faker()->date($format = 'Y-m-d', $max = 'now');

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->save();
        }
    }

    public static function getItemsCount($date)
    {
        $today = self::find()->where([
            'DATE(date)' => $date
        ])->one();
        if ($today != null) {
            $query = ReleaseSheetItem::find()->where([
                'release_sheet_id' => $today->id
            ]);
            $releases = $query->count();
        } else {
            return "0";
        }
        return $releases;
    }

    public static function getToday()
    {
        $release = self::find()->where([
            'date' => date('Y-m-d')
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $release,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }
    
    public function checkItem($id, $platform_id) {
        $item = ReleaseSheetItem::find()->where([
            'release_sheet_id' => $this->id,
            'project_id' => $id,
            'platform_id' => $platform_id
        ])->one();
     
        if ($item != null) {
            return true;
        } else {
            return false;
        }
    }
    
    public function sendMail($to, $sub)
    {
        $message = \yii::$app->view->renderFile('@app/modules/pms/template/releaseSheet.php', [
            'model' => $this
        ]);
        
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $message
        ], true);
    }
}
