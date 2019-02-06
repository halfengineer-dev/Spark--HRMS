<?php

class ProjectTeamAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['user_id'] = 1;
        $this->data['project_id'] = 1;
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-team/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-team/add');
        $I->seeElement('#project-team-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-team-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project-team/add');
        $I->seeElement('#project-team-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectteam-user_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[user_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-type_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[type_id]', $option);
        $I->click('#project-team-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-team-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-team/' . $this->id);
        $I->amGoingTo('View project-team details');
        $I->canSeeResponseCodeIs(200); */
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-team/update/' . $this->id);
        $I->seeElement('#project-team-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectteam-user_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[user_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectteam-type_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectTeam[type_id]', $option);
        $I->click('#project-team-form-submit');
        $I->canSeeResponseCodeIs(200); */
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project-team/delete/' . $this->id);
        $I->expectTo('delete project-team works');
        $I->amOnPage('/project-team/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
