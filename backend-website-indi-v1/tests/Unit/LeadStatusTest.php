<?php

namespace Tests\Unit;

use App\Enums\LeadStatus;
use PHPUnit\Framework\TestCase;

class LeadStatusTest extends TestCase
{
    /**
     * Test that LeadStatus enum has Pending case.
     */
    public function test_has_pending_case(): void
    {
        $this->assertEquals('pending', LeadStatus::Pending->value);
    }

    /**
     * Test that LeadStatus enum has Accepted case.
     */
    public function test_has_accepted_case(): void
    {
        $this->assertEquals('accepted', LeadStatus::Accepted->value);
    }

    /**
     * Test that LeadStatus enum has Rejected case.
     */
    public function test_has_rejected_case(): void
    {
        $this->assertEquals('rejected', LeadStatus::Rejected->value);
    }

    /**
     * Test Pending label.
     */
    public function test_pending_label(): void
    {
        $this->assertEquals('Pending', LeadStatus::Pending->label());
    }

    /**
     * Test Accepted label.
     */
    public function test_accepted_label(): void
    {
        $this->assertEquals('Accepted', LeadStatus::Accepted->label());
    }

    /**
     * Test Rejected label.
     */
    public function test_rejected_label(): void
    {
        $this->assertEquals('Rejected', LeadStatus::Rejected->label());
    }

    /**
     * Test values method returns all status values.
     */
    public function test_values_method(): void
    {
        $values = LeadStatus::values();
        
        $this->assertIsArray($values);
        $this->assertCount(3, $values);
        $this->assertContains('pending', $values);
        $this->assertContains('accepted', $values);
        $this->assertContains('rejected', $values);
    }

    /**
     * Test options method returns status value-label pairs.
     */
    public function test_options_method(): void
    {
        $options = LeadStatus::options();
        
        $this->assertIsArray($options);
        $this->assertCount(3, $options);
        $this->assertEquals('Pending', $options['pending']);
        $this->assertEquals('Accepted', $options['accepted']);
        $this->assertEquals('Rejected', $options['rejected']);
    }

    /**
     * Test isPending method for Pending status.
     */
    public function test_is_pending_returns_true_for_pending(): void
    {
        $this->assertTrue(LeadStatus::Pending->isPending());
    }

    /**
     * Test isPending method for Accepted status.
     */
    public function test_is_pending_returns_false_for_accepted(): void
    {
        $this->assertFalse(LeadStatus::Accepted->isPending());
    }

    /**
     * Test isPending method for Rejected status.
     */
    public function test_is_pending_returns_false_for_rejected(): void
    {
        $this->assertFalse(LeadStatus::Rejected->isPending());
    }

    /**
     * Test isAccepted method for Accepted status.
     */
    public function test_is_accepted_returns_true_for_accepted(): void
    {
        $this->assertTrue(LeadStatus::Accepted->isAccepted());
    }

    /**
     * Test isAccepted method for Pending status.
     */
    public function test_is_accepted_returns_false_for_pending(): void
    {
        $this->assertFalse(LeadStatus::Pending->isAccepted());
    }

    /**
     * Test isAccepted method for Rejected status.
     */
    public function test_is_accepted_returns_false_for_rejected(): void
    {
        $this->assertFalse(LeadStatus::Rejected->isAccepted());
    }

    /**
     * Test isRejected method for Rejected status.
     */
    public function test_is_rejected_returns_true_for_rejected(): void
    {
        $this->assertTrue(LeadStatus::Rejected->isRejected());
    }

    /**
     * Test isRejected method for Pending status.
     */
    public function test_is_rejected_returns_false_for_pending(): void
    {
        $this->assertFalse(LeadStatus::Pending->isRejected());
    }

    /**
     * Test isRejected method for Accepted status.
     */
    public function test_is_rejected_returns_false_for_accepted(): void
    {
        $this->assertFalse(LeadStatus::Accepted->isRejected());
    }

    /**
     * Test color method returns correct color for Accepted.
     */
    public function test_color_returns_green_for_accepted(): void
    {
        $this->assertEquals('green', LeadStatus::Accepted->color());
    }

    /**
     * Test color method returns correct color for Pending.
     */
    public function test_color_returns_yellow_for_pending(): void
    {
        $this->assertEquals('yellow', LeadStatus::Pending->color());
    }

    /**
     * Test color method returns correct color for Rejected.
     */
    public function test_color_returns_grey_for_rejected(): void
    {
        $this->assertEquals('grey', LeadStatus::Rejected->color());
    }

    /**
     * Test enum can be instantiated from string value.
     */
    public function test_can_instantiate_from_string(): void
    {
        $pendingStatus = LeadStatus::from('pending');
        $acceptedStatus = LeadStatus::from('accepted');
        $rejectedStatus = LeadStatus::from('rejected');
        
        $this->assertSame(LeadStatus::Pending, $pendingStatus);
        $this->assertSame(LeadStatus::Accepted, $acceptedStatus);
        $this->assertSame(LeadStatus::Rejected, $rejectedStatus);
    }

    /**
     * Test tryFrom returns null for invalid value.
     */
    public function test_try_from_returns_null_for_invalid_value(): void
    {
        $result = LeadStatus::tryFrom('invalid');
        
        $this->assertNull($result);
    }
}
