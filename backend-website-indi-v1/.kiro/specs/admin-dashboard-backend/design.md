# Design Document: Admin Dashboard Backend

## Overview

The Admin Dashboard Backend is a Laravel 12 application providing comprehensive content and user management capabilities for administrators. The system uses Laravel Breeze for authentication, Blade templating with Tailwind CSS for the UI, and MySQL for data persistence.

**Core Architecture Principles:**
- **MVC Pattern**: Controllers handle requests, Models represent data, Blade views present information
- **Middleware-Based Authorization**: Role-based access control through Laravel middleware
- **RESTful Resource Controllers**: Standard CRUD operations following Laravel conventions
- **Service Layer Pattern**: Complex business logic separated from controllers
- **Repository Pattern** (optional): Data access abstraction for complex queries

**Technology Stack:**
- **Framework**: Laravel 12 (PHP 8.2+)
- **Authentication**: Laravel Breeze (Blade stack)
- **Database**: MySQL 8.0+
- **Frontend**: Blade templates with Tailwind CSS 3.x
- **JavaScript**: Alpine.js (included with Breeze) for interactive components
- **Testing**: PHPUnit for unit tests, Laravel Dusk for browser tests

## Architecture

### Directory Structure

```
backend-website-indi-v1/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── LandingPageController.php
│   │   │   │   ├── LeadController.php
│   │   │   │   ├── BeritaController.php
│   │   │   │   ├── StaffController.php
│   │   │   │   ├── ChatbotAIController.php
│   │   │   │   └── ChatbotWAController.php
│   │   │   └── Auth/ (Breeze controllers)
│   │   └── Middleware/
│   │       ├── EnsureUserIsAdmin.php
│   │       └── EnsureUserIsStaff.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── LandingPage.php
│   │   ├── Lead.php
│   │   ├── Berita.php
│   │   ├── ChatbotAILog.php
│   │   └── ChatbotWALog.php
│   ├── Services/
│   │   ├── LeadService.php
│   │   └── StatusTransitionService.php
│   └── Enums/
│       ├── UserRole.php
│       └── LeadStatus.php
├── database/
│   └── migrations/
│       ├── 2024_create_users_table.php
│       ├── 2024_create_landing_pages_table.php
│       ├── 2024_create_leads_table.php
│       ├── 2024_create_berita_table.php
│       ├── 2024_create_chatbot_ai_logs_table.php
│       └── 2024_create_chatbot_wa_logs_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php (main layout with sidebar)
│       │   └── guest.blade.php (Breeze auth layout)
│       └── admin/
│           ├── dashboard.blade.php
│           ├── landing-pages/
│           ├── leads/
│           ├── berita/
│           ├── staff/
│           └── chatbot/
└── routes/
    └── web.php (admin routes)
```

### Authentication Flow

```mermaid
sequenceDiagram
    participant User
    participant Browser
    participant LoginController
    participant AuthMiddleware
    participant Dashboard

    User->>Browser: Navigate to /admin
    Browser->>AuthMiddleware: Request /admin
    AuthMiddleware-->>Browser: Redirect to /login (not authenticated)
    Browser->>User: Show login form
    User->>Browser: Submit credentials
    Browser->>LoginController: POST /login
    LoginController->>LoginController: Validate credentials
    LoginController->>LoginController: Create session
    LoginController-->>Browser: Redirect to /admin/dashboard
    Browser->>AuthMiddleware: Request /admin/dashboard
    AuthMiddleware->>AuthMiddleware: Verify session
    AuthMiddleware->>Dashboard: Allow access
    Dashboard-->>Browser: Render dashboard
    Browser->>User: Display admin dashboard
```

### Authorization Flow

```mermaid
flowchart TD
    A[User Request] --> B{Authenticated?}
    B -->|No| C[Redirect to Login]
    B -->|Yes| D{Check Role}
    D -->|Admin| E[Full Access]
    D -->|Staff| F{Check Resource Permission}
    F -->|Allowed| E
    F -->|Denied| G[403 Forbidden]
    C --> H[Login Form]
    E --> I[Process Request]
    G --> J[Error Page]
```

### Request Lifecycle

1. **Request Reception**: Route matches incoming HTTP request
2. **Authentication Check**: `auth` middleware verifies user session
3. **Authorization Check**: Custom middleware verifies user role
4. **Controller Action**: Request data validated and processed
5. **Service Layer**: Business logic executed (if complex)
6. **Model Layer**: Database operations performed
7. **Response Preparation**: Data formatted for view
8. **View Rendering**: Blade template compiled with data
9. **Response Sent**: HTML returned to browser

## Components and Interfaces

### Controllers

#### DashboardController

