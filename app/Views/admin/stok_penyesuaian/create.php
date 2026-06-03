<?= view('admin/layouts/header', ['title' => 'Tambah Penyesuaian Stok']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'stok-penyesuaian',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Tambah Penyesuaian Stok',
    'pageSubtitle' => 'Input hasil stok fisik untuk mengoreksi stok sistem.',
    'topbarAction' => '<a href="' . site_url('admin/stok-penyesuaian') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/stok_penyesuaian/form', [
    'action'            => site_url('admin/stok-penyesuaian/store'),
    'barang'            => $barang,
    'tanggal'           => $tanggal,
    'noPenyesuaian'     => $noPenyesuaian,
    'generateNumberUrl' => site_url('admin/stok-penyesuaian/generate-number'),
]) ?>

<?= view('admin/layouts/footer') ?>
