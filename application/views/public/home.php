<section style="
    min-height: 500px;
    background: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
    url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80');
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    padding: 60px 8%;
    color: white;
">
    <div style="max-width: 650px;">

        <p style="
            letter-spacing: 3px;
            font-size: 14px;
            color: #fff8ed;
            font-family: 'Poppins', sans-serif;
        ">
            WELCOME TO OUR GUEST HOUSE
        </p>

        <h1 style="
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            font-weight: 600;
            color: #fff8ed !important;
            line-height: 1.2;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        ">
            Temukan Kenyamanan dan Ketenangan
        </h1>

        <p style="
            font-size: 17px;
            line-height: 1.8;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
        ">
            Nikmati pengalaman menginap yang nyaman dengan suasana
            tenang dan fasilitas yang mendukung kebutuhan Anda.
        </p>

        <a href="#booking" style="
            display: inline-block;
            background: #a77d5d;
            color: white;
            padding: 13px 25px;
            border-radius: 6px;
            text-decoration: none;
            margin-top: 15px;
            font-family: 'Poppins', sans-serif;
        ">
            Pesan Kamar
        </a>

    </div>
</section>


<section id="tentang" style="
    padding: 85px 8%;
    background: #fffdf9;
    text-align: center;
">

    <p style="
        color: #a77d5d;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        margin-bottom: 12px;
    ">
        ABOUT US
    </p>

    <h2 style="
        color: #8b6b52;
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 600;
        margin-bottom: 15px;
    ">
        Tentang Puri Kelapa
    </h2>

    <div style="
        width: 55px;
        height: 3px;
        background: #c49a78;
        margin: 0 auto 25px;
        border-radius: 5px;
    "></div>

    <p style="
        max-width: 760px;
        margin: 0 auto;
        color: #75685e;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        line-height: 2;
    ">
        Puri Kelapa Guest House merupakan tempat menginap yang
        menawarkan suasana nyaman dan tenang bagi para tamu
        selama menikmati waktu di Bali. Dengan lingkungan yang
        asri dan fasilitas yang mendukung, kami berusaha
        memberikan pengalaman menginap yang menyenangkan.
    </p>

</section>



<section id="kamar" style="
    padding: 80px 8%;
    background: #f8f5f2;
