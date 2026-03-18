<?php
require_once base_app . 'app/models/MemberModel.php';
require_once base_app . 'app/models/EventModel.php';
require_once base_app . 'app/models/BlogModel.php';
require_once base_app . 'app/models/LoanModel.php';
require_once base_app . 'app/models/SavingsModel.php';
require_once base_app . 'app/models/AppointmentModel.php';
require_once base_app . 'app/models/SettingsModel.php';
require_once base_app . 'app/models/ProductModel.php';
require_once base_app . 'app/models/LanguageModel.php';

class AdminController extends Controller {
    private MemberModel $members;
    private EventModel $events;
    private BlogModel $blogs;
    private LoanModel $loans;
    private SavingsModel $savings;
    private AppointmentModel $appointments;
    private ProductModel $products;
    private LanguageModel $languages; // Added LanguageModel property

    public function __construct() {
        parent::__construct();
        $this->members      = new MemberModel();
        $this->events       = new EventModel();
        $this->blogs        = new BlogModel();
        $this->loans        = new LoanModel();
        $this->savings      = new SavingsModel();
        $this->appointments = new AppointmentModel();
        $this->products     = new ProductModel();
        $this->languages    = new LanguageModel(); // Initialized LanguageModel
    }

    public function dashboard(): void {
        $this->requireAdmin();
        // Dashboard stats via stored procedure
        $stats = (new Model())->callSPRow('sp_get_dashboard_stats');
        $recentMembers = $this->members->getAll('active', '');
        $recentMembers = array_slice($recentMembers, 0, 5);
        $this->render('layouts/admin', [
            'pageTitle'     => 'Dashboard',
            'bodyView'      => 'admin/dashboard',
            'stats'         => $stats,
            'recentMembers' => $recentMembers,
        ]);
    }

    public function members(): void {
        $this->requireAdmin();
        $search = Security::cleanGet('search');
        $status = Security::cleanGet('status');
        $this->render('layouts/admin', [
            'pageTitle' => 'Members',
            'bodyView'  => 'admin/members',
            'members'   => $this->members->getAll($status, $search),
        ]);
    }

    public function memberForm(): void {
        $this->requireAdmin();
        $id = Security::cleanInt($_GET['id'] ?? 0);
        $member = $id ? $this->members->getById($id) : null;
        $relations = $id ? $this->members->getRelations($id) : [];
        $this->render('layouts/admin', [
            'pageTitle' => $id ? 'Edit Member' : 'Add Member',
            'bodyView'  => 'admin/member_form',
            'member'    => $member,
            'relations' => $relations,
        ]);
    }

