<div>
    <div x-data="{ selectedTask: null, selectedEmployee: null }">
    <div  class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">

        @hasexactroles('user')
            <div class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-black text-title-md dark:text-white">
                    <span x-data="greetingData()" x-text="greeting"></span>, {{ auth()->user()->name }}</span>
                </h2>
            </div>
        @endhasexactroles
        @hasanyrole('admin|editor')

            <div class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-black text-title-md2 dark:text-white">
                    Overzicht</span>
                </h2>
            </div>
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
                                {{ $tasksToday ?? 0 }}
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
                                {{ $tasksThisWeek ?? 0 }}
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
                                {{ $totalTasks ?? 0 }}
                            </h4>
                            <span class="text-sm font-medium">Taken totaal</span>
                        </div>

                    </div>
                </div>
                <!-- Card Item End -->


            </div>

            <div wire:ignore class="flex flex-col gap-3 mt-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-black text-title-md2 dark:text-white">
                    Snelkoppelingen</span>
                </h2>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7.5">

                <div
                    class="rounded-lg border border-stroke bg-white px-7.5 py-6 shadow-default dark:border-strokedark dark:bg-boxdark">

                    <div class="flex items-center justify-center">
                        <div>
                            <div x-cloak x-data="{ open: false }" class="relative">
                                <button @click="open = !open"
                                    class="inline-flex items-center justify-center gap-2.5 rounded-full bg-primary px-10 py-4 text-center font-medium text-white hover:bg-opacity-90 lg:px-8 xl:px-10">
                                    <span>
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                    Nieuwe taak
                                </button>

                                <div class="fixed inset-0 z-[999] bg-black bg-opacity-30 backdrop-filter backdrop-blur-sm"
                                    x-show="open" @click="open = false">
                                </div>



                                <div x-show="open" x-transition:enter="transition ease-out duration-300 transform"
                                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                                    x-transition:leave="transition ease-in duration-300 transform"
                                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                                    class="fixed inset-y-0 right-0 w-full overflow-auto bg-white shadow-lg dark:bg-boxdark z-999 md:w-1/2 lg:w-1/3 dark:bg-gray-800">
                                    <div class="relative p-6">
                                        <button type="button" @click="open = false"
                                            class="absolute text-gray-700 rounded-full top-4 right-4 dark:text-gray-300 hover:text-red-500">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                        <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100">Nieuwe taak
                                            aanmaken
                                        </h2>
                                        <form wire:submit="createTask">
                                            <div class="flex flex-col">


                                                <div class="mb-4">
                                                    <div class="w-full">
                                                        <label
                                                            class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                            Vestiging
                                                        </label>
                                                        <div x-data="{ isOptionSelected: false }"
                                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                                            <select wire:model.live="location"
                                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                                @change="isOptionSelected = true">
                                                                <option value="NIJ" class="text-body">Nijmegen
                                                                    (Hoofdkantoor)
                                                                </option>
                                                                <option value="HAR" class="text-body">Harderwijk</option>
                                                                <option value="MAA" class="text-body">Maastricht</option>
                                                                <option value="ROE" class="text-body">Roermond</option>



                                                            </select>

                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <div class="w-full">
                                                        <label
                                                            class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                            Afdeling
                                                        </label>
                                                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent dark:bg-form-input">
                                                            <select wire:model.live="dept"
                                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                                @change="isOptionSelected = true">
                                                                <option selected disabled value="" class="text-body">
                                                                    Selecteer een
                                                                    afdeling</option>
                                                                <option value="CRF" class="text-body">Customer
                                                                    Relationship Management &
                                                                    Finance
                                                                    (CRF)</option>
                                                                <option value="KAM" class="text-body">Kwaliteit &
                                                                    Managementsystemen (KAM)
                                                                </option>
                                                                <option value="HRM" class="text-body">Human Resource
                                                                    Management (HRM)
                                                                </option>
                                                                <option value="ICT" class="text-body">Informatie &
                                                                    Communicatietechnologie
                                                                    (ICT)
                                                                </option>
                                                                <option value="MCD" class="text-body">Marketing
                                                                    Communicatie & Design (MCD)
                                                                </option>
                                                                <option value="TEN" class="text-body">Liox tenders (TEN)
                                                                </option>
                                                                <option value="PRJ" class="text-body">Liox projecten
                                                                    (PRJ)</option>




                                                            </select>

                                                        </div>

                                                    </div>
                                                </div>


                                                <div class="mb-4">
                                                    <div class="w-full" x-data="{ hasError: false }"><!--  -->

                                                        <label
                                                            class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                            Toewijzen aan
                                                        </label>
                                                        <div x-data="selectEmployee({ selected: selectedEmployee, data: $wire.entangle('employees').live, emptyOptionsMessage: 'Geen personen gevonden.', name: 'name', placeholder: 'Selecteer of zoek een naam' })" x-init="init()"
                                                            @click.away="closeListbox()" @keydown.escape="closeListbox()"
                                                            class="relative">
                                                            <span class="inline-block w-full rounded-md shadow-sm ">
                                                                <button type="button" x-ref="button"
                                                                    @click="toggleListboxVisibility()"
                                                                    :aria-expanded="open" aria-haspopup="listbox"
                                                                    class="text-left w-full relative transition duration-150 ease-in-out rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary "
                                                                    :class="{ 'border-red-500 dark:border-red-500': hasError }">
                                                                    <span x-show="! open"
                                                                        x-text="value in options ? options[value] : placeholder"
                                                                        :class="{ 'text-gray-500': !(value in options) }"
                                                                        class="block truncate"></span>

                                                                    <input x-ref="search" x-show="open" x-model="search"
                                                                        @keydown.enter.stop.prevent="selectOption()"
                                                                        @keydown.arrow-up.prevent="focusPreviousOption()"
                                                                        @keydown.arrow-down.prevent="focusNextOption()"
                                                                        type="search"
                                                                        class="w-full h-full form-control focus:outline-none dark:bg-form-input dark:text-white" />

                                                                    <span
                                                                        class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                                                        <svg class="w-5 h-5 text-gray-400"
                                                                            viewBox="0 0 20 20" fill="none"
                                                                            stroke="currentColor">
                                                                            <path d="M7 7l3-3 3 3m0 6l-3 3-3-3"
                                                                                stroke-width="1.5" stroke-linecap="round"
                                                                                stroke-linejoin="round"></path>
                                                                        </svg>
                                                                    </span>
                                                                </button>
                                                            </span>

                                                            <div x-show="open"
                                                                x-transition:leave="transition ease-in duration-100"
                                                                x-transition:leave-start="opacity-100"
                                                                x-transition:leave-end="opacity-0" x-cloak
                                                                class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg dark:bg-form-input dark:text-white">
                                                                <ul x-ref="listbox"
                                                                    @keydown.enter.stop.prevent="selectOption()"
                                                                    @keydown.arrow-up.prevent="focusPreviousOption()"
                                                                    @keydown.arrow-down.prevent="focusNextOption()"
                                                                    role="listbox"
                                                                    :aria-activedescendant="focusedOptionIndex ? name + 'Option' +
                                                                        focusedOptionIndex : null"
                                                                    tabindex="-1"
                                                                    class="py-1 overflow-auto text-base leading-6 rounded-md shadow-xs max-h-60 focus:outline-none sm:text-sm sm:leading-5">
                                                                    <template x-for="(key, index) in Object.keys(options)"
                                                                        :key="index">
                                                                        <li :id="name + 'Option' + focusedOptionIndex"
                                                                            @click="selectOption(), hasError = false"
                                                                            @mouseenter="focusedOptionIndex = index"
                                                                            @mouseleave="focusedOptionIndex = null"
                                                                            role="option"
                                                                            :aria-selected="focusedOptionIndex === index"
                                                                            :class="{
                                                                                'text-white bg-indigo-600': index ===
                                                                                    focusedOptionIndex,
                                                                                'text-gray-900': index !==
                                                                                    focusedOptionIndex
                                                                            }"
                                                                            class="relative py-2 pl-3 text-gray-900 cursor-default select-none pr-9">
                                                                            <span x-text="Object.values(options)[index]"
                                                                                :class="{
                                                                                    'font-semibold': index ===
                                                                                        focusedOptionIndex,
                                                                                    'font-normal': index !==
                                                                                        focusedOptionIndex
                                                                                }"
                                                                                class="block font-normal truncate"></span>

                                                                            <span x-show="key === value"
                                                                                :class="{
                                                                                    'text-white': index ===
                                                                                        focusedOptionIndex,
                                                                                    'text-indigo-600': index !==
                                                                                        focusedOptionIndex
                                                                                }"
                                                                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600">
                                                                                <svg class="w-5 h-5" viewBox="0 0 20 20"
                                                                                    fill="currentColor">
                                                                                    <path fill-rule="evenodd"
                                                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                                        clip-rule="evenodd" />
                                                                                </svg>
                                                                            </span>
                                                                        </li>
                                                                    </template>

                                                                    <div x-show="! Object.keys(options).length"
                                                                        x-text="emptyOptionsMessage"
                                                                        class="px-3 py-2 text-gray-900 cursor-default select-none">
                                                                    </div>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        @error('selectedEmployee')
                                                            <span class="mt-1 text-xs text-red-500 dark:text-red-500"
                                                                x-init="hasError = true"
                                                                wire:key="{{ uniqid('selectedEmployee') }}" x-show="hasError">
                                                                {{ $message }}
                                                            </span>
                                                        @enderror

                                                    </div>

                                                </div>
                                                <div wire:loading.delay wire:target="words" class="spinner">Loading...
                                                </div>

                                                @if ($words !== null)
                                                    <div class="mb-4">
                                                        <div class="w-full" x-data="{ hasError: false }"><!--  -->

                                                            <label
                                                                class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                                Taak
                                                            </label>
                                                            <div x-data="selectTask({ selected: selectedTask, data: $wire.entangle('words'), emptyOptionsMessage: 'Geen woorden gevonden.', name: 'name', placeholder: 'Selecteer of zoek een woord' })" x-init="init()"
                                                                @click.away="closeListbox()"
                                                                @keydown.escape="closeListbox()" class="relative">
                                                                <span class="inline-block w-full rounded-md shadow-sm ">
                                                                    <button type="button" x-ref="button"
                                                                        @click="toggleListboxVisibility()"
                                                                        :aria-expanded="open" aria-haspopup="listbox"
                                                                        class="text-left w-full relative transition duration-150 ease-in-out rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary "
                                                                        :class="{ 'border-red-500 dark:border-red-500': hasError }">
                                                                        <span x-show="! open"
                                                                            x-text="value in options ? options[value] : placeholder"
                                                                            :class="{ 'text-gray-500': !(value in options) }"
                                                                            class="block truncate"></span>

                                                                        <input x-ref="search" x-show="open"
                                                                            x-model="search"
                                                                            @keydown.enter.stop.prevent="selectOption()"
                                                                            @keydown.arrow-up.prevent="focusPreviousOption()"
                                                                            @keydown.arrow-down.prevent="focusNextOption()"
                                                                            type="search"
                                                                            class="w-full h-full form-control focus:outline-none dark:bg-form-input dark:text-white" />

                                                                        <span
                                                                            class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                                                            <svg class="w-5 h-5 text-gray-400"
                                                                                viewBox="0 0 20 20" fill="none"
                                                                                stroke="currentColor">
                                                                                <path d="M7 7l3-3 3 3m0 6l-3 3-3-3"
                                                                                    stroke-width="1.5"
                                                                                    stroke-linecap="round"
                                                                                    stroke-linejoin="round"></path>
                                                                            </svg>
                                                                        </span>
                                                                    </button>
                                                                </span>

                                                                <div x-show="open"
                                                                    x-transition:leave="transition ease-in duration-100"
                                                                    x-transition:leave-start="opacity-100"
                                                                    x-transition:leave-end="opacity-0" x-cloak
                                                                    class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg dark:bg-form-input dark:text-white">
                                                                    <ul x-ref="listbox"
                                                                        @keydown.enter.stop.prevent="selectOption()"
                                                                        @keydown.arrow-up.prevent="focusPreviousOption()"
                                                                        @keydown.arrow-down.prevent="focusNextOption()"
                                                                        role="listbox"
                                                                        :aria-activedescendant="focusedOptionIndex ? name + 'Option' +
                                                                            focusedOptionIndex : null"
                                                                        tabindex="-1"
                                                                        class="py-1 overflow-auto text-base leading-6 rounded-md shadow-xs max-h-60 focus:outline-none sm:text-sm sm:leading-5">
                                                                        <template
                                                                            x-for="(key, index) in Object.keys(options)"
                                                                            :key="index">
                                                                            <li :id="name + 'Option' + focusedOptionIndex"
                                                                                @click="selectOption(), hasError = false"
                                                                                @mouseenter="focusedOptionIndex = index"
                                                                                @mouseleave="focusedOptionIndex = null"
                                                                                role="option"
                                                                                :aria-selected="focusedOptionIndex === index"
                                                                                :class="{
                                                                                    'text-white bg-indigo-600': index ===
                                                                                        focusedOptionIndex,
                                                                                    'text-gray-900': index !==
                                                                                        focusedOptionIndex
                                                                                }"
                                                                                class="relative py-2 pl-3 text-gray-900 cursor-default select-none pr-9">
                                                                                <span
                                                                                    x-text="Object.values(options)[index]"
                                                                                    :class="{
                                                                                        'font-semibold': index ===
                                                                                            focusedOptionIndex,
                                                                                        'font-normal': index !==
                                                                                            focusedOptionIndex
                                                                                    }"
                                                                                    class="block font-normal truncate"></span>

                                                                                <span x-show="key === value"
                                                                                    :class="{
                                                                                        'text-white': index ===
                                                                                            focusedOptionIndex,
                                                                                        'text-indigo-600': index !==
                                                                                            focusedOptionIndex
                                                                                    }"
                                                                                    class="absolute inset-y-0 right-0 flex items-center pr-4 text-indigo-600">
                                                                                    <svg class="w-5 h-5"
                                                                                        viewBox="0 0 20 20"
                                                                                        fill="currentColor">
                                                                                        <path fill-rule="evenodd"
                                                                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                                            clip-rule="evenodd" />
                                                                                    </svg>
                                                                                </span>
                                                                            </li>
                                                                        </template>

                                                                        <div x-show="! Object.keys(options).length"
                                                                            x-text="emptyOptionsMessage"
                                                                            class="px-3 py-2 text-gray-900 cursor-default select-none">
                                                                        </div>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            @error('taskType')
                                                                <span class="mt-1 text-xs text-red-500 dark:text-red-500"
                                                                    x-init="hasError = true"
                                                                    wire:key="{{ uniqid('taskType') }}" x-show="hasError">
                                                                    {{ $message }}
                                                                </span>
                                                            @enderror

                                                        </div>

                                                    </div>
                                                @endif

                                                <div class="mb-4">
                                                    <div class="w-full" x-data="{ hasError: false }">
                                                        <label
                                                            class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                            Beschrijving taak
                                                        </label>
                                                        <textarea rows="6" wire:model="taskDescription" placeholder="Voer hier de beschrijving in"
                                                            class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                                            :class="{ 'border-red-500 dark:border-red-500': hasError }" @input="hasError=false"></textarea>
                                                        @error('taskDescription')
                                                            <span class="mt-1 text-xs text-red-500 dark:text-red-500"
                                                                x-init="hasError = true"
                                                                wire:key="{{ uniqid('taskDescription') }}" x-show="hasError">
                                                                {{ $message }}
                                                            </span>
                                                        @enderror
                                                    </div>


                                                </div>
                                                <div class="mb-4">
                                                    <div class="w-full">
                                                        <label
                                                            class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                            Type taak
                                                        </label>
                                                        <div x-data="{ isOptionSelected: false }"
                                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                                            <select wire:model="taskClass"
                                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                                @change="isOptionSelected = true">
                                                                <option value="HT" class="text-body">HT (Hoofdtaak)
                                                                </option>
                                                                <option value="BT" class="text-body">BT (Bijtaak)
                                                                </option>
                                                                <option value="PT" class="text-body">PT (Projectaak)
                                                                </option>

                                                            </select>

                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <div class="w-full" x-data="{
                                                        hasError: false,
                                                        datePickerOpen: false,
                                                        datePickerValue: '',
                                                        selectedDate: $wire.entangle('taskDeadline'),
                                                        currentYear: new Date().getFullYear(),
                                                        currentWeek: (() => {
                                                            const today = new Date();
                                                            const firstDayOfYear = new Date(today.getFullYear(), 0, 1);
                                                            const pastDaysOfYear = (today - firstDayOfYear) / 86400000;
                                                            return Math.ceil((pastDaysOfYear + firstDayOfYear.getDay() + 1) / 7);
                                                        })(),
                                                        selectedWeek: null,
                                                        weeksInYear() {
                                                            return 52;
                                                        },
                                                        weekClicked(week) {
                                                            if (week >= this.currentWeek && this.currentYear >= new Date().getFullYear()) {
                                                                const firstDayOfYear = new Date(this.currentYear, 0, 1);
                                                                const daysToFriday = (week - 1) * 7 + 4; // Days to Friday (0-based index, so 4 is Friday)
                                                                const friday = new Date(firstDayOfYear);
                                                                friday.setDate(firstDayOfYear.getDate() + daysToFriday);

                                                                // Add 1 day to the calculated Friday date
                                                                friday.setDate(friday.getDate() + 1);

                                                                // Extract YYYY-MM-DD format without time
                                                                const isoDate = friday.toISOString().split('T')[0];
                                                                this.selectedDate = isoDate;
                                                                this.datePickerValue = `Week ${week}, ${this.currentYear}`;
                                                                this.selectedWeek = week;
                                                                this.datePickerOpen = false;
                                                                this.hasError = false;

                                                                // Emit a custom event to Livewire with the selected date
                                                            }
                                                        },

                                                        previousYear() {
                                                            if (this.currentYear > new Date().getFullYear()) {
                                                                this.currentYear--;
                                                                this.selectedWeek = null;
                                                            }
                                                        },
                                                        nextYear() {
                                                            this.currentYear++;
                                                            this.selectedWeek = null;
                                                        }
                                                    }" x-init="selectedWeek = currentWeek;
                                                    datePickerValue = '';"
                                                        x-cloak>
                                                        <div class="container">
                                                            <div class="w-full">
                                                                <label
                                                                    class="block mb-3 text-sm font-medium text-black dark:text-white">
                                                                    Deadline week
                                                                </label>
                                                                <div class="relative w-full">
                                                                    <input x-ref="datePickerInput" type="text"
                                                                        @click="datePickerOpen=!datePickerOpen"
                                                                        x-model="datePickerValue"
                                                                        x-on:keydown.escape="datePickerOpen=false"
                                                                        class="flex w-full h-10 px-5 py-3 text-sm bg-transparent border-[1.5px] rounded-md border-stroke font-normal text-black outline-none focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary "
                                                                        placeholder="Selecteer week" readonly
                                                                        :class="{ 'border-red-500 dark:border-red-500': hasError }"
                                                                        @input="hasError=false" />
                                                                    @error('taskDeadline')
                                                                        <span
                                                                            class="mt-1 text-xs text-red-500 dark:text-red-500"
                                                                            x-init="hasError = true"
                                                                            wire:key="{{ uniqid('taskDeadline') }}"
                                                                            x-show="hasError">
                                                                            {{ $message }}
                                                                        </span>
                                                                    @enderror
                                                                    <div @click="datePickerOpen=!datePickerOpen; if(datePickerOpen){ $refs.datePickerInput.focus() }"
                                                                        class="absolute top-0 right-0 px-3 py-2 cursor-pointer text-neutral-400 hover:text-neutral-500 dark:text-neutral-500 dark:hover:text-neutral-400">
                                                                        <svg class="w-6 h-6" fill="none"
                                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                                        </svg>
                                                                    </div>
                                                                    <div x-show="datePickerOpen" x-transition
                                                                        @click.away="datePickerOpen = false"
                                                                        class="absolute top-0 left-0 max-w-lg p-4 mt-12 antialiased bg-white border rounded-lg shadow w-[17rem] border-neutral-200/70 dark:bg-form-input dark:border-form-strokedark">
                                                                        <div
                                                                            class="flex items-center justify-between mb-2">
                                                                            <div>
                                                                                <span x-text="currentYear"
                                                                                    class="text-lg font-bold text-gray-800 dark:text-gray-300"></span>
                                                                            </div>
                                                                            <div>
                                                                                <button @click="previousYear()"
                                                                                    type="button"
                                                                                    class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer focus:outline-none focus:shadow-outline hover:bg-gray-100 dark:hover:bg-gray-600">
                                                                                    <svg class="inline-flex w-6 h-6 text-gray-400 dark:text-gray-300"
                                                                                        fill="none" viewBox="0 0 24 24"
                                                                                        stroke="currentColor">
                                                                                        <path stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="2"
                                                                                            d="M15 19l-7-7 7-7" />
                                                                                    </svg>
                                                                                </button>
                                                                                <button @click="nextYear()" type="button"
                                                                                    class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer focus:outline-none focus:shadow-outline hover:bg-gray-100 dark:hover:bg-gray-600">
                                                                                    <svg class="inline-flex w-6 h-6 text-gray-400 dark:text-gray-300"
                                                                                        fill="none" viewBox="0 0 24 24"
                                                                                        stroke="currentColor">
                                                                                        <path stroke-linecap="round"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-width="2"
                                                                                            d="M9 5l7 7-7 7" />
                                                                                    </svg>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                        <div class="grid grid-cols-7 gap-1">
                                                                            <template x-for="week in weeksInYear()"
                                                                                :key="week">
                                                                                <div @click="weekClicked(week)"
                                                                                    :class="{
                                                                                        'bg-neutral-200 dark:bg-gray-700': selectedWeek ===
                                                                                            week,
                                                                                        'text-gray-600 dark:text-gray-200 hover:bg-neutral-200 dark:hover:bg-gray-600': selectedWeek !==
                                                                                            week && (week >=
                                                                                                currentWeek ||
                                                                                                currentYear >
                                                                                                new Date().getFullYear()
                                                                                            ),
                                                                                        'bg-neutral-800 text-white dark:bg-neutral-800 dark:text-white hover:bg-opacity-75': selectedWeek ===
                                                                                            week,
                                                                                        'cursor-not-allowed text-gray-400 dark:text-gray-600 dark:bg-gray-800': week <
                                                                                            currentWeek &&
                                                                                            currentYear ===
                                                                                            new Date()
                                                                                            .getFullYear()
                                                                                    }"
                                                                                    class="flex items-center justify-center w-10 h-10 p-2 text-sm leading-none text-center rounded-full cursor-pointer">
                                                                                    W<span x-text="week"></span>
                                                                                </div>
                                                                            </template>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>





                                                <div class="flex justify-end">
                                                    <button type="button" @click="open = false"
                                                        class="px-4 py-2 mr-2 text-gray-700 bg-gray-300 rounded dark:bg-gray-600 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-500">Annuleren</button>
                                                    <button type="submit"
                                                        class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">Aanmaken</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                                </div>


                            </div>
                        </div>

                    </div>
                </div>


            </div>
        @endhasanyrole
    </div>

    <script>

