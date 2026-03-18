<?php
require_once base_app . 'app/models/AuthModel.php';

class AuthController extends Controller {
    private AuthModel $auth;

    public function __construct() {
        parent::__construct();
        $this->auth = new AuthModel();
    }

    // ---- Admin Login ----

    public function showAdminLogin(): void {
        if (!empty($_SESSION['admin_logged_in'])) {
            $this->redirect('admin/');
        }
        $this->render('auth/admin_login', ['pageTitle' => 'Admin Login']);
    }

    public function adminLogin(): void {
        if (!$this->isPost()) { $this->redirect('admin/?page=login'); }

        $token = $_POST['csrf_token'] ?? '';
        if (!Security::validateToken($token)) {
            $this->json(['status' => 'error', 'msg' => 'Security token mismatch. Refresh and try again.']);
            return;
        }

        $username = Security::cleanPost('username');
        $password = $_POST['password'] ?? '';
        $ip = Security::getIP();

        if (!Security::checkRateLimit('admin_login_' . $ip, 5, 900)) {
            $remaining = 900 - (time() - ($_SESSION['rate_limit']['admin_login_' . $ip]['window_start'] ?? time()));
            $this->json(['status' => 'locked', 'msg' => 'Too many failed attempts. Try again in ' . ceil($remaining / 60) . ' minutes.']);
            return;
        }

        $user = $this->auth->getAdminByUsername($username);

        if (!$user || !Security::verifyPassword($password, $user['password'])) {
            Security::incrementRateLimit('admin_login_' . $ip);
            $remaining = Security::getRemainingAttempts('admin_login_' . $ip);
            $this->json(['status' => 'incorrect', 'msg' => "Invalid credentials. {$remaining} attempts remaining."]);
            return;
        }

        // Success - regenerate session to prevent fixation
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = [
            'id'        => $user['id'],
            'name'      => $user['firstname'] . ' ' . $user['lastname'],
            'username'  => $user['username'],
            'email'     => $user['email'],
            'role'      => $user['role'],
            'avatar'    => $user['avatar'],
        ];
        $this->auth->updateAdminLastLogin($user['id']);
        $this->json(['status' => 'success']);
    }

    public function adminLogout(): void {
        session_unset();
        session_destroy();
        $this->redirect('admin/?page=login');
    }

    // ---- Member Login ----

    public function showLogin(): void {
        if (!empty($_SESSION['member_logged_in'])) {
            $this->redirect('?p=member_dashboard');
        }
        $this->render('auth/login', ['pageTitle' => 'Member Login']);
    }

    public function login(): void {
        if (!$this->isPost()) { $this->json(['status' => 'error', 'msg' => 'Bad request']); }

        $this->validateCsrf();

        $phone    = Security::cleanPost('phone');
        $password = $_POST['password'] ?? '';
        $ip       = Security::getIP();

        if (!Security::checkRateLimit('member_login_' . $ip, 5, 900)) {
            $this->json(['status' => 'locked', 'msg' => 'Too many failed attempts. Please try again later.']);
            return;
        }

        $member = $this->auth->getMemberByPhone($phone);

        if (!$member || !Security::verifyPassword($password, $member['password'])) {
            Security::incrementRateLimit('member_login_' . $ip);
            $this->json(['status' => 'incorrect', 'msg' => 'Invalid phone number or password.']);
            return;
        }

        if ($member['status'] !== 'active') {
            $this->json(['status' => 'error', 'msg' => 'Your account is ' . $member['status'] . '. Please contact us.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['member_logged_in'] = true;
        $_SESSION['member_user'] = [
            'id'              => $member['id'],
            'name'            => $member['firstname'] . ' ' . $member['lastname'],
            'member_no'       => $member['member_no'],
            'phone'           => $member['phone'],
            'savings_balance' => $member['savings_balance'],
            'loan_balance'    => $member['loan_balance'],
            'shares'          => $member['shares'],
        ];
        $this->auth->updateMemberLastLogin($member['id']);
        $this->json(['status' => 'success']);
    }

    public function showRegister(): void {
        $this->render('layouts/public', [
            'pageTitle' => 'Join BCPS Sacco',
            'bodyView'  => 'auth/register'
        ]);
    }

    public function register(): void {
        if (!$this->isPost()) { $this->json(['status' => 'error', 'msg' => 'Bad request']); }
        $this->validateCsrf();

        require_once base_app . 'app/models/MemberModel.php';
        $memberModel = new MemberModel();

        $password = $_POST['password'] ?? '';
        
        // If password is not provided (self-registration), generate a secure random one
        // User is not meant to login yet per latest requirements.
        if (empty($password)) {
            $password = bin2hex(random_bytes(16));
        }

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
            'password'             => $password,
            'payment_proof'        => null,
            'payment_ref'          => Security::cleanPost('payment_ref'),
        ];

        // Handle Payment Proof Upload
        if (!empty($_FILES['payment_proof']['tmp_name'])) {
            $uploadDir = base_app . 'uploads/members/';
            $ext = pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION);
            $filename = time() . '_pay_' . $data['phone'] . '.' . $ext;
            
            if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $uploadDir . $filename)) {
                $data['payment_proof'] = $filename;
            }
        }

