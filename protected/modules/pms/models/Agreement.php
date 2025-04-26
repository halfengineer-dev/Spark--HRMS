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
use DOMDocument;
use DOMXPath;
use Yii;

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
        return self::listData(Template::findActive()->all());
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Template::class, [
            'id' => 'type_id'
        ]);
    }

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
    }

    public static function getClientOptions()
    {
        return self::listData(Client::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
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
                'targetClass' => User::class,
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
                'targetClass' => Project::class,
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, [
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
        $relations['type_id'] = [
            'type',
            'Template',
            'id'
        ];
        return $relations;
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasRankGreaterThan(9000)) {
            return true;
        }

        return false;
    }

    public function updateContent($template)
    {
        return preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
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

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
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

    public function loadDefaultValues($skipIfSet = true)
    {
        parent::loadDefaultValues();
        $this->is_scope = 1;
        $this->is_terms = 1;
        $this->is_confidential = 1;
        $this->is_warranty = 1;
        $this->is_liability = 1;
        $this->is_parties = 1;
        $this->is_mediation = 1;
        $this->is_miscellaneous = 1;
        $this->is_payment = 1;
        $this->is_task = 1;
        $this->is_deliverable = 1;
        $this->state_id = 1;
        $this->type_id = 1;
        $this->client_id = 1;
    }

    public function getClient()
    {
        return $this->project->client;
    }

    public function getDescription()
    {
        return $this->project->description;
    }

    public function getStart_date()
    {
        return $this->project->planned_start_date;
    }

    public function getEnd_date()
    {
        return $this->project->planned_end_date;
    }

    public function getCompany()
    {
        return $this->project->company;
    }

    public function getEstimatedHours()
    {
        return $this->project->getEstimatedHours();
    }

    public function getActualHours()
    {
        return $this->project->getTotalProjectTime();
    }

    public function getTeam()
    {
        $team = $this->project->getTeams();
        $data = "<div>
            
        <table class='table table-bordered' border='1' width='100%'
            style='border-collapse: collapse' cellpadding='8'>
        <caption style='text-align: left;  margin: 20px 0;'> <b>Team Members:</b> </caption>
		<tr>
			<td>S.No</td>
			<td>Developer</td>
            <td>Designation</td>
            <td>Pending tasks</td>
            <td>Signature</td>
		</tr>";
        foreach ($team->each() as $key => $user) {
            $tasks = $user->user->getPendingTasks()->count();
            $designation = $user->user->profile->designation;
            $key = $key + 1;
            $data .= "<tr>
            			<td> $key </td>
            			<td> {$user->user}  </td>
                        <td> {$designation}  </td>
            			<td> $tasks </td>
                        <td>Signature</td>
            		   </tr>";
        }

        $data .= "</table></div>";

        return $data;
    }

    public function getPlatforms()
    {
        $platforms = $this->project->getProjectPlatforms();
        $data = "<div>
            
        <table class='table table-bordered' border='1' width='100%'
            style='border-collapse: collapse' cellpadding='8'>
        <caption style='text-align: left;  margin: 20px 0;'> <b>Technology Platforms :</b> </caption>
		<tr>
			<td>S.No</td>
			<td>Platform</td>
            <td>Repository</td>
		</tr>";
        foreach ($platforms->each() as $key => $platform) {

            $key = $key + 1;
            $data .= "<tr>
			<td> $key </td>
			<td> $platform->type  </td>
			<td> $platform->repo_url  </td>
		</tr>";
        }

        $data .= "</table></div>";

        return $data;
    }

    public function getMilestones()
    {
        $record = $this->project->getActiveMilestones();

        $data = "<div>
            
        <table class='table table-bordered' border='1' width='100%'
            style='border-collapse: collapse' cellpadding='8'>
        <caption style='text-align: left;  margin: 20px 0;'> <b>Milestones:</b> </caption>
		<tr>
			<td>S.No</td>
			<td>Deliverable</td>
			<td><p>Description</p></td>
			<td>Start Date</td>
			<td>End Date</td>
			<td>State</td>
	        <td>Estimated Time</td>
		</tr>";
        $total = 0;
        foreach ($record->each() as $key => $milestone) {
            $total = $total + $milestone->estimated_time;
            $key = $key + 1;
            $data .= "<tr>
			<td> $key </td>
			<td> $milestone->title  </td>
			<td> $milestone->description  </td>
            <td> $milestone->planned_start_date  </td>
            <td> $milestone->planned_end_date  </td>
			<td> $milestone->stateBadge</td>
	        <td> $milestone->estimated_time </td>
		</tr>";
        }

        $data .= "<tr><th colspan ='4' style='text-align:left'>Total Time</th><th>" . $total . "</th></tr>";

        $data .= "</table></div>";

        return $data;
    }

    public static function getKeys()
    {
        return [

            'project' => 'Project',
            'description' => 'description',
            'client' => 'Client',
            'milestones' => 'Milestones',
            'start_date' => 'Start date',
            'end_date' => 'End date',
            'company' => 'Company',
            'actualHours' => 'Actual Hours',
            'estimatedHours' => 'Estimated Hours',
            'team' => 'Team',
            'platforms' => 'Platforms'
        ];
    }

    public function getContentForPDF()
    {
        // Create a new DOMDocument and load the HTML
        $dom = new DOMDocument('1.0');
        $dom->loadHTML($this->content);

        // Create a new XPath query
        $xpath = new DOMXPath($dom);

        // Find the index of the description column
        $headerCells = $xpath->query('//table//tr[1]/td/div'); // Assuming the first row contains headers
        $descriptionColumnIndex = - 1;

        foreach ($headerCells as $index => $headerCell) {
            if (stripos($headerCell->textContent, 'description') !== false) {
                $descriptionColumnIndex = $index;
                break;
            }
        }

        // If the description column was found, remove it from each row
        if ($descriptionColumnIndex !== - 1) {
            $rows = $xpath->query('//table//tr');

            foreach ($rows as $row) {
                $cells = $row->getElementsByTagName('td');
                if ($cells->length > $descriptionColumnIndex) {
                    $row->removeChild($cells->item($descriptionColumnIndex));
                }
            }
        }

        // Find all elements with a rowspan attribute
        $result = $xpath->query('//td/p');

        // Loop the results and remove them from the DOM
        foreach ($result as $cell) {
            $cell->parentNode->removeChild($cell);
        }

        // Save back to a string
        return $dom->saveHTML();
    }
}
