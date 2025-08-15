<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>0000000</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <form id="contactForm">
        <label for="name">Nombre:</label>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Correo Electrónico:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="phone">Teléfono:</label>
        <input type="text" id="phone" name="phone" required><br><br>

        <label for="subject">Asunto:</label>
        <input type="text" id="subject" name="subject" required><br><br>

        <label for="message">Mensaje:</label>
        <textarea id="message" name="message" required></textarea><br><br>

        <button type="button" id="sendButton">Enviar</button>
    </form>

    <div id="response" style="margin-top: 20px; color: green;"></div>
    <div id="error" style="margin-top: 20px; color: red;"></div>

    <script>
        document.getElementById('sendButton').addEventListener('click', function () {
            const formData = new FormData();
            formData.append('name', document.getElementById('name').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('phone', document.getElementById('phone').value);
            formData.append('subject', document.getElementById('subject').value);
            formData.append('message', document.getElementById('message').value);

            axios.post('api/contact', formData)
                .then(response => {
                    document.getElementById('response').innerText = response.data.success || 'OK';
                    document.getElementById('error').innerText = '';
                })
                .catch(error => {
                    if (error.response && error.response.data.errors) {
                        document.getElementById('error').innerText = error.response.data.errors.join(', ');
                    } else {
                        document.getElementById('error').innerText = 'NO';
                    }
                    document.getElementById('response').innerText = '';
                });
        });
    </script>
</body>
</html>