    public function saveMember(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $id = Security::cleanInt($_POST['id'] ?? 0);
        $user = $this->adminUser();
        
        $data = [
            'firstname'            => Security::cleanPost('firstname'),
            'middle_name'          => Security::cleanPost('middle_name'),
            'lastname'             => Security::cleanPost('lastname'),
            'email'                => Security::cleanEmail($_POST['email'] ?? ''),
            'phone'                => Security::cleanPost('phone'),
            'national_id'          => Security::cleanPost('national_id'),
            'identification_type'  => Security::cleanPost('identification_type'),
            'identification_no'    => Security::cleanPost('identification_no'),
            'identification_expiry'=> Security::cleanPost('identification_expiry'),
            'issued_by'            => Security::cleanPost('issued_by'),
            'gender'               => Security::cleanPost('gender'),
            'dob'                  => Security::cleanPost('dob'),
            'literacy_level'       => Security::cleanPost('literacy_level'),
            'marital_status'       => Security::cleanPost('marital_status'),
            'household_members'    => Security::cleanInt($_POST['household_members'] ?? 0),
            'number_of_children'   => Security::cleanInt($_POST['number_of_children'] ?? 0),
            'number_of_dependents' => Security::cleanInt($_POST['number_of_dependents'] ?? 0),
            'disability_type'      => Security::cleanPost('disability_type'),
            'is_disabled'          => isset($_POST['is_disabled']) ? 1 : 0,
            'address'              => Security::cleanPost('address'),
            'address_type'         => Security::cleanPost('address_type'),
            'city_area'            => Security::cleanPost('city_area'),
            'sub_county'           => Security::cleanPost('sub_county'),
            'parish'               => Security::cleanPost('parish'),
            'village'              => Security::cleanPost('village'),
            'location'             => Security::cleanPost('location'),
            'mailing_address_1'    => Security::cleanPost('mailing_address_1'),
            'mailing_address_2'    => Security::cleanPost('mailing_address_2'),
            'occupation'           => Security::cleanPost('occupation'),
            'employment_type'      => Security::cleanPost('employment_type'),
            'designation'          => Security::cleanPost('designation'),
            'institution_name'     => Security::cleanPost('institution_name'),
            'institution_details'  => Security::cleanPost('institution_details'),
            'working_since'        => Security::cleanPost('working_since'),
            'work_permit_no'       => Security::cleanPost('work_permit_no'),
            'gross_income'         => Security::cleanFloat($_POST['gross_income'] ?? 0),
            'family_income'        => Security::cleanFloat($_POST['family_income'] ?? 0),
            'other_income'         => Security::cleanFloat($_POST['other_income'] ?? 0),
            'total_income'         => Security::cleanFloat($_POST['total_income'] ?? 0),
            'net_savings'          => Security::cleanFloat($_POST['net_savings'] ?? 0),
            'rent_expenses'        => Security::cleanFloat($_POST['rent_expenses'] ?? 0),
            'other_expenses'       => Security::cleanFloat($_POST['other_expenses'] ?? 0),
            'total_expenses'       => Security::cleanFloat($_POST['total_expenses'] ?? 0),
            'status'               => Security::cleanPost('status'),
            'opened_by'            => (int)$user['id'],
        ];

        if ($id === 0) {
            $data['password'] = $_POST['password'] ?: 'BCPS@' . date('Y');
            $result = $this->members->save($data);
            if ($result && isset($result['new_id'])) {
                $id = (int)$result['new_id'];
            }
        } else {
            $result = true;
            $this->members->update($id, $data);
        }

        if ($result && $id > 0) {
            // Process Relations
            $relations = [];
            if (!empty($_POST['rel_name'])) {
                foreach ($_POST['rel_name'] as $idx => $name) {
                    if (empty($name)) continue;
                    $relations[] = [
                        'relation_type' => $_POST['rel_type'][$idx] ?? 'Relation',
                        'is_primary_nok'=> ($_POST['rel_is_primary'][$idx] ?? 0),
                        'title'         => $_POST['rel_title'][$idx] ?? null,
                        'name'          => Security::clean($name),
                        'address'       => Security::clean($_POST['rel_address'][$idx] ?? ''),
                        'phone'         => Security::clean($_POST['rel_phone'][$idx] ?? ''),
                        'mobile'        => Security::clean($_POST['rel_mobile'][$idx] ?? ''),
                        'email'         => Security::cleanEmail($_POST['rel_email'][$idx] ?? ''),
                        'gender'        => Security::clean($_POST['rel_gender'][$idx] ?? ''),
                        'dob'           => Security::clean($_POST['rel_dob'][$idx] ?? null),
                        'relation'      => Security::clean($_POST['rel_relation'][$idx] ?? ''),
                        'remarks'       => Security::clean($_POST['rel_remarks'][$idx] ?? ''),
                        'id_number'     => Security::clean($_POST['rel_id_no'][$idx] ?? null),
                    ];
                }
            }
            $this->members->saveRelations($id, $relations);
        }

        $this->json(['status' => $result ? 'success' : 'error',
                     'msg'    => $result ? 'Member saved successfully.' : 'Save failed.']);
    }

    public function deleteMember(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $this->members->delete(Security::cleanInt($_POST['id'] ?? 0));
        $this->json(['status' => 'success']);
    }

    public function loans(): void {
        $this->requireAdmin();
        $status = Security::cleanGet('status');
        $this->render('layouts/admin', [
            'pageTitle' => 'Loan Applications',
            'bodyView'  => 'admin/loans',
            'loans'     => $this->loans->getAll($status),
        ]);
    }

    public function approveLoan(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $this->loans->approve(Security::cleanInt($_POST['id'] ?? 0), (int)$user['id']);
        $this->json(['status' => 'success', 'msg' => 'Loan approved successfully.']);
    }

    public function rejectLoan(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $this->loans->reject(
            Security::cleanInt($_POST['id'] ?? 0),
            (int)$user['id'],
            Security::cleanPost('reason')
        );
        $this->json(['status' => 'success', 'msg' => 'Loan rejected.']);
    }

