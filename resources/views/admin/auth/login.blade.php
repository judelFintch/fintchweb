<div class="flex min-h-screen flex-col bg-blue-700 px-5 py-10">
  <main class="m-auto w-full max-w-md rounded-2xl bg-white p-8 sm:p-10">
    <x-logo />
    <h1 class="mt-8 text-3xl font-bold text-gray-900">Connexion</h1>
    <p class="mt-2 text-base md:text-base">Accédez aux demandes de devis.</p>

    <form wire:submit.prevent="login" class="mt-8 space-y-6" novalidate>
      <x-field name="email" label="Email" type="email" required autocomplete="username" />
      <x-field name="password" label="Mot de passe" type="password" required autocomplete="current-password" />
      <label class="flex min-h-[44px] items-center gap-3 text-base text-gray-800">
        <input wire:model="remember" type="checkbox" class="h-5 w-5 accent-blue-700">
        Se souvenir de moi
      </label>
      <button type="submit" class="btn btn-blue w-full" wire:loading.attr="disabled" wire:target="login">Se connecter</button>
    </form>
    <a href="/" class="link mt-8 inline-block">Retour au site</a>
  </main>
</div>
