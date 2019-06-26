<?php

class SiteAcceptanceCest
{

    public $id;

    protected $data = [];

    public function _before(AcceptanceTester $I)
    {}

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group guest
     */
    public function Homepage(AcceptanceTester $I)
    {
        $I->wantTo('frontpage works');
        $I->amOnPage('/');
        
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group guest
     */
    public function featuresWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Features');
        $I->canSeeResponseCodeIs(200);
        $I->see('Features', 'h1');
    }

    /**
     *
     * @group guest
     */
    public function pricingWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Pricing');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group guest
     */
    public function demoWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Demo');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group guest
     */
    public function loginWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/');
        $I->click('Login');
        $I->canSeeResponseCodeIs(200);
    }
}

