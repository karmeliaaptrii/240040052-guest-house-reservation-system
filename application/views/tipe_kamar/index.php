<div class="row">
    <div class="col-12">

        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>
                    <?= !empty($edit_tipe) ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar'; ?>
                </h6>
            </div>

            <div class="card-body">

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= !empty($edit_tipe)
                    ? site_url('tipe_kamar/update/'.$edit_tipe['id'])
                    : site_url('tipe_kamar/store'); ?>"
                    method="post"
                    enctype="multipart/form-data">

                    <div class="mb-3">
                        <label>Nama Tipe Kamar</label>
                        <input type="text" name="nama_tipe"
                            class="form-control"
                            value="<?= !empty($edit_tipe) ? html_escape($edit_tipe['nama_tipe']) : ''; ?>"
                            placeholder="Contoh: Deluxe Room" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga per Malam (Rp)</label>
                        <input type="number" name="harga"
                            class="form-control"
                            min="0" step="0.01"
                            value="<?= !empty($edit_tipe) ? html_escape($edit_tipe['harga']) : ''; ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Fasilitas</label>
                        <textarea name="fasilitas"
                            class="form-control" rows="3"
                            placeholder="Contoh: AC, WiFi, TV, kamar mandi"><?= !empty($edit_tipe) ? html_escape($edit_tipe['fasilitas']) : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Tipe Kamar</label>
                        <textarea name="deskripsi"
                            class="form-control" rows="4"
                            placeholder="Jelaskan tipe kamar ini..."><?= !empty($edit_tipe) ? html_escape($edit_tipe['deskripsi']) : ''; ?></textarea>
                    </div>

                    <!-- FOTO UTAMA -->
                    <div class="mb-3">
                        <label>Foto Utama Tipe Kamar</label>
                        <input type="file" name="foto"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                        </small>

                        <?php if (!empty($edit_tipe['foto'])): ?>
                            <div class="mt-2">
                                <p class="mb-1">Foto utama saat ini:</p>
                                <img
                                    src="<?= base_url('assets/uploads/kamar/' . html_escape($edit_tipe['foto'])); ?>"
                                    style="width:150px; height:100px; object-fit:cover; border-radius:8px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- FOTO GALERI -->
                    <div class="mb-3">
                        <label>Foto Galeri Tipe Kamar</label>
                        <input type="file" name="foto_galeri[]"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            multiple>

                        <small class="text-muted">
                            Kamu bisa memilih beberapa foto sekaligus.
                            Maksimal 5 MB per foto.
                        </small>

                        <?php if (!empty($foto_galeri)): ?>
                            <div class="mt-3">
                                <p class="mb-2">Foto galeri saat ini:</p>

                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($foto_galeri as $foto): ?>
                                        <img
                                            src="<?= base_url('assets/uploads/kamar/' . html_escape($foto['foto'])); ?>"
                                            style="width:120px; height:90px; object-fit:cover; border-radius:8px;">
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn bg-gradient-primary">
                        <?= !empty($edit_tipe) ? 'Simpan Perubahan' : 'Simpan Tipe Kamar'; ?>
                    </button>

                    <?php if (!empty($edit_tipe)): ?>
                        <a href="<?= site_url('tipe_kamar'); ?>"
                           class="btn btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <!-- DAFTAR TIPE KAMAR -->
        <div class="card">
            <div class="card-header pb-0">
                <h6>Daftar Tipe Kamar</h6>
            </div>

            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Tipe</th>
                                <th>Harga/Malam</th>
                                <th>Fasilitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($tipe_kamar)): ?>
                                <?php $no = 1; ?>

                                <?php foreach ($tipe_kamar as $t): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?php if (!empty($t['foto'])): ?>
                                                <img
                                                    src="<?= base_url('assets/uploads/kamar/' . html_escape($t['foto'])); ?>"
                                                    style="width:70px; height:55px; object-fit:cover; border-radius:8px;">
                                            <?php else: ?>
                                                <span class="text-muted">Belum ada foto</span>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= html_escape($t['nama_tipe']); ?></td>

                                        <td>
                                            Rp <?= number_format($t['harga'], 0, ',', '.'); ?>
                                        </td>

                                        <td><?= html_escape($t['fasilitas']); ?></td>

                                        <td>
                                            <a href="<?= site_url('tipe_kamar/index/'.$t['id']); ?>"
                                               class="btn btn-sm bg-gradient-info">
                                                Edit
                                            </a>

                                            <a href="<?= site_url('tipe_kamar/delete/'.$t['id']); ?>"
                                               class="btn btn-sm bg-gradient-danger"
                                               onclick="return confirm('Yakin ingin menghapus tipe kamar ini?')">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada tipe kamar.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
