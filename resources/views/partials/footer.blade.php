@php $localePrefix = app()->getLocale() === 'en' ? '/en' : ''; @endphp
<footer class="bg-gray-950 text-white overflow-hidden">
  <div class="mx-auto md:max-w-5xl lg:max-w-7xl px-5 sm:px-10 md:px-12 lg:px-4 xl:px-1">

    {{-- Top --}}
    <div class="py-16 border-b border-white/10 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-10">
      <div class="col-span-2 lg:col-span-2">
        <a href="{{ $localePrefix ?: '/' }}" class="flex items-center gap-2.5 font-bold text-white text-lg mb-5">
          <div class="relative w-6 h-8">
            <span class="absolute inset-y-0 w-1.5 rounded-lg bg-blue-500"></span>
            <span class="absolute top-0 inset-x-0 h-1.5 rounded-lg bg-purple-500"></span>
            <span class="absolute top-1/2 inset-x-1.5 h-1.5 bg-white rounded-lg"></span>
          </div>
          Fintch Web
        </a>
        <p class="text-white/70 text-sm leading-relaxed max-w-xs mb-6">
          Nous concevons des solutions numériques modernes, performantes et sécurisées pour propulser votre business.
        </p>
      </div>

      <div>
        <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Entreprise</h4>
        <ul class="space-y-3 text-white/70 text-sm">
          <li><a href="{{ $localePrefix }}/#qualite" class="hover:text-white transition-colors duration-200">Qualité</a></li>
          <li><a href="{{ $localePrefix }}/portfolio" class="hover:text-white transition-colors duration-200">Réalisations</a></li>
          <li><a href="{{ $localePrefix }}/#services" class="hover:text-white transition-colors duration-200">Services</a></li>
          <li><a href="{{ $localePrefix }}/blog" class="hover:text-white transition-colors duration-200">Blog</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Services</h4>
        <ul class="space-y-3 text-white/70 text-sm">
          <li><a href="{{ $localePrefix }}/services/site-web" class="hover:text-white transition-colors duration-200">Web Design</a></li>
          <li><a href="{{ $localePrefix }}/services/logiciel-metier" class="hover:text-white transition-colors duration-200">Développement web</a></li>
          <li><a href="{{ $localePrefix }}/services/logiciel-metier" class="hover:text-white transition-colors duration-200">Applications mobiles</a></li>
          <li><a href="{{ $localePrefix }}/services/emails-professionnels" class="hover:text-white transition-colors duration-200">Emails professionnels</a></li>
          <li><a href="{{ $localePrefix }}/services/cloud-microsoft-365" class="hover:text-white transition-colors duration-200">Cloud & Microsoft 365</a></li>
          <li><a href="{{ $localePrefix }}/services/maintenance" class="hover:text-white transition-colors duration-200">Maintenance et sécurité</a></li>
          <li><a href="{{ $localePrefix }}/services/ecommerce" class="hover:text-white transition-colors duration-200">E-commerce</a></li>
          <li><a href="{{ $localePrefix }}/services/cameras-surveillance" class="hover:text-white transition-colors duration-200">Caméras de surveillance</a></li>
        </ul>
      </div>

      <div>
        <h4 class="font-semibold text-white mb-5 text-sm uppercase tracking-wider">Contact</h4>
        <ul class="space-y-3 text-white/70 text-sm">
          <li>
            <a href="mailto:judel@fintchweb.com" class="hover:text-white transition-colors duration-200 flex items-start gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 flex-shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
            judel@fintchweb.com
            </a>
          </li>
          <li><a href="https://wa.me/243976938094?text=Bonjour%2C%20je%20souhaite%20un%20devis%20pour%20mon%20projet." class="hover:text-white transition-colors duration-200 flex items-start gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 flex-shrink-0 text-green-400" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326z"/></svg>
            WhatsApp
          </a></li>
          <li class="flex items-start gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mt-0.5 flex-shrink-0 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Réponse sous 24h
          </li>
        </ul>
      </div>
    </div>

    {{-- Bottom --}}
    <div class="py-6 flex flex-wrap justify-between items-center gap-4 text-white/70 text-sm">
      <p class="text-white/70 text-sm md:text-sm">Copyright &copy; <span id="year"></span> Fintch Web. Tous droits réservés.</p>
    </div>
  </div>
</footer>
