<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_navigation(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('BookSwap')
            ->assertSee('Книги')
            ->assertSee('Категорії')
            ->assertSee('Теги');
    }

    public function test_index_page_displays_books_with_relations(): void
    {
        $category = Category::factory()->create(['name' => 'Українська класика']);
        $tag = Tag::factory()->create(['name' => 'Топ обмінів']);
        $book = Book::factory()->create([
            'category_id' => $category->id,
            'title' => 'Тигролови',
        ]);
        $book->tags()->attach($tag->id);

        $response = $this->get('/books');

        $response->assertStatus(200)
            ->assertSee('Тигролови')
            ->assertSee('Українська класика')
            ->assertSee('Топ обмінів')
            ->assertSee('Додати нову книгу');
    }

    public function test_create_form_validates_input(): void
    {
        $response = $this->post('/books', [
            'title' => '',
            'author' => '',
            'isbn' => '',
            'publication_year' => 'invalid',
            'category_id' => '',
        ]);

        $response->assertSessionHasErrors([
            'title',
            'author',
            'isbn',
            'publication_year',
            'category_id',
        ]);
    }

    public function test_can_create_update_and_delete_book_via_forms(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();

        $createResponse = $this->post('/books', [
            'category_id' => $category->id,
            'title' => 'Місто',
            'author' => 'Валер\'ян Підмогильний',
            'isbn' => '978-966-03-8210-7',
            'publication_year' => 1928,
            'available' => '1',
            'tags' => $tags->pluck('id')->toArray(),
        ]);

        $createResponse->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $book = Book::where('isbn', '978-966-03-8210-7')->firstOrFail();

        $this->get(route('books.edit', $book))
            ->assertStatus(200)
            ->assertSee('Місто');

        $updateResponse = $this->put(route('books.update', $book), [
            'category_id' => $category->id,
            'title' => 'Місто (оновлене видання)',
            'author' => 'Валер\'ян Підмогильний',
            'isbn' => '978-966-03-8210-7',
            'publication_year' => 1928,
            'available' => '1',
            'tags' => [$tags->first()->id],
        ]);

        $updateResponse->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Місто (оновлене видання)',
        ]);

        $deleteResponse = $this->delete(route('books.destroy', $book));
        $deleteResponse->assertRedirect(route('books.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_categories_and_tags_pages_load_successfully(): void
    {
        $category = Category::factory()->create(['name' => 'Фентезі']);
        $tag = Tag::factory()->create(['name' => 'Новинка']);

        $this->get('/categories')->assertStatus(200)->assertSee($category->name);
        $this->get('/tags')->assertStatus(200)->assertSee($tag->name);
    }
}
