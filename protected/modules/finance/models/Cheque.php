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
namespace app\modules\finance\models;

use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\helpers\Html;

/**
 * This is the model class for table "tbl_finance_cheque".
 *
 * @property integer $id
 * @property string $issued_to
 * @property integer $amount
 * @property integer $is_payee
 * @property string $image_file
 * @property integer $expense_id
 * @property string $date
 * @property string $content
 * @property integer $check_no
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $company_id
 * @property integer $created_by_id === Related data ===
 * @property Company $company
 * @property User $createdBy
 * @property FinanceExpense $expense
 */
class Cheque extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->issued_to;
    }

    public static function getExpenseOptions()
    {
        return self::listData(Expense::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(ChequeTemplate::findActive()->all());
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public static function getKeys()
    {
        return [
            'PayeeName' => 'Payee Name',
            'Date' => 'Payable date',
            'Amount' => 'Payable Amount'
        ];
    }

    public function getDate()
    {
        return Html::encode($this->date);
    }

    public function getAmount()
    {
        return Html::encode($this->amount);
    }

    public function getPayeeName()
    {
        return Html::encode($this->issued_to);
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

    public function updateContent($template = null)
    {
        if ($template == null) {
            $template = ChequeTemplate::find()->where([
                'id' => $this->type_id
            ])->one();
        }
        $this->content = preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
        return $this->content;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%finance_cheque}}';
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
                    'issued_to',
                    'amount',
                    'date',
                    'company_id',
                    'created_by_id',
                    'image_file'
                ],
                'required'
            ],
            [
                [
                    'amount',
                    'is_payee',
                    'expense_id',
                    'check_no',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'content'
                ],
                'string'
            ],
            [
                [
                    'issued_to',
                    'image_file'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::className(),
                'targetAttribute' => [
                    'company_id' => 'id'
                ]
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
                    'expense_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Expense::className(),
                'targetAttribute' => [
                    'expense_id' => 'id'
                ]
            ],
            [
                [
                    'issued_to'
                ],
                'trim'
            ],
            [
                [
                    'image_file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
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
            'issued_to' => Yii::t('app', 'Issued To'),
            'amount' => Yii::t('app', 'Amount'),
            'is_payee' => Yii::t('app', 'Is Payee'),
            'image_file' => Yii::t('app', 'Image File'),
            'expense_id' => Yii::t('app', 'Expense'),
            'date' => Yii::t('app', 'Date'),
            'content' => Yii::t('app', 'Content'),
            'check_no' => Yii::t('app', 'Check No'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'company_id' => Yii::t('app', 'Company'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
        ]);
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
    public function getExpense()
    {
        return $this->hasOne(Expense::className(), [
            'id' => 'expense_id'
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
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['expense_id'] = [
            'expense',
            'FinanceExpense',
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
        $json['issued_to'] = $this->issued_to;
        $json['amount'] = $this->amount;
        $json['is_payee'] = $this->is_payee;
        if (isset($this->image_file))
            $json['image_file'] = \Yii::$app->createAbsoluteUrl('cheque/download', array(
                'file' => $this->image_file
            ));
        $json['expense_id'] = $this->expense_id;
        $json['date'] = $this->date;
        $json['content'] = $this->content;
        $json['check_no'] = $this->check_no;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['company_id'] = $this->company_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
            }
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
            // expense
            $list = $this->expense;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['expense'] = $relationData;
            } else {
                $json['expense'] = $list;
            }
        }
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->issued_to = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->is_payee = $faker->text(10);
            $model->image_file = $faker->text(10);
            $model->expense_id = 1;
            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->content = $faker->text;
            $model->check_no = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->issued_to = isset($item['issued_to']) ? $item['issued_to'] : $faker->text(10);

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->is_payee = isset($item['is_payee']) ? $item['is_payee'] : $faker->text(10);

            $model->image_file = isset($item['image_file']) ? $item['image_file'] : $faker->text(10);

            $model->expense_id = isset($item['expense_id']) ? $item['expense_id'] : 1;

            $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->content = isset($item['content']) ? $item['content'] : $faker->text;

            $model->check_no = isset($item['check_no']) ? $item['check_no'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            "finance/" . $this->getControllerID() . '/' . $action
        ];
        if ($id != null) {
            if (is_array($id))
                $params = array_merge($params, $id);
            else
                $params['id'] = $id;
        } elseif ($this->hasAttribute('id')) {
            $params['id'] = $this->id;
        }
        $params['title'] = (string) $this;
        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }

    public function getImageUrl($thumbnail = false)
    {
        $params = [
            "finance/" . $this->getControllerID() . '/image'
        ];
        $params['id'] = $this->id;

        if ($thumbnail)
            $params['thumbnail'] = is_numeric($thumbnail) ? $thumbnail : 100;

        return Yii::$app->getUrlManager()->createAbsoluteUrl($params);
    }

    public static function convertToFilename($string)
    {
        // Replace spaces with underscores and makes the string lowercase
        $string = str_replace(" ", "_", $string);

        $string = str_replace("..", ".", $string);
        $string = strtolower($string);

        // Match any character that is not in our whitelist
        preg_match_all("/[^0-9^a-z^_^.]/", $string, $matches);

        // Loop through the matches with foreach
        foreach ($matches[0] as $value) {
            $string = str_replace($value, "", $string);
        }
        return $string;
    }
}
