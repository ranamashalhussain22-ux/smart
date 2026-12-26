<?php

namespace Tests\Feature;

use Tests\TestCase;

class UploadRouteTest extends TestCase
{
    public function test_upload_path_redirects_to_homepage_upload_form(): void
    {
        $this->get('/upload')
            ->assertRedirect('/#upload');
    }
}
