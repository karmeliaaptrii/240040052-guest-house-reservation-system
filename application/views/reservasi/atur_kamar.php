<div class="container-fluid py-4">

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">

                <div class="card-header pb-0">
                    <h6>Atur Nomor Kamar</h6>
                    <p class="text-sm mb-0">
                        Pilih nomor unit kamar untuk reservasi ini.
                    </p>
                </div>

                <div class="card-body">

                    <div class="mb-4">
                        <p>
                            <strong>Nama Tamu:</strong>
                            <?= html_escape($reservasi['nama_tamu']); ?>
                        </p>

                        <p>
                            <strong>Tipe Kamar:</strong>
                            <?= html_escape($reservasi['nama_tipe']); ?>
                        </p>

                        <p>
                            <strong>Jumlah Kamar Dipesan:</strong>
                            <?= (int) $reservasi['jumlah_kamar']; ?> unit
                        </p>

                        <p>
                            <strong>Check-in:</strong>
                            <?= html_escape($reservasi['tanggal_checkin']); ?>
                        </p>

                        <p>
                            <strong>Check-out:</strong>
                            <?= html_escape($reservasi['tanggal_checkout']); ?>
                        </p>
                    </div>

                    <hr>

                    <?= form_open('reservasi/simpan_kamar/' . $reservasi['id']); ?>

                    <h6>Pilih Nomor Kamar</h6>

                    <p class="text-sm text-muted">
                        Pilih tepat <?= (int) $reservasi['jumlah_kamar']; ?>
                        nomor kamar sesuai jumlah pesanan.
                    </p>

                    <?php if (empty($kamar_tersedia)): ?>

                        <div class="alert alert-warning text-white">
                            Tidak ada unit kamar yang tersedia untuk tanggal ini.
                        </div>

                    <?php else: ?>

                        <?php foreach ($kamar_tersedia as $kamar): ?>

                            <?php
                            $terpilih = false;

                            foreach ($kamar_terpilih as $pilihan) {
                                if ($pilihan['kamar_id'] == $kamar['id']) {
                                    $terpilih = true;
                                    break;
                                }
                            }
                            ?>

                            <div class="form-check mb-2">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="kamar_id[]"
                                    value="<?= $kamar['id']; ?>"
                                    id="kamar_<?= $kamar['id']; ?>"
                                    <?= $terpilih ? 'checked' : ''; ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="kamar_<?= $kamar['id']; ?>"
                                >
                                    <?= html_escape($kamar['nama_kamar']); ?>
                                </label>
                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    <div class="mt-4">
                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Simpan Nomor Kamar
                        </button>

                        <a
                            href="<?= site_url('reservasi'); ?>"
                            class="btn btn-secondary"
                        >
                            Kembali
                        </a>
                    </div>

                    <?= form_close(); ?>

                </div>
            </div>
        </div>
    </div>

</div>
