# Implementation Plan: Admin Dashboard Backend

## Overview

This implementation plan breaks down the Laravel 12 admin dashboard backend into discrete, incremental steps. Each task builds on previous work, with testing integrated throughout to catch errors early. The plan follows a progressive approach: authentication → database → core features → advanced features → polish.

**Implementation Language**: PHP with Laravel 12 framework

## Tasks

- [x] 1. Install and configure Laravel Breeze authentication
  - Run `composer require laravel/breeze --dev`
  - Execute `php artisan breeze:install blade`
  - Run `npm install && npm run build`
  - Execute `php artisan migrate`
  - Test login/logout functionality works
  - _Requirements: 1.1, 1.2, 1.3, 1.4_

- [x] 2. Set up database schema and models
  - [x] 2.1 Create users table migration with role field
    - Add role enum column ('admin', 'staff')
    - Add indexes for email and role
    - _Requirements: 13.1, 2.1_
  
  - [x] 2.2 Create landing_pages table migration
    - Columns: id, title, slug, content, meta_description, published_at, timestamps
    - Add unique constraint on slug
    - Add indexes on slug and published_at
    - _Requirements: 13.2_
  
  - [x] 2.3 Create leads table migration
    - Columns: id, name, email, phone, message, status, component_status, timestamps
    - Status enum: pending, accepted, rejected
    - Add indexes on status, email, created_at
    - _Requirements: 13.3, 4.1, 4.2_
  
  - [x] 2.4 Create berita table migration
    - Columns: id, title, slug, content, author_id, image_path, published_at, timestamps
    - Foreign key: author_id references users(id)
    - Add indexes on slug, author_id, published_at
    - _Requirements: 13.4_
  
  - [x] 2.5 Create chatbot_ai_logs table migration
    - Columns: id, user_identifier, query, response, metadata (JSON), timestamps
    - Add indexes on user_identifier and created_at
    - _Requirements: 13.5, 7.1_
  
  - [x] 2.6 Create chatbot_wa_logs table migration
    - Columns: id, phone_number, message, response, status, timestamps
    - Status enum: sent, delivered, read, failed
    - Add indexes on phone_number, status, created_at
    - _Requirements: 13.6, 8.1_
  
  - [x] 2.7 Create status_histories table migration
    - Columns: id, model_type, model_id, field, old_value, new_value, user_id, created_at
    - Polymorphic relationship columns
    - Foreign key: user_id references users(id)
    - Composite index on model_type and model_id
    - _Requirements: 15.3_


  - [x] 2.8 Create Eloquent models with relationships
    - User model with isAdmin() and isStaff() methods
    - LandingPage model with published scope
    - Lead model with status scopes and search scope
    - Berita model with author relationship
    - ChatbotAILog and ChatbotWALog models with scopes
    - StatusHistory model with polymorphic relationship
    - _Requirements: 13.7_

  - [x] 2.9 Create model factories for testing
    - UserFactory with admin and staff states
    - LandingPageFactory
    - LeadFactory with status states
    - BeritaFactory
    - ChatbotAILogFactory and ChatbotWALogFactory
    - _Requirements: Testing Strategy_

  - [ ]* 2.10 Write property test for timestamp preservation
    - **Property 7: Updates preserve creation timestamp**
    - **Validates: Requirements 3.3, 5.3**

- [x] 3. Implement authorization middleware and enums
  - [x] 3.1 Create UserRole enum
    - Define Admin and Staff cases
    - _Requirements: 2.1_
  
  - [x] 3.2 Create LeadStatus enum
    - Define Pending, Accepted, Rejected cases
    - _Requirements: 4.2_
  
  - [x] 3.3 Create EnsureUserIsAdmin middleware
    - Check if user role is admin
    - Return 403 if not authorized
    - _Requirements: 2.2, 2.4_
  
  - [x] 3.4 Create EnsureUserIsStaff middleware
    - Check if user role is admin or staff
    - Return 403 if not authorized
    - _Requirements: 2.2_
  
  - [x] 3.5 Register middleware aliases in bootstrap/app.php
    - Add 'admin' and 'staff' aliases
    - _Requirements: 2.2_

  - [ ]* 3.6 Write property tests for authorization
    - **Property 4: Role-based access control**
    - **Property 5: Admin universal access**
    - **Validates: Requirements 2.2, 2.4, 2.5**

