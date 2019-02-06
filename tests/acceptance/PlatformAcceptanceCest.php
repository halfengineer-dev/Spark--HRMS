<?php

class PlatformAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['state_id'] = 1;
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
        $I->amOnPage('/platform/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/platform/add');
        $I->seeElement('#platform-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#platform-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/platform/add');
        $I->seeElement('#platform-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Platform[title]', $this->data['title']);
        
        $I->click('#platform-form-submit');
        $I->canSeeResponseCodeIs(200);
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/platform/' . $this->id);
        $I->amGoingTo('View platform details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/platform/update/' . $this->id);
        $I->seeElement('#platform-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Platform[title]', $this->data['title']);
        $I->click('#platform-form-submit');
        $I->canSeeResponseCodeIs(200);
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/platform/delete/' . $this->id);
        $I->expectTo('delete platform works');
        $I->amOnPage('/platform/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
