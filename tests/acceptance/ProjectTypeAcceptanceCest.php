<?php

class ProjectTypeAcceptanceCest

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
        $I->amOnPage('/project-type/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-type/add');
        $I->seeElement('#project-type-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project-type/add');
        $I->seeElement('#project-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectType[title]', $this->data['title']);
        
        $I->click('#project-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-type-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-type/' . $this->id);
        $I->amGoingTo('View project-type details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-type/update/' . $this->id);
        $I->seeElement('#project-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectType[title]', $this->data['title']);
        
        $I->click('#project-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-type-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project-type/delete/' . $this->id);
        $I->expectTo('delete project-type works');
        $I->amOnPage('/project-type/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
