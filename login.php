<?php
session_start();
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if (login($email, $senha)) {
        header('Location: /index.php');
        exit;
    } else {
        $erro = 'E-mail ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Empreiteira Jundiaí</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #111110;
            --surface: #1a1a18;
            --border: #2c2c29;
            --border2: #383835;
            --text: #e8e6e0;
            --text2: #a0a09a;
            --text3: #5a5a55;
            --accent: #e8c44b;
            --accent-hover: #f0d060;
            --accent-dim: rgba(232,196,75,0.10);
            --danger: #d95f5f;
            --danger-dim: rgba(217,95,95,0.10);
            --radius: 6px;
            --font: 'DM Sans', sans-serif;
            --mono: 'DM Mono', monospace;
        }
        html, body { height: 100%; }
        body { font-family: var(--font); background: var(--bg); color: var(--text); display: flex; align-items: center; justify-content: center; min-height: 100vh; }

        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-logo .badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--accent);
            font-family: var(--mono);
            background: rgba(232,196,75,0.08);
            border: 1px solid rgba(232,196,75,0.18);
            padding: 4px 10px;
            border-radius: 20px;
            margin-bottom: 14px;
        }

        .login-logo h1 {
            font-size: 22px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }

        .login-logo p {
            font-size: 13px;
            color: var(--text3);
            font-style: italic;
        }

        .login-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 32px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 16px;
        }

        label {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text2);
            letter-spacing: 0.03em;
        }

        input {
            background: var(--bg);
            border: 1px solid var(--border2);
            border-radius: var(--radius);
            padding: 10px 12px;
            color: var(--text);
            font-family: var(--font);
            font-size: 14px;
            outline: none;
            width: 100%;
            transition: border-color 0.12s, box-shadow 0.12s;
        }

        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-dim);
        }

        .btn-login {
            width: 100%;
            padding: 11px;
            background: var(--accent);
            color: #111;
            border: none;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            font-family: var(--font);
            cursor: pointer;
            transition: background 0.12s;
            margin-top: 6px;
        }

        .btn-login:hover { background: var(--accent-hover); }

        .alert-error {
            background: var(--danger-dim);
            border: 1px solid rgba(217,95,95,0.25);
            color: var(--danger);
            padding: 10px 14px;
            border-radius: var(--radius);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .login-hint {
            margin-top: 20px;
            padding: 12px;
            background: rgba(232,196,75,0.04);
            border: 1px solid rgba(232,196,75,0.10);
            border-radius: var(--radius);
            font-size: 11.5px;
            color: var(--text3);
            font-family: var(--mono);
        }

        .login-hint strong { color: var(--text2); }

        .divider { height: 1px; background: var(--border); margin: 20px 0; }

        .copyright {
            text-align: center;
            margin-top: 24px;
            font-size: 11.5px;
            color: var(--text3);
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-logo">
        <div class="badge">Sistema ERP</div>
        <h1>Empreiteira Jundiaí</h1>
        <p>Sua família sonha. A gente constrói.</p>
    </div>

    <div class="login-card">
        <?php if ($erro): ?>
        <div class="alert-error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="admin@construtora.com" required autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn-login">Entrar no sistema</button>
        </form>

        <div class="login-hint">
            <strong>Acesso padrão:</strong><br>
            admin@construtora.com / admin123
        </div>
    </div>

    <div class="copyright">
        CNPJ 36.146.602/0001-07 · Jundiaí / SP
    </div>
</div>
</body>
</html>
