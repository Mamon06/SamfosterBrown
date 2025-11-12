   <aside id="sidebar"
       class="bg-[hsl(222,47%,11%)] text-[hsl(210,40%,98%)] shadow-xl transition-all duration-300 fixed lg:static -translate-x-full lg:translate-x-0 z-50 w-64 h-screen"
       data-collapsed="false">
       <!-- Sidebar Header -->
       <div class="flex h-16 items-center justify-center border-b border-[hsl(222,47%,15%)]">
           <div class="flex items-center gap-3">
               <svg id="sidebarIcon" class="hidden h-6 w-6 text-[hsl(217,91%,60%)]" xmlns="http://www.w3.org/2000/svg"
                   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                   stroke-linejoin="round">
                   <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                   <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                   <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                   <rect width="7" height="5" x="3" y="16" rx="1"></rect>
               </svg>
               <h1 id="sidebarTitle" class="text-xl font-bold text-[hsl(217,91%,60%)]">
                   AdminPro
               </h1>
           </div>
       </div>

       <!-- Sidebar Navigation -->
       <nav class="flex-1 overflow-y-auto p-4 no-scrollbar">
           <ul class="space-y-2">
               <!-- Dashboard -->
               <li>
                   <a href="{{ route('dashboard') }}"
                       class="sidebar_links flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-[hsl(222,47%,20%)] hover:text-[hsl(217,91%,60%)] font-medium">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                           fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                           stroke-linejoin="round" class="lucide lucide-layout-dashboard h-5 w-5 flex-shrink-0">
                           <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                           <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                           <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                           <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                       </svg>
                       <span class="sidebar-text">Dashboard</span>
                   </a>
               </li>

               <!-- Data Tables -->
               <li>
                   <a href="{{ route('badges.category') }}"
                       class="sidebar_links flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-[hsl(222,47%,20%)] hover:text-[hsl(217,91%,60%)]">
                       <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                           fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                           stroke-linejoin="round" class="lucide lucide-table h-5 w-5 flex-shrink-0">
                           <path d="M12 3v18"></path>
                           <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                           <path d="M3 9h18"></path>
                           <path d="M3 15h18"></path>
                       </svg>
                       <span class="sidebar-text"> Category</span>
                   </a>
               </li>
           </ul>
       </nav>
   </aside>
