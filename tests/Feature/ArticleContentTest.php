<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleContentTest extends TestCase
{
    use RefreshDatabase;

    private function show(string $content)
    {
        $article = Article::create([
            'title' => 'Greffage', 'slug' => 'greffage', 'category' => 'Conseils', 'excerpt' => 'Résumé',
            'content' => $content, 'status' => 'published', 'published_at' => now()->subMinute(),
        ]);

        return $this->get(route('blog.show', $article->slug))->assertOk();
    }

    public function test_images_are_displayed_with_description_and_caption(): void
    {
        $this->show("Texte\n\n![Greffe en fente](/storage/articles/contenu/a.jpg \"Étape 3\")\n\n![B](https://agrikoom.sn/b.webp)")
            ->assertSee('<figure><img src="/storage/articles/contenu/a.jpg" alt="Greffe en fente" loading="lazy" decoding="async"><figcaption>Étape 3</figcaption></figure>', false)
            ->assertSee('<img src="https://agrikoom.sn/b.webp" alt="B"', false);
    }

    public function test_tables_are_displayed_and_incomplete_rows_are_completed(): void
    {
        $this->show("Avant\n| Zone | Période |\n| --- | :---: |\n| **Thiès** | Mai |\n| Dakar |\nAprès")
            ->assertSee('<thead><tr><th scope="col">Zone</th><th scope="col">Période</th></tr></thead>', false)
            ->assertSee('<tr><td><strong>Thiès</strong></td><td>Mai</td></tr><tr><td>Dakar</td><td></td></tr>', false)
            ->assertSee('<p>Avant</p>', false)
            ->assertSee('<p>Après</p>', false);
    }

    public function test_unsafe_content_is_never_rendered_as_html(): void
    {
        $this->show("![x](javascript:alert(1))\n\n![\"><script>alert(2)</script>](/storage/a.jpg)\n\n| <b>A</b> |\n| --- |\n| <i>1</i> |")
            ->assertDontSee('src="javascript:', false)
            ->assertDontSee('<script>alert(2)', false)
            ->assertDontSee('<b>A</b>', false)
            ->assertDontSee('<i>1</i>', false);
    }

    public function test_existing_formatting_is_unchanged(): void
    {
        $this->show("## Titre\n\n- un\n- deux\n\n1. a\n2. b\n\n> note\n\nA | B sans tableau")
            ->assertSee('<h2 id="titre">Titre</h2>', false)
            ->assertSee('<ul><li>un</li><li>deux</li></ul>', false)
            ->assertSee('<ol><li>a</li><li>b</li></ol>', false)
            ->assertSee('<blockquote><p>note</p></blockquote>', false)
            ->assertSee('<p>A | B sans tableau</p>', false);
    }

    public function test_only_an_admin_can_upload_images_and_only_safe_formats(): void
    {
        Storage::fake('public');
        $url = route('admin.articles.images.store');
        $image = fn () => ['image' => UploadedFile::fake()->image('a.jpg', 1080, 1280)];

        $this->postJson($url, $image())->assertUnauthorized();
        $user = User::factory()->create();
        $this->actingAs($user)->postJson($url, $image())->assertForbidden();

        $user->forceFill(['is_admin' => true])->save();
        $path = $this->actingAs($user)->postJson($url, $image())->assertCreated()->json('url');
        $this->assertStringStartsWith('/storage/articles/contenu/', $path);
        Storage::disk('public')->assertExists(substr($path, strlen('/storage/')));

        $svg = UploadedFile::fake()->createWithContent('a.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
        $this->actingAs($user)->postJson($url, ['image' => $svg])->assertUnprocessable();
    }
}
