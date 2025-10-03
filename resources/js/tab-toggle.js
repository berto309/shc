function openTab(event, tabClass) {
  let tabcontent, tablinks;

  // Hide all tab content
  tabcontent = document.querySelectorAll(".tab-content");
  tabcontent.forEach(function (tc) {
    tc.style.display = "none";
  });

  // Remove active classes from all tab links
  tablinks = document.querySelectorAll(".tab-link");
  tablinks.forEach(function (tl) {
    tl.classList.remove("bg-[#1B98B0]", "text-white", "rounded-md");
    tl.classList.add("text-black");
  });

  // Show the selected tab content and apply active classes to the tab link
  document.querySelectorAll("." + tabClass).forEach(function (el) {
    el.style.display = "block";
  });
  event.currentTarget.classList.remove("text-black");
  event.currentTarget.classList.add("bg-[#1B98B0]", "text-white", "rounded-md");
}

// Set default active tab when the page loads for the first time
document.addEventListener("DOMContentLoaded", function () {
  // Trigger a click only on the first load.
  let defaultTab = document.querySelector(
    '.tab-link[data-target="PersonalInfo"]'
  );
  if (defaultTab) {
    defaultTab.click();
  }
});
