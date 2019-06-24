<?php
namespace review;

use AcceptanceTester;

class GoalAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['title'] = \Helper::faker()->text(10);
        $this->data['start_date'] = date("Y-m-d h:i:s");
        $this->data['end_date'] = date("Y-m-d h:i:s");
        $this->data['primary_targets'] = \Helper::faker()->text;
        $this->data['secondary_targets'] = \Helper::faker()->text;
        /* $this->data['other_targets'] = \Helper::faker()->text; */
        $this->data['final_rating'] = \Helper::faker()->text(10);
        /* $this->data['comments'] = \Helper::faker()->text; */
        $this->data['state_id'] = 0;
        $this->data['type_id'] = 0;
        $this->data['manager_id'] = 1;
        $this->data['user_id'] = 1;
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
        $I->amOnPage('/review/goal/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
    }

    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/add');
        $I->seeElement('#goal-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#goal-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req);
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     * @group admin
     */
    public function AddUser(AcceptanceTester $I)
    {
        $I->amOnPage('/user/add');
        $I->seeElement('#user-form');
        $I->amGoingTo('add manager');
        $I->fillField('User[full_name]', \Helper::faker()->name);
        $I->fillField('User[email]', \Helper::faker()->email);
        $I->selectOption('User[role_id]', 5);
        $I->selectOption('User[state_id]', 1);
        $I->click('#user-form-submit');
        $I->dontseeElement('#user-form');
        $this->data['user_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/add');
        $I->seeElement('#goal-form');
        $I->amGoingTo('add form with right data');        
        $I->selectOption('Goal[user_id]', 1);
        $I->selectOption('Goal[type_id]', $this->data['type_id']);
        $I->click('#goal-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->SeeInCurrentUrl('/review/goal/edit?uid=1&tid=0');
        $I->click('#goal-form-submit');
        $I->canSeeResponseCodeIs(200);
        $this->data['goal_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function ViewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/view/' . $this->data['goal_id']);
        $I->amGoingTo('View goal details');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/update/' . $this->data['goal_id'] . '/');
        $I->seeElement('#goal-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Goal[title]', $this->data['title']);
        $I->fillField('Goal[start_date]', $this->data['start_date']);
        $I->fillField('Goal[end_date]', $this->data['end_date']);
        // $I->fillField ('Goal[primary_targets]',$this->data['primary_targets'] );
        // $I->fillField ('Goal[secondary_targets]',$this->data['secondary_targets'] );
        /* $I->fillField ('Goal[other_targets]',$this->data['other_targets'] ); */
        // $I->fillField ('Goal[final_rating]',$this->data['final_rating']);
        /* $I->fillField ('Goal[comments]',$this->data['comments'] ); */
        // $I->selectOption ('Goal[state_id]',$this->data['state_id']);
        $I->selectOption('Goal[type_id]', $this->data['type_id']);
        $I->selectOption('Goal[manager_id]', $this->data['manager_id']);
        $I->selectOption('Goal[user_id]', $this->data['user_id']);
        $I->click('#goal-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#goal-form');
        // $I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
        $I->seeElement('.table-bordered');
    }

 
    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/review/goal/delete/' . $this->id);
        $I->expectTo('delete goal works');
        $I->amOnPage('/reviewgoal/' . $this->id);
        $I->canSeeResponseCodeIs(404);
    }

    /**
     *
     * @group admin
     */
    public function ManageWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/index');
        $I->amGoingTo('check  Manage works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    /**
     *
     * @group admin
     */
    public function CloneWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/review/goal/clone/' . $this->id);
        $I->amGoingTo('check  Clone works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function EditWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/edit' . $this->id);
        $I->amGoingTo('check  Edit works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function TargetWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/target' . $this->id);
        $I->amGoingTo('check  Target works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function FinalReviewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/final-review' . $this->id);
        $I->amGoingTo('check  FinalReview works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/clear' . $this->id);
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function MyWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/my' . $this->id);
        $I->amGoingTo('check  My works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }

    public function ReviewWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/reviewgoal/review' . $this->id);
        $I->amGoingTo('check  Review works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
