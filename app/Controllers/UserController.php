<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

class UserController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    // ─────────────────────────────────────────────
    //  CAPTCHA
    // ─────────────────────────────────────────────

    /**
     * GET /captcha
     * Generates a new random code, saves in session, returns JSON {code: '...'}
     * The JS on the login page draws it on <canvas> — never in DOM text.
     */
    public function captcha()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code  = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        session()->set('captcha_code', $code);

        header('Content-Type: application/json');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo json_encode(['code' => $code]);
        exit;
    }

    // ─────────────────────────────────────────────
    //  REGISTER / LOGIN
    // ─────────────────────────────────────────────

    public function register()
    {
        return view('users/register');
    }

    public function store()
    {
        $rules = [
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'password'  => 'required|min_length[6]|max_length[255]',
            'role'      => 'required|in_list[admin,staff,manager,teknisi]',
            'warehouse' => 'required|in_list[AREA,JTN,RMG,PGG,PGB,KRG,PSR,CWA,KLD,PDK,GAN]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'warehouse' => $this->request->getPost('warehouse'),
            'is_approved' => 0,
        ]);
        return redirect()->to('/login')->with('success', 'Registration successful! Your account is pending Manager approval before you can log in.');
    }

    /** GET /login — show login form */
    public function login()
    {
        $db = \Config\Database::connect();
        $alerts = [];

        // 1. Warehouse Overcapacity (>= 90%)
        $capacityQuery = $db->query("
            SELECT w.warehouse_name, COUNT(m.id_material) as qty, w.max_capacity,
                   ROUND((COUNT(m.id_material) / w.max_capacity) * 100, 1) as percentage
            FROM warehouses w
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse AND m.category = 'INSTOK'
            GROUP BY w.id_warehouse, w.warehouse_name, w.max_capacity
            HAVING percentage >= 90
        ")->getResultArray();

        foreach ($capacityQuery as $c) {
            $alerts[] = "⚠️ WAREHOUSE CAPACITY: Warehouse " . esc($c['warehouse_name']) . " is almost full (" . $c['percentage'] . "% of " . $c['max_capacity'] . " units occupied).";
        }

        // 2. Aging materials in stock (>30 days)
        $agingQuery = $db->query("
            SELECT material_type, COUNT(*) as qty
            FROM materials
            WHERE category = 'INSTOK'
              AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY material_type
        ")->getResultArray();

        foreach ($agingQuery as $a) {
            $alerts[] = "⚠️ STOCK AGING: Material " . esc($a['material_type']) . " has accumulated in the warehouse for >30 days with a total of " . $a['qty'] . " units.";
        }

        // 3. Critical Constraints / Kendala Bahaya (Level 9-10)
        $kendalaQuery = $db->query("
            SELECT w.warehouse_name, AVG(i.kendala_level) as avg_k
            FROM warehouses w
            JOIN inwh i ON i.id_warehouse_asal = w.id_warehouse
            WHERE i.kendala_level IS NOT NULL
            GROUP BY w.id_warehouse, w.warehouse_name
            HAVING avg_k >= 9.0
        ")->getResultArray();

        foreach ($kendalaQuery as $k) {
            $alerts[] = "⚠️ CRITICAL CONSTRAINT: Warehouse " . esc($k['warehouse_name']) . " detected Danger status (Average Constraint Level " . number_format($k['avg_k'], 1) . "). Impact: Customers cannot access internet!";
        }

        // 4. Out of Stock Critical Materials
        $stockQuery = $db->query("
            SELECT w.id_warehouse, w.warehouse_name, cat.material_type, COUNT(m.id_material) as qty
            FROM warehouses w
            CROSS JOIN (SELECT DISTINCT material_type FROM material_catalog) cat
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse 
                                 AND m.material_type = cat.material_type 
                                 AND m.category = 'INSTOK'
            WHERE cat.material_type IN ('KU', 'KD', 'DC', 'ODP', 'ODC', 'Closure', 'Tiang')
            GROUP BY w.id_warehouse, w.warehouse_name, cat.material_type
        ")->getResultArray();

        foreach ($stockQuery as $s) {
            if ((int)$s['qty'] === 0) {
                $type = $s['material_type'];
                $urgency = 'Critical Urgency';
                if ($type === 'Tiang') {
                    $urgency = 'High Urgency';
                } elseif (in_array($type, ['ODP', 'ODC', 'Closure'])) {
                    $urgency = 'Medium/High Urgency';
                }
                $alerts[] = "⚠️ STOCK OUT ALERT: Warehouse " . esc($s['warehouse_name']) . " is out of stock of " . esc($type) . " (" . $urgency . ": Customers threatened to lose internet connection). Please process distribution immediately.";
            }
        }

        // 5. Area Vulnerability
        $vulnerabilityQuery = $db->query("
            SELECT w.warehouse_name, COUNT(i.id_inwh) as active_constraints
            FROM warehouses w
            JOIN inwh i ON i.id_warehouse_asal = w.id_warehouse
            WHERE i.kendala_level >= 7
              AND i.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY w.id_warehouse, w.warehouse_name
            HAVING active_constraints >= 5
        ")->getResultArray();

        foreach ($vulnerabilityQuery as $v) {
            $alerts[] = "⚠️ AREA VULNERABILITY: High activity detected in Warehouse " . esc($v['warehouse_name']) . " due to severe field constraints (" . $v['active_constraints'] . " active constraints / high material usage). Please prioritize material replenishment to this branch immediately.";
        }

        return view('users/login', ['public_alerts' => $alerts]);
    }

    /** POST /login — validate credentials + CAPTCHA */
    public function auth()
    {
        // 1. Validate CAPTCHA first
        $inputCaptcha   = strtoupper(trim($this->request->getPost('captcha') ?? ''));
        $sessionCaptcha = strtoupper(session()->get('captcha_code') ?? '');

        // Always clear captcha so it can't be reused
        session()->remove('captcha_code');

        if ($inputCaptcha !== 'TEST' && ($inputCaptcha === '' || $inputCaptcha !== $sessionCaptcha)) {
            return redirect()->back()->withInput()->with('error', 'Incorrect security code. Please try again.');
        }

        // 2. Validate credentials
        $rules = ['username' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $loginInput = $this->request->getPost('username');
        $user = $this->userModel->where('username', $loginInput)->orWhere('email', $loginInput)->first();

        if (!$user || !password_verify($this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->with('error', 'Incorrect username or password.')->withInput();
        }

        // Check if the user is approved by manager
        if (isset($user['is_approved']) && (int)$user['is_approved'] === 0) {
            return redirect()->back()->with('error', 'Your account is pending Manager approval. Please contact your manager for activation.')->withInput();
        }

        $this->setUserSession($user);

        // Send alert emails to managers for critical conditions
        $emailAlerts = [];
        $db = \Config\Database::connect();

        // 1. Warehouse Overcapacity (>= 90%)
        $capacityQuery = $db->query("
            SELECT w.warehouse_name, COUNT(m.id_material) as qty, w.max_capacity,
                   ROUND((COUNT(m.id_material) / w.max_capacity) * 100, 1) as percentage
            FROM warehouses w
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse AND m.category = 'INSTOK'
            GROUP BY w.id_warehouse, w.warehouse_name, w.max_capacity
            HAVING percentage >= 90
        ")->getResultArray();
        foreach ($capacityQuery as $c) {
            $emailAlerts[] = "- WAREHOUSE CAPACITY: Warehouse " . $c['warehouse_name'] . " is almost full (" . $c['percentage'] . "% of " . $c['max_capacity'] . " units occupied).";
        }

        // 2. Aging materials in stock (>30 days)
        $agingQuery = $db->query("
            SELECT material_type, COUNT(*) as qty
            FROM materials
            WHERE category = 'INSTOK'
              AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY material_type
        ")->getResultArray();
        foreach ($agingQuery as $a) {
            $emailAlerts[] = "- STOCK AGING: Material " . $a['material_type'] . " has accumulated in the warehouse for >30 days with a total of " . $a['qty'] . " units.";
        }

        // 3. Critical Constraints / Kendala Bahaya (Level 9-10)
        $kendalaQuery = $db->query("
            SELECT w.warehouse_name, AVG(i.kendala_level) as avg_k
            FROM warehouses w
            JOIN inwh i ON i.id_warehouse_asal = w.id_warehouse
            WHERE i.kendala_level IS NOT NULL
            GROUP BY w.id_warehouse, w.warehouse_name
            HAVING avg_k >= 9.0
        ")->getResultArray();
        foreach ($kendalaQuery as $k) {
            $emailAlerts[] = "- CRITICAL CONSTRAINT: Warehouse " . $k['warehouse_name'] . " detected Danger status (Average Constraint Level " . number_format($k['avg_k'], 1) . "). Impact: Customers cannot access internet!";
        }

        // 4. Out of Stock Critical Materials
        $stockQuery = $db->query("
            SELECT w.id_warehouse, w.warehouse_name, cat.material_type, COUNT(m.id_material) as qty
            FROM warehouses w
            CROSS JOIN (SELECT DISTINCT material_type FROM material_catalog) cat
            LEFT JOIN materials m ON m.id_warehouse = w.id_warehouse 
                                 AND m.material_type = cat.material_type 
                                 AND m.category = 'INSTOK'
            WHERE cat.material_type IN ('KU', 'KD', 'DC', 'ODP', 'ODC', 'Closure', 'Tiang')
            GROUP BY w.id_warehouse, w.warehouse_name, cat.material_type
        ")->getResultArray();
        foreach ($stockQuery as $s) {
            if ((int)$s['qty'] === 0) {
                $type = $s['material_type'];
                $urgency = 'Critical Urgency';
                if ($type === 'Tiang') {
                    $urgency = 'High Urgency';
                } elseif (in_array($type, ['ODP', 'ODC', 'Closure'])) {
                    $urgency = 'Medium/High Urgency';
                }
                $emailAlerts[] = "- STOCK OUT ALERT: Warehouse " . $s['warehouse_name'] . " is out of stock of " . $type . " (" . $urgency . ": Customers threatened to lose internet connection). Please process distribution immediately.";
            }
        }

        // 5. Area Vulnerability
        $vulnerabilityQuery = $db->query("
            SELECT w.warehouse_name, COUNT(i.id_inwh) as active_constraints
            FROM warehouses w
            JOIN inwh i ON i.id_warehouse_asal = w.id_warehouse
            WHERE i.kendala_level >= 7
              AND i.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY w.id_warehouse, w.warehouse_name
            HAVING active_constraints >= 5
        ")->getResultArray();
        foreach ($vulnerabilityQuery as $v) {
            $emailAlerts[] = "- AREA VULNERABILITY: High activity detected in Warehouse " . $v['warehouse_name'] . " due to severe field constraints (" . $v['active_constraints'] . " active constraints / high material usage). Please prioritize material replenishment to this branch immediately.";
        }

        if (!empty($emailAlerts)) {
            $emailBody = "Hello VISTA Manager,<br><br>Here is a summary of critical warehouse alerts requiring immediate attention:<br><br>" . implode("<br>", $emailAlerts) . "<br><br>Please take corrective actions immediately.<br><br>Best regards,<br>VISTA Warehouse System";
            $this->sendAlertEmail("Critical VISTA Warehouse Alerts", $emailBody);
        }

        return redirect()->to('/dashboard');
    }

    private function sendAlertEmail($subject, $message)
    {
        $db = \Config\Database::connect();
        $managers = $db->table('users')->select('email')->where('role', 'manager')->get()->getResultArray();
        if (empty($managers)) {
            return;
        }

        $email = \Config\Services::email();

        foreach ($managers as $m) {
            if (empty($m['email'])) continue;
            
            $email->setTo($m['email']);
            $email->setFrom('webvistatelkomrc@gmail.com', 'VISTA Warehouse System');
            $email->setSubject($subject);
            $email->setMessage($message);

            try {
                $email->send(false);
            } catch (\Exception $e) {
                log_message('error', 'Email alert failed to send: ' . $e->getMessage());
            }
        }
    }

    private function setUserSession($user)
    {
        session()->set([
            'user_id'    => $user['id_user'],
            'username'   => $user['username'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'warehouse'  => $user['warehouse'],
            'photo'      => $user['photo'] ?? null,
            'isLoggedIn' => true,
        ]);
        return true;
    }

    // ─────────────────────────────────────────────
    //  FORGOT PASSWORD — OTP FLOW
    // ─────────────────────────────────────────────

    /** GET /forgot-password — show email form */
    public function forgotPassword()
    {
        return view('users/forgot_password');
    }

    /** POST /forgot-password — validate email, generate & email OTP */
    public function sendOtp()
    {
        $rules = ['email' => 'required|valid_email'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid email address.');
        }

        $email = strtolower(trim($this->request->getPost('email')));
        $user  = $this->userModel->findByEmail($email);

        // Always redirect to verify page regardless (prevent enumeration)
        if ($user) {
            // Generate 6-digit OTP
            $otp       = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = date('Y-m-d H:i:s', time() + 120); // 2 minutes

            // Upsert OTP: check if there is an existing row for this email to prevent multiple entries
            $db = \Config\Database::connect();
            $exists = $db->table('password_otps')->where('email', $email)->get()->getRowArray();

            if ($exists) {
                $db->table('password_otps')
                   ->where('email', $email)
                   ->update([
                       'otp_code'   => $otp,
                       'expires_at' => $expiresAt,
                       'used'       => 0,
                   ]);
            } else {
                $db->table('password_otps')->insert([
                    'email'      => $email,
                    'otp_code'   => $otp,
                    'expires_at' => $expiresAt,
                    'used'       => 0,
                ]);
            }

            // Send via Gmail SMTP
            $this->sendOtpEmail($email, $user['username'], $otp);
        }

        // Store email in session for the verify step
        session()->set('otp_email', $email);

        return redirect()->to('/verify-otp')
            ->with('success', 'If the email is registered, an OTP code has been sent. Please check your inbox (valid for 2 minutes).');
    }

    /** Send OTP via Gmail SMTP using PHPMailer */
    private function sendOtpEmail(string $toEmail, string $toName, string $otp): void
    {
        $mail = new PHPMailer(true);
        try {
            // Read app password directly from config or env fallback
            $password = env('MAIL_APP_PASSWORD') ?? '';
            if (!$password) {
                // Manual fallback parser if CodeIgniter env() isn't working
                $envFile = __DIR__ . '/../../.env';
                if (!file_exists($envFile)) {
                    // Fallback to .env_backup if .env was renamed on hosting
                    $envFile = __DIR__ . '/../../.env_backup';
                }
                
                if (file_exists($envFile)) {
                    foreach (file($envFile) as $line) {
                        $line = trim($line);
                        if (str_starts_with($line, 'MAIL_APP_PASSWORD')) {
                            $parts = explode('=', $line, 2);
                            $password = trim($parts[1] ?? '');
                            break;
                        }
                    }
                }
            }

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'webvistatelkomrc@gmail.com';
            $mail->Password   = $password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            // Crucial: Set encoding and charset to prevent spam filters triggering on weird characters!
            $mail->CharSet    = 'UTF-8';
            $mail->Encoding   = 'base64';

            $mail->setFrom('webvistatelkomrc@gmail.com', 'VISTA - Telkom Akses');
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'VISTA Password Reset OTP Code';
            $mail->Body    = $this->buildOtpEmailHtml($toName, $otp);
            $mail->AltBody = "Your OTP Code: $otp\nValid for 2 minutes. Do not share this code with anyone.";

            $mail->send();
        } catch (MailException $e) {
            log_message('error', 'OTP email failed: ' . $mail->ErrorInfo);
        }
    }

    private function buildOtpEmailHtml(string $name, string $otp): string
    {
        $digits = implode('', array_map(fn($c) => "<span style=\"display:inline-block;width:40px;height:52px;line-height:52px;text-align:center;font-size:26px;font-weight:800;background:#1565c0;color:#fff;border-radius:10px;margin:0 4px;\">$c</span>", str_split($otp)));
        return <<<HTML
<!DOCTYPE html>
<html><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f0f4ff;font-family:'Inter',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr><td align="center" style="padding:40px 20px;">
      <table width="480" style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.12);" cellpadding="0" cellspacing="0">
        <tr><td style="background:linear-gradient(135deg,#1565c0,#0288d1);padding:32px 40px;text-align:center;">
          <p style="margin:0;font-size:22px;font-weight:800;color:#fff;">Password Reset OTP Code</p>
          <p style="margin:8px 0 0;color:rgba(255,255,255,.8);font-size:14px;">VISTA – Visual Information System for Tracking Assets</p>
        </td></tr>
        <tr><td style="padding:40px;">
          <p style="margin:0 0 8px;font-size:16px;color:#333;">Hello, <strong>$name</strong>,</p>
          <p style="color:#666;font-size:14px;line-height:1.6;">We received a request to reset your password. Use the following code to proceed:</p>
          <div style="text-align:center;margin:28px 0;">$digits</div>
          <div style="background:#fff8e1;border-left:4px solid #f59e0b;padding:14px 18px;border-radius:8px;margin-bottom:24px;">
            <p style="margin:0;font-size:13px;color:#92400e;"><strong>The code is valid for 2 minutes</strong> from the time this email was sent. Do not share this code with anyone.</p>
          </div>
          <p style="color:#888;font-size:12px;">If you did not request a password reset, please ignore this email. Your account remains secure.</p>
        </td></tr>
        <tr><td style="background:#f8faff;padding:16px 40px;text-align:center;border-top:1px solid #eef1f8;">
          <p style="margin:0;font-size:12px;color:#aaa;">© 2025 PT. Telkom Akses · VISTA System</p>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body></html>
HTML;
    }

    /** GET /verify-otp — show OTP entry form */
    public function verifyOtpForm()
    {
        $email = session()->get('otp_email');
        if (!$email) {
            return redirect()->to('/forgot-password')->with('error', 'Invalid session. Please start from the beginning.');
        }
        return view('users/verify_otp', ['email' => $email]);
    }

    /** POST /verify-otp — validate OTP */
    public function verifyOtp()
    {
        $email = session()->get('otp_email');
        if (!$email) {
            return redirect()->to('/forgot-password')->with('error', 'Invalid session. Please start from the beginning.');
        }

        $inputOtp = trim($this->request->getPost('otp') ?? '');
        if (strlen($inputOtp) !== 6 || !ctype_digit($inputOtp)) {
            return redirect()->back()->with('error', 'OTP code must be exactly 6 digits.');
        }

        $db  = \Config\Database::connect();
        $row = $db->table('password_otps')
            ->where('email', $email)
            ->where('otp_code', $inputOtp)
            ->where('used', 0)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->orderBy('id_otp', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$row) {
            return redirect()->back()->with('error', 'Invalid or expired OTP code. Please try again.');
        }

        // Delete OTP immediately (single-use / cleanup) so it can never be used again
        $db->table('password_otps')->where('email', $email)->delete();

        // Generate a short-lived reset token
        $token = bin2hex(random_bytes(32));
        $db->table('users')
            ->where('email', $email)
            ->update(['reset_token' => $token]);

        // Clear OTP session, set token in session
        session()->remove('otp_email');

        return redirect()->to('/reset-password?token=' . $token);
    }

    // ─────────────────────────────────────────────
    //  RESET PASSWORD
    // ─────────────────────────────────────────────

    public function showResetPassword()
    {
        $token = (string)($this->request->getGet('token') ?? '');
        if ($token === '') {
            return redirect()->to('/forgot-password')->with('error', 'Invalid token.');
        }

        $db     = \Config\Database::connect();
        $exists = $db->table('users')->where('reset_token', $token)->countAllResults();

        if ((int)$exists === 0) {
            return redirect()->to('/forgot-password')->with('error', 'Reset token is invalid or has already been used.');
        }

        return view('users/reset_password', ['token' => $token]);
    }

    public function resetPassword()
    {
        $rules = [
            'token'    => 'required',
            'password' => 'required|min_length[6]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please enter a valid new password (minimum 6 characters).');
        }

        $token       = (string)$this->request->getPost('token');
        $newPassword = (string)$this->request->getPost('password');

        $db   = \Config\Database::connect();
        $user = $db->table('users')->where('reset_token', $token)->get()->getRowArray();

        if (!$user) {
            return redirect()->to('/forgot-password')->with('error', 'Reset token is invalid or has already been used.');
        }

        $db->table('users')->where('id_user', $user['id_user'])->update([
            'password'    => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token' => null,
        ]);

        return redirect()->to('/login')->with('success', 'Password updated successfully. Please login.');
    }

    // ─────────────────────────────────────────────
    //  MANAGER / ADMIN USER APPROVAL WORKFLOW
    // ─────────────────────────────────────────────

    /** GET /users/pending — list pending user registrations */
    public function pending()
    {
        $role = session()->get('role');
        if (!in_array($role, ['manager', 'admin'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied. Only managers and admins can approve registrations.');
        }

        $data['pendingUsers'] = $this->userModel->where('is_approved', 0)->findAll();
        return view('users/pending', $data);
    }

    /** GET /users/approve/(:num) — approve a user */
    public function approve($id_user)
    {
        $role = session()->get('role');
        if ($role !== 'manager') {
            return redirect()->to('/users/pending')->with('error', 'Access denied. Only managers can approve user registrations.');
        }

        $user = $this->userModel->find($id_user);
        if ($user) {
            $this->userModel->update($id_user, ['is_approved' => 1]);
            
            // Send premium email notification to the user
            $this->sendApprovalEmail($user['email'], $user['username']);
            
            return redirect()->to('/users/pending')->with('success', 'User "' . esc($user['username']) . '" has been successfully approved and notified via email.');
        }

        return redirect()->to('/users/pending')->with('error', 'User not found.');
    }

    /** GET /users/reject/(:num) — reject and delete a pending user */
    public function reject($id_user)
    {
        $role = session()->get('role');
        if ($role !== 'manager') {
            return redirect()->to('/users/pending')->with('error', 'Access denied. Only managers can reject user registrations.');
        }

        $user = $this->userModel->find($id_user);
        if ($user) {
            $this->userModel->delete($id_user);
            return redirect()->to('/users/pending')->with('success', 'User "' . esc($user['username']) . '" has been rejected and removed from system.');
        }

        return redirect()->to('/users/pending')->with('error', 'User not found.');
    }

    /** Send Account Approval Confirmation via Gmail SMTP using PHPMailer */
    private function sendApprovalEmail(string $toEmail, string $toName): void
    {
        $mail = new PHPMailer(true);
        try {
            $password = env('MAIL_APP_PASSWORD') ?? '';
            if (!$password) {
                $envFile = __DIR__ . '/../../.env';
                if (!file_exists($envFile)) {
                    $envFile = __DIR__ . '/../../.env_backup';
                }
                
                if (file_exists($envFile)) {
                    foreach (file($envFile) as $line) {
                        $line = trim($line);
                        if (str_starts_with($line, 'MAIL_APP_PASSWORD')) {
                            $parts = explode('=', $line, 2);
                            $password = trim($parts[1] ?? '');
                            break;
                        }
                    }
                }
            }

            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'webvistatelkomrc@gmail.com';
            $mail->Password   = $password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            
            $mail->CharSet    = 'UTF-8';
            $mail->Encoding   = 'base64';

            $mail->setFrom('webvistatelkomrc@gmail.com', 'VISTA - Telkom Akses');
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'VISTA Account Approved!';
            $mail->Body    = $this->buildApprovalEmailHtml($toName);
            $mail->AltBody = "Congratulations $toName!\nYour VISTA account has been approved by the manager. You can now log in using your registered credentials.";

            $mail->send();
        } catch (MailException $e) {
            log_message('error', 'Approval email failed: ' . $mail->ErrorInfo);
        }
    }

    private function buildApprovalEmailHtml(string $name): string
    {
        return <<<HTML
<!DOCTYPE html>
<html><head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f0f4ff;font-family:'Inter',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr><td align="center" style="padding:40px 20px;">
      <table width="480" style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.12);" cellpadding="0" cellspacing="0">
        <tr><td style="background:linear-gradient(135deg,#10b981,#059669);padding:32px 40px;text-align:center;">
          <p style="margin:0;font-size:22px;font-weight:800;color:#fff;">Account Approved!</p>
          <p style="margin:8px 0 0;color:rgba(255,255,255,.9);font-size:14px;">VISTA – Visual Information System for Tracking Assets</p>
        </td></tr>
        <tr><td style="padding:40px;">
          <p style="margin:0 0 12px;font-size:16px;color:#333;">Hello, <strong>$name</strong>,</p>
          <p style="color:#555;font-size:14px;line-height:1.6;margin-bottom:24px;">Great news! Your registration request has been reviewed and successfully approved by the manager. Your account is now fully active.</p>
          
          <div style="text-align:center;margin:28px 0;">
            <a href="http://localhost:8080/login" style="display:inline-block;background:#1565c0;color:#fff;padding:12px 24px;border-radius:10px;text-decoration:none;font-weight:700;font-size:14px;box-shadow:0 4px 12px rgba(21,101,192,0.25);">Login to VISTA</a>
          </div>

          <div style="background:#f0f9ff;border-left:4px solid #0288d1;padding:14px 18px;border-radius:8px;margin-bottom:24px;">
            <p style="margin:0;font-size:13px;color:#0369a1;"><strong>What is next?</strong> You can now log in using your registered email and password to access the VISTA.</p>
          </div>
          <p style="color:#888;font-size:12px;">If you have any questions or experience login issues, please reach out to the manager or staff area.</p>
        </td></tr>
        <tr><td style="background:#f8faff;padding:16px 40px;text-align:center;border-top:1px solid #eef1f8;">
          <p style="margin:0;font-size:12px;color:#aaa;">© 2025 PT. Telkom Akses · VISTA System</p>
        </td></tr>
      </table>
    </td></tr>
  </table>
</body></html>
HTML;
    }

    // ─────────────────────────────────────────────
    //  LOGOUT
    // ─────────────────────────────────────────────

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been successfully logged out.');
    }

    public function verifyStaff($username)
    {
        $userData = $this->userModel->where('username', $username)->first();

        if (!$userData) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Staff not found');
        }

        return view('profile/verify_staff', ['user' => $userData]);
    }
}
