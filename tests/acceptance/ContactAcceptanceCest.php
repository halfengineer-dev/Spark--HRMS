<?php

class ContactAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['key'] = \Helper::faker()->text(10);
        $this->data['value'] = \Helper::faker()->text(10);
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
        $I->amOnPage('/contact/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/contact/add');
        $I->seeElement('#contact-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#contact-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/contact/add');
        $I->seeElement('#contact-form');
        $I->amGoingTo('add form with right data');
        
        $I->selectOption('Contact[key]', '0');
        $option = $I->grabAttributeFrom('#contact-key > option:nth-child(2)', 'value');
        $I->fillField('Contact[value]', $this->data['value']);
        $I->click('#contact-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#contact-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/contact/' . $this->id);
        $I->amGoingTo('View contact details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/contact/update/' . $this->id);
        $I->seeElement('#contact-form');
        $I->amGoingTo('add form with right data');
        
        $I->selectOption('Contact[key]', '0');
        $option = $I->grabAttributeFrom('#contact-key > option:nth-child(2)', 'value');
        $I->fillField('Contact[value]', $this->data['value']);
        $I->click('#contact-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#contact-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/contact/delete/' . $this->id);
        $I->expectTo('delete contact works');
        $I->amOnPage('/contact/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
