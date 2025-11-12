import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");
  const mobileButton = document.getElementById("mobileSidebarButton");
  const toggleSidebarButton = document.getElementById("toggleSidebarButton");
  const sidebarIcon = document.getElementById("sidebarIcon");
  const sidebarTitle = document.getElementById("sidebarTitle");
  const profileBtn = document.getElementById("profileButton");
  const dropdown = document.getElementById("profileDropdown");

  // Toggle sidebar for mobile
  mobileButton.addEventListener("click", () => {
    sidebar.classList.toggle("-translate-x-full");
    overlay.classList.toggle("hidden");
    // Reset to full view when opening on mobile
    if (!sidebar.classList.contains("-translate-x-full")) {
      sidebar.classList.remove("w-16");
      sidebar.classList.add("w-64");
      sidebar.dataset.collapsed = "false";
      sidebarIcon.classList.add("hidden");
      sidebarTitle.classList.remove("hidden");
      document
        .querySelectorAll(".sidebar-text")
        .forEach((text) => text.classList.remove("hidden"));
      document
        .querySelectorAll(".dropdown-icon")
        .forEach((icon) => icon.classList.remove("hidden"));
      document
        .querySelectorAll(".dropdown-menu")
        .forEach((menu) => menu.classList.add("hidden"));
    }
  });

  // Overlay click closes sidebar
  overlay.addEventListener("click", () => {
    sidebar.classList.add("-translate-x-full");
    overlay.classList.add("hidden");
  });

  // Toggle sidebar collapse for desktop
  toggleSidebarButton.addEventListener("click", () => {
    const isCollapsed = sidebar.dataset.collapsed === "true";
    sidebar.dataset.collapsed = !isCollapsed;
    sidebar.classList.toggle("w-16", !isCollapsed);
    sidebar.classList.toggle("w-64", isCollapsed);
    sidebarIcon.classList.toggle("hidden", isCollapsed);
    sidebarTitle.classList.toggle("hidden", !isCollapsed);
    document.querySelectorAll(".sidebar-text").forEach((text) => {
      text.classList.toggle("hidden", !isCollapsed);
    });
    document.querySelectorAll(".dropdown-icon").forEach((icon) => {
      icon.classList.toggle("hidden", !isCollapsed);
    });
    document.querySelectorAll(".dropdown-menu").forEach((menu) => {
      menu.classList.add("hidden"); // Close dropdowns when collapsing
    });

    const sidebarLinks = document.querySelectorAll(".sidebar_links");
    !isCollapsed &&
      (sidebarLinks.forEach((link) => link.classList.remove("!px-3")),
      sidebarLinks.forEach((link) => link.classList.add("!px-1")));
  });

  // Dropdown toggle
  function toggleDropdown(el) {
    if (sidebar.dataset.collapsed === "true") return; // Disable dropdown in collapsed state
    const dropdown = el.nextElementSibling;
    if (dropdown) {
      dropdown.classList.toggle("hidden");
      const icon = el.querySelector(".dropdown-icon");
      if (icon) icon.classList.toggle("rotate-90");
    }
  }

  // Profile dropdown
  profileBtn.addEventListener("click", () => {
    dropdown.classList.toggle("hidden");
    // Animate dropdown appearance
    if (!dropdown.classList.contains("hidden")) {
      dropdown.classList.remove("opacity-0", "scale-95");
      dropdown.classList.add("opacity-100", "scale-100");
    } else {
      dropdown.classList.remove("opacity-100", "scale-100");
      dropdown.classList.add("opacity-0", "scale-95");
    }
  });

  // Close dropdown when clicking outside
  document.addEventListener("click", (e) => {
    if (!profileBtn.contains(e.target) && !dropdown.contains(e.target)) {
      dropdown.classList.add("hidden", "opacity-0", "scale-95");
    }
  });

  // Filter Panel Toggle
  const filterButton = document.getElementById("filterButton");
  const filterPanel = document.getElementById("filterPanel");
  filterButton.addEventListener("click", () => {
    filterPanel.classList.toggle("hidden");
  });

  // Table Functionality
  const tableBody = document.getElementById("tableBody");
  const searchInput = document.getElementById("searchInput");
  const roleFilter = document.getElementById("roleFilter");
  const statusFilter = document.getElementById("statusFilter");
  const dateFilter = document.getElementById("dateFilter");
  const applyFilters = document.getElementById("applyFilters");
  const clearFilters = document.getElementById("clearFilters");
  const prevPage = document.getElementById("prevPage");
  const nextPage = document.getElementById("nextPage");
  const paginationInfo = document.getElementById("paginationInfo");
  const totalEntries = document.getElementById("totalEntries");

  let currentPage = 1;
  const rowsPerPage = 5;
  let tableData = Array.from(tableBody.children);
  let sortDirection = {};

  // Search Function
  searchInput.addEventListener("input", () => {
    currentPage = 1;
    applyTableFilters();
  });

  // Filter Function
  applyFilters.addEventListener("click", () => {
    currentPage = 1;
    applyTableFilters();
  });

  // Clear Filters
  clearFilters.addEventListener("click", () => {
    roleFilter.value = "";
    statusFilter.value = "";
    dateFilter.value = "";
    searchInput.value = "";
    currentPage = 1;
    applyTableFilters();
  });

  // Pagination Functions
  prevPage.addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      applyTableFilters();
    }
  });

  nextPage.addEventListener("click", () => {
    const totalPages = Math.ceil(tableData.length / rowsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      applyTableFilters();
    }
  });

  function applyTableFilters() {
    const searchTerm = searchInput.value.toLowerCase();
    const selectedRole = roleFilter.value;
    const selectedStatus = statusFilter.value;
    const selectedDate = dateFilter.value;

    let filteredData = tableData.filter((row) => {
      const name = row.children[1].textContent.toLowerCase();
      const email = row.children[2].textContent.toLowerCase();
      const role = row.dataset.role;
      const status = row.dataset.status;
      const date = row.dataset.date;

      return (
        (name.includes(searchTerm) || email.includes(searchTerm)) &&
        (selectedRole === "" || role === selectedRole) &&
        (selectedStatus === "" || status === selectedStatus) &&
        (selectedDate === "" || date === selectedDate)
      );
    });

    const start = (currentPage - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    const paginatedData = filteredData.slice(start, end);

    tableBody.innerHTML = "";
    paginatedData.forEach((row) => tableBody.appendChild(row));

    // Update Pagination Info
    const totalFiltered = filteredData.length;
    paginationInfo.textContent = `${start + 1} to ${Math.min(end, totalFiltered)}`;
    totalEntries.textContent = totalFiltered;

    // Update Pagination Buttons
    prevPage.disabled = currentPage === 1;
    nextPage.disabled = end >= totalFiltered;
  }

  // Sorting Function
  function sortTable(columnIndex) {
    const key = columnIndex === 0 ? "id" : "name";
    sortDirection[key] = !sortDirection[key]
      ? "asc"
      : sortDirection[key] === "asc"
      ? "desc"
      : "asc";

    tableData.sort((a, b) => {
      let valueA = a.children[columnIndex].textContent;
      let valueB = b.children[columnIndex].textContent;

      if (columnIndex === 0) {
        valueA = parseInt(valueA);
        valueB = parseInt(valueB);
      } else {
        valueA = valueA.toLowerCase();
        valueB = valueB.toLowerCase();
      }

      if (sortDirection[key] === "asc") {
        return valueA > valueB ? 1 : -1;
      } else {
        return valueA < valueB ? 1 : -1;
      }
    });

    applyTableFilters();
  }

  // Initialize Table
  applyTableFilters();




