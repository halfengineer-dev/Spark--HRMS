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
namespace app\modules\finance\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\finance\models\VendorType as VendorTypeModel;

/**
 * VendorType represents the model behind the search form about `app\modules\finance\models\VendorType`.
 */
class VendorType extends VendorTypeModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'state_id'], 'integer'],
            [['created_by_id'], 'string'],
            [['title', 'created_on'], 'safe'],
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
    public function beforeValidate(){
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
        $query = VendorTypeModel::find()->alias('v')->joinWith('createdBy as cb');

		        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
						'defaultOrder' => [
								'id' => SORT_DESC
						]
				]
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'v.state_id' => $this->state_id,
        ]);

        $query->andFilterWhere(['like', 'v.id', $this->id])
            ->andFilterWhere(['like', 'v.title', $this->title])
            ->andFilterWhere(['like', 'v.created_on', $this->created_on])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);

        return $dataProvider;
    }
}
