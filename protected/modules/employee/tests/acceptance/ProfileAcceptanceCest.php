<?php
namespace employee;

use AcceptanceTester;

class ProfileAcceptanceCest

{

    public $id;

    protected $data = [];

    public function _data()
    {
        $this->data['full_name'] = \Helper::faker()->name;
        $this->data['designation_id'] = 1;
        $this->data['job_description'] = \Helper::faker()->text;
        $this->data['joining_date'] = date("Y-m-d");
        /* $this->data['emp_code'] = \Helper::faker()->text(10); */
        /* $this->data['profile_image'] = \Helper::faker()->text(10); */
        $this->data['contact_no'] = \Helper::faker()->PhoneNumber(10);
        /* $this->data['private_email'] = \Helper::faker()->text(10); */
        $this->data['date_of_birth'] = date("Y-m-d");
        $this->data['gender_type_id'] = 0;
        $this->data['matrial_type_id'] = 0;
        // $this->data['notice_period_days'] = \Helper::faker()->text(10);
        /* $this->data['exit_date'] = 2019-06-25 16:41:21; */
        /* $this->data['alternate_contact'] = \Helper::faker()->text(10); */
        // $this->data['time_tracking_required'] = \Helper::faker()->text(10);
        /* $this->data['working_in_night_shift'] = \Helper::faker()->boolean; */
        $this->data['working_hours'] = 0;
        $this->data['email'] = \Helper::faker()->email;
        $this->data['type_id'] = 0;
        $this->data['state_id'] = 1;
        $this->data['company_id'] = 1;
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
        $I->amOnPage('/employee/profile/index');
        $I->canSeeResponseCodeIs(200);
        $I->seeElement('.grid-view');
        $this->_data();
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
        $I->fillField('User[full_name]', $this->data['full_name']);
        $I->fillField('User[email]', $this->data['email']);
        $I->selectOption('User[role_id]', 3);
        $I->selectOption('User[state_id]', 1);
        $I->click('#user-form-submit');
        $I->dontseeElement('#user-form');
        $this->data['user_id'] = $I->grabFromCurrentUrl('/[=\/](\d+)/');
    }

    /**
     *
     * @group admin
     */
    public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/profile/add/'. $this->data['user_id']);
        $I->seeElement('#profile-form');
        $I->amGoingTo('add form without credentials');
        $I->click('#profile-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->expectTo('see validations errors');
        $req = $I->grabMultiple('.required');
        $count = count($req) - 2;
        $I->seeNumberOfElements('.has-error', $count);
    }

