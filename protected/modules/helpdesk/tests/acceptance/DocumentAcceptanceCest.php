<?php
namespace helpdesk;
use helpdesk\AcceptanceTester;
use Helper;
class DocumentAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->title(10);
        $this->data['content'] = \Helper::faker()->text;
        $this->data['security_type_id'] = 0;
        /* $this->data['type_id'] = 0; */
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
        $I->amOnPage('/helpdesk/document/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document/add');
        $I->seeElement('#document-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#document-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }
    public function AddType(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document-type/add');
        $I->seeElement('#document-type-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('DocumentType[title]', $this->data['title']);
        
        $I->click('#document-type-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#document-type-form');
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document/add');
        $I->seeElement('#document-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Document[title]', $this->data['title']);
        $I->fillField('Document[content]', $this->data['content']);
        $I->selectOption('Document[security_type_id]', $this->data['security_type_id']);
        $option = $I->grabAttributeFrom('#document-type_id > option:nth-child(2)', 'value');
        $I->selectOption('Document[type_id]', $option);
        $I->click('#document-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#document-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document/view?id=' . $this->id);
        $I->amGoingTo('View document details');
        $I->canSeeResponseCodeIs(200);
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/helpdesk/document/update?id=' . $this->id);
        $I->seeElement('#document-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Document[title]', $this->data['title']);
        $I->fillField('Document[content]', $this->data['content']);
        
        $I->click('#document-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#document-form');
        $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/helpdesk/document/delete?id=' . $this->id);
        $I->expectTo('delete document works');
        $I->amOnPage('/helpdesk/document/view?id=' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
