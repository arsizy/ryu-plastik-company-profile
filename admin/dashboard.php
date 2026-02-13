<section class="content-main">
    <div class="content-header">
        <div>
            <h2 class="content-title card-title">Dashboard</h2>
            <p>Data lengkap tentang Aku Bisa di sini</p>
        </div>
    </div>
    <div class="row">
        <!-- Data Observasi -->
        <div class="col-lg-3">
            <div class="card card-body mb-4">
                <article class="icontext">
                    <span class="icon icon-sm rounded-circle bg-primary-light">
                        <i class="text-primary material-icons md-list_alt"></i>
                    </span>
                    <?php
                    include "config.php"; // Pastikan file koneksi di-include

                    // Query untuk jumlah observasi
                    $sql = "SELECT COUNT(*) as jumlah FROM daftar_observasi";
                    $query = mysqli_query($koneksi, $sql);

                    if (!$query) {
                        die("Query gagal: " . mysqli_error($koneksi)); // Debug jika query error
                    }

                    $data = mysqli_fetch_array($query);
                    ?>
                    <div class="text">
                        <h6 class="mb-1 card-title">Jumlah Data Observasi</h6>
                        <span><?php echo $data['jumlah'] ?? 0; ?></span> <!-- Pastikan tidak null -->
                    </div>
                </article>
            </div>
        </div>

        <!-- Data Terapis (hanya yang status_terapis = 'active') -->
        <div class="col-lg-3">
            <div class="card card-body mb-4">
                <article class="icontext">
                    <span class="icon icon-sm rounded-circle bg-success-light">
                        <i class="icon material-icons md-healing"></i>
                    </span>
                    <?php
                    // Query untuk jumlah terapis yang hanya 'active'
                    $sql_terapis = "SELECT COUNT(*) as jumlah FROM terapis WHERE status_terapis = 'active'";
                    $query_terapis = mysqli_query($koneksi, $sql_terapis);

                    if (!$query_terapis) {
                        die("Query gagal: " . mysqli_error($koneksi)); // Debug jika query error
                    }

                    $data_terapis = mysqli_fetch_array($query_terapis);
                    ?>
                    <div class="text">
                        <h6 class="mb-1 card-title">Jumlah Data Terapis</h6>
                        <span><?php echo $data_terapis['jumlah'] ?? 0; ?></span> <!-- Pastikan tidak null -->
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>