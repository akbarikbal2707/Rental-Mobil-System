<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Tambah Admin Baru
        </div>
        <div class="card-body">

<form action="/admin/store" method="post">

    <div class="mb-3">
        <label>Username</label>
        <input type="text" name="username"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password"
               class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan Admin
    </button>

</form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>