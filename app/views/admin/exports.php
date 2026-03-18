<?php
// app/views/admin/exports.php
// Updated view for daily registration data exports with CSV support
?>

<div class="row">
    <div class="col-md-12">
        <div class="admin-card mb-4">
            <div class="admin-card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-800 text-primary-dark">
                    <i class="fas fa-file-export me-2"></i>Daily Registration Reports
                </h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-soft-primary text-primary rounded-pill px-3">JSON</span>
                    <span class="badge bg-soft-success text-success rounded-pill px-3">CSV</span>
                </div>
            </div>
            <div class="admin-card-body p-4">
                <p class="text-muted small mb-4">
                    The system automatically generates daily reports of all successful registrations. 
                    Reports can be downloaded in JSON for full data structure or CSV for spreadsheet compatibility.
                </p>

                <?php if (empty($files)): ?>
                    <div class="text-center py-5 border rounded-4 bg-light">
                        <div class="icon-box-soft bg-secondary text-muted mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-folder-open fa-2x"></i>
                        </div>
                        <h6 class="fw-700 text-muted">No exports found yet.</h6>
                        <p class="small text-muted">New reports will appear here after registrations occur.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 ps-4">Report Date</th>
                                    <th class="border-0 text-center">Entries</th>
                                    <th class="border-0">File Size</th>
                                    <th class="border-0 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($files as $f): ?>
                                    <?php 
                                        $reportDate = date('M d, Y', strtotime(substr($f['name'], 0, 10)));
                                        $isToday = (substr($f['name'], 0, 10) === date('Y-m-d'));
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-box-soft <?= $isToday ? 'bg-primary text-white' : 'bg-light text-primary' ?> me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                    <i class="fas fa-calendar-alt"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-700 text-dark d-block"><?= $reportDate ?></span>
                                                    <?php if($isToday): ?>
                                                        <span class="badge bg-primary text-white" style="font-size: 9px; text-transform: uppercase;">Active Today</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-800 text-primary-dark fs-5"><?= number_format($f['entries']) ?></span>
                                            <span class="text-muted small d-block" style="font-size: 10px;">Registrations</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-muted border"><?= number_format($f['size'] / 1024, 2) ?> KB</span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                                <a href="<?= base_url ?>admin/?page=download_export&file=<?= urlencode($f['name']) ?>&format=json" 
                                                   class="btn btn-sm btn-outline-primary fw-700 border-end-0 px-3" title="Download JSON">
                                                    <i class="fas fa-file-code me-1"></i> JSON
                                                </a>
                                                <a href="<?= base_url ?>admin/?page=download_export&file=<?= urlencode($f['name']) ?>&format=csv" 
                                                   class="btn btn-sm btn-primary fw-700 px-3" title="Download CSV">
                                                    <i class="fas fa-file-csv me-1"></i> CSV
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="alert alert-info border-0 rounded-4 shadow-sm p-4 d-flex align-items-start gap-3">
            <div class="icon-box-soft bg-info text-info" style="min-width: 40px; height: 40px;">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <h6 class="fw-800 mb-1">Export Compatibility Information</h6>
                <p class="small mb-0 opacity-75">
                    <strong>JSON Format</strong>: Recommended for developers and system integrations as it preserves the full data structure including Next of Kin details.<br>
                    <strong>CSV Format</strong>: Recommended for Excel, Google Sheets, or local reporting. It includes all primary registration fields in a flat table format.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
.bg-soft-primary { background-color: rgba(var(--bcps-primary-rgb), 0.1); }
.bg-soft-success { background-color: rgba(25, 135, 84, 0.1); }
.text-primary-dark { color: #1e3a8a; }
.icon-box-soft {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}
.btn-group .btn {
    font-size: 12px;
    padding-top: 6px;
    padding-bottom: 6px;
}
</style>
