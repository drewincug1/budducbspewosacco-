<?php
/**
 * Shares Page - Buddu CBS PEWOSA Sacco
 * Specialized investment product page
 */
?>

<!-- Shares Hero Section -->
<div class="page-header py-5 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 op-20" style="z-index: 0;">
        <img src="<?= base_url ?>assets/img/sacco_shares_hero.png" class="w-100 h-100 object-fit-cover" alt="Investment Background">
    </div>
    <div class="container text-center position-relative" style="z-index: 2;">
        <div class="hero-badge mb-3"><i class="fas fa-chart-line"></i> <?= __('investment') ?? 'Investment' ?></div>
        <h1 class="page-header-title text-white mb-3"><?= __('shares_page_title') ?></h1>
        <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-4">
            <ol class="breadcrumb breadcrumb-bcps mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url ?>"><?= __('home') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= base_url ?>?p=services"><?= __('services') ?></a></li>
                <li class="breadcrumb-item active"><?= __('shares') ?></li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <!-- Main Content from User -->
                <div class="section-badge bg-soft-primary text-primary"><?= __('ownership_growth') ?></div>
                <h2 class="section-title mb-4"><?= __('invest_in_shares') ?></h2>
                <div class="section-divider"></div>
                
                <div class="lead text-dark fw-500 mb-4 lh-lg">
                    <?= __('shares_main_intro') ?>
                </div>
                
                <div class="content-text text-muted mb-5">
                    <p><?= __('shares_details_1') ?></p>
                    <p><?= __('shares_details_2') ?></p>
                </div>

                <div class="benefit-cards row g-3">
                    <div class="col-md-6">
                        <div class="benefit-card border rounded-4 p-3 h-100 shadow-sm">
                            <i class="fas fa-hand-holding-usd text-primary mb-2 fs-4"></i>
                            <h6 class="fw-800 mb-1"><?= __('dividends') ?></h6>
                            <p class="small text-muted mb-0"><?= __('dividends_desc') ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="benefit-card border rounded-4 p-3 h-100 shadow-sm">
                            <i class="fas fa-users text-primary mb-2 fs-4"></i>
                            <h6 class="fw-800 mb-1"><?= __('ownership') ?></h6>
                            <p class="small text-muted mb-0"><?= __('ownership_desc') ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-5">
                    <a href="<?= base_url ?>?p=register" class="btn btn-bcps px-5 py-3 rounded-pill fw-800 shadow-md">
                        <?= __('join_now') ?> <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="position-relative">
                    <div class="shares-image-frame rounded-5 overflow-hidden shadow-2xl">
                        <img src="<?= base_url ?>assets/img/sacco_shares_hero.png" class="img-fluid" alt="SACCO Shares">
                    </div>
                    <!-- Stats overlay -->
                     <div class="position-absolute bottom-0 start-0 p-4 w-100">
                        <div class="bg-white rounded-4 shadow p-4 d-flex justify-content-around text-center">
                            <div>
                                <div class="fw-800 text-primary fs-4">60,000/=</div>
                                <div class="small text-muted uppercase tracking-wider">Price per Share</div>
                            </div>
                            <div class="vr"></div>
                            <div>
                                <div class="fw-800 text-primary fs-4">1 Share</div>
                                <div class="small text-muted uppercase tracking-wider">Min. Holding</div>
                            </div>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Invest Section -->
<section class="section-pad bg-light">
    <div class="container text-center">
        <h2 class="fw-800 mb-5"><?= __('why_invest_shares') ?></h2>
        <div class="row g-4 d-flex justify-content-center">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-up">
                    <div class="icon-box-soft bg-success text-success mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <h5 class="fw-700"><?= __('financial_security') ?></h5>
                    <p class="text-muted small"><?= __('fully_licensed_desc') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-up">
                    <div class="icon-box-soft bg-primary text-primary mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-chart-bar fa-2x"></i>
                    </div>
                    <h5 class="fw-700"><?= __('wealth_creation') ?></h5>
                    <p class="text-muted small"><?= __('competitive_savings_desc') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-up">
                    <div class="icon-box-soft bg-info text-info mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-heart fa-2x"></i>
                    </div>
                    <h5 class="fw-700"><?= __('social_impact') ?></h5>
                    <p class="text-muted small"><?= __('social_impact_desc') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 hover-up">
                    <div class="icon-box-soft bg-warning text-warning mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-gem fa-2x"></i>
                    </div>
                    <h5 class="fw-700"><?= __('no_hidden_fees') ?? 'No Hidden Fees' ?></h5>
                    <p class="text-muted small"><?= __('affordable_loans_desc') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cooperative Principles Section -->
<section class="section-pad">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge bg-soft-primary text-primary"><?= __('values') ?? 'Our Values' ?></div>
            <h2 class="fw-800"><?= __('coop_principles_title') ?></h2>
            <p class="text-muted max-w-600 mx-auto"><?= __('coop_principles_desc') ?></p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- 1. Voluntary Membership -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-primary text-primary flex-shrink-0 me-3">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_1') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_1_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 2. Democratic Control -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-success text-success flex-shrink-0 me-3">
                            <i class="fas fa-vote-yea"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_2') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_2_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 3. Economic Participation -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-info text-info flex-shrink-0 me-3">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_3') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_3_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 4. Autonomy -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-warning text-warning flex-shrink-0 me-3">
                            <i class="fas fa-hand-paper"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_4') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_4_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 5. Ed & Training -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-danger text-danger flex-shrink-0 me-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_5') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_5_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 6. Network -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-secondary text-secondary flex-shrink-0 me-3">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_6') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_6_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 7. Community -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-up">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-box-soft bg-primary text-primary flex-shrink-0 me-3">
                            <i class="fas fa-city"></i>
                        </div>
                        <div>
                            <h6 class="fw-800 mb-1"><?= __('principle_7') ?></h6>
                            <p class="small text-muted mb-0"><?= __('princ_7_desc') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.bg-soft-primary { background-color: rgba(var(--bcps-primary-rgb), 0.1); }
.shadow-2xl { shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); }
.tracking-wider { letter-spacing: 0.05em; }
.object-fit-cover { object-fit: cover; }
.op-20 { opacity: 0.2; }
.max-w-600 { max-width: 600px; }
.bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
.bg-soft-info { background-color: rgba(23, 162, 184, 0.1); }
.bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); }
.bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
.bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); }
</style>
