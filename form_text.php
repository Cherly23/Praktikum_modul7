<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Text</title>
    <style>
        :root {
            --bg1: #0ea5e9;
            --bg2: #6366f1;
            --card: rgba(255, 255, 255, 0.92);
            --text: #0f172a;
            --muted: #475569;
            --border: rgba(15, 23, 42, 0.12);
            --primary: #4f46e5;
            --primaryHover: #4338ca;
            --shadow: 0 18px 40px rgba(2, 6, 23, 0.20);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: radial-gradient(1200px 600px at 80% 0%, rgba(255,255,255,0.25), transparent 60%),
                        linear-gradient(135deg, var(--bg1), var(--bg2));
            padding: 28px 16px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .wrap {
            width: 100%;
            max-width: 760px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .card-header h1 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 0.2px;
        }

        .card-header p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        form {
            padding: 18px 20px 22px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field { display: flex; flex-direction: column; gap: 6px; }

        .field label {
            font-size: 14px;
            color: var(--muted);
            font-weight: 700;
        }

        .field input[type="text"],
        .field input[type="date"],
        .field select,
        .field textarea,
        .field input[type="file"] {
            width: 100%;
        }

        .field input[type="text"],
        .field input[type="date"],
        .field select,
        .field textarea {
            padding: 11px 12px;
            border-radius: 12px;
            border: 1px solid var(--border);
            outline: none;
            background: rgba(255,255,255,0.9);
            font-size: 14px;
            transition: box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .field input[type="text"]:focus,
        .field input[type="date"]:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: rgba(79, 70, 229, 0.55);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.18);
        }

        .field textarea { resize: vertical; min-height: 110px; }

        .section-title {
            grid-column: 1 / -1;
            margin-top: 6px;
            margin-bottom: 2px;
            font-size: 14px;
            color: var(--muted);
            font-weight: 800;
        }

        .options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .option {
            border: 1px solid rgba(15, 23, 42, 0.10);
            background: rgba(255,255,255,0.7);
            border-radius: 12px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
        }

        .option input { transform: translateY(1px); }
        .option span { font-size: 14px; color: #111827; font-weight: 700; }

        .file-row {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .submit-row {
            margin-top: 18px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 10px 22px rgba(79, 70, 229, 0.24);
            transition: background-color 0.15s ease, transform 0.05s ease;
        }

        .submit-btn:hover { background-color: var(--primaryHover); }
        .submit-btn:active { transform: translateY(1px); }

        @media (max-width: 640px) {
            .grid { grid-template-columns: 1fr; }
            .options { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="wrap">
    <div class="card">
        <div class="card-header">
            <h1>Form Input Text</h1>
            <p>Isi biodata dan upload foto (opsional).</p>
        </div>

        <form enctype="multipart/form-data" action="simpan.php" method="post">
            <div class="grid">
                <div class="field">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" />
                </div>

                <div class="field">
                    <label for="tempat">Tempat</label>
                    <input type="text" id="tempat" name="tempat" />
                </div>

                <div class="field">
                    <label for="tgl">Tanggal Lahir</label>
                    <input type="date" id="tgl" name="tgl" />
                </div>

                <div class="field">
                    <label for="agama">Agama</label>
                    <select name="agama" id="agama">
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Budha">Budha</option>
                    </select>
                </div>

                <div class="section-title">Jenis Kelamin</div>
                <div class="options" role="group" aria-label="jenis kelamin">
                    <label class="option">
                        <input type="radio" name="jk" value="Laki-Laki">
                        <span>Laki-Laki</span>
                    </label>
                    <label class="option">
                        <input type="radio" name="jk" value="Perempuan">
                        <span>Perempuan</span>
                    </label>
                </div>

                <div class="section-title">Alamat</div>
                <div class="field" style="grid-column: 1 / -1;">
                    <textarea name="alamat" id="alamat"></textarea>
                </div>

                <div class="section-title">Hobi</div>
                <div class="options" role="group" aria-label="hobi" style="grid-column: 1 / -1;">
                    <label class="option">
                        <input type="checkbox" name="hobi1" value="berenang">
                        <span>Berenang</span>
                    </label>
                    <label class="option">
                        <input type="checkbox" name="hobi2" value="berlari">
                        <span>Berlari</span>
                    </label>
                    <label class="option">
                        <input type="checkbox" name="hobi3" value="membaca">
                        <span>Membaca</span>
                    </label>
                    <label class="option">
                        <input type="checkbox" name="hobi4" value="Lainnya">
                        <span>Lainnya</span>
                    </label>
                </div>

                <div class="section-title" style="margin-top: 10px;">Foto</div>
                <div class="file-row">
                    <div class="field" style="flex: 1; min-width: 240px;">
                        <label for="file">Masukkan Foto</label>
                        <input type="file" id="file" name="file" />
                    </div>
                </div>

                <div class="submit-row" style="grid-column: 1 / -1;">
                    <button type="submit" class="submit-btn">Kirim</button>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>
