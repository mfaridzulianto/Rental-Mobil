<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\BankAccount;

class BankAccountAdminController extends Controller {
    private $model;

    public function __construct() {
        requireRole('admin');
        $this->model = new BankAccount();
    }

    /**
     * List all bank accounts
     */
    public function index() {
        $accounts = $this->model->getAll();
        $this->view('admin/bank_accounts/index', [
            'pageTitle' => 'Rekening Bank',
            'accounts'  => $accounts,
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        $this->view('admin/bank_accounts/form', [
            'pageTitle' => 'Tambah Rekening Bank',
            'account'   => null,
        ]);
    }

    /**
     * Store new bank account
     */
    public function store() {
        $bankName      = trim($_POST['bank_name'] ?? '');
        $accountNumber = trim($_POST['account_number'] ?? '');
        $accountHolder = trim($_POST['account_holder'] ?? '');
        $isActive      = isset($_POST['is_active']) ? 1 : 0;

        if (!$bankName || !$accountNumber || !$accountHolder) {
            setFlashMessage('error', 'Semua kolom wajib diisi.');
            $this->redirect('/admin/bank-accounts/create');
        }

        if ($this->model->create($bankName, $accountNumber, $accountHolder, $isActive)) {
            setFlashMessage('success', 'Rekening bank berhasil ditambahkan!');
        } else {
            setFlashMessage('error', 'Gagal menambahkan rekening bank.');
        }
        $this->redirect('/admin/bank-accounts');
    }

    /**
     * Show edit form
     */
    public function edit($params = []) {
        $id = intval($params['id'] ?? 0);
        $account = $this->model->findById($id);

        if (!$account) {
            setFlashMessage('error', 'Rekening bank tidak ditemukan.');
            $this->redirect('/admin/bank-accounts');
        }

        $this->view('admin/bank_accounts/form', [
            'pageTitle' => 'Edit Rekening Bank',
            'account'   => $account,
        ]);
    }

    /**
     * Update existing bank account
     */
    public function update($params = []) {
        $id            = intval($params['id'] ?? 0);
        $bankName      = trim($_POST['bank_name'] ?? '');
        $accountNumber = trim($_POST['account_number'] ?? '');
        $accountHolder = trim($_POST['account_holder'] ?? '');
        $isActive      = isset($_POST['is_active']) ? 1 : 0;

        if (!$bankName || !$accountNumber || !$accountHolder) {
            setFlashMessage('error', 'Semua kolom wajib diisi.');
            $this->redirect("/admin/bank-accounts/edit/$id");
        }

        if ($this->model->update($id, $bankName, $accountNumber, $accountHolder, $isActive)) {
            setFlashMessage('success', 'Rekening bank berhasil diperbarui!');
        } else {
            setFlashMessage('error', 'Gagal memperbarui rekening bank.');
        }
        $this->redirect('/admin/bank-accounts');
    }

    /**
     * Delete a bank account
     */
    public function delete($params = []) {
        $id = intval($params['id'] ?? 0);

        if ($this->model->delete($id)) {
            setFlashMessage('success', 'Rekening bank berhasil dihapus.');
        } else {
            setFlashMessage('error', 'Gagal menghapus rekening bank.');
        }
        $this->redirect('/admin/bank-accounts');
    }

    /**
     * Toggle active/inactive status via POST
     */
    public function toggle($params = []) {
        $id       = intval($params['id'] ?? 0);
        $isActive = intval($_POST['is_active'] ?? 0);

        if ($this->model->toggleActive($id, $isActive)) {
            $label = $isActive ? 'diaktifkan' : 'dinonaktifkan';
            setFlashMessage('success', "Rekening bank berhasil $label.");
        } else {
            setFlashMessage('error', 'Gagal mengubah status rekening bank.');
        }
        $this->redirect('/admin/bank-accounts');
    }
}
?>