">

    <div style="text-align: center; margin-bottom: 45px;">

        <p style="
            color: #a77d5d;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 3px;
        ">
            OUR ROOMS
        </p>

        <h2 style="
            color: #8b6b52;
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 600;
            margin-bottom: 12px;
        ">
            Pilihan Kamar
        </h2>

        <p style="
            color: #75685e;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        ">
            Temukan kenyamanan menginap sesuai kebutuhan Anda.
        </p>

    </div>

    <div style="
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: stretch;
        gap: 28px;
    ">

        <?php if (!empty($tipe_kamar)): ?>

            <?php foreach ($tipe_kamar as $k): ?>

                <div style="
                    background: #fffdf9;
                    width: 300px;
                    border-radius: 14px;
                    overflow: hidden;
                    box-shadow: 0 5px 20px rgba(80,55,35,0.08);
                    display: flex;
                    flex-direction: column;
                ">

                    <div style="position: relative;">
        
                        <?php if (!empty($k['foto'])): ?>

                            <img
                                src="<?= base_url('assets/uploads/kamar/' . html_escape($k['foto'])); ?>"
                                alt="<?= html_escape($k['nama_tipe']); ?>"
                                style="
                                    width: 100%;
                                    height: 210px;
                                    object-fit: cover;
                                    display: block;
                                "
                            >

                        <?php else: ?>

                            <div style="
                                height: 210px;
                                background: #eee5dc;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: #8b6b52;
                            ">
                                Foto belum tersedia
                            </div>

                        <?php endif; ?>

                        <span style="
                            position: absolute;
                            top: 13px;
                            right: 13px;
                            background: #fff8ed;
                            color: #8b6b52;
                            padding: 7px 14px;
                            border-radius: 30px;
                            font-family: 'Poppins', sans-serif;
                            font-size: 11px;
                            font-weight: 600;
                        ">
                            <?= html_escape($k['nama_tipe']); ?>
                        </span>

                    </div>

                    <div style="
                        padding: 23px;
                        display: flex;
                        flex-direction: column;
                        flex: 1;
                    ">

                        <h4 style="
                            color: #8b6b52;
                            font-family: 'Playfair Display', serif;
                            font-size: 22px;
                            font-weight: 600;
                            margin: 0 0 15px;
                        ">
                            <?= html_escape($k['nama_tipe']); ?>
                        </h4>

                        <p style="
                            color: #75685e;
                            font-family: 'Poppins', sans-serif;
                            font-size: 13px;
                            line-height: 1.8;
                            margin-bottom: 15px;
                        ">
                            <?= html_escape($k['deskripsi']); ?>
                        </p>

                        <p style="
                            color: #75685e;
                            font-family: 'Poppins', sans-serif;
                            font-size: 13px;
                            line-height: 1.8;
                            margin-bottom: 15px;
                        ">
                            <strong>Fasilitas:</strong><br>
                            <?= html_escape($k['fasilitas']); ?>
                        </p>

                        <h5 style="
                            color: #a77d5d;
                            font-family: 'Poppins', sans-serif;
                            font-size: 17px;
                            font-weight: 600;
                            margin: 5px 0 15px;
                        ">
                            Rp <?= number_format($k['harga'], 0, ',', '.'); ?>
                            <span style="font-size: 12px; font-weight: 400;">
                                / malam
                            </span>
                        </h5>

                        <p style="
                            color: #75685e;
                            font-family: 'Poppins', sans-serif;
                            font-size: 12px;
                            margin-bottom: 15px;
                        ">
                            <?= (int) $k['jumlah_tersedia']; ?> unit tersedia
                        </p>

                        <div style="margin-top: auto;">

                            <a href="<?= base_url('index.php/home/detail_tipe/' . $k['id']); ?>" style="
                                display: block;
                                text-align: center;
                                background: #a77d5d;
                                color: white;
                                padding: 11px;
                                border-radius: 25px;
                                text-decoration: none;
                                font-family: 'Poppins', sans-serif;
                                font-size: 12px;
                                font-weight: 500;
                                margin-top: 10px;
                            ">
                                Lihat Detail Kamar
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Belum ada tipe kamar yang tersedia saat ini.</p>

        <?php endif; ?>

    </div>

</section>



<section id="kontak" style="
    padding: 80px 8%;
    background: #fffdf9;
    text-align: center;
">

    <p style="
        color: #a77d5d;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        margin-bottom: 12px;
    ">
        GET IN TOUCH
    </p>

    <h2 style="
        color: #8b6b52;
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 600;
        margin-bottom: 15px;
    ">
        Hubungi Kami
    </h2>

    <div style="
        width: 55px;
        height: 3px;
        background: #c49a78;
        margin: 0 auto 25px;
        border-radius: 5px;
    "></div>

    <p style="
        max-width: 650px;
        margin: 0 auto;
        color: #75685e;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        line-height: 2;
    ">
        Punya pertanyaan atau ingin mengetahui informasi lebih lanjut
        mengenai kamar kami? Silakan hubungi Puri Kelapa Guest House.
        Kami siap membantu kebutuhan menginap Anda.
    </p>

</section>



<section id="booking" style="
    padding: 85px 8%;
    background: #f3ebe3;
