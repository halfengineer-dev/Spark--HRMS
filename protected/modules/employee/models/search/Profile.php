<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Profile as ProfileModel;

/**
 * Profile represents the model behind the search form about `app\modules\employee\models\Profile`.
 */
class Profile extends ProfileModel
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'emp_id', 'gender_type_id', 'matrial_state_id', 'notice_period_days', 'time_tracking_required', 'resume_id', 'company_id', 'create_user_id'], 'integer'],
            [['full_name', 'offered_designation', 'job_description', 'joining_date', 'profile_image', 'contact_no', 'private_email_id', 'date_of_birth', 'exit_date', 'alternate_contact', 'in_night_shift', 'working_hours', 'created_on'], 'safe'],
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
        $query = ProfileModel::find();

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
            'emp_id' => $this->emp_id,
            'gender_type_id' => $this->gender_type_id,
            'matrial_state_id' => $this->matrial_state_id,
            'notice_period_days' => $this->notice_period_days,
            'time_tracking_required' => $this->time_tracking_required,
            'resume_id' => $this->resume_id,
            'company_id' => $this->company_id,
            'create_user_id' => $this->create_user_id,
        ]);

        $query->andFilterWhere(['like', 'id', $this->id])
            ->andFilterWhere(['like', 'full_name', $this->full_name])
            ->andFilterWhere(['like', 'offered_designation', $this->offered_designation])
            ->andFilterWhere(['like', 'job_description', $this->job_description])
            ->andFilterWhere(['like', 'joining_date', $this->joining_date])
            ->andFilterWhere(['like', 'profile_image', $this->profile_image])
            ->andFilterWhere(['like', 'contact_no', $this->contact_no])
            ->andFilterWhere(['like', 'private_email_id', $this->private_email_id])
            ->andFilterWhere(['like', 'date_of_birth', $this->date_of_birth])
            ->andFilterWhere(['like', 'exit_date', $this->exit_date])
            ->andFilterWhere(['like', 'alternate_contact', $this->alternate_contact])
            ->andFilterWhere(['like', 'in_night_shift', $this->in_night_shift])
            ->andFilterWhere(['like', 'working_hours', $this->working_hours])
            ->andFilterWhere(['like', 'created_on', $this->created_on]);

        return $dataProvider;
    }
}