**Purpose**: Display overview statistics and recent activity

**Methods**:
- `index()`: Display dashboard with aggregate statistics
  - Input: None
  - Output: View with stats (total leads, pending leads, recent berita, etc.)
  - Process: Query aggregates from multiple models

#### LandingPageController

**Purpose**: Manage landing page content

**Methods**:
- `index()`: List all landing pages with search/filter
- `create()`: Show creation form
- `store(Request $request)`: Save new landing page
- `edit(LandingPage $landingPage)`: Show edit form
- `update(Request $request, LandingPage $landingPage)`: Update landing page
- `destroy(LandingPage $landingPage)`: Delete landing page

**Validation Rules**:
```php
[
    'title' => 'required|string|max:255',
    'slug' => 'required|string|unique:landing_pages,slug,' . $id,
    'content' => 'required|string',
    'meta_description' => 'nullable|string|max:160',
    'published_at' => 'nullable|date'
]
```

#### LeadController

**Purpose**: Manage leads and their status transitions

**Methods**:
- `index()`: List leads with filtering (status, date range, search)
- `show(Lead $lead)`: Display lead details
- `update(Request $request, Lead $lead)`: Update lead status/info
- `destroy(Lead $lead)`: Delete lead
- `bulkUpdateStatus(Request $request)`: Update multiple lead statuses
- `revert(Lead $lead)`: Revert to previous status

**Validation Rules**:
```php
[
    'name' => 'required|string|max:255',
    'email' => 'required|email|max:255',
    'phone' => 'nullable|string|max:20',
    'message' => 'nullable|string',
    'status' => 'required|in:pending,accepted,rejected',
    'component_status' => 'nullable|string|max:100'
]
```

#### BeritaController

**Purpose**: Manage news/article content

**Methods**:
- `index()`: List all berita with search/filter
- `create()`: Show creation form
- `store(Request $request)`: Save new berita
- `edit(Berita $berita)`: Show edit form
- `update(Request $request, Berita $berita)`: Update berita
- `destroy(Berita $berita)`: Delete berita

**Validation Rules**:
```php
[
    'title' => 'required|string|max:255',
    'slug' => 'required|string|unique:berita,slug,' . $id,
    'content' => 'required|string',
    'image_path' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    'published_at' => 'nullable|date'
]
```

#### StaffController

**Purpose**: Manage staff user accounts

**Methods**:
- `index()`: List all staff with search/filter
- `create()`: Show creation form
- `store(Request $request)`: Create new staff account
- `edit(User $user)`: Show edit form
- `update(Request $request, User $user)`: Update staff account
- `destroy(User $user)`: Delete staff account (with protection for last admin)

**Validation Rules**:
```php
[
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email,' . $id,
    'password' => 'required|string|min:8|confirmed', // for creation
    'password' => 'nullable|string|min:8|confirmed', // for updates
    'role' => 'required|in:admin,staff'
]
```

#### ChatbotAIController & ChatbotWAController

**Purpose**: Display and filter chatbot logs

**Methods**:
- `index()`: List logs with search/filter (date range, keyword)
- `show(ChatbotLog $log)`: Display detailed log entry
- `destroy(ChatbotLog $log)`: Delete log entry (admin only)

### Services

#### LeadService

**Purpose**: Encapsulate lead business logic

**Methods**:
```php
class LeadService
{
    public function updateStatus(Lead $lead, string $newStatus, User $user): Lead
    {
        // Validate status transition
        // Log previous status for revert
        // Update lead status
        // Log the change with user info
        // Return updated lead
    }
    
    public function revertStatus(Lead $lead): Lead
    {
        // Retrieve previous status from history
        // Update lead to previous status
        // Return updated lead
    }
    
    public function bulkUpdateStatus(array $leadIds, string $status, User $user): int
    {
        // Validate all leads exist
        // Update status for all leads
        // Log changes
        // Return count of updated leads
    }
}
```

#### StatusTransitionService

**Purpose**: Manage status change history and validation

**Methods**:
```php
class StatusTransitionService
{
    public function logTransition(Model $model, string $field, $oldValue, $newValue, User $user): void
    {
        // Create status_history record
        // Store: model_type, model_id, field, old_value, new_value, user_id, timestamp
    }
    
    public function getPreviousStatus(Model $model, string $field): ?string
    {
        // Query status_history for most recent previous value
        // Return previous status or null
    }
    
    public function isValidTransition(string $currentStatus, string $newStatus): bool
    {
        // Define allowed transitions
        // pending -> accepted ✓
        // pending -> rejected ✓
        // accepted -> pending ✓
        // rejected -> pending ✓
        // accepted -> rejected ✓
        // rejected -> accepted ✓
        return true; // All transitions allowed for this system
    }
}
```

