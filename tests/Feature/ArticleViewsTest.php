<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Support\ArticleViews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ArticleViewsTest extends TestCase
{
    use RefreshDatabase;

    private const PHONE = ['User-Agent' => 'Mozilla/5.0 (Linux; Android 14) Mobile'];

    private function article(array $data = []): Article
    {
        return Article::create($data + [
            'title' => 'Greffage', 'slug' => 'greffage', 'category' => 'Conseils', 'excerpt' => 'Résumé', 'content' => 'Texte',
            'status' => 'published', 'published_at' => now()->subMinute(), 'views_count' => 440,
        ]);
    }

    public function test_old_views_are_reset_only_once(): void
    {
        $article = $this->article();
        ArticleViews::available();
        $this->assertSame(0, $article->fresh()->views_count);

        $this->get('/blog/greffage', self::PHONE)->assertOk();
        Cache::flush();
        ArticleViews::available();
        $this->assertSame(1, $article->fresh()->views_count);
    }

    public function test_only_real_readers_count_and_once_per_visit(): void
    {
        $article = $this->article();
        $updated = $article->fresh()->updated_at;
        $this->get('/blog/greffage', ['User-Agent' => 'Googlebot/2.1'])->assertOk();
        $this->get('/blog/greffage', self::PHONE + ['Sec-Fetch-Dest' => 'empty'])->assertOk();
        $this->get('/blog/greffage?app=1', self::PHONE)->assertOk();
        ArticleViews::available();
        $this->assertSame(0, $article->fresh()->views_count);

        $this->travel(1)->minutes();
        $this->get('/blog/greffage', self::PHONE);
        $this->get('/blog/greffage', self::PHONE);
        $this->getJson('/blog/greffage/vue', self::PHONE)->assertOk()->assertJson(['vues' => 1]);
        $this->travel(7)->hours();
        $this->getJson('/blog/greffage/vue', self::PHONE)->assertJson(['vues' => 2]);
        $this->assertTrue($updated->equalTo($article->fresh()->updated_at));
    }

    public function test_admin_does_not_count_and_sees_the_reset_total(): void
    {
        $article = $this->article();
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get('/admin/articles')->assertOk()->assertSee('vues depuis le 24/12/2026')->assertDontSee('440');
        $this->actingAs($admin)->get('/blog/greffage', self::PHONE)->assertOk();
        $this->assertSame(0, $article->fresh()->views_count);
    }

    public function test_a_published_article_keeps_its_address_when_the_title_changes(): void
    {
        $article = $this->article(['content' => "## L'oignon <b>\n\nTexte\n\n## Suite\n\nTexte"]);
        $admin = User::factory()->create(['is_admin' => true]);
        $data = ['title' => 'Nouveau titre', 'category' => 'Conseils', 'excerpt' => 'Résumé', 'content' => $article->content,
            'author_name' => 'Alioune Fall', 'status' => 'published', 'reading_time' => 5, 'published_at' => $article->published_at->format('Y-m-d\TH:i')];
        $this->actingAs($admin)->patch('/admin/articles/'.$article->id, $data)->assertRedirect();
        $this->assertSame(['Nouveau titre', 'greffage'], [$article->fresh()->title, $article->fresh()->slug]);
        $this->get('/blog/greffage')->assertOk()->assertDontSee('&amp;#039;', false)->assertDontSee('<b>', false);

        $draft = $this->article(['slug' => 'brouillon', 'status' => 'draft', 'published_at' => null]);
        $this->actingAs($admin)->patch('/admin/articles/'.$draft->id, ['status' => 'draft', 'published_at' => null] + $data)->assertRedirect();
        $this->assertSame('nouveau-titre', $draft->fresh()->slug);
    }
}
