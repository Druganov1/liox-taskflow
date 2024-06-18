<div>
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
                <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100">Nieuwe taak
                    aanmaken
                </h2>
                <form wire:submit="createTask">
                    <div class="flex flex-col">


                        <div class="mb-4">
                            <div class="w-full" x-data="{ hasError: false }"><!--  -->

                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Toewijzen aan
                                </label>
                                <div x-data="select({ data: $wire.entangle('employees'), emptyOptionsMessage: 'Geen personen gevonden.', name: 'name', placeholder: 'Selecteer of zoek een naam' })" x-init="init()" @click.away="closeListbox()"
                                    @keydown.escape="closeListbox()" class="relative">
                                    <span class="inline-block w-full rounded-md shadow-sm ">
                                        <button type="button" x-ref="button" @click="toggleListboxVisibility()"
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
                                                @keydown.arrow-down.prevent="focusNextOption()" type="search"
                                                class="w-full h-full form-control focus:outline-none dark:bg-form-input dark:text-white" />

                                            <span
                                                class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" viewBox="0 0 20 20" fill="none"
                                                    stroke="currentColor">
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
                                            :aria-activedescendant="focusedOptionIndex ? name + 'Option' +
                                                focusedOptionIndex : null"
                                            tabindex="-1"
                                            class="py-1 overflow-auto text-base leading-6 rounded-md shadow-xs max-h-60 focus:outline-none sm:text-sm sm:leading-5">
                                            <template x-for="(key, index) in Object.keys(options)"
                                                :key="index">
                                                <li :id="name + 'Option' + focusedOptionIndex"
                                                    @click="selectOption(), hasError = false"
                                                    @mouseenter="focusedOptionIndex = index"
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
                                                        <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </span>
                                                </li>
                                            </template>

                                            <div x-show="! Object.keys(options).length" x-text="emptyOptionsMessage"
                                                class="px-3 py-2 text-gray-900 cursor-default select-none">
                                            </div>
                                        </ul>
                                    </div>
                                </div>
                                @error('selectedEmployee')
                                    <span class="mt-1 text-xs text-red-500 dark:text-red-500" x-init="hasError = true"
                                        wire:key="{{ uniqid('selectedEmployee') }}" x-show="hasError">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                        </div>

                        <div class="mb-4">

                            <div class="w-full" x-data="{ hasError: false }">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Type taak
                                </label>
                                <input type="text" wire:model="taskType" placeholder="Voorbeeld: Logo ontwerpen"
                                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                    :class="{ 'border-red-500 dark:border-red-500': hasError }"
                                    @input="hasError=false">
                                @error('taskType')
                                    <span class="mt-1 text-xs text-red-500 dark:text-red-500" x-init="hasError = true"
                                        wire:key="{{ uniqid('taskType') }}" x-show="hasError">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="w-full" x-data="{ hasError: false }">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Beschrijving taak
                                </label>
                                <textarea rows="6" wire:model="taskDescription" placeholder="Voer hier de beschrijving in"
                                    class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                    :class="{ 'border-red-500 dark:border-red-500': hasError }" @input="hasError=false"></textarea>
                                @error('taskDescription')
                                    <span class="mt-1 text-xs text-red-500 dark:text-red-500" x-init="hasError = true"
                                        wire:key="{{ uniqid('taskDescription') }}" x-show="hasError">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>


                        </div>
                        <div class="mb-4">
                            <div class="w-full">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Prioriteit
                                </label>
                                <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent dark:bg-form-input">
                                    <select wire:model="taskPriority"
                                        class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                        :class="isOptionSelected && 'text-black dark:text-white'"
                                        @change="isOptionSelected = true">
                                        <option value="0" class="text-body">1 | Normaal ✔️
                                        </option>
                                        <option value="1" class="text-body">
                                            2 | Middel ⚠️
                                        </option>
                                        <option value="2" class="text-body">
                                            3 | Hoog 🚨
                                        </option>
                                    </select>

                                </div>

                            </div>
                        </div>

                        <div class="mb-4">

                            <div class="w-full" x-data="{ hasError: false }">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Deadline
                                </label>
                                <div class="relative" wire:ignore>
                                    <input wire:model="taskDeadline" @input="hasError=false"
                                        class="form-datepicker w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal outline-none transition focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                                        :class="{ 'border-red-500 dark:border-red-500': hasError }"
                                        placeholder="dd-mm-yyyy" data-class="flatpickr-right" />
                                </div>
                                @error('taskDeadline')
                                    <span class="mt-1 text-xs text-red-500 dark:text-red-500" x-init="hasError = true"
                                        wire:key="{{ uniqid('taskDeadlineError') }}" x-show="hasError">
                                        {{ $message }}
                                    </span>
                                @enderror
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
</div>
