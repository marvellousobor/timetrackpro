/* ─── NAV SCROLL ──────────────────────────────────── */
const nav = document.getElementById("nav");
window.addEventListener("scroll", () => {
  nav.classList.toggle("scrolled", window.scrollY > 20);
});

/* ─── HAMBURGER ───────────────────────────────────── */
const hamburger = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");
hamburger.addEventListener("click", () => {
  mobileMenu.classList.toggle("open");
});
mobileMenu.querySelectorAll("a").forEach((a) => {
  a.addEventListener("click", () => mobileMenu.classList.remove("open"));
});

/* ─── FAQ ACCORDION ───────────────────────────────── */
function toggleFaq(btn) {
  const item = btn.closest(".faq-item");
  const isOpen = item.classList.contains("open");
  document
    .querySelectorAll(".faq-item.open")
    .forEach((el) => el.classList.remove("open"));
  if (!isOpen) item.classList.add("open");
}

/* ─── SCROLL REVEAL ───────────────────────────────── */
const revealEls = document.querySelectorAll(".reveal");
const revealObs = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add("visible");
      }
    });
  },
  { threshold: 0.12, rootMargin: "0px 0px -40px 0px" },
);
revealEls.forEach((el) => revealObs.observe(el));

/* ─── COUNTER ANIMATION ───────────────────────────── */
function animateCounter(el) {
  const target = parseInt(el.dataset.target, 10);
  const duration = 1400;
  const startTime = performance.now();
  const step = (now) => {
    const elapsed = now - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(eased * target);
    if (progress < 1) requestAnimationFrame(step);
  };
  requestAnimationFrame(step);
}
const counterEls = document.querySelectorAll(".counter");
const counterObs = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        animateCounter(e.target);
        counterObs.unobserve(e.target);
      }
    });
  },
  { threshold: 0.5 },
);
counterEls.forEach((el) => counterObs.observe(el));

/* ─── BAR CHART ANIMATIONS ────────────────────────── */
function animateBars(container) {
  container
    .querySelectorAll(".bar, .bar-big")
    .forEach((b) => b.classList.add("animated"));
}
const barObs = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        animateBars(e.target);
        barObs.unobserve(e.target);
      }
    });
  },
  { threshold: 0.3 },
);
document
  .querySelectorAll(".bar-chart, #feat-bar-chart")
  .forEach((c) => barObs.observe(c));

/* ─── DONUT CHART ANIMATION ───────────────────────── */
const donutObs = new IntersectionObserver(
  (entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        document
          .getElementById("donut-completed")
          .setAttribute("stroke-dasharray", "60 100");
        document
          .getElementById("donut-progress")
          .setAttribute("stroke-dasharray", "25 100");
        document
          .getElementById("donut-pending")
          .setAttribute("stroke-dasharray", "15 100");
        donutObs.unobserve(e.target);
      }
    });
  },
  { threshold: 0.4 },
);
const heroDonut = document.getElementById("herodonut");
if (heroDonut) donutObs.observe(heroDonut);

// Live clock on phone mockup
(function () {
  const el = document.getElementById("phoneClock");
  if (!el) return;
  function tick() {
    const d = new Date();
    const pad = (n) => String(n).padStart(2, "0");
    el.textContent =
      pad(d.getHours()) + ":" + pad(d.getMinutes()) + ":" + pad(d.getSeconds());
  }
  tick();
  setInterval(tick, 1000);
})();

// Paystack public test key — replace with your real pk_test_... before going live
const PAYSTACK_PUBLIC_KEY = "pk_test_e23b8e129e8aa76869bda4c574c6259230c64066";
const PRICE_PER_STAFF = 1000; // ₦ per staff per month

/* ─── Calculator (was referenced but missing) ───────── */
function updateCalc() {
  const n = Math.max(
    1,
    parseInt(document.getElementById("staffCount").value, 10) || 1,
  );
  const total = n * PRICE_PER_STAFF;
  const fmt = "₦" + total.toLocaleString();
  document.getElementById("calcAmount").textContent = fmt;
  document.getElementById("calcSub").textContent =
    "for " + n + " staff members";
  document.getElementById("calcStaff").textContent = n;
  document.getElementById("calcTotal").textContent = fmt;
}
updateCalc();

