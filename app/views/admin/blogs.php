<?php
// Admin Blogs View
$blogs = $blogs ?? [];
?>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="fw-700">Blog / News Articles</div>
    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#blogModal" onclick="clearBlogForm()">
      <i class="fas fa-plus me-1"></i> New Article
    </button>
  </div>
  <div class="admin-card-body">
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>Banner</th>
            <th>Title & Category</th>
            <th>Stats</th>
            <th>Author</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($blogs)): ?>
          <tr><td colspan="7" class="text-center py-5 text-muted">No blog articles found.</td></tr>
          <?php else: foreach($blogs as $b): ?>
          <tr>
            <td>
              <?php if(!empty($b['banner_path'])): ?>
              <img src="<?= base_url . $b['banner_path'] ?>" style="width:50px;height:40px;object-fit:cover;border-radius:6px">
              <?php else: ?>
              <div style="width:50px;height:40px;background:#f1f5f9;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#cbd5e1;font-size:10px">NO IMG</div>
              <?php endif; ?>
            </td>
            <td>
              <div class="fw-700 small"><?= Security::e($b['title']) ?></div>
              <div class="text-muted" style="font-size:10px"><i class="fas fa-tag me-1 text-primary"></i><?= Security::e($b['category']) ?></div>
            </td>
            <td>
              <div class="small"><i class="fas fa-eye me-1 text-muted"></i><?= number_format($b['views']) ?> views</div>
              <?php if($b['is_featured']): ?><span class="badge bg-warning text-dark px-2 mt-1" style="font-size:10px">Featured</span><?php endif; ?>
            </td>
            <td><div class="small fw-600"><?= Security::e($b['author_firstname'] ?? 'Admin') ?></div></td>
            <td>
              <span class="badge-status-<?= $b['status']?'active':'inactive' ?>"><?= $b['status']?'Public':'Draft' ?></span>
            </td>
            <td class="small text-muted"><?= date('M d, Y', strtotime($b['date_created'])) ?></td>
            <td>
              <button class="btn-action btn-edit me-1" onclick='editBlog(<?= json_encode($b) ?>)'><i class="fas fa-edit"></i></button>
              <button class="btn-action btn-delete" onclick="confirmDelete('<?= base_url ?>admin/?admin_action=delete_blog', <?= $b['id'] ?>, 'Blog Post')"><i class="fas fa-trash-alt"></i></button>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Blog Modal -->
<div class="modal fade" id="blogModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form class="modal-content" id="blogForm" enctype="multipart/form-data">
      <div class="modal-header">
        <h5 class="modal-title fw-700">Article Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" name="id" id="blog_id" value="0">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        <div class="row mb-3">
          <div class="col-md-8">
            <label class="form-label">Title</label>
            <input type="text" name="title" id="blog_title" class="form-control" placeholder="Benefits of regular savings..." required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Category</label>
            <input type="text" name="category" id="blog_category" class="form-control" placeholder="News, Tips, etc." value="News">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Short Excerpt (Manual summary)</label>
          <textarea name="excerpt" id="blog_excerpt" class="form-control" rows="2" placeholder="Brief summary for list views..."></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Content (HTML allowed)</label>
          <textarea name="content" id="blog_content" class="form-control" rows="10" placeholder="Main article body..."></textarea>
        </div>
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Banner Image</label>
            <input type="file" name="banner" class="form-control" accept="image/*">
          </div>
          <div class="col-md-3 mt-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="blogFeatured">
              <label class="form-check-label small fw-600" for="blogFeatured">Featured</label>
            </div>
          </div>
          <div class="col-md-3 mt-4">
             <div class="form-check">
              <input class="form-check-input" type="checkbox" name="status" value="1" id="blogStatus" checked>
              <label class="form-check-label small fw-600" for="blogStatus">Published</label>
            </div>
          </div>
        </div>
        <div class="row">
           <div class="col-md-6">
              <label class="form-label">Meta Description (SEO)</label>
              <input type="text" name="meta_description" id="blog_meta" class="form-control" placeholder="SEO summary...">
           </div>
           <div class="col-md-6">
              <label class="form-label">Keywords (SEO)</label>
              <input type="text" name="keywords" id="blog_keywords" class="form-control" placeholder="sacco, savings, tips...">
           </div>
        </div>
      </div>
      <div class="modal-footer bg-light border-0 px-4 py-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">Save Article</button>
      </div>
    </form>
  </div>
</div>

<script>
function clearBlogForm(){
  document.getElementById('blogForm').reset();
  document.getElementById('blog_id').value = 0;
}
function editBlog(b){
  clearBlogForm();
  document.getElementById('blog_id').value = b.id;
  document.getElementById('blog_title').value = b.title;
  document.getElementById('blog_category').value = b.category || 'News';
  document.getElementById('blog_excerpt').value = b.excerpt || '';
  document.getElementById('blog_content').value = b.content || '';
  document.getElementById('blog_meta').value = b.meta_description || '';
  document.getElementById('blog_keywords').value = b.keywords || '';
  document.getElementById('blogFeatured').checked = (b.is_featured == 1);
  document.getElementById('blogStatus').checked = (b.status == 1);
  new bootstrap.Modal(document.getElementById('blogModal')).show();
}
document.getElementById('blogForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_blog', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Article';
      if(d.status === 'success'){ adminToast('Article saved!', 'success'); setTimeout(()=>location.reload(), 800); }
      else adminToast('Error saving article.', 'error');
    });
});
</script>
