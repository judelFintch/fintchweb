{{-- Bouton WhatsApp flottant --}}
<a href="{{ whatsapp_url() }}" class="fab-whatsapp" aria-label="{{ __('Écrire sur WhatsApp') }}"><x-whatsapp-icon class="h-7 w-7" /></a>

{{-- Bouton retour en haut --}}
<button id="back-to-top"
        class="fab-top"
        onclick="window.scrollTo({top:0,behavior:'smooth'})"
        title="{{ __('Retour en haut') }}"
        aria-label="{{ __('Retour en haut') }}">
  <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
  </svg>
</button>

<script>
  (() => {
    const btn = document.getElementById('back-to-top');
    window.addEventListener('scroll', () => {
      btn.classList.toggle('visible', window.scrollY > 400);
    }, { passive: true });
  })();
</script>
