// Highlight based on current URL
document.addEventListener("DOMContentLoaded", function () {
  let currentPath = window.location.pathname;

  document.querySelectorAll("footer a").forEach(link => {
    if (link.getAttribute("href") === currentPath) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
});

$(document).ready(function () {
    // Sidebar Toggle
    $("#settingsToggle").on("click", function () {
        $("#themeCustomizer").addClass("active");
    });

    $("#closeCustomizer").on("click", function () {
        $("#themeCustomizer").removeClass("active");
    });

    // Theme Switchers (12 separate)
    $("#theme1").click(() => setTheme("bg-theme bg-theme1"));
    $("#theme2").click(() => setTheme("bg-theme bg-theme2"));
    $("#theme3").click(() => setTheme("bg-theme bg-theme3"));
    $("#theme4").click(() => setTheme("bg-theme bg-theme4"));
    $("#theme5").click(() => setTheme("bg-theme bg-theme5"));
    $("#theme6").click(() => setTheme("bg-theme bg-theme6"));
    $("#theme7").click(() => setTheme("bg-theme bg-theme7"));
    $("#theme8").click(() => setTheme("bg-theme bg-theme8"));
    $("#theme9").click(() => setTheme("bg-theme bg-theme9"));
    $("#theme10").click(() => setTheme("bg-theme bg-theme10"));
    $("#theme11").click(() => setTheme("bg-theme bg-theme11"));
    $("#theme12").click(() => setTheme("bg-theme bg-theme12"));

    // Apply theme + save to localStorage
    function setTheme(themeClass) {
        $("body").attr("class", themeClass);
        localStorage.setItem("selectedTheme", themeClass);
    }

    // Load theme on refresh
    const savedTheme = localStorage.getItem("selectedTheme");
    if (savedTheme) {
        $("body").attr("class", savedTheme);
    }
});
