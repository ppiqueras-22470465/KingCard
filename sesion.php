<?php
// Configuración común de seguridad: la cargan todas las páginas antes que nada.

// No enseñar errores internos (rutas, consultas) al visitante
ini_set('display_errors', '0');

// Cookie de sesión: JavaScript no puede leerla (HttpOnly) y otras webs no la envían (SameSite)
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Token anti-CSRF: cada formulario lo envía y se comprueba que coincide con el de la sesión
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrfValido(): bool
{
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

// Lee un campo del formulario como texto; si mandan otra cosa (por ejemplo un array) lo trata como vacío
function campo(string $nombre): string
{
    $valor = $_POST[$nombre] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

// Campo de contraseña con el botón del ojito para verla u ocultarla.
// El JavaScript va en el onclick del botón, así no hace falta un archivo .js aparte.
function campoPassword(string $atributos = ''): string
{
    return <<<HTML
    <div class="con-ojo">
        <input id="password" name="password" type="password" required $atributos>
        <button type="button" class="ojo" aria-label="Mostrar contraseña" aria-pressed="false"
            onclick="const campo = this.previousElementSibling, ver = campo.type === 'password';
                     campo.type = ver ? 'text' : 'password';
                     this.setAttribute('aria-pressed', ver);
                     this.setAttribute('aria-label', ver ? 'Ocultar contraseña' : 'Mostrar contraseña');
                     campo.focus();">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle class="pupila" cx="12" cy="12" r="3"/>
                <line class="tachado" x1="4" y1="4" x2="20" y2="20"/>
            </svg>
        </button>
    </div>
    HTML;
}
