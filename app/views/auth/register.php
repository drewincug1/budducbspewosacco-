<?php $pageTitle = __('join_now').' - '.Security::e($_settings->info('name')); ?>

<div class="page-header py-5">
  <div class="container text-center">
    <div class="hero-badge mb-3"><i class="fas fa-user-plus"></i> <?= __('join_now') ?></div>
    <h1 class="page-header-title text-white mb-3"><?= __('submit_membership') ?></h1>
    <p class="text-white opacity-75"><?= __('hero_sub') ?></p>
  </div>
</div>

<section class="section-pad">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <!-- Account Charges Information -->
    <div class="row">
      <div class="col-lg-8">
        <div class="card card-registration mb-5">
          <div class="card-header bg-white p-0">
            <ul class="nav nav-tabs nav-fill border-0 registration-tabs" id="regTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 px-4 fw-700" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                  <i class="fas fa-user-circle"></i><?= __('personal_info') ?>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 fw-700" id="address-tab" data-bs-toggle="tab" data-bs-target="#address" type="button" role="tab">
                  <i class="fas fa-map-marked-alt"></i><?= __('location') ?>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 fw-700" id="employment-tab" data-bs-toggle="tab" data-bs-target="#employment" type="button" role="tab">
                  <i class="fas fa-briefcase"></i><?= __('employment') ?>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 fw-700" id="nok-tab" data-bs-toggle="tab" data-bs-target="#nok" type="button" role="tab">
                  <i class="fas fa-users-cog"></i><?= __('next_of_kin') ?>
                </button>
              </li>
            </ul>
          </div>
          <div class="card-body p-4 p-md-5">
            <form id="registrationForm">
              <?= Security::csrfField() ?>
              
              <div class="tab-content" id="regTabsContent">
                
                <!-- Tab 1: Personal -->
                <div class="tab-pane fade show active" id="personal" role="tabpanel">
                  <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-id-card"></i></div>
                    <h5 class="fw-800 mb-0"><?= __('personal_identity') ?></h5>
                  </div>
                  <div class="row g-4">
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('full_name') ?> (First) <span class="text-danger">*</span></label>
                      <input type="text" name="firstname" class="form-control input-premium" required>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('middle_name') ?></label>
                      <input type="text" name="middle_name" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('full_name') ?> (Last) <span class="text-danger">*</span></label>
                      <input type="text" name="lastname" class="form-control input-premium" required>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('gender') ?> <span class="text-danger">*</span></label>
                      <select name="gender" class="form-select input-premium" required>
                        <option value="">--Select--</option>
                        <option value="Male"><?= __('male') ?? 'Male' ?></option>
                        <option value="Female"><?= __('female') ?? 'Female' ?></option>
                        <option value="Other"><?= __('other') ?? 'Other' ?></option>
                      </select>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium">DOB <span class="text-danger">*</span></label>
                      <input type="date" name="dob" class="form-control input-premium" required>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('marital_status') ?></label>
                      <select name="marital_status" class="form-select input-premium">
                        <option value="">--Select--</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                        <option value="Divorced">Divorced</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('phone_numbers') ?> <span class="text-danger">*</span></label>
                      <input type="tel" name="phone" class="form-control input-premium" placeholder="e.g. 0700 123 456" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('email_address') ?></label>
                      <input type="email" name="email" class="form-control input-premium" placeholder="Optional">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('id_type') ?></label>
                      <select name="identification_type" class="form-select input-premium">
                        <option value="National ID">National ID</option>
                        <option value="Passport">Passport</option>
                        <option value="Driving License">Driving License</option>
                      </select>
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('id_no') ?></label>
                      <input type="text" name="identification_no" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('id_expiry') ?></label>
                      <input type="date" name="identification_expiry" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('no_children') ?></label>
                      <input type="number" name="number_of_children" class="form-control input-premium" value="0">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('no_dependents') ?></label>
                      <input type="number" name="number_of_dependents" class="form-control input-premium" value="0">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('is_disabled') ?></label>
                      <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_disabled" id="idDisabledCheck">
                        <label class="form-check-label" for="idDisabledCheck"><?= __('yes') ?? 'Yes' ?></label>
                      </div>
                    </div>
                  </div>
                  <div class="mt-5 d-flex justify-content-end">
                    <button type="button" class="btn btn-bcps-primary rounded-pill px-5 py-3 fw-800 next-tab shadow-sm" data-next="address-tab">
                      <?= __('location') ?> <i class="fas fa-arrow-right ms-2 mt-1"></i>
                    </button>
                  </div>
                </div>

                <!-- Tab 2: Address -->
                <div class="tab-pane fade" id="address" role="tabpanel">
                   <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-map-marker-alt"></i></div>
                    <h5 class="fw-800 mb-0"><?= __('residential_location') ?></h5>
                  </div>
                  <div class="row g-4">
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('address_type') ?? 'Address Type' ?></label>
                      <select name="address_type" class="form-select input-premium">
                        <option value="Residential">Residential</option>
                        <option value="Business">Business</option>
                        <option value="Both">Both</option>
                      </select>
                    </div>
                    <div class="col-md-8">
                      <label class="form-label-premium"><?= __('street_address') ?></label>
                      <input type="text" name="address" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('city') ?? 'City/Area' ?></label>
                      <input type="text" name="city_area" class="form-control input-premium" value="Masaka">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('sub_county') ?? 'Sub County' ?></label>
                      <input type="text" name="sub_county" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('parish') ?? 'Parish' ?></label>
                      <input type="text" name="parish" class="form-control input-premium">
                    </div>
                    <div class="col-md-4">
                      <label class="form-label-premium"><?= __('village') ?? 'Village' ?></label>
                      <input type="text" name="village" class="form-control input-premium">
                    </div>
                    <div class="col-md-8">
                      <label class="form-label-premium"><?= __('landmarks') ?></label>
                      <input type="text" name="location" class="form-control input-premium">
                    </div>
                    <div class="col-12 mt-4 bg-light p-4 rounded-4 border">
                      <h6 class="fw-800 mb-3 text-primary-dark"><?= __('mailing_address') ?></h6>
                      <div class="row g-3">
                        <div class="col-md-6">
                           <textarea name="mailing_address_1" class="form-control input-premium" rows="2" placeholder="Address Line 1"></textarea>
                        </div>
                        <div class="col-md-6">
                           <textarea name="mailing_address_2" class="form-control input-premium" rows="2" placeholder="Address Line 2"></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="mt-5 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 prev-tab border-2 fw-700" data-prev="personal-tab">
                      <i class="fas fa-arrow-left me-2"></i> <?= __('previous') ?? 'Previous' ?>
                    </button>
                    <button type="button" class="btn btn-bcps-primary rounded-pill px-5 py-3 fw-800 next-tab shadow-sm" data-next="employment-tab">
                      <?= __('employment') ?> <i class="fas fa-arrow-right ms-2 mt-1"></i>
                    </button>
                  </div>
                </div>

                <!-- Tab 3: Employment -->
                <div class="tab-pane fade" id="employment" role="tabpanel">
                  <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-briefcase"></i></div>
                    <h5 class="fw-800 mb-0"><?= __('employment_finances') ?></h5>
                  </div>
                  <div class="row g-4">
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('occupation') ?? 'Current Occupation' ?></label>
                      <input type="text" name="occupation" class="form-control input-premium">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('employment_type') ?? 'Employment Type' ?></label>
                      <select name="employment_type" class="form-select input-premium">
                        <option value="Salaried">Salaried</option>
                        <option value="Self Employed">Self Employed</option>
                      </select>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('institution_name') ?></label>
                      <input type="text" name="institution_name" class="form-control input-premium">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('designation') ?? 'Designation' ?></label>
                      <input type="text" name="designation" class="form-control input-premium">
                    </div>
                    <div class="col-md-12">
                      <label class="form-label-premium"><?= __('work_details') ?></label>
                      <textarea name="institution_details" class="form-control input-premium" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('gross_income_ugx') ?></label>
                      <input type="number" name="gross_income" class="form-control input-premium" value="0">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label-premium"><?= __('total_expenses_ugx') ?></label>
                      <input type="number" name="total_expenses" class="form-control input-premium" value="0">
                    </div>
                  </div>
                  <div class="mt-5 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 prev-tab border-2 fw-700" data-prev="address-tab">
                      <i class="fas fa-arrow-left me-2"></i> <?= __('previous') ?? 'Previous' ?>
                    </button>
                    <button type="button" class="btn btn-bcps-primary rounded-pill px-5 py-3 fw-800 next-tab shadow-sm" data-next="nok-tab">
                      <?= __('next_of_kin') ?> <i class="fas fa-arrow-right ms-2 mt-1"></i>
                    </button>
                  </div>
                </div>

                <!-- Tab 4: Next of Kin -->
                <div class="tab-pane fade" id="nok" role="tabpanel">
                  <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="icon-box-soft bg-primary text-primary"><i class="fas fa-users"></i></div>
                    <h5 class="fw-800 mb-0"><?= __('nok_officials') ?></h5>
                  </div>
                  
                  <!-- NOK 1 -->
                  <div class="p-4 bg-light rounded-4 mb-4 border hover-up">
                    <h6 class="fw-800 text-primary mb-3"><?= __('primary_nok') ?></h6>
                    <input type="hidden" name="rel_type[]" value="Next of Kin">
                    <input type="hidden" name="rel_is_primary[]" value="1">
                    <div class="row g-4">
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('full_name') ?></label>
                        <input type="text" name="rel_name[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('relationship') ?></label>
                        <input type="text" name="rel_relation[]" class="form-control input-premium" placeholder="Spouse, Mother, etc.">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('phone_numbers') ?></label>
                        <input type="tel" name="rel_phone[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label-premium"><?= __('id_no') ?> (<?= __('optional') ?? 'Optional' ?>)</label>
                        <input type="text" name="rel_id_no[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label-premium"><?= __('residential_location') ?></label>
                        <input type="text" name="rel_address[]" class="form-control input-premium">
                      </div>
                    </div>
                  </div>

                  <!-- NOK 2 -->
                  <div class="p-4 bg-light rounded-4 mb-4 border hover-up">
                    <h6 class="fw-800 text-primary mb-3"><?= __('alternative_nok') ?></h6>
                    <input type="hidden" name="rel_type[]" value="Next of Kin">
                    <input type="hidden" name="rel_is_primary[]" value="0">
                    <div class="row g-4">
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('full_name') ?></label>
                        <input type="text" name="rel_name[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('relationship') ?></label>
                        <input type="text" name="rel_relation[]" class="form-control input-premium" placeholder="Sibling, Father, etc.">
                      </div>
                      <div class="col-md-4">
                        <label class="form-label-premium"><?= __('phone_numbers') ?></label>
                        <input type="tel" name="rel_phone[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label-premium"><?= __('id_no') ?> (<?= __('optional') ?? 'Optional' ?>)</label>
                        <input type="text" name="rel_id_no[]" class="form-control input-premium">
                      </div>
                      <div class="col-md-6">
                        <label class="form-label-premium"><?= __('residential_location') ?></label>
                        <input type="text" name="rel_address[]" class="form-control input-premium">
                      </div>
                    </div>
                  </div>

                  <div class="p-4 bg-white rounded-4 mb-4 border border-dashed border-primary hover-up">
                    <h6 class="fw-800 text-primary mb-3"><i class="fas fa-receipt me-2"></i><?= __('proof_of_payment') ?></h6>
                    <p class="small text-muted mb-3"><?= __('upload_receipt_desc') ?></p>
                    <div class="row g-3">
                      <div class="col-md-12">
                        <label class="form-label-premium"><?= __('upload_receipt') ?></label>
                        <input type="file" name="payment_proof" class="form-control input-premium" accept="image/*,.pdf">
                      </div>
                      <div class="col-md-12">
                         <label class="form-label-premium"><?= __('transaction_ref') ?></label>
                         <input type="text" name="payment_ref" class="form-control input-premium" placeholder="e.g. PP230317.1200.M12345">
                      </div>
                    </div>
                  </div>

                  <div class="form-check mb-4 bg-primary-soft p-4 rounded-4 border border-primary border-opacity-10 d-flex align-items-center gap-2">
                    <input class="form-check-input ms-0 mt-0" type="checkbox" id="termsCheck" required style="width:24px;height:24px;">
                    <label class="form-check-label small text-dark fw-600 cursor-pointer" for="termsCheck">
                      <?= __('terms_conditions_checkbox') ?>
                    </label>
                  </div>

                  <div class="mt-5 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 prev-tab border-2 fw-700" data-prev="employment-tab">
                      <i class="fas fa-arrow-left me-2"></i> <?= __('previous') ?? 'Previous' ?>
                    </button>
                    <button type="submit" class="btn btn-bcps-primary rounded-pill px-5 py-3 fw-800 submit-btn shadow-md">
                      <?= __('submit_membership') ?> <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                  </div>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- SIDEBAR -->
      <div class="col-lg-4">
        <div class="charge-sidebar">
          <div class="card card-registration mb-4">
            <div class="card-body p-4">
              <h5 class="fw-800 mb-4 border-bottom pb-2"><?= __('account_charges') ?? 'Account Charges' ?></h5>
              <div class="d-flex flex-column gap-3">
                <div class="charge-card">
                  <div class="charge-label"><?= __('shares') ?? 'Shares' ?></div>
                  <div class="charge-value text-dark">UGX 60,000</div>
                </div>
                <div class="charge-card">
                  <div class="charge-label"><?= __('account_opening') ?></div>
                  <div class="charge-value text-dark">UGX 12,500</div>
                </div>
                <div class="charge-card">
                  <div class="charge-label"><?= __('passbook') ?></div>
                  <div class="charge-value text-dark">UGX 5,000</div>
                </div>
                <div class="charge-card">
                  <div class="charge-label"><?= __('membership') ?></div>
                  <div class="charge-value text-dark">UGX 10,000</div>
                </div>
              </div>

              <div class="total-card text-center">
                <div class="total-label"><?= __('total_payable') ?></div>
                <div class="total-amount">UGX 87,500</div>
                <div class="total-note"><?= __('payment_note') ?></div>
              </div>
            </div>
          </div>

          <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4">
            <div class="d-flex gap-2">
              <i class="fas fa-exclamation-triangle mt-1"></i>
              <div>
                <h6 class="fw-800 mb-1"><?= __('approval_required') ?></h6>
                <p class="small mb-0"><?= __('approval_desc') ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

        <div class="text-center mt-5 text-muted">
           <a href="<?= base_url ?>" class="text-primary fw-700"><i class="fas fa-home me-1"></i> Back to Home Page</a>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Tab Navigation
  document.querySelectorAll('.next-tab').forEach(btn => {
    btn.addEventListener('click', function() {
      const nextTabId = this.dataset.next;
      const nextTabTrigger = document.querySelector('#' + nextTabId);
      const tab = new bootstrap.Tab(nextTabTrigger);
      tab.show();
      window.scrollTo({ top: document.querySelector('.card-registration').offsetTop - 100, behavior: 'smooth' });
    });
  });

  document.querySelectorAll('.prev-tab').forEach(btn => {
    btn.addEventListener('click', function() {
      const prevTabId = this.dataset.prev;
      const prevTabTrigger = document.querySelector('#' + prevTabId);
      const tab = new bootstrap.Tab(prevTabTrigger);
      tab.show();
      window.scrollTo({ top: document.querySelector('.card-registration').offsetTop - 100, behavior: 'smooth' });
    });
  });

  // Form Submission
  document.getElementById('registrationForm').addEventListener('submit', function(ev) {
    ev.preventDefault();
    
    if (!document.getElementById('termsCheck').checked) {
      Swal.fire({ icon: 'warning', title: 'Terms Required', text: 'Please agree to the terms and conditions.' });
      return;
    }

    const fd = new FormData(this);
    const btn = this.querySelector('.submit-btn');
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';

    fetch('<?= base_url ?>?action=register', {
      method: 'POST',
      body: fd
    })
    .then(r => r.json())
    .then(d => {
      btn.disabled = false;
      btn.innerHTML = originalText;
      
      if (d.status === 'success') {
        Swal.fire({
          icon: 'success',
          title: 'Registration Successful!',
          text: d.msg || 'Your application has been received and is pending approval.',
          confirmButtonColor: '#1a3a6e'
        }).then(() => {
          location.href = '<?= base_url ?>';
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Submission Failed',
          text: d.msg,
          confirmButtonColor: '#1a3a6e'
        });
      }
    })
    .catch(err => {
      btn.disabled = false;
      btn.innerHTML = originalText;
      console.error(err);
      Swal.fire({ icon: 'error', title: 'Error', text: 'An unexpected error occurred. Please try again.' });
    });
  });
});
</script>
