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
namespace app\modules\ytd\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\ytd\models\Setting as SettingModel;

/**
 * Setting represents the model behind the search form about `app\modules\ytd\models\Setting`.
 */
class Setting extends SettingModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'type_id', 'state_id', 'created_by_id'], 'integer'],
            [['year', 'std_deduction', 'level_one_rate', 'level_two_rate', 'level_three_rate', 'level_four_rate', 'ses_charge', 'created_on'], 'safe'],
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
        $query = SettingModel::find();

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
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'year', $this->year])
            ->andFilterWhere(['like', 'std_deduction', $this->std_deduction])
            ->andFilterWhere(['like', 'level_one_rate', $this->level_one_rate])
            ->andFilterWhere(['like', 'level_two_rate', $this->level_two_rate])
            ->andFilterWhere(['like', 'level_three_rate', $this->level_three_rate])
            ->andFilterWhere(['like', 'level_four_rate', $this->level_four_rate])
            ->andFilterWhere(['like', 'ses_charge', $this->ses_charge])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
