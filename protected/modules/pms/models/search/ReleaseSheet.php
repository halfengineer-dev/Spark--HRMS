<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms\models\search;

use app\modules\pms\models\ReleaseSheet as ReleaseSheetModel;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * ReleaseSheet represents the model behind the search form about `app\modules\pms\models\ReleaseSheet`.
 */
class ReleaseSheet extends ReleaseSheetModel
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
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date'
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
        $query = ReleaseSheetModel::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC,
                    'date' => SORT_DESC
                ]
            ]
        ]);
        
        if (! ($this->load($params) && $this->validate())) {
//             $query->andWhere([
//                 'DATE(`date`)' => date('y-m-d')
//             ]);
            return $dataProvider;
        }
        
        $query->andFilterWhere([
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])->andFilterWhere([
            'like',
            'date',
            $this->date
        ]);
      
        return $dataProvider;
    }
}
