<?php include('includes/base-start.php'); ?>

<section class="relative overflow-hidden bg-brand-gradient pt-16 pb-20 lg:pb-44 text-white">
  <div class="relative z-10 mx-auto max-w-[1180px] px-6 text-center">
    <h1 class="font-display text-[clamp(2rem,4vw,2.9rem)] font-bold text-white">Contato</h1>
    <p class="font-semibold text-blue-100"><a href="index.html" class="hover:text-white">Home</a> · Contato</p>
  </div>
  <svg class="bottom-0 left-0 absolute block w-full" viewBox="0 0 1440 110" fill="#ffffff"
    xmlns="http://www.w3.org/2000/svg">
    <path d="M0,64 C240,120 480,0 720,32 C960,64 1200,120 1440,64 L1440,120 L0,120 Z" />
  </svg>
</section>

<section class="py-22" x-data="contactForm()">
  <div class="mx-auto max-w-[1180px] px-6">
    <div class="mx-auto mb-12 max-w-xl text-center">
      <span class="mb-2.5 block font-display text-sm font-bold text-brand-orange-dark">PREENCHA O FORMULÁRIO</span>
      <h2 class="font-display text-[clamp(1.7rem,3vw,2.35rem)] font-bold text-brand-ink">Entre em Contato</h2>
      <p class="text-brand-gray">Responda algumas perguntas rápidas e nossa equipe retorna com uma solução para o seu
        caso.</p>
    </div>

    <form class="mx-auto max-w-[820px]" @submit.prevent="submit()" novalidate>
      <template x-if="submitted">
        <div class="mb-5.5 rounded-xl border border-green-200 bg-green-50 px-5 py-4 font-semibold text-green-700"
          role="status">Mensagem enviada! Nossa equipe entrará em contato em breve.</div>
      </template>

      <div class="grid grid-cols-1 gap-4.5 md:grid-cols-2">
        <div class="flex flex-col gap-1.5">
          <label for="nome" class="text-[0.85rem] font-semibold text-brand-ink">Nome</label>
          <input id="nome" type="text" x-model="fields.nome" placeholder="Como podemos te chamar?"
            class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12"
            :class="errors.nome ? 'border-red-400' : ''">
          <span class="min-h-[1em] text-[0.78rem] text-red-500" x-text="errors.nome"></span>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="email" class="text-[0.85rem] font-semibold text-brand-ink">Seu melhor e-mail</label>
          <input id="email" type="email" x-model="fields.email" placeholder="voce@empresa.com.br"
            class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12"
            :class="errors.email ? 'border-red-400' : ''">
          <span class="min-h-[1em] text-[0.78rem] text-red-500" x-text="errors.email"></span>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="telefone" class="text-[0.85rem] font-semibold text-brand-ink">Telefone ou WhatsApp com DDD</label>
          <input id="telefone" type="tel" x-model="fields.telefone" placeholder="(11) 99999-9999"
            class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12"
            :class="errors.telefone ? 'border-red-400' : ''">
          <span class="min-h-[1em] text-[0.78rem] text-red-500" x-text="errors.telefone"></span>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="empresa" class="text-[0.85rem] font-semibold text-brand-ink">Nome da sua empresa</label>
          <input id="empresa" type="text" x-model="fields.empresa" placeholder="Opcional"
            class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12">
        </div>
      </div>

      <div class="mt-4.5 flex flex-col gap-1.5">
        <label for="assunto" class="text-[0.85rem] font-semibold text-brand-ink">Assunto</label>
        <input id="assunto" type="text" x-model="fields.assunto" placeholder="Sobre o que você quer falar?"
          class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12">
      </div>

      <div class="mt-4.5 flex flex-col gap-1.5">
        <label for="mensagem" class="text-[0.85rem] font-semibold text-brand-ink">Mensagem</label>
        <textarea id="mensagem" x-model="fields.mensagem" placeholder="Conte um pouco sobre o que sua empresa precisa"
          rows="5"
          class="w-full rounded-xl border-2 border-brand-line px-4 py-3.5 text-[0.95rem] text-brand-ink transition focus:border-brand-violet focus:outline-none focus:ring-4 focus:ring-brand-violet/12 resize-y"
          :class="errors.mensagem ? 'border-red-400' : ''"></textarea>
        <span class="min-h-[1em] text-[0.78rem] text-red-500" x-text="errors.mensagem"></span>
      </div>

      <div class="mt-6.5 mb-6.5">
        <span class="mb-2.5 block text-[0.92rem] font-bold text-brand-ink">Quero que entrem em contato por:</span>
        <div class="flex flex-wrap gap-5.5">
          <label class="flex cursor-pointer items-center gap-2 text-[0.92rem] text-brand-inkmuted">
            <input type="radio" name="preferencia" value="whatsapp" x-model="fields.preferencia"
              class="h-4.25 w-4.25 accent-brand-violet"> WhatsApp
          </label>
          <label class="flex cursor-pointer items-center gap-2 text-[0.92rem] text-brand-inkmuted">
            <input type="radio" name="preferencia" value="email" x-model="fields.preferencia"
              class="h-4.25 w-4.25 accent-brand-violet"> E-mail
          </label>
          <label class="flex cursor-pointer items-center gap-2 text-[0.92rem] text-brand-inkmuted">
            <input type="radio" name="preferencia" value="ligacao" x-model="fields.preferencia"
              class="h-4.25 w-4.25 accent-brand-violet"> Por ligação
          </label>
        </div>
      </div>

      <p class="text-center">
        <button type="submit"
          class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-violet px-7 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-violet-dark disabled:opacity-60"
          :disabled="sending">
          Enviar
          <!-- <span x-show="!sending">Enviar</span>
          <span x-show="sending" x-cloak>Enviando…</span> -->
        </button>
      </p>
    </form>
  </div>
