<div>
    <div x-data="{DeleteModalOpen: @entangle('deleteModal'), linkedTasks:0, openModal: @entangle('openModal'), edit_employee: @entangle('userIdToEdit').live, selectedRoles: @entangle('selectedRoles'), department: @entangle('department'), location: @entangle('office_location') }">

        <div class="p-4 mx-auto max-w-screen-2xl md:p-6 2xl:p-10">

            <div wire:ignore class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="font-bold text-black text-title-md2 dark:text-white">
                    Gebruikersbeheer
                </h2>
            </div>







            <div
                class="mb-5 bg-white border rounded-lg border-stroke shadow-default dark:border-strokedark dark:bg-boxdark">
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



                    </div>

                    <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
                        <thead
                            class="text-gray-700 dark:text-gray-400 border-b border-[#EEEEEE] dark:border-strokedark">
                            <tr>
                                <th></th>
                                <th scope="col" class="px-6 py-3">Naam</th>
                                <th scope="col" class="px-6 py-3">E-mail</th>
                                <th scope="col" class="px-6 py-3">Rollen</th>
                                <th scope="col" class="px-6 py-3">Afdeling</th>
                                <th scope="col" class="px-6 py-3">Vestiging</th>

                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-boxdark">

                            @foreach ($users as $user)
                                <tr class="border-b border-[#EEEEEE] dark:border-strokedark" x-data="{ open: false }"
                                    wire:key='{{ $user->id }}'>
                                    <td class="px-6 py-4">
                                        <img src="{{ $user->avatar }}" alt="Profile Picture"
                                            class="w-10 h-10 rounded-full">
                                    </td>


                                    <td class="px-6 py-4">{{ $user->name }}</td>
                                    <td class="px-6 py-4">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @foreach ($user->roles as $index => $role)
                                            {{ $roleLabels[$role->name] }}@if (!$loop->last), @endif
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-4">{{ $user->department }}</td>
                                    <td class="px-6 py-4">{{ $user->office_location }}</td>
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
                                                    @click="openModal = true,
                                                       edit_employee='{{ $user->id }}',
                                                       department='{{ $user->department }}',
                                                       location='{{ $user->office_location }}',
                                                       selectedRoles=[@foreach ($user->roles as $role)'{{ $role->name }}', @endforeach]"
                                                    class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-gray-2 dark:hover:bg-graydark">
                                                    Bewerken
                                                </button>

                                                @if($user->id != auth()->user()->id && !$user->hasRole('admin'))
                                                <button  @click="DeleteModalOpen = true, linkedTasks = {{ $user->tasks->count() }}, edit_employee='{{ $user->id }}'"
                                                    class="w-full rounded px-3 py-1.5 text-left text-sm hover:bg-gray-2 dark:hover:bg-graydark"
                                                    >
                                                    Verwijderen
                                                </button>
                                                @endif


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
                                Toont <span class="font-black">{{ $users->firstItem() ?? '0' }}</span> tot
                                <span class="font-black">{{ $users->lastItem() ?? '0' }}</span> uit
                                <span class="font-black">{{ $users->total() ?? '0' }}</span> resultaten
                            </div>
                            <!-- Pagination on the right -->
                            <div class="flex items-center space-x-2">
                                {{ $users->links('livewire.addons.custom-pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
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
                        <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100">Taak bewerken
                        </h2>
                        <form wire:submit="updateEmployee">
                            <div class="flex flex-col">

                                <div class="mb-4">
                                    <div class="w-full">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Rollen
                                        </label>
                                        <div class="grid grid-cols-1 gap-2">
                                            <template x-for="(label, role) in {{ json_encode($roleLabels) }}">
                                                <label :for="role" class="flex items-center">
                                                    <input type="checkbox" x-model="selectedRoles"
                                                        :value="role" :id="role" class="mr-2"
                                                        :disabled="role === 'user' || edit_employee ==
                                                            {{ auth()->user()->id }}">
                                                    <span x-text="label"></span>
                                                </label>
                                            </template>
                                        </div>
                                        <p x-show="edit_employee == {{ auth()->user()->id }}"
                                            class="text-sm text-red-500 mt-1">
                                            Wegens veiligheidsredenen kan je je eigen rollen niet aanpassen.
                                        </p>
                                    </div>
                                </div>


                                <div class="mb-4">
                                    <div class="w-full">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Afdeling
                                        </label>
                                        <div x-data="{ isOptionSelected: false }"
                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                            <select x-model="department"
                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                @change="isOptionSelected = true">
                                                <option value="CRF" class="text-body">Customer Relationship
                                                    Management &
                                                    Finance
                                                    (CRF)</option>
                                                <option value="KAM" class="text-body">Kwaliteit &
                                                    Managementsystemen (KAM)
                                                </option>
                                                <option value="HRM" class="text-body">Human Resource Management
                                                    (HRM)
                                                </option>
                                                <option value="ICT" class="text-body">Informatie &
                                                    Communicatietechnologie
                                                    (ICT)
                                                </option>
                                                <option value="MCD" class="text-body">Marketing Communicatie &
                                                    Design (MCD)
                                                </option>
                                                <option value="TEN" class="text-body">Liox tenders (TEN)</option>
                                                <option value="PRO" class="text-body">Liox projecten (PRO)</option>




                                            </select>

                                        </div>

                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="w-full">
                                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                            Vestiging
                                        </label>
                                        <div x-data="{ isOptionSelected: false }"
                                            class="relative z-20 bg-transparent dark:bg-form-input">
                                            <select x-model="location"
                                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                                :class="isOptionSelected && 'text-black dark:text-white'"
                                                @change="isOptionSelected = true">
                                                <option value="NIJ" class="text-body">Nijmegen (Hoofdkantoor)
                                                </option>
                                                <option value="HAR" class="text-body">Harderwijk</option>
                                                <option value="MAA" class="text-body">Maastricht</option>
                                                <option value="ROE" class="text-body">Roermond</option>



                                            </select>

                                        </div>

                                    </div>
                                </div>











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
                        <p class="mb-4 text-gray-500 dark:text-gray-300">Deze gebruiker kan niet verwijderd worden omdat er
                            nog taken aan gekoppeld zijn</p>
                    </div>
                    <div x-show="linkedTasks === 0">
                        <p class="mb-4 text-gray-500 dark:text-gray-300">Weet je zeker dat je deze gebruiker wilt
                            verwijderen?</p>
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
</div>