### Middleware

#### EnsureUserIsAdmin

```php
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== UserRole::Admin) {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        return $next($request);
    }
}
```

#### EnsureUserIsStaff

```php
class EnsureUserIsStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || 
            !in_array($request->user()->role, [UserRole::Admin, UserRole::Staff])) {
            abort(403, 'Access denied. Staff privileges required.');
        }
        
        return $next($request);
    }
}
```

### View Components

#### Layout Component (app.blade.php)

**Structure**:
- Header: Logo, user menu (logout)
- Sidebar: Navigation menu
- Main content area
- Footer
- Flash message display area
- Alpine.js components for interactive elements

**Sidebar Navigation**:
```html
<nav class="sidebar">
    <a href="/admin/dashboard">Dashboard</a>
    <a href="/admin/landing-pages">Landing CMS</a>
    <a href="/admin/leads">Leads & Inbox</a>
    <a href="/admin/berita">Manajemen Berita</a>
    <a href="/admin/staff">Manajemen Akun</a>
    <div x-data="{ open: false }">
        <button @click="open = !open">Chatbot</button>
        <div x-show="open" x-cloak>
            <a href="/admin/chatbot/ai">Chatbot AI</a>
            <a href="/admin/chatbot/wa">Chatbot WA</a>
        </div>
    </div>
</nav>
```

#### Data Table Component

**Features**:
- Sortable columns
- Checkbox selection
- Action buttons (Edit, Delete, Revert)
- Status badges with color coding
- Pagination
- Search bar
- Filter dropdowns

**Reusable Blade Component**:
```html
<!-- resources/views/components/data-table.blade.php -->
@props(['columns', 'rows', 'actions'])

<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                @foreach($columns as $column)
                    <th>{{ $column }}</th>
                @endforeach
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rows as $row)
                <tr>
                    <td><input type="checkbox" value="{{ $row->id }}"></td>
                    <!-- Dynamic columns -->
                    <td>{{ $actions }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
```

#### Status Badge Component

```html
<!-- resources/views/components/status-badge.blade.php -->
@props(['status'])

@php
$colors = [
    'accepted' => 'bg-green-100 text-green-800',
    'pending' => 'bg-yellow-100 text-yellow-800',
    'rejected' => 'bg-gray-100 text-gray-800',
];
$colorClass = $colors[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span class="px-2 py-1 text-xs font-semibold rounded-full {{ $colorClass }}">
    {{ ucfirst($status) }}
</span>
```

## Data Models

### User Model

**Table**: `users`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `name`: VARCHAR(255) NOT NULL
- `email`: VARCHAR(255) NOT NULL UNIQUE
- `email_verified_at`: TIMESTAMP NULL
- `password`: VARCHAR(255) NOT NULL
- `role`: ENUM('admin', 'staff') DEFAULT 'staff'
- `remember_token`: VARCHAR(100) NULL
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Relationships**:
- `hasMany(Berita)` as `berita` (author relationship)
- `hasMany(StatusHistory)` as `statusChanges` (audit trail)

**Methods**:
```php
public function isAdmin(): bool
public function isStaff(): bool
```

### LandingPage Model

**Table**: `landing_pages`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `title`: VARCHAR(255) NOT NULL
- `slug`: VARCHAR(255) NOT NULL UNIQUE
- `content`: LONGTEXT NOT NULL
- `meta_description`: VARCHAR(160) NULL
- `published_at`: TIMESTAMP NULL
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `slug`
- INDEX on `published_at`

**Scopes**:
```php
public function scopePublished($query)
{
    return $query->whereNotNull('published_at')
                 ->where('published_at', '<=', now());
}

public function scopeSearch($query, $term)
{
    return $query->where('title', 'like', "%{$term}%")
                 ->orWhere('content', 'like', "%{$term}%");
}
```

### Lead Model

**Table**: `leads`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `name`: VARCHAR(255) NOT NULL
- `email`: VARCHAR(255) NOT NULL
- `phone`: VARCHAR(20) NULL
- `message`: TEXT NULL
- `status`: ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'
- `component_status`: VARCHAR(100) NULL
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `status`
- INDEX on `created_at`
- INDEX on `email`

**Relationships**:
- `hasMany(StatusHistory)` as `statusHistory`

**Scopes**:
```php
public function scopeStatus($query, $status)
{
    return $query->where('status', $status);
}

public function scopeSearch($query, $term)
{
    return $query->where('name', 'like', "%{$term}%")
                 ->orWhere('email', 'like', "%{$term}%")
                 ->orWhere('phone', 'like', "%{$term}%");
}

public function scopeDateRange($query, $startDate, $endDate)
{
    return $query->whereBetween('created_at', [$startDate, $endDate]);
}
```

