<?php
/**
 * Language Editor View
 * Search and edit English/Luganda translations
 */
?>

<div class="admin-card">
    <div class="admin-card-header bg-white border-bottom">
        <div class="d-flex align-items-center gap-3 w-100">
            <div class="input-group" style="max-width: 400px;">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" id="langSearch" class="form-control border-start-0 ps-0" placeholder="Search for any word (English or Luganda)...">
            </div>
            <div class="ms-auto text-muted small">
                <i class="fas fa-info-circle me-1"></i> Changes will take effect immediately on the public site.
            </div>
        </div>
    </div>
    <div class="admin-card-body">
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
            <table class="table table-hover align-middle mb-0" id="langTable">
                <thead class="sticky-top bg-light" style="z-index: 5;">
                    <tr>
                        <th style="width: 25%;">Key</th>
                        <th style="width: 30%;">English</th>
                        <th style="width: 35%;">Luganda</th>
                        <th style="width: 10%;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($translations as $t): ?>
                    <tr data-search="<?= strtolower($t['key'] . ' ' . $t['en'] . ' ' . $t['lg']) ?>">
                        <td><code class="text-primary small"><?= Security::e($t['key']) ?></code></td>
                        <td><div class="text-truncate" style="max-width: 250px;"><?= Security::e($t['en']) ?></div></td>
                        <td><div class="text-truncate" style="max-width: 300px;"><?= Security::e($t['lg']) ?></div></td>
                        <td class="text-center">
                            <button class="btn btn-action btn-edit" onclick="editLang(<?= htmlspecialchars(json_encode($t)) ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="noResults" class="p-5 text-center d-none">
            <i class="fas fa-search fs-1 text-muted mb-3"></i>
            <h5 class="text-muted">No matching translations found.</h5>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="langModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <form id="langForm">
                <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
                <input type="hidden" name="key" id="editKey">
                <div class="modal-header">
                    <h5 class="modal-title fw-800"><i class="fas fa-language me-2"></i>Edit Translation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-muted small">Translation Key</label>
                        <div class="p-2 bg-light rounded-3 fw-bold text-primary" id="dispKey"></div>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">English (en.php)</label>
                            <textarea class="form-control" name="en" id="editEn" rows="4" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Luganda (lg.php)</label>
                            <textarea class="form-control" name="lg" id="editLg" rows="4" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3 border-0">
                    <button type="button" class="btn btn-link text-muted text-decoration-none" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-bcps px-4 fw-800">Update Wordings</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('langSearch').addEventListener('input', function(e) {
    var q = e.target.value.toLowerCase();
    var rows = document.querySelectorAll('#langTable tbody tr');
    var found = 0;
    rows.forEach(row => {
        var text = row.getAttribute('data-search');
        if (text.includes(q)) {
            row.classList.remove('d-none');
            found++;
        } else {
            row.classList.add('d-none');
        }
    });
    document.getElementById('noResults').classList.toggle('d-none', found > 0);
    document.getElementById('langTable').classList.toggle('d-none', found === 0);
});

var _langModal = new bootstrap.Modal(document.getElementById('langModal'));

function editLang(data) {
    document.getElementById('editKey').value = data.key;
    document.getElementById('dispKey').textContent = data.key;
    document.getElementById('editEn').value = data.en;
    document.getElementById('editLg').value = data.lg;
    _langModal.show();
}

document.getElementById('langForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var btn = this.querySelector('button[type="submit"]');
    var originalText = btn.textContent;
    btn.disabled = true; btn.textContent = 'Updating...';
    
    var fd = new FormData(this);
    fetch('<?= base_url ?>admin/?admin_action=save_language', {
        method: 'POST',
        body: fd
    }).then(r => r.json()).then(d => {
        btn.disabled = false; btn.textContent = originalText;
        if (d.status === 'success') {
            _langModal.hide();
            adminToast('Translation updated successfully.', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            adminToast(d.msg || 'Update failed.', 'error');
        }
    });
});
</script>
