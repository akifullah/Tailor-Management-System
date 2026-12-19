"use strict";
/* Header search: type a name, phone, old ID or order number. Results are grouped; Enter opens the first.
   "/" or Ctrl/Cmd+K jumps to the box, Esc closes, arrows move. */
(function () {
    var box = document.getElementById("zebSearch");
    if (!box) return;
    var input = box.querySelector("input");
    var panel = box.querySelector(".zeb-search-panel");
    var url = box.getAttribute("data-url");
    var timer = null, seq = 0, active = -1, links = [];

    function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = text; return n; }
    function close() { panel.hidden = true; panel.innerHTML = ""; links = []; active = -1; input.setAttribute("aria-expanded", "false"); }
    function note(text) { panel.innerHTML = ""; panel.appendChild(el("div", "zeb-search-note", text)); panel.hidden = false; links = []; active = -1; }
    function mark(i) {
        if (!links.length) return;
        active = (i + links.length) % links.length;
        links.forEach(function (a, k) { a.classList.toggle("is-active", k === active); });
        links[active].scrollIntoView({ block: "nearest" });
    }
    function show(data) {
        panel.innerHTML = ""; links = []; active = -1;
        if (!data.groups || !data.groups.length) { note("Nothing found for \u201c" + data.q + "\u201d."); return; }
        data.groups.forEach(function (g) {
            panel.appendChild(el("div", "zeb-search-group", g.label));
            g.items.forEach(function (it) {
                var a = el("a", "zeb-search-item");
                a.href = it.url;
                a.appendChild(el("span", "zeb-search-title", it.title));
                if (it.sub) a.appendChild(el("span", "zeb-search-sub", it.sub));
                panel.appendChild(a); links.push(a);
            });
        });
        panel.hidden = false; input.setAttribute("aria-expanded", "true");
    }
    function run() {
        var q = input.value.trim();
        if (q.length < 2) { close(); return; }
        var mine = ++seq;
        note("Searching\u2026");
        fetch(url + "?q=" + encodeURIComponent(q), { headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" }, credentials: "same-origin" })
            .then(function (r) { if (!r.ok) throw new Error(String(r.status)); return r.json(); })
            .then(function (data) { if (mine === seq) show(data); })
            .catch(function () { if (mine === seq) note("Search did not work. Check the connection and try again."); });
    }

    input.addEventListener("input", function () { clearTimeout(timer); timer = setTimeout(run, 250); });
    input.addEventListener("focus", function () { if (input.value.trim().length >= 2 && panel.hidden) run(); });
    input.addEventListener("keydown", function (e) {
        if (e.key === "Escape") { close(); input.blur(); }
        else if (e.key === "ArrowDown") { e.preventDefault(); mark(active + 1); }
        else if (e.key === "ArrowUp") { e.preventDefault(); mark(active - 1); }
        else if (e.key === "Enter") { e.preventDefault(); var a = links[active >= 0 ? active : 0]; if (a) window.location.href = a.href; }
    });
    document.addEventListener("click", function (e) { if (!box.contains(e.target)) close(); });
    document.addEventListener("keydown", function (e) {
        var t = e.target, typing = t && (t.tagName === "INPUT" || t.tagName === "TEXTAREA" || t.tagName === "SELECT" || t.isContentEditable);
        if ((e.key === "k" || e.key === "K") && (e.ctrlKey || e.metaKey)) { e.preventDefault(); input.focus(); input.select(); }
        else if (e.key === "/" && !typing) { e.preventDefault(); input.focus(); }
    });
})();
