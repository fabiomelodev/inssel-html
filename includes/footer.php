<footer class="bg-brand-ink pt-16 text-gray-400">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="grid grid-cols-1 gap-10 border-b border-white/10 pb-10 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <span class="font-display text-xl font-extrabold text-white">INSSEL</span>
                <p class="mt-3.5 max-w-[32ch] text-sm">Suporte técnico e infraestrutura de TI para pequenas e médias
                    empresas
                    de Mogi das Cruzes e região desde 2014.</p>
                <div class="mt-5 flex gap-3">
                    <a href="#" aria-label="Facebook"
                        class="grid h-9 w-9 place-items-center rounded-full border border-white/25 transition hover:bg-brand-violet hover:border-brand-violet">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="h-4 w-4">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                    </a>
                    <a href="#" aria-label="Instagram"
                        class="grid h-9 w-9 place-items-center rounded-full border border-white/25 transition hover:bg-brand-violet hover:border-brand-violet">
                        <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="h-4 w-4">
                            <rect x="2" y="2" width="20" height="20" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <line x1="17.5" y1="6.5" x2="17.5" y2="6.5" />
                        </svg>
                    </a>
                </div>
            </div>
            <div>
                <h4 class="mb-4 font-display text-base font-bold text-white">Menu</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="quem-somos.php" class="hover:text-white">Quem Somos</a></li>
                    <li><a href="servicos.php" class="hover:text-white">Serviços</a></li>
                    <li><a href="planos.php" class="hover:text-white">Planos</a></li>
                    <li><a href="contato.php" class="hover:text-white">Contato</a></li>
                </ul>
            </div>
            <div>
                <h4 class="mb-4 font-display text-base font-bold text-white">Contatos</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="mailto:contato@inssel.com.br" class="hover:text-white">contato@inssel.com.br</a></li>
                    <li><a href="tel:+551199999999" class="hover:text-white">(11) 99999-9999</a></li>
                    <li><a href="tel:+551199999998" class="hover:text-white">(11) 99999-9998</a></li>
                </ul>
            </div>

            <div class="col-span-full">
                <a class="flex lg:justify-end text-sm" href="https://singletemas.com.br" target="_blank"
                    rel="noreferrer noopener">
                    Desenvolvido por Single Temas
                </a>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2.5 py-5 text-[0.82rem]">
            <span>Copyright © Inssel — Todos os direitos reservados. 2014 | <?php echo date('Y'); ?></span>
            <a href="#" class="hover:text-white">Política de Privacidade</a>
        </div>
    </div>
</footer>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://unpkg.com/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/app.js" defer></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('navMenu', () => ({
            open: false,
            toggle() {
                this.open = !this.open;
            },
            close() {
                this.open = false;
            }
        }));
    });
</script>