">

    <div style="text-align: center; margin-bottom: 40px;">

        <p style="
            color: #a77d5d;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 3px;
            margin-bottom: 12px;
        ">
            YOUR COMFORTABLE STAY
        </p>

        <h2 style="
            color: #8b6b52;
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 600;
            margin-bottom: 18px;
            text-align: center;
        ">
            Reservasi Kamar
        </h2>

        <p style="
            max-width: 650px;
            margin: 0 auto;
            color: #75685e;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            line-height: 2;
        ">
            Isi formulir berikut untuk melakukan pemesanan kamar
            di Puri Kelapa Guest House.
        </p>

    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div style="
            max-width: 850px;
            margin: 0 auto 20px;
            padding: 14px;
            background: #f8d7da;
            color: #842029;
            border-radius: 8px;
        ">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div style="
            max-width: 850px;
            margin: 0 auto 20px;
            padding: 14px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 8px;
        ">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <div style="
        max-width: 850px;
        margin: 0 auto;
        background: #fffdf9;
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 5px 25px rgba(80,55,35,0.08);
    ">

        <form action="<?= site_url('booking/simpan'); ?>" method="POST">

            <h4 style="
                color: #8b6b52;
                font-family: 'Playfair Display', serif;
                margin-bottom: 22px;
            ">
                Data Pemesan
            </h4>

            <div style="margin-bottom: 18px;">
                <label style="display:block; color:#75685e; margin-bottom:8px;">
                    Nama Lengkap *
                </label>

                <input type="text" name="nama_tamu"
                       class="form-control"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:18px;">

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Nomor HP *
                    </label>

                    <input type="tel" name="no_telepon"
                           class="form-control"
                           placeholder="Masukkan nomor HP"
                           required>
                </div>

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Email
                    </label>

                    <input type="email" name="email"
                           class="form-control"
                           placeholder="Masukkan email (opsional)">
                </div>

            </div>

            <div style="margin-bottom:25px;">
                <label style="display:block; color:#75685e; margin-bottom:8px;">
                    Alamat
                </label>

                <textarea name="alamat"
                          class="form-control"
                          rows="2"
                          placeholder="Masukkan alamat (opsional)"></textarea>
            </div>

            <hr style="border-color:#eadfd5; margin:25px 0;">

            <h4 style="
                color: #8b6b52;
                font-family: 'Playfair Display', serif;
                margin-bottom: 22px;
            ">
                Detail Reservasi
            </h4>

            <div style="margin-bottom:18px;">
                <label style="display:block; color:#75685e; margin-bottom:8px;">
                    Tipe Kamar *
                </label>

                <select name="tipe_kamar_id" class="form-select" required>
                    <option value="">Pilih Tipe Kamar</option>

                    <?php foreach ($tipe_kamar as $tipe): ?>
                        <option value="<?= $tipe['id']; ?>">
                            <?= html_escape($tipe['nama_tipe']); ?>
                            - Rp <?= number_format($tipe['harga'], 0, ',', '.'); ?> / malam
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:18px;">

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Tanggal Check-in *
                    </label>

                    <input type="date" name="tanggal_checkin"
                           class="form-control" required>
                </div>

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Tanggal Check-out *
                    </label>

                    <input type="date" name="tanggal_checkout"
                           class="form-control" required>
                </div>

            </div>

            <div style="display:flex; flex-wrap:wrap; gap:18px;">

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Jumlah Kamar *
                    </label>

                    <input type="number" name="jumlah_kamar"
                           class="form-control"
                           min="1" value="1" required>
                </div>

                <div style="flex:1; min-width:220px; margin-bottom:18px;">
                    <label style="display:block; color:#75685e; margin-bottom:8px;">
                        Jumlah Tamu *
                    </label>

                    <input type="number" name="jumlah_tamu"
                           class="form-control"
                           min="1" value="1" required>
                </div>

            </div>

            <p style="
                color:#95877c;
                font-family:'Poppins', sans-serif;
                font-size:12px;
                margin:8px 0 22px;
            ">
                * Wajib diisi. Ketersediaan kamar akan diperiksa
                berdasarkan tanggal menginap.
            </p>

            <button type="submit" style="
                width:100%;
                border:none;
                background:#a77d5d;
                color:white;
                padding:14px;
                border-radius:30px;
                font-family:'Poppins', sans-serif;
                font-size:14px;
                font-weight:500;
                cursor:pointer;
            ">
                Kirim Reservasi
            </button>

        </form>

    </div>

</section>