<?= view('admin/layouts/header', ['title' => 'Tambah Suplier']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'suplier',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Tambah Suplier',
    'pageSubtitle' => 'Isi data suplier baru.',
    'topbarAction' => '<a href="' . site_url('admin/suplier') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/suplier/form', [
    'action'      => site_url('admin/suplier/store'),
    'kodeSuplier' => $kodeSuplier,
    'submitLabel' => 'Simpan Suplier',
]) ?>

<?= view('admin/layouts/footer') ?>
