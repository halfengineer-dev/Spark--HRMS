These are the points to be included and should be checked before releasing a project
-------------------------------------------------------------------------------------

I. Core Functionality & Architecture
    -URL Management: Use TUrlManager for all components.
    -SiteMap Module: Must be enabled.
    -Access Rules: Thoroughly check and validate.
    -Verb Filter: Add verb filters to every action.
    -isAllowed Function: Verify functionality and correctness.
    -deleteRelatedAll: Implement in beforeDelete method of every model.
    -Storage Modules: Use storage modules (e.g., S3 bucket).
    -Setting Modules: Use setting modules to store variables.
    -DB Schema:Validate schema migrations are correct.
    -Docker: Mandatory for all new projects (starting from scratch).
    -Logger Module: Must be enabled.
  
  
II. Security & Input Validation
    -Password Strength Validation
    -Encode Echo Content: Implement encoding to prevent hacking vulnerabilities.
    -Enable CSRF: Protect against Cross-Site Request Forgery.
    -Download Action With File Name: ABSOLUTELY AVOID USING THIS.
    -Input Validation (Ajax): Utilize AJAX validation instead of client-side validation.
    -Output Encoding: Sanitize all user-supplied data before displaying it.
    -File Upload Security: Implement robust file upload security measures (file type validation, size limits, virus scanning).  
    
III. Performance & Optimization (Speed & Efficiency)   
       -Caching:
          Enable caching on the configuration file.
          Ensure caching is implemented in the code.
          Understand the purpose of caching (resource saving, speed).
          Implement Cache Invalidation Strategy.
        -Remove Unused Code & Files:
        -Remove commented code.
        -Remove extra files.
        -Remove unused CSS and JS libraries (e.g., remove unused Slider JS).
        -Minify CSS and JavaScript files.
        -Cross-Loaded Rules: Follow cross-loaded rules (testing by another developer).
        -Debugger: Remove debugger tools from the downbar.
        -Duplicate Queries: Check for and eliminate duplicate queries using debugger tools. 
        
IV. Email & Notifications
     -Email Queue: Implement an email queue system.
     -Admin Registration Notifications: Send an email to the admin upon user registration.
     -Email Templates: Verify email templates are well-designed, readable, and contain appropriate   branding.
     
V. SEO & Metadata   
    -Meta Tags/SEO Module: Verify the module is working correctly.
    -Schema: Validate schema implementation.
    
VI. Deployment & Configuration
    -htaccess Rules: Review and ensure correct configuration.
    -www. and Non-www: Merge both www and non-www versions.
    -Admin Settings: Check and configure admin settings.
    -Login History: Implement login history tracking.
    
VII. Testing & Verification (Quality Assurance)
     -Cross-Loaded Rules: Mandatory testing by another developer; fix all valid findings.
     -Command-Line Data Population: Admin should be able to add thousands of records via command-line for testing.
    -Readme Updates: Update the readme.md file for each existing module.
    
VIII. In-House Project Specifics    
    -Analytics: Implement and configure analytics tracking.
    -Internal Ads: Implement and configure internal advertising.
        
 


Only for Inhouse Projects:
------------

- Analytics.
- Internal Ads.