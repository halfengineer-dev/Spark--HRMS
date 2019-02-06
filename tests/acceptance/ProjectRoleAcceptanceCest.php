<?php

class ProjectRoleAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-role/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-role/add');
        $I->seeElement('#project-role-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-role-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project-role/add');
        $I->seeElement('#project-role-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectRole[title]', $this->data['title']);
        
        $I->click('#project-role-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-role-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-role/' . $this->id);
        $I->amGoingTo('View project-role details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-role/update/' . $this->id);
        $I->seeElement('#project-role-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectRole[title]', $this->data['title']);
        
        $I->click('#project-role-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-role-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project-role/delete/' . $this->id);
        $I->expectTo('delete project-role works');
        $I->amOnPage('/project-role/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