        // Basic validation
        if (empty($data['firstname']) || empty($data['phone'])) {
            $this->json(['status' => 'error', 'msg' => 'First name and phone number are required.']);
            return;
        }
        if ($memberModel->getByPhone($data['phone'])) {
            $this->json(['status' => 'error', 'msg' => 'This phone number is already registered.']);
            return;
        }

        $result = $memberModel->save($data);
        if ($result && isset($result['new_id'])) {
            $memberId = (int)$result['new_id'];
            
            // Capture ALL non-sensitive POST attributes for export
            $allAttributes = [];
            foreach ($_POST as $key => $val) {
                if (in_array($key, ['csrf_token', 'password', 'rel_name', 'rel_type', 'rel_is_primary', 'rel_phone', 'rel_id_no', 'rel_address', 'rel_relation'])) {
                    continue; // Skip CSRF, password, and relation raw arrays (handled separately)
                }
                $allAttributes[$key] = Security::clean($val);
            }
            if (!empty($data['payment_proof'])) {
                $allAttributes['payment_proof'] = $data['payment_proof'];
            }

            // Process Relations (NOK & Officials)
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
            if (!empty($relations)) {
                $memberModel->saveRelations($memberId, $relations);
            }

            // Dual Export: Email and JSON file (including all attributes)
            $this->exportRegistrationData($allAttributes, $relations);

            $this->json(['status' => 'success', 'msg' => 'Registration successful! Welcome to BCPS Sacco.']);
        } else {
            $this->json(['status' => 'error', 'msg' => 'Registration failed. Please try again.']);
        }
    }

    public function logout(): void {
        session_unset();
        session_destroy();
        $this->redirect('');
    }

    private function exportRegistrationData(array $data, array $relations = []): void {
        $exportData = $data;
        $exportData['relations'] = $relations;
        $exportData['registration_date'] = date('Y-m-d H:i:s');
        unset($exportData['password']); // Security: Don't export password

        // Add absolute link to payment proof if it exists
        if (!empty($exportData['payment_proof'])) {
            $exportData['payment_proof_url'] = base_url . 'uploads/members/' . $exportData['payment_proof'];
        }

        $jsonData = json_encode($exportData, JSON_PRETTY_PRINT);
        
        // 1. Send Email to IT
        $to = 'it@budducbspewosacco.com';
        $subject = 'New Member Registration: ' . $data['firstname'] . ' ' . $data['lastname'];
        $headers = "From: system@budducbspewosacco.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: application/json; charset=UTF-8\r\n";
        @mail($to, $subject, $jsonData, $headers);

        // 2. Save to daily JSON file
        $dir = base_app . 'uploads/exports/';
        $filename = date('Y-m-d') . '.json';
        $filePath = $dir . $filename;

        $dailyData = [];
        if (file_exists($filePath)) {
            $content = file_get_contents($filePath);
            $dailyData = json_decode($content, true) ?: [];
        }
        $dailyData[] = $exportData;
        file_put_contents($filePath, json_encode($dailyData, JSON_PRETTY_PRINT));
    }
}
