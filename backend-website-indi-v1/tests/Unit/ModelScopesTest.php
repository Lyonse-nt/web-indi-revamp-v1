<?php

namespace Tests\Unit;

use App\Models\LandingPage;
use App\Models\Lead;
use App\Models\Berita;
use App\Models\ChatbotAILog;
use App\Models\ChatbotWALog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelScopesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_published_scope_filters_correctly(): void
    {
        // Create published landing page
        LandingPage::create([
            'title' => 'Published Page',
            'slug' => 'published-page',
            'content' => 'Content',
            'published_at' => now()->subDay(),
        ]);

        // Create unpublished landing page
        LandingPage::create([
            'title' => 'Unpublished Page',
            'slug' => 'unpublished-page',
            'content' => 'Content',
            'published_at' => null,
        ]);

        // Create future published landing page
        LandingPage::create([
            'title' => 'Future Page',
            'slug' => 'future-page',
            'content' => 'Content',
            'published_at' => now()->addDay(),
        ]);

        $published = LandingPage::published()->get();

        $this->assertCount(1, $published);
        $this->assertEquals('Published Page', $published->first()->title);
    }

    public function test_landing_page_search_scope_finds_by_title(): void
    {
        LandingPage::create([
            'title' => 'Laravel Tutorial',
            'slug' => 'laravel-tutorial',
            'content' => 'Content about Laravel',
        ]);

        LandingPage::create([
            'title' => 'PHP Guide',
            'slug' => 'php-guide',
            'content' => 'Content about PHP',
        ]);

        $results = LandingPage::search('Laravel')->get();

        $this->assertCount(1, $results);
        $this->assertEquals('Laravel Tutorial', $results->first()->title);
    }

    public function test_lead_status_scope_filters_by_status(): void
    {
        Lead::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'pending',
        ]);

        Lead::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'status' => 'accepted',
        ]);

        Lead::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'status' => 'rejected',
        ]);

        $pending = Lead::status('pending')->get();
        $accepted = Lead::status('accepted')->get();
        $rejected = Lead::status('rejected')->get();

        $this->assertCount(1, $pending);
        $this->assertCount(1, $accepted);
        $this->assertCount(1, $rejected);
        $this->assertEquals('John Doe', $pending->first()->name);
    }

    public function test_lead_search_scope_searches_multiple_fields(): void
    {
        Lead::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'status' => 'pending',
        ]);

        Lead::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '0987654321',
            'status' => 'pending',
        ]);

        $resultsByName = Lead::search('John')->get();
        $resultsByEmail = Lead::search('jane@example.com')->get();
        $resultsByPhone = Lead::search('1234567890')->get();

        $this->assertCount(1, $resultsByName);
        $this->assertCount(1, $resultsByEmail);
        $this->assertCount(1, $resultsByPhone);
    }

    public function test_berita_published_scope_filters_correctly(): void
    {
        $user = User::factory()->create();

        Berita::create([
            'title' => 'Published Article',
            'slug' => 'published-article',
            'content' => 'Content',
            'author_id' => $user->id,
            'published_at' => now()->subDay(),
        ]);

        Berita::create([
            'title' => 'Unpublished Article',
            'slug' => 'unpublished-article',
            'content' => 'Content',
            'author_id' => $user->id,
            'published_at' => null,
        ]);

        $published = Berita::published()->get();

        $this->assertCount(1, $published);
        $this->assertEquals('Published Article', $published->first()->title);
    }

    public function test_chatbot_ai_log_date_range_scope_filters_correctly(): void
    {
        $oldLog = ChatbotAILog::create([
            'user_identifier' => 'user1',
            'query' => 'What is Laravel?',
            'response' => 'Laravel is a PHP framework',
        ]);
        $oldLog->created_at = now()->subDays(5);
        $oldLog->save();

        $recentLog = ChatbotAILog::create([
            'user_identifier' => 'user2',
            'query' => 'What is PHP?',
            'response' => 'PHP is a programming language',
        ]);
        $recentLog->created_at = now()->subDay();
        $recentLog->save();

        $logs = ChatbotAILog::dateRange(
            now()->subDays(3)->toDateString(),
            now()->toDateString()
        )->get();

        $this->assertCount(1, $logs);
        $this->assertEquals('user2', $logs->first()->user_identifier);
    }

    public function test_chatbot_wa_log_status_scope_filters_by_status(): void
    {
        ChatbotWALog::create([
            'phone_number' => '1234567890',
            'message' => 'Hello',
            'response' => 'Hi there',
            'status' => 'sent',
        ]);

        ChatbotWALog::create([
            'phone_number' => '0987654321',
            'message' => 'How are you?',
            'response' => 'I am fine',
            'status' => 'delivered',
        ]);

        $sent = ChatbotWALog::status('sent')->get();
        $delivered = ChatbotWALog::status('delivered')->get();

        $this->assertCount(1, $sent);
        $this->assertCount(1, $delivered);
    }
}
