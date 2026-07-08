<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">

        <!-- Décoration d'arrière-plan discrète -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-[#003857]/5 rounded-full -translate-x-1/3 -translate-y-1/3"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#003857]/5 rounded-full translate-x-1/3 translate-y-1/3"></div>

        <div class="max-w-md w-full relative z-10">
            <!-- Carte principale -->
            <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl border border-gray-100">

                <!-- En-tête -->
                <div class="text-center mb-8">
                    <img src="{{ asset('images/logo.png') }}" alt="BuyNow" class="mx-auto h-16 w-auto mb-5">
                    <h2 class="text-2xl font-bold text-gray-900">
                        Connexion à votre compte
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Ravi de vous revoir sur BuyNow
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Adresse email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-gray-400"></i>
                            </div>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="vous@exemple.com"
                                   class="block w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#003857] focus:border-[#003857] transition">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="block w-full pl-11 pr-11 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#003857] focus:border-[#003857] transition"
                                   x-data="{ show: false }"
                                   :type="show ? 'text' : 'password'">
                            <button type="button"
                                    x-data="{}"
                                    onclick="const input = this.parentElement.querySelector('input'); input.type = input.type === 'password' ? 'text' : 'password'; this.querySelector('i').classList.toggle('fa-eye'); this.querySelector('i').classList.toggle('fa-eye-slash');"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me + Mot de passe oublié -->
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#003857] shadow-sm focus:ring-[#003857]" name="remember">
                            <span class="ms-2 text-sm text-gray-600">Se souvenir de moi</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-medium text-[#003857] hover:underline" href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <!-- Bouton de connexion -->
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-[#003857] text-white text-sm font-semibold rounded-lg hover:bg-[#00263d] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#003857] transition">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Se connecter
                    </button>

                    <!-- Séparateur -->
                    <div class="relative py-2">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-3 bg-white text-gray-400">ou</span>
                        </div>
                    </div>

                    <!-- Lien inscription -->
                    <p class="text-center text-sm text-gray-600">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" class="font-semibold text-[#003857] hover:underline">
                            Créer un compte
                        </a>
                    </p>
                </form>
            </div>

            <!-- Retour à l'accueil -->
            <p class="text-center mt-6 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[#003857] transition">
                    <i class="fa-solid fa-arrow-left mr-1.5"></i>Retour à l'accueil
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>