### Berita Model

**Table**: `berita`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `title`: VARCHAR(255) NOT NULL
- `slug`: VARCHAR(255) NOT NULL UNIQUE
- `content`: LONGTEXT NOT NULL
- `author_id`: BIGINT UNSIGNED NOT NULL
- `image_path`: VARCHAR(255) NULL
- `published_at`: TIMESTAMP NULL
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `slug`
- INDEX on `author_id`
- INDEX on `published_at`

**Relationships**:
- `belongsTo(User)` as `author`

**Scopes**:
```php
public function scopePublished($query)
{
    return $query->whereNotNull('published_at')
                 ->where('published_at', '<=', now());
}

public function scopeSearch($query, $term)
{
    return $query->where('title', 'like', "%{$term}%")
                 ->orWhere('content', 'like', "%{$term}%");
}
```

### ChatbotAILog Model

**Table**: `chatbot_ai_logs`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `user_identifier`: VARCHAR(255) NOT NULL
- `query`: TEXT NOT NULL
- `response`: TEXT NOT NULL
- `metadata`: JSON NULL
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `user_identifier`
- INDEX on `created_at`

**Scopes**:
```php
public function scopeDateRange($query, $startDate, $endDate)
{
    return $query->whereBetween('created_at', [$startDate, $endDate]);
}

public function scopeSearch($query, $term)
{
    return $query->where('user_identifier', 'like', "%{$term}%")
                 ->orWhere('query', 'like', "%{$term}%")
                 ->orWhere('response', 'like', "%{$term}%");
}
```

### ChatbotWALog Model

**Table**: `chatbot_wa_logs`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `phone_number`: VARCHAR(20) NOT NULL
- `message`: TEXT NOT NULL
- `response`: TEXT NOT NULL
- `status`: ENUM('sent', 'delivered', 'read', 'failed') DEFAULT 'sent'
- `created_at`: TIMESTAMP NULL
- `updated_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `phone_number`
- INDEX on `status`
- INDEX on `created_at`

**Scopes**:
```php
public function scopeStatus($query, $status)
{
    return $query->where('status', $status);
}

public function scopeDateRange($query, $startDate, $endDate)
{
    return $query->whereBetween('created_at', [$startDate, $endDate]);
}

