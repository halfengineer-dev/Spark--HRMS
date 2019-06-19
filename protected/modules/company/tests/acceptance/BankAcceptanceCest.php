<?php
namespace company;

use AcceptanceTester;

class BankAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['legal_name'] = \Helper::faker()->name;
        $this->data['debit_account_no'] = \Helper::faker()->text(10);
        $this->data['swift_code'] = \Helper::faker()->text(10);
        $this->data['ifsc_code'] = \Helper::faker()->text(10);
        $this->data['branch'] = \Helper::faker()->text(10);
        $this->data['address'] = \Helper::faker()->text(10);
        $this->data['type_id'] = 0;
        $this->data['state_id'] = 1;
        // $this->data['company_id'] = 6;
    }

    public function _before(AcceptanceTester $I)
    {
        \Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group admin
     */
    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    /**
     *
     * @group admin
     */
    public function AddCompany(AcceptanceTester $I)
    {
        $I->amOnPage('/company/company/add');
        $I->seeElement('#company-form');
        $I->amGoingTo('add form with right data');
        $I->fillField('Company[title]', $this->data['title']);
        $I->fillField('Company[legal_name]', $this->data['legal_name']);
        $I->selectOption('Company[state_id]', $this->data['state_id']);
        $I->selectOption('Company[type_id]', $this->data['type_id']);
        $I->click('#company-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#company-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->data['company_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/add/' . $this->data['company_id']);
        $I->seeElement('#bank-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#bank-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req) - 1;
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/add/' . $this->data['company_id']);
        $I->seeElement('#bank-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Bank[title]', $this->data['title']);
        $I->fillField('Bank[debit_account_no]', $this->data['debit_account_no']);
        $I->fillField('Bank[swift_code]', $this->data['swift_code']);
        $I->fillField('Bank[ifsc_code]', $this->data['ifsc_code']);
        $I->fillField('Bank[branch]', $this->data['branch']);
        $I->fillField('Bank[address]', $this->data['address']);
        $I->selectOption('Bank[type_id]', $this->data['type_id']);
        $I->selectOption('Bank[state_id]', $this->data['state_id']);
        $I->selectOption('Bank[company_id]', $this->data['company_id']);
        $I->click('#bank-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#bank-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/view/' . $this->id);
        $I->amGoingTo('View bank details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        // $I->see ('Earum.', 'h1' );
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/update/' . $this->id);
        $I->seeElement('#bank-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Bank[title]', $this->data['title']);
        $I->fillField('Bank[debit_account_no]', $this->data['debit_account_no']);
        $I->fillField('Bank[swift_code]', $this->data['swift_code']);
        $I->fillField('Bank[ifsc_code]', $this->data['ifsc_code']);
        $I->fillField('Bank[branch]', $this->data['branch']);
        $I->fillField('Bank[address]', $this->data['address']);
        $I->selectOption('Bank[type_id]', $this->data['type_id']);
        $I->selectOption('Bank[state_id]', $this->data['state_id']);
        $I->selectOption('Bank[company_id]', $this->data['company_id']);
        $I->click('#bank-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#bank-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/company/bank/delete/' . $this->id);
        $I->expectTo('delete bank works');
        $I->amOnPage('/company/bank/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/company/bank/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
