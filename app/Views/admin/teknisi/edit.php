<?= view('admin/layouts/header', ['title' => 'Edit Teknisi']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'teknisi',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Edit Teknisi',
    'pageSubtitle' => 'Perbarui data teknisi.',
    'topbarAction' => '<a href="' . site_url('admin/teknisi') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/teknisi/form', [
    'action'      => site_url('admin/teknisi/update/' . $teknisi['id']),
    'teknisi'     => $teknisi,
    'submitLabel' => 'Update Teknisi',
]) ?>

<?= view('admin/layouts/footer') ?>
