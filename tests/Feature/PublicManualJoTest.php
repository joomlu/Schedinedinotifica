<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicManualJoTest extends TestCase
{
    public function test_manuale_pubblico_completo_integrato_senza_studio(): void
    {
        $html = $this->get('/manuali')->assertOk()->getContent();
        $this->assertStringContainsString('href="/manuali" aria-current="page"', $html);
        $this->assertStringContainsString('Impara con Jo', $html);
        $this->assertStringContainsString('class="interior-hero"', $html);
        $this->assertStringContainsString('role="tablist"', $html);
        $this->assertStringContainsString('id="jo-panel-testo"', $html);
        preg_match('~<script id="jo-course" type="application/json">(.*?)</script>~s', $html, $match);
        $lessons = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR)['lessons'];
        $this->assertCount(215, $lessons);
        $this->assertCount(215, array_unique(array_column($lessons, 'id')));
        $this->assertCount(17, array_unique(array_column($lessons, 'module')));
        $steps = 0;
        foreach ($lessons as $lesson) {
            $this->assertStringStartsWith('https://videos.tanggo.software/', $lesson['url']);
            $this->assertStringEndsWith('.mp4', $lesson['url']);
            $this->assertNotEmpty($lesson['steps']);
            $steps += count($lesson['steps']);
        }
        $this->assertSame(649, $steps);
        foreach (['<iframe', 'tanggo-video-studio', 'project_id', 'render_id', 'upload_stato', '/Users/'] as $internal) {
            $this->assertStringNotContainsString($internal, $html);
        }
        $this->assertStringContainsString('<noscript>', $html);
        foreach (['/', '/demo', '/moduli', '/ampliamenti', '/prezzi', '/contatti', '/privacy', '/cookie', '/note-legali'] as $url) {
            $this->get($url)->assertOk()->assertSee('href="/manuali"', false);
        }
        foreach (['manuali-jo.js', 'manuali-jo.css', 'jo-search.js'] as $asset) {
            $this->get('/site-assets/'.$asset)->assertOk();
            $this->assertSame(file_get_contents(base_path('web/assets/'.$asset)), file_get_contents(public_path('site-assets/'.$asset)));
        }
    }
}
