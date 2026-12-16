<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Collection Trend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#0284C7',
                            sky: '#38BDF8',
                            red: '#EF4444',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    @php
        $currentName = $user->name ?? session('user_name', 'User');
        $currentEmail = $user->email ?? session('user_email', '');
        $rawAvatar = trim((string) ($user->avatar ?? session('user_avatar') ?? ''));

        $resolveAvatarUrl = function (?string $path): ?string {
            $p = trim((string) ($path ?? ''));
            if ($p === '') {
                return null;
            }
            if (
                str_starts_with($p, 'http://') ||
                str_starts_with($p, 'https://') ||
                str_starts_with($p, 'data:image/')
            ) {
                return $p;
            }
            $clean = ltrim($p, '/');
            if (str_starts_with($clean, 'storage/')) {
                return asset($clean);
            }
            return asset('storage/' . $clean);
        };

        $fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($currentName) . '&background=ffffff&color=0284C7&bold=true&size=160';
        $avatarUrl = $resolveAvatarUrl($rawAvatar) ?: $fallbackAvatar;
        $homeUrl = \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/');
    @endphp

    <!-- Top Bar -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 md:h-20 flex items-center justify-between">
            <a href="{{ $homeUrl }}" class="text-2xl font-serif italic font-extrabold text-gray-900 flex items-center gap-1.5">
                <span class="text-brand-blue">Collection</span>
                <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded">Trend</span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ $homeUrl }}" class="text-xs font-bold text-gray-600 hover:text-brand-blue flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to Home</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-500 hover:underline">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-sky-500 to-brand-blue text-white p-6 sm:p-8 rounded-3xl shadow-lg">
            <div class="flex items-center gap-4">
                <img id="bannerAvatarImg"
                    src="{{ $avatarUrl }}"
                    data-fallback="{{ $fallbackAvatar }}"
                    onerror="this.onerror=null; this.src=this.dataset.fallback;"
                    alt="{{ $currentName }}"
                    class="w-16 h-16 rounded-full object-cover border-2 border-white shadow bg-white shrink-0">
                <div>
                    <p class="text-xs uppercase tracking-wider text-sky-100 font-bold">My Account</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $currentName }}</h1>
                    <p class="text-xs text-sky-100 mt-0.5">{{ $currentEmail }}</p>
                </div>
            </div>
            <a href="{{ route('shop') }}" class="inline-flex items-center justify-center gap-2 bg-white text-gray-900 text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-yellow-300 transition shadow">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Go Shopping</span>
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="clientAvatarError" class="hidden mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-sm"></i>
            <span id="clientAvatarErrorText"></span>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-900 pb-4 mb-6 border-b border-gray-100 flex items-center gap-2">
                <i class="fa-solid fa-user-pen text-brand-blue"></i>
                <span>កែប្រែព័ត៌មានផ្ទាល់ខ្លួន (Edit Personal Information)</span>
            </h2>

            <form id="accountUpdateForm" action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Profile Photo Upload -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-gray-50 border border-gray-200/80">
                    <div class="relative w-20 h-20 shrink-0">
                        <img id="previewAvatar"
                            src="{{ $avatarUrl }}"
                            data-fallback="{{ $fallbackAvatar }}"
                            onerror="this.onerror=null; this.src=this.dataset.fallback;"
                            alt="Profile Photo"
                            class="w-20 h-20 rounded-full object-cover border-2 border-brand-blue shadow-sm bg-white">
                    </div>

                    <div class="space-y-1.5 flex-1">
                        <label for="avatar" class="block text-xs font-bold text-gray-800 uppercase">
                            រូបភាពគណនី / Profile Photo
                        </label>
                        <p class="text-xs text-gray-500">គាំទ្រ JPG, JPEG, PNG, WEBP (ទំហំមិនលើស 2MB)</p>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp"
                                onchange="previewUploadedAvatar(event)"
                                class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-blue file:text-white hover:file:bg-sky-600 cursor-pointer">
                        </div>
                        <p id="selectedAvatarFileName" class="text-[11px] font-semibold text-brand-blue hidden"></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                            ឈ្មោះគណនី / Full Name <span class="text-brand-red">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $currentName) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                            អ៊ីមែល / Email Address <span class="text-brand-red">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $currentEmail) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-3">
                        ប្តូរពាក្យសម្ងាត់ថ្មី (ទុកទំនេរ បើមិនចង់ប្តូរ)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                                New Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                                Confirm New Password
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <a href="{{ $homeUrl }}" class="px-5 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-7 py-3 rounded-xl bg-brand-blue hover:bg-sky-600 text-white text-xs font-extrabold uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        const HOME_PAGE_URL = @json($homeUrl);

        function showAvatarAlert(msg) {
            const box = document.getElementById('clientAvatarError');
            const txt = document.getElementById('clientAvatarErrorText');
            if (!box || !txt) return;
            txt.textContent = msg;
            box.classList.remove('hidden');
        }

        function hideAvatarAlert() {
            document.getElementById('clientAvatarError')?.classList.add('hidden');
        }

        function previewUploadedAvatar(event) {
            const input = event.target;
            const file = input.files && input.files[0] ? input.files[0] : null;
            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                showAvatarAlert('សូមជ្រើសរើសរូបភាពប្រភេទ JPG, JPEG, PNG ឬ WEBP ប៉ុណ្ណោះ។');
                input.value = '';
                return;
            }

            const maxBytes = 2 * 1024 * 1024;
            if (file.size > maxBytes) {
                showAvatarAlert('ទំហំរូបភាពធំជាង 2MB។ សូមជ្រើសរើសរូបភាពដែលតូចជាង 2MB។');
                input.value = '';
                return;
            }

            hideAvatarAlert();
            const fileLabel = document.getElementById('selectedAvatarFileName');
            if (fileLabel) {
                fileLabel.textContent = `បានជ្រើសរើស៖ ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                fileLabel.classList.remove('hidden');
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const resultUrl = e.target && e.target.result ? e.target.result : '';
                if (!resultUrl) return;
                const preview = document.getElementById('previewAvatar');
                const banner = document.getElementById('bannerAvatarImg');
                if (preview) preview.src = resultUrl;
                if (banner) banner.src = resultUrl;
            };
            reader.readAsDataURL(file);
        }

        // បញ្ជូន form ហើយបើ server មិន redirect ដោយផ្ទាល់ នឹងនាំទៅ Home Page បន្ទាប់ពីរក្សាទុក
        document.getElementById('accountUpdateForm')?.addEventListener('submit', async function(e) {
            if (!window.fetch || !window.FormData) return;
            e.preventDefault();

            hideAvatarAlert();
            const form = e.currentTarget;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> <span>Saving...</span>';
            }

            try {
                const response = await fetch(form.action, {
                    method: form.method || 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json, text/html'
                    },
                    credentials: 'same-origin'
                });

                if (response.ok) {
                    window.location.href = HOME_PAGE_URL;
                    return;
                }

                const contentType = response.headers.get('content-type') || '';
                if (contentType.includes('application/json')) {
                    const data = await response.json();
                    const firstErr = data?.errors
                        ? Object.values(data.errors).flat()[0]
                        : (data?.message || 'មិនអាចរក្សាទុកព័ត៌មានបានទេ។');
                    showAvatarAlert(firstErr);
                } else {
                    window.location.href = HOME_PAGE_URL;
                    return;
                }
            } catch (err) {
                showAvatarAlert('មានបញ្ហាបណ្តាញពេលរក្សាទុក។ សូមព្យាយាមម្តងទៀត។');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            }
        });
    </script>
</body>
</html>