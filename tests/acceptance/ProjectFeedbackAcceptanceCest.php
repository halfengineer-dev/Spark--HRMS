<?php

class ProjectFeedbackAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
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
        $I->amOnPage('/project-feedback/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-feedback/add');
        $I->seeElement('#project-feedback-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-feedback-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project-feedback/add');
        $I->seeElement('#project-feedback-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectfeedback-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectFeedback[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectfeedback-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectFeedback[state_id]', $option);
        
        $I->click('#project-feedback-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-feedback-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-feedback/' . $this->id);
        $I->amGoingTo('View project-feedback details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-feedback/update/' . $this->id);
        $I->seeElement('#project-feedback-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectfeedback-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectFeedback[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectfeedback-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectFeedback[state_id]', $option);
        
        $I->click('#project-feedback-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-feedback-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project-feedback/delete/' . $this->id);
        $I->expectTo('delete project-feedback works');
        $I->amOnPage('/project-feedback/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
