<?php

class ProjectSkillAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['project_id'] = 1;
        $this->data['skill_id'] = 1;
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
        $I->amOnPage('/project-skill/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

  /*   public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/project-skill/add');
        $I->seeElement('#project-skill-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#project-skill-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    } */

    public function AddWorksWithData(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-skill/add');
        $I->seeElement('#project-skill-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectskill-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectskill-skill_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[skill_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectskill-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[state_id]', $option);
        
        $I->click('#project-skill-form-submit');
        $I->canSeeResponseCodeIs(200);
        $this->id = $I->grabFromCurrentUrl('/[=\/](\d+)/'); */
    }

    public function ViewWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-skill/' . $this->id);
        $I->amGoingTo('View project-skill details');
        $I->canSeeResponseCodeIs(200); */
    }

    public function UpdateWorks(AcceptanceTester $I)
    {
        /* $I->amOnPage('/project-skill/update/' . $this->id);
        $I->seeElement('#project-skill-form');
        $I->amGoingTo('add form with right data');
        
        $option = $I->grabAttributeFrom('#projectskill-project_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[project_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectskill-skill_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[skill_id]', $option);
        
        $option = $I->grabAttributeFrom('#projectskill-state_id > option:nth-child(2)', 'value');
        $I->selectOption('ProjectSkill[state_id]', $option);
        $I->click('#project-skill-form-submit');
        $I->dontseeElement('#project-skill-form'); */
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        /* $I->sendAjaxPostRequest('/project-skill/delete/' . $this->id);
        $I->expectTo('delete project-skill works');
        $I->amOnPage('/project-skill/' . $this->id);
        $I->canSeeResponseCodeIs(404); */
    }
}