function selectEmployee(config) {
                        return {
                            selected: config.selected,
                            data: config.data,
                            emptyOptionsMessage: config.emptyOptionsMessage ?? 'No results match your search.',
                            focusedOptionIndex: null,
                            name: config.name,
                            open: false,
                            options: {},
                            placeholder: config.placeholder ?? 'Select an option',
                            search: '',
                            value: config.selected, // Use the selected property to set the initial value

                            closeListbox: function() {
                                this.open = false;
                                this.focusedOptionIndex = null;
                                this.search = '';
                            },

                            focusNextOption: function() {
                                if (this.focusedOptionIndex === null) return this.focusedOptionIndex = Object.keys(this.options)
                                    .length - 1;
                                if (this.focusedOptionIndex + 1 >= Object.keys(this.options).length) return;
                                this.focusedOptionIndex++;
                                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                    block: "center",
                                });
                            },

                            focusPreviousOption: function() {
                                if (this.focusedOptionIndex === null) return this.focusedOptionIndex = 0;
                                if (this.focusedOptionIndex <= 0) return;
                                this.focusedOptionIndex--;
                                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                    block: "center",
                                });
                            },

                            init: function() {
                                this.options = this.data;
                                if (!(this.value in this.options)) this.value = null;

                                this.$watch('search', (value) => {
                                    if (!this.open || !value) return this.options = this.data;
                                    this.options = Object.keys(this.data)
                                        .filter(key => this.data[key].toLowerCase().includes(value.toLowerCase()))
                                        .reduce((options, key) => {
                                            options[key] = this.data[key];
                                            return options;
                                        }, {});
                                });

                                this.$watch('data', (value) => {
                                    if (!(this.value in this.options)) this.value = null;
                                    this.options = this.data;
                                });

                                this.$watch('selectedEmployee', (value) => {
                                    this.value = value; // Update value when selected changes

                                });
                            },

                            selectOption: function() {
                                if (!this.open) return this.toggleListboxVisibility();
                                this.value = Object.keys(this.options)[this.focusedOptionIndex];
                                this.selected = this.value;
                                this.closeListbox();
                                @this.set('selectedEmployee', this.value);

                            },

                            toggleListboxVisibility: function() {
                                if (this.open) {
                                    this.$refs.search.focus();
                                } else {
                                    this.focusedOptionIndex = Object.keys(this.options).indexOf(this.value);
                                    if (this.focusedOptionIndex < 0) this.focusedOptionIndex = 0;
                                    this.open = true;
                                    this.$nextTick(() => {
                                        this.$refs.search.focus();
                                        this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                            block: "nearest",
                                        });
                                    });
                                }
                            },
                        }
                    }


                    function selectTask(config) {
                        return {
                            selected: config.selected,
                            data: config.data,
                            emptyOptionsMessage: config.emptyOptionsMessage ?? 'No results match your search.',
                            focusedOptionIndex: null,
                            name: config.name,
                            open: false,
                            options: {},
                            placeholder: config.placeholder ?? 'Select an option',
                            search: '',
                            value: config.selected, // Use the selected property to set the initial value

                            closeListbox: function() {
                                this.open = false;
                                this.focusedOptionIndex = null;
                                this.search = '';
                            },

                            focusNextOption: function() {
                                if (this.focusedOptionIndex === null) return this.focusedOptionIndex = Object.keys(this.options)
                                    .length - 1;
                                if (this.focusedOptionIndex + 1 >= Object.keys(this.options).length) return;
                                this.focusedOptionIndex++;
                                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                    block: "center",
                                });
                            },

                            focusPreviousOption: function() {
                                if (this.focusedOptionIndex === null) return this.focusedOptionIndex = 0;
                                if (this.focusedOptionIndex <= 0) return;
                                this.focusedOptionIndex--;
                                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                    block: "center",
                                });
                            },

                            init: function() {
                                this.options = this.data;
                                if (!(this.value in this.options)) this.value = null;

                                this.$watch('search', (value) => {
                                    if (!this.open || !value) return this.options = this.data;
                                    this.options = Object.keys(this.data)
                                        .filter(key => this.data[key].toLowerCase().includes(value.toLowerCase()))
                                        .reduce((options, key) => {
                                            options[key] = this.data[key];
                                            return options;
                                        }, {});
                                });

                                this.$watch('data', (value) => {
                                    if (!(this.value in this.options)) this.value = null;
                                    this.options = this.data;
                                });


                                this.$watch('selectedTask', (value) => {
                                    this.value = value; // Update value when selected changes
                                    console.log(value)
                                });

                            },

                            selectOption: function() {
                                if (!this.open) return this.toggleListboxVisibility();
                                this.value = Object.keys(this.options)[this.focusedOptionIndex];
                                this.selected = this.value;
                                this.closeListbox();
                                @this.set('taskType', this.value);

                            },

                            toggleListboxVisibility: function() {
                                if (this.open) {
                                    this.$refs.search.focus();
                                } else {
                                    this.focusedOptionIndex = Object.keys(this.options).indexOf(this.value);
                                    if (this.focusedOptionIndex < 0) this.focusedOptionIndex = 0;
                                    this.open = true;
                                    this.$nextTick(() => {
                                        this.$refs.search.focus();
                                        this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                            block: "nearest",
                                        });
                                    });
                                }
                            },
                        }
                    }


        function greetingData() {
            return {
                greeting: '',
                init() {
                    const hour = new Date().getHours();
                    if (hour < 12) {
                        this.greeting = 'Goedemorgen'; // Good morning
                    } else if (hour < 18) {
                        this.greeting = 'Goedemiddag'; // Good afternoon
                    } else {
                        this.greeting = 'Goedenavond'; // Good evening
                    }
                }
            }
        }
    </script>
</div>
</div>
