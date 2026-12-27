
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success text-white">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<style>
    .role-table th,
    .role-table td {
        vertical-align: middle;
    }

    .role-actions {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 10px;
        flex-wrap: nowrap;
    }

    .role-actions .btn {
        width: 100px;
        margin: 0;
        padding: 9px 8px;
        text-align: center;
        white-space: nowrap;
    }

    .role-table {
        min-width: 580px;
    }
</style>

<div class="row g-4 align-items-start">

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header pb-0">
                <h6>
                    <?= $edit_role ? 'Ubah Role' : 'Tambah Role Baru'; ?>
                </h6>
                <p class="text-sm text-secondary">
                    Kelola nama role pengguna sistem.
                </p>
            </div>

            <div class="card-body">
                <form method="post"
                    action="<?= $edit_role
                        ? site_url('roles/update/' . $edit_role['id'])
                        : site_url('roles/store'); ?>">

                    <div class="mb-3">
                        <label class="form-control-label">
                            Nama Role
                        </label>

                        <input
                            type="text"
                            name="role_name"
                            class="form-control"
                            value="<?= $edit_role
                                ? html_escape($edit_role['role_name'])
                                : ''; ?>"
                            placeholder="Contoh: Supervisor"
                            required>
                    </div>

                    <button type="submit"
                        class="btn bg-gradient-primary w-100 mb-0">
                        Simpan Role
                    </button>

                    <?php if ($edit_role): ?>
                        <a href="<?= site_url('roles'); ?>"
                            class="btn btn-outline-secondary w-100 mt-2 mb-0">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header pb-0">
                <h6>Daftar Role RBAC</h6>
                <p class="text-sm text-secondary">
                    Daftar peran dan pengaturan hak akses pengguna.
                </p>
            </div>

            <div class="card-body px-3 pt-0">
                <div class="table-responsive">
                    <table class="table role-table align-items-center mb-0">

                        <thead>
                            <tr>
                                <th>Nama Role</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($roles as $r): ?>
                                <tr>
                                    <td>
                                        <span class="text-sm font-weight-bold">
                                            <?= html_escape($r['role_name']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="role-actions">

                                            <a href="<?= site_url('roles/access/' . $r['id']); ?>"
                                                class="btn btn-sm bg-gradient-info">
                                                Hak Akses
                                            </a>

                                            <a href="<?= site_url('roles/index/' . $r['id']); ?>"
                                                class="btn btn-sm bg-gradient-warning">
                                                Edit
                                            </a>

                                            <?php if ($r['id'] != 1): ?>
                                                <a href="<?= site_url('roles/delete/' . $r['id']); ?>"
                                                    class="btn btn-sm bg-gradient-danger"
                                                    onclick="return confirm('Yakin ingin menghapus role ini?')">
                                                    Hapus
                                                </a>
                                            <?php endif; ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
