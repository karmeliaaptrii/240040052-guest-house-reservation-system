
<section style="
    min-height: 80vh;
    padding: 60px 8%;
    background: #f8f5f2;
">

    <div style="max-width: 850px; margin: 0 auto;">

        <div style="text-align:center; margin-bottom:35px;">
            <p style="
                color:#a77d5d;
                font-size:12px;
                letter-spacing:3px;
                font-weight:600;
            ">
                RESERVATION PAYMENT
            </p>

            <h2 style="
                color:#8b6b52;
                font-family:'Playfair Display',serif;
                font-size:36px;
            ">
                Lanjutkan Pembayaran
            </h2>

            <p style="color:#75685e;">
                Terima kasih telah melakukan reservasi di Puri Kelapa Guest House.
            </p>
        </div>

        <!-- NOTIFIKASI -->
        <?php if ($this->session->flashdata('success')): ?>
            <div style="
                background:#e8f5e9;
                color:#2e7d32;
                padding:15px;
                border-radius:10px;
                margin-bottom:20px;
            ">
                <?= html_escape($this->session->flashdata('success')); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div style="
                background:#ffebee;
                color:#c62828;
                padding:15px;
                border-radius:10px;
                margin-bottom:20px;
            ">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN RESERVASI -->
        <div style="
            background:#fffdf9;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(80,55,35,0.08);
            margin-bottom:25px;
        ">

            <h4 style="color:#8b6b52; margin-bottom:22px;">
                Ringkasan Reservasi
            </h4>

            <table style="width:100%; color:#75685e; line-height:2.2;">

                <tr>
                    <td>Nama Pemesan</td>
                    <td style="text-align:right;">
                        <?= html_escape($reservasi['nama_tamu']); ?>
                    </td>
                </tr>

                <tr>
                    <td>Kode Reservasi</td>
                    <td style="text-align:right; font-weight:600;">
                        <?= html_escape($reservasi['kode_reservasi']); ?>
                    </td>
                </tr>

                <tr>
                    <td>Tipe Kamar</td>
                    <td style="text-align:right;">
                        <?= html_escape($reservasi['nama_tipe']); ?>
                    </td>
                </tr>

                <tr>
                    <td>Jumlah Kamar</td>
                    <td style="text-align:right;">
                        <?= (int) $reservasi['jumlah_kamar']; ?> unit
                    </td>
                </tr>

                <tr>
                    <td>Jumlah Tamu</td>
                    <td style="text-align:right;">
                        <?= (int) $reservasi['jumlah_tamu']; ?> orang
                    </td>
                </tr>

                <tr>
                    <td>Check-in</td>
                    <td style="text-align:right;">
                        <?= date('d-m-Y', strtotime($reservasi['tanggal_checkin'])); ?>
                    </td>
                </tr>

                <tr>
                    <td>Check-out</td>
                    <td style="text-align:right;">
                        <?= date('d-m-Y', strtotime($reservasi['tanggal_checkout'])); ?>
                    </td>
                </tr>

            </table>

            <hr style="border-color:#eadfd5; margin:20px 0;">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                flex-wrap:wrap;
                gap:10px;
            ">
                <strong style="color:#8b6b52;">
                    Total Pembayaran
                </strong>

                <h3 style="color:#a77d5d; margin:0;">
                    Rp <?= number_format($reservasi['total_harga'], 0, ',', '.'); ?>
                </h3>
            </div>

        </div>

        <!-- INFORMASI PEMBAYARAN -->
        <div style="
            background:#fffdf9;
            padding:30px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(80,55,35,0.08);
        ">

            <h4 style="color:#8b6b52; margin-bottom:15px;">
                Informasi Pembayaran
            </h4>

            <p style="color:#75685e; line-height:1.8;">
                Silakan lakukan transfer sesuai total pembayaran
                ke rekening berikut.
            </p>

            <div style="
                background:#f8f1e9;
                padding:20px;
                border-radius:10px;
                color:#75685e;
                line-height:2;
            ">

                <div>
                    <strong>Bank:</strong>
                    <?= html_escape($nama_bank); ?>
                </div>

                <div>
                    <strong>Nomor Rekening:</strong>
                    <?= html_escape($nomor_rekening); ?>
                </div>

                <div>
                    <strong>Atas Nama:</strong>
                    <?= html_escape($nama_pemilik_rekening); ?>
                </div>

            </div>

            <p style="
                color:#a77d5d;
                font-size:13px;
                margin-top:18px;
                line-height:1.8;
            ">
                Setelah melakukan transfer, silakan unggah bukti
                pembayaran melalui halaman ini. Pembayaran akan
                diperiksa oleh Administrator sebelum reservasi
                dikonfirmasi.
            </p>

            <hr style="border-color:#eadfd5; margin:25px 0;">

            <!-- FORM UPLOAD BUKTI -->
            <h4 style="color:#8b6b52; margin-bottom:15px;">
                Unggah Bukti Transfer
            </h4>

            <form
                action="<?= site_url('konfirmasi_pembayaran/upload/' . $reservasi['id']); ?>"
                method="POST"
                enctype="multipart/form-data"
            >

                <?php if ($this->config->item('csrf_protection')): ?>
                    <input
                        type="hidden"
                        name="<?= $this->security->get_csrf_token_name(); ?>"
                        value="<?= $this->security->get_csrf_hash(); ?>"
                    >
                <?php endif; ?>

                <div style="margin-bottom:18px;">

                    <label style="
                        display:block;
                        color:#75685e;
                        margin-bottom:8px;
                    ">
                        Pilih Foto Bukti Pembayaran
                    </label>

                    <input
                        type="file"
                        name="bukti_pembayaran"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                        required
                    >

                    <small style="
                        display:block;
                        color:#95877c;
                        margin-top:8px;
                    ">
                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </small>

                </div>

                <button type="submit" style="
                    width:100%;
                    border:none;
                    background:#a77d5d;
                    color:white;
                    padding:14px;
                    border-radius:30px;
                    font-family:'Poppins',sans-serif;
                    cursor:pointer;
                ">
                    Kirim Bukti Pembayaran
                </button>

            </form>

        </div>

    </div>

</section>
