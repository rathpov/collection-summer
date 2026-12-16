<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Collection Trend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4 font-sans text-gray-900 antialiased">

    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 max-w-md w-full relative shadow-xl border border-gray-100">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="text-xl font-serif italic font-extrabold tracking-tight text-sky-600 inline-flex items-center gap-1.5 mb-2">
                <span>Collection</span>
                <span class="text-gray-800 font-sans font-black tracking-widest text-[10px] uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
            </a>
            <h2 class="text-2xl font-serif italic font-extrabold text-gray-900 mt-1">Sign In</h2>
            <p class="text-xs text-gray-500 mt-1">Enter your email and password to sign in.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3 space-y-1">
                @foreach ($errors->all() as $error)
                    <p><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3">
                <i class="fa-solid fa-circle-exclamation mr-1"></i>{{ session('error') }}
            </div>
        @endif

        @if (session('status'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="loginEmail" class="block text-xs font-bold text-gray-700 mb-1">EMAIL ADDRESS</label>
                <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="off" placeholder="name@example.com"
                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-sky-500 transition">
            </div>

            <div>
                <label for="loginPassword" class="block text-xs font-bold text-gray-700 mb-1">PASSWORD</label>
                <div class="relative">
                    <input id="loginPassword" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                        class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 pr-10 text-xs outline-none focus:ring-2 focus:ring-sky-500 transition">
                    <button type="button" id="toggleLoginPass" aria-label="Toggle password visibility"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-red-500 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-lg hover:bg-red-600 transition">
                Sign In
            </button>
        </form>

        <div class="mt-5 text-center space-y-2">
            @if (\Illuminate\Support\Facades\Route::has('signup'))
                <p class="text-xs text-gray-500">
                    Don't have an account?
                    <a href="{{ route('signup') }}" class="text-sky-600 font-bold hover:underline">Create Account</a>
                </p>
            @endif
            <div>
                <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:underline">← Back to Home</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('toggleLoginPass')?.addEventListener('click', function () {
            const input = document.getElementById('loginPassword');
            const icon = this.querySelector('i');
            if (!input) return;
            const isPass = input.type === 'password';
            input.type = isPass ? 'text' : 'password';
            if (icon) {
                icon.classList.toggle('fa-eye', !isPass);
                icon.classList.toggle('fa-eye-slash', isPass);
            }
        });
    </script>
</body>
</html>
