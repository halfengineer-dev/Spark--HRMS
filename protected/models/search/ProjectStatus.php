<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectStatus as ProjectStatusModel;

/**
 * ProjectStatus represents the model behind the search form about `app\models\ProjectStatus`.
 */
class ProjectStatus extends ProjectStatusModel
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'project_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'release_info',
                    'work_done',
                    'work_pending',
                    'work_time',
                    'rate',
                    'revision_id',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function beforeValidate()
    {
        return true;
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = ProjectStatusModel::find();
        if (! User::isAdmin()) {
            $query->andWhere([
                'in',
                'project_id',
                $this->isUserInTeam()
            ]);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        if (! ($this->load($params) && $this->validate())) {
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'id' => $this->id,
            'date' => $this->date,
            'work_time' => $this->work_time,
            'project_id' => $this->project_id,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'created_on' => $this->created_on,
            'updated_on' => $this->updated_on,
            'created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'release_info',
            $this->release_info
        ])
            ->andFilterWhere([
            'like',
            'work_done',
            $this->work_done
        ])
            ->andFilterWhere([
            'like',
            'work_pending',
            $this->work_pending
        ])
            ->andFilterWhere([
            'like',
            'rate',
            $this->rate
        ])
            ->andFilterWhere([
            'like',
            'revision_id',
            $this->revision_id
        ]);
        
        return $dataProvider;
    }
}
