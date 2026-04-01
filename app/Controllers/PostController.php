<?php

namespace App\Controllers;

use App\Models\PostModel;
use CodeIgniter\HTTP\RedirectResponse;

class PostController extends BaseController
{
    protected $postModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->postModel = new PostModel();
    }

    public function index()
    {
        $data['posts'] = $this->postModel->paginate(10);
        $data['pager'] = $this->postModel->pager;
        return view('posts/index', $data);
    }

    public function new()
    {
        return view('posts/create');
    }

    public function create()
    {
        if (!$this->validate([
            'title' => 'required|min_length[3]',
            'content' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        
        $slug = url_title($this->request->getPost('title'), '-', true);
        $postData = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status') ?? 'draft',
        ];

        if ($this->postModel->insert($postData)) {
            return redirect()->to('/posts')->with('success', 'Post created successfully.');
        }

        return redirect()->back()->with('error', 'Failed to create post.');
    }

    public function show($id = null)
    {
        $data['post'] = $this->postModel->find($id);
        if (empty($data['post'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('posts/show', $data);
    }

    public function edit($id = null)
    {
        $data['post'] = $this->postModel->find($id);
        if (empty($data['post'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('posts/edit', $data);
    }

    public function update($id = null): RedirectResponse
    {
        $post = $this->postModel->find($id);
        if (empty($post)) {
            return redirect()->to('/posts')->with('error', 'Post not found.');
        }

        if (!$this->validate([
            'title' => 'required|min_length[3]',
            'content' => 'required',
        ])) {
            return view('posts/edit', ['errors' => $this->validator->getErrors(), 'post' => $post]);
        }

        $slug = url_title($this->request->getPost('title'), '-', true);
        $postData = [
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status') ?? 'draft',
        ];

        if ($this->postModel->update($id, $postData)) {
            return redirect()->to('/posts')->with('success', 'Post updated successfully.');
        }

        return redirect()->back()->with('error', 'Failed to update post.');
    }

    public function delete($id = null): RedirectResponse
    {
        $post = $this->postModel->find($id);
        if (empty($post)) {
            return redirect()->to('/posts')->with('error', 'Post not found.');
        }

        if ($this->postModel->delete($id)) {
            return redirect()->to('/posts')->with('success', 'Post deleted successfully.');
        }

        return redirect()->back()->with('error', 'Failed to delete post.');
    }
}
