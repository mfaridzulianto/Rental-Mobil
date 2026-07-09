<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\PasswordReset;

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        if (isLoggedIn()) {
            $this->redirectBasedOnRole(getCurrentUserRole());
        }
        $this->view('auth/login', ['pageTitle' => 'Login'], false);
    }

    public function login() {
        if (isLoggedIn()) {
            $this->redirectBasedOnRole(getCurrentUserRole());
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $error = '';

        if (empty($email) || empty($password)) {
            $error = 'Please enter both email and password.';
        } else {
            $user = $this->userModel->findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                setFlashMessage('success', 'Logged in successfully!');
                $this->redirectBasedOnRole($user['role']);
            } else {
                $error = 'Invalid email or password.';
            }
        }

        $this->view('auth/login', [
            'pageTitle' => 'Login',
            'error' => $error,
            'email' => $email
        ], false);
    }

    public function showRegister() {
        if (isLoggedIn()) {
            $this->redirectBasedOnRole(getCurrentUserRole());
        }
        $this->view('auth/register', ['pageTitle' => 'Register'], false);
    }

    public function register() {
        if (isLoggedIn()) {
            $this->redirectBasedOnRole(getCurrentUserRole());
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $error = '';

        if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
            $error = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } else {
            if ($this->userModel->findByEmail($email)) {
                $error = 'Email address is already registered.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->create($name, $email, $hashedPassword)) {
                    setFlashMessage('success', 'Registration successful! Please login.');
                    $this->redirect('/login');
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }

        $this->view('auth/register', [
            'pageTitle' => 'Register',
            'error' => $error,
            'name' => $name,
            'email' => $email
        ], false);
    }

    public function logout() {
        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        $this->redirect('/login');
    }

    /**
     * Show User Profile Page
     */
    public function showProfile() {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->findById($userId);

        $this->view('profile/index', [
            'pageTitle' => 'My Profile',
            'user' => $user
        ]);
    }

    /**
     * Handle Profile Information Update Submission
     */
    public function updateProfile() {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if (empty($name)) {
            setFlashMessage('error', 'Nama lengkap tidak boleh kosong.');
        } else {
            if ($this->userModel->updateProfile($userId, $name, $phone, $address)) {
                $_SESSION['user_name'] = $name;
                setFlashMessage('success', 'Profil Anda berhasil diperbarui.');
            } else {
                setFlashMessage('error', 'Gagal memperbarui profil.');
            }
        }

        $this->redirect('/profile');
    }

    /**
     * Handle Password Update Submission
     */
    public function updatePassword() {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $this->userModel->findById($userId);

        if (!$user) {
            setFlashMessage('error', 'User tidak ditemukan.');
            $this->redirect('/profile');
        }

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            setFlashMessage('error', 'Semua kolom kata sandi harus diisi.');
        } elseif (!password_verify($currentPassword, $user['password'])) {
            setFlashMessage('error', 'Kata sandi saat ini tidak valid.');
        } elseif ($newPassword !== $confirmPassword) {
            setFlashMessage('error', 'Konfirmasi kata sandi baru tidak cocok.');
        } elseif (strlen($newPassword) < 6) {
            setFlashMessage('error', 'Kata sandi baru minimal 6 karakter.');
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            if ($this->userModel->updatePassword($userId, $hashedPassword)) {
                setFlashMessage('success', 'Kata sandi berhasil diperbarui.');
            } else {
                setFlashMessage('error', 'Gagal memperbarui kata sandi.');
            }
        }

        $this->redirect('/profile');
    }

    /**
     * Handle Profile Photo Upload
     */
    public function uploadProfilePhoto() {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $uploadDir = __DIR__ . '/../../assets/uploads/profiles/';

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_photo'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                setFlashMessage('error', 'Format foto tidak valid. Gunakan JPG atau PNG.');
            } elseif ($file['size'] > $maxSize) {
                setFlashMessage('error', 'Ukuran foto maksimal 2MB.');
            } else {
                // Hapus foto lama jika ada
                $user = $this->userModel->findById($userId);
                if (!empty($user['profile_photo']) && file_exists($uploadDir . $user['profile_photo'])) {
                    unlink($uploadDir . $user['profile_photo']);
                }

                $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    if ($this->userModel->updateProfilePhoto($userId, $filename)) {
                        setFlashMessage('success', 'Foto profil berhasil diperbarui.');
                    } else {
                        setFlashMessage('error', 'Gagal menyimpan data foto ke database.');
                    }
                } else {
                    setFlashMessage('error', 'Gagal mengunggah file foto.');
                }
            }
        } else {
            setFlashMessage('error', 'Pilih file foto terlebih dahulu.');
        }

        $this->redirect('/profile');
    }

    /**
     * Handle Document Upload (KTP & SIM A) Submission
     */
    public function uploadDocuments() {
        if (!isLoggedIn()) {
            $this->redirect('/login');
        }

        $userId = $_SESSION['user_id'];
        $uploadDir = __DIR__ . '/../../assets/uploads/documents/';

        // Ensure directory exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        $ktpPath = null;
        $simPath = null;
        $error = '';

        // Handle KTP upload
        if (isset($_FILES['ktp_file']) && $_FILES['ktp_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['ktp_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                $error = 'Format file KTP tidak diizinkan. Gunakan JPG, PNG, atau PDF.';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file KTP tidak boleh melebihi 2MB.';
            } else {
                $filename = 'ktp_' . $userId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $ktpPath = $filename;
                } else {
                    $error = 'Gagal menyimpan file KTP.';
                }
            }
        }

        // Handle SIM upload
        if (empty($error) && isset($_FILES['sim_file']) && $_FILES['sim_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['sim_file'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions)) {
                $error = 'Format file SIM tidak diizinkan. Gunakan JPG, PNG, atau PDF.';
            } elseif ($file['size'] > $maxSize) {
                $error = 'Ukuran file SIM tidak boleh melebihi 2MB.';
            } else {
                $filename = 'sim_' . $userId . '_' . time() . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                    $simPath = $filename;
                } else {
                    $error = 'Gagal menyimpan file SIM.';
                }
            }
        }

        if (!empty($error)) {
            setFlashMessage('error', $error);
        } else {
            if ($ktpPath !== null || $simPath !== null) {
                $user = $this->userModel->findById($userId);
                
                if ($ktpPath !== null && !empty($user['ktp_file']) && file_exists($uploadDir . $user['ktp_file'])) {
                    @unlink($uploadDir . $user['ktp_file']);
                }
                if ($simPath !== null && !empty($user['sim_file']) && file_exists($uploadDir . $user['sim_file'])) {
                    @unlink($uploadDir . $user['sim_file']);
                }

                $this->userModel->updateDocuments($userId, $ktpPath, $simPath);
                setFlashMessage('success', 'Dokumen verifikasi berhasil diunggah.');
            } else {
                setFlashMessage('warning', 'Tidak ada file yang dipilih atau diunggah.');
            }
        }

        $this->redirect('/profile');
    }

    private function redirectBasedOnRole($role) {
        switch ($role) {
            case 'admin':
                $this->redirect('/admin/dashboard');
                break;
            case 'customer':
                $this->redirect('/customer/cars');
                break;
            default:
                $this->redirect('/');
        }
        exit();
    }

    /* ========================================================
       FORGOT PASSWORD
    ======================================================== */

    public function showForgotPassword() {
        if (isLoggedIn()) $this->redirectBasedOnRole(getCurrentUserRole());
        $this->view('auth/forgot_password', ['pageTitle' => 'Lupa Password'], false);
    }

    public function forgotPassword() {
        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/forgot_password', [
                'pageTitle' => 'Lupa Password',
                'error'     => 'Format email tidak valid.',
                'email'     => $email,
            ], false);
            return;
        }

        $user      = $this->userModel->findByEmail($email);
        $resetLink = null;

        if ($user) {
            $token     = bin2hex(random_bytes(32)); // 64-char hex
            $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 jam
            $prModel   = new PasswordReset();
            $prModel->upsert($email, $token, $expiresAt);
            $resetLink = BASE_URL . '/reset-password?token=' . $token;
        }

        $this->view('auth/forgot_password', [
            'pageTitle' => 'Lupa Password',
            'success'   => true,
            'email'     => $email,
            'resetLink' => $resetLink, // Ditampilkan di layar karena XAMPP tidak punya SMTP
        ], false);
    }

    public function showResetPassword() {
        if (isLoggedIn()) $this->redirectBasedOnRole(getCurrentUserRole());

        $token = trim($_GET['token'] ?? '');
        if (!$token) $this->redirect('/forgot-password');

        $prModel = new PasswordReset();
        $reset   = $prModel->findValidToken($token);

        if (!$reset) {
            $this->view('auth/reset_password', ['pageTitle' => 'Reset Password', 'invalid' => true, 'token' => $token], false);
            return;
        }

        $this->view('auth/reset_password', [
            'pageTitle' => 'Reset Password',
            'token'     => $token,
            'email'     => $reset['email'],
        ], false);
    }

    public function resetPassword() {
        $token    = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $prModel = new PasswordReset();
        $reset   = $prModel->findValidToken($token);

        if (!$reset) {
            $this->view('auth/reset_password', ['pageTitle' => 'Reset Password', 'invalid' => true, 'token' => $token], false);
            return;
        }

        $errors = [];
        if (strlen($password) < 6)  $errors[] = 'Password minimal 6 karakter.';
        if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak cocok.';

        if (!empty($errors)) {
            $this->view('auth/reset_password', [
                'pageTitle' => 'Reset Password',
                'token'     => $token,
                'email'     => $reset['email'],
                'errors'    => $errors,
            ], false);
            return;
        }

        $user = $this->userModel->findByEmail($reset['email']);
        if ($user) {
            $this->userModel->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
            $prModel->deleteToken($token);
            setFlashMessage('success', 'Password berhasil diubah! Silakan login dengan password baru.');
        }

        $this->redirect('/login');
    }
}
?>
