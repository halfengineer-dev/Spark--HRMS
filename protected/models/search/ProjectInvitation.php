<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\ProjectInvitation as ProjectInvitationModel;
use app\models\User;

/**
 * Invitation represents the model behind the search form about `app\models\Invitation`.
 */
class ProjectInvitation extends ProjectInvitationModel
{

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'id',
                    'project_id',
                    'role_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'email',
                    'message',
                    'create_time'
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
        $query = ProjectInvitation::find();
        if (!( User::isAdmin() &&  \Yii::$app->user->isAdminMode)) {
            $query->where([
                'email' => \Yii::$app->user->identity->email
            ])->orWhere([
                'created_by_id' => \Yii::$app->user->id
            ]);
        }
        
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
            'id' => $this->id,
            'project_id' => $this->project_id,
            'role_id' => $this->role_id,
            'state_id' => $this->state_id,
            'type_id' => $this->type_id,
            'create_time' => $this->create_time,
            'created_by_id' => $this->created_by_id
        ]);
        
        $query->andFilterWhere([
            'like',
            'email',
            $this->email
        ])->andFilterWhere([
            'like',
            'message',
            $this->message
        ]);
        
        return $dataProvider;
    }
}
