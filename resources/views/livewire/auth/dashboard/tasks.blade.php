<div>
    <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">

        <div class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-bold text-black text-title-md2 dark:text-white">
                Taken {{ request()->route('department') }}
            </h2>

            <nav>
                <ol class="flex items-center gap-2">
                    <li>
                        <a class="font-medium">Afdelingen /</a>
                    </li>
                    <li class="font-medium text-primary">{{ request()->route('department') }}</li>
                </ol>
                </ol>
            </nav>
        </div>







        <div class="relative mb-4 overflow-x-auto rounded-lg shadow-sm">
            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                <thead
                    class="bg-[#F9FAFB] dark:bg-meta-4 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Taak</th>
                        <th scope="col" class="px-6 py-3">Verantwoordelijke</th>
                        <th scope="col" class="px-6 py-3">Afdeling</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-boxdark">
                    <tr class="border-b border-[#EEEEEE] dark:border-strokedark last:border-b-0"
                        x-data="{ open: false }">
                        <th scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            Apple MacBook Pro 17"
                        </th>
                        <td class="px-6 py-4">Silver</td>
                        <td class="px-6 py-4">Laptop</td>
                        <td class="px-6 py-4">$2999</td>

                    </tr>


                    <!-- Add more rows with hardcoded data and Alpine.js directives as needed -->
                </tbody>
            </table>

        </div>


        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                class="inline-flex items-center justify-center gap-2.5 rounded-full bg-primary px-10 py-4 text-center font-medium text-white hover:bg-opacity-90 lg:px-8 xl:px-10">
                <span>
                    <i class="fa-solid fa-plus"></i>
                </span>
                Nieuwe taak
            </button>

            <div class="fixed inset-0 z-[999] bg-black bg-opacity-30 backdrop-filter backdrop-blur-sm" x-show="open"
                @click="open = false">
            </div>



            <div x-show="open" x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-300 transform" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="fixed inset-y-0 right-0 w-full overflow-auto bg-white shadow-lg dark:bg-boxdark z-999 md:w-1/2 lg:w-1/3 dark:bg-gray-800">
                <div class="relative p-6">
                    <button type="button" @click="open = false"
                        class="absolute text-gray-700 rounded-full top-4 right-4 dark:text-gray-300 hover:text-red-500">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100">Nieuwe taak aanmaken
                    </h2>
                    <form>
                        <div class="flex flex-col">


                            <div class="mb-4">
                                <div class="w-full "><!--  -->

                                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                        Toewijzen aan
                                    </label>
                                    <div wire:ignore.self x-data="select({ data: $wire.entangle('employees'), emptyOptionsMessage: 'Geen personen gevonden.', name: 'name', placeholder: 'Selecteer of zoek een naam' })" x-init="init()"
                                        @click.away="closeListbox()" @keydown.escape="closeListbox()" class="relative">
                                        <span class="inline-block w-full rounded-md shadow-sm ">
                                            <button type="button" x-ref="button" @click="toggleListboxVisibility()"
                                                :aria-expanded="open" aria-haspopup="listbox"
                                                class="text-left w-full relative transition duration-150 ease-in-out rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                                                <span x-show="! open"
                                                    x-text="value in options ? options[value] : placeholder"
                                                    :class="{ 'text-gray-500': !(value in options) }"
                                                    class="block truncate"></span>

                                                <input x-ref="search" x-show="open" x-model="search"
                                                    @keydown.enter.stop.prevent="selectOption()"
                                                    @keydown.arrow-up.prevent="focusPreviousOption()"
                                                    @keydown.arrow-down.prevent="focusNextOption()" type="search"
                                                    class="w-full h-full form-control focus:outline-none dark:bg-form-input dark:text-white" />

                                                <span
                                                    class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                                    <svg class="w-5 h-5 text-gray-400" viewBox="0 0 20 20"
                                                        fill="none" stroke="currentColor">
                                                        <path d="M7 7l3-3 3 3m0 6l-3 3-3-3" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </span>
                                            </button>
                                        </span>

                                        <div x-show="open" x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                            x-cloak
                                            class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg dark:bg-form-input dark:text-white">
                                            <ul x-ref="listbox" @keydown.enter.stop.prevent="selectOption()"
                                                @keydown.arrow-up.prevent="focusPreviousOption()"
                                                @keydown.arrow-down.prevent="focusNextOption()" role="listbox"
                                                :aria-activedescendant="focusedOptionIndex ? name + 'Option' + focusedOptionIndex : null"
                                                tabindex="-1"
                                                class="py-1 overflow-auto text-base leading-6 rounded-md shadow-xs max-h-60 focus:outline-none sm:text-sm sm:leading-5">
                                                <template x-for="(key, index) in Object.keys(options)"
                                                    :key="index">
                                                    <li :id="name + 'Option' + focusedOptionIndex"
                                                        @click="selectOption()" @mouseenter="focusedOptionIndex = index"
                                                        @mouseleave="focusedOptionIndex = null" role="option"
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
                                                    class="px-3 py-2 text-gray-900 cursor-default select-none"></div>
                                            </ul>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <div class="mb-4">

                                <div class="w-full">
                                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                        Type taak
                                    </label>
                                    <input type="text" placeholder="Voorbeeld: Logo ontwerpen"
                                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary">
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="w-full">

                                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                        Beschrijving taak
                                    </label>
                                    <textarea rows="6" placeholder="Voer hier de beschrijving in"
                                        class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"></textarea>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="w-full">
                                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                        Prioriteit
                                    </label>
                                    <div x-data="{ isOptionSelected: false }"
                                        class="relative z-20 bg-transparent dark:bg-form-input">
                                        <select
                                            class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                            :class="isOptionSelected && 'text-black dark:text-white'"
                                            @change="isOptionSelected = true">
                                            <option disabled selected value="" class="text-body">
                                                Kies prioriteit
                                            </option>
                                            <option value="1" class="text-body">1 | Normaal ✔️ </option>
                                            <option value="2" class="text-body">
                                                2 | Middel ⚠️
                                            </option>
                                            <option value="3" class="text-body">
                                                3 | Hoog 🚨
                                            </option>
                                        </select>

                                    </div>

                                </div>
                            </div>

                            <div class="mb-4">

                                <div wire:ignore class="w-full">
                                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                        Deadline
                                    </label>
                                    <div class="relative">
                                        <input wire:model="deadline"
                                            class="form-datepicker w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                                            placeholder="mm/dd/yyyy" data-class="flatpickr-right" />

                                        <div
                                            class="absolute inset-0 left-auto flex items-center pointer-events-none right-5">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M15.7504 2.9812H14.2879V2.36245C14.2879 2.02495 14.0066 1.71558 13.641 1.71558C13.2754 1.71558 12.9941 1.99683 12.9941 2.36245V2.9812H4.97852V2.36245C4.97852 2.02495 4.69727 1.71558 4.33164 1.71558C3.96602 1.71558 3.68477 1.99683 3.68477 2.36245V2.9812H2.25039C1.29414 2.9812 0.478516 3.7687 0.478516 4.75308V14.5406C0.478516 15.4968 1.26602 16.3125 2.25039 16.3125H15.7504C16.7066 16.3125 17.5223 15.525 17.5223 14.5406V4.72495C17.5223 3.7687 16.7066 2.9812 15.7504 2.9812ZM1.77227 8.21245H4.16289V10.9968H1.77227V8.21245ZM5.42852 8.21245H8.38164V10.9968H5.42852V8.21245ZM8.38164 12.2625V15.0187H5.42852V12.2625H8.38164V12.2625ZM9.64727 12.2625H12.6004V15.0187H9.64727V12.2625ZM9.64727 10.9968V8.21245H12.6004V10.9968H9.64727ZM13.8379 8.21245H16.2285V10.9968H13.8379V8.21245ZM2.25039 4.24683H3.71289V4.83745C3.71289 5.17495 3.99414 5.48433 4.35977 5.48433C4.72539 5.48433 5.00664 5.20308 5.00664 4.83745V4.24683H13.0504V4.83745C13.0504 5.17495 13.3316 5.48433 13.6973 5.48433C14.0629 5.48433 14.3441 5.20308 14.3441 4.83745V4.24683H15.7504C16.0316 4.24683 16.2566 4.47183 16.2566 4.75308V6.94683H1.77227V4.75308C1.77227 4.47183 1.96914 4.24683 2.25039 4.24683ZM1.77227 14.5125V12.2343H4.16289V14.9906H2.25039C1.96914 15.0187 1.77227 14.7937 1.77227 14.5125ZM15.7504 15.0187H13.8379V12.2625H16.2285V14.5406C16.2566 14.7937 16.0316 15.0187 15.7504 15.0187Z"
                                                    fill="#64748B" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            {{-- <div class="mb-4">

                                <div x-data="{
                                    datePickerOpen: false,
                                    datePickerValue: '',
                                    datePickerFormat: 'M d, Y',
                                    datePickerMonth: '',
                                    datePickerYear: '',
                                    datePickerDay: '',
                                    datePickerDaysInMonth: [],
                                    datePickerBlankDaysInMonth: [],
                                    datePickerMonthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                                    datePickerDays: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                                    datePickerDayClicked(day) {
                                        let selectedDate = new Date(this.datePickerYear, this.datePickerMonth, day);
                                        this.datePickerDay = day;
                                        this.datePickerValue = this.datePickerFormatDate(selectedDate);
                                        this.datePickerIsSelectedDate(day);
                                        this.datePickerOpen = false;
                                    },
                                    datePickerPreviousMonth() {
                                        if (this.datePickerMonth == 0) {
                                            this.datePickerYear--;
                                            this.datePickerMonth = 12;
                                        }
                                        this.datePickerMonth--;
                                        this.datePickerCalculateDays();
                                    },
                                    datePickerNextMonth() {
                                        if (this.datePickerMonth == 11) {
                                            this.datePickerMonth = 0;
                                            this.datePickerYear++;
                                        } else {
                                            this.datePickerMonth++;
                                        }
                                        this.datePickerCalculateDays();
                                    },
                                    datePickerIsSelectedDate(day) {
                                        const d = new Date(this.datePickerYear, this.datePickerMonth, day);
                                        return this.datePickerValue === this.datePickerFormatDate(d) ? true : false;
                                    },
                                    datePickerIsToday(day) {
                                        const today = new Date();
                                        const d = new Date(this.datePickerYear, this.datePickerMonth, day);
                                        return today.toDateString() === d.toDateString() ? true : false;
                                    },
                                    datePickerCalculateDays() {
                                        let daysInMonth = new Date(this.datePickerYear, this.datePickerMonth + 1, 0).getDate();
                                        // find where to start calendar day of week
                                        let dayOfWeek = new Date(this.datePickerYear, this.datePickerMonth).getDay();
                                        let blankdaysArray = [];
                                        for (var i = 1; i <= dayOfWeek; i++) {
                                            blankdaysArray.push(i);
                                        }
                                        let daysArray = [];
                                        for (var i = 1; i <= daysInMonth; i++) {
                                            daysArray.push(i);
                                        }
                                        this.datePickerBlankDaysInMonth = blankdaysArray;
                                        this.datePickerDaysInMonth = daysArray;
                                    },
                                    datePickerFormatDate(date) {
                                        let formattedDay = this.datePickerDays[date.getDay()];
                                        let formattedDate = ('0' + date.getDate()).slice(-2); // appends 0 (zero) in single digit date
                                        let formattedMonth = this.datePickerMonthNames[date.getMonth()];
                                        let formattedMonthShortName = this.datePickerMonthNames[date.getMonth()].substring(0, 3);
                                        let formattedMonthInNumber = ('0' + (parseInt(date.getMonth()) + 1)).slice(-2);
                                        let formattedYear = date.getFullYear();
                                        if (this.datePickerFormat === 'M d, Y') {
                                            return `${formattedMonthShortName} ${formattedDate}, ${formattedYear}`;
                                        }
                                        if (this.datePickerFormat === 'MM-DD-YYYY') {
                                            return `${formattedMonthInNumber}-${formattedDate}-${formattedYear}`;
                                        }
                                        if (this.datePickerFormat === 'DD-MM-YYYY') {
                                            return `${formattedDate}-${formattedMonthInNumber}-${formattedYear}`;
                                        }
                                        if (this.datePickerFormat === 'YYYY-MM-DD') {
                                            return `${formattedYear}-${formattedMonthInNumber}-${formattedDate}`;
                                        }
                                        if (this.datePickerFormat === 'D d M, Y') {
                                            return `${formattedDay} ${formattedDate} ${formattedMonthShortName} ${formattedYear}`;
                                        }
                                        return `${formattedMonth} ${formattedDate}, ${formattedYear}`;
                                    },
                                }" x-init="currentDate = new Date();
                                if (datePickerValue) {
                                    currentDate = new Date(Date.parse(datePickerValue));
                                }
                                datePickerMonth = currentDate.getMonth();
                                datePickerYear = currentDate.getFullYear();
                                datePickerDay = currentDate.getDay();
                                datePickerValue = datePickerFormatDate(currentDate);
                                datePickerCalculateDays();" x-cloak>
                                    <div class="w-full">
                                        <label for="datepicker"
                                            class="block mb-1 text-sm font-medium text-neutral-500">Select
                                            Date</label>
                                        <div class="relative">
                                            <input x-ref="datePickerInput" type="text"
                                                @click="datePickerOpen=!datePickerOpen" x-model="datePickerValue"
                                                x-on:keydown.escape="datePickerOpen=false"
                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                placeholder="Select date" readonly />
                                            <div @click="datePickerOpen=!datePickerOpen; if(datePickerOpen){ $refs.datePickerInput.focus() }"
                                                class="absolute top-0 right-0 px-3 py-2 cursor-pointer text-neutral-400 hover:text-neutral-500">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <div x-show="datePickerOpen" x-transition
                                                @click.away="datePickerOpen = false"
                                                class="absolute top-0 left-0 max-w-lg p-4 mt-12 antialiased bg-white border rounded-lg shadow w-[17rem] border-neutral-200/70">
                                                <div class="flex items-center justify-between mb-2">
                                                    <div>
                                                        <span x-text="datePickerMonthNames[datePickerMonth]"
                                                            class="text-lg font-bold text-gray-800"></span>
                                                        <span x-text="datePickerYear"
                                                            class="ml-1 text-lg font-normal text-gray-600"></span>
                                                    </div>
                                                    <div>
                                                        <button @click="datePickerPreviousMonth()" type="button"
                                                            class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer focus:outline-none focus:shadow-outline hover:bg-gray-100">
                                                            <svg class="inline-flex w-6 h-6 text-gray-400"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M15 19l-7-7 7-7" />
                                                            </svg>
                                                        </button>
                                                        <button @click="datePickerNextMonth()" type="button"
                                                            class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer focus:outline-none focus:shadow-outline hover:bg-gray-100">
                                                            <svg class="inline-flex w-6 h-6 text-gray-400"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M9 5l7 7-7 7" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-7 mb-3">
                                                    <template x-for="(day, index) in datePickerDays"
                                                        :key="index">
                                                        <div class="px-0.5">
                                                            <div x-text="day"
                                                                class="text-xs font-medium text-center text-gray-800">
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                                <div class="grid grid-cols-7">
                                                    <template x-for="blankDay in datePickerBlankDaysInMonth">
                                                        <div class="p-1 text-sm text-center border border-transparent">
                                                        </div>
                                                    </template>
                                                    <template x-for="(day, dayIndex) in datePickerDaysInMonth"
                                                        :key="dayIndex">
                                                        <div class="px-0.5 mb-1 aspect-square">
                                                            <div x-text="day" @click="datePickerDayClicked(day)"
                                                                :class="{
                                                                    'bg-neutral-200': datePickerIsToday(day) ==
                                                                        true,
                                                                    'text-gray-600 hover:bg-neutral-200': datePickerIsToday(
                                                                            day) == false &&
                                                                        datePickerIsSelectedDate(day) == false,
                                                                    'bg-neutral-800 text-white hover:bg-opacity-75': datePickerIsSelectedDate(
                                                                        day) == true
                                                                }"
                                                                class="flex items-center justify-center text-sm leading-none text-center rounded-full cursor-pointer h-7 w-7">
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div> --}}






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
            <script>
                function select(config) {
                    return {
                        selectedEmployee: null,
                        data: config.data,

                        emptyOptionsMessage: config.emptyOptionsMessage ?? 'No results match your search.',

                        focusedOptionIndex: null,

                        name: config.name,

                        open: false,

                        options: {},

                        placeholder: config.placeholder ?? 'Select an option',

                        search: '',

                        value: config.value,

                        closeListbox: function() {
                            this.open = false

                            this.focusedOptionIndex = null

                            this.search = ''
                        },

                        focusNextOption: function() {
                            if (this.focusedOptionIndex === null) return this.focusedOptionIndex = Object.keys(this
                                    .options)
                                .length - 1

                            if (this.focusedOptionIndex + 1 >= Object.keys(this.options).length) return

                            this.focusedOptionIndex++

                            this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                block: "center",
                            })
                        },

                        focusPreviousOption: function() {
                            if (this.focusedOptionIndex === null) return this.focusedOptionIndex = 0

                            if (this.focusedOptionIndex <= 0) return

                            this.focusedOptionIndex--

                            this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                block: "center",
                            })
                        },

                        init: function() {
                            this.options = this.data

                            if (!(this.value in this.options)) this.value = null

                            this.$watch('search', ((value) => {
                                if (!this.open || !value) return this.options = this.data

                                this.options = Object.keys(this.data)
                                    .filter((key) => this.data[key].toLowerCase().includes(value
                                        .toLowerCase()))
                                    .reduce((options, key) => {
                                        options[key] = this.data[key]
                                        return options
                                    }, {})
                            }))
                        },

                        selectOption: function() {
                            if (!this.open) return this.toggleListboxVisibility()

                            this.value = Object.keys(this.options)[this.focusedOptionIndex]
                            console.log(this.value);
                            @this.set('selectedEmployee', this.value)
                            this.closeListbox()

                        },

                        toggleListboxVisibility: function() {
                            if (this.open) return this.closeListbox()

                            this.focusedOptionIndex = Object.keys(this.options).indexOf(this.value)

                            if (this.focusedOptionIndex < 0) this.focusedOptionIndex = 0

                            this.open = true

                            this.$nextTick(() => {
                                this.$refs.search.focus()

                                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                                    block: "nearest"
                                })
                            })
                        },
                    }
                }
            </script>

        </div>
