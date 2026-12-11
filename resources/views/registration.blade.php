<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Snaply</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --ivory: #FFF8E7;
            --ivory-deep: #F3E7C9;
            --ink: #14213D;
            --ink-soft: #55608A;
            --blue: #2D4FD6;
            --blue-soft: #C9D6FF;
            --apricot: #FFB58A;
            --error: #B42318;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(60rem 40rem at 85% 10%, rgba(201, 214, 255, .55), transparent 60%),
                var(--ivory);
            color: var(--ink);
            font-family: "DM Sans", system-ui, sans-serif;
        }

        .layout {
            width: 100%;
            max-width: 980px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 56px;
        }

        /* ---------- Left: the polaroid stack (the one memorable thing) ---------- */
        .showcase { position: relative; height: 440px; }

        .polaroid {
            position: absolute;
            width: 230px;
            padding: 12px 12px 44px;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 18px 40px -16px rgba(20, 33, 61, .35);
            transform: translate(var(--px, 0), var(--py, 0)) rotate(var(--r));
            transition: transform .25s ease-out;
            animation: drop .9s cubic-bezier(.2, .9, .3, 1.2) both;
        }
        .polaroid .photo { height: 210px; border-radius: 3px; position: relative; overflow: hidden; }
        .polaroid .photo::before {            /* sun */
            content: ""; position: absolute; width: 46px; height: 46px; border-radius: 50%;
            top: 28px; right: 34px; background: var(--apricot);
        }
        .polaroid .photo::after {             /* hills */
            content: ""; position: absolute; left: -20%; right: -20%; bottom: -40%; height: 70%;
            border-radius: 50% 50% 0 0; background: rgba(255, 255, 255, .35);
        }
        .p1 { --r: -9deg; left: 0;    top: 30px;  animation-delay: .05s; z-index: 1; }
        .p2 { --r: 5deg;  left: 130px; top: 0;    animation-delay: .2s;  z-index: 2; }
        .p3 { --r: -2deg; left: 60px;  top: 190px; animation-delay: .35s; z-index: 3; }
        .p1 .photo { background: linear-gradient(160deg, #7C99F5, var(--blue)); }
        .p2 .photo { background: linear-gradient(160deg, var(--blue-soft), #8FA8F2); }
        .p3 .photo { background: linear-gradient(160deg, #FFD9BF, var(--apricot)); }
        .p3 .photo::before { background: #fff; }

        @keyframes drop {
            from { opacity: 0; transform: translateY(-40px) rotate(calc(var(--r) - 8deg)); }
        }

        .tagline {
            position: absolute; left: 0; bottom: 0;
            font-family: "Bricolage Grotesque", sans-serif;
            font-weight: 800; font-size: clamp(1.6rem, 3vw, 2.2rem);
            line-height: 1.05; letter-spacing: -.02em; max-width: 14ch;
        }

        /* ---------- Right: the form card ---------- */
        .card {
            background: rgba(255, 255, 255, .55);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--ivory-deep);
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: 0 30px 60px -30px rgba(45, 79, 214, .35);
        }
        .brand { font-family: "Bricolage Grotesque", sans-serif; font-weight: 800; color: var(--blue); font-size: 1.1rem; }
        h1 { font-family: "Bricolage Grotesque", sans-serif; font-weight: 800; font-size: 1.9rem; letter-spacing: -.02em; margin: 14px 0 6px; }
        .sub { color: var(--ink-soft); font-size: .95rem; margin-bottom: 26px; }

        .success {
            background: var(--blue-soft); color: var(--ink);
            border-radius: 12px; padding: 12px 14px; margin-bottom: 20px; font-size: .92rem;
        }

        /* floating-label fields */
        .field { position: relative; margin-bottom: 18px; }
        .field input {
            width: 100%; padding: 22px 16px 8px;
            font: inherit; color: var(--ink);
            background: var(--ivory);
            border: 1.5px solid var(--ivory-deep);
            border-radius: 14px; outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .field label {
            position: absolute; left: 16px; top: 16px;
            color: var(--ink-soft); pointer-events: none;
            transition: transform .2s ease, font-size .2s ease, color .2s;
            transform-origin: left top;
        }
        .field input:focus + label,
        .field input:not(:placeholder-shown) + label {
            transform: translateY(-9px); font-size: .74rem;
        }
        .field input:focus {
            border-color: var(--blue); background: #fff;
            box-shadow: 0 0 0 4px rgba(45, 79, 214, .14);
        }
        .field input:focus + label { color: var(--blue); }
        .field.has-error input { border-color: var(--error); }
        .error { display: block; color: var(--error); font-size: .82rem; margin: 6px 4px 0; }

        .toggle {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            background: none; border: 0; color: var(--blue); font: inherit; font-size: .85rem;
            font-weight: 600; cursor: pointer; padding: 6px 8px; border-radius: 8px;
        }
        .toggle:focus-visible { outline: 2px solid var(--blue); }

        /* button with a sweep of apricot on hover */
        .btn {
            position: relative; overflow: hidden; width: 100%; margin-top: 6px;
            padding: 15px; border: 0; border-radius: 14px; cursor: pointer;
            background: var(--blue); color: var(--ivory);
            font: inherit; font-weight: 600; font-size: 1rem;
            transition: transform .2s, box-shadow .2s;
        }
        .btn::before {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(100deg, transparent 30%, rgba(255, 181, 138, .55) 50%, transparent 70%);
            transform: translateX(-110%); transition: transform .6s ease;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 14px 24px -12px rgba(45, 79, 214, .6); }
        .btn:hover::before { transform: translateX(110%); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid var(--apricot); outline-offset: 3px; }
        .btn span { position: relative; }

        .alt { text-align: center; margin-top: 22px; font-size: .92rem; color: var(--ink-soft); }
        .alt a { color: var(--blue); font-weight: 600; text-decoration: none; }
        .alt a:hover { text-decoration: underline; }

        /* ---------- Responsive + reduced motion ---------- */
        @media (max-width: 820px) {
            .layout { grid-template-columns: 1fr; gap: 0; max-width: 440px; }
            .showcase { display: none; }
            .card { padding: 32px 24px; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body>
    <main class="layout">

        <section class="showcase" aria-hidden="true">
            <div class="polaroid p1"><div class="photo"></div></div>
            <div class="polaroid p2"><div class="photo"></div></div>
            <div class="polaroid p3"><div class="photo"></div></div>
            <p class="tagline">Post a picture. Keep it yours.</p>
        </section>

        <section class="card">
            <span class="brand">Sicnorp</span>
            <h1>Create your account</h1>
            <p class="sub">It takes under a minute.</p>

            @if(session('success'))
                <div class="success" role="status">{{ session('success') }}</div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" novalidate>
                @csrf

                <div class="field @error('fullname') has-error @enderror">
                    <input type="text" id="fullname" name="fullname" placeholder=" "
                           value="{{ old('fullname') }}" autocomplete="name" required>
                    <label for="fullname">Full name</label>
                    @error('fullname') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field @error('email') has-error @enderror">
                    <input type="email" id="email" name="email" placeholder=" "
                           value="{{ old('email') }}" autocomplete="email" required>
                    <label for="email">Email</label>
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field @error('phoneno') has-error @enderror">
                    <input type="tel" id="phoneno" name="phoneno" placeholder=" "
                           value="{{ old('phoneno') }}" inputmode="numeric" maxlength="10"
                           autocomplete="tel-national" required>
                    <label for="phoneno">Phone number</label>
                    @error('phoneno') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="field @error('password') has-error @enderror">
                    <input type="password" id="password" name="password" placeholder=" "
                           autocomplete="new-password" required>
                    <label for="password">Password</label>
                    <button type="button" class="toggle" id="toggle" aria-label="Show password">Show</button>
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn"><span>Register</span></button>
            </form>

            {{-- Swap href for route('login') once your login route exists --}}
            <p class="alt">Already have an account? <a href="#">Log in</a></p>
        </section>

    </main>

    <script>
        // Show / hide password
        const pw = document.getElementById('password');
        const toggle = document.getElementById('toggle');
        toggle.addEventListener('click', () => {
            const hidden = pw.type === 'password';
            pw.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Hide' : 'Show';
            toggle.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');
        });

        // Polaroids drift gently with the mouse (skipped if reduced motion is on)
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const cards = document.querySelectorAll('.polaroid');
            window.addEventListener('pointermove', (e) => {
                const x = (e.clientX / innerWidth - 0.5) * 2;
                const y = (e.clientY / innerHeight - 0.5) * 2;
                cards.forEach((c, i) => {
                    const depth = (i + 1) * 6;
                    c.style.setProperty('--px', `${x * depth}px`);
                    c.style.setProperty('--py', `${y * depth}px`);
                });
            });
        }
    </script>
</body>
</html>