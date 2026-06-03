<?= view('admin/layouts/header', ['title' => 'Tambah Teknisi']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'teknisi',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Tambah Teknisi',
    'pageSubtitle' => 'Isi data teknisi baru.',
    'topbarAction' => '<a href="' . site_url('admin/teknisi') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/teknisi/form', [
    'action'      => site_url('admin/teknisi/store'),
    'kodeTeknisi' => $kodeTeknisi,
    'submitLabel' => 'Simpan Teknisi',
]) ?>

<?= view('admin/layouts/footer') ?>
