<?php

declare(strict_types=1);

namespace App\Http\Requests\Book;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $book = $this->route('book');
        $bookId = $book instanceof Book ? $book->id : $book;
        $isApi = $this->is('api/*');

        return [
            'category_id' => [$isApi ? 'sometimes' : 'required', 'integer', 'exists:categories,id'],
            'title' => [$isApi ? 'sometimes' : 'required', 'string', 'min:2', 'max:255'],
            'author' => [$isApi ? 'sometimes' : 'required', 'string', 'min:2', 'max:255'],
            'isbn' => [
                $isApi ? 'sometimes' : 'required',
                'string',
                'min:10',
                'max:20',
                Rule::unique('books', 'isbn')->ignore($bookId),
            ],
            'publication_year' => [$isApi ? 'sometimes' : 'required', 'integer', 'min:1450', 'max:2026'],
            'available' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }
}
