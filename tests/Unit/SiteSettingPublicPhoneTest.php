<?php

namespace Tests\Unit;

use App\Models\SiteSetting;
use PHPUnit\Framework\TestCase;

class SiteSettingPublicPhoneTest extends TestCase
{
    public function test_placeholder_phone_is_hidden(): void
    {
        $site = new SiteSetting(['phone' => '+263 77 000 0000']);

        $this->assertNull($site->publicPhone());
        $this->assertFalse($site->hasPublicPhone());
        $this->assertNull($site->whatsappDigits());
    }

    public function test_real_phone_is_shown(): void
    {
        $site = new SiteSetting(['phone' => '+263 77 212 3456']);

        $this->assertSame('+263 77 212 3456', $site->publicPhone());
        $this->assertTrue($site->hasPublicPhone());
    }
}
