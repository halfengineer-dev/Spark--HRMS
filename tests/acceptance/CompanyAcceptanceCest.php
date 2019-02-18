<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
class CompanyAcceptanceCest

{

    public $id = null;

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
        $this->email = Helper::randomMail();
        $I->fillField('Company[title]', 'Test string');
        $I->fillField('Company[name]', 'Test string');
        $I->fillField ('Company[address]','Test string');
        $I->fillField ('Company[email]',$this->email);
        $I->selectOption('Company[state_id]', '0');
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
        $I->see('Test String', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/' . $this->id);
        $I->amGoingTo('View company details');
        $I->canSeeResponseCodeIs(200);
        $I->see('Test String', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/update/' . $this->id);
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Company[title]', 'Test string');
        $I->fillField('Company[name]', 'Test string');
        $I->fillField ('Company[address]','Test string');
        $I->fillField ('Company[email]',$this->email);
        $I->selectOption('Company[state_id]', '0');
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
        $I->see('Test String', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/company/delete/' . $this->id);
        $I->expectTo('delete company works');
        $I->amOnPage('/company/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