- [ ] 4. Create admin layout and navigation
  - [x] 4.1 Create admin layout blade template (app.blade.php)
    - Header with logo and user menu
    - Sidebar navigation with menu items
    - Main content area
    - Flash message display area
    - Include Tailwind CSS and Alpine.js
    - _Requirements: 11.1, 11.2_
  
  - [x] 4.2 Implement sidebar navigation component
    - Dashboard link
    - Landing CMS link
    - Leads & Inbox link
    - Manajemen Berita link
    - Manajemen Akun link (admin only)
    - Chatbot dropdown with AI and WA sub-links
    - Use Alpine.js for dropdown functionality
    - _Requirements: 11.1_
  
  - [~] 4.3 Create reusable Blade components
    - data-table component with sortable columns
    - status-badge component with color coding
    - action-buttons component (Edit, Delete, Revert)
    - notification component for flash messages
    - _Requirements: 11.3, 11.4, 11.5, 11.6_
  
  - [~] 4.4 Configure Tailwind CSS with custom colors
    - Add status colors: accepted (green), pending (yellow), rejected (grey)
    - Add action button colors
    - _Requirements: 11.2_

- [ ] 5. Implement dashboard controller and view
  - [~] 5.1 Create DashboardController
    - index() method to display overview statistics
    - Query aggregate data: total leads, pending leads, recent berita
    - Return view with statistics
    - _Requirements: Requirement 1_
  
  - [~] 5.2 Create dashboard blade view
    - Display statistics cards
    - Show recent activity
    - Use admin layout
    - _Requirements: 11.1_

- [ ] 6. Implement Landing Page management
  - [~] 6.1 Create LandingPageController with CRUD methods
    - index() with search and filter
    - create() and store() with validation
    - edit() and update()
    - destroy()
    - _Requirements: 3.1, 3.2, 3.4_
  
  - [~] 6.2 Create landing page views
    - index.blade.php with data table
    - create.blade.php and edit.blade.php with forms
    - Include search functionality
    - _Requirements: 3.5, 9.1_
  
  - [~] 6.3 Implement form validation for landing pages
    - Required: title, slug, content
    - Unique: slug
    - Optional: meta_description, published_at
    - _Requirements: 12.1, 12.3_

  - [ ]* 6.4 Write property tests for landing page operations
    - **Property 6: Landing page creation persists data**
    - **Property 8: Deletion removes record**
    - **Validates: Requirements 3.2, 3.4**

  - [ ]* 6.5 Write unit tests for landing page edge cases
    - Test duplicate slug rejection
    - Test slug generation from title
    - Test published scope filtering
    - _Requirements: 3.2, 3.5_

- [ ] 7. Checkpoint - Ensure all tests pass
  - Run all tests created so far
  - Verify landing page CRUD works in browser
  - Ask the user if questions arise

- [ ] 8. Implement Lead management with status transitions
  - [~] 8.1 Create StatusTransitionService
    - logTransition() method to create status history records
    - getPreviousStatus() method to retrieve last status
    - isValidTransition() method (all transitions allowed for this system)
    - _Requirements: 15.1, 15.3_
  
  - [~] 8.2 Create LeadService
    - updateStatus() method with logging
    - revertStatus() method using status history
    - bulkUpdateStatus() method for bulk operations
    - _Requirements: 4.3, 4.4, 4.6, 15.2_
  
  - [~] 8.3 Create LeadController
    - index() with status filter, search, date range filter
    - show() to display lead details
    - update() for status changes
    - destroy() for deletion
    - bulkUpdateStatus() for bulk operations
    - revert() to restore previous status
    - _Requirements: 4.3, 4.4, 4.5, 4.6, 15.2_
  
  - [~] 8.4 Create lead views
    - index.blade.php with filterable data table
    - show.blade.php for lead details
    - Include bulk selection checkboxes
    - Status filter dropdown
    - Search bar for name/email
    - Date range filter
    - _Requirements: 4.5, 4.7, 9.3, 10.1_
  
  - [~] 8.5 Implement status badge rendering
    - Green badge for accepted
    - Yellow badge for pending
    - Grey badge for rejected
    - _Requirements: 4.7_

  - [ ]* 8.6 Write property tests for lead management
    - **Property 10: Status transitions are logged**
    - **Property 11: Lead search matches fields**
    - **Property 12: Bulk operations affect all selected**
    - **Property 13: Status badges render correctly**
    - **Property 38: Status revert restores previous**
    - **Validates: Requirements 4.3, 4.4, 4.5, 4.6, 4.7, 15.2, 15.3**

  - [ ]* 8.7 Write unit tests for lead service
    - Test status transition logging
    - Test revert with no history
    - Test bulk update with partial failures
    - _Requirements: 4.3, 15.2_

