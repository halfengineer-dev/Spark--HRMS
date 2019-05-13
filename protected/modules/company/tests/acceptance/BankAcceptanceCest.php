<?php
namespace company ;
 
class BankAcceptanceCest 

{
	public $id;
	protected $data = [ ];
	
	public function _data(){
					$this->data['title'] = \Helper::faker()->text(10);
			$this->data['debit_account_no'] = \Helper::faker()->text(10);
			$this->data['swift_code'] = \Helper::faker()->text(10);
			$this->data['ifsc_code'] = \Helper::faker()->text(10);
			$this->data['branch'] = \Helper::faker()->text(10);
			$this->data['address'] = \Helper::faker()->text(10);
			$this->data['type_id'] = 0;
			$this->data['state_id'] = 0;
			$this->data['company_id'] = 1;
	}
	
	public function _before(AcceptanceTester $I) 
	{
			Helper::login($I);
	}
	public function _after(AcceptanceTester $I) {}

	public function IndexWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companybank/index' );
			$I->canSeeResponseCodeIs(200);
			$I->seeElement ( '.grid-view' );
			$this->_data();
	}
	public function AddFormCanBeSubmittedEmpty(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companybank/add' );
			$I->seeElement ( '#bank-form' );
			$I->amGoingTo ( 'add form without credentials' );
			$I->click ( '#bank-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->expectTo ( 'see validations errors' );
			$req = $I->grabMultiple ( '.required' );
			$count = count ( $req );
			$I->seeNumberOfElements ( '.has-error', $count );
	}
	public function AddWorksWithData(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companybank/add' );
			$I->seeElement ( '#bank-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Bank[title]',$this->data['title']);
			$I->fillField ('Bank[debit_account_no]',$this->data['debit_account_no']);
			$I->fillField ('Bank[swift_code]',$this->data['swift_code']);
			$I->fillField ('Bank[ifsc_code]',$this->data['ifsc_code']);
			$I->fillField ('Bank[branch]',$this->data['branch']);
			$I->fillField ('Bank[address]',$this->data['address']);
			$I->selectOption ('Bank[type_id]',$this->data['type_id']);
			$I->selectOption ('Bank[state_id]',$this->data['state_id']);
			$I->fillField ('Bank[company_id]',$this->data['company_id']);
			$I->click ( '#bank-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#bank-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
			$I->seeElement ( '.table-bordered');
			$this->id = $I->grabFromCurrentUrl ( '/[=\/](\d+)/' );
	}
	
	public function ViewWorks(AcceptanceTester $I) 
	{
			$I->amOnPage ( '/companybank/' . $this->id );
			$I->amGoingTo ( 'View bank details' );
			$I->canSeeResponseCodeIs(200);
			$I->see ( array_key_exists('title',$this->data)?$this->data['title']:'', 'h1' );
			$I->seeElement ( '.table-bordered');
	}
	public function UpdateWorks(AcceptanceTester $I) 
{
			$I->amOnPage ( '/companybank/update/'. $this->id  );
			$I->seeElement ( '#bank-form' );
			$I->amGoingTo ( 'add form with right data' );
			
			$I->fillField ('Bank[title]',$this->data['title']);
			$I->fillField ('Bank[debit_account_no]',$this->data['debit_account_no']);
			$I->fillField ('Bank[swift_code]',$this->data['swift_code']);
			$I->fillField ('Bank[ifsc_code]',$this->data['ifsc_code']);
			$I->fillField ('Bank[branch]',$this->data['branch']);
			$I->fillField ('Bank[address]',$this->data['address']);
			$I->selectOption ('Bank[type_id]',$this->data['type_id']);
			$I->selectOption ('Bank[state_id]',$this->data['state_id']);
			$I->fillField ('Bank[company_id]',$this->data['company_id']);
			$I->click ( '#bank-form-submit' );
			$I->canSeeResponseCodeIs(200);
			$I->dontseeElement ( '#bank-form' );
			$I->see (array_key_exists('title',$this->data)?$this->data['title']:'', 'h1'  );
		$I->seeElement ( '.table-bordered');
	}
	public function DeleteWorks(AcceptanceTester $I) 
	{
		$I->sendAjaxPostRequest ( '/companybank/delete/' . $this->id );
			$I->expectTo ( 'delete bank works' );
			$I->amOnPage ( '/companybank/' . $this->id );
			$I->canSeeResponseCodeIs(404);
	}
	
		
	public function ClearWorks(AcceptanceTester $I) 
	{
		$I->amOnPage ( '/companybank/clear' . $this->id );
		$I->amGoingTo ( 'check  Clear works ' );
		$I->canSeeResponseCodeIs(200);
		//$I->see ( 'title', 'h1' );
	}
	
	
}
