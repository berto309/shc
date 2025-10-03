
<nav
         class="fixed top-0 z-50  w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700"
      >
         <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
               <div
                  class="flex items-center justify-start rtl:justify-end space-x-3"
               >
                  <button
                     data-drawer-target="sidebar-multi-level-sidebar"
                     data-drawer-toggle="sidebar-multi-level-sidebar"
                     aria-controls="sidebar-multi-level-sidebar"
                     type="button"
                     class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                  >
                     <span class="sr-only">Open sidebar</span>
                     <svg
                        class="w-6 h-6"
                        aria-hidden="true"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg"
                     >
                        <path
                           clip-rule="evenodd"
                           fill-rule="evenodd"
                           d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"
                        ></path>
                     </svg>
                  </button>
                  <a
                     href="./../admin"
                     class="flex ms-2 md:me-24 items-center"
                  >
                     <img
                        src="./../../resources/images/shc.png-removebg-preview.png"
                        class="h-14 me-3"
                        alt="Shc logo"
                     />
                     <span class="font-medium hidden md:block"
                        >Office Automation System</span
                     >
                  </a>
               </div>
               <div class="flex items-center">
                  <div class="flex items-center ms-3">
                     <div>
                        <button
                           type="button"
                           class="flex text-sm bg-gray-100 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600 mr-5"
                           aria-expanded="false"
                           data-dropdown-toggle="dropdown-user"
                        >
                           <span class="sr-only">Open user menu</span>
                           <img
                              class="w-8 h-8 rounded-full"
                              src="./../../resources/images/shc.png-removebg-preview.png"
                              alt="user photo"
                           />
                        </button>
                     </div>
                     <div
                        class="z-10 hidden -mr-2 text-base list-none bg-white rounded shadow"
                        id="dropdown-user"
                    >
                       
                        <div class="px-4 py-4" role="none">
                           <p
                              class="text-sm text-gray-900 dark:text-white font-medium"
                              role="none"
                           >
                             <?=$login_session;?>
                           </p>
                           <p
                              class="text-sm font-normal text-gray-900 truncate dark:text-gray-300"
                              role="none"
                           >
                            <?= convertRole($login_roles)?> 
                           </p>
                        </div>
                       <ul class="py-1 border-t border-gray-200" role="none">
                           <li>
                              <a
                                 href="./../admin/profile.php"
                                 class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-400 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                 role="menuitem"
                                 >Profile</a
                              >
                           </li>
                           <li>
                              <a
                                 href="./../admin/change-password.php"
                                 class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-400 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                 role="menuitem"
                                 >Change Password</a
                              >
                           </li>
                           <li>
                              <a
                                 href="./../../includes/links/logout.php"
                                 class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-400 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                 role="menuitem"
                                 >Sign out</a
                              >
                           </li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </nav>

      

   