    public function savings(): void {
        $this->requireAdmin();
        $memberId = Security::cleanInt($_GET['member_id'] ?? 0);
        $member = $memberId ? $this->members->getById($memberId) : null;
        $this->render('layouts/admin', [
            'pageTitle' => 'Savings Transactions',
            'bodyView'  => 'admin/savings',
            'member'    => $member,
            'transactions' => $memberId ? $this->savings->getMemberSavings($memberId) : [],
        ]);
    }

    public function recordDeposit(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $result = $this->savings->deposit(
            Security::cleanInt($_POST['member_id'] ?? 0),
            Security::cleanFloat($_POST['amount'] ?? 0),
            Security::cleanPost('description'),
            (int)$user['id']
        );
        $this->json(['status' => ($result && $result['transaction_id'] > 0) ? 'success' : 'error',
                     'data'   => $result]);
    }

    public function recordWithdrawal(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $result = $this->savings->withdraw(
            Security::cleanInt($_POST['member_id'] ?? 0),
            Security::cleanFloat($_POST['amount'] ?? 0),
            Security::cleanPost('description'),
            (int)$user['id']
        );
        $this->json(['status' => ($result && $result['transaction_id'] > 0) ? 'success' : 'error',
                     'msg'    => $result['reference'] ?? '',
                     'data'   => $result]);
    }

    public function recordRepayment(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $user = $this->adminUser();
        $result = $this->loans->recordRepayment(
            Security::cleanInt($_POST['loan_id'] ?? 0),
            Security::cleanInt($_POST['member_id'] ?? 0),
            Security::cleanFloat($_POST['amount'] ?? 0),
            (int)$user['id']
        );
        $this->json(['status' => $result ? 'success' : 'error', 'data' => $result]);
    }

