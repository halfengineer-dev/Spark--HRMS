<?php
namespace helpdesk;

use Helper;

class DocumentTypeAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['state_id'] = 0;
    }

    public function _before(AcceptanceTester $I)
    {
        Helper::login($I);
    }

    public function _after(AcceptanceTester $I)
    {}

    public function IndexWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/add');
        $I->seeElement('#document-type-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#document-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/add');
        $I->seeElement('#document-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('DocumentType[title]', $this->data['title']);
        $I->click('#document-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#document-type-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/view?id=' . $this->id);
        $I->amGoingTo('View document-type details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/update?id=' . $this->id);
        $I->seeElement('#document-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('DocumentType[title]', $this->data['title']);
        $I->click('#document-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#document-type-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/helpdesk/document-type/delete?id=' . $this->id);
        $I->expectTo('delete document-type works');
        $I->amOnPage('/helpdesk/document-type/view?id=' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
