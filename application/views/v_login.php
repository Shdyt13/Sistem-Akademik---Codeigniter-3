<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <title>Login - Sistem Akademik</title>
    <style>
        /* == SEMUA KODE DARI style.css KITA PINDAHKAN KE SINI == */
        * {
            margin: 0;
            padding: 0;
            font-family: 'calibri';
            box-sizing: border-box;
        }

        body {
            background: #004E92; /* Fallback */
            background: linear-gradient(180deg, #0D1452 0%, #004E92 100%);
        }

        .main-container {
            min-height: 100vh;
            min-width: 450px;
        }

        .centered-flex {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-container {
            width: 400px;
            height: 480px;
            display: grid;
            position: relative;
        }

        .icon {
            position: absolute;
            width: 85px;
            font-size: 50px;
            display: grid;
            height: 85px;
            place-content: center;
            border: 1px solid #000000ff;
            z-index: 1;
            justify-self: center;
            border-radius: 50%;
            background: #ffffffff;
        }

        .fa {
            color: #000000ff;
        }

        form {
            flex-direction: column;
            padding: 25px 25px 10px;
            height: 440px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.74);
            border: 1px solid rgba(255, 255, 255, 0.097);
            position: absolute;
            width: 100%;
            bottom: 0;
        }

        .title {
            position: relative;
            margin: 40px 0;
            font-size: 20px;
            font-weight: bold;
            color: black;
            text-transform: uppercase; /* Saya tambahkan agar lebih rapi */
        }

        /* * Div .msg ini akan digunakan oleh JavaScript (untuk pesan real-time)
         * DAN oleh CodeIgniter (untuk pesan error login) 
         */
        .msg {
            color: #fa2929; /* Warna default adalah merah (error) */
            position: absolute;
            top: 30%;
            font-size: 14px; /* Saya tambahkan agar mudah dibaca */
            text-align: center; /* Saya tambahkan */
        }

        .field {
            display: flex;
            position: relative;
            width: 100%;
        }

        .field .fa {
            position: absolute;
            font-size: 14px;
            right: 10px;
            bottom: 10px;
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px rgb(14 14 14) inset;
        }

        input:-webkit-autofill {
            -webkit-text-fill-color: #000000ff !important;
        }

        form input {
            display: block;
            outline: none;
            width: 100%;
            border: none;
            font-size: 16px;
            color: #000000ff;
            margin: 25px 0 5px;
            caret-color: #000000ff;
            background: transparent;
            padding: 10px 25px 3px 10px;
            border-bottom: 1px solid #000000ff;
        }

        .btn-container {
            padding: 20px;
            transition: .2s linear;
        }

        #login-btn {
            padding: 5px 20px;
            border: none;
            background: rgba(11, 0, 58, 1);
            color: white;
            font-weight: 600;
            font-size: 16px;
            border-radius: 15px;
            transition: .3s;
            margin: 25px 0;
        }

        #login-btn:hover {
            cursor: pointer;
        }
        
        /* Saya hapus style untuk .action dan .signup karena kita tidak pakai */

        .shift-left {
            transform: translateX(-120%);
        }

        .shift-right {
            transform: translateX(120%);
        }

        .shift-top {
            transform: translateY(-150%);
        }

        .shift-bottom {
            transform: translateY(150%);
        }

        .no-shift {
            transform: translate(0%, 0%);
        }
    </style>
</head>

<body>
    <div class="main-container centered-flex">
        <div class="form-container">
            <div class="icon fa fa-user"></div>

            <?php echo form_open('auth/login_action', 'class="centered-flex"'); ?>

                <div class="title">Login Sistem Akademik</div>
                
                <div class="msg">
                    <?php if($this->session->flashdata('error')): ?>
                        <?php echo $this->session->flashdata('error'); ?>
                    <?php endif; ?>
                </div>
                
                <div class="field">
                    <input type="text" placeholder="Username" id="uname" name="username">
                    <span class="fa fa-user"></span>
                </div>
                
                <div class="field">
                    <input type="password" placeholder="Password" id="pass" name="password">
                    <span class="fa fa-lock"></span>
                </div>
                
                <div class="btn-container">
                    <input type="submit" id="login-btn" value="Login">
                </div>
                
            <?php echo form_close(); ?> </div>
    </div>
    
    <script>
        const uname = document.querySelector('#uname');
        const pass = document.querySelector('#pass');
        const btnContainer = document.querySelector('.btn-container');
        const btn = document.querySelector('#login-btn');
        const form = document.querySelector('form');
        const msg = document.querySelector('.msg');
        btn.disabled = true;

        function shiftButton() {
            showMsg();
            const positions = ['shift-left', 'shift-top', 'shift-right', 'shift-bottom'];
            const currentPosition = positions.find(dir => btn.classList.contains(dir));
            const nextPosition = positions[(positions.indexOf(currentPosition) + 1) % positions.length];
            btn.classList.remove(currentPosition);
            btn.classList.add(nextPosition);
        }

        function showMsg() {
            // Kita hanya tampilkan pesan JS jika TIDAK ada pesan error dari server (CodeIgniter)
            const hasServerError = "<?php echo $this->session->flashdata('error') ? 'true' : 'false'; ?>";
            
            const isEmpty = uname.value === '' || pass.value === '';
            btn.classList.toggle('no-shift', !isEmpty);

            if (isEmpty) {
                btn.disabled = true;
                // Jika tidak ada error server, tampilkan pesan JS
                if(hasServerError == 'false') { 
                    msg.style.color = 'rgb(218 49 49)';
                    msg.innerText = 'Silakan isi kolom input sebelum melanjutkan.';
                }
            } else {
                btn.disabled = false;
                btn.classList.add('no-shift');
                // Jika tidak ada error server, tampilkan pesan JS
                if(hasServerError == 'false') {
                    msg.innerText = 'Great! Now you can proceed';
                    msg.style.color = '#92ff92';
                }
            }
        }

        btnContainer.addEventListener('mouseover', shiftButton);
        btn.addEventListener('mouseover', shiftButton);
        form.addEventListener('input', showMsg);
        btn.addEventListener('touchstart', shiftButton);

        // Panggil showMsg() saat load untuk mengatur state awal tombol
        showMsg(); 
    </script>
</body>

</html>