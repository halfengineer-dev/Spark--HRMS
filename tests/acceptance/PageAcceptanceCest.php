<?php

class PageAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['description'] = \Helper::faker()->text;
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
        $I->amOnPage('/page/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/page/add');
        $I->seeElement('#page-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#page-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/page/add');
        $I->seeElement('#page-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Page[title]', $this->data['title']);
        $I->fillField('Page[description]', $this->data['description']);
        $I->selectOption('Page[state_id]', '1');
        $option = $I->grabAttributeFrom('#page-state_id > option:nth-child(3)', 'value');
        $I->selectOption('Page[type_id]', '0');
        $option = $I->grabAttributeFrom('#page-type_id > option:nth-child(2)', 'value');
        $I->click('#page-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#page-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/page/' . $this->id);
        $I->amGoingTo('View page details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/page/update/' . $this->id);
        $I->seeElement('#page-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Page[title]', $this->data['title']);
        $I->fillField('Page[description]', $this->data['description']);
        $I->selectOption('Page[state_id]', '1');
        $option = $I->grabAttributeFrom('#page-state_id > option:nth-child(3)', 'value');
        $I->selectOption('Page[type_id]', '0');
        $option = $I->grabAttributeFrom('#page-type_id > option:nth-child(2)', 'value');
        $I->click('#page-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#page-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/page/delete/' . $this->id);
        $I->expectTo('delete page works');
        $I->amOnPage('/page/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
