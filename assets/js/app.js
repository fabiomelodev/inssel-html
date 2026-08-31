// =========================================================
// INSSEL — interações do site (Alpine.js + Swiper.js)
// =========================================================

// Alpine component: cabeçalho / menu mobile
function navMenu() {
  return {
    open: false,
    toggle() { this.open = !this.open; },
    close() { this.open = false; }
  };
}

// Alpine component: formulário de contato
function contactForm() {
  return {
    submitted: false,
    sending: false,
    errors: {},
    fields: {
      nome: "",
      email: "",
      telefone: "",
      empresa: "",
      assunto: "",
      mensagem: "",
      preferencia: "whatsapp"
    },
    validate() {
      this.errors = {};
      if (!this.fields.nome.trim()) this.errors.nome = "Informe seu nome.";
      if (!this.fields.email.trim()) {
        this.errors.email = "Informe seu e-mail.";
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.fields.email)) {
        this.errors.email = "Informe um e-mail válido.";
      }
      if (!this.fields.telefone.trim()) this.errors.telefone = "Informe um telefone ou WhatsApp.";
      if (!this.fields.mensagem.trim()) this.errors.mensagem = "Escreva sua mensagem.";
      return Object.keys(this.errors).length === 0;
    },
    submit() {
      if (!this.validate()) return;
      this.sending = true;
      // Sem backend conectado: simula o envio e confirma para o usuário.
      window.setTimeout(() => {
        this.sending = false;
        this.submitted = true;
        this.fields = { nome: "", email: "", telefone: "", empresa: "", assunto: "", mensagem: "", preferencia: "whatsapp" };
      }, 600);
    }
  };
}

// Inicializa o carrossel de clientes (Swiper) em todas as páginas que o possuem
document.addEventListener("DOMContentLoaded", () => {
  const el = document.querySelector(".clients-swiper");
  if (el && window.Swiper) {
    new Swiper(el, {
      slidesPerView: 2,
      spaceBetween: 20,
      loop: true,
      autoplay: { delay: 2200, disableOnInteraction: false },
      pagination: { el: ".swiper-pagination", clickable: true },
      breakpoints: {
        640: { slidesPerView: 3, spaceBetween: 24 },
        1000: { slidesPerView: 4, spaceBetween: 28 }
      }
    });
  }
});
