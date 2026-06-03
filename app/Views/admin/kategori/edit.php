<?= view('admin/layouts/header', [
    'title'     => 'Edit Kategori',
    'extraHead' => view('admin/kategori/icon_picker_style'),
]) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'kategori',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Edit Kategori',
    'pageSubtitle' => 'Perbarui nama kategori dan icon yang digunakan.',
    'topbarAction' => '<a href="' . site_url('admin/kategori') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/kategori/form', [
    'action'      => site_url('admin/kategori/update/' . $kategori['id']),
    'kategori'    => $kategori,
    'submitLabel' => 'Update Kategori',
]) ?>

<?= view('admin/layouts/footer') ?>
