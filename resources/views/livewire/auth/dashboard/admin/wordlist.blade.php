<div>
    <div x-data="{ DeleteModalOpen: $wire.entangle('ShowDeleteModal').live, linkedTasks:$wire.entangle('linkedTasks').live, type: $wire.entangle('type').live, word:@entangle('word'), edit_word:'', edit_prio:'', openModal: false, edit_id:$wire.entangle('edit_id').live }">

        <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">

            <div wire:ignore class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-black text-title-md2 dark:text-white">
                    Woordenlijst</span>
                </h2>

                <nav>
                    <ol class="flex items-center gap-2">
                        <li>
                            <a class="font-medium">Beheer /</a>
                        </li>
                        <li class="font-medium text-primary">Woordenlijst</li>
                    </ol>
                    </ol>
                </nav>
            </div>





            <div
                class="mb-5 bg-white border rounded-lg border-stroke shadow-default dark:border-strokedark dark:bg-boxdark">
                <div class="w-full sm:w-1/5 px-3 py-3" x-data="{ hasError: false }"><!-- Adjusted width for responsiveness -->
                    <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                        Afdeling
                    </label>
                    <div x-data="select({ data: $wire.entangle('departments'), emptyOptionsMessage: 'Geen afdelingen gevonden.', name: 'name', placeholder: 'Selecteer of zoek een afdeling', value: $wire.entangle('selectedDepartment').live })" x-init="init()" @click.away="closeListbox()"
                        @keydown.escape="closeListbox()" class="relative">
                        <span class="inline-block w-full rounded-md shadow-sm ">
                            <button type="button" x-ref="button" @click="toggleListboxVisibility()"
                                :aria-expanded="open" aria-haspopup="listbox"
                                class="text-left w-full relative transition duration-150 ease-in-out rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary "
                                :class="{ 'border-red-500 dark:border-red-500': hasError }">
                                <span x-show="! open" x-text="value in options ? options[value] : placeholder"
                                    :class="{ 'text-gray-500': !(value in options) }" class="block truncate"></span>

                                <input x-ref="search" x-show="open" x-model="search"
                                    @keydown.enter.stop.prevent="selectOption()"
                                    @keydown.arrow-up.prevent="focusPreviousOption()"
                                    @keydown.arrow-down.prevent="focusNextOption()" type="search"
                                    class="w-full h-full form-control focus:outline-none dark:bg-form-input dark:text-white" />

                                <span class="absolute inset-y-0 right-0 flex items-center pr-2 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" viewBox="0 0 20 20" fill="none"
                                        stroke="currentColor">
                                        <path d="M7 7l3-3 3 3m0 6l-3 3-3-3" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                            </button>
                        </span>

                        <div x-show="open" x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak
                            class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg dark:bg-form-input dark:text-white">
                            <ul x-ref="listbox" @keydown.enter.stop.prevent="selectOption()"
                                @keydown.arrow-up.prevent="focusPreviousOption()"
                                @keydown.arrow-down.prevent="focusNextOption()" role="listbox"
                                :aria-activedescendant="focusedOptionIndex ? name + 'Option' + focusedOptionIndex : null"
                                tabindex="-1"
                                class="py-1 overflow-auto text-base leading-6 rounded-md shadow-xs max-h-60 focus:outline-none sm:text-sm sm:leading-5">
                                <template x-for="(key, index) in Object.keys(options)" :key="index">
                                    <li :id="name + 'Option' + focusedOptionIndex"
                                        @click="selectOption(), hasError = false"
                                        @mouseenter="focusedOptionIndex = index" @mouseleave="focusedOptionIndex = null"
                                        role="option" :aria-selected="focusedOptionIndex === index"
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


                </div>
            </div>
            <div
                class="mb-5 bg-white border rounded-lg border-stroke shadow-default dark:border-strokedark dark:bg-boxdark">

                @if (!$existingRecords)
                    <div class="p-5 text-center">
                        <p class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                            Er bestaat nog geen woordenlijst van deze afdeling.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto ">
                        <div class="flex items-center justify-between px-4 py-5 bg-gray-50 dark:bg-gray-800">
                            <!-- Search bar -->
                            <div class="relative">
                                <div class="absolute inset-y-0 flex items-center pointer-events-none start-0 ps-3">
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                    </svg>
                                </div>
                                <input type="search" id="default-search" wire:model.live.debounce.200ms="searchQuery"
                                    class="block p-4 ps-10 w-full rounded-lg border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                    placeholder="Zoeken..." required />

                            </div>

                            {{-- <div class="flex items-center">
                            <label for="filter"
                                class="mr-2 text-sm font-medium text-gray-700 dark:text-gray-300">Filter:</label>
                            <select id="filter"
                                class="p-1 font-normal text-black transition border-[1.5px] bg-transparent rounded-lg outline-none border-stroke focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                wire:model.live='filter'>
                                <option value="">Geen</option>
                                <option value="expired">Deadline gepasseerd</option>
                                <option value="unfinished">Nog niet af</option>
                                <option value="finished">Afgerond</option>

                            </select>
                        </div> --}}


                        </div>

                        <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                            <thead
                                class="text-gray-700 dark:text-gray-400 border-b border-[#EEEEEE] dark:border-strokedark">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Woord</th>
                                    <th scope="col" class="px-6 py-3">Prioriteit</th>
                                    <th scope="col" class="px-6 py-3">Aantal taken </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-boxdark">


                                @foreach ($words as $word)
                                    <tr class="border-b border-[#EEEEEE] dark:border-strokedark"
                                        x-data="{ open: false }" wire:key='{{ $word->id }}'>
                                        <th scope="row"
                                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $word->word }}</th>
                                        <td class="px-6 py-4"> <span
                                                class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-full
                                        @if ($word->priority == 1) bg-purple-600 text-purple-600 border border-purple-800
                                        @elseif ($word->priority == 2) bg-red-600 text-red-600 border border-red-800
                                        @elseif ($word->priority == 3) bg-orange-600 text-orange-600 border border-orange-800
                                        @elseif ($word->priority == 4) bg-yellow-600 text-yellow-600 border border-yellow-800
                                        @elseif ($word->priority == 5) bg-green-600 text-green-600 border border-green-800
                                        @else bg-blue-600 text-blue-600 border border-blue-800 @endif
                                        bg-opacity-10 text-opacity-90">
                                        @if ($word->priority == 1)
                                            Zeer hoog 🔥
                                        @elseif ($word->priority == 2)
                                            Hoog 🚨
                                        @elseif ($word->priority == 3)
                                            Gemiddeld ⚠️
                                        @elseif ($word->priority == 4)
                                            Normaal ℹ️
                                        @elseif ($word->priority == 5)
                                            Laag ✔️
                                        @else
                                            Zeer laag 💤
                                        @endif
                                            </span></td>
                                        <td class="px-6 py-4">{{ count($word->tasks) }}</td>


                                        <td class="px-6 py-4">
                                            <div x-data="{ openDropDown: false }" class="relative">
                                                <button @click="openDropDown = !openDropDown">
                                                    <svg class="fill-current" width="21" height="21"
                                                        viewBox="0 0 21 21" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12.5326 16.0338C12.5326 15.1133 11.7864 14.3671 10.8659 14.3671C9.94541 14.3671 9.19922 15.1133 9.19922 16.0338C9.19922 16.9542 9.94541 17.7004 10.8659 17.7004C11.7864 17.7004 12.5326 16.9542 12.5326 16.0338Z"
                                                            fill=""></path>
                                                        <path
                                                            d="M12.5326 10.2005C12.5326 9.28005 11.7864 8.53385 10.8659 8.53385C9.94541 8.53385 9.19922 9.28005 9.19922 10.2005C9.19922 11.121 9.94541 11.8672 10.8659 11.8672C11.7864 11.8672 12.5326 11.121 12.5326 10.2005Z"
                                                            fill=""></path>
                                                        <path
                                                            d="M12.5326 4.36702C12.5326 3.44655 11.7864 2.70036 10.8659 2.70036C9.94541 2.70036 9.19922 3.44655 9.19922 4.36703C9.19922 5.2875 9.94541 6.03369 10.8659 6.03369C11.7864 6.03369 12.5326 5.2875 12.5326 4.36702Z"
                                                            fill=""></path>
                                                    </svg>
                                                </button>
                                                <div x-show="openDropDown" @click.outside="openDropDown = false"
                                                    class="absolute right-0 top-full z-40 w-37.5 space-y-1 rounded bg-white p-2 shadow-card dark:bg-boxdark-2">
                                                    <button @click="openModal = !openModal, type = 'edit', edit_word = '{{ $word->word }}', edit_prio = '{{ $word->priority }}', edit_id = '{{ $word->id }}', word='{{ $word->word }}'"
                                                        class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-gray-2 dark:hover:bg-graydark">
                                                        Bewerken
                                                    </button>
                                                    <button wire:click="setDelete({{$word->id}})"
                                                        class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-gray-2 dark:hover:bg-graydark">
                                                        Verwijderen
                                                    </button>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>

                                @endforeach
                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                        <div
                            class="flex flex-col justify-between px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 bg-gray-50 dark:bg-gray-800">
                            <!-- Per page dropdown on the top -->
                            <div class="flex items-center justify-between w-full mb-4">
                                <div class="flex items-center space-x-1">
                                    <label for="per-page">Per pagina:</label>
                                    <select wire:model.live='perPage' id="per-page"
                                        class="p-1 text-gray-900 bg-white border rounded border-stroke focus:border-primary active:border-primary dark:bg-gray-700 dark:text-gray-400 dark:border-form-strokedark dark:bg-form-input">
                                        <option value="5">5</option>
                                        <option value="10">10</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                    </select>
                                </div>
                                <!-- Pagination on the right -->

                            </div>

                            <!-- Showing X results below -->
                            <div class="flex items-center justify-between w-full">
                                <div>
                                    Toont <span class="font-black">{{ $words->firstItem() ?? '0' }}</span> tot
                                    <span class="font-black">{{ $words->lastItem() ?? '0' }}</span> uit
                                    <span class="font-black">{{ $words->total() ?? '0' }}</span> resultaten
                                </div>
                                <!-- Pagination on the right -->
                                <div class="flex items-center space-x-2">
                                    {{ $words->links('livewire.addons.custom-pagination') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>







            <div class="relative">
                <button @click="openModal = !openModal, type = 'new'"
                    class="inline-flex items-center justify-center gap-2.5 rounded-full bg-primary px-10 py-4 text-center font-medium text-white hover:bg-opacity-90 lg:px-8 xl:px-10">
                    <span>
                        <i class="fa-solid fa-plus"></i>
                    </span>
                    Woord toevoegen
                </button>

                <div class="fixed inset-0 z-[999] bg-black bg-opacity-30 backdrop-filter backdrop-blur-sm"
                    x-show="openModal" @click="openModal = !openModal">
                </div>



                <div x-cloak x-show="openModal" x-transition:enter="transition ease-out duration-300 transform"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-300 transform"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="fixed inset-y-0 right-0 w-full overflow-auto bg-white shadow-lg dark:bg-boxdark z-999 md:w-1/2 lg:w-1/3 dark:bg-gray-800">
                    <div class="relative p-6">
                        <button type="button" @click="openModal = false"
                            class="absolute text-gray-700 rounded-full top-4 right-4 dark:text-gray-300 hover:text-red-500">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100"
                        x-text="type === 'edit' ? 'Woord bewerken' : 'Woord toevoegen'">
                        </h2>
                        <form wire:submit="addWord">
                            <div class="flex flex-col">
                                <div class="mb-4">

                                    <div class="w-full" x-data="{ hasError: false }">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Woord
                                        </label>
                                        <input type="text" x-model="word"
                                            placeholder="Voorbeeld: Sollicitatiegesprek"
                                            class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                            :class="{ 'border-red-500 dark:border-red-500': hasError }"
                                            @input="hasError=false"
                                            :value="type === 'edit' ? edit_word : ''">
                                        @error('word')
                                            <span class="mt-1 text-xs text-red-500 dark:text-red-500"
                                                x-init="hasError = true" wire:key="{{ uniqid('taskType') }}"
                                                x-show="hasError">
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
                                        <div x-data="{ isOptionSelected: false }"
                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                            <select wire:model.live="priority"
                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                @change="isOptionSelected = true"
                                                :value="type === 'edit' ? edit_prio : ''">
                                                <option value="6" class="text-body">6 | Zeer laag 💤</option>
                                                <option value="5" class="text-body">5 | Laag ✔️</option>
                                                <option value="4" class="text-body">4 | Normaal ℹ️</option>
                                                <option value="3" class="text-body">3 | Gemiddeld ⚠️</option>
                                                <option value="2" class="text-body">2 | Hoog 🚨</option>
                                                <option value="1" class="text-body">1 | Zeer hoog 🔥</option>

                                            </select>

                                        </div>

                                    </div>
                                </div>


                                <div class="flex justify-end">
                                    <button type="button" @click="openModal = false"
                                        class="px-4 py-2 mr-2 text-gray-700 bg-gray-300 rounded dark:bg-gray-600 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-500">Annuleren</button>
                                    <button type="submit"
                                        class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700" x-text="type === 'edit' ? 'Opslaan' : 'Toevoegen'"></button>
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
        <div x-cloak x-show="DeleteModalOpen" x-transition=""
            class="fixed top-0 left-0 flex items-center justify-center w-full h-full min-h-screen px-4 py-5 z-999999 bg-black/90">
            <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-boxdark sm:p-6">
                <button type="button"
                    class="text-gray-400 absolute top-2.5 right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    @click="DeleteModalOpen = false">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Sluiten</span>
                </button>
                <svg class="text-gray-400 dark:text-gray-500 w-11 h-11 mb-3.5 mx-auto" aria-hidden="true"
                    fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd"
                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                        clip-rule="evenodd"></path>
                </svg>
                <div x-show="linkedTasks > 0">
                    <p class="mb-4 text-gray-500 dark:text-gray-300">Dit woord kan niet verwijderd worden omdat er nog taken aan gekoppeld zijn</p>
                </div>
                <div x-show="linkedTasks === 0">
                    <p class="mb-4 text-gray-500 dark:text-gray-300">Weet je zeker dat je dit woord wilt verwijderen?</p>
                    <div class="flex justify-center items-center space-x-4">
                        <button @click="DeleteModalOpen = false" type="button"
                            class="py-2 px-3 text-sm font-medium text-gray-500 bg-white rounded-lg border border-gray-200 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 hover:text-gray-900 focus:z-10 dark:bg-slate-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600">
                            Nee, annuleren
                        </button>
                        <button type="button" wire:click="confirmDelete" wire:loading.attr="disabled"
                            wire:loading.class="cursor-loading"
                            class="py-2 px-3 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-900">
                            Ja, ik weet het zeker
                            <!-- Loading spinner while delete in progress -->
                            <span wire:loading wire:target="confirmDelete">
                                <i class="animate-spin fa-solid fa-spinner"></i>
                            </span>
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
