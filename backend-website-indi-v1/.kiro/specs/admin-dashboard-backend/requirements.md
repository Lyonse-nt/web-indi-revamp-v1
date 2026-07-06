# Requirements Document: Admin Dashboard Backend

## Introduction

This document specifies the requirements for a Laravel 12 admin dashboard backend system. The system provides comprehensive content management, lead tracking, news management, staff account management, and chatbot monitoring capabilities. The backend serves as a standalone admin panel with authentication and role-based access control, utilizing Laravel Breeze for authentication and MySQL for data persistence.

## Glossary

- **System**: The Laravel 12 admin dashboard backend application
- **Admin**: A user with full access to all system features
- **Staff**: A user with limited access based on role permissions (petugas)
- **Lead**: A potential customer inquiry with contact information and status tracking
- **Landing_Page**: A content-managed page for the public-facing website
- **Berita**: News or article content managed through the system
- **Chatbot_AI_Log**: A record of AI chatbot interactions
- **Chatbot_WA_Log**: A record of WhatsApp chatbot interactions
- **Status**: An enum value representing the state of a record (accepted, pending, rejected)
- **Component_Status**: A supplementary status field for leads
- **Breeze**: Laravel's authentication scaffolding package
- **Blade**: Laravel's templating engine
- **CRUD**: Create, Read, Update, Delete operations

## Requirements

### Requirement 1: User Authentication

**User Story:** As a staff member, I want to securely log in to the admin dashboard, so that I can access administrative features.

#### Acceptance Criteria

1. THE System SHALL use Laravel Breeze for authentication scaffolding
2. WHEN a user submits valid credentials, THE System SHALL authenticate the user and grant access to the dashboard
3. WHEN a user submits invalid credentials, THE System SHALL reject authentication and display an error message
4. WHEN an authenticated user logs out, THE System SHALL terminate the session and redirect to the login page
5. THE System SHALL protect all admin routes with authentication middleware

### Requirement 2: Role-Based Authorization

**User Story:** As an admin, I want to control access levels for different staff members, so that I can ensure appropriate permissions.

#### Acceptance Criteria

1. THE System SHALL support two user roles: admin and staff
2. WHEN a user attempts to access a protected resource, THE System SHALL verify the user's role permissions
3. THE System SHALL store user role information in the users table
4. WHEN an unauthorized user attempts to access a resource, THE System SHALL deny access and display an appropriate message
5. THE System SHALL allow admins to access all system features

### Requirement 3: Landing Page Content Management

**User Story:** As an admin, I want to manage landing page content, so that I can control the public-facing website content.

#### Acceptance Criteria

1. THE System SHALL provide CRUD operations for Landing_Page records
2. WHEN an admin creates a Landing_Page, THE System SHALL store it in the database with a timestamp
3. WHEN an admin updates a Landing_Page, THE System SHALL preserve the original creation timestamp
4. WHEN an admin deletes a Landing_Page, THE System SHALL remove it from the database
5. THE System SHALL display all Landing_Page records in a searchable data table

### Requirement 4: Lead Management

**User Story:** As an admin, I want to manage leads and track their status, so that I can follow up on potential customer inquiries.

#### Acceptance Criteria

1. THE System SHALL store Lead records with name, email, status, and component_status fields
2. THE System SHALL support status values: accepted, pending, rejected
3. WHEN an admin changes a Lead status from pending to accepted, THE System SHALL update the record and log the timestamp
4. WHEN an admin changes a Lead status from pending to rejected, THE System SHALL update the record and log the timestamp
5. THE System SHALL provide search functionality across Lead name and email fields
6. THE System SHALL allow bulk selection and status updates for multiple Lead records
7. THE System SHALL display Lead status with color coding: accepted (green), pending (yellow), rejected (grey)

### Requirement 5: News/Article Management (Berita)

**User Story:** As an admin, I want to manage news articles, so that I can publish content updates.

#### Acceptance Criteria

1. THE System SHALL provide CRUD operations for Berita records
2. WHEN an admin creates a Berita record, THE System SHALL store it with title, content, author, and publication date
3. WHEN an admin updates a Berita record, THE System SHALL preserve the original creation metadata
4. THE System SHALL allow filtering Berita records by publication status
5. THE System SHALL display Berita records in a sortable data table

### Requirement 6: Staff Account Management

**User Story:** As an admin, I want to manage staff accounts (petugas), so that I can control who has access to the system.

#### Acceptance Criteria

1. THE System SHALL provide CRUD operations for staff user accounts
2. WHEN an admin creates a staff account, THE System SHALL require name, email, password, and role
3. WHEN an admin updates a staff account, THE System SHALL allow modification of name, email, and role
4. THE System SHALL hash all passwords before storing them in the database
5. THE System SHALL display all staff accounts in a searchable data table with name, email, role, and status columns
6. WHEN an admin deletes a staff account, THE System SHALL prevent the deletion if the account is the only admin

### Requirement 7: Chatbot AI Monitoring

**User Story:** As an admin, I want to view AI chatbot logs and configuration, so that I can monitor chatbot performance.

#### Acceptance Criteria

1. THE System SHALL store Chatbot_AI_Log records with timestamp, user identifier, query, response, and metadata
2. THE System SHALL display Chatbot_AI_Log records in a filterable data table
3. THE System SHALL allow filtering logs by date range
4. THE System SHALL allow searching logs by user identifier or query content
5. THE System SHALL provide pagination for Chatbot_AI_Log records

