<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>قارئ الحضور و الانصراف</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('assest')}}/logo/logo.png">

    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
            padding: 20px;
            direction: rtl;
            transition: background 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #222;
            color: white;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #007bff;
            padding: 10px 20px;
            color: white;
            border-radius: 5px;
        }

        .navbar a {
            background: white;
            color: #007bff;
            text-decoration: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.3s;
        }

        .navbar a:hover {
            background: #e0e0e0;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: inline-block;
            /* width: 40%;
            max-width: 600px; */
            margin-top: 20px;
            transition: background 0.3s, color 0.3s;
        }

        .dark-mode .container {
            background: #333;
            color: white;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .dark-mode h2 {
            color: white;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <button onclick="toggleDarkMode()">🌙/☀️ تبديل الوضع</button>
        <a href="{{route('logout')}}">تسجيل الخروج</a>

    </div>
    <audio id="success-sound" src="{{asset('Sound/success.mp3')}}" preload="auto"></audio>
    <audio id="error-sound" src="{{asset('Sound/error.mp3')}}" preload="auto"></audio>
    @if($atudience->atudiences_type === 0)

    <div class="container">
        <h2>قارئ الباركود</h2>
        <div id="message" class="message"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
      function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
}

let barcode = '';
let scanning = false;
let timeout = null;

// Show barcode while typing
$(document).on('keydown', function(e) {
    if (scanning) return;

    if (e.key === 'Enter') {
        if (barcode.length > 0) {
            scanning = true;
            sendbarCode(barcode);
            barcode = ''; // Clear barcode after sending
            $('#barcodeDisplay').text(''); // Clear the UI
        }
        return;
    }

    if (/^[a-zA-Z0-9]$/.test(e.key)) {
        barcode += e.key;
        $('#barcodeDisplay').text(barcode); // Show barcode in UI
    }

    clearTimeout(timeout);
    timeout = setTimeout(() => {
        barcode = '';
        $('#barcodeDisplay').text('');
        scanning = false;
    }, 500);
});

function sendbarCode(barcode) {
    $.ajax({
        url: '{{ route('recordBarcodeAttendance') }}',
        method: 'POST',
        data: { barcode: barcode },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            $('#message').text(response.message).css('color', 'green').fadeIn();
            document.getElementById('success-sound').play(); // Play success sound
            setTimeout(() => { $('#message').fadeOut(); }, 3000);
            scanning = false;
        },
        error: function(xhr) {
            let errorMessage = xhr.responseJSON?.message || 'فشل حفظ الكود!';
            $('#message').text(errorMessage).css('color', 'red').fadeIn();
            document.getElementById('error-sound').play(); // Play error sound
            setTimeout(() => { $('#message').fadeOut(); }, 3000);
            scanning = false;
        }
    });
}

    </script>

    @else

    <div class="container">
        <h2>ماسح QR</h2>
        <video id="preview"></video>
        <div id="message" class="message"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>

    <script>
        let scanner = new Instascan.Scanner({
            video: document.getElementById('preview')
        });

        scanner.addListener('scan', function(qrCode) {
            sendBarcode(qrCode);
        });

        Instascan.Camera.getCameras().then(function(cameras) {
            if (cameras.length > 0) {
                scanner.start(cameras[0]);
            } else {
                alert('لم يتم العثور على كاميرات. يُرجى توصيل كاميرا.');
            }
        }).catch(function(e) {
            console.error(e);
            alert('خطأ في الوصول إلى الكاميرا: ' + e);
        });

        function sendBarcode(qrCode) {
            $.ajax({
                url: '{{ route("QrAttendance") }}',
                method: 'POST',
                data: {
                    qrCode: qrCode
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#message').text(response.message).css('color', 'green').fadeIn();
                    document.getElementById('success-sound').play(); // Play success sound

                    setTimeout(() => {
                        $('#message').fadeOut();
                    }, 3000);
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON?.message || 'Failed to save QR Code!';
                    $('#message').text(errorMessage).css('color', 'red').fadeIn();
                    document.getElementById('error-sound').play(); // Play error sound

                    setTimeout(() => {
                        $('#message').fadeOut();
                    }, 3000);
                }
            });
        }
    </script>




    @endif
</body>

</html>