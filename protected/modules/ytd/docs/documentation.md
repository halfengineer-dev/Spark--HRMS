**YTD (Yearly Tax Deduction)**

1. Must execute console command to add automatically calculated Tax values for the employees.
	Command : php console.php ytd/tax/calculate

2. Employees can see their tax details in section MY -> Ytd.

3. YTD -> SETTING : This model is used to enter setting values like Standard-deduction, Slabs of tax %, SES % charge, etc.

4. Initially tax values are calculated from (Employee's total income - Some standard deductions).

5. Employee has the option to add Deductions(Investments) for the financial year using 'Add Deductions' option in Tax view.

6. If employee has added the deduction values, then the tax is re-calculated i.e. (Employee's total income - Some standard deductions + Employee's investment)

7. Admin and HR-Manager has the access for viewing all employee's investment and taxes.

8. Admin and HR-Manager has the access to view the calculations performed while calculating tax by selecting option 'Calculations' from Tax view.

9. Tax view provides complete Monthly Distribution of Income, Deductions, Investments and Tax to be paid in each month.

10. If Employee has joined company in mid of financial year, then the total income is calculated from the month of joining to the end of financial year (i.e March).

