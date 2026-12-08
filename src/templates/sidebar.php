<aside class="fixed left-0 top-0 bottom-0 w-64 bg-white border-r border-slate-200">

            <!-- Logo -->
            <div class="h-24 flex flex-col items-center justify-center border-b border-slate-100">

                <div class="w-12 h-12 flex items-center justify-center">
                    <span class="text-4xl">🎓</span>
                </div>

                <h1 class="text-blue-700 font-bold text-base mt-1">
                    PKL online
                </h1>

            </div>


            <!-- MENU -->
            <nav class="px-4 py-6 space-y-2">

                <?php if ($_SESSION["user_role"] === "admin") : ?>
                <!-- BERANDA -->
                <a href="index.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl bg-blue-50 text-blue-700 font-semibold">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />

                    </svg>

                    <span class="text-sm">
                        Beranda
                    </span>

                </a>

                <!-- Data Siswa -->
                <a href="siswa.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <rect x="3" y="4" width="18" height="16"
                            rx="1" stroke-width="1.8" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M7 8h10M7 12h10M7 16h5" />

                    </svg>

                    <span class="text-sm">
                        Data Siswa
                    </span>

                </a>

                <!-- TEMPAT PKL -->
                <a href="tempat.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <rect x="3" y="4" width="18" height="16"
                            rx="1" stroke-width="1.8" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M7 8h10M7 12h10M7 16h5" />

                    </svg>

                    <span class="text-sm">
                        Tempat PKL
                    </span>

                </a>

                <!-- LAPORAN -->
                <a href="laporan.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M6 3h9l4 4v14H6z" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M14 3v5h5M9 13h6M9 17h6" />

                    </svg>

                    <span class="text-sm">
                        Laporan
                    </span>

                </a>


                <!-- PROFIL -->
                <a href="profile.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <circle cx="12" cy="8" r="3"
                            stroke-width="1.8" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M5 21c0-4 3-7 7-7s7 3 7 7" />

                    </svg>

                    <span class="text-sm">
                        Profil
                    </span>

                </a>


                <!-- LOGOUT -->
                <a onclick="return confirm('Yakin ingin keluar ?')" href="logout.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-red-50 hover:text-red-600 transition mt-4">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M10 17l5-5-5-5M15 12H3" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M14 4h5v16h-5" />

                    </svg>

                    <span class="text-sm">
                        Logout
                    </span>

                </a>
                <?php else : ?>
                    <a href="index.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl bg-blue-50 text-blue-700 font-semibold">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6" />

                    </svg>

                    <span class="text-sm">
                        Beranda
                    </span>

                </a>

                <!-- TEMPAT PKL -->
                <a href="tempat.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <rect x="3" y="4" width="18" height="16"
                            rx="1" stroke-width="1.8" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M7 8h10M7 12h10M7 16h5" />

                    </svg>

                    <span class="text-sm">
                        Tempat PKL
                    </span>

                </a>

                <!-- LAPORAN -->
                <a href="laporan.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M6 3h9l4 4v14H6z" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M14 3v5h5M9 13h6M9 17h6" />

                    </svg>

                    <span class="text-sm">
                        Laporan
                    </span>

                </a>


                <!-- PROFIL -->
                <a href="profile.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-blue-50 transition">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <circle cx="12" cy="8" r="3"
                            stroke-width="1.8" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M5 21c0-4 3-7 7-7s7 3 7 7" />

                    </svg>

                    <span class="text-sm">
                        Profil
                    </span>

                </a>


                <!-- LOGOUT -->
                <a onclick="return confirm('Yakin ingin keluar ?')" href="logout.php"
                    class="flex items-center gap-4 px-4 py-3 rounded-xl text-blue-700 hover:bg-red-50 hover:text-red-600 transition mt-4">

                    <svg class="w-6 h-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M10 17l5-5-5-5M15 12H3" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M14 4h5v16h-5" />

                    </svg>

                    <span class="text-sm">
                        Logout
                    </span>

                </a>
                <?php endif; ?>


            </nav>

        </aside>