</section>

<section class="bg-brand-mist py-16">
  <div class="mx-auto max-w-[1180px] px-6">
    <div class="grid grid-cols-1 items-start gap-10 md:grid-cols-[1.2fr_1fr]">
      <div class="overflow-hidden rounded-2xl border border-brand-line">
        <iframe title="Localização da Inssel em Mogi das Cruzes" loading="lazy" class="h-85 w-full border-0"
          src="https://www.google.com/maps?q=Avenida+Jap%C3%A3o,753+Mogi+das+Cruzes+SP&output=embed"></iframe>
      </div>
      <div>
        <h3 class="font-display text-lg font-bold text-brand-ink">Informações de contato</h3>
        <div class="mt-4 flex items-start gap-3">
          <span class="grid h-9.5 w-9.5 flex-none place-items-center rounded-lg bg-white"><svg viewBox="0 0 24 24"
              fill="none" stroke="#6656E0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="h-4.5 w-4.5">
              <path d="M3 8l9 6 9-6" />
              <rect x="3" y="5" width="18" height="14" rx="2" />
            </svg></span>
          <div><strong class="block text-[0.95rem] text-brand-ink">E-mail</strong><span
              class="text-[0.9rem] text-brand-gray">contato@inssel.com.br</span></div>
        </div>
        <div class="mt-4 flex items-start gap-3">
          <span class="grid h-9.5 w-9.5 flex-none place-items-center rounded-lg bg-white"><svg viewBox="0 0 24 24"
              fill="none" stroke="#6656E0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="h-4.5 w-4.5">
              <path
                d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.1-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2z" />
            </svg></span>
          <div><strong class="block text-[0.95rem] text-brand-ink">Telefone / WhatsApp</strong><span
              class="text-[0.9rem] text-brand-gray">(11) 99999-9999 · (11) 99999-9998</span></div>
        </div>
        <div class="mt-4 flex items-start gap-3">
          <span class="grid h-9.5 w-9.5 flex-none place-items-center rounded-lg bg-white"><svg viewBox="0 0 24 24"
              fill="none" stroke="#6656E0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="h-4.5 w-4.5">
              <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 0 1 18 0z" />
              <circle cx="12" cy="10" r="3" />
            </svg></span>
          <div><strong class="block text-[0.95rem] text-brand-ink">Endereço</strong><span
              class="text-[0.9rem] text-brand-gray">Avenida Japão, 753 – Sala · Alto do Ipiranga, Mogi das Cruzes – SP ·
              08730-330</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-12">
  <div class="mx-auto max-w-[1180px] px-6">
    <div
      class="flex flex-col items-center gap-8 overflow-hidden rounded-[28px] bg-brand-violet px-8 py-11 text-white sm:flex-row sm:items-center sm:justify-between sm:text-left md:px-12">
      <div>
        <h3 class="font-display text-2xl font-bold text-white">Conheça nossos planos</h3>
        <p class="mt-1.5 mb-5 text-violet-100">Encontre o modelo de contrato que se encaixa no tamanho e na necessidade
          da sua empresa.</p>
        <a href="planos.php"
          class="inline-flex items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-brand-violet-dark transition hover:-translate-y-0.5 hover:bg-violet-50">Ver
          planos</a>
      </div>
      <svg class="hidden w-48 flex-none sm:block" viewBox="0 0 200 160" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="20" y="46" width="86" height="110" rx="10" fill="#ffffff" fill-opacity=".18" stroke="#fff"
          stroke-width="2" />
        <rect x="58" y="26" width="86" height="110" rx="10" fill="#ffffff" fill-opacity=".28" stroke="#fff"
          stroke-width="2" />
        <rect x="96" y="8" width="86" height="110" rx="10" fill="#ffffff" stroke="#fff" stroke-width="2" />
        <text x="112" y="30" font-family="Sora, sans-serif" font-size="11" font-weight="700" fill="#6656E0">OURO</text>
        <text x="74" y="48" font-family="Sora, sans-serif" font-size="11" font-weight="700" fill="#6656E0">PRATA</text>
        <text x="36" y="68" font-family="Sora, sans-serif" font-size="10" font-weight="700" fill="#6656E0">BRONZE</text>
      </svg>
    </div>
  </div>
</section>

<section class="py-16 text-center">
  <div class="mx-auto max-w-[1180px] px-6">
    <span class="mb-2.5 block font-display text-sm font-bold text-brand-orange-dark">CONHEÇA</span>
    <h2 class="font-display text-[clamp(1.7rem,3vw,2.35rem)] font-bold text-brand-ink">Nossos Clientes</h2>
    <div class="swiper clients-swiper mt-10 pb-10">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 01</div>
        </div>
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 02</div>
        </div>
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 03</div>
        </div>
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 04</div>
        </div>
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 05</div>
        </div>
        <div class="swiper-slide">
          <div
            class="grid h-24 place-items-center rounded-lg border border-brand-line bg-white font-display font-bold tracking-wide text-brand-gray">
            LOGO 06</div>
        </div>
      </div>
      <div class="swiper-pagination !relative !mt-2"></div>
    </div>
  </div>
</section>

<?php include('includes/base-end.php'); ?>