<?php
// Admin Member Add/Edit Form
$m = $member ?? null;
$rels = $relations ?? [];

// Helper to get specific relation by index/type if needed, but we'll loop
$primaryNOK = null;
$altNOK = null;
$others = [];

foreach($rels as $r) {
    if($r['relation_type'] === 'Next of Kin' && $r['is_primary_nok'] == 1) $primaryNOK = $r;
    elseif($r['relation_type'] === 'Next of Kin' && !$primaryNOK) $primaryNOK = $r; // Fallback
    elseif($r['relation_type'] === 'Next of Kin') $altNOK = $r;
    else $others[] = $r;
}
?>

<div class="row justify-content-center">
  <div class="col-lg-12">
    
    <!-- Account Charges Info (Admin Reference) -->
    <div class="alert alert-light border shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-file-invoice-dollar"></i></div>
        <div>
          <span class="fw-700 text-dark">Member Charges Reference:</span>
          <span class="ms-3 small text-muted">Shares: <b>60,000</b> | Opening: <b>10,000</b> | Passbook: <b>5,000</b> | Membership: <b>17,500</b></span>
        </div>
      </div>
      <a href="<?= base_url ?>admin/?page=members" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
         <i class="fas fa-arrow-left me-1"></i> Back to List
      </a>
    </div>

    <div class="admin-card">
      <div class="admin-card-header bg-white border-bottom-0 pb-0">
        <ul class="nav nav-tabs admin-tabs border-0" id="memberTabs" role="tablist">
          <li class="nav-item">
            <button class="nav-link active fw-700 py-3" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
              <i class="fas fa-user-circle me-2"></i>Personal
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link fw-700 py-3" id="address-tab" data-bs-toggle="tab" data-bs-target="#address" type="button" role="tab">
              <i class="fas fa-map-marked-alt me-2"></i>Address
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link fw-700 py-3" id="employment-tab" data-bs-toggle="tab" data-bs-target="#employment" type="button" role="tab">
               <i class="fas fa-briefcase me-2"></i>Employment
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link fw-700 py-3" id="nok-tab" data-bs-toggle="tab" data-bs-target="#nok" type="button" role="tab">
               <i class="fas fa-users-cog me-2"></i>NOK & Relations
            </button>
          </li>
        </ul>
      </div>
      
      <form id="memberForm">
        <input type="hidden" name="id" value="<?= ($m && isset($m['id'])) ? $m['id'] : 0 ?>">
        <input type="hidden" name="csrf_token" value="<?= Security::generateToken() ?>">
        
        <div class="admin-card-body p-4 pt-0">
          <div class="tab-content pt-4" id="memberTabsContent">
            
            <!-- Personal Tab -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
              <div class="row g-3">
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Title</label>
                  <select name="title" class="form-select">
                    <option value="Mr" <?= ($m && ($m['title']??'')=='Mr')?'selected':'' ?>>Mr</option>
                    <option value="Mrs" <?= ($m && ($m['title']??'')=='Mrs')?'selected':'' ?>>Mrs</option>
                    <option value="Ms" <?= ($m && ($m['title']??'')=='Ms')?'selected':'' ?>>Ms</option>
                    <option value="Dr" <?= ($m && ($m['title']??'')=='Dr')?'selected':'' ?>>Dr</option>
                    <option value="Rev" <?= ($m && ($m['title']??'')=='Rev')?'selected':'' ?>>Rev</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">First Name</label>
                  <input type="text" name="firstname" class="form-control" value="<?= Security::e($m['firstname'] ?? '') ?>" required>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Middle Name</label>
                  <input type="text" name="middle_name" class="form-control" value="<?= Security::e($m['middle_name'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Last Name</label>
                  <input type="text" name="lastname" class="form-control" value="<?= Security::e($m['lastname'] ?? '') ?>" required>
                </div>

                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Gender</label>
                  <select name="gender" class="form-select">
                    <option value="Male" <?= ($m && ($m['gender']??'')=='Male')?'selected':'' ?>>Male</option>
                    <option value="Female" <?= ($m && ($m['gender']??'')=='Female')?'selected':'' ?>>Female</option>
                    <option value="Other" <?= ($m && ($m['gender']??'')=='Other')?'selected':'' ?>>Other</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Date of Birth</label>
                  <input type="date" name="dob" class="form-control" value="<?= $m['dob'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">Marital Status</label>
                  <select name="marital_status" class="form-select">
                    <option value="Single" <?= ($m && ($m['marital_status']??'')=='Single')?'selected':'' ?>>Single</option>
                    <option value="Married" <?= ($m && ($m['marital_status']??'')=='Married')?'selected':'' ?>>Married</option>
                    <option value="Widowed" <?= ($m && ($m['marital_status']??'')=='Widowed')?'selected':'' ?>>Widowed</option>
                    <option value="Divorced" <?= ($m && ($m['marital_status']??'')=='Divorced')?'selected':'' ?>>Divorced</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label small fw-700 text-muted">National ID / NIN</label>
                  <input type="text" name="national_id" class="form-control" value="<?= Security::e($m['national_id'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Phone Number</label>
                  <input type="text" name="phone" class="form-control" value="<?= Security::e($m['phone'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Email Address</label>
                  <input type="email" name="email" class="form-control" value="<?= ($m && isset($m['email'])) ? Security::e($m['email']) : '' ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Member No.</label>
                  <input type="text" class="form-control bg-light" value="<?= $m['member_no'] ?? 'Auto-generated' ?>" readonly>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Identification Type</label>
                  <select name="identification_type" class="form-select">
                    <option value="National ID" <?= (($m['identification_type']??'')=='National ID')?'selected':'' ?>>National ID</option>
                    <option value="Passport" <?= (($m['identification_type']??'')=='Passport')?'selected':'' ?>>Passport</option>
                    <option value="Driving License" <?= (($m['identification_type']??'')=='Driving License')?'selected':'' ?>>Driving License</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">ID Number</label>
                  <input type="text" name="identification_no" class="form-control" value="<?= Security::e($m['identification_no'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">ID Expiry Date</label>
                  <input type="date" name="identification_expiry" class="form-control" value="<?= $m['identification_expiry'] ?? '' ?>">
                </div>

                <div class="col-md-12 mt-4 bg-light p-3 rounded-4 border">
                  <h6 class="fw-800 text-primary-dark mb-3"><i class="fas fa-receipt me-2"></i>Payment Verification</h6>
                  <div class="row align-items-center">
                    <div class="col-md-6">
                      <label class="form-label small fw-700 text-muted">Transaction Reference</label>
                      <input type="text" name="payment_ref" class="form-control" value="<?= Security::e($m['payment_ref'] ?? '') ?>" placeholder="No reference provided">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label small fw-700 text-muted">Proof of Payment</label>
                      <?php if (!empty($m['payment_proof'])): ?>
                        <div class="mt-2 text-center">
                          <a href="<?= base_url . 'uploads/members/' . $m['payment_proof'] ?>" target="_blank" class="d-block border rounded p-2 bg-white hover-shadow-sm transition-all position-relative" style="max-width: 200px;">
                            <img src="<?= base_url . 'uploads/members/' . $m['payment_proof'] ?>" class="img-fluid rounded" style="max-height: 120px;" alt="Payment Proof">
                            <span class="position-absolute bottom-0 end-0 bg-primary text-white p-1 rounded-start small" style="font-size: 10px;">
                              <i class="fas fa-expand me-1"></i>View
                            </span>
                          </a>
                        </div>
                      <?php else: ?>
                        <div class="mt-2 text-muted italic small"><i class="fas fa-info-circle me-1"></i> No proof uploaded.</div>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Account Status</label>
                  <select name="status" class="form-select">
                    <option value="active" <?= (($m['status']??'')==='active')?'selected':'' ?>>Active</option>
                    <option value="pending" <?= (($m['status']??'')==='pending' || !isset($m['status']))?'selected':'' ?>>Pending Approval</option>
                    <option value="inactive" <?= (($m['status']??'')==='inactive')?'selected':'' ?>>Inactive / Dormant</option>
                  </select>
                </div>
                <?php if(!$m): ?>
                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Assign Password (or leave for default)</label>
                  <input type="password" name="password" class="form-control" placeholder="Default: BCPS@<?= date('Y') ?>">
                </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Address Tab -->
            <div class="tab-pane fade" id="address" role="tabpanel">
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Address Type</label>
                  <select name="address_type" class="form-select">
                    <option value="Residential" <?= ($m['address_type']??'')=='Residential'?'selected':'' ?>>Residential</option>
                    <option value="Business" <?= ($m['address_type']??'')=='Business'?'selected':'' ?>>Business</option>
                    <option value="Both" <?= ($m['address_type']??'')=='Both'?'selected':'' ?>>Both</option>
                  </select>
                </div>
                <div class="col-md-8">
                  <label class="form-label small fw-700 text-muted">Primary Address (Street/Road)</label>
                  <input type="text" name="address" class="form-control" value="<?= Security::e($m['address'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">City/Area</label>
                  <input type="text" name="city_area" class="form-control" value="<?= Security::e($m['city_area'] ?? 'Masaka') ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Sub County</label>
                  <input type="text" name="sub_county" class="form-control" value="<?= Security::e($m['sub_county'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Parish</label>
                  <input type="text" name="parish" class="form-control" value="<?= Security::e($m['parish'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-700 text-muted">Village</label>
                  <input type="text" name="village" class="form-control" value="<?= Security::e($m['village'] ?? '') ?>">
                </div>
                <div class="col-md-8">
                  <label class="form-label small fw-700 text-muted">Specific Location / Landmarks</label>
                  <input type="text" name="location" class="form-control" value="<?= Security::e($m['location'] ?? '') ?>">
                </div>
                <div class="col-12 mt-4 border-top pt-3">
                  <h6 class="fw-700 mb-3 text-primary">Mailing Address (If different)</h6>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <textarea name="mailing_address_1" class="form-control" rows="2" placeholder="Address Line 1"><?= Security::e($m['mailing_address_1'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                      <textarea name="mailing_address_2" class="form-control" rows="2" placeholder="Address Line 2"><?= Security::e($m['mailing_address_2'] ?? '') ?></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Employment Tab -->
            <div class="tab-pane fade" id="employment" role="tabpanel">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Occupation</label>
                  <input type="text" name="occupation" class="form-control" value="<?= Security::e($m['occupation'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Employment Type</label>
                  <select name="employment_type" class="form-select">
                    <option value="Salaried" <?= ($m['employment_type']??'')=='Salaried'?'selected':'' ?>>Salaried</option>
                    <option value="Self Employed" <?= ($m['employment_type']??'')=='Self Employed'?'selected':'' ?>>Self Employed</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Institution/Business Name</label>
                  <input type="text" name="institution_name" class="form-control" value="<?= Security::e($m['institution_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-700 text-muted">Designation</label>
                  <input type="text" name="designation" class="form-control" value="<?= Security::e($m['designation'] ?? '') ?>">
                </div>
                <div class="col-12">
                  <label class="form-label small fw-700 text-muted">Monthly Gross Income (UGX)</label>
                  <input type="number" name="gross_income" class="form-control" value="<?= $m['gross_income'] ?? 0 ?>">
                </div>
              </div>
            </div>

            <!-- Next of Kin Tab -->
            <div class="tab-pane fade" id="nok" role="tabpanel">
              <div id="relationsContainer">
                <!-- NOK 1 -->
                <div class="relation-item border rounded-4 p-3 mb-4 bg-light">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-800 text-primary mb-0">Next of Kin 1 (Primary)</h6>
                  </div>
                  <input type="hidden" name="rel_type[]" value="Next of Kin">
                  <input type="hidden" name="rel_is_primary[]" value="1">
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Full Name</label>
                      <input type="text" name="rel_name[]" class="form-control" value="<?= Security::e($primaryNOK['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Relationship</label>
                      <input type="text" name="rel_relation[]" class="form-control" placeholder="e.g. Spouse" value="<?= Security::e($primaryNOK['relation'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Phone Number</label>
                      <input type="text" name="rel_phone[]" class="form-control" value="<?= Security::e($primaryNOK['phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                       <label class="form-label small fw-700 text-muted">ID Number (Optional)</label>
                       <input type="text" name="rel_id_no[]" class="form-control" value="<?= Security::e($primaryNOK['id_number'] ?? '') ?>">
                    </div>
                  </div>
                </div>

                <!-- NOK 2 -->
                <div class="relation-item border rounded-4 p-3 mb-4 bg-light">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-800 text-primary mb-0">Next of Kin 2 / Alternate Relation</h6>
                  </div>
                  <input type="hidden" name="rel_type[]" value="Next of Kin">
                  <input type="hidden" name="rel_is_primary[]" value="0">
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Full Name</label>
                      <input type="text" name="rel_name[]" class="form-control" value="<?= Security::e($altNOK['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Relationship</label>
                      <input type="text" name="rel_relation[]" class="form-control" value="<?= Security::e($altNOK['relation'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small fw-700 text-muted">Phone Number</label>
                      <input type="text" name="rel_phone[]" class="form-control" value="<?= Security::e($altNOK['phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                       <label class="form-label small fw-700 text-muted">ID Number (Optional)</label>
                       <input type="text" name="rel_id_no[]" class="form-control" value="<?= Security::e($altNOK['id_number'] ?? '') ?>">
                    </div>
                  </div>
                </div>

                <!-- Loop existing others -->
                <?php foreach($others as $o): ?>
                <div class="relation-item border rounded-4 p-3 mb-4">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-800 text-muted mb-0"><?= $o['relation_type'] ?></h6>
                    <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-rel"><i class="fas fa-trash"></i></button>
                  </div>
                  <input type="hidden" name="rel_type[]" value="<?= $o['relation_type'] ?>">
                  <input type="hidden" name="rel_is_primary[]" value="0">
                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label small">Full Name</label>
                      <input type="text" name="rel_name[]" class="form-control" value="<?= Security::e($o['name']) ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small">Relation/Role</label>
                      <input type="text" name="rel_relation[]" class="form-control" value="<?= Security::e($o['relation']) ?>">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label small">Phone</label>
                      <input type="text" name="rel_phone[]" class="form-control" value="<?= Security::e($o['phone']) ?>">
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
              <button type="button" id="addRelationBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-2">
                <i class="fas fa-plus me-1"></i> Add Other Relation / Official
              </button>
            </div>
          </div>
        </div>
        
        <div class="admin-card-footer p-4 d-flex gap-3">
          <button type="submit" class="btn btn-primary rounded-pill px-5 fw-700">Save Member Profile</button>
          <button type="reset" class="btn btn-light rounded-pill px-4">Reset Form</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.getElementById('memberForm').addEventListener('submit', function(ev){
  ev.preventDefault();
  var fd = new FormData(this);
  var btn = this.querySelector('button[type="submit"]');
  btn.disabled = true; btn.textContent = 'Saving...';
  fetch('<?= base_url ?>admin/?admin_action=save_member', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false; btn.textContent = 'Save Member Profile';
      if(d.status === 'success'){
        adminToast(d.msg || 'Member saved successfully!', 'success');
        setTimeout(() => location.href = '<?= base_url ?>admin/?page=members', 1000);
      } else {
        adminToast(d.msg || 'Error saving member.', 'error');
      }
    });
});

document.getElementById('addRelationBtn').addEventListener('click', function(){
  const container = document.getElementById('relationsContainer');
  const div = document.createElement('div');
  div.className = 'relation-item border rounded-4 p-3 mb-4';
  div.innerHTML = `
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="fw-800 text-muted mb-0">Official / Relation</h6>
      <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-rel"><i class="fas fa-trash"></i></button>
    </div>
    <input type="hidden" name="rel_type[]" value="Relation">
    <input type="hidden" name="rel_is_primary[]" value="0">
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label small">Full Name</label>
        <input type="text" name="rel_name[]" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Relation/Role</label>
        <input type="text" name="rel_relation[]" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label small">Phone</label>
        <input type="text" name="rel_phone[]" class="form-control">
      </div>
    </div>
  `;
  container.appendChild(div);
  div.querySelector('.remove-rel').addEventListener('click', () => div.remove());
});

document.querySelectorAll('.remove-rel').forEach(btn => {
  btn.addEventListener('click', function(){ this.closest('.relation-item').remove(); });
});
</script>

<style>
.admin-tabs .nav-link {
  color: #6c757d;
  background: none;
  border: none;
  border-bottom: 3px solid transparent;
  padding: 1rem 1.5rem;
}
.admin-tabs .nav-link.active {
  color: var(--bcps-primary);
  border-bottom: 3px solid var(--bcps-primary);
}
.admin-tabs .nav-link:hover:not(.active) {
  background: rgba(0,0,0,0.02);
}
</style>
