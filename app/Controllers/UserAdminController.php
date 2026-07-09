<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class UserAdminController extends Controller {
    private $userModel;

    public function __construct() {
        requireRole('admin');
        $this->userModel = new User();
    }

    /**
     * List all users
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $role = $_GET['role'] ?? '';
        
        $users = $this->userModel->getAll($search, $role);
        $this->view('admin/users/index', [
            'pageTitle' => 'Manage Users',
            'users' => $users,
            'search' => $search,
            'role' => $role
        ]);
    }

    /**
     * Show form to create new user
     */
    public function create() {
        $this->view('admin/users/create', [
            'pageTitle' => 'Create User'
        ]);
    }

    /**
     * Handle store user submission
     */
    public function store() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'customer';
        $error = '';

        if (empty($name) || empty($email) || empty($password)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } else {
            // Check if email already registered
            if ($this->userModel->findByEmail($email)) {
                $error = 'Email address is already registered.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                if ($this->userModel->create($name, $email, $hashedPassword, $role)) {
                    setFlashMessage('success', 'User created successfully!');
                    $this->redirect('/admin/users');
                } else {
                    $error = 'Failed to create user. Please try again.';
                }
            }
        }

        $this->view('admin/users/create', [
            'pageTitle' => 'Create User',
            'error' => $error,
            'name' => $name,
            'email' => $email,
            'role' => $role
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($params) {
        $id = intval($params['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            setFlashMessage('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        $this->view('admin/users/edit', [
            'pageTitle' => 'Edit User',
            'user' => $user
        ]);
    }

    /**
     * Handle update user submission
     */
    public function update($params) {
        $id = intval($params['id'] ?? 0);
        $user = $this->userModel->findById($id);

        if (!$user) {
            setFlashMessage('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'customer';
        $error = '';

        if (empty($name) || empty($email)) {
            $error = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (!empty($password) && strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } else {
            // Check email duplicate excluding this user
            $existing = $this->userModel->findByEmail($email);
            if ($existing && $existing['id'] != $id) {
                $error = 'Email address is already registered.';
            } else {
                $hashedPassword = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;
                if ($this->userModel->update($id, $name, $email, $hashedPassword, $role)) {
                    setFlashMessage('success', 'User updated successfully!');
                    $this->redirect('/admin/users');
                } else {
                    $error = 'Failed to update user. Please try again.';
                }
            }
        }

        // Reload data on error
        $user['name'] = $name;
        $user['email'] = $email;
        $user['role'] = $role;

        $this->view('admin/users/edit', [
            'pageTitle' => 'Edit User',
            'user' => $user,
            'error' => $error
        ]);
    }

    /**
     * Handle delete user request
     */
    public function delete($params) {
        $id = intval($params['id'] ?? 0);

        // Can't delete yourself
        if ($id == getCurrentUserId()) {
            setFlashMessage('error', 'You cannot delete your own account.');
            $this->redirect('/admin/users');
        }

        $user = $this->userModel->findById($id);
        if (!$user) {
            setFlashMessage('error', 'User not found.');
            $this->redirect('/admin/users');
        }

        if ($this->userModel->delete($id)) {
            setFlashMessage('success', 'User deleted successfully!');
        } else {
            setFlashMessage('error', 'Failed to delete user.');
        }

        $this->redirect('/admin/users');
    }
}
?>
