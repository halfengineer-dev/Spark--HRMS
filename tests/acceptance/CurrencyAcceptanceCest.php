<?php

class CurrencyAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['name'] = \Helper::faker()->firstName;
        $this->data['symbol'] = \Helper::faker()->word;
        $this->data['ex_rate'] = \Helper::faker()->numberBetween(1, 9);
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/currency/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/currency/add');
        $I->seeElement('#currency-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#currency-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/currency/add');
        $I->seeElement('#currency-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Currency[name]', $this->data['name']);
        $I->fillField('Currency[symbol]', '$');
        $I->fillField('Currency[ex_rate]', $this->data['ex_rate']);
        $I->click('#currency-form-submit');
        $I->canSeeResponseCodeIs(200);
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/currency/' . $this->id);
        $I->amGoingTo('View currency details');
        $I->canSeeResponseCodeIs(200);
    }

    /* public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/currency/update/' . $this->id);
        $I->seeElement('#currency-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Currency[name]', $this->data['name']);
        $I->fillField('Currency[symbol]', '$');
        $I->fillField('Currency[ex_rate]', $this->data['ex_rate']);
        $I->click('#currency-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#currency-form');
    } */

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/currency/delete?id=' . $this->id);
        $I->expectTo('delete currency works');
        $I->amOnPage('/currency/view?id=' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
