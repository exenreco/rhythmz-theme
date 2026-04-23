function initMenuPage() {
  const main = document.querySelector(".rhythmz-admin-wrapper");

  if( ! main )  return;

  let 
  isSidebarOpen = true,
  activePage = "welcome";

  main.addEventListener("click", (e) => {
    const 
    sidebar = e.target.closest(".sidebar"),
    sidebarNav = e.target.closest("nav"),
    header = e.target.closest(".header"),
    sidebarMenu = header.querySelector("button.menu"),
    sidebarActive = sidebarNav.closest("button");

    // Toggle sidebar
    if( sidebar ) {
      e.preventDefault();
      isSidebarOpen = !isSidebarOpen;

      if( isSidebarOpen ) {
        sidebar.classList.add("w-64 opacity-100");
        sidebar.classList.remove("w-0 opacity-0");
      } else {
        sidebar.classList.add("w-0 opacity-0");
        sidebar.classList.remove("w-64 opacity-100");
      }
    }

    if( sidebarMenu ) {
      e.preventDefault();
      alert();
      sidebarMenu.dataset.state = sidebarMenu.dataset.state === "open" 
      ? "closed" : "open";

      if( sidebarMenu.dataset.state === "open" ) {
        sidebarMenu.querySelector('.open').style = "display: block";
        sidebarMenu.querySelector('.closed').style = "display: none";
      } else {
        sidebarMenu.querySelector('.open').style = "display: none";
        sidebarMenu.querySelector('.closed').style = "display: block";
      }
    }

    // set sidebar active page
    if( sidebarActive ) {
      e.preventDefault();
      activePage = sidebarActive.dataset.page;
      sidebarActive.classList.remove(
        "text-slate-400",
        "hover:bg-slate-800/50",
        "hover:text-slate-200",
      );
      sidebarActive.classList.add(
        "bg-cyan-500/10", 
        "text-cyan-400", 
        "border-l-2", 
        "border-cyan-400"
      );
      sidebarActive.querySelector("svg").classList.add(
        "drop-shadow-[0_0_8px_rgba(34,211,238,0.8)]"
      );
    }
  });
}

document.addEventListener("DOMContentLoaded", initMenuPage);
