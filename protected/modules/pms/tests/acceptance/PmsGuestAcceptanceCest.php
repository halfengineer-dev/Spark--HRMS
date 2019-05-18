<?php
namespace pms;

use AcceptanceTester;

class PmsGuestAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _before(AcceptanceTester $I)
    {}

    public function _after(AcceptanceTester $I)
    {}

    /**
     *
     * @group admin
     * @group manager
     * @group guest
     */
    public function AccessWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/pms');
        $I->wantTo(' PMS is accessible to Guest User works');
        $I->canSeeResponseCodeIs(200);
    }
}
