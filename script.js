(() => {
  "use strict";

  const config = window.LENENERGO_CONFIG ?? {};
  let leadNonce = config.nonce;
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const menuToggle = document.querySelector(".menu-toggle");
  const menu = document.querySelector("#menu-panel");

  function setMenu(open, restoreFocus = false) {
    menu.hidden = !open;
    menuToggle.setAttribute("aria-expanded", String(open));
    if (restoreFocus) menuToggle.focus();
  }

  menuToggle.addEventListener("click", () => setMenu(menu.hidden));
  menu.addEventListener("click", event => {
    if (event.target.closest("a, button")) setMenu(false);
  });
  document.addEventListener("click", event => {
    if (!menu.hidden && !menu.contains(event.target) && !menuToggle.contains(event.target)) setMenu(false);
  });
  document.addEventListener("keydown", event => {
    if (event.key === "Escape" && !menu.hidden) setMenu(false, true);
  });

  const dialog = document.querySelector("#request-dialog");
  const requestForm = dialog.querySelector("form");
  const requestTitle = dialog.querySelector("#request-title");
  const requestService = dialog.querySelector(".request-service");
  let dialogTrigger;

  document.querySelectorAll("[data-request]").forEach(trigger => {
    trigger.addEventListener("click", () => {
      dialogTrigger = trigger;
      requestTitle.textContent = trigger.dataset.request;
      requestService.textContent = trigger.dataset.topic ?? "";
      requestService.hidden = !requestService.textContent;
      requestForm.elements.topic.value = trigger.dataset.topic || trigger.dataset.request;
      requestForm.querySelector(".form-status").textContent = "";
      dialog.showModal();
    });
  });

  dialog.querySelector(".dialog-close").addEventListener("click", () => dialog.close());
  dialog.addEventListener("click", event => {
    if (event.target !== dialog) return;
    const box = dialog.getBoundingClientRect();
    if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom) {
      dialog.close();
    }
  });
  dialog.addEventListener("close", () => {
    if (dialogTrigger?.closest("[hidden]")) menuToggle.focus();
    else dialogTrigger?.focus();
  });

  const privacyDialog = document.querySelector("#privacy-dialog");
  let privacyTrigger;

  document.querySelectorAll("[data-privacy]").forEach(link => {
    link.addEventListener("click", event => {
      event.preventDefault();
      privacyTrigger = link;
      privacyDialog.scrollTop = 0;
      privacyDialog.showModal();
    });
  });

  privacyDialog.querySelector(".dialog-close").addEventListener("click", () => privacyDialog.close());
  privacyDialog.addEventListener("close", () => privacyTrigger?.focus());

  function formatPhone(value) {
    let digits = value.replace(/\D/g, "");
    if (digits.length === 11 && digits.startsWith("8")) digits = "7" + digits.slice(1);
    if (digits.length === 10 && digits.startsWith("9")) digits = "7" + digits;
    if (digits.length !== 11 || !digits.startsWith("7")) return "";
    return `+7 (${digits.slice(1, 4)}) ${digits.slice(4, 7)}-${digits.slice(7, 9)}-${digits.slice(9)}`;
  }

  async function addRecaptchaToken(data, signal) {
    if (!config.recaptchaSiteKey) return;
    const api = window.grecaptcha;
    if (!api?.ready) throw new Error("reCAPTCHA is unavailable");

    let abort;
    const stopped = new Promise((_, reject) => {
      abort = () => reject(signal.reason);
      signal.addEventListener("abort", abort, { once: true });
      if (signal.aborted) abort();
    });

    try {
      const token = await Promise.race([
        stopped,
        new Promise(resolve => api.ready(resolve)).then(() =>
          api.execute(config.recaptchaSiteKey, { action: `lead_${data.get("kind")}` }),
        ),
      ]);
      data.set("recaptcha_token", token);
    } finally {
      signal.removeEventListener("abort", abort);
    }
  }

  async function requestLead(data, signal) {
    data.set("action", "lec_send_lead");
    data.set("nonce", leadNonce ?? "");

    const options = { method: "POST", body: data, headers: { Accept: "application/json" }, signal };
    await addRecaptchaToken(data, signal);
    const response = await fetch(config.leadEndpoint, options);
    const result = await response.json();

    if (response.status !== 403 || result.data?.code !== "expired_nonce") return result;

    const refreshUrl = new URL(config.leadEndpoint, window.location.href);
    refreshUrl.searchParams.set("action", "lec_lead_nonce");
    const refresh = await fetch(refreshUrl, { signal, cache: "no-store" });
    const fresh = await refresh.json();
    if (!refresh.ok || fresh.success !== true || typeof fresh.data?.nonce !== "string") {
      throw new Error("Lead form nonce could not be renewed");
    }

    leadNonce = fresh.data.nonce;
    data.set("nonce", leadNonce);
    await addRecaptchaToken(data, signal);
    const retry = await fetch(config.leadEndpoint, options);
    return retry.json();
  }

  document.querySelectorAll("[data-lead-form]").forEach(form => {
    const status = form.querySelector(".form-status");
    const submit = form.querySelector('[type="submit"]');
    const phone = form.elements.phone;
    submit.disabled = false;

    phone.addEventListener("input", () => phone.setCustomValidity(""));
    phone.addEventListener("blur", () => {
      const formatted = formatPhone(phone.value);
      if (formatted) phone.value = formatted;
    });

    form.addEventListener("submit", async event => {
      event.preventDefault();
      const formatted = formatPhone(phone.value);
      if (!formatted) {
        phone.setCustomValidity("Введите телефон в формате +7 (XXX) XXX-XX-XX.");
        phone.reportValidity();
        return;
      }
      if (submit.disabled) return;
      if (!config.leadEndpoint) {
        status.textContent = "Онлайн-отправка пока недоступна. Позвоните нам.";
        return;
      }

      const data = new FormData(form);
      data.set("kind", form.dataset.kind);
      data.set("phone", formatted);
      submit.disabled = true;
      status.textContent = "Отправляем заявку…";
      const controller = new AbortController();
      const timeout = setTimeout(() => controller.abort(), 15000);
      try {
        const result = await requestLead(data, controller.signal);
        if (result.success !== true) {
          status.textContent = result.data?.message ?? "Не удалось отправить заявку. Позвоните нам.";
          return;
        }
        form.reset();
        status.textContent = "Заявка отправлена. Мы свяжемся с вами.";
      } catch {
        status.textContent = "Не удалось подтвердить отправку. Попробуйте ещё раз или позвоните нам.";
      } finally {
        clearTimeout(timeout);
        submit.disabled = false;
      }
    });
  });

  function setupReviews() {
    const reviewTrack = document.querySelector(".review-track");
    if (!reviewTrack) return;
    const reviews = [...reviewTrack.children];
    const pagination = document.querySelector(".review-pagination");
    const reviewButtons = [...pagination.querySelectorAll("button")];
    const reviewScroll = window.matchMedia("(max-width: 740px)");
    let currentReview = 0;
    let desktopAnimations = [];
    let swipeStart;

    function updatePagination(index) {
      currentReview = index;
      reviewButtons.forEach((button, position) => button.setAttribute("aria-pressed", String(position === index)));
    }

    function placeReview(index, animate = true) {
      if (index === currentReview && animate) return;
      updatePagination(index);
      if (reviewScroll.matches) {
        reviews.forEach(card => { card.inert = false; });
        const left = reviewTrack.scrollLeft + reviews[index].getBoundingClientRect().left - reviewTrack.getBoundingClientRect().left;
        reviewTrack.scrollTo({ left, behavior: animate && !reduceMotion.matches ? "smooth" : "instant" });
        return;
      }
      const shouldAnimate = animate && !reduceMotion.matches && typeof reviewTrack.animate === "function";
      const before = shouldAnimate ? new Map(reviews.map(card => [card, card.getBoundingClientRect().left])) : null;
      desktopAnimations.forEach(animation => animation.cancel());
      desktopAnimations = [];
      const ordered = [...reviews.slice(index), ...reviews.slice(0, index)];
      reviewTrack.append(...ordered);
      ordered.forEach((card, position) => { card.inert = position >= 3; });

      if (!before) return;
      const after = ordered.map(card => card.getBoundingClientRect().left);
      desktopAnimations = ordered.map((card, position) => {
        const distance = before.get(card) - after[position];
        const wraps = Math.abs(distance) > reviewTrack.clientWidth / 2;
        return card.animate(
          [
            { transform: `translateX(${wraps ? -Math.sign(distance) * 36 : distance}px)`, opacity: wraps ? 0 : 1 },
            { transform: "translateX(0)", opacity: 1 },
          ],
          { duration: 360, easing: "cubic-bezier(.22, .61, .36, 1)" },
        );
      });
    }

    reviewTrack.addEventListener("pointerdown", event => {
      if (reviewScroll.matches || event.pointerType === "mouse" || !event.isPrimary) return;
      swipeStart = { id: event.pointerId, x: event.clientX, y: event.clientY };
    });
    reviewTrack.addEventListener("pointercancel", () => { swipeStart = undefined; });
    reviewTrack.addEventListener("pointerup", event => {
      if (swipeStart?.id !== event.pointerId) return;
      const dx = event.clientX - swipeStart.x;
      const dy = event.clientY - swipeStart.y;
      swipeStart = undefined;
      if (Math.abs(dx) < 40 || Math.abs(dx) <= Math.abs(dy)) return;
      const next = currentReview + (dx < 0 ? 1 : -1);
      placeReview((next + reviews.length) % reviews.length);
    });

    placeReview(0, false);
    pagination.hidden = false;
    reviewButtons.forEach((button, index) => button.addEventListener("click", () => placeReview(index)));
    reviewScroll.addEventListener("change", () => {
      desktopAnimations.forEach(animation => animation.cancel());
      desktopAnimations = [];
      reviewTrack.append(...reviews);
      placeReview(currentReview, false);
    });
    reviewTrack.addEventListener("scroll", () => {
      if (!reviewScroll.matches) return;
      const offset = reviewTrack.getBoundingClientRect().left;
      const index = reviews.reduce((nearest, card, position) =>
        Math.abs(card.getBoundingClientRect().left - offset) <
        Math.abs(reviews[nearest].getBoundingClientRect().left - offset) ? position : nearest, 0);
      updatePagination(index);
    }, { passive: true });
  }

  function setupCounters() {
    if (reduceMotion.matches || !("IntersectionObserver" in window)) return;

    const observer = new IntersectionObserver(entries => {
      entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        observer.unobserve(target);

        const finalValue = target.textContent;
        const amount = parseInt(finalValue, 10);
        const suffix = finalValue.endsWith("+") ? "+" : "";
        let start;

        function tick(now) {
          start ??= now;
          const progress = Math.min(Math.max(now - start, 0) / 1400, 1);
          if (progress === 1 || reduceMotion.matches) {
            target.textContent = finalValue;
            return;
          }
          target.textContent = Math.round(amount * (1 - (1 - progress) ** 2)) + suffix;
          requestAnimationFrame(tick);
        }

        tick(performance.now());
      });
    }, { threshold: 0.25 });

    document.querySelectorAll("[data-count]").forEach(counter => observer.observe(counter));
  }

  setupCounters();
  setupReviews();
})();
