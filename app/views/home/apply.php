<div class="py-5 bg-gold text-dark text-center">
   <div class="container py-lg-4">
      <h1 class="display-4 fw-800"><?= __('quick_loan_calculator_title') ?></h1>
      <p class="lead"><?= __('calculate_repayments') ?></p>
   </div>
</div>

<div class="container py-5">
   <div class="row g-5">
      <div class="col-lg-6">
         <div class="card border-0 shadow-lg rounded-5 overflow-hidden">
            <div class="p-4 p-md-5">
               <h4 class="fw-800 mb-4"><?= __('calculator') ?></h4>
               <div class="mb-4">
                  <label class="form-label fw-600"><?= __('how_much_need') ?></label>
                  <input type="range" class="form-range" min="100000" max="20000000" step="100000" id="loanRange" value="1000000">
                  <div class="d-flex justify-content-between fw-700 mt-2">
                     <span id="rangeVal">UGX 1,000,000</span>
                  </div>
               </div>
               
               <div class="mb-4">
                  <label class="form-label fw-600"><?= __('repayment_period_months') ?></label>
                  <select class="form-select rounded-pill" id="loanPeriod">
                     <option value="3"><?= __('months_3') ?></option>
                     <option value="6"><?= __('months_6') ?></option>
                     <option value="12" selected><?= __('months_12') ?></option>
                     <option value="18"><?= __('months_18') ?></option>
                     <option value="24"><?= __('months_24') ?></option>
                  </select>
               </div>
               
               <div class="bg-light p-4 rounded-4 text-center">
                  <div class="small text-muted mb-1"><?= __('estimated_monthly_payment') ?></div>
                  <h2 class="fw-800 text-primary mb-0" id="monthlyTotal">UGX 94,500</h2>
                  <div class="small text-muted mt-2"><?= __('monthly_interest_rate_note') ?></div>
               </div>
            </div>
         </div>
      </div>
      
      <div class="col-lg-6">
         <div class="p-4 p-md-5 bg-white shadow-sm rounded-5 h-100">
            <h4 class="fw-800 mb-4"><?= __('loan_application_form') ?></h4>
            <p class="text-muted small mb-4"><?= __('loan_qualification_note') ?></p>
            
            <form id="applyForm">
               <div class="row g-3">
                  <div class="col-md-6">
                     <label class="form-label small fw-700"><?= __('member_number') ?></label>
                     <input type="text" name="member_no" class="form-control" placeholder="BCPS/2023/..." required>
                  </div>
                  <div class="col-md-6">
                     <label class="form-label small fw-700"><?= __('phone_used_for_sacco') ?></label>
                     <input type="text" name="phone" class="form-control" placeholder="07..." required>
                  </div>
                  <div class="col-12">
                     <label class="form-label small fw-700"><?= __('purpose_of_loan') ?></label>
                     <textarea name="purpose" class="form-control" rows="3" placeholder="<?= __('purpose_placeholder') ?>" required></textarea>
                  </div>
                  <div class="col-12 mt-4">
                     <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-800"><?= __('submit_application') ?></button>
                  </div>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>

<script>
const range = document.getElementById('loanRange');
const period = document.getElementById('loanPeriod');
const monTot = document.getElementById('monthlyTotal');
const rangeVal = document.getElementById('rangeVal');

function updateCalc(){
  let amt = parseInt(range.value);
  let months = parseInt(period.value);
  let rate = 0.012; // 1.2% monthly
  
  // Simple amortization: (P + (P * r * t)) / t
  let total = amt + (amt * rate * months);
  let monthly = total / months;
  
  rangeVal.textContent = 'UGX ' + amt.toLocaleString();
  monTot.textContent = 'UGX ' + Math.ceil(monthly).toLocaleString();
}

range.addEventListener('input', updateCalc);
period.addEventListener('change', updateCalc);

document.getElementById('applyForm').addEventListener('submit', function(e){
  e.preventDefault();
  alert('<?= __('application_received') ?>');
  this.reset();
});
</script>
