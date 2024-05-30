<div>
    <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">
            <!-- Card Item Start -->
            <div
                class="rounded-lg border border-stroke bg-white px-7.5 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
                <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                    <span class="text-primary dark:text-white">
                        <i class="fa-regular fa-calendar-day "></i>

                    </span>
                </div>

                <div class="flex items-end justify-between mt-4">
                    <div>
                        <h4 class="mb-2 font-bold text-black text-title-md dark:text-white">
                            {{ $dayTasksTotal ?? 0 }}
                        </h4>
                        <span class="text-sm font-medium">Taken vandaag</span>
                    </div>

                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div
                class="rounded-lg border border-stroke bg-white px-7.5 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
                <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                    <span class="text-primary dark:text-white">
                        <i class="fa-regular fa-calendar-week"></i>

                    </span>
                </div>

                <div class="flex items-end justify-between mt-4">
                    <div>
                        <h4 class="mb-2 font-bold text-black text-title-md dark:text-white">
                            {{ $weekTasksTotal ?? 0 }}
                        </h4>
                        <span class="text-sm font-medium">Taken deze week</span>
                    </div>

                </div>
            </div>
            <!-- Card Item End -->

            <!-- Card Item Start -->
            <div
                class="rounded-lg border border-stroke bg-white px-7.5 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">
                <div class="flex h-11.5 w-11.5 items-center justify-center rounded-full bg-meta-2 dark:bg-meta-4">
                    <span class="text-primary dark:text-white">
                        <i class="fa-regular fa-calendars"></i>
                    </span>
                </div>

                <div class="flex items-end justify-between mt-4">
                    <div>
                        <h4 class="mb-2 font-bold text-black text-title-md dark:text-white">
                            {{ $tasksTotal ?? 0 }}
                        </h4>
                        <span class="text-sm font-medium">Taken totaal</span>
                    </div>

                </div>
            </div>
            <!-- Card Item End -->


        </div>

        <div class="mt-4 grid grid-cols-12 gap-4 md:mt-6 md:gap-6 2xl:mt-7.5 2xl:gap-7.5">
            <!-- ====== Chart One Start -->
            <include src="./partials/chart-01.html" />
            <!-- ====== Chart One End -->

            <!-- ====== Chart Two Start -->
            <include src="./partials/chart-02.html" />
            <!-- ====== Chart Two End -->

            <!-- ====== Chart Three Start -->
            <include src="./partials/chart-03.html" />
            <!-- ====== Chart Three End -->

            <!-- ====== Map One Start -->
            <include src="./partials/map-01.html" />
            <!-- ====== Map One End -->

            <!-- ====== Table One Start -->
            <div class="col-span-12 xl:col-span-8">
                <include src="./partials/table-01.html" />
            </div>
            <!-- ====== Table One End -->


        </div>
    </div>
</div>