    /**
     *
     * @group admin
     */
    public function AddWorksWithData(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/profile/add/' . $this->data['user_id']);
        $I->seeElement('#profile-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Profile[full_name]', $this->data['full_name']);
        $I->selectOption('Profile[designation_id]', $this->data['designation_id']);
        $I->fillField('Profile[job_description]', $this->data['job_description']);
        $I->fillField('Profile[joining_date]', $this->data['joining_date']);
        /* $I->fillField ('Profile[emp_code]',$this->data['emp_code']); */
        /* $I->fillField ('Profile[profile_image]',$this->data['profile_image']); */
        $I->fillField('Profile[contact_no]', $this->data['contact_no']);
        /* $I->fillField ('Profile[private_email]',$this->data['private_email']); */
        $I->fillField('Profile[date_of_birth]', $this->data['date_of_birth']);
        $I->selectOption('Profile[gender_type_id]', $this->data['gender_type_id']);
        $I->selectOption('Profile[matrial_type_id]', $this->data['matrial_type_id']);
        // $I->fillField('Profile[notice_period_days]', $this->data['notice_period_days']);
        /* $I->fillField ('Profile[exit_date]',$this->data['exit_date']); */
        /* $I->fillField ('Profile[alternate_contact]',$this->data['alternate_contact']); */
        // $I->fillField('Profile[time_tracking_required]', $this->data['time_tracking_required']);
        /* $I->fillField ('Profile[working_in_night_shift]',$this->data['working_in_night_shift']); */
        $I->selectOption('Profile[working_hours]', $this->data['working_hours']);
        /* $I->fillField ('Profile[resume_id]',$this->data['resume_id']); */
        // $I->selectOption('Profile[type_id]', $this->data['type_id']);
        $I->selectOption('Profile[state_id]', $this->data['state_id']);
        $I->selectOption('Profile[company_id]', $this->data['company_id']);
        $I->click('#profile-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#profile-form');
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
        // $I->amOnPage('/employee/profile/' . $this->id);
        $I->amOnPage('/employee/' . $this->id . '/' . $this->data['full_name']);
        $I->amGoingTo('View profile details');
        $I->canSeeResponseCodeIs(200);
        // $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function UpdateWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/profile/update/' . $this->id . '/' . $this->data['full_name']);
        $I->seeElement('#profile-form');
        $I->amGoingTo('add form with right data');
        
        $I->fillField('Profile[full_name]', $this->data['full_name']);
        $I->selectOption('Profile[designation_id]', $this->data['designation_id']);
        $I->fillField('Profile[job_description]', $this->data['job_description']);
        $I->fillField('Profile[joining_date]', $this->data['joining_date']);
        /* $I->fillField ('Profile[emp_code]',$this->data['emp_code']); */
        /* $I->fillField ('Profile[profile_image]',$this->data['profile_image']); */
        $I->fillField('Profile[contact_no]', $this->data['contact_no']);
        /* $I->fillField ('Profile[private_email]',$this->data['private_email']); */
        $I->fillField('Profile[date_of_birth]', $this->data['date_of_birth']);
        $I->selectOption('Profile[gender_type_id]', $this->data['gender_type_id']);
        $I->selectOption('Profile[matrial_type_id]', $this->data['matrial_type_id']);
        // $I->fillField('Profile[notice_period_days]', $this->data['notice_period_days']);
        /* $I->fillField ('Profile[exit_date]',$this->data['exit_date']); */
        /* $I->fillField ('Profile[alternate_contact]',$this->data['alternate_contact']); */
        // $I->fillField('Profile[time_tracking_required]', $this->data['time_tracking_required']);
        /* $I->fillField ('Profile[working_in_night_shift]',$this->data['working_in_night_shift']); */
        $I->selectOption('Profile[working_hours]', $this->data['working_hours']);
        /* $I->fillField ('Profile[resume_id]',$this->data['resume_id']); */
        // $I->selectOption('Profile[type_id]', $this->data['type_id']);
        $I->selectOption('Profile[state_id]', $this->data['state_id']);
        $I->selectOption('Profile[company_id]', $this->data['company_id']);
        $I->click('#profile-form-submit');
        $I->canSeeResponseCodeIs(200);
        $I->dontseeElement('#profile-form');
        // $I->see(array_key_exists('title', $this->data) ? $this->data['title'] : '', 'h1');
        $I->seeElement('.table-bordered');
    }

    /**
     *
     * @group admin
     */
    public function AddressWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/address/add/' . $this->id);
        $I->amGoingTo('address works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function AttributeWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/attributes/add/' . $this->id);
        $I->amGoingTo('attribute works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function AwardWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/award/add/' . $this->id);
        $I->amGoingTo('award works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function BankWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/bank/add/' . $this->id);
        $I->amGoingTo('bank works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function DocumentWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/document/add/' . $this->id);
        $I->amGoingTo('document works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function EducationWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/education/add/' . $this->id);
        $I->amGoingTo('check education works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function FamilyWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/family/add/' . $this->id);
        $I->amGoingTo('check family works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function FitnessWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/fitness/add/' . $this->id);
        $I->amGoingTo('check fitness works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function HealthCardWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/health-card/add/' . $this->id);
        $I->amGoingTo('check health card works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function IdentityWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/identity/add/' . $this->id);
        $I->amGoingTo('check identity works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function ReferenceWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/reference/add/' . $this->id);
        $I->amGoingTo('check reference works ');
        $I->canSeeResponseCodeIs(200);
    }

    /**
     *
     * @group admin
     */
    public function RelieveWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/relieve/add/' . $this->id);
        $I->amGoingTo('check relieve works ');
        $I->canSeeResponseCodeIs(200);
    }

    public function DeleteWorks(AcceptanceTester $I)
    {
        $I->sendAjaxPostRequest('/employee/profile/delete/' . $this->id);
        $I->expectTo('delete profile works');
        $I->amOnPage('/employee/profile/'.$this->id);
        $I->canSeeResponseCodeIs(404);
    }

    public function ClearWorks(AcceptanceTester $I)
    {
        $I->amOnPage('/employee/profile/clear');
        $I->amGoingTo('check  Clear works ');
        $I->canSeeResponseCodeIs(200);
        // $I->see ( 'title', 'h1' );
    }
}