public function scopeSearch($query, $term)
{
    return $query->where('phone_number', 'like', "%{$term}%")
                 ->orWhere('message', 'like', "%{$term}%")
                 ->orWhere('response', 'like', "%{$term}%");
}
```

### StatusHistory Model (Audit Trail)

**Table**: `status_histories`

**Columns**:
- `id`: BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT
- `model_type`: VARCHAR(255) NOT NULL (polymorphic)
- `model_id`: BIGINT UNSIGNED NOT NULL (polymorphic)
- `field`: VARCHAR(100) NOT NULL
- `old_value`: VARCHAR(255) NULL
- `new_value`: VARCHAR(255) NOT NULL
- `user_id`: BIGINT UNSIGNED NOT NULL
- `created_at`: TIMESTAMP NULL

**Indexes**:
- INDEX on `model_type`, `model_id` (composite)
- INDEX on `user_id`
- INDEX on `created_at`

**Relationships**:
- `morphTo()` as `model`
- `belongsTo(User)` as `user`

## Correctness Properties


*A property is a characteristic or behavior that should hold true across all valid executions of a system—essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property Reflection

After analyzing all acceptance criteria, I identified the following redundancies to consolidate:

**Consolidations:**
- **4.3 & 4.4** (status change logging): Both test status changes with logging - combine into one property about all status transitions
- **4.6 & 10.3 & 10.4** (bulk operations): All test bulk updates - combine into general bulk operation property
- **7.3 & 8.3** (date range filtering): Same behavior for different log types - combine into one property about date filtering
- **7.4 & 8.4** (log search): Same search behavior - combine into one property
- **7.5 & 8.5** (pagination): Same pagination logic - combine into one property
- **11.3 & 14.2 & 14.3** (sorting): All about table sorting - combine into comprehensive sort property
- **3.3 & 5.3** (timestamp preservation): Same invariant for different models - combine into one property
- **4.7 & 11.4 & 15.5** (status rendering): All about visual indicators - combine into one property about status badges

**Resulting Properties:** After consolidation, we have 35 unique, non-redundant properties.

### Authentication Properties

**Property 1: Valid credentials grant access**  
*For any* valid user credentials (username and password combination that exists in the database), submitting them through the login form should result in successful authentication and redirection to the admin dashboard.  
**Validates: Requirements 1.2**

**Property 2: Invalid credentials are rejected**  
*For any* invalid credentials (non-existent username, wrong password, or malformed input), the system should reject authentication and display an error message without granting access.  
**Validates: Requirements 1.3**

**Property 3: Logout terminates session**  
*For any* authenticated user session, performing a logout action should terminate the session and prevent subsequent access to protected routes without re-authentication.  
**Validates: Requirements 1.4**

### Authorization Properties

**Property 4: Role-based access control**  
*For any* user and protected resource combination, access should be granted if and only if the user's role has permission for that resource type.  
**Validates: Requirements 2.2, 2.4**

**Property 5: Admin universal access**  
*For any* system feature or resource, users with the admin role should be able to access it successfully.  
**Validates: Requirements 2.5**

### CRUD Operation Properties

**Property 6: Landing page creation persists data**  
*For any* valid Landing_Page data submitted through the creation form, the system should store a record in the database with all provided fields plus a creation timestamp.  
**Validates: Requirements 3.2**

**Property 7: Updates preserve creation timestamp**  
*For any* model record (Landing_Page, Berita, User), updating the record should preserve the original `created_at` timestamp value unchanged.  
**Validates: Requirements 3.3, 5.3**

**Property 8: Deletion removes record**  
*For any* existing Landing_Page record, performing a delete operation should result in the record no longer appearing in database queries.  
**Validates: Requirements 3.4**

**Property 9: Berita creation stores required fields**  
*For any* valid Berita data submitted, the system should store a record containing title, content, author_id, and publication timestamp.  
**Validates: Requirements 5.2**

### Lead Management Properties

**Property 10: Status transitions are logged**  
*For any* Lead status change (from any valid status to another valid status), the system should update the Lead record and create a corresponding status history entry with timestamp and user information.  
**Validates: Requirements 4.3, 4.4, 15.3**

**Property 11: Lead search matches fields**  
*For any* search query term and collection of Leads, all returned results should contain the search term in either the name or email field (case-insensitive).  
**Validates: Requirements 4.5**

**Property 12: Bulk operations affect all selected**  
*For any* set of selected record IDs and bulk operation (status update or delete), the operation should be applied to all and only the selected records.  
**Validates: Requirements 4.6, 10.3, 10.4**

**Property 13: Status badges render correctly**  
*For any* status value (accepted, pending, rejected), the rendered HTML should include a badge element with the CSS class corresponding to that status (green for accepted, yellow for pending, grey for rejected).  
**Validates: Requirements 4.7, 11.4, 15.5**

### Filter and Search Properties

**Property 14: Publication status filter**  
*For any* publication status value and collection of Berita records, filtering by that status should return only records matching the filter criteria.  
**Validates: Requirements 5.4**

**Property 15: Table sorting by column**  
*For any* sortable column in a data table, clicking the column header should reorder the table rows by that column in ascending order, and clicking again should reverse the order to descending.  
**Validates: Requirements 5.5, 11.3, 14.2, 14.3**

**Property 16: Date range filtering**  
*For any* start date, end date, and collection of timestamped records (Chatbot_AI_Log or Chatbot_WA_Log), filtering by the date range should return only records with timestamps between start and end dates inclusive.  
**Validates: Requirements 7.3, 8.3**

**Property 17: Log search functionality**  
*For any* search term and collection of chatbot logs, search results should contain only logs where the search term appears in user_identifier, phone_number, query, message, or response fields.  
**Validates: Requirements 7.4, 8.4**

**Property 18: Pagination correctness**  
*For any* collection of records exceeding the page size (25), each page should contain exactly 25 records (except the last page), and all records should appear exactly once across all pages.  
**Validates: Requirements 7.5, 8.5, 14.4**

**Property 19: Search across modules**  
*For any* module (Landing Pages, Leads, Berita, Staff, Logs) and search query, results should include only records where the query term appears in at least one searchable field for that module.  
**Validates: Requirements 9.1**

**Property 20: Filter criteria matching**  
*For any* filter criteria applied to a data table, all displayed records should match the filter criteria, and no matching records should be excluded.  
**Validates: Requirements 9.3**

**Property 21: Multiple filters combine with AND**  
*For any* combination of multiple filters applied simultaneously, results should match all filter criteria (logical AND operation).  
**Validates: Requirements 9.4**

**Property 22: Clear filters resets state**  
*For any* data table with active filters, clicking the clear/reset button should remove all filters and display the full unfiltered dataset.  
**Validates: Requirements 9.5**

### Bulk Selection Properties

**Property 23: Select all selects visible**  
*For any* data table page displaying N records, clicking "select all" should mark exactly those N visible records as selected, not records on other pages.  
**Validates: Requirements 10.2**

### Staff Management Properties

**Property 24: Staff creation requires fields**  
*For any* staff account creation attempt, submission should fail with validation errors if any required field (name, email, password, role) is missing or invalid.  
**Validates: Requirements 6.2**

**Property 25: Staff updates allow field modification**  
*For any* existing staff account and valid new values for name, email, or role, an update operation should successfully modify those fields.  
**Validates: Requirements 6.3**

**Property 26: Passwords are hashed**  
*For any* user account creation or password update, the value stored in the database password field should be a hash, not the plaintext password provided by the user.  
**Validates: Requirements 6.4**

**Property 27: Staff search functionality**  
*For any* search term and collection of staff accounts, search results should include only accounts where the term appears in name or email fields.  
**Validates: Requirements 6.5**

**Property 28: Last admin protection** (Edge Case)  
*For any* system state where exactly one admin account exists, attempting to delete that account should be prevented with an error message.  
**Validates: Requirements 6.6**

### User Interface Properties

**Property 29: Success notifications display**  
*For any* successful state-changing operation (create, update, delete), the next page render should include a success notification message.  
**Validates: Requirements 11.5**

**Property 30: Error notifications display**  
*For any* failed operation (validation error, unauthorized access, server error), the response should include an error notification message explaining the failure.  
**Validates: Requirements 11.6**

### Validation Properties

**Property 31: Invalid form data rejected**  
*For any* form submission with invalid data (failing validation rules), the system should prevent data persistence and return validation error messages.  
**Validates: Requirements 12.1**

**Property 32: Email format validation**  
*For any* email field input, the system should accept only strings matching standard email format (local@domain.tld) and reject all other formats.  
**Validates: Requirements 12.2**

**Property 33: Required fields enforcement**  
*For any* form with required fields, submission should be rejected if any required field is empty or missing.  
**Validates: Requirements 12.3**

**Property 34: Validation errors display inline**  
*For any* form field with a validation error, the error message should appear adjacent to that specific field in the rendered HTML.  
**Validates: Requirements 12.4**

**Property 35: Password strength validation**  
*For any* password input during user account creation, passwords with fewer than 8 characters should be rejected with a validation error.  
**Validates: Requirements 12.5**

### Data Display Properties

**Property 36: Record count accuracy**  
*For any* paginated data table, the displayed count message (e.g., "Showing X-Y of Z") should accurately reflect the current page range and total record count.  
**Validates: Requirements 14.5**

### Status Transition Properties

**Property 37: Valid transitions succeed**  
*For any* Lead with a current status and a valid new status value (accepted, pending, or rejected), changing the status should succeed and update the record.  
**Validates: Requirements 15.1**

**Property 38: Status revert restores previous**  
*For any* Lead that has undergone a status change, performing a revert action should restore the status to the value immediately before the most recent change.  
**Validates: Requirements 15.2**

## Error Handling

### Authentication Errors

**Failed Login Attempts**:
- Display generic error message: "The provided credentials do not match our records"
- Do not reveal whether username or password was incorrect (security best practice)
- Log failed attempts for security monitoring
- Implement rate limiting to prevent brute force attacks

**Session Expiration**:
- Redirect to login page with message: "Your session has expired. Please log in again."
- Preserve intended destination for post-login redirect

### Authorization Errors

**Insufficient Permissions**:
- HTTP 403 Forbidden response
- Display error page: "You do not have permission to access this resource."
- Log unauthorized access attempts

**Missing Authentication**:
- HTTP 401 Unauthorized response
- Redirect to login page
- Set flash message: "Please log in to access this page."

### Validation Errors

**Form Validation Failures**:
- HTTP 422 Unprocessable Entity response
- Display validation errors inline next to each field
- Preserve user input (except passwords)
- Use Laravel's validation error bag

**Unique Constraint Violations**:
- Email already exists: "This email address is already registered."
- Slug already exists: "This slug is already in use. Please choose another."

### Database Errors

**Foreign Key Constraint Violations**:
- Catch and transform into user-friendly messages
- Example: "Cannot delete this item because it is referenced by other records."

**Connection Failures**:
- Display generic error: "We're experiencing technical difficulties. Please try again later."
- Log detailed error for debugging
- HTTP 500 Internal Server Error

### File Upload Errors

**Size Exceeded**:
- "The uploaded file exceeds the maximum size of 2MB."
- Validate before upload

**Invalid File Type**:
- "Only JPEG, PNG, JPG, and WebP images are allowed."
- Check MIME type and extension

**Upload Failure**:
- "File upload failed. Please try again."
- Log detailed error (disk space, permissions, etc.)

### Bulk Operation Errors

**Partial Failure Handling**:
- If some records in a bulk operation fail, proceed with successful ones
- Display summary: "5 of 10 records updated successfully. 5 failed."
- Provide details on failures

**No Selection Error**:
- "Please select at least one record to perform this action."
- Client-side validation to prevent unnecessary requests

### Error Logging

All errors should be logged using Laravel's logging system:
```php
Log::error('Lead status update failed', [
    'lead_id' => $lead->id,
    'user_id' => auth()->id(),
    'error' => $exception->getMessage(),
    'trace' => $exception->getTraceAsString()
]);
```

**Log Levels**:
- `emergency`: System is unusable
- `critical`: Database connection failed
- `error`: Operation failed but system continues
- `warning`: Deprecated feature used
- `info`: User logged in, record created
- `debug`: Detailed debugging information

## Testing Strategy

### Dual Testing Approach

The system requires both **unit tests** and **property-based tests** for comprehensive coverage:

- **Unit tests**: Verify specific examples, edge cases, and error conditions
- **Property tests**: Verify universal properties across all inputs

Both approaches are complementary and necessary. Unit tests catch concrete bugs with known scenarios, while property-based tests verify general correctness across randomized inputs.

### Property-Based Testing

**Library**: Use **Pest PHP** with the **pest-plugin-faker** or integrate **PHPUnit with Eris** (PHP property-based testing library).

**Configuration**:
- Minimum **100 iterations** per property test
- Each property test must include a comment tag referencing its design property
- Tag format: `// Feature: admin-dashboard-backend, Property {number}: {property_text}`

