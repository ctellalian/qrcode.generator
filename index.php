<?php
$token = $_SERVER['QUERY_STRING'] ?? '';
$token = urldecode($token);
$token = strtolower($token);
$token = preg_replace('/[^a-z0-9]/', '', $token);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>NOVAE - QR Code</title>
    <script src="qrcode.min.js"></script>
    <style>
        body {
            margin: 0 auto;
            text-align: center;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 15px;
            cursor: pointer;
        }

        #qrcode {
            margin: 20px auto;
            width: 300px;
        }

        #qrtext {
            width: 90%;
            text-align: center;
            line-height: 30px;
            font-size: 16px;
        }

        #qrcode img,
        #qrcode canvas {
            display: block;
            margin: 0 auto;
        }
    </style>
</head>
<body>



<div id="qrcode"></div>

<input type="text" id="qrtext" value="">

<?php if($token==""){ ?>
<button id="generateUrl">Générer une URL aléatoire</button>
<?php } ?>

<script>
    const input = document.getElementById('qrtext');
    const qrContainer = document.getElementById('qrcode');
    const button = document.getElementById('generateUrl');

    const baseUrl = 'https://preprod.novae-group.com/demo/winglish/?';

    function generateRandomString(length) {
        const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        let result = '';
        for (let i = 0; i < length; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    function generateQrCode(text) {
        qrContainer.innerHTML = '';
        new QRCode(qrContainer, {
            text: text,
            width: 300,
            height: 300
        });
    }
	
	<?php if($token==""){ ?>
		
    // Génération automatique quand on tape
    input.addEventListener('input', function () {
        if (input.value.trim() !== '') {
            generateQrCode(input.value);
        } else {
            qrContainer.innerHTML = '';
        }
    });

    // Bouton : génération URL + QR Code
    button.addEventListener('click', function () {
        const randomValue = generateRandomString(8);
        const fullUrl = baseUrl + randomValue;
        input.value = fullUrl;
        generateQrCode(fullUrl);
    });
	
	<?php }else{ ?>
(function () {
        const randomValue = '<?php echo $token; ?>';
        const fullUrl = baseUrl + randomValue;
        input.value = fullUrl;
        generateQrCode(fullUrl);
    })();
	<?php
		}
	?>
	
</script>

</body>
</html>