### Requirement 8: Chatbot WhatsApp Monitoring

**User Story:** As an admin, I want to view WhatsApp chatbot logs and configuration, so that I can monitor WhatsApp integration performance.

#### Acceptance Criteria

1. THE System SHALL store Chatbot_WA_Log records with timestamp, phone number, message, response, and status
2. THE System SHALL display Chatbot_WA_Log records in a filterable data table
3. THE System SHALL allow filtering logs by date range and status
4. THE System SHALL allow searching logs by phone number or message content
5. THE System SHALL provide pagination for Chatbot_WA_Log records

### Requirement 9: Search and Filter Functionality

**User Story:** As an admin, I want to search and filter records across all modules, so that I can quickly find specific information.

#### Acceptance Criteria

1. WHEN an admin enters a search query, THE System SHALL search across relevant fields for the current module
2. THE System SHALL display search results in real-time or on form submission
3. WHEN an admin applies a filter, THE System SHALL display only records matching the filter criteria
4. THE System SHALL allow combining multiple filters simultaneously
5. THE System SHALL provide a clear filter button to reset all filters

### Requirement 10: Bulk Operations

**User Story:** As an admin, I want to perform actions on multiple records at once, so that I can manage data efficiently.

#### Acceptance Criteria

1. THE System SHALL provide checkboxes for selecting multiple records in data tables
2. THE System SHALL provide a "select all" checkbox for selecting all visible records
3. WHEN an admin selects multiple records and chooses a bulk action, THE System SHALL apply the action to all selected records
4. THE System SHALL support bulk status updates for Lead records
5. THE System SHALL display a confirmation prompt before executing bulk delete operations

### Requirement 11: User Interface and Navigation

**User Story:** As an admin, I want an intuitive interface with clear navigation, so that I can efficiently use the system.

#### Acceptance Criteria

1. THE System SHALL implement a sidebar navigation with the following menu structure:
   - Landing CMS
   - Leads & Inbox
   - Manajemen Berita
   - Manajemen Akun
   - Chatbot (dropdown with: Chatbot AI, Chatbot WA)
2. THE System SHALL use Blade templates with Tailwind CSS for styling
3. THE System SHALL display data tables with sortable columns
4. THE System SHALL provide action buttons (Edit, Delete, Revert) with appropriate color coding
5. THE System SHALL display success notifications after successful operations
6. THE System SHALL display error notifications when operations fail

### Requirement 12: Form Validation

**User Story:** As an admin, I want form inputs to be validated, so that I can prevent invalid data from being stored.

#### Acceptance Criteria

1. WHEN an admin submits a form with invalid data, THE System SHALL prevent submission and display validation errors
2. THE System SHALL validate email addresses using standard email format rules
3. THE System SHALL require all mandatory fields before allowing form submission
4. THE System SHALL display validation errors next to the relevant form fields
5. THE System SHALL validate password strength for new user accounts (minimum 8 characters)

### Requirement 13: Database Schema Implementation

**User Story:** As a system architect, I want a well-structured database schema, so that the system can efficiently store and retrieve data.

#### Acceptance Criteria

1. THE System SHALL implement a users table with columns: id, name, email, password, role, remember_token, timestamps
2. THE System SHALL implement a landing_pages table with columns: id, title, content, slug, meta_description, published_at, timestamps
3. THE System SHALL implement a leads table with columns: id, name, email, phone, message, status, component_status, timestamps
4. THE System SHALL implement a berita table with columns: id, title, slug, content, author_id, image_path, published_at, timestamps
5. THE System SHALL implement a chatbot_ai_logs table with columns: id, user_identifier, query, response, metadata, timestamps
6. THE System SHALL implement a chatbot_wa_logs table with columns: id, phone_number, message, response, status, timestamps
7. THE System SHALL use foreign key constraints where appropriate
8. THE System SHALL use appropriate indexes for frequently queried columns

### Requirement 14: Data Table Display and Sorting

**User Story:** As an admin, I want to view data in organized tables with sorting capabilities, so that I can analyze information effectively.

#### Acceptance Criteria

1. THE System SHALL display records in data tables with columns appropriate to each module
2. WHEN an admin clicks a column header, THE System SHALL sort the table by that column in ascending order
3. WHEN an admin clicks the same column header again, THE System SHALL sort the table in descending order
4. THE System SHALL provide pagination controls when record count exceeds 25 per page
5. THE System SHALL display record counts (e.g., "Showing 1-25 of 100")

### Requirement 15: Status Transition Management

**User Story:** As an admin, I want to transition record statuses, so that I can manage workflow states.

#### Acceptance Criteria

1. WHEN an admin changes a Lead status from pending to accepted, THE System SHALL validate the transition is allowed
2. WHEN an admin uses the Revert action, THE System SHALL restore the previous status value
3. THE System SHALL log status change history with timestamps and user information
4. THE System SHALL prevent invalid status transitions
5. THE System SHALL display current status with appropriate visual indicators

## Implementation Notes

- The system is built on Laravel 12 with PHP 8.2+
- MySQL database named "backend-indi-v1" is already configured
- Laravel Breeze must be installed during implementation
- Frontend Next.js application exists separately and should not be modified
- This backend serves admin panel needs only, not API endpoints for frontend consumption
- All views should use Blade templating with Tailwind CSS
- Follow Laravel best practices for routing, controllers, models, and middleware
