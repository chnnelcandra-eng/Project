<?php
include 'koneksi.php';
$dari   = $_POST['dari'];
$sampai = $_POST['sampai'];
$format = $_POST['format'] ?? 'html';

$sql = "SELECT * FROM masterpembelian WHERE tgl BETWEEN ? AND ? ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $dari, $sampai);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($format === 'json') {
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) $data[] = $row;
    echo json_encode($data);
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $tgl = date('d/m/Y', strtotime($row['tgl']));
        echo '<tr>
            <td><button class="btn btn-info btn-sm btn-detail-pb" data-kodepb="'.htmlspecialchars($row['kodepb']).'">Detail</button></td>
            <td>'.htmlspecialchars($row['kodepb']).'</td>
            <td>'.$tgl.'</td>
            <td>'.htmlspecialchars($row['nama_perusahaan']).'</td>
            <td>'.htmlspecialchars($row['hp']).'</td>
            <td class="text-end">'.number_format($row['grandtotal'],0,',','.').'</td>
        </tr>';
    }
}
?>