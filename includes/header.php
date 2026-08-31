<header class="sticky top-0 z-50 bg-brand-gradient" x-data="navMenu()">

    <div class="mx-auto flex max-w-[1180px] items-center justify-between gap-6 px-6 py-4">

        <a href="/" class="flex items-center gap-2.5">
            <span class="font-display text-xl font-extrabold tracking-wide text-white">INSSEL</span>
            <span
                class="border-l border-white/35 pl-2 text-[0.55rem] uppercase leading-tight tracking-wide text-blue-100">
                Technology<br>Support Services
            </span>
        </a>

        <!-- Menu Navegação Corrigido -->
        <nav class="items-center gap-8 md:flex md:flex-row md:static md:bg-transparent md:p-0"
            :class="open ? 'flex flex-col items-start gap-4 absolute left-0 right-0 top-full bg-brand-indigo px-6 py-6' : 'hidden md:flex'">
            <a href="/" class="relative font-semibold text-[0.95rem] text-white">
                Home<span class="absolute -bottom-2 left-0 right-0 h-0.5 rounded bg-brand-orange"></span>
            </a>

            <a href="quem-somos.php" class="relative font-semibold text-[0.95rem] text-white/85 hover:text-white">
                Quem Somos
            </a>
            <a href="servicos.php" class="relative font-semibold text-[0.95rem] text-white/85 hover:text-white">
                Serviços
            </a>

            <a href="planos.php" class="relative font-semibold text-[0.95rem] text-white/85 hover:text-white">
                Planos
            </a>

            <a href="contato.php" class="relative font-semibold text-[0.95rem] text-white/85 hover:text-white">
                Contato
            </a>

            <a href="contato.php"
                class="items-center justify-center gap-2 rounded-full bg-brand-blue-light px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-blue lg:hidden">
                Área do Cliente
            </a>
        </nav>

        <div class="flex items-center gap-4">
            <a href="contato.php"
                class="hidden items-center justify-center gap-2 rounded-full bg-brand-blue-light px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-blue md:inline-flex">
                Área do Cliente
            </a>

            <button class="relative h-6 w-8 md:hidden" :aria-expanded="open.toString()" @click="toggle()"
                aria-label="Abrir menu">
                <span class="absolute left-0 right-0 top-0 h-0.5 rounded bg-white transition-all duration-300"
                    :class="open ? 'translate-y-[12px] rotate-45' : ''"></span>
                <span class="absolute left-0 right-0 top-[10px] h-0.5 rounded bg-white transition-all duration-300"
                    :class="open ? 'opacity-0' : ''"></span>
                <span class="absolute bottom-0 left-0 right-0 h-0.5 rounded bg-white transition-all duration-300"
                    :class="open ? '-translate-y-[9px] -rotate-45' : ''"></span>
            </button>
        </div>
    </div>
</header>