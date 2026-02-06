<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Post;
use Walu\Core\Controller;
use Walu\Core\Exceptions\NotFoundException;
use Walu\Core\Request;
use Walu\Core\Response;
use Walu\Core\View;

final class PostController extends Controller
{
    public function __construct(Request $request, View $view, private Post $posts)
    {
        parent::__construct($request, $view);
    }

    public function index(): Response
    {
        return $this->render('posts/index', [
            'title' => 'Posts',
            'posts' => $this->posts->all(),
        ]);
    }

    public function show(string $id): Response
    {
        $post = $this->posts->find($id);
        if (! $post) {
            throw new NotFoundException('Post not found.');
        }

        return $this->render('posts/show', [
            'title' => $post['title'] ?? 'Post',
            'post' => $post,
        ]);
    }

    public function create(): Response
    {
        return $this->render('posts/create', [
            'title' => 'New Post',
            'errors' => [],
            'old' => [],
            'action' => '/posts',
        ]);
    }

    public function store(): Response
    {
        $data = [
            'title' => (string) $this->request->post('title', ''),
            'body' => (string) $this->request->post('body', ''),
        ];

        if (! $this->posts->validate($data)) {
            return $this->render('posts/create', [
                'title' => 'New Post',
                'errors' => $this->posts->errors(),
                'old' => $data,
                'action' => '/posts',
            ], 422);
        }

        $post = $this->posts->create($data);

        return $this->redirect('/posts/' . $post->getKey());
    }

    public function edit(string $id): Response
    {
        $post = $this->posts->find($id);
        if (! $post) {
            throw new NotFoundException('Post not found.');
        }

        return $this->render('posts/edit', [
            'title' => 'Edit Post',
            'post' => $post,
            'errors' => [],
            'action' => '/posts/' . $id,
        ]);
    }

    public function update(string $id): Response
    {
        $post = $this->posts->find($id);
        if (! $post) {
            throw new NotFoundException('Post not found.');
        }

        $data = [
            'title' => (string) $this->request->post('title', ''),
            'body' => (string) $this->request->post('body', ''),
        ];

        if (! $this->posts->validate($data)) {
        $post->fill($data);

        return $this->render('posts/edit', [
            'title' => 'Edit Post',
            'post' => $post,
            'errors' => $this->posts->errors(),
            'action' => '/posts/' . $id,
        ], 422);
        }

        $post->update($data);

        return $this->redirect('/posts/' . $id);
    }

    public function confirmDelete(string $id): Response
    {
        $post = $this->posts->find($id);
        if (! $post) {
            throw new NotFoundException('Post not found.');
        }

        return $this->render('posts/delete', [
            'title' => 'Delete Post',
            'post' => $post,
        ]);
    }

    public function destroy(string $id): Response
    {
        $post = $this->posts->find($id);
        if (! $post) {
            throw new NotFoundException('Post not found.');
        }

        $post->delete();

        return $this->redirect('/posts');
    }
}
