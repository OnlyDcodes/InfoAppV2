<?php

namespace App\Controllers;

use App\Models\CommentModel;
use CodeIgniter\HTTP\RedirectResponse;

class Comments extends BaseController
{
    public function store(): RedirectResponse
    {
        $rules = [
            'knowledge_base_id' => 'required|integer',
            'comment'           => 'required|min_length[1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CommentModel();
        $data = [
            'knowledge_base_id' => (int) $this->request->getPost('knowledge_base_id'),
            'author'            => auth()->user()->username,
            'comment'           => $this->request->getPost('comment'),
        ];

        if (! $model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }

        return redirect()->back()->with('message', 'Comment added');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new CommentModel();
        $comment = $model->find($id);
        if (! $comment) {
            return redirect()->back()->with('error', 'Comment not found');
        }

        // Only author can delete their comment
        if ($comment['author'] !== auth()->user()->username) {
            return redirect()->back()->with('error', 'Not authorized to delete this comment');
        }

        $model->delete($id);
        return redirect()->back()->with('message', 'Comment deleted');
    }
}


