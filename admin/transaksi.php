<?php include 'header.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Transaksi Laundry</h4>
        </div>
        <div class="panel-body">

            <a href="transaksi_tambah.php" class="btn btn-sm btn-info pull-right">Transaksi Baru</a>
            <br/>
            <br/>

            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Berat (Kg)</th>
                    <th>Tgl. Selesai</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="20%">OPSI</th>
                </tr>

                <?php 
                include '../koneksi.php';
                $no = 1;

                // Gunakan JOIN agar lebih aman dan rapi
                $data = mysqli_query($koneksi, "
                    SELECT 
                        transaksi.transaksi_id,
                        transaksi.transaksi_tgl,
                        transaksi.transaksi_pelanggan,
                        transaksi.transaksi_berat,
                        transaksi.transaksi_tgl_selesai,
                        transaksi.transaksi_harga,
                        transaksi.transaksi_status,
                        pelanggan.pelanggan_nama
                    FROM transaksi
                    JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.pelanggan_id
                    ORDER BY transaksi.transaksi_id DESC
                ");

                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td>INVOICE-<?php echo $d['transaksi_id']; ?></td>
                    <td><?php echo $d['transaksi_tgl']; ?></td>
                    <td><?php echo $d['pelanggan_nama']; ?></td>
                    <td><?php echo $d['transaksi_berat']; ?></td>
                    <td><?php echo $d['transaksi_tgl_selesai']; ?></td>
                    <td><?php echo "Rp. " . number_format($d['transaksi_harga'], 0, ',', '.') . ",-"; ?></td>
                    <td>
                        <?php 
                        if($d['transaksi_status'] == "0"){
                            echo "<div class='label label-warning'>PROSES</div>";
                        }elseif($d['transaksi_status'] == "1"){
                            echo "<div class='label label-info'>DICUCI</div>";
                        }elseif($d['transaksi_status'] == "2"){
                            echo "<div class='label label-success'>SELESAI</div>";
                        }
                        ?>
                    </td>
                    <td>
                        <a href="transaksi_invoice.php?id=<?php echo $d['transaksi_id']; ?>" target="_blank" class="btn btn-sm btn-warning">Invoice</a>
                        <a href="transaksi_edit.php?id=<?php echo $d['transaksi_id']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="transaksi_hapus.php?id=<?php echo $d['transaksi_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin membatalkan transaksi ini?')">Batalkan</a>
                    </td>
                </tr>
                <?php 
                }
                ?>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
