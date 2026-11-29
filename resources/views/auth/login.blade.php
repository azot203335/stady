<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="login" :value="__('login')" />
            <x-text-input id="email" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
            <!-- Капча-пазл -->
<div class="mt-4">
    <x-input-label value="Соберите пазл (кликните по двум частям, чтобы поменять их местами)" />
    <input type="hidden" name="captcha_order" id="captcha_order">
    <div id="puzzle-grid" class="grid grid-cols-2 gap-1 w-48 mt-2"></div>
    <x-input-error :messages="$errors->get('captcha_order')" class="mt-2" />
</div>

<script>
    const grid = document.getElementById('puzzle-grid');
    const orderInput = document.getElementById('captcha_order');
    let pieces = [1, 2, 3, 4];

    // Перемешиваем, пока порядок не перестанет быть правильным
    do {
        pieces.sort(() => Math.random() - 0.5);
    } while (pieces.join(',') === '1,2,3,4');

    let selectedIndex = null;

    function renderPuzzle() {
        grid.innerHTML = '';
        orderInput.value = pieces.join(',');

        pieces.forEach((num, index) => {
            const img = document.createElement('img');
            img.src = `/images/captcha/${num}.svg`; // на экзамене поменяй .svg на .png/.jpg
            img.className = 'w-24 h-24 cursor-pointer border-2 ' +
                (selectedIndex === index ? 'border-blue-600 scale-95' : 'border-gray-300');

            img.addEventListener('click', () => {
                if (selectedIndex === null) {
                    selectedIndex = index;
                } else {
                    [pieces[selectedIndex], pieces[index]] = [pieces[index], pieces[selectedIndex]];
                    selectedIndex = null;
                }
                renderPuzzle();
            });

            grid.appendChild(img);
        });
    }

    renderPuzzle();
</script>
        </div>
    </form>
</x-guest-layout>
