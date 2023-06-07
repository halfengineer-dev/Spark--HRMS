<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\Team as TeamModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Team represents the model behind the search form about `app\modules\pms\models\Team`.
 */
class Team extends TeamModel
{

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'project_id',
                    'created_by_id',
                    'userId'
                ],
                'integer'
            ],
            [
                [
                    'user_id',
                    'role_id',
                    'created_on',
                    'department_id'
                ],
                'safe'
            ]
        ];
    }

    /**
     *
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
        $query = TeamModel::find()->alias('t')
            ->joinWith('project as p')
            ->joinWith('user as u')
            ->joinWith('user.department as d');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if (! ($this->load($params) /* && $this->validate() */)) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            't.role_id' => $this->role_id
        ]);

        $query->andFilterWhere([
            'like',
            't.id',
            $this->id
        ])->andFilterWhere([
            'like',
            't.created_on',
            $this->created_on
        ]);
        $query->andFilterWhere([
            'like',
            't.user_id',
            $this->userId
        ]);
        $query->andFilterWhere([
            'like',
            'u.full_name',
            $this->user_id
        ]);
        $query->andFilterWhere([
            'like',
            'd.title',
            $this->department_id
        ]);
        $query->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ]);
        

        if (is_numeric($this->project_id)) {
            $query->andFilterWhere([
                'p.id' => $this->project_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.title',
                $this->project_id
            ]);
        }

        return $dataProvider;
    }
}
