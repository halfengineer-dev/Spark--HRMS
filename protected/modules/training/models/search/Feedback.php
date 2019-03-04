<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\training\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\training\models\Feedback as FeedbackModel;

/**
 * Feedback represents the model behind the search form about `app\modules\training\models\Feedback`.
 */
class Feedback extends FeedbackModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'knowledge', 'content', 'communication', 'confidence', 'state_id', 'training_id', 'created_by_id'], 'integer'],
            [['comment', 'created_on'], 'safe'],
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
        $query = FeedbackModel::find();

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
            'knowledge' => $this->knowledge,
            'content' => $this->content,
            'communication' => $this->communication,
            'confidence' => $this->confidence,
            'state_id' => $this->state_id,
            'training_id' => $this->training_id,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'comment', $this->comment])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
