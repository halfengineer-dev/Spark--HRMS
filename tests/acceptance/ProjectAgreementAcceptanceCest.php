<?php

class ProjectAgreementAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['content'] = \Helper::faker()->text;
        $this->data['is_scope'] = \Helper::faker()->boolean;
        $this->data['is_terms'] = \Helper::faker()->boolean;
        $this->data['is_confidential'] = \Helper::faker()->boolean;
        $this->data['is_warranty'] = \Helper::faker()->boolean;
        $this->data['is_liability'] = \Helper::faker()->boolean;
        $this->data['is_parties'] = \Helper::faker()->boolean;
        $this->data['is_mediation'] = \Helper::faker()->boolean;
        $this->data['is_miscellaneous'] = \Helper::faker()->boolean;
        $this->data['is_payment'] = \Helper::faker()->boolean;
        $this->data['is_task'] = \Helper::faker()->boolean;
        $this->data['is_deliverable'] = \Helper::faker()->boolean;
        $this->data['project_id'] = 1;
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
        $I->amOnPage('/project-agreement/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-agreement/add');
        $I->seeElement('#project-agreement-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-agreement-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/project-agreement/add');
        $I->seeElement('#project-agreement-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectAgreement[title]', $this->data['title']);
        
        $I->fillField('ProjectAgreement[content]', $this->data['content']);
        
        $I->fillField('ProjectAgreement[is_scope]', $this->data['is_scope']);
        
        $I->fillField('ProjectAgreement[is_terms]', $this->data['is_terms']);
        
        $I->fillField('ProjectAgreement[is_confidential]', $this->data['is_confidential']);
        
        $I->fillField('ProjectAgreement[is_warranty]', $this->data['is_warranty']);
        
        $I->fillField('ProjectAgreement[is_liability]', $this->data['is_liability']);
        
        $I->fillField('ProjectAgreement[is_parties]', $this->data['is_parties']);
        
        $I->fillField('ProjectAgreement[is_mediation]', $this->data['is_mediation']);
        
        $I->fillField('ProjectAgreement[is_miscellaneous]', $this->data['is_miscellaneous']);
        
        $I->fillField('ProjectAgreement[is_payment]', $this->data['is_payment']);
        
        $I->fillField('ProjectAgreement[is_task]', $this->data['is_task']);
        
        $I->fillField('ProjectAgreement[is_deliverable]', $this->data['is_deliverable']);
        
        $option = $I->grabAttributeFrom('#projectagreement-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectagreement-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectagreement-type_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[type_id]', $option);
        
        $I->click('#project-agreement-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-agreement-form');
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-agreement/' . $this->id);
        $I->amGoingTo('View project-agreement details');
        $I->canSeeResponseCodeIs(200);
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/project-agreement/update/' . $this->id);
        $I->seeElement('#project-agreement-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('ProjectAgreement[title]', $this->data['title']);
        
        $I->fillField('ProjectAgreement[content]', $this->data['content']);
        
        $I->fillField('ProjectAgreement[is_scope]', $this->data['is_scope']);
        
        $I->fillField('ProjectAgreement[is_terms]', $this->data['is_terms']);
        
        $I->fillField('ProjectAgreement[is_confidential]', $this->data['is_confidential']);
        
        $I->fillField('ProjectAgreement[is_warranty]', $this->data['is_warranty']);
        
        $I->fillField('ProjectAgreement[is_liability]', $this->data['is_liability']);
        
        $I->fillField('ProjectAgreement[is_parties]', $this->data['is_parties']);
        
        $I->fillField('ProjectAgreement[is_mediation]', $this->data['is_mediation']);
        
        $I->fillField('ProjectAgreement[is_miscellaneous]', $this->data['is_miscellaneous']);
        
        $I->fillField('ProjectAgreement[is_payment]', $this->data['is_payment']);
        
        $I->fillField('ProjectAgreement[is_task]', $this->data['is_task']);
        
        $I->fillField('ProjectAgreement[is_deliverable]', $this->data['is_deliverable']);
        
        $option = $I->grabAttributeFrom('#projectagreement-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectagreement-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[state_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectagreement-type_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectAgreement[type_id]', $option);
        $I->click('#project-agreement-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#project-agreement-form');
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/project-agreement/delete/' . $this->id);
        $I->expectTo('delete project-agreement works');
        $I->amOnPage('/project-agreement/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }
}
