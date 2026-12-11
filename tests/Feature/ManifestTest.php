<?php

namespace Tests\Feature;

use Tests\TestCase;

class ManifestTest extends TestCase
{
    public function test_manifest_is_public_with_correct_content_type(): void
    {
        $this->get('/manifest.webmanifest')
            ->assertOk()
            ->assertHeader('content-type', 'application/manifest+json');
    }

    public function test_manifest_defaults_to_public_for_landing_and_unknown(): void
    {
        foreach (['/manifest.webmanifest', '/manifest.webmanifest?community=tidak-ada'] as $url) {
            $this->get($url)->assertOk()
                ->assertJsonPath('id', '/')
                ->assertJsonPath('start_url', '/')
                ->assertJsonPath('scope', '/');
        }
    }

    public function test_manifest_for_community_is_scoped_with_shortcuts(): void
    {
        $res = $this->get('/manifest.webmanifest?community=fad')->assertOk();

        $res->assertJsonPath('id', '/fad')
            ->assertJsonPath('start_url', '/fad/dashboard')
            ->assertJsonPath('scope', '/fad/')
            ->assertJsonPath('theme_color', '#0f766e');

        $shortcutUrls = array_column($res->json('shortcuts'), 'url');
        $this->assertContains('/fad/dashboard', $shortcutUrls);
        $this->assertContains('/fad/reports/create', $shortcutUrls);
        $this->assertContains('/fad/reports', $shortcutUrls);
    }

    public function test_manifest_icons_separate_any_and_maskable(): void
    {
        $icons = $this->get('/manifest.webmanifest?community=genre')->assertOk()->json('icons');

        $this->assertCount(4, $icons);

        $maskable = array_values(array_filter($icons, fn ($i) => $i['purpose'] === 'maskable'));
        $any = array_values(array_filter($icons, fn ($i) => $i['purpose'] === 'any'));

        $this->assertCount(2, $maskable);
        $this->assertCount(2, $any);

        // Ikon maskable WAJIB menunjuk berkas *-maskable.png (safe zone).
        foreach ($maskable as $icon) {
            $this->assertStringContainsString('-maskable.png', $icon['src']);
        }
        foreach ($any as $icon) {
            $this->assertStringNotContainsString('-maskable.png', $icon['src']);
        }

        $this->assertSame(['192x192', '512x512'], array_column($any, 'sizes'));
    }
}
