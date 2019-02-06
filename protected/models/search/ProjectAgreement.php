<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectAgreement as ProjectAgreementModel;

/**
 * ProjectAgreement represents the model behind the search form about `app\models\ProjectAgreement`.
 */
class ProjectAgreement extends ProjectAgreementModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'is_scope', 'is_terms', 'is_confidential', 'is_warranty', 'is_liability', 'is_parties', 'is_mediation', 'is_miscellaneous', 'is_payment', 'is_task', 'is_deliverable', 'project_id', 'state_id', 'type_id', 'created_by_id'], 'integer'],
            [['title', 'content', 'created_on', 'updated_on'], 'safe'],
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
        $query = ProjectAgreementModel::find();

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
            'id' => $this->id,
            'is_scope' => $this->is_scope,
            'is_terms' => $this->is_terms,
            'is_confidential' => $this->is_confidential,
            'is_warranty' => $this->is_warranty,
            'is_liability' => $this->is_liability,
            'is_parties' => $this->is_parties,
            'is_mediation' => $this->is_mediation,
            'is_miscellaneous' => $this->is_miscellaneous,
            'is_payment' => $this->is_payment,
            'is_task' => $this->is_task,
            'is_deliverable' => $this->is_deliverable,
            'project_id' => $this->project_id,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'created_on' => $this->created_on,
            'updated_on' => $this->updated_on,
            'created_by_id' => $this->created_by_id,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'content', $this->content]);

        return $dataProvider;
    }
}
