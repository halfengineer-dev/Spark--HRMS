<?php

class TaskTypeAcceptanceCest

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
        $I->amOnPage('/task-type/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/task-type/add');
        $I->seeElement('#task-type-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#task-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/task-type/add');
        $I->seeElement('#task-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('TaskType[title]', $this->data['title']);
        
        $I->click('#task-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#task-type-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/task-type/' . $this->id);
        $I->amGoingTo('View task-type details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/task-type/update/' . $this->id);
        $I->seeElement('#task-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('TaskType[title]', $this->data['title']);
        
        $I->click('#task-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#task-type-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/task-type/delete/' . $this->id);
        $I->expectTo('delete task-type works');
        $I->amOnPage('/task-type/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
