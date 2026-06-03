<?= view('admin/layouts/header', ['title' => 'Edit Jasa']) ?>
<?= view('admin/layouts/sidebar', [
    'activeMenu' => 'jasa',
    'userName'   => $userName,
    'userEmail'  => $userEmail,
]) ?>
<?= view('admin/layouts/topbar', [
    'pageTitle'    => 'Edit Jasa',
    'pageSubtitle' => 'Perbarui nama jasa dan biaya default.',
    'topbarAction' => '<a href="' . site_url('admin/jasa') . '" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i>Kembali</a>',
]) ?>

<?= view('admin/jasa/form', [
    'action'      => site_url('admin/jasa/update/' . $jasa['id']),
    'jasa'        => $jasa,
    'submitLabel' => 'Update Jasa',
]) ?>

<?= view('admin/layouts/footer') ?>
