<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\HealthCard as HealthCardModel;

/**
 * HealthCard represents the model behind the search form about `app\modules\employee\models\HealthCard`.
 */
class HealthCard extends HealthCardModel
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
                    'id'
                ],
                'integer'
            ],
            [
                [
                    'card',
                    'company',
                    'expiring_on',
                    'created_on',
                    'employee_id',
                    'created_by_id'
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
        $query = HealthCardModel::find()->alias('h')
            ->joinWith('createdBy as c')
            ->joinWith('employee as e');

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
            'like',
            'h.id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'h.card',
            $this->card
        ])
            ->andFilterWhere([
            'like',
            'h.company',
            $this->company
        ])
            ->andFilterWhere([
            'like',
            'h.expiring_on',
            $this->expiring_on
        ])
            ->andFilterWhere([
            'like',
            'c.full_name',
            $this->created_by_id
        ])
            ->andFilterWhere([
            'like',
            'e.full_name',
            $this->employee_id
        ])
            ->andFilterWhere([
            'like',
            'h.created_on',
            $this->created_on
        ]);

        return $dataProvider;
    }
}
