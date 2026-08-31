<?php include('includes/base-start.php'); ?>

<section class="relative overflow-hidden bg-brand-gradient pt-16 pb-20 lg:pb-44 text-white">
  <div class="relative z-10 mx-auto max-w-[1180px] px-6 text-center">
    <h1 class="font-display text-[clamp(2rem,4vw,2.9rem)] font-bold text-white">Quem Somos</h1>
    <p class="font-semibold text-blue-100"><a href="index.html" class="hover:text-white">Home</a> · Quem Somos</p>
  </div>
  <svg class="bottom-0 left-0 absolute block w-full" viewBox="0 0 1440 110" fill="#ffffff"
    xmlns="http://www.w3.org/2000/svg">
    <path d="M0,64 C240,120 480,0 720,32 C960,64 1200,120 1440,64 L1440,120 L0,120 Z" />
  </svg>
</section>

<section class="py-16">
  <div class="hidden mx-auto max-w-[1180px] px-6">
    <div class="grid grid-cols-1 items-center gap-12 md:grid-cols-2">
      <div>
        <span class="mb-2.5 block font-display text-sm font-bold text-brand-orange-dark">SOBRE NOSSA EMPRESA</span>
        <h2 class="font-display text-[clamp(1.7rem,3vw,2.35rem)] font-bold text-brand-ink" style="line-height:100%">
          Fornecer à sua empresa um
          serviço de TI de qualidade</h2>
        <p class="text-brand-gray">A Inssel nasceu em Mogi das Cruzes em 2014 com um propósito simples: tirar da cabeça
          do empresário a preocupação com tecnologia. Hoje seguimos com a mesma proximidade do primeiro cliente, agora
          com uma equipe maior e processos mais maduros.</p>
      </div>
      <div class="flex h-52 items-end gap-5 pt-8" role="img" aria-label="Crescimento da Inssel de 2014 até hoje">
        <div class="flex flex-1 flex-col items-center gap-2.5">
          <div class="w-full max-w-11 rounded-t-lg bg-gradient-to-b from-brand-violet to-brand-violet-dark"
            style="height:38px"></div>
          <span class="text-[0.82rem] font-semibold text-brand-gray">2014</span>
        </div>
        <div class="flex flex-1 flex-col items-center gap-2.5">
          <div class="w-full max-w-11 rounded-t-lg bg-gradient-to-b from-brand-violet to-brand-violet-dark"
            style="height:78px"></div>
          <span class="text-[0.82rem] font-semibold text-brand-gray">2017</span>
        </div>
        <div class="flex flex-1 flex-col items-center gap-2.5">
          <div class="w-full max-w-11 rounded-t-lg bg-gradient-to-b from-brand-violet to-brand-violet-dark"
            style="height:118px"></div>
          <span class="text-[0.82rem] font-semibold text-brand-gray">2020</span>
        </div>
        <div class="flex flex-1 flex-col items-center gap-2.5">
          <div class="w-full max-w-11 rounded-t-lg bg-gradient-to-b from-brand-violet to-brand-violet-dark"
            style="height:150px"></div>
          <span class="text-[0.82rem] font-semibold text-brand-gray">2023</span>
        </div>
        <div class="flex flex-1 flex-col items-center gap-2.5">
          <div class="w-full max-w-11 rounded-t-lg bg-gradient-to-b from-brand-orange to-brand-orange-dark"
            style="height:180px"></div>
          <span class="text-[0.82rem] font-bold text-brand-orange-dark">Hoje</span>
        </div>
      </div>
    </div>
  </div>

  <?php include('sobre-nossa-empresa.php'); ?>
</section>

<section class="bg-brand-mist py-16">
  <div class="mx-auto max-w-[1180px] px-6">
    <div class="mx-auto mb-12 max-w-xl text-center">
      <span class="mb-2.5 block font-display text-sm font-bold text-brand-orange-dark">QUEM SOMOS</span>
      <h2 class="font-display text-[clamp(1.7rem,3vw,2.35rem)] font-bold text-brand-ink mb-4" style="line-height:100%">
        Tecnologia que simplifica o dia a dia da sua empresa</h2>
      <p class="text-brand-gray">Somos especialistas em Tecnologia da Informação e oferecemos soluções completas para
        pequenas e médias empresas, com suporte, infraestrutura e serviços personalizados para cada necessidade.</p>
    </div>

    <div class="my-10 grid grid-cols-2 gap-8 text-center md:grid-cols-3">
      <?php
      $items = [
        'Manutenção de microcomputadores e periféricos',
        'Projetos e consultorias de infraestrutura',
        'Implantação e configuração de servidores de rede',
        'Orientação para a compra correta de equipamentos',
        'Assessoria para regularização de produtos licenciados',
        'Treinamentos para equipes internas',
        'Análise de riscos na segurança da informação',
        'Instalação e configuração de redes wireless',
        'Atendimento a clientes corporativos e residenciais'
      ];
      ?>

      <?php foreach ($items as $key => $item): ?>
        <div>
          <div
            class="mx-auto mb-3 grid h-11.5 w-11.5 place-items-center rounded-full bg-brand-violet font-display font-bold text-white">
            <?php echo '0' . ++$key; ?>
          </div>

          <p class="text-[0.92rem] text-brand-inkmuted font-medium">
            <?php echo $item; ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="py-22">
  <div class="mx-auto max-w-[1180px] px-6">
    <div class="grid grid-cols-1 items-center gap-12 text-center md:grid-cols-[0.9fr_1.1fr] md:text-left">
      <svg viewBox="0 0 300 280" fill="none" xmlns="http://www.w3.org/2000/svg" class="mx-auto max-w-xs">
        <circle cx="150" cy="140" r="120" fill="#F5F6FB" />
        <rect x="70" y="90" width="140" height="140" rx="16" fill="#6656E0" fill-opacity=".12" />
        <circle cx="150" cy="150" r="46" fill="#6656E0" />
        <rect x="118" y="205" width="64" height="14" rx="7" fill="#F2994A" />
        <circle cx="215" cy="80" r="16" fill="#F2994A" fill-opacity=".8" />
        <rect x="55" y="60" width="30" height="30" rx="8" fill="#3B9AE8" fill-opacity=".7" />
      </svg>
      <div>
        <span class="mb-2.5 block font-display text-sm font-bold text-brand-orange-dark">NOSSA EQUIPE</span>
        <h2 class="font-display text-[clamp(1.7rem,3vw,2.35rem)] font-bold text-brand-ink mb-6"
          style="line-height:100%">
          Suporte disponível do jeito
          que sua empresa precisar</h2>
        <p class="text-brand-gray">Contamos com equipe própria e especializada para oferecer suporte telefônico (help
          desk), suporte remoto online, atendimento no local do cliente e atendimento emergencial em nosso escritório —
          sempre com o mesmo padrão de qualidade.</p>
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