# Model Factories Documentation

This directory contains Laravel model factories for testing purposes. Each factory provides realistic test data and various state methods for different scenarios.

## Available Factories

### UserFactory

Creates user accounts with admin and staff roles.

**Default state:** Creates a staff user with verified email.

**States:**
- `admin()` - Creates an admin user
- `staff()` - Creates a staff user
- `unverified()` - Creates a user with unverified email

**Examples:**
```php
// Create a default staff user
$staff = User::factory()->create();

// Create an admin user
$admin = User::factory()->admin()->create();

// Create multiple staff users
$users = User::factory()->count(10)->create();

// Create an unverified admin
$admin = User::factory()->admin()->unverified()->create();
```

### LandingPageFactory

Creates landing page content with realistic data.

**Default state:** Creates a landing page with 70% chance of being published.

**States:**
- `published()` - Creates a published landing page (past date)
- `unpublished()` - Creates an unpublished landing page (null published_at)
- `scheduled()` - Creates a landing page scheduled for future publication

**Examples:**
```php
// Create a default landing page
$page = LandingPage::factory()->create();

// Create a published landing page
$published = LandingPage::factory()->published()->create();

// Create an unpublished landing page
$draft = LandingPage::factory()->unpublished()->create();

// Create a scheduled landing page
$scheduled = LandingPage::factory()->scheduled()->create();
```

### LeadFactory

Creates lead records with various statuses.

**Default state:** Creates a pending lead with optional phone, message, and component_status.

**States:**
- `pending()` - Creates a lead with pending status
- `accepted()` - Creates a lead with accepted status
- `rejected()` - Creates a lead with rejected status
- `withoutPhone()` - Creates a lead without phone number
- `withoutMessage()` - Creates a lead without message
- `withoutComponentStatus()` - Creates a lead without component_status

**Examples:**
```php
// Create a pending lead
$lead = Lead::factory()->create();

// Create an accepted lead
$accepted = Lead::factory()->accepted()->create();

// Create a rejected lead without phone
$rejected = Lead::factory()->rejected()->withoutPhone()->create();

// Create multiple pending leads
$leads = Lead::factory()->count(20)->pending()->create();
```

### BeritaFactory

Creates news/article content.

**Default state:** Creates a berita with auto-generated author, 70% chance of being published.

**States:**
- `published()` - Creates a published berita (past date)
- `unpublished()` - Creates an unpublished berita (null published_at)
- `scheduled()` - Creates a berita scheduled for future publication
- `forAuthor(User $author)` - Creates a berita for a specific author
- `withoutImage()` - Creates a berita without image
- `withImage()` - Creates a berita with image path

**Examples:**
```php
// Create a default berita with auto-generated author
$berita = Berita::factory()->create();

// Create a berita for a specific author
$author = User::factory()->admin()->create();
$berita = Berita::factory()->forAuthor($author)->create();

// Create published berita with image
$berita = Berita::factory()->published()->withImage()->create();

// Create unpublished berita without image
$draft = Berita::factory()->unpublished()->withoutImage()->create();
```

### ChatbotAILogFactory

Creates AI chatbot interaction logs.

**Default state:** Creates a log with UUID user identifier, query, response, and optional metadata.

**States:**
- `forUser(string $identifier)` - Creates a log for specific user identifier
- `anonymous()` - Creates a log for anonymous user
- `withoutMetadata()` - Creates a log without metadata
- `withMetadata()` - Creates a log with full metadata
- `shortQuery()` - Creates a log with short query
- `longQuery()` - Creates a log with long query

**Examples:**
```php
// Create a default log
$log = ChatbotAILog::factory()->create();

// Create an anonymous user log
$log = ChatbotAILog::factory()->anonymous()->create();

// Create a log for specific user
$log = ChatbotAILog::factory()->forUser('user-123')->create();

// Create a log with full metadata
$log = ChatbotAILog::factory()->withMetadata()->create();

// Create multiple logs with long queries
$logs = ChatbotAILog::factory()->count(50)->longQuery()->create();
```

### ChatbotWALogFactory

Creates WhatsApp chatbot interaction logs.

**Default state:** Creates a log with sent status.

**States:**
- `sent()` - Creates a log with sent status
- `delivered()` - Creates a log with delivered status
- `read()` - Creates a log with read status
- `failed()` - Creates a log with failed status
- `forPhone(string $phoneNumber)` - Creates a log for specific phone number
- `shortMessage()` - Creates a log with short message
- `longMessage()` - Creates a log with long message

**Examples:**
```php
// Create a default log (sent status)
$log = ChatbotWALog::factory()->create();

// Create a delivered log
$log = ChatbotWALog::factory()->delivered()->create();

// Create logs for specific phone number
$logs = ChatbotWALog::factory()->forPhone('+1234567890')->count(5)->create();

// Create failed logs with long messages
$log = ChatbotWALog::factory()->failed()->longMessage()->create();

// Create logs with different statuses
$sent = ChatbotWALog::factory()->sent()->create();
$delivered = ChatbotWALog::factory()->delivered()->create();
$read = ChatbotWALog::factory()->read()->create();
$failed = ChatbotWALog::factory()->failed()->create();
```

## Common Patterns

### Creating Test Data in Seeders

```php
// database/seeders/DatabaseSeeder.php
public function run(): void
{
    // Create admin users
    User::factory()->admin()->count(2)->create();
    
    // Create staff users
    User::factory()->staff()->count(5)->create();
    
    // Create published landing pages
    LandingPage::factory()->published()->count(10)->create();
    
    // Create leads with various statuses
    Lead::factory()->pending()->count(20)->create();
    Lead::factory()->accepted()->count(15)->create();
    Lead::factory()->rejected()->count(10)->create();
    
    // Create berita for existing users
    $authors = User::all();
    foreach ($authors as $author) {
        Berita::factory()->forAuthor($author)->count(3)->create();
    }
    
    // Create chatbot logs
    ChatbotAILog::factory()->count(100)->create();
    ChatbotWALog::factory()->count(50)->create();
}
```

### Using in Tests

```php
public function test_admin_can_view_leads(): void
{
    $admin = User::factory()->admin()->create();
    $leads = Lead::factory()->count(5)->create();
    
    $response = $this->actingAs($admin)->get('/admin/leads');
    
    $response->assertOk();
}

public function test_lead_status_update(): void
{
    $lead = Lead::factory()->pending()->create();
    
    $lead->status = 'accepted';
    $lead->save();
    
    $this->assertEquals('accepted', $lead->fresh()->status);
}
```

### Make vs Create

- `make()` - Creates a model instance without saving to database
- `create()` - Creates a model instance and saves to database

```php
// Only creates in memory (not saved)
$user = User::factory()->make();

// Creates and saves to database
$user = User::factory()->create();
```

## Testing Strategy Alignment

These factories support the testing strategy defined in the spec:
- All models have realistic test data generators
- State methods enable testing different scenarios
- Factories can be combined for complex test setups
- Support for both unit and integration tests
