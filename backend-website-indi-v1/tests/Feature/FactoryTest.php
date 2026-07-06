<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\LandingPage;
use App\Models\Lead;
use App\Models\Berita;
use App\Models\ChatbotAILog;
use App\Models\ChatbotWALog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_factory_creates_default_staff(): void
    {
        $user = User::factory()->create();
        
        $this->assertNotNull($user->name);
        $this->assertNotNull($user->email);
        $this->assertEquals('staff', $user->role);
    }

    public function test_user_factory_admin_state(): void
    {
        $admin = User::factory()->admin()->create();
        
        $this->assertEquals('admin', $admin->role);
        $this->assertTrue($admin->isAdmin());
    }

    public function test_user_factory_staff_state(): void
    {
        $staff = User::factory()->staff()->create();
        
        $this->assertEquals('staff', $staff->role);
        $this->assertTrue($staff->isStaff());
    }

    public function test_landing_page_factory_creates_record(): void
    {
        $landingPage = LandingPage::factory()->create();
        
        $this->assertNotNull($landingPage->title);
        $this->assertNotNull($landingPage->slug);
        $this->assertNotNull($landingPage->content);
    }

    public function test_landing_page_factory_published_state(): void
    {
        $published = LandingPage::factory()->published()->create();
        
        $this->assertNotNull($published->published_at);
    }

    public function test_landing_page_factory_unpublished_state(): void
    {
        $unpublished = LandingPage::factory()->unpublished()->create();
        
        $this->assertNull($unpublished->published_at);
    }

    public function test_lead_factory_creates_record(): void
    {
        $lead = Lead::factory()->create();
        
        $this->assertNotNull($lead->name);
        $this->assertNotNull($lead->email);
        $this->assertEquals('pending', $lead->status);
    }

    public function test_lead_factory_status_states(): void
    {
        $pending = Lead::factory()->pending()->create();
        $accepted = Lead::factory()->accepted()->create();
        $rejected = Lead::factory()->rejected()->create();
        
        $this->assertEquals('pending', $pending->status);
        $this->assertEquals('accepted', $accepted->status);
        $this->assertEquals('rejected', $rejected->status);
    }

    public function test_berita_factory_creates_record(): void
    {
        $berita = Berita::factory()->create();
        
        $this->assertNotNull($berita->title);
        $this->assertNotNull($berita->slug);
        $this->assertNotNull($berita->content);
        $this->assertNotNull($berita->author_id);
    }

    public function test_berita_factory_published_state(): void
    {
        $published = Berita::factory()->published()->create();
        
        $this->assertNotNull($published->published_at);
    }

    public function test_berita_factory_with_author(): void
    {
        $author = User::factory()->admin()->create();
        $berita = Berita::factory()->forAuthor($author)->create();
        
        $this->assertEquals($author->id, $berita->author_id);
        $this->assertEquals($author->id, $berita->author->id);
    }

    public function test_chatbot_ai_log_factory_creates_record(): void
    {
        $log = ChatbotAILog::factory()->create();
        
        $this->assertNotNull($log->user_identifier);
        $this->assertNotNull($log->query);
        $this->assertNotNull($log->response);
    }

    public function test_chatbot_ai_log_factory_anonymous_state(): void
    {
        $log = ChatbotAILog::factory()->anonymous()->create();
        
        $this->assertEquals('anonymous', $log->user_identifier);
    }

    public function test_chatbot_wa_log_factory_creates_record(): void
    {
        $log = ChatbotWALog::factory()->create();
        
        $this->assertNotNull($log->phone_number);
        $this->assertNotNull($log->message);
        $this->assertNotNull($log->response);
        $this->assertEquals('sent', $log->status);
    }

    public function test_chatbot_wa_log_factory_status_states(): void
    {
        $sent = ChatbotWALog::factory()->sent()->create();
        $delivered = ChatbotWALog::factory()->delivered()->create();
        $read = ChatbotWALog::factory()->read()->create();
        $failed = ChatbotWALog::factory()->failed()->create();
        
        $this->assertEquals('sent', $sent->status);
        $this->assertEquals('delivered', $delivered->status);
        $this->assertEquals('read', $read->status);
        $this->assertEquals('failed', $failed->status);
    }

    public function test_factories_can_create_multiple_records(): void
    {
        $users = User::factory()->count(5)->create();
        $leads = Lead::factory()->count(10)->create();
        $landingPages = LandingPage::factory()->count(3)->create();
        
        $this->assertCount(5, $users);
        $this->assertCount(10, $leads);
        $this->assertCount(3, $landingPages);
    }
}