**Example Property Test** (using Eris with PHPUnit):

```php
/**
 * Feature: admin-dashboard-backend, Property 26: Passwords are hashed
 * Validates: Requirements 6.4
 */
public function testPasswordsAreAlwaysHashed()
{
    $this->forAll(
        Generator\string()
            ->withMinimumLength(8)
            ->withMaximumLength(100)
    )
        ->then(function ($password) {
            $user = User::factory()->create(['password' => $password]);
            
            $storedPassword = DB::table('users')
                ->where('id', $user->id)
                ->value('password');
            
            $this->assertNotEquals($password, $storedPassword);
            $this->assertTrue(Hash::check($password, $storedPassword));
        })
        ->withMinimumEvaluationRatio(0.5)
        ->minimumEvaluationCount(100);
}
```

### Unit Testing

**Focus Areas**:
- Specific examples demonstrating correct behavior
- Edge cases (last admin deletion, empty datasets)
- Integration between components (controller → service → model)
- Error conditions and exception handling

**Avoid Over-Testing**:
- Don't write exhaustive unit tests for scenarios covered by property tests
- Focus unit tests on concrete, meaningful scenarios

**Example Unit Test**:

```php
public function test_cannot_delete_last_admin()
{
    // Create exactly one admin
    $admin = User::factory()->admin()->create();
    
    // Attempt deletion
    $response = $this->actingAs($admin)
        ->delete(route('admin.staff.destroy', $admin));
    
    // Assert prevention
    $response->assertStatus(403);
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
}
```

