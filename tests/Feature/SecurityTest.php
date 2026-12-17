<?php

namespace Tests\Feature;

use Tests\TestCase;

class SecurityTest extends TestCase
{
    public function test_public_deploy_route_no_longer_exists(): void
    {
        $this->get('/deploy-now-agrikoom')->assertNotFound();
        $this->get('/deploy-now-agrikoom?key=test')->assertNotFound();
    }
}
