<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use app\models\Department as DepartmentModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Department represents the model behind the search form about `app\models\Department`.
 */
class Department extends DepartmentModel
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
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'manager_id'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'email',
                    'created_on'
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
        $query = DepartmentModel::find()->alias('d')->joinWith('manager as m');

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
            'd.state_id' => $this->state_id,
            'd.type_id' => $this->type_id
        ]);

        $query->andFilterWhere([
            'like',
            'd.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'd.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'd.email',
            $this->email
        ])
            ->andFilterWhere([
            'like',
            'd.created_on',
            $this->created_on
        ])
            ->andFilterWhere([
            'like',
            'm.full_name',
            $this->manager_id
        ]);

        return $dataProvider;
    }
}
