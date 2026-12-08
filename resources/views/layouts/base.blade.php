<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · ANB Real Estate</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ANB brand colours (from the Logo & Brand Guide) */
        :root {
            --navy: #0E1E3A;
            --gold: #C9A267;
            --gold-light: #E6CE9A;
            --ivory: #F7F4EE;
            --white: #FFFFFF;
            --line: rgba(14, 30, 58, 0.14);
            --muted: rgba(14, 30, 58, 0.62);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body { margin: 0; height: 100%; }

        body {
            font-family: "Montserrat", system-ui, sans-serif;
            font-weight: 500;
            font-size: 15px;
            line-height: 1.55;
            color: var(--navy);
            background: var(--ivory);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 { font-weight: 700; margin: 0; letter-spacing: -0.01em; }
        a { color: inherit; }

        /* Wordmark: three letters standing on one gold ground line, gold "n" */
        .wordmark {
            display: inline-flex;
            flex-direction: column;
            line-height: 1;
        }
        .wordmark .letters {
            font-weight: 700;
            letter-spacing: -0.02em;
            padding: 0 0.08em 0.12em;
            border-bottom: 0.07em solid var(--gold);
        }
        .wordmark .letters span { color: var(--gold); }
        .wordmark .tag {
            font-weight: 500;
            font-size: 0.24em;
            letter-spacing: 0.42em;
            text-transform: uppercase;
            margin-top: 0.7em;
            opacity: 0.85;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font: inherit;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.04em;
            border: 0;
            border-radius: 6px;
            padding: 13px 22px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color .15s ease;
        }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-gold:hover { background: var(--gold-light); }
    </style>
    @stack('styles')
</head>
<body>
    @yield('body')
</body>
</html>
