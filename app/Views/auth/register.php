<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card shadow border-0">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold">
                    📝 Register Account
                </h4>

                <form action="/register/process" method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary">
                            Register
                        </button>
                    </div>

                </form>

                <div class="text-center mt-3">
                    Sudah punya akun?
                    <a href="/login">Login disini</a>
                </div>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>