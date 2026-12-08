<header
                class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">

                <div>

                    <h2 class="text-xl font-semibold text-slate-800">
                        Beranda
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Sistem Pendaftaran PKL Online
                    </p>

                </div>


                <!-- PROFILE -->
                <div class="flex items-center gap-3">

                    <button
                        class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-500">

                        <svg class="w-5 h-5" fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M15 17h5l-1.5-1.5V11a6 6 0 10-12 0v4.5L5 17h5" />

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M10 20h4" />

                        </svg>

                    </button>


                    <div
                        class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">

                        <span class="font-semibold text-blue-700">
                            M
                        </span>

                    </div>

                    <div>

                        <p class="text-sm font-semibold text-slate-700">
                            <?php echo $_SESSION["name"]; ?>
                        </p>

                        <p class="text-xs text-slate-400">
                            <?php echo $_SESSION["user_role"]; ?>
                        </p>

                    </div>

                </div>

            </header>
