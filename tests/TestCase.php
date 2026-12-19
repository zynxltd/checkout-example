<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Tests never read or change content saved in the CMS
        Storage::fake('cms');
        config(['demo-preview.auth_enabled' => false, 'cms.disk' => 'cms']);
    }
}
