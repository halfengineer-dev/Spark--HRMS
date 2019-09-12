<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\poll\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\poll\models\Post as PostModel;

/**
 * Post represents the model behind the search form about `app\modules\poll\models\Post`.
 */
class Post extends PostModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'state_id'], 'integer'],
            [['created_by_id'], 'string'],
            [['question', 'option_1', 'option_2', 'option_3', 'option_4', 'option_5', 'created_on','type_id'], 'safe'],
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
        $query = PostModel::find()->alias('p')->joinWith('type as t')->joinWith('createdBy as cb');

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
            'p.state_id' => $this->state_id,
            't.title' => trim($this->type_id),
        ]);

        $query->andFilterWhere(['like', 'p.id', $this->id])
            ->andFilterWhere(['like', 'question', $this->question])
            ->andFilterWhere(['like', 'option_1', $this->option_1])
            ->andFilterWhere(['like', 'option_2', $this->option_2])
            ->andFilterWhere(['like', 'option_3', $this->option_3])
            ->andFilterWhere(['like', 'option_4', $this->option_4])
            ->andFilterWhere(['like', 'option_5', $this->option_5])
            ->andFilterWhere(['like', 'p.created_on', $this->created_on])
            ->andFilterWhere(['like', 'cb.full_name', $this->created_by_id]);
        
        return $dataProvider;
    }
}
