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
                        Créez votre compte
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Rejoignez BuyNow dès aujourd'hui
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nom -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nom complet
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user text-gray-400"></i>
                            </div>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   autocomplete="name"
                                   placeholder="Jean Dupont"
                                   class="block w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#003857] focus:border-[#003857] transition">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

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
                                   autocomplete="new-password"
                                   placeholder="8 caractères minimum"
                                   oninput="checkPasswordStrength(this.value)"
                                   class="block w-full pl-11 pr-11 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#003857] focus:border-[#003857] transition">
                            <button type="button"
                                    onclick="const input = this.parentElement.querySelector('input'); input.type = input.type === 'password' ? 'text' : 'password'; this.querySelector('i').classList.toggle('fa-eye'); this.querySelector('i').classList.toggle('fa-eye-slash');"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        <!-- Indicateur de force du mot de passe -->
                        <div class="mt-2 flex gap-1.5" id="strength-bars">
                            <div class="h-1 flex-1 rounded-full bg-gray-200 transition-colors" id="bar-1"></div>
                            <div class="h-1 flex-1 rounded-full bg-gray-200 transition-colors" id="bar-2"></div>
                            <div class="h-1 flex-1 rounded-full bg-gray-200 transition-colors" id="bar-3"></div>
                            <div class="h-1 flex-1 rounded-full bg-gray-200 transition-colors" id="bar-4"></div>
                        </div>
                        <p class="mt-1.5 text-xs text-gray-400" id="strength-label">
                            Utilisez au moins 8 caractères
                        </p>

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Confirmer le mot de passe
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input id="password_confirmation"
                                   type="password"
                                   name="password_confirmation"
                                   required
                                   autocomplete="new-password"
                                   placeholder="••••••••"
                                   class="block w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#003857] focus:border-[#003857] transition">
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Bouton d'inscription -->
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-[#003857] text-white text-sm font-semibold rounded-lg hover:bg-[#00263d] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#003857] transition">
                        <i class="fa-solid fa-user-plus"></i>
                        Créer mon compte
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

                    <!-- Lien connexion -->
                    <p class="text-center text-sm text-gray-600">
                        Déjà un compte ?
                        <a href="{{ route('login') }}" class="font-semibold text-[#003857] hover:underline">
                            Connectez-vous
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

    <script>
        function checkPasswordStrength(password) {
            const bars = [
                document.getElementById('bar-1'),
                document.getElementById('bar-2'),
                document.getElementById('bar-3'),
                document.getElementById('bar-4'),
            ];
            const label = document.getElementById('strength-label');

            let score = 0;
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
            if (/[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) score++;

            const colors = ['bg-gray-200', 'bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
            const labels = ['Utilisez au moins 8 caractères', 'Faible', 'Moyen', 'Bon', 'Excellent'];

            bars.forEach((bar, index) => {
                bar.className = 'h-1 flex-1 rounded-full transition-colors ' + (index < score ? colors[score] : 'bg-gray-200');
            });

            label.textContent = password.length === 0 ? 'Utilisez au moins 8 caractères' : labels[score];
            label.className = 'mt-1.5 text-xs ' + (score === 0 ? 'text-gray-400' : score <= 1 ? 'text-red-500' : score === 2 ? 'text-orange-500' : score === 3 ? 'text-yellow-600' : 'text-green-600');
        }
    </script>
</x-guest-layout>