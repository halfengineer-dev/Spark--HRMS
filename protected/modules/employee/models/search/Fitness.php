<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Fitness as FitnessModel;

/**
 * Fitness represents the model behind the search form about `app\modules\employee\models\Fitness`.
 */
class Fitness extends FitnessModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'blood_group', 'type_id', 'state_id', 'employee_id', 'create_user_id'], 'integer'],
            [['allergic_to', 'bp', 'sugar', 'eyesight_left', 'eyesight_right', 'disability', 'major_illness', 'create_time'], 'safe'],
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
        $query = FitnessModel::find();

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
            'blood_group' => $this->blood_group,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'employee_id' => $this->employee_id,
            'create_user_id' => $this->create_user_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'allergic_to', $this->allergic_to])
            ->andFilterWhere(['like', 'bp', $this->bp])
            ->andFilterWhere(['like', 'sugar', $this->sugar])
            ->andFilterWhere(['like', 'eyesight_left', $this->eyesight_left])
            ->andFilterWhere(['like', 'eyesight_right', $this->eyesight_right])
            ->andFilterWhere(['like', 'disability', $this->disability])
            ->andFilterWhere(['like', 'major_illness', $this->major_illness])
            ->andFilterWhere(['like', 'create_time', $this->create_time]);

        return $dataProvider;
    }
}
