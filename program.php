
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deteksi IQ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, white 0%, lightblue 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            width: 380px;
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-6px);
        }

        h2 {
            text-align: center;
            color: #333;
            letter-spacing: 1px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: box-shadow 0.3s ease;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 8px rgba(0, 0, 255, 0.3);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background-color: blue;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            letter-spacing: 1px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            background-color: #0056b3;
            transform: scale(1.03);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .result {
            margin-top: 20px;
            padding: 22px;
            border-radius: 14px;
            color: #000;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
            background: lightblue;
        }

        .result:hover {
            transform: translateY(-3px);
        }

        .badge {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 24px;
            font-weight: bold;
            color: #fff;
            margin-bottom: 12px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .progress {
            background: #e0e0e0;
            border-radius: 22px;
            overflow: hidden;
            height: 20px;
            margin-top: 12px;
        }

        .progress-bar {
            height: 100%;
            border-radius: 10px;
            width: 0;
            transition: width 1s ease;
        }

        .tip {
            margin-top: 12px;
            font-size: 14px;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Deteksi IQ</h2>
        <form method="post">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="text" name="kelas" placeholder="Kelas" required>
            <input type="text" name="jurusan" placeholder="Jurusan" required>
            <input type="number" name="iq" placeholder="Masukkan IQ kamu" required>
            <button type="submit">Cek IQ</button>
        </form>

        <?php
        $nama = $kelas = $jurusan = $iq = $kategori = $komentar = $color = $tip = "";
        $percent = 0;

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = htmlspecialchars($_POST['nama']);
            $kelas = htmlspecialchars($_POST['kelas']);
            $jurusan = htmlspecialchars($_POST['jurusan']);
            $iq = $_POST['iq'];

            if (!is_numeric($iq) || $iq < 0 || $iq > 200) {
                echo '<div class="result">Masukkan nilai IQ antara 0 - 200.</div>';
            } else {
                if ($iq < 70) {
                    $kategori = "Rendah";
                    $komentar = "Ikuti program pengembangan kemampuan.";
                    $color = "#ff4d4d";
                    $tip = "Fokus pada pengembangan dasar.";
                    $icon = "⚡";
                } elseif ($iq >= 70 && $iq <= 89) {
                    $kategori = "Di bawah rata-rata";
                    $komentar = "Perlu latihan dan pengembangan keterampilan.";
                    $color = "#ff944d";
                    $tip = "Latihan logika dan konsentrasi.";
                    $icon = "📝";
                } elseif ($iq >= 90 && $iq <= 109) {
                    $kategori = "Rata-rata";
                    $komentar = "Sesuai standar, terus berlatih.";
                    $color = "black";
                    $tip = "Pertahankan kemampuan dan coba tantangan baru.";
                    $icon = "📘";
                } elseif ($iq >= 110 && $iq <= 129) {
                    $kategori = "Di atas rata-rata";
                    $komentar = "Bisa memimpin atau unggul dalam bidang tertentu.";
                    $color = "#94ff4d";
                    $tip = "Gunakan kemampuan untuk proyek kreatif.";
                    $icon = "🚀";
                } elseif ($iq >= 130 && $iq <= 145) {
                    $kategori = "Tinggi";
                    $komentar = "Sangat cerdas, cocok untuk analisis kompleks.";
                    $color = "#4d94ff";
                    $tip = "Fokus pada pengembangan intelektual.";
                    $icon = "✨";
                } else {
                    $kategori = "Sangat tinggi / Jenius";
                    $komentar = "Setara dengan Albert Einstein!";
                    $color = "#ffb84d";
                    $tip = "Eksplorasi kreativitas dan ide inovatif.";
                    $icon = "💡";
                }

                $percent = ($iq / 200) * 100;

                echo '<div class="result" style="background:' . $color . '20;">';
                echo "Nama : $nama<br>";
                echo "Kelas : $kelas<br>";
                echo "Jurusan : $jurusan<br><br>";
                echo '<div class="badge" style="background:' . $color . '">' . $icon . ' ' . $kategori . '</div>';
                echo "<br>Nilai IQ: $iq<br>";
                echo "Komentar: $komentar";
                echo '<div class="progress"><div class="progress-bar" style="width:' . $percent . '%; background:' . $color . ';"></div></div>';
                echo '<div class="tip">Tip: ' . $tip . '</div>';
                echo '</div>';
            }
        }
        ?>
    </div>
</body>

</html>