    public function events(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle' => 'Events',
            'bodyView'  => 'admin/events',
            'events'    => $this->events->getAll(),
        ]);
    }

    public function saveEvent(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $id   = Security::cleanInt($_POST['id'] ?? 0);
        $img  = '';
        if (!empty($_FILES['img']['tmp_name'])) {
            $img = $this->uploadImage($_FILES['img'], 'uploads/events/');
        }
        $data = [
            'title'       => Security::cleanPost('title'),
            'description' => Security::cleanPost('description'),
            'event_date'  => Security::cleanPost('event_date'),
            'event_time'  => Security::cleanPost('event_time'),
            'location'    => Security::cleanPost('location'),
            'is_featured' => Security::cleanInt($_POST['is_featured'] ?? 0),
            'status'      => Security::cleanInt($_POST['status'] ?? 1),
        ];
        $result = $this->events->save($id, $data, $img);
        $this->json(['status' => $result ? 'success' : 'error']);
    }

    public function deleteEvent(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $row = $this->events->delete(Security::cleanInt($_POST['id'] ?? 0));
        if (!empty($row['img_path']) && is_file(base_app . $row['img_path'])) {
            unlink(base_app . $row['img_path']);
        }
        $this->json(['status' => 'success']);
    }

    public function blogs(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle' => 'Blog / News',
            'bodyView'  => 'admin/blogs',
            'blogs'     => $this->blogs->getAll(),
        ]);
    }

    public function saveBlog(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $id     = Security::cleanInt($_POST['id'] ?? 0);
        $banner = '';
        if (!empty($_FILES['banner']['tmp_name'])) {
            $banner = $this->uploadImage($_FILES['banner'], 'uploads/banners/');
        }
        $user = $this->adminUser();
        $data = [
            'title'            => Security::cleanPost('title'),
            'content'          => $_POST['content'] ?? '',
            'excerpt'          => Security::cleanPost('excerpt'),
            'category'         => Security::cleanPost('category'),
            'meta_description' => Security::cleanPost('meta_description'),
            'keywords'         => Security::cleanPost('keywords'),
            'is_featured'      => Security::cleanInt($_POST['is_featured'] ?? 0),
            'status'           => Security::cleanInt($_POST['status'] ?? 1),
            'author_id'        => (int)$user['id'],
        ];
        $result = $this->blogs->save($id, $data, $banner);
        $this->json(['status' => $result ? 'success' : 'error']);
    }

    public function deleteBlog(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $row = $this->blogs->delete(Security::cleanInt($_POST['id'] ?? 0));
        if (!empty($row['banner_path']) && is_file(base_app . $row['banner_path'])) {
            unlink(base_app . $row['banner_path']);
        }
        $this->json(['status' => 'success']);
    }

    public function appointments(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle'    => 'Appointments & Contacts',
            'bodyView'     => 'admin/appointments',
            'appointments' => $this->appointments->getAll(),
        ]);
    }

    public function updateAppointment(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $this->appointments->updateStatus(
            Security::cleanInt($_POST['id'] ?? 0),
            Security::cleanPost('status'),
            Security::cleanPost('notes')
        );
        $this->json(['status' => 'success']);
    }

    public function settings(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle' => 'System Settings',
            'bodyView'  => 'admin/settings',
            'settings'  => $this->_settings->all(),
        ]);
    }

    public function saveSettings(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $m = new Model();
        $m->callSPExec('sp_update_system_settings', [
            Security::cleanPost('name'), Security::cleanPost('short_name'),
            Security::cleanPost('title'), Security::cleanEmail($_POST['email'] ?? ''),
            Security::cleanPost('phone'), Security::cleanPost('address'),
            Security::cleanPost('tagline'), Security::cleanPost('facebook'),
            Security::cleanPost('twitter'), Security::cleanPost('instagram'),
            Security::cleanPost('whatsapp'),
            Security::cleanFloat($_POST['registration_fee'] ?? 50000),
            Security::cleanFloat($_POST['share_value'] ?? 10000),
            Security::cleanFloat($_POST['interest_rate'] ?? 12),
            Security::cleanInt($_POST['max_loan_multiplier'] ?? 3),
            Security::cleanPost('opening_time') ?: '08:00:00',
            Security::cleanPost('closing_time') ?: '17:00:00',
        ]);
        $this->json(['status' => 'success', 'msg' => 'Settings updated successfully.']);
    }

    public function products(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle' => 'Sacco Products',
            'bodyView'  => 'admin/products',
            'products'  => $this->products->getAll(),
        ]);
    }

    public function saveProduct(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $id = Security::cleanInt($_POST['id'] ?? 0);
        $data = [
            'name'        => Security::cleanPost('name'),
            'description' => Security::cleanPost('description'),
            'category'    => Security::cleanPost('category'),
            'icon'        => Security::cleanPost('icon'),
            'link'        => Security::cleanPost('link'),
            'status'      => Security::cleanInt($_POST['status'] ?? 1),
        ];
        $result = $this->products->save($id, $data);
        $this->json(['status' => $result ? 'success' : 'error']);
    }

    public function deleteProduct(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $this->products->delete(Security::cleanInt($_POST['id'] ?? 0));
        $this->json(['status' => 'success']);
    }

    public function admins(): void {
        $this->requireAdmin();
        $adminModel = new Model();
        $admins = $adminModel->callSP('sp_get_all_admins');
        $this->render('layouts/admin', [
            'pageTitle' => 'Admin Users',
            'bodyView'  => 'admin/admins',
            'admins'    => $admins,
        ]);
    }

    public function saveAdmin(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $id       = Security::cleanInt($_POST['id'] ?? 0);
        $password = '';
        if (!empty($_POST['password'])) {
            $password = Security::hashPassword($_POST['password']);
        }
        $m = new Model();
        $m->callSPExec('sp_save_admin', [
            $id, Security::cleanPost('firstname'), Security::cleanPost('lastname'),
            Security::cleanPost('username'), Security::cleanEmail($_POST['email'] ?? ''),
            $password, Security::cleanPost('phone'),
            Security::cleanPost('role'), Security::cleanInt($_POST['status'] ?? 1),
        ]);
        $this->json(['status' => 'success']);
    }

    public function deleteAdmin(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $m = new Model();
        $m->callSPExec('sp_delete_admin', [Security::cleanInt($_POST['id'] ?? 0)]);
        $this->json(['status' => 'success']);
    }

    public function profile(): void {
        $this->requireAdmin();
        $user = $this->adminUser();
        $m = new Model();
        $admin = $m->callSPRow('sp_get_admin_by_id', [(int)$user['id']]);
        $this->render('layouts/admin', [
            'pageTitle' => 'My Profile',
            'bodyView'  => 'admin/profile',
            'admin'     => $admin,
        ]);
    }

    // ---- File Upload Helper ----
    private function uploadImage(array $file, string $dir): string {
        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $mime    = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed)) return '';
        if (!is_dir(base_app . $dir)) mkdir(base_app . $dir, 0755, true);
        $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $name = $dir . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], base_app . $name)) return $name;
        return '';
    }

    public function notices(): void {
        $this->requireAdmin();
        $m = new Model();
        $notices = $m->callSP('sp_get_notices');
        $this->render('layouts/admin', [
            'pageTitle' => 'Notices & Announcements',
            'bodyView'  => 'admin/notices',
            'notices'   => $notices,
        ]);
    }

    public function saveNotice(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $m = new Model();
        $m->callSPExec('sp_save_notice', [
            Security::cleanInt($_POST['id'] ?? 0),
            Security::cleanPost('title'),
            Security::cleanPost('content'),
            Security::cleanPost('type'),
            Security::cleanInt($_POST['is_active'] ?? 1),
            Security::cleanPost('date_expires') ?: null,
        ]);
        $this->json(['status' => 'success']);
    }

    public function deleteNotice(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        $m = new Model();
        $m->callSPExec('sp_delete_notice', [Security::cleanInt($_POST['id'] ?? 0)]);
        $this->json(['status' => 'success']);
    }

    public function language(): void {
        $this->requireAdmin();
        $this->render('layouts/admin', [
            'pageTitle' => 'Language Editor',
            'bodyView'  => 'admin/language',
            'translations' => $this->languages->getAll(),
        ]);
    }

    public function saveLanguage(): void {
        $this->requireAdmin();
        $this->validateCsrf();
        
        $key = Security::cleanPost('key');
        $enVal = Security::cleanPost('en');
        $lgVal = Security::cleanPost('lg');
        
        if (empty($key)) {
            $this->json(['status' => 'error', 'msg' => 'Key is required']);
        }
        
        $en = $this->languages->getTranslations('en');
        $lg = $this->languages->getTranslations('lg');
        
        $en[$key] = $enVal;
        $lg[$key] = $lgVal;
        
        $resEn = $this->languages->saveTranslations('en', $en);
        $resLg = $this->languages->saveTranslations('lg', $lg);
        
        if ($resEn && $resLg) {
            $this->json(['status' => 'success']);
        } else {
            $this->json(['status' => 'error', 'msg' => 'Failed to save files']);
        }
    }

    public function exports(): void {
        $this->requireAdmin();
        $dir = base_app . 'uploads/exports/';
        $files = [];
        if (is_dir($dir)) {
            $scan = scandir($dir, SCANDIR_SORT_DESCENDING);
            foreach ($scan as $file) {
                if (str_ends_with($file, '.json')) {
                    $path = $dir . $file;
                    $content = @file_get_contents($path);
                    $data = json_decode($content, true) ?: [];
                    $count = is_array($data) ? count($data) : 0;

                    $files[] = [
                        'name'    => $file,
                        'size'    => filesize($path),
                        'date'    => date('Y-m-d H:i:s', filemtime($path)),
                        'entries' => $count
                    ];
                }
            }
        }
        $this->render('layouts/admin', [
            'pageTitle' => 'System Exports',
            'bodyView'  => 'admin/exports',
            'files'     => $files,
        ]);
    }

    public function downloadExport(): void {
        $this->requireAdmin();
        $file   = Security::cleanGet('file');
        $format = Security::cleanGet('format', 'json');
        $path   = base_app . 'uploads/exports/' . $file;

        if (!empty($file) && file_exists($path) && str_ends_with($file, '.json')) {
            $content = file_get_contents($path);
            $data = json_decode($content, true) ?: [];

            if ($format === 'csv') {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="' . str_replace('.json', '.csv', $file) . '"');
                $output = fopen('php://output', 'w');
                
                if (!empty($data)) {
                    // Extract ALL unique headers from all entries
                    $headers = [];
                    foreach ($data as $row) {
                        $keys = array_keys(array_filter($row, fn($v) => !is_array($v)));
                        $headers = array_unique(array_merge($headers, $keys));
                    }
                    fputcsv($output, $headers);

                    foreach ($data as $row) {
                        $flatRow = [];
                        foreach ($headers as $h) {
                            $flatRow[] = $row[$h] ?? '';
                        }
                        fputcsv($output, $flatRow);
                    }
                }
                fclose($output);
                exit;
            } else {
                header('Content-Type: application/json');
                header('Content-Disposition: attachment; filename="' . $file . '"');
                header('Content-Length: ' . filesize($path));
                echo $content;
                exit;
            }
        }
        $this->redirect('admin/?page=exports');
    }
}
