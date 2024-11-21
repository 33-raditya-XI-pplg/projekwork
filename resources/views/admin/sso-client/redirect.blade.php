<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div>
            <div id="typing-dots" class="mt-2 text-center" style="font-size: 20px">Redirecting<span id="dots">...</span></div>
        </div>
    </div>
    <script>
        const authorizeUrl = "{!! $url !!}";
        const authenticationUri = "{!! $authenticationUri !!}";

        // Animasi typing ...
        setInterval(() => {
            const dots = document.getElementById("dots");
            dots.textContent = dots.textContent.length < 3 ? dots.textContent + "." : "";
        }, 500);

        // Kirim permintaan AJAX ke halaman otorisasi
        fetch(authorizeUrl, { method: "GET", credentials: "include" })
            .then(response => {
                window.location.href = authenticationUri;
            })
            .catch(error => {
                window.location.href = authenticationUri;
            });
    </script>
</body>
</html>

