<?php

declare(strict_types=1);

namespace App\Models;

use Walu\Core\EloquentModel;

final class Post extends EloquentModel
{
    protected $table = 'posts';
    protected $fillable = ['title', 'body'];
    public $timestamps = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|max:255',
            'body' => 'required',
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'title.max' => 'Title must be under 255 characters.',
            'body.required' => 'Body is required.',
        ];
    }
}