- [ ] 9. Implement Berita (news/article) management
  - [~] 9.1 Create BeritaController with CRUD methods
    - index() with search and publication status filter
    - create() and store() with image upload
    - edit() and update()
    - destroy()
    - _Requirements: 5.1, 5.2, 5.4_
  
  - [~] 9.2 Create berita views
    - index.blade.php with sortable data table
    - create.blade.php and edit.blade.php with forms
    - Image upload field
    - Publication status filter
    - _Requirements: 5.4, 5.5_
  
  - [~] 9.3 Implement form validation for berita
    - Required: title, slug, content
    - Unique: slug
    - Image: jpeg, png, jpg, webp, max 2MB
    - Optional: published_at
    - _Requirements: 12.1, 12.3_
  
  - [~] 9.4 Handle image uploads
    - Store in storage/app/public/berita
    - Create symbolic link: php artisan storage:link
    - Validate file type and size
    - _Requirements: 5.2_

  - [ ]* 9.5 Write property tests for berita operations
    - **Property 9: Berita creation stores required fields**
    - **Property 14: Publication status filter**
    - **Property 15: Table sorting by column**
    - **Validates: Requirements 5.2, 5.4, 5.5**

  - [ ]* 9.6 Write unit tests for berita
    - Test image upload handling
    - Test slug auto-generation
    - Test published scope
    - _Requirements: 5.2, 5.4_

- [ ] 10. Checkpoint - Ensure all tests pass
  - Run all tests
  - Verify lead and berita management in browser
  - Ask the user if questions arise

- [ ] 11. Implement staff account management
  - [~] 11.1 Create StaffController with CRUD methods
    - index() with search
    - create() and store() with password hashing
    - edit() and update()
    - destroy() with last admin protection
    - Apply admin middleware to all routes
    - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.6_
  
  - [~] 11.2 Create staff account views
    - index.blade.php with searchable data table
    - create.blade.php and edit.blade.php with forms
    - Display name, email, role, status columns
    - _Requirements: 6.5_
  
  - [~] 11.3 Implement form validation for staff accounts
    - Required: name, email, password (creation), role
    - Email format validation
    - Password minimum 8 characters with confirmation
    - Password optional on update
    - _Requirements: 6.2, 12.2, 12.5_
  
  - [~] 11.4 Implement last admin protection logic
    - Check if deleting user is the only admin
    - Prevent deletion with error message
    - _Requirements: 6.6_

  - [ ]* 11.5 Write property tests for staff management
    - **Property 24: Staff creation requires fields**
    - **Property 25: Staff updates allow field modification**
    - **Property 26: Passwords are hashed**
    - **Property 27: Staff search functionality**
    - **Validates: Requirements 6.2, 6.3, 6.4, 6.5**

  - [ ]* 11.6 Write unit test for last admin protection
    - **Property 28: Last admin protection (Edge Case)**
    - Test cannot delete only remaining admin
    - Test can delete admin when multiple exist
    - **Validates: Requirements 6.6**