/* ─── Payment modal ─────────────────────────────────── */
let ttCurrent = { plan: "Starter", staff: 10, amount: 10000 };

function ttOpenModal(plan, staff, amount) {
  ttCurrent = {
    plan,
    staff: parseInt(staff, 10),
    amount: parseInt(amount, 10),
  };
  document.getElementById("ttPlanName").textContent = plan;
  document.getElementById("ttPlanStaff").textContent = ttCurrent.staff;
  document.getElementById("ttPlanAmount").textContent =
    "₦" + ttCurrent.amount.toLocaleString();
  document.getElementById("ttStaff").value = ttCurrent.staff;
  document.getElementById("ttModal").classList.add("open");
  document.body.style.overflow = "hidden";
}
function ttCloseModal() {
  document.getElementById("ttModal").classList.remove("open");
  document.body.style.overflow = "";
}
document.getElementById("ttModal").addEventListener("click", (e) => {
  if (e.target.id === "ttModal") ttCloseModal();
});

// Pricing tier buttons
document.querySelectorAll(".tt-buy").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    ttOpenModal(btn.dataset.plan, btn.dataset.staff, btn.dataset.amount);
  });
});

// Calculator button (dynamic price based on current input)
document.querySelectorAll(".tt-buy-calc").forEach((btn) => {
  btn.addEventListener("click", (e) => {
    e.preventDefault();
    const n = Math.max(
      1,
      parseInt(document.getElementById("staffCount").value, 10) || 1,
    );
    ttOpenModal("Custom", n, n * PRICE_PER_STAFF);
  });
});

console.log("Paystack Key:", PAYSTACK_PUBLIC_KEY);

// If user edits Staff Count inside the modal, recompute amount
document.getElementById("ttStaff").addEventListener("input", (e) => {
  const n = Math.max(1, parseInt(e.target.value, 10) || 1);
  ttCurrent.staff = n;
  ttCurrent.amount = n * PRICE_PER_STAFF;
  document.getElementById("ttPlanStaff").textContent = n;
  document.getElementById("ttPlanAmount").textContent =
    "₦" + ttCurrent.amount.toLocaleString();
});

// Submit → Paystack popup
document.getElementById("ttBizForm").addEventListener("submit", (e) => {
  e.preventDefault();
  const submitBtn = document.getElementById("ttSubmit");
  const biz = {
    organization: document.getElementById("ttOrg").value.trim(),
    contact: document.getElementById("ttContact").value.trim(),
    email: document.getElementById("ttEmail").value.trim(),
    phone: document.getElementById("ttPhone").value.trim(),
    industry: document.getElementById("ttIndustry").value,
    staff: ttCurrent.staff,
    plan: ttCurrent.plan,
    amount: ttCurrent.amount,
  };
  // Persist for register page prefill
  try {
    sessionStorage.setItem("tt_business", JSON.stringify(biz));
  } catch (_) {}

  if (typeof PaystackPop === "undefined") {
    alert("Paystack failed to load. Check your internet connection.");
    return;
  }
  submitBtn.disabled = true;
  const handler = PaystackPop.setup({
    key: PAYSTACK_PUBLIC_KEY,
    email: biz.email,
    amount: biz.amount * 100, // kobo
    currency: "NGN",
    ref: "TT-" + Date.now() + "-" + Math.floor(Math.random() * 1e6),
    metadata: {
      custom_fields: [
        {
          display_name: "Organization",
          variable_name: "organization",
          value: biz.organization,
        },
        {
          display_name: "Contact",
          variable_name: "contact",
          value: biz.contact,
        },
        { display_name: "Phone", variable_name: "phone", value: biz.phone },
        {
          display_name: "Industry",
          variable_name: "industry",
          value: biz.industry,
        },
        { display_name: "Plan", variable_name: "plan", value: biz.plan },
        {
          display_name: "Staff Count",
          variable_name: "staff",
          value: String(biz.staff),
        },
      ],
    },
    callback: function (response) {
      try {
        sessionStorage.setItem("tt_payment_ref", response.reference);
      } catch (_) {}
      window.location.href =
        "login.php?mode=register&ref=" + encodeURIComponent(response.reference);
    },
    onClose: function () {
      submitBtn.disabled = false;
    },
  });
  handler.openIframe();
});
