<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
</head>
<body>
    <p>Opening authorization page...</p>
    <script>
        const authorizeUrl = "{!! $url !!}";
        const authenticationUri = "{!! $authenticationUri !!}";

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