- [ ] 12. Implement chatbot log monitoring
  - [~] 12.1 Create ChatbotAIController
    - index() with date range filter and search
    - show() for detailed log view
    - destroy() for admin-only log deletion
    - _Requirements: 7.2, 7.3, 7.4_
  
  - [~] 12.2 Create ChatbotWAController
    - index() with date range filter, status filter, and search
    - show() for detailed log view
    - destroy() for admin-only log deletion
    - _Requirements: 8.2, 8.3, 8.4_
  
  - [~] 12.3 Create chatbot log views
    - ai/index.blade.php and wa/index.blade.php
    - Filterable data tables with pagination
    - Date range picker
    - Search functionality
    - _Requirements: 7.3, 7.4, 8.3, 8.4_

  - [ ]* 12.4 Write property tests for chatbot logs
    - **Property 16: Date range filtering**
    - **Property 17: Log search functionality**
    - **Property 18: Pagination correctness**
    - **Validates: Requirements 7.3, 7.4, 7.5, 8.3, 8.4, 8.5**

  - [ ]* 12.5 Write unit tests for log pagination
    - Test page size enforcement (25 per page)
    - Test last page partial records
    - Test pagination controls display
    - _Requirements: 7.5, 8.5, 14.4_

- [ ] 13. Implement global search and filter functionality
  - [~] 13.1 Add search scopes to all models
    - Implement scopeSearch() for each model
    - Search across relevant fields
    - Case-insensitive matching
    - _Requirements: 9.1_
  
  - [~] 13.2 Implement filter functionality in controllers
    - Apply filters from request parameters
    - Combine multiple filters with AND logic
    - Provide clear/reset filter option
    - _Requirements: 9.3, 9.4, 9.5_
  
  - [~] 13.3 Add filter UI components to views
    - Filter dropdown menus
    - Clear filters button
    - Display active filters
    - _Requirements: 9.5_

  - [ ]* 13.4 Write property tests for search and filters
    - **Property 19: Search across modules**
    - **Property 20: Filter criteria matching**
    - **Property 21: Multiple filters combine with AND**
    - **Property 22: Clear filters resets state**
    - **Validates: Requirements 9.1, 9.3, 9.4, 9.5**

- [ ] 14. Implement bulk operations
  - [~] 14.1 Add bulk selection JavaScript
    - Individual record checkboxes
    - Select-all checkbox functionality
    - Track selected record IDs
    - _Requirements: 10.1, 10.2_
  
  - [~] 14.2 Implement bulk action handlers
    - Bulk status update for leads
    - Bulk delete with confirmation
    - Apply to selected records only
    - _Requirements: 10.3, 10.4_
  
  - [~] 14.3 Add bulk action UI to data tables
    - Bulk action dropdown
    - Apply button
    - Confirmation modal for destructive actions
    - _Requirements: 10.5_

  - [ ]* 14.4 Write property tests for bulk operations
    - **Property 23: Select all selects visible**
    - Verify bulk operations affect only selected records (covered by Property 12)
    - **Validates: Requirements 10.2, 10.3**

- [ ] 15. Implement sorting functionality
  - [~] 15.1 Add sorting logic to controllers
    - Accept sort column and direction parameters
    - Apply to query builder
    - Toggle direction on repeated clicks
    - _Requirements: 14.2, 14.3_
  
  - [~] 15.2 Add sortable headers to data tables
    - Clickable column headers
    - Display sort direction indicator (↑↓)
    - Update URL parameters
    - _Requirements: 5.5, 11.3_

  - [ ]* 15.3 Write property test for sorting
    - **Property 15: Table sorting by column** (already covered in 9.5)
    - Verify ascending and descending order
    - **Validates: Requirements 5.5, 11.3, 14.2, 14.3**

- [ ] 16. Implement notification system
  - [~] 16.1 Add flash message handling
    - Success messages after create/update/delete
    - Error messages on failures
    - Validation error display
    - _Requirements: 11.5, 11.6_
  
  - [~] 16.2 Create notification component
    - Success notification style (green)
    - Error notification style (red)
    - Warning notification style (yellow)
    - Auto-dismiss after 5 seconds
    - _Requirements: 11.5, 11.6_

  - [ ]* 16.3 Write property tests for notifications
    - **Property 29: Success notifications display**
    - **Property 30: Error notifications display**
    - **Validates: Requirements 11.5, 11.6**

