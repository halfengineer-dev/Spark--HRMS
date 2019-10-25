<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Education as EducationModel;

/**
 * Education represents the model behind the search form about `app\modules\employee\models\Education`.
 */
class Education extends EducationModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'stream', 'type_id', 'state_id', 'created_by_id', 'employee_id'], 'integer'],
            [['course', 'institute', 'university', 'marks', 'remark', 'start_date', 'end_date', 'created_on'], 'safe'],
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
        $query = EducationModel::find();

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
            'stream' => $this->stream,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'created_by_id' => $this->created_by_id,
            'employee_id' => $this->employee_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'course', $this->course])
            ->andFilterWhere(['like', 'institute', $this->institute])
            ->andFilterWhere(['like', 'university', $this->university])
            ->andFilterWhere(['like', 'marks', $this->marks])
            ->andFilterWhere(['like', 'remark', $this->remark])
            ->andFilterWhere(['like', 'start_date', $this->start_date])
            ->andFilterWhere(['like', 'end_date', $this->end_date])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
