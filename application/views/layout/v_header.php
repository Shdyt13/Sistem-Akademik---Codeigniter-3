<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($judul) ? $judul : 'Sistem Akademik'; ?></title>
    
    <style>
        /* == Reset & Font Dasar == */
        html, body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f7fa;
            line-height: 1.6;
        }
        * {
            box-sizing: border-box; /* Layouting jadi lebih mudah */
        }
        h1 {
            color: #333;
            margin-top: 0;
        }

        /* == Struktur Layout Utama == */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* == Sidebar (Menu Navigasi) == */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            color: white;
            
            /* GRADIENT DEEP SPACE */
            background: #004E92; /* Fallback */
            background: linear-gradient(180deg, #0D1452 0%, #004E92 100%);
            
            display: flex; /* Untuk memisahkan footer sidebar */
            flex-direction: column;
            transition: width 0.3s ease;
        }
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }
        .sidebar-header span {
            font-size: 0.9rem;
            color: #bbb;
        }
        .sidebar-nav {
            flex-grow: 1; /* Mendorong footer ke bawah */
        }
        .sidebar ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li a {
            display: block;
            padding: 15px 20px;
            color: #e0e0e0;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
        }
        .sidebar ul li a.active {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-weight: bold;
            border-left: 4px solid #1ABC9C; /* Warna aksen */
        }
        .sidebar-footer {
            padding: 20px;
        }
        .logout-btn {
            display: block;
            padding: 12px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .logout-btn:hover {
            background: #c0392b;
        }

        /* == Area Konten Utama == */
       .content {
            flex-grow: 1;
            padding: 30px;
            overflow-x: hidden;
            /* TAMBAHAN: untuk layout footer */
            display: flex;
            flex-direction: column;
        }
        
        /* Card-based UI */
        .content-card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 25px;
            flex-grow: 1; /* <-- TAMBAHKAN INI */
        }

        /* == Styling Global (Tabel, Form, Tombol) == */
        
        /* Container untuk membuat tabel bisa di-scroll di mobile */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch; /* Scroll halus di iOS */
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            min-width: 600px; /* Agar user mobile tahu harus scroll */
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }
        table td:last-child {
            white-space: nowrap; /* Mencegah tombol turun baris */
        }
        th {
            background-color: #f9f9f9;
            font-weight: 600;
        }
        tr:nth-child(even) td {
            background-color: #fdfdfd;
        }

        /* Tombol */
        .btn {
            display: inline-block; /* Membuat tombol sejajar */
            padding: 8px 12px; /* Saya kecilkan sedikit paddingnya agar muat */
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            color: white !important;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            margin-right: 5px; /* PENTING: Memberi jarak kanan antar tombol */
            margin-bottom: 5px; /* Jarak jika terpaksa wrap di mobile */
        }
        .btn:last-child {
             margin-right: 0; /* Tombol terakhir tidak perlu jarak */
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        .btn-add { background-color: #007bff; }
        .btn-edit { background-color: #ffc107; color: black !important; }
        .btn-delete { background-color: #dc3545; }
        .btn-save { background-color: #28a745; }
        .btn-back { background-color: #6c757d; }
        .btn-nilai { background-color: #28a745; }

        /* Form */
        .container-form { /* Ini digabung ke .content-card */ }
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        .form-group input, 
        .form-group select {
            width: 100%; /* Lebar penuh */
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group input:focus, 
        .form-group select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
        }

        /* Notifikasi */
        .success, .error {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 500;
        }
        .success { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; }
        .error { color: #721c24; background: #f8d7da; border: 1px solid #f5c6cb; }


        /* == ATURAN RESPONSIVE (MOBILE) == */
        @media (max-width: 768px) {
            .wrapper {
                flex-direction: column; /* Stacking: Sidebar di atas, Konten di bawah */
            }
            .sidebar {
                width: 100%; /* Sidebar jadi selebar layar */
                min-height: auto; /* Tinggi sidebar tidak lagi penuh */
                flex-direction: column;
            }
            .sidebar-header {
                text-align: left;
                padding-left: 20px;
            }
            /* Ubah menu vertikal jadi horizontal & bisa scroll */
            .sidebar-nav ul {
                display: flex;
                flex-direction: row;
                overflow-x: auto; /* PENTING: Menu bisa di-scroll ke samping */
                background: rgba(0,0,0,0.1);
            }
            .sidebar-nav ul li {
                flex-shrink: 0; /* Mencegah item menu 'menciut' */
            }
            .sidebar ul li a {
                border-left: none; /* Hapus border kiri */
                border-bottom: 4px solid transparent; /* Ganti jadi border bawah */
                text-align: center;
                padding: 12px 15px;
            }
            .sidebar ul li a.active {
                border-left: none;
                border-bottom: 4px solid #1ABC9C;
                background: none;
            }
            
            .content {
                padding: 20px; /* Kurangi padding di mobile */
            }
            .content-card {
                padding: 15px;
            }
            
            /* Form jadi 100% */
            .container-form {
                width: 100%;
            }
            
        }
        /* == Footer Utama == */
        .main-footer {
            text-align: center;
            padding: 10px 0;
            color: #888;
            font-size: 0.9rem;
            flex-shrink: 0; /* Mencegah footer 'menciut' */
        }

    </style>
</head>
<body>
<div class="wrapper">