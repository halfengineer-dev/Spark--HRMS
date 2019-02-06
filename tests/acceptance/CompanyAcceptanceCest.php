<?php

class CompanyAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->name;
        $this->data['name'] = \Helper::faker()->name;
        $this->data['address'] = \Helper::faker()->address; 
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
        $I->amOnPage('/company/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        $I->fillField('Company[title]', $this->data['title']);
        $I->fillField('Company[name]', $this->data['name']);
        $I->fillField('Company[address]', $this->data['address']);
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/' . $this->id);
        $I->amGoingTo('View company details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/update/' . $this->id);
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Company[title]', $this->data['title']);
        $I->fillField('Company[name]', $this->data['name']);
        $I->fillField('Company[address]', $this->data['address']);
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/company/delete/' . $this->id);
        $I->expectTo('delete company works');
        $I->amOnPage('/company/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

}
