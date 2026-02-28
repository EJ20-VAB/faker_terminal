<?php
// PHPで現在のシステム情報を取得
$server_info = $_SERVER['SERVER_SOFTWARE'] ?? 'Apache/2.4.x (Win64)';
$php_ver = PHP_VERSION;
$current_time = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TERMINAL_OVERRIDE_V3</title>
    <style>
        body {
            background-color: #050505;
            color: #00ff41; /* マトリックス・グリーン */
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
            padding: 20px;
            overflow: hidden;
            text-shadow: 0 0 8px rgba(0, 255, 65, 0.6); /* 文字を少し光らせる */
        }

        #terminal {
            height: 92vh;
            overflow-y: hidden; /* スクロールバーを隠す */
            line-height: 1.5;
            font-size: 14px;
        }

        .line { margin-bottom: 2px; opacity: 0.9; }
        .cmd { color: #ffffff; font-weight: bold; border-bottom: 1px solid #222; margin-bottom: 10px; display: inline-block; }
        .error { color: #ff0033; font-weight: bold; text-shadow: 0 0 10px #ff0000; }
        .success { color: #00e5ff; }
        .highlight { color: #ffff00; }

        .cursor {
            display: inline-block;
            width: 8px;
            height: 1.2em;
            background-color: #00ff41;
            animation: blink 0.6s infinite;
            vertical-align: middle;
            margin-left: 5px;
        }

        @keyframes blink { 50% { opacity: 0; } }
    </style>
</head>
<body>

<div id="terminal">
    <div class="line cmd">>> BOOTING HYPER-V KERNEL [<?php echo $current_time; ?>]</div>
    <div class="line">CORE_REL: PHP/<?php echo $php_ver; ?></div>
    <div class="line">ENV_ID: <?php echo $server_info; ?></div>
    <div class="line">STATUS: 20 NODES MANAGED BY ROOT-USER...</div>
    <hr style="border:0; border-top:1px solid #113311; margin: 10px 0;">
</div>
<span class="cursor"></span>

<script>
    const terminal = document.getElementById('terminal');
    
    // ループさせるログのリスト
    const baseLogs = [
        "> Initializing stealth_protocol.py...",
        "> Scanning network for vulnerabilities...",
        "> Connection established: 192.168.10.##",
        "> Injecting SQL payload... [SUCCESS]",
        "> Brute forcing admin credentials...",
        "> Accessing restricted sector 7G...",
        "> WARNING: Firewall packet inspection detected.",
        "> Shifting to proxy server: 45.79.###.###",
        "> Data packet [ID: 2026-X] intercepted.",
        "> Syncing with automation_module.exe...",
        "> STATUS: 20 threads active. Load balanced.",
        "> Downloading metadata... 24%... 67%... 100%",
        "> [ALERT] Intrusion Detection System bypassed.",
        "> Cleaning logs: /var/log/secure [ERASED]",
        "> System check: OK. Waiting for next command..."
    ];

    let index = 0;
    const MAX_LINES = 50; // 画面内に表示する最大行数

    function addLog() {
        // インデックスが最後まで行ったら0に戻す（無限ループ）
        if (index >= baseLogs.length) {
            index = 0;
        }

        const line = document.createElement('div');
        line.className = 'line';
        
        let content = baseLogs[index];

        // --- 演出用の加工 ---
        // シャープ記号をランダムな数字に置き換えて動的に文字列を作成
        content = content.replace(/#/g, () => Math.floor(Math.random() * 10));
        
        // 特定の単語に色をつける
        if (content.includes('WARNING') || content.includes('ALERT')) line.className += ' error'; // 警告やアラートは赤色に
        if (content.includes('SUCCESS') || content.includes('OK')) line.className += ' success'; // 成功やOKはシアン色に
        if (content.includes('20 threads')) line.className += ' highlight'; // 特定のフレーズを黄色に

        line.textContent = content;
        terminal.appendChild(line);

        // --- 古い行を消してブラウザの負荷を抑える ---
        if (terminal.childNodes.length > MAX_LINES) {
            terminal.removeChild(terminal.firstChild);
        }

        // 自動スクロール
        terminal.scrollTop = terminal.scrollHeight;

        index++;
        
        // ログが出る速度をランダムにする（0.1秒〜0.8秒の間）
        const delay = Math.random() * 700 + 100;
        setTimeout(addLog, delay);
    }

    // 1秒後に開始
    setTimeout(addLog, 1000);
</script>

</body>
</html>