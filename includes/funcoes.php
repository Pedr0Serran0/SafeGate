<?php
// Escapar texto antes de o mostrar no HTML (protege contra XSS)
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function redirecionar(string $caminho): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($caminho, '/'));
    exit;
}