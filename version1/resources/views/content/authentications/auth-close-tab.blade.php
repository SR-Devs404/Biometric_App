<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Closing Tab...</title>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            setTimeout(() => {
                window.close();
            }, 1000);

            // If the tab does not close, show a message
            setTimeout(() => {
                document.getElementById("close-message").style.display = "block";
            }, 2000);
        });
    </script>
</head>
<body>
    <p id="close-message" style="display:none; text-align: center;">
        If this tab does not close automatically, please close it manually.
    </p>
</body>
</html>