### Test Organization

```
tests/
├── Feature/
│   ├── Auth/
│   │   ├── LoginTest.php
│   │   └── LogoutTest.php
│   ├── Admin/
│   │   ├── LandingPageTest.php
│   │   ├── LeadManagementTest.php
│   │   ├── BeritaManagementTest.php
│   │   ├── StaffManagementTest.php
│   │   └── ChatbotLogTest.php
│   └── Properties/
│       ├── AuthenticationPropertiesTest.php
│       ├── AuthorizationPropertiesTest.php
│       ├── CRUDPropertiesTest.php
│       ├── SearchFilterPropertiesTest.php
│       └── ValidationPropertiesTest.php
└── Unit/
    ├── Services/
    │   ├── LeadServiceTest.php
    │   └── StatusTransitionServiceTest.php
    └── Models/
        ├── UserTest.php
        ├── LeadTest.php
        └── BeritaTest.php
```

### Browser Testing

Use **Laravel Dusk** for end-to-end browser tests:
- Full authentication flow (login → navigate → logout)
- Data table interactions (sort, filter, paginate)
- Form submission with JavaScript validation
- Bulk selection and operations
- Dropdown menus and interactive components

**Example Dusk Test**:

```php
public function test_admin_can_filter_leads_by_status()
{
    Lead::factory()->count(10)->pending()->create();
    Lead::factory()->count(5)->accepted()->create();
    
    $this->browse(function (Browser $browser) {
        $browser->loginAs(User::factory()->admin()->create())
            ->visit('/admin/leads')
            ->select('status_filter', 'accepted')
            ->waitForText('Showing')
            ->assertSeeIn('.data-table', '5 records')
            ->assertDontSee('pending');
    });
}
```

