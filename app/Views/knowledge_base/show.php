<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2><?= esc($entry['title']) ?></h2>
            <div>
                <a href="<?= site_url('knowledge-base') ?>" class="btn btn-secondary">Back to List</a>
                <a href="<?= site_url('knowledge-base/'.$entry['id'].'/edit') ?>" class="btn btn-warning">Edit</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Project Code:</div>
                <div class="col-md-9"><?= esc($entry['project_code']) ?></div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Status:</div>
                <div class="col-md-9">
                    <span class="badge bg-<?= $entry['status'] == 'Solved' ? 'success' : ($entry['status'] == 'Open' ? 'danger' : 'warning') ?>">
                        <?= esc($entry['status']) ?>
                    </span>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Rating:</div>
                <div class="col-md-9">
                    <?php for($i = 0; $i < $entry['rating']; $i++): ?>
                        <i class="fas fa-star text-warning"></i>
                    <?php endfor; ?>
                    <?php for($i = $entry['rating']; $i < 5; $i++): ?>
                        <i class="far fa-star"></i>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Created:</div>
                <div class="col-md-9"><?= $entry['created_at'] ?> by <?= esc($entry['created_by']) ?></div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Last Modified:</div>
                <div class="col-md-9"><?= $entry['modified_at'] ?> by <?= esc($entry['modified_by']) ?></div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Solution:</div>
                <div class="col-md-9">
                    <div class="p-3 bg-light">
                        <?= nl2br(esc($entry['solution'])) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h4 class="mb-0">Comments</h4>
        </div>
        <div class="card-body">
            <?php if (session()->getFlashdata('message')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('message')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach(session()->getFlashdata('errors') as $err): ?>
                        <div><?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (auth()->loggedIn()): ?>
            <form method="post" action="<?= site_url('knowledge-base/comments') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="knowledge_base_id" value="<?= (int) $entry['id'] ?>" />
                <div class="mb-3">
                    <label for="comment" class="form-label">Add a comment</label>
                    <textarea id="comment" name="comment" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>
            <?php else: ?>
                <p><a href="<?= site_url('login') ?>">Log in</a> to add a comment.</p>
            <?php endif; ?>

            <hr />

            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $c): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <strong><?= esc($c['author']) ?></strong>
                            <small class="text-muted"><?= esc($c['created_at']) ?></small>
                        </div>
                        <div class="mt-1"><?= nl2br(esc($c['comment'])) ?></div>
                        <?php if (auth()->loggedIn() && auth()->user()->username === $c['author']): ?>
                            <form class="mt-2" method="post" action="<?= site_url('knowledge-base/comments/'.$c['id']) ?>" onsubmit="return confirm('Delete this comment?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE" />
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <hr />
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No comments yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>