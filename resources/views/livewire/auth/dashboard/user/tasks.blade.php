<div>
    <div x-data="{ openModal: @entangle('openModal'), edit_task: @entangle('taskIdToEdit').live, status: @entangle('status').live, desc:null, assigned_by:null, updated_at:null }">

        <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">

            <div wire:ignore class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-black text-title-md2 dark:text-white">
                    Mijn taken
                </h2>
            </div>







                <div
                    class="mb-5 bg-white border rounded-lg border-stroke shadow-default dark:border-strokedark dark:bg-boxdark">
                    @if (!$existingRecords)
                        <div class="p-5 text-center">
                            <p class="text-lg font-semibold text-gray-700 dark:text-gray-300">
                                Je hebt op dit moment geen taken.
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
                                    <input type="search" id="default-search"
                                        wire:model.live.debounce.200ms="searchQuery"
                                        class="block p-4 ps-10 w-full rounded-lg border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                        placeholder="Zoeken..." required />

                                </div>

                                <div class="flex items-center">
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
                                </div>


                            </div>

                            <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                                <thead
                                    class="text-gray-700 dark:text-gray-400 border-b border-[#EEEEEE] dark:border-strokedark">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">Taak</th>
                                        <th scope="col" class="px-6 py-3">Beschrijving</th>
                                        <th scope="col" class="px-6 py-3">Prioriteit</th>
                                        <th scope="col" class="px-6 py-3">Afgerond</th>
                                        <th scope="col" class="px-6 py-3">Deadline</th>

                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-boxdark">

                                    @foreach ($tasks as $task)
                                        <tr class="border-b border-[#EEEEEE] dark:border-strokedark"
                                            x-data="{ open: false }" wire:key='{{ $task->id }}'>


                                            <td class="px-6 py-4">{{ $task->wordlist->word }}</td>
                                            <td class="px-6 py-4">{{ $task->description }}</td>
                                            <td class="px-6 py-4"> <span
                                                    class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium rounded-full
                                    @if ($task->wordlist->priority == 1) bg-purple-600 text-purple-600 border border-purple-800
                                    @elseif ($task->wordlist->priority == 2) bg-red-600 text-red-600 border border-red-800
                                    @elseif ($task->wordlist->priority == 3) bg-orange-600 text-orange-600 border border-orange-800
                                    @elseif ($task->wordlist->priority == 4) bg-yellow-600 text-yellow-600 border border-yellow-800
                                    @elseif ($task->wordlist->priority == 5) bg-green-600 text-green-600 border border-green-800
                                    @else bg-blue-600 text-blue-600 border border-blue-800 @endif
                                    bg-opacity-10 text-opacity-90">
                                                    @if ($task->wordlist->priority == 1)
                                                        Zeer hoog 🔥
                                                    @elseif ($task->wordlist->priority == 2)
                                                        Hoog 🚨
                                                    @elseif ($task->wordlist->priority == 3)
                                                        Gemiddeld ⚠️
                                                    @elseif ($task->wordlist->priority == 4)
                                                        Normaal ℹ️
                                                    @elseif ($task->wordlist->priority == 5)
                                                        Laag ✔️
                                                    @else
                                                        Zeer laag 💤
                                                    @endif
                                                </span></td>
                                            <td class="px-6 py-4">
                                                <div x-data="{
                                                    isTooltipVisible: false,
                                                    tooltipArrow: true,
                                                    tooltipPosition: 'top',
                                                }" x-init="$refs.content.addEventListener('mouseenter', () => { isTooltipVisible = true; });
                                                $refs.content.addEventListener('mouseleave', () => { isTooltipVisible = false; });"
                                                    class="relative inline-block">

                                                    <div x-ref="tooltip" x-show="isTooltipVisible"
                                                        :class="{
                                                            'top-0 left-1/2 -translate-x-1/2 -mt-0.5 -translate-y-full': tooltipPosition ==
                                                                'top',
                                                            'top-1/2 -translate-y-1/2 -ml-0.5 left-0 -translate-x-full': tooltipPosition ==
                                                                'left',
                                                            'bottom-0 left-1/2 -translate-x-1/2 -mb-0.5 translate-y-full': tooltipPosition ==
                                                                'bottom',
                                                            'top-1/2 -translate-y-1/2 -mr-0.5 right-0 translate-x-full': tooltipPosition ==
                                                                'right'
                                                        }"
                                                        class="absolute w-auto text-sm" x-cloak>
                                                        <div x-show="isTooltipVisible" x-transition
                                                            class="relative px-2 py-1 text-white bg-black rounded bg-opacity-90">
                                                            <p class="flex-shrink-0 block text-xs whitespace-nowrap">
                                                                {{ !$task->completed && \Carbon\Carbon::now()->gt($task->deadline)
                                                                    ? 'Deadline gepasseerd'
                                                                    : ($task->completed
                                                                        ? 'Taak is afgerond op ' .
                                                                            \Carbon\Carbon::parse($task->completed_at)->locale('nl_NL')->isoFormat('LL') .
                                                                            ' om ' .
                                                                            \Carbon\Carbon::parse($task->completed_at)->locale('nl_NL')->isoFormat('HH:mm')
                                                                        : 'Taak is nog niet afgerond') }}
                                                            </p>
                                                            <div x-ref="tooltipArrow" x-show="tooltipArrow"
                                                                :class="{
                                                                    'bottom-0 -translate-x-1/2 left-1/2 w-2.5 translate-y-full': tooltipPosition ==
                                                                        'top',
                                                                    'right-0 -translate-y-1/2 top-1/2 h-2.5 -mt-px translate-x-full': tooltipPosition ==
                                                                        'left',
                                                                    'top-0 -translate-x-1/2 left-1/2 w-2.5 -translate-y-full': tooltipPosition ==
                                                                        'bottom',
                                                                    'left-0 -translate-y-1/2 top-1/2 h-2.5 -mt-px -translate-x-full': tooltipPosition ==
                                                                        'right'
                                                                }"
                                                                class="absolute inline-flex items-center justify-center overflow-hidden">
                                                                <div :class="{
                                                                    'origin-top-left -rotate-45': tooltipPosition ==
                                                                        'top',
                                                                    'origin-top-left rotate-45': tooltipPosition ==
                                                                        'left',
                                                                    'origin-bottom-left rotate-45': tooltipPosition ==
                                                                        'bottom',
                                                                    'origin-top-right -rotate-45': tooltipPosition ==
                                                                        'right'
                                                                }"
                                                                    class="w-1.5 h-1.5 transform bg-black bg-opacity-90">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <span x-ref="content"
                                                        class="inline-flex overflow-hidden text-xs font-medium
                                        @if (!$task->completed && \Carbon\Carbon::now()->gt($task->deadline)) text-red-600 border border-red-600 dark:border-red-500 dark:bg-slate-900 dark:text-red-500 @elseif (!$task->completed) text-orange-600 border border-orange-600 dark:border-orange-500 dark:bg-slate-900 dark:text-orange-500 @else text-green-600 border border-green-600 dark:border-green-500 dark:bg-slate-900 dark:text-green-500 @endif
                                        bg-white w-fit rounded-xl"
                                                        @mouseenter="isTooltipVisible = true"
                                                        @mouseleave="isTooltipVisible = false"
                                                        x-bind:aria-describedby="isTooltipVisible ? 'tooltipExample' : null">
                                                        <span
                                                            class="flex items-center gap-1 px-2 py-1
                                            @if (!$task->completed && \Carbon\Carbon::now()->gt($task->deadline)) bg-red-600/10 dark:bg-red-500/10 @elseif (!$task->completed) bg-orange-600/10 dark:bg-orange-500/10 @else bg-green-600/10 dark:bg-green-500/10 @endif">
                                                            @if (!$task->completed)
                                                                @if (\Carbon\Carbon::now()->gt($task->deadline))
                                                                    <i
                                                                        class="text-base text-red-600 fa-solid fa-xmark"></i>
                                                                    ⌛
                                                                @else
                                                                    <i
                                                                        class="text-base text-orange-600 fa-solid fa-xmark"></i>
                                                                @endif
                                                            @else
                                                                <i
                                                                    class="text-base text-green-600 fa-solid fa-check"></i>
                                                            @endif
                                                        </span>
                                                    </span>

                                                </div>






                                            </td>
                                            <td class="px-6 py-4">
                                                {{ 'Week ' . \Carbon\Carbon::parse($task->deadline)->isoWeek() . ', ' . \Carbon\Carbon::parse($task->deadline)->isoFormat('YYYY') }}
                                            </td>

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
                                                        <button
                                                            @click="edit = true, openModal = true, edit_task='{{ $task->id }}', updated_at='{{$task->updated_at}}',  status='{{ $task->completed }}', desc='{{ $task->description }}', assigned_by='{{ $task->createdBy->name }}'"
                                                            class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-gray-2 dark:hover:bg-graydark">
                                                            Bewerken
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
                                        Toont <span class="font-black">{{ $tasks->firstItem() ?? '0' }}</span> tot
                                        <span class="font-black">{{ $tasks->lastItem() ?? '0' }}</span> uit
                                        <span class="font-black">{{ $tasks->total() ?? '0' }}</span> resultaten
                                    </div>
                                    <!-- Pagination on the right -->
                                    <div class="flex items-center space-x-2">
                                        {{ $tasks->links('livewire.addons.custom-pagination') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>








                <div x-cloak x-data class="relative">

                <div class="fixed inset-0 z-[999] bg-black bg-opacity-30 backdrop-filter backdrop-blur-sm"
                    x-show="openModal" @click="openModal = !openModal">
                </div>



                <div x-show="openModal" x-transition:enter="transition ease-out duration-300 transform"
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
                            >Taak bewerken
                        </h2>
                        <form wire:submit="updateTask">
                            <div class="flex flex-col">

                                <div class="mb-4">
                                    <div class="w-full">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Status
                                        </label>
                                        <div x-data="{ isOptionSelected: false }"
                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                            <select x-model="status"
                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                @change="isOptionSelected = true">
                                                <option value="0">Nog niet af</option>
                                                <option value="1">Afgerond</option>




                                            </select>

                                        </div>

                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="w-full">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Beschrijving taak
                                        </label>
                                        <textarea rows="6" x-model="desc" placeholder="Geen beschrijving" disabled readonly
                                            class="w-full rounded border-[1.5px] border-stroke bg-transparent px-5 py-3 font-normal text-black outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:text-white dark:focus:border-primary"
                                            ></textarea>
                                    </div>


                                </div>

                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Taak opgelegd door: <span x-text="assigned_by"></span>
                                </label>

                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Laatse wijziging: <span x-text="updated_at ? new Date(updated_at).toLocaleString('nl-NL', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : ''"></span>
                                </label>




                                <div class="flex justify-end">
                                    <button type="button" @click="openModal = false"
                                        class="px-4 py-2 mr-2 text-gray-700 bg-gray-300 rounded dark:bg-gray-600 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-500">Annuleren</button>
                                    <button type="submit"
                                        class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">Opslaan</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>


            </div>
            </div>


        </div>
    </div>