### Test Data

**Factories**: Use Laravel factories for all models
```php
// database/factories/LeadFactory.php
public function definition()
{
    return [
        'name' => $this->faker->name,
        'email' => $this->faker->unique()->safeEmail,
        'phone' => $this->faker->phoneNumber,
        'message' => $this->faker->paragraph,
        'status' => $this->faker->randomElement(['pending', 'accepted', 'rejected']),
        'component_status' => $this->faker->word,
    ];
}

public function pending()
{
    return $this->state(['status' => 'pending']);
}
```

**Seeders**: Create realistic test data for manual testing and demos

### Coverage Goals

- **Line Coverage**: Minimum 80% for critical paths
- **Property Coverage**: 100% of properties must have corresponding tests
- **Feature Coverage**: All CRUD operations tested for each resource
- **Edge Case Coverage**: All identified edge cases have explicit tests

### Continuous Integration

Tests should run automatically on:
- Every pull request
- Every commit to main branch
- Nightly for full test suite with property tests at maximum iterations

**CI Configuration** (.github/workflows/tests.yml):
```yaml
name: Tests

on: [push, pull_request]

jobs:
  tests:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'
      - name: Install Dependencies
        run: composer install
      - name: Run Unit Tests
        run: vendor/bin/phpunit --testsuite=Unit
      - name: Run Feature Tests
        run: vendor/bin/phpunit --testsuite=Feature
      - name: Run Property Tests
        run: vendor/bin/phpunit --testsuite=Properties
```

---

## Implementation Notes

### Laravel Breeze Installation

Install Breeze with Blade stack:
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
php artisan migrate
```

### Tailwind CSS Configuration

Breeze includes Tailwind CSS. Extend the configuration for custom colors:

```javascript
// tailwind.config.js
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                'status-accepted': '#10b981', // green
                'status-pending': '#f59e0b', // yellow/orange
                'status-rejected': '#6b7280', // grey
            },
        },
    },
    plugins: [],
}
```

### Route Organization

```php
// routes/web.php
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('landing-pages', LandingPageController::class);
    Route::resource('leads', LeadController::class)->except(['create', 'store']);
    Route::post('leads/bulk-update', [LeadController::class, 'bulkUpdateStatus'])->name('leads.bulk-update');
    Route::post('leads/{lead}/revert', [LeadController::class, 'revert'])->name('leads.revert');
    
    Route::resource('berita', BeritaController::class);
    Route::resource('staff', StaffController::class)->middleware('admin');
    
    Route::prefix('chatbot')->name('chatbot.')->group(function () {
        Route::get('ai', [ChatbotAIController::class, 'index'])->name('ai.index');
        Route::get('ai/{log}', [ChatbotAIController::class, 'show'])->name('ai.show');
        Route::get('wa', [ChatbotWAController::class, 'index'])->name('wa.index');
        Route::get('wa/{log}', [ChatbotWAController::class, 'show'])->name('wa.show');
    });
});
```

### Middleware Registration

```php
// bootstrap/app.php (Laravel 12)
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        'staff' => \App\Http\Middleware\EnsureUserIsStaff::class,
    ]);
})
```

### Performance Optimization

**Eager Loading**: Prevent N+1 queries
```php
// In controllers
$berita = Berita::with('author')->paginate(25);
$leads = Lead::with('statusHistory')->get();
```

**Database Indexing**: Already specified in Data Models section

**Query Optimization**: Use `select()` to limit columns when full models not needed
```php
$users = User::select('id', 'name', 'email')->get();
```

**Caching**: Cache static content like navigation menus
```php
$menuItems = Cache::remember('admin.menu', 3600, function () {
    return MenuItem::orderBy('order')->get();
});
```

### Security Considerations

1. **CSRF Protection**: Enabled by default in Laravel for all POST/PUT/DELETE requests
2. **SQL Injection**: Use Eloquent ORM and parameter binding (already built-in)
3. **XSS Protection**: Blade automatically escapes output with `{{ }}` syntax
4. **Password Hashing**: Use Laravel's `Hash` facade (bcrypt)
5. **Rate Limiting**: Apply to login routes
   ```php
   Route::post('/login', [AuthController::class, 'login'])
       ->middleware('throttle:5,1'); // 5 attempts per minute
   ```
6. **Authorization**: Always check permissions in controllers
   ```php
   $this->authorize('delete', $user);
   ```

---

**Design Document Complete**
