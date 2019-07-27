<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\Agreement as AgreementModel;

/**
 * Agreement represents the model behind the search form about `app\modules\pms\models\Agreement`.
 */
class Agreement extends AgreementModel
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
                    'type_id',
                    'project_id',
                    'client_id',
                    'created_by_id'
                ],
                'integer'
            ],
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
        $query = AgreementModel::find();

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
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'project_id' => $this->project_id,
            'client_id' => $this->client_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'content',
            $this->content
        ])
            ->andFilterWhere([
            'like',
            'is_scope',
            $this->is_scope
        ])
            ->andFilterWhere([
            'like',
            'is_terms',
            $this->is_terms
        ])
            ->andFilterWhere([
            'like',
            'is_confidential',
            $this->is_confidential
        ])
            ->andFilterWhere([
            'like',
            'is_warranty',
            $this->is_warranty
        ])
            ->andFilterWhere([
            'like',
            'is_liability',
            $this->is_liability
        ])
            ->andFilterWhere([
            'like',
            'is_parties',
            $this->is_parties
        ])
            ->andFilterWhere([
            'like',
            'is_mediation',
            $this->is_mediation
        ])
            ->andFilterWhere([
            'like',
            'is_miscellaneous',
            $this->is_miscellaneous
        ])
            ->andFilterWhere([
            'like',
            'is_payment',
            $this->is_payment
        ])
            ->andFilterWhere([
            'like',
            'is_task',
            $this->is_task
        ])
            ->andFilterWhere([
            'like',
            'is_deliverable',
            $this->is_deliverable
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
