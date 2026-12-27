
<div class="card shadow-sm">

    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6>
            Matriks Hak Akses Role:
            <?= html_escape($role['role_name']); ?>
        </h6>

        <a href="<?= site_url('roles'); ?>"
            class="btn btn-sm btn-outline-secondary">
            Kembali
        </a>
    </div>

    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-3">

            <table class="table align-items-center">
                <thead>
                    <tr>
                        <th>Menu / Modul</th>
                        <th>Segmen URL</th>
                        <th class="text-center">Status Akses</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($all_menus as $m): ?>
                        <?php
                            $allowed = has_access($role['id'], $m['id']);
                        ?>

                        <tr>
                            <td>
                                <?= html_escape($m['title']); ?>
                            </td>

                            <td>
                                <?= html_escape($m['url']); ?>
                            </td>

                            <td class="text-center">
                                <a href="<?= site_url(
                                    'roles/toggle/' . $role['id'] . '/' . $m['id']
                                ); ?>"
                                    class="btn btn-sm <?= $allowed
                                        ? 'bg-gradient-success'
                                        : 'btn-outline-secondary'; ?>">

                                    <?= $allowed
                                        ? 'Diizinkan'
                                        : 'Diblokir'; ?>

                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>
