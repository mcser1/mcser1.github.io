<?php
ini_set('session.gc_maxlifetime', 3600);
session_start();

// --- SET YOUR SECURE PASSWORD HERE ---
$PASSWORD = "Abc658188";
$SETTINGS_FILE = 'settings.json';

$defaults = [
    "motd" => "7B8T Java Anarchy — No rules, pure chaos.",
    "showJson" => false,
    "pingIp" => "analyzing-actively.tun.ply.gg",
    "pingPort" => "25565",
    "displayIp" => "analyzing-actively.tun.ply.gg",
    "displayPort" => "25565",
    "themeColor" => "#f59e0b",
    "pingDelay" => 30000,
    "discordLink" => "https://discord.gg/yw8MnhbgHm",
    "rulesText" => "01. No rules — it's anarchy. Play at your own risk.",
    "maintenanceMode" => false
];

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Login
if (isset($_POST['password'])) {
    if (hash_equals($PASSWORD, $_POST['password'])) {
        session_regenerate_id(true);
        $_SESSION['logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "ACCESS DENIED // INVALID PASSWORD";
    }
}

// Save Settings
if (isset($_POST['update_settings']) && isset($_SESSION['logged_in'])) {
    $newSettings = [
        "motd" => trim($_POST['motd'] ?? ""),
        "showJson" => isset($_POST['showJson']),
        "pingIp" => trim($_POST['pingIp'] ?? $defaults['pingIp']),
        "pingPort" => trim($_POST['pingPort'] ?? $defaults['pingPort']),
        "displayIp" => trim($_POST['displayIp'] ?? $defaults['displayIp']),
        "displayPort" => trim($_POST['displayPort'] ?? $defaults['displayPort']),
        "themeColor" => preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['themeColor'] ?? '') ? $_POST['themeColor'] : '#f59e0b',
        "pingDelay" => max(5000, (int)($_POST['pingDelay'] ?? 30000)),
        "discordLink" => trim($_POST['discordLink'] ?? $defaults['discordLink']),
        "rulesText" => trim($_POST['rulesText'] ?? ""),
        "maintenanceMode" => isset($_POST['maintenanceMode'])
    ];
    file_put_contents($SETTINGS_FILE, json_encode($newSettings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    $success = "CONFIG SAVED TO settings.json";
}

// Load current settings
$loaded = is_file($SETTINGS_FILE) ? json_decode(file_get_contents($SETTINGS_FILE), true) : null;
$s = is_array($loaded) ? array_merge($defaults, $loaded) : $defaults;
$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>7B8T // ADMIN</title>
    <style>
        :root {
            --bg: #080808;
            --surface: #111111;
            --border: #2a2a2a;
            --text: #eaeaea;
            --muted: #777777;
            --accent: <?= $e($s['themeColor']) ?>;
            --danger: #ef4444;
            --ok: #22c55e;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            min-height: 100vh;
            line-height: 1.5;
            background-image: linear-gradient(to right, #141414 1px, transparent 1px),
                              linear-gradient(to bottom, #141414 1px, transparent 1px);
            background-size: 32px 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        ::selection { background: var(--accent); color: #000; }

        .login-box {
            width: 100%;
            max-width: 380px;
            background: var(--surface);
            border: 2px solid var(--text);
        }

        .container {
            width: 100%;
            max-width: 820px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            margin-bottom: 1.25rem;
        }

        .panel-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 1rem;
            border-bottom: 1px solid var(--border);
            background: #0d0d0d;
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .panel-body { padding: 1.25rem; }

        header {
            border-bottom: 2px solid var(--text);
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 1rem;
        }

        header h1 {
            font-size: 2rem;
            font-weight: 900;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        header .sub {
            color: var(--accent);
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            margin-top: 0.35rem;
            text-transform: uppercase;
        }

        .header-actions {
            display: flex;
            gap: 0.5rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 640px) {
            .grid-2 { grid-template-columns: 1fr; }
        }

        .field { margin-bottom: 1rem; }
        .field:last-child { margin-bottom: 0; }

        label {
            display: block;
            font-size: 0.68rem;
            color: var(--muted);
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }

        input[type="text"],
        input[type="password"],
        input[type="number"],
        textarea {
            width: 100%;
            background: #070707;
            border: 1px solid var(--border);
            color: var(--text);
            font-family: inherit;
            font-size: 0.85rem;
            padding: 0.65rem 0.75rem;
            outline: none;
            transition: border-color 0.12s;
        }

        input:focus, textarea:focus {
            border-color: var(--accent);
        }

        input[type="color"] {
            width: 100%;
            height: 38px;
            background: #070707;
            border: 1px solid var(--border);
            padding: 2px;
            cursor: pointer;
        }

        .hint {
            font-size: 0.68rem;
            color: var(--muted);
            margin-top: 0.3rem;
        }

        .btn {
            display: inline-block;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-family: inherit;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.65rem 1rem;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.12s;
        }

        .btn:hover { border-color: var(--text); background: #1a1a1a; }

        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: #000;
            width: 100%;
            padding: 0.9rem;
            font-size: 0.85rem;
        }

        .btn-accent:hover { background: #fff; border-color: #fff; color: #000; }

        .btn-danger {
            border-color: var(--danger);
            color: var(--danger);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: #000;
        }

        .alert {
            padding: 0.75rem 1rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            margin-bottom: 1.25rem;
            border: 1px solid;
        }

        .alert-ok { border-color: var(--ok); color: var(--ok); background: rgba(34, 197, 94, 0.08); }
        .alert-err { border-color: var(--danger); color: var(--danger); background: rgba(239, 68, 68, 0.08); }

        .toggle-card {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.9rem;
            border: 1px solid var(--border);
            background: #0a0a0a;
            cursor: pointer;
        }

        .toggle-card input[type="checkbox"] {
            margin-top: 0.2rem;
            width: 16px;
            height: 16px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        .toggle-card.danger-toggle {
            border-color: rgba(239, 68, 68, 0.45);
        }

        .toggle-card.danger-toggle input[type="checkbox"] {
            accent-color: var(--danger);
        }

        .toggle-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text);
        }

        .toggle-desc {
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 0.2rem;
        }
    </style>
</head>
<body>

<?php if (!isset($_SESSION['logged_in'])): ?>
    <div class="login-box">
        <div class="panel-bar">
            <span>// 7B8T AUTH</span>
            <span>ADMIN.PHP</span>
        </div>
        <div class="panel-body">
            <h1 style="font-size: 2rem; font-weight: 900; margin-bottom: 0.25rem;">7B8T</h1>
            <p style="font-size: 0.72rem; color: var(--muted); letter-spacing: 0.14em; margin-bottom: 1.5rem;">RESTRICTED ACCESS</p>

            <?php if (isset($error)): ?>
                <div class="alert alert-err"><?= $e($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required autofocus>
                </div>
                <button type="submit" class="btn btn-accent">Authenticate &rarr;</button>
            </form>
        </div>
    </div>

<?php else: ?>
    <div class="container">
        <header>
            <div>
                <h1>7B8T // ADMIN</h1>
                <div class="sub">Live Server Config</div>
            </div>
            <div class="header-actions">
                <a href="index.html" target="_blank" class="btn">[ View Site ]</a>
                <a href="?logout=true" class="btn btn-danger">Logout</a>
            </div>
        </header>

        <?php if (isset($success)): ?>
            <div class="alert alert-ok">[OK] <?= $e($success) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="grid-2">
                <div class="panel">
                    <div class="panel-bar"><span>// Server Connection</span><span>JAVA</span></div>
                    <div class="panel-body">
                        <div class="grid-2">
                            <div class="field">
                                <label>Display IP</label>
                                <input type="text" name="displayIp" value="<?= $e($s['displayIp']) ?>">
                            </div>
                            <div class="field">
                                <label>Display Port</label>
                                <input type="text" name="displayPort" value="<?= $e($s['displayPort']) ?>">
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="field">
                                <label>Ping Target IP</label>
                                <input type="text" name="pingIp" value="<?= $e($s['pingIp']) ?>">
                            </div>
                            <div class="field">
                                <label>Ping Target Port</label>
                                <input type="text" name="pingPort" value="<?= $e($s['pingPort']) ?>">
                            </div>
                        </div>
                        <div class="field">
                            <label>Ping Refresh Delay (ms)</label>
                            <input type="number" name="pingDelay" min="5000" step="1000" value="<?= $e($s['pingDelay']) ?>">
                            <div class="hint">30000 = 30s &bull; Minimum 5000ms</div>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-bar"><span>// Theme & Flags</span></div>
                    <div class="panel-body">
                        <div class="field">
                            <label>Accent Color</label>
                            <input type="color" name="themeColor" value="<?= $e($s['themeColor']) ?>">
                        </div>

                        <div class="field">
                            <label class="toggle-card">
                                <input type="checkbox" name="showJson" <?= $s['showJson'] ? 'checked' : '' ?>>
                                <div>
                                    <div class="toggle-title">Show Raw API JSON</div>
                                    <div class="toggle-desc">Displays collapsible mcsrvstat.us output on index.</div>
                                </div>
                            </label>
                        </div>

                        <div class="field">
                            <label class="toggle-card danger-toggle">
                                <input type="checkbox" name="maintenanceMode" <?= $s['maintenanceMode'] ? 'checked' : '' ?>>
                                <div>
                                    <div class="toggle-title" style="color: var(--danger);">Maintenance Mode</div>
                                    <div class="toggle-desc">Locks index page and shows offline notice.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-bar"><span>// Content & Links</span></div>
                <div class="panel-body">
                    <div class="field">
                        <label>MOTD / Subtitle</label>
                        <input type="text" name="motd" value="<?= $e($s['motd']) ?>" placeholder="Optional banner text below header">
                    </div>
                    <div class="field">
                        <label>Discord Invite Link</label>
                        <input type="text" name="discordLink" value="<?= $e($s['discordLink']) ?>">
                    </div>
                    <div class="field">
                        <label>Server Rules (One per line)</label>
                        <textarea name="rulesText" rows="4"><?= $e($s['rulesText']) ?></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" name="update_settings" class="btn btn-accent">Save Configuration &rarr;</button>
        </form>
    </div>
<?php endif; ?>

</body>
</html>
