<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_file".
 *
 * @property integer $id
 * @property string $name
 * @property integer $size
 * @property string $key
 * @property string $model_type
 * @property integer $model_id
 * @property integer $project_id
 * @property integer $type_id
 * @property string $create_time
 * @property integer $created_by_id
 *
 */
namespace app\models;

use Yii;
use yii\helpers\StringHelper;
use yii\helpers\VarDumper;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

class File extends \app\components\TActiveRecord
{

    public $filedata;

    public function __toString()
    {
        return (string) $this->name;
    }

    public static function getTypeOptions()
    {
        return [
            "Attachments",
            "Uploads",
            "Extra",
            "Share"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->create_time))
                $this->create_time = date('Y-m-d H:i:s');
            if (\Yii::$app instanceof yii\console\Application)
                $this->created_by_id = 1;
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {}
        return parent::beforeValidate();
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%file}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'size',
                    'key',
                    'model_type',
                    // 'model_id',
                    'type_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'filedata'
                ],
                'required',
                'on' => 'share'
            ],
            [
                [
                    'size',
                    'type_id',
                    'model_id',
                    'project_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'create_time',
                    'name',
                    'filedata'
                ],
                'safe'
            ],
            [
                [
                    'name'
                ],
                'string',
                'max' => 1024
            ],
            [
                [
                    'key'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'model_type'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'name',
                    'key',
                    'model_type'
                ],
                'trim'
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
            'name' => Yii::t('app', 'Name'),
            'size' => Yii::t('app', 'Size'),
            'key' => Yii::t('app', 'Key'),
            'model_type' => Yii::t('app', 'Model Type'),
            'model_id' => Yii::t('app', 'Model'),
            'project_id' => Yii::t('app', 'Project'),
            'type_id' => Yii::t('app', 'Type'),
            'create_time' => Yii::t('app', 'Create Time'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'filedata' => Yii::t('app', 'File')
        ];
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (file_exists(UPLOAD_PATH . $this->name)) {
            unlink(UPLOAD_PATH . $this->name);
        }
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['name'] = $this->name;
        $json['size'] = $this->size;
        $json['key'] = $this->key;
        $json['model_type'] = $this->model_type;
        $json['model_id'] = $this->model_id;
        $json['project_id'] = $this->project_id;
        $json['type_id'] = $this->type_id;
        $json['create_time'] = $this->create_time;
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
        }
        return $json;
    }
    public function getFullPath()
    {
        return UPLOAD_PATH . $this->key;
    }
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }


    public static function add($project, $files, $filename = null)
    {
        $flag = true;
        if (isset($files)) {
            $project_id = null;
            if ($project instanceof Project) {
                $project_id = $project->id;
            } else if ($project->hasAttribute('project_id')) {
                $project_id = $project->project_id;
            }
            //VarDumper::dump($project_id);
            if (! is_null($project_id)) {
                $path = UPLOAD_PATH . $project_id . '/';
            } else {
                $path = UPLOAD_PATH . 'SharedFiles' . '/';
            }
            
            if (! @is_dir($path)) {
                FileHelper::createDirectory($path);
            }
            if (! is_array($files))
                $files = [
                    $files
                ];
            
            foreach ($files as $uploaded_file) {
                
                if ($uploaded_file instanceof UploadedFile) {
                    $imagefile = new File();
                    $fileName = $uploaded_file->name;
                    $fileName = preg_replace("/[^A-Za-z0-9\_\-\.]/", '', $fileName);
                    $name = $fileName;
                    $filename = $path . $fileName;
                    if (file_exists($filename))
                        $filename = $path . time() . '.' . $fileName;
                    $uploaded_file->saveAs($filename);
                    $imagefile->name = $name;
                    $imagefile->model_id = (! is_null($project->id)) ? $project->id : \Yii::$app->user->id;
                    $imagefile->type_id = 1;
                    $imagefile->model_type = (get_class($project) != get_class(new File())) ? get_class($project) : get_class(new User());
                    $imagefile->project_id = $project_id;
                    $imagefile->created_by_id = $project->created_by_id;
                    $imagefile->size = $uploaded_file->size;
                    $imagefile->key = (str_replace(UPLOAD_PATH . '', $filename, $project_id)) ? str_replace(UPLOAD_PATH . '', $filename, $project_id) : 'SharedFiles';
                    
                    if (! $imagefile->save()) {
                        $flag = false;
                        break;
                    }
                } elseif ($uploaded_file instanceof File) {
                    
                    // TODO
                    $imagefile = new File();
                    $fileName = preg_replace("/[^A-Za-z0-9\_\-\.]/", '', $uploaded_file->key);
                    $filename = $path . $fileName;
                    if (file_exists($filename))
                    $filename = $path . time() . '.' . $fileName;
                    $imagefile->name = $uploaded_file->name;
                    file_put_contents($filename, file_get_contents($uploaded_file));
                    $imagefile->size = @filesize($filename);
                    $imagefile->key = basename($filename);
                    $imagefile->save();
                    
                }
            }
        }
        return $flag;
    }

    public static function UploadFiles($model, $attribute)
    {
        $files = UploadedFile::getInstances($model, $attribute);
        (self::add($model, $files)) && false;
            
    }
    public function getModel()
    {
        return $this->model_type::findOne($this->model_id);
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['share'] = [
            'filedata',
            'name',
            'model_id',
            'type_id',
            'model_type',
            'created_by_id',
            'size',
            'key'
        ];
        return $scenarios;
    }

    public function addAttachmentFile()
    {}
    public static function getImage($model, $all = false)
    {
        $file = self::find()->where([
            'model_id' => $model->id,
            'model_type' => get_class($model)
        ]);
        if ($all == true) {
            $file = $file->all();
        } else {
            $file = $file->one();
        }
        return $file;
    }
}
