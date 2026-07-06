<?php

namespace Tests\Unit;

use App\Models\User;
use App\Models\LandingPage;
use App\Models\Lead;
use App\Models\Berita;
use App\Models\ChatbotAILog;
use App\Models\ChatbotWALog;
use App\Models\StatusHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_is_admin_method(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($staff->isAdmin());
    }

    public function test_user_has_is_staff_method(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $this->assertTrue($admin->isStaff());
        $this->assertTrue($staff->isStaff());
    }

    public function test_user_has_berita_relationship(): void
    {
        $user = User::factory()->create();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->berita());
    }

    public function test_user_has_status_changes_relationship(): void
    {
        $user = User::factory()->create();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->statusChanges());
    }

    public function test_landing_page_has_published_scope(): void
    {
        $landingPage = new LandingPage();
        
        $this->assertTrue(method_exists($landingPage, 'scopePublished'));
    }

    public function test_landing_page_has_search_scope(): void
    {
        $landingPage = new LandingPage();
        
        $this->assertTrue(method_exists($landingPage, 'scopeSearch'));
    }

    public function test_lead_has_status_scope(): void
    {
        $lead = new Lead();
        
        $this->assertTrue(method_exists($lead, 'scopeStatus'));
    }

    public function test_lead_has_search_scope(): void
    {
        $lead = new Lead();
        
        $this->assertTrue(method_exists($lead, 'scopeSearch'));
    }

    public function test_lead_has_date_range_scope(): void
    {
        $lead = new Lead();
        
        $this->assertTrue(method_exists($lead, 'scopeDateRange'));
    }

    public function test_lead_has_status_history_relationship(): void
    {
        $lead = new Lead();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $lead->statusHistory());
    }

    public function test_berita_has_published_scope(): void
    {
        $berita = new Berita();
        
        $this->assertTrue(method_exists($berita, 'scopePublished'));
    }

    public function test_berita_has_search_scope(): void
    {
        $berita = new Berita();
        
        $this->assertTrue(method_exists($berita, 'scopeSearch'));
    }

    public function test_berita_has_author_relationship(): void
    {
        $berita = new Berita();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $berita->author());
    }

    public function test_chatbot_ai_log_has_date_range_scope(): void
    {
        $log = new ChatbotAILog();
        
        $this->assertTrue(method_exists($log, 'scopeDateRange'));
    }

    public function test_chatbot_ai_log_has_search_scope(): void
    {
        $log = new ChatbotAILog();
        
        $this->assertTrue(method_exists($log, 'scopeSearch'));
    }

    public function test_chatbot_wa_log_has_status_scope(): void
    {
        $log = new ChatbotWALog();
        
        $this->assertTrue(method_exists($log, 'scopeStatus'));
    }

    public function test_chatbot_wa_log_has_date_range_scope(): void
    {
        $log = new ChatbotWALog();
        
        $this->assertTrue(method_exists($log, 'scopeDateRange'));
    }

    public function test_chatbot_wa_log_has_search_scope(): void
    {
        $log = new ChatbotWALog();
        
        $this->assertTrue(method_exists($log, 'scopeSearch'));
    }

    public function test_status_history_has_model_relationship(): void
    {
        $history = new StatusHistory();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\MorphTo::class, $history->model());
    }

    public function test_status_history_has_user_relationship(): void
    {
        $history = new StatusHistory();
        
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $history->user());
    }
}
