
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Log for Runner</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101211;
            color: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
        }

        .logo span {
            color: #c4f04d;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #c4f04d;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-primary {
            background: #c4f04d;
            color: #101211;
        }

        .btn-outline {
            border: 1px solid #555;
            color: white;
        }

        .hero {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            align-items: center;
            min-height: 570px;
            gap: 40px;
        }

        .hero-text h1 {
            font-size: clamp(42px, 6vw, 76px);
            line-height: 1.05;
            margin: 20px 0;
        }

        .hero-text h1 span {
            color: #c4f04d;
        }

        .hero-text p {
            color: #aaa;
            font-size: 17px;
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 30px;
        }

        .tag {
            color: #c4f04d;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .hero-card {
            background: #1b1f1c;
            border: 1px solid #303630;
            padding: 30px;
            border-radius: 18px;
        }

        .card-title {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .distance {
            font-size: 52px;
            font-weight: bold;
        }

        .distance span {
            color: #c4f04d;
            font-size: 20px;
        }

        .chart {
            display: flex;
            align-items: end;
            gap: 12px;
            height: 180px;
            padding: 20px 0;
            margin-top: 20px;
        }

        .bar {
            flex: 1;
            background: #c4f04d;
            border-radius: 5px 5px 0 0;
            opacity: 0.85;
        }

        .bar:nth-child(even) {
            background: #657a39;
        }

        .chart-labels {
            display: flex;
            justify-content: space-between;
            color: #777;
            font-size: 12px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 40px 0 70px;
        }

        .stat-item {
            padding: 25px;
            background: #1b1f1c;
            border: 1px solid #303630;
            border-radius: 12px;
        }

        .stat-item h2 {
            color: #c4f04d;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .stat-item p {
            color: #888;
            font-size: 14px;
        }

        .section-title {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .section-description {
            color: #999;
            line-height: 1.7;
            max-width: 600px;
        }

        .features {
            padding: 40px 0 100px;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .feature-card {
            padding: 25px;
            background: #1b1f1c;
            border: 1px solid #303630;
            border-radius: 12px;
        }

        .feature-card .icon {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #999;
            font-size: 14px;
            line-height: 1.7;
        }

        footer {
            border-top: 1px solid #303630;
            padding: 25px 0;
            color: #777;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .nav-links {
                gap: 12px;
            }

            .nav-links .menu {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 50px 0;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }

            .hero-text h1 {
                font-size: 48px;
            }
        }
    </style>
</head>

<body>

    <header class="container">
        <nav class="navbar">
            <div class="logo">
                RUN<span>LOG</span>
            </div>

            <div class="nav-links">
                <a class="menu" href="#home">Home</a>
                <a class="menu" href="#features">Features</a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}">Login</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                Register
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </nav>
    </header>

    <main>
        <section class="hero container" id="home">

            <div class="hero-text">
                <div class="tag">RUN. TRACK. IMPROVE.</div>

                <h1>
                    Every Run<br>
                    <span>Counts.</span>
                </h1>

                <p>
                    Catat setiap langkah, pantau perkembangan latihan,
                    dan capai target lari kamu. Bangun konsistensi
                    menuju pelari yang lebih baik.
                </p>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Mulai Perjalanan →
                </a>

                <a href="{{ route('login') }}" class="btn btn-outline">
                    Login
                </a>
            </div>

            <div class="hero-card">
                <div class="card-title">
                    WEEKLY RUNNING OVERVIEW
                </div>

                <div class="distance">
                    42.8 <span>KM</span>
                </div>

                <p style="color:#999; margin-top:8px;">
                    Total jarak minggu ini
                </p>

                <div class="chart">
                    <div class="bar" style="height:40%"></div>
                    <div class="bar" style="height:70%"></div>
                    <div class="bar" style="height:50%"></div>
                    <div class="bar" style="height:90%"></div>
                    <div class="bar" style="height:60%"></div>
                    <div class="bar" style="height:100%"></div>
                    <div class="bar" style="height:75%"></div>
                </div>

                <div class="chart-labels">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                    <span>Sun</span>
                </div>
            </div>

        </section>

        <section class="container stats">
            <div class="stat-item">
                <h2>Track</h2>
                <p>Catat setiap aktivitas lari</p>
            </div>

            <div class="stat-item">
                <h2>Plan</h2>
                <p>Rencanakan latihan mingguan</p>
            </div>

            <div class="stat-item">
                <h2>Improve</h2>
                <p>Evaluasi progres performa</p>
            </div>
        </section>

        <section class="features container" id="features">
            <div class="tag">YOUR RUNNING JOURNEY</div>

            <h2 class="section-title">
                Everything you need to run better.
            </h2>

            <p class="section-description">
                Satu tempat untuk merencanakan latihan, mencatat aktivitas,
                dan melihat perkembangan performa lari kamu.
            </p>

            <div class="feature-grid">

                <div class="feature-card">
                    <div class="icon">🏃</div>
                    <h3>Training Log</h3>
                    <p>
                        Simpan jarak, durasi, pace, kalori, dan
                        catatan dari setiap latihan lari.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="icon">📅</div>
                    <h3>Training Schedule</h3>
                    <p>
                        Buat jadwal latihan mingguan seperti Easy Run,
                        Tempo, Interval, dan Long Run.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="icon">📈</div>
                    <h3>Running Statistics</h3>
                    <p>
                        Pantau total jarak, frekuensi latihan,
                        dan perkembangan performa lari.
                    </p>
                </div>

            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            TRAINING LOG FOR RUNNER © {{ date('Y') }}
            — Built for runners.
        </div>
    </footer>

</body>
</html>
