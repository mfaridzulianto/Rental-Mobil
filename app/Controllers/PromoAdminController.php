<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Promo;

class PromoAdminController extends Controller {
    private $promoModel;

    public function __construct() {
        requireRole('admin');
        $this->promoModel = new Promo();
    }

    /**
     * List all promo vouchers
     */
    public function index() {
        $search = $_GET['search'] ?? '';
        $promos = $this->promoModel->getAll($search);

        $this->view('admin/promos/index', [
            'pageTitle' => 'Kelola Promo & Voucher',
            'promos'    => $promos,
            'search'    => $search
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        $this->view('admin/promos/create', [
            'pageTitle' => 'Tambah Promo Baru'
        ]);
    }

    /**
     * Store new promo in DB
     */
    public function store() {
        $code           = trim(strtoupper($_POST['code'] ?? ''));
        $discountType   = $_POST['discount_type'] ?? 'percentage';
        $discountValue  = floatval($_POST['discount_value'] ?? 0);
        $minTransaction = floatval($_POST['min_transaction'] ?? 0);
        $maxDiscount    = floatval($_POST['max_discount'] ?? 0);
        $startDate      = $_POST['start_date'] ?? '';
        $endDate        = $_POST['end_date'] ?? '';
        $isActive       = isset($_POST['is_active']) ? 1 : 0;
        $error          = '';

        if (empty($code) || empty($startDate) || empty($endDate) || $discountValue <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } elseif ($startDate > $endDate) {
            $error = 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        } else {
            // Check code duplicate
            if ($this->promoModel->findByCode($code)) {
                $error = 'Kode promo tersebut sudah ada.';
            } else {
                if ($this->promoModel->create($code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive)) {
                    setFlashMessage('success', 'Kode promo berhasil ditambahkan!');
                    $this->redirect('/admin/promos');
                } else {
                    $error = 'Gagal menyimpan kode promo ke database.';
                }
            }
        }

        $this->view('admin/promos/create', [
            'pageTitle'       => 'Tambah Promo Baru',
            'error'           => $error,
            'code'            => $code,
            'discount_type'   => $discountType,
            'discount_value'  => $discountValue,
            'min_transaction' => $minTransaction,
            'max_discount'    => $maxDiscount,
            'start_date'      => $startDate,
            'end_date'        => $endDate,
            'is_active'       => $isActive
        ]);
    }

    /**
     * Show edit form
     */
    public function edit($params = []) {
        $id = intval($params['id'] ?? 0);
        $promo = $this->promoModel->findById($id);

        if (!$promo) {
            setFlashMessage('error', 'Kode promo tidak ditemukan.');
            $this->redirect('/admin/promos');
        }

        $this->view('admin/promos/edit', [
            'pageTitle' => 'Edit Promo',
            'promo'     => $promo
        ]);
    }

    /**
     * Update promo in DB
     */
    public function update($params = []) {
        $id = intval($params['id'] ?? 0);
        $promo = $this->promoModel->findById($id);

        if (!$promo) {
            setFlashMessage('error', 'Kode promo tidak ditemukan.');
            $this->redirect('/admin/promos');
        }

        $code           = trim(strtoupper($_POST['code'] ?? ''));
        $discountType   = $_POST['discount_type'] ?? 'percentage';
        $discountValue  = floatval($_POST['discount_value'] ?? 0);
        $minTransaction = floatval($_POST['min_transaction'] ?? 0);
        $maxDiscount    = floatval($_POST['max_discount'] ?? 0);
        $startDate      = $_POST['start_date'] ?? '';
        $endDate        = $_POST['end_date'] ?? '';
        $isActive       = isset($_POST['is_active']) ? 1 : 0;
        $error          = '';

        if (empty($code) || empty($startDate) || empty($endDate) || $discountValue <= 0) {
            $error = 'Semua kolom wajib diisi dengan benar.';
        } elseif ($startDate > $endDate) {
            $error = 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        } else {
            // Check code duplicate excluding this ID
            $existing = $this->promoModel->findByCode($code);
            if ($existing && $existing['id'] != $id) {
                $error = 'Kode promo tersebut sudah digunakan oleh promo lain.';
            } else {
                if ($this->promoModel->update($id, $code, $discountType, $discountValue, $minTransaction, $maxDiscount, $startDate, $endDate, $isActive)) {
                    setFlashMessage('success', 'Kode promo berhasil diperbarui!');
                    $this->redirect('/admin/promos');
                } else {
                    $error = 'Gagal memperbarui kode promo.';
                }
            }
        }

        // Keep values in form on error
        $promo['code']            = $code;
        $promo['discount_type']   = $discountType;
        $promo['discount_value']  = $discountValue;
        $promo['min_transaction'] = $minTransaction;
        $promo['max_discount']    = $maxDiscount;
        $promo['start_date']      = $startDate;
        $promo['end_date']        = $endDate;
        $promo['is_active']       = $isActive;

        $this->view('admin/promos/edit', [
            'pageTitle' => 'Edit Promo',
            'promo'     => $promo,
            'error'     => $error
        ]);
    }

    /**
     * Delete promo code
     */
    public function delete($params = []) {
        $id = intval($params['id'] ?? 0);

        if ($this->promoModel->delete($id)) {
            setFlashMessage('success', 'Kode promo berhasil dihapus.');
        } else {
            setFlashMessage('error', 'Gagal menghapus kode promo.');
        }
        $this->redirect('/admin/promos');
    }
}
?>
