<?php
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Рецепт не найден</title>
    <link rel="stylesheet" href="assets/css/404.css">
</head>
<body>
    <div class="container">
        <h1>Ой-ой! Рецепт не найден</h1>
        <p class="subtitle">Вы ищете рецепт, но он, похоже, убежал на кухню к соседу…</p>
        <p>Мы не знаем, куда подевался этот рецепт — но точно знаем: <strong>никто не уйдёт голодным!</strong></p>
        <a href="/" class="btn">Вернуться на главную</a>
        <p style="margin-top: 30px; color: #8b5a2b;">
            Если вы всё же знаете, куда пропал рецепт — <a href="mailto:nomnom@recepty.ru" style="color: var(--accent-orange);">напишите нам!</a>
        </p>
    </div>
</body>
</html>