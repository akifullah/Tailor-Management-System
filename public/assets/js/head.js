"use strict";
/* Zeb Tailors theme: white by day, black at night (Pakistan time), unless the person picks one.
   The top-bar button cycles Auto -> White -> Black -> Auto and the choice is kept in this browser. */
(function () {
    var KEY = "__ZEB_THEME__";
    var html = document.documentElement;

    function saved() {
        try { var c = JSON.parse(localStorage.getItem(KEY) || "{}"); return c.mode === "light" || c.mode === "dark" ? c.mode : "auto"; }
        catch (e) { return "auto"; }
    }
    function autoTheme() {
        var h;
        try { h = Number(new Intl.DateTimeFormat("en-GB", { hour: "numeric", hour12: false, timeZone: "Asia/Karachi" }).format(new Date())); }
        catch (e) { h = new Date().getHours(); }
        return h >= 6 && h < 18 ? "light" : "dark";
    }
    function apply() {
        var mode = saved();
        var theme = mode === "auto" ? autoTheme() : mode;
        html.setAttribute("data-bs-theme", theme);
        html.setAttribute("data-zeb-mode", mode);
        var meta = document.querySelector('meta[name="theme-color"]');
        if (meta) meta.setAttribute("content", theme === "light" ? "#eef1f6" : "#0c0d11");
        var btn = document.getElementById("light-dark-mode");
        if (btn) {
            var label = mode === "auto" ? "Colours: auto (white by day, black at night)" : (mode === "light" ? "Colours: white" : "Colours: black");
            btn.setAttribute("title", label + ". Tap to change.");
            btn.setAttribute("aria-label", label + ". Tap to change.");
        }
    }
    function next() {
        var mode = saved();
        var to = mode === "auto" ? "light" : (mode === "light" ? "dark" : "auto");
        try { localStorage.setItem(KEY, JSON.stringify({ mode: to })); } catch (e) {}
        apply();
    }

    apply();
    window.addEventListener("load", function () {
        apply();
        var btn = document.getElementById("light-dark-mode");
        if (btn) btn.addEventListener("click", next);
        // In auto, follow the clock while the page stays open.
        setInterval(function () { if (saved() === "auto") apply(); }, 60000);
    });
})();