- [ ] 17. Implement comprehensive validation
  - [~] 17.1 Add validation to all form submissions
    - Client-side validation with Alpine.js
    - Server-side validation in controllers
    - Display inline error messages
    - _Requirements: 12.1, 12.4_
  
  - [~] 17.2 Create form request classes
    - StoreLandingPageRequest
    - StoreLeadRequest
    - StoreBeritaRequest
    - StoreUserRequest
    - Centralize validation rules
    - _Requirements: 12.1_

  - [ ]* 17.3 Write property tests for validation
    - **Property 31: Invalid form data rejected**
    - **Property 32: Email format validation**
    - **Property 33: Required fields enforcement**
    - **Property 34: Validation errors display inline**
    - **Property 35: Password strength validation**
    - **Validates: Requirements 12.1, 12.2, 12.3, 12.4, 12.5**

- [ ] 18. Add authentication property tests
  - [ ]* 18.1 Write authentication property tests
    - **Property 1: Valid credentials grant access**
    - **Property 2: Invalid credentials are rejected**
    - **Property 3: Logout terminates session**
    - **Validates: Requirements 1.2, 1.3, 1.4**

- [ ] 19. Implement record count display
  - [~] 19.1 Add record count to pagination
    - Display "Showing X-Y of Z records"
    - Calculate correct range for current page
    - _Requirements: 14.5_

  - [ ]* 19.2 Write property test for record counts
    - **Property 36: Record count accuracy**
    - Verify count display matches actual records
    - **Validates: Requirements 14.5**

- [ ] 20. Add database seeders
  - [~] 20.1 Create DatabaseSeeder
    - Seed admin user
    - Seed staff users
    - Seed sample landing pages
    - Seed sample leads with various statuses
    - Seed sample berita
    - Seed sample chatbot logs
    - _Requirements: Testing Strategy_

- [ ] 21. Implement error handling
  - [~] 21.1 Add try-catch blocks to controllers
    - Handle database exceptions
    - Handle file upload errors
    - Handle validation exceptions
    - Log errors appropriately
    - _Requirements: Error Handling section_
  
  - [~] 21.2 Create custom error pages
    - 403 Forbidden page
    - 404 Not Found page
    - 500 Server Error page
    - _Requirements: Error Handling section_

- [ ] 22. Add rate limiting
  - [~] 22.1 Apply rate limiting to login route
    - Limit to 5 attempts per minute
    - Display appropriate error message
    - _Requirements: Security Considerations_

- [ ] 23. Optimize database queries
  - [~] 23.1 Add eager loading to prevent N+1 queries
    - Load author relationship for berita
    - Load user relationship for status history
    - _Requirements: Performance Optimization section_
  
  - [~] 23.2 Add database query logging in development
    - Enable query log
    - Display query count on pages
    - Identify slow queries
    - _Requirements: Performance Optimization section_

- [ ] 24. Create routes and register middleware
  - [~] 24.1 Define all admin routes in web.php
    - Dashboard route
    - Resource routes for all modules
    - Custom routes for bulk actions, revert
    - Apply auth middleware to all admin routes
    - Apply admin middleware to staff management routes
    - _Requirements: 1.5, 2.2_

- [ ] 25. Final testing and verification
  - [ ]* 25.1 Run full property-based test suite
    - Execute all property tests with 100+ iterations
    - Verify all properties pass
    - _Requirements: All testable requirements_
  
  - [ ]* 25.2 Run full unit test suite
    - Execute all unit tests
    - Verify edge cases covered
    - _Requirements: Testing Strategy_
  
  - [ ]* 25.3 Run browser tests with Laravel Dusk (optional)
    - Test full authentication flow
    - Test data table interactions
    - Test form submissions
    - _Requirements: Testing Strategy_

- [ ] 26. Final checkpoint - Ensure all tests pass
  - Verify all tests pass
  - Test complete user flows in browser
  - Check responsive design
  - Verify all requirements satisfied
  - Ask the user for final review

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP delivery
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation throughout implementation
- Property tests validate universal correctness properties across randomized inputs
- Unit tests validate specific examples, edge cases, and integration points
- Install Laravel Breeze before starting other tasks
- Migrations should be run after each database-related task
- Frontend testing with Dusk requires ChromeDriver installation
