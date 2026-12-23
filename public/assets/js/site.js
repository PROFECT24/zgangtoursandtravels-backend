(function () {
  "use strict";

  var PHONE = "916003604350";
  var EMAIL = "info@zgangtoursandtravels.com";
  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

  /* ---------- Shared trip details (top bar <-> quote form) ---------- */
  var pairs = [
    ["#bar-destination", "#q-destination"],
    ["#bar-date", "#q-date"],
    ["#bar-guests", "#q-travellers"],
  ];
  function markEmpty(el) {
    if (el.tagName === "SELECT") el.classList.toggle("zg-empty", el.value === "");
  }
  pairs.forEach(function (pair) {
    var a = $(pair[0]), b = $(pair[1]);
    function link(from, to) {
      from.addEventListener("input", function () { to.value = from.value; markEmpty(from); markEmpty(to); });
      from.addEventListener("change", function () { to.value = from.value; markEmpty(from); markEmpty(to); });
    }
    link(a, b); link(b, a);
  });
  function setDestination(value) {
    ["#bar-destination", "#q-destination"].forEach(function (s) { var el = $(s); el.value = value; markEmpty(el); });
  }
  function goToQuote() { $("#quote").scrollIntoView({ behavior: "smooth" }); }

  $$("button").forEach(function (btn) {
    var label = btn.getAttribute("aria-label") || "";
    if (label.indexOf("Get a quote for ") === 0) {
      btn.addEventListener("click", function () { setDestination(label.replace("Get a quote for ", "")); goToQuote(); });
    } else if (btn.textContent.trim().indexOf("Find a trip") === 0) {
      btn.addEventListener("click", function () {
        var destination = $("#bar-destination");
        var travelDate = $("#bar-date");
        var travellers = $("#bar-guests");
        var whatsapp = btn.getAttribute("data-whatsapp-number") || PHONE;
        var details = [
          "Hello ZGANG Tours & Travels, I would like to find a trip.",
          "Destination: " + (destination && destination.value ? destination.value : "Not decided"),
          "Travel date: " + (travelDate && travelDate.value ? travelDate.value : "Flexible"),
          "Travellers: " + (travellers && travellers.value ? travellers.value : "2"),
          "Please share more details." 
        ].join("\n");
        window.location.href = "https://wa.me/" + whatsapp + "?text=" + encodeURIComponent(details);
      });
    }
  });

  /* ---------- Background video pause / play ---------- */
  var video = $("#home video");
  var toggle = $('button[aria-label="Pause background video"]');
  var ICON_PAUSE = toggle ? toggle.innerHTML : "";
  var ICON_PLAY = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><polygon points="6 3 20 12 6 21 6 3"></polygon></svg>';
  if (video && toggle) {
    video.muted = true;
    var p = video.play(); if (p && p.catch) p.catch(function () {});
    toggle.addEventListener("click", function () {
      if (video.paused) {
        var r = video.play(); if (r && r.catch) r.catch(function () {});
        toggle.innerHTML = ICON_PAUSE; toggle.setAttribute("aria-label", "Pause background video");
      } else {
        video.pause();
        toggle.innerHTML = ICON_PLAY; toggle.setAttribute("aria-label", "Play background video");
      }
    });
  }

  /* ---------- Overlays: mobile menu and gallery lightbox ---------- */
  var menu = $("#zg-menu"), lightbox = $("#zg-lightbox"), galleryModal = $("#gallery-more-modal"), lastFocus = null;
  function openOverlay(el) { lastFocus = document.activeElement; el.hidden = false; document.body.style.overflow = "hidden"; if (el === galleryModal) document.body.classList.add("gallery-modal-open"); $("[data-close]", el).focus(); }
  function closeOverlay(el) { el.hidden = true; if (el === galleryModal) document.body.classList.remove("gallery-modal-open"); document.body.style.overflow = [menu, lightbox, galleryModal].some(function (overlay) { return overlay && !overlay.hidden; }) ? "hidden" : ""; if (lastFocus) lastFocus.focus(); }
  [menu, lightbox, galleryModal].filter(Boolean).forEach(function (el) {
    el.addEventListener("click", function (e) { if (e.target === el || e.target.hasAttribute("data-close")) closeOverlay(el); });
  });
  $('button[aria-label="Open menu"]').addEventListener("click", function () { openOverlay(menu); });
  $$("a", menu).forEach(function (a) { a.addEventListener("click", function () { closeOverlay(menu); }); });

  var modalPhotoButtons = galleryModal ? $$('button[data-photo-index]', galleryModal) : [];
  var allPhotoButtons = modalPhotoButtons.length ? modalPhotoButtons : $$('#gallery button[data-photo-index]');
  var photos = allPhotoButtons.map(function (btn) { var img = $('img', btn); return { src: img.getAttribute("src"), alt: img.getAttribute("alt") }; });
  var current = 0;
  function show(i) {
    current = (i + photos.length) % photos.length;
    $("#zg-lightbox-img").src = photos[current].src;
    $("#zg-lightbox-img").alt = photos[current].alt;
    $("#zg-lightbox-caption").textContent = photos[current].alt;
  }
  var showMore = $("#gallery-show-more");
  if (showMore && galleryModal) showMore.addEventListener("click", function () { openOverlay(galleryModal); });
  var photoButtons = $$('#gallery button[data-photo-index]').concat(modalPhotoButtons);
  photoButtons.forEach(function (btn) { btn.addEventListener("click", function () { show(Number(btn.getAttribute("data-photo-index")) || 0); openOverlay(lightbox); }); });
  $(".zg-prev").addEventListener("click", function () { show(current - 1); });
  $(".zg-next").addEventListener("click", function () { show(current + 1); });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { if (!lightbox.hidden) closeOverlay(lightbox); else if (galleryModal && !galleryModal.hidden) closeOverlay(galleryModal); else if (!menu.hidden) closeOverlay(menu); }
    if (!lightbox.hidden && e.key === "ArrowRight") show(current + 1);
    if (!lightbox.hidden && e.key === "ArrowLeft") show(current - 1);
  });

  /* ---------- Quote form ---------- */
  var form = $("#quote-form");
  var fields = { name: $("#q-name"), phone: $("#q-phone"), email: $("#q-email"), destination: $("#q-destination"), travelDate: $("#q-date"), travellers: $("#q-travellers"), message: $("#q-message") };

  function validate(v) {
    var e = {};
    if (v.name.length < 2) e.name = "Please enter your name";
    else if (v.name.length > 100) e.name = "Name must be under 100 characters";
    if (!/^\+?[0-9][0-9\s-]{6,16}$/.test(v.phone)) e.phone = "Please enter a valid phone number";
    if (v.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.email)) e.email = "Please enter a valid email";
    if (v.travelDate && !/^\d{4}-\d{2}-\d{2}$/.test(v.travelDate)) e.travelDate = "Please pick a valid date";
    var n = Number(v.travellers);
    if (!v.travellers || n !== Math.floor(n) || n < 1) e.travellers = "At least 1 traveller";
    else if (n > 50) e.travellers = "For groups over 50, please call us";
    if (v.message.length > 1000) e.message = "Message must be under 1000 characters";
    return e;
  }
  function showErrors(errors) {
    $$(".zg-error", form).forEach(function (el) { el.remove(); });
    Object.keys(errors).forEach(function (key) {
      var p = document.createElement("p");
      p.className = "zg-error"; p.textContent = errors[key];
      fields[key].insertAdjacentElement("afterend", p);
    });
  }
  function summary(v) {
    return [
      "New quote request from the website",
      "Name: " + v.name,
      "Phone: " + v.phone,
      "Email: " + (v.email || "-"),
      "Destination: " + (v.destination || "Not decided"),
      "Travel date: " + (v.travelDate || "Flexible"),
      "Travellers: " + v.travellers,
      v.message ? "\n" + v.message : "",
    ].join("\n").trim();
  }

  var thanks = document.createElement("div");
  thanks.className = "zg-thanks"; thanks.hidden = true; thanks.setAttribute("role", "status");
  thanks.innerHTML =
    '<h3>Almost done!</h3>' +
    '<p>WhatsApp has opened with your trip details. Press send there and we will get back to you with a quote.</p>' +
    '<div class="zg-actions">' +
    '<a class="zg-btn zg-btn-primary" id="zg-wa" target="_blank" rel="noreferrer" href="#">Open WhatsApp again</a>' +
    '<a class="zg-btn" id="zg-mail" href="#">Send by email instead</a>' +
    '<button type="button" class="zg-btn" id="zg-again">Send another request</button>' +
    '</div>';
  form.insertAdjacentElement("afterend", thanks);
  $("#zg-again").addEventListener("click", function () { thanks.hidden = true; form.hidden = false; });

  /* ---------- Testimonial strip before the quote section ---------- */
  fetch('/testimonials-feed').then(function (res) { return res.ok ? res.json() : []; }).then(function (items) {
    var quote = document.getElementById('quote');
    if (!quote || !items.length || document.getElementById('zg-testimonials')) return;
    document.querySelectorAll('section').forEach(function (existing) {
      var heading = existing.querySelector('h2');
      if (heading && heading.textContent.trim() === 'Traveller stories' && existing.id !== 'zg-testimonials') existing.remove();
    });
    var section = document.createElement('section');
    section.id = 'zg-testimonials'; section.className = 'zg-testimonials';
    var cards = items.map(function (item) {
      var stars = String.fromCharCode(9733).repeat(Math.max(1, Math.min(5, Number(item.rating || 5))));
      return '<article class="zg-testimonial-card"><div class="zg-testimonial-avatar">' + (item.name || 'T').charAt(0) + '</div><div class="zg-testimonial-body"><span class="zg-quote-mark">&ldquo;</span><p>' + (item.quote || '') + '</p><strong>' + (item.name || '') + '</strong><small>' + (item.location || '') + '</small><div class="zg-stars">' + stars + '</div></div></article>';
    }).join('');
    section.innerHTML = '<div class="zg-testimonials-inner"><div class="zg-testimonials-heading"><h2>Loved by travellers</h2><div class="zg-testimonial-controls"><button type="button" class="zg-testimonial-prev" aria-label="Previous testimonials">&lsaquo;</button><button type="button" class="zg-testimonial-next" aria-label="Next testimonials">&rsaquo;</button></div></div><div class="zg-testimonial-row">' + cards + '</div></div>';
    quote.insertAdjacentElement('afterend', section);
    var row = section.querySelector('.zg-testimonial-row');
    var testimonialControls = section.querySelector('.zg-testimonial-controls');
    row.insertAdjacentElement('afterend', testimonialControls);
    section.querySelector('.zg-testimonial-prev').addEventListener('click', function () { row.scrollBy({ left: -row.clientWidth, behavior: 'smooth' }); });
    section.querySelector('.zg-testimonial-next').addEventListener('click', function () { row.scrollBy({ left: row.clientWidth, behavior: 'smooth' }); });
  }).catch(function () {});

  fetch('/public-settings').then(function (res) { return res.ok ? res.json() : {}; }).then(function (settings) {
    var contactCards = document.querySelectorAll('#contact .contact-cards-grid > a');
    var contactIntro = document.querySelector('#contact > div:first-child .font-script');
    var contactDescription = document.querySelector('#contact > div:first-child p.text-muted-foreground');
    if (contactIntro) contactIntro.textContent = 'Stay in touch';
    if (contactDescription) contactDescription.textContent = "We'd love to hear from you! Reach out to us through any of the options below.";
    if (contactCards.length >= 3) {
      var social = contactCards[2];
      social.href = settings.instagram || 'https://www.instagram.com/zgangtoursandtravels/';
      social.target = '_blank'; social.rel = 'noreferrer';
      var heading = social.querySelector('h3'); var detail = social.querySelector('p');
      if (heading) heading.textContent = 'Follow us';
      if (detail) detail.textContent = '@zgangtoursandtravels';
    }
  }).catch(function () {});

})();

