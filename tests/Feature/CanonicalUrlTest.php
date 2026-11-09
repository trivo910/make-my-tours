<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanonicalUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_have_one_self_referencing_canonical_url(): void
    {
        foreach ([
            '/',
            '/about',
            '/tempo-traveller-hire',
            '/bus-hire',
            '/urbania',
            '/faqs',
            '/contact',
            '/blog',
        ] as $path) {
            $response = $this->get($path)->assertOk();
            $canonical = '<link rel="canonical" href="'.url($path).'">';

            $response->assertSee($canonical, false);
            $this->assertSame(1, substr_count($response->getContent(), '<link rel="canonical"'));
        }
    }
}
