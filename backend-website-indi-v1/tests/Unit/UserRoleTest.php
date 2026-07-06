<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    /**
     * Test that UserRole enum has Admin case.
     */
    public function test_has_admin_case(): void
    {
        $this->assertEquals('admin', UserRole::Admin->value);
    }

    /**
     * Test that UserRole enum has Staff case.
     */
    public function test_has_staff_case(): void
    {
        $this->assertEquals('staff', UserRole::Staff->value);
    }

    /**
     * Test Admin label.
     */
    public function test_admin_label(): void
    {
        $this->assertEquals('Administrator', UserRole::Admin->label());
    }

    /**
     * Test Staff label.
     */
    public function test_staff_label(): void
    {
        $this->assertEquals('Staff Member', UserRole::Staff->label());
    }

    /**
     * Test values method returns all role values.
     */
    public function test_values_method(): void
    {
        $values = UserRole::values();
        
        $this->assertIsArray($values);
        $this->assertCount(2, $values);
        $this->assertContains('admin', $values);
        $this->assertContains('staff', $values);
    }

    /**
     * Test options method returns role value-label pairs.
     */
    public function test_options_method(): void
    {
        $options = UserRole::options();
        
        $this->assertIsArray($options);
        $this->assertCount(2, $options);
        $this->assertEquals('Administrator', $options['admin']);
        $this->assertEquals('Staff Member', $options['staff']);
    }

    /**
     * Test isAdmin method for Admin role.
     */
    public function test_is_admin_returns_true_for_admin(): void
    {
        $this->assertTrue(UserRole::Admin->isAdmin());
    }

    /**
     * Test isAdmin method for Staff role.
     */
    public function test_is_admin_returns_false_for_staff(): void
    {
        $this->assertFalse(UserRole::Staff->isAdmin());
    }

    /**
     * Test isStaff method for Staff role.
     */
    public function test_is_staff_returns_true_for_staff(): void
    {
        $this->assertTrue(UserRole::Staff->isStaff());
    }

    /**
     * Test isStaff method for Admin role.
     */
    public function test_is_staff_returns_false_for_admin(): void
    {
        $this->assertFalse(UserRole::Admin->isStaff());
    }

    /**
     * Test enum can be instantiated from string value.
     */
    public function test_can_instantiate_from_string(): void
    {
        $adminRole = UserRole::from('admin');
        $staffRole = UserRole::from('staff');
        
        $this->assertSame(UserRole::Admin, $adminRole);
        $this->assertSame(UserRole::Staff, $staffRole);
    }

    /**
     * Test tryFrom returns null for invalid value.
     */
    public function test_try_from_returns_null_for_invalid_value(): void
    {
        $result = UserRole::tryFrom('invalid');
        
        $this->assertNull($result);
    }
}
