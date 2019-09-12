<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\attendance\models\Holiday as HolidayModel;

/**
 * Holiday represents the model behind the search form about `app\modules\attendance\models\Holiday`.
 */
class Holiday extends HolidayModel
{
    /**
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
                    'day',
                    'title',
                    'is_working',
                    'created_by_id'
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
        $query = HolidayModel::find()->alias('h')->joinWith('createdBy as u');
        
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
            'h.day',
            $this->day
        ])
            ->andFilterWhere([
            'like',
            'h.title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'h.is_working',
            $this->is_working
        ])
            ->andFilterWhere([
            'like',
            'u.full_name',
            $this->created_by_id
        ]);

        $query->andFilterWhere(['like', 'h.id', $this->id])
            ->andFilterWhere(['like', 'h.day', $this->day])
            ->andFilterWhere(['like', 'h.title', $this->title])
            ->andFilterWhere(['like', 'h.is_working', $this->is_working]);

        return $dataProvider;
    }
}
