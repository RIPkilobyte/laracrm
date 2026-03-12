<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь</title>
    <style>
        body { margin: 0; font-family: sans-serif; background: transparent; }
        .widget-container { max-width: 400px; padding: 20px; background: #f9f9f9; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        button:disabled { opacity: 0.5; }
        .error { color: red; font-size: 0.9em; margin-top: 5px; }
        .success { color: green; }
    </style>
</head>
<body>
    <div class="widget-container">
        <h3>Обратная связь</h3>
        <form id="feedbackForm" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="name">Имя *</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон * (в формате +7xxxxxxxxxx)</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email">
            </div>
            <div class="form-group">
                <label for="subject">Тема *</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
                <label for="message">Сообщение *</label>
                <textarea id="message" name="message" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label for="files">Файлы (jpg, png, pdf, до 2МБ)</label>
                <input type="file" id="files" name="files[]" multiple accept=".jpg,.jpeg,.png,.pdf">
            </div>
            <button type="submit" id="submitBtn">Отправить</button>
        </form>
        <div id="responseMessage"></div>
    </div>

    <script>
        document.getElementById('feedbackForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = document.getElementById('submitBtn');
            const responseDiv = document.getElementById('responseMessage');

            submitBtn.disabled = true;
            responseDiv.innerHTML = '';

            try {
                const response = await fetch('/api/tickets', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();
                if (response.ok) {
                    responseDiv.innerHTML = '<p class="success">Заявка успешно отправлена!</p>';
                    this.reset();
                } else {
                    const errors = data.errors ? Object.values(data.errors).flat().join('<br>') : data.error;
                    responseDiv.innerHTML = `<p class="error">${errors}</p>`;
                }
            } catch (error) {
                responseDiv.innerHTML = '<p class="error">Ошибка сети. Попробуйте позже.</p>';
            } finally {
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>
