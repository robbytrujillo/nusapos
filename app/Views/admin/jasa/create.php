<?= view('admin/layouts/header', ['title' => 'Tambah Jasa']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'jasa',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Tambah Jasa',
    'pageSubtitle' => 'Isi nama jasa dan biaya default.',
    'topbarAction' => '<a href="' . site_url('admin/jasa') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/jasa/form', [
    'action'      => site_url('admin/jasa/store'),
    'submitLabel' => 'Simpan Jasa',
]) ?>

<?= view('admin/layouts/footer') ?>
