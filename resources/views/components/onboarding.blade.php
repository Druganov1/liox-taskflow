<div x-data="{ 'modalOpen': true, 'step': 0 }">
    <div x-show="modalOpen" x-transition=""
        class="fixed top-0 left-0 flex items-center justify-center w-full h-full min-h-screen px-4 py-5 z-999999 bg-black/90">
        <div class="w-full max-w-142.5 rounded-lg bg-white px-8 py-12 text-center dark:bg-boxdark md:px-17.5 md:py-15">

            {{-- welcome --}}
            <div x-show="step == 0">
                <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                    Welkom bij TaskFlow
                </h3>
                <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                <p class="mb-10 font-medium">
                    Zo te zien ben je nieuw hier. Laten we beginnen met het instellen van je account, en
                    je een korte uitleg geven over deze applicatie.
                </p>
                <div class="flex flex-wrap -mx-3 gap-y-4">

                    <div class="w-full px-3 ">
                        <button @click="step++"
                            class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                            Beginnen
                        </button>
                    </div>
                </div>
            </div>
            {{-- endwelcome --}}

            {{-- step 1 --}}

            <div x-show="step === 1" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 transform scale-110"
                x-transition:enter-end="opacity-100 transform scale-100" x-cloak>
                <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                    Stap 1 : Afdeling kiezen
                </h3>
                <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                <p class="mb-10 font-medium">
                    Bij welke afdeling werk je? Als je dit niet weet selecteer dan 'Weet ik niet', iemand binnen het
                    team zal je
                    dan
                    bij de correcte afdeling koppelen.
                </p>

                <div class="mb-4">
                    <div class="w-full">
                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                            Afdeling
                        </label>
                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent dark:bg-form-input">
                            <select wire:model="priority"
                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                :class="isOptionSelected && 'text-black dark:text-white'"
                                @change="isOptionSelected = true">
                                <option value="CRF" class="text-body">Customer Relationship Management & Finance
                                    (CRF)</option>
                                <option value="KAM" class="text-body">Kwaliteit & Managementsystemen (KAM)</option>
                                <option value="HRM" class="text-body">Human Resource Management (HRM)</option>
                                <option value="ICT" class="text-body">Informatie & Communicatietechnologie (ICT)
                                </option>
                                <option value="MCD" class="text-body">Marketing Communicatie & Design (MCD)</option>
                                <option value="TEN" class="text-body">Liox tenders (TEN)</option>
                                <option value="none" class="text-body">Weet ik niet</option>



                            </select>

                        </div>

                    </div>
                </div>

                <div class="flex flex-wrap -mx-3 gap-y-4">

                    <div class="w-full px-3 ">
                        <button @click="step++"
                            class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                            Volgende stap
                        </button>
                    </div>
                </div>
            </div>
            {{-- endstep 1 --}}


            {{-- step 2 --}}

            <div x-show="step === 2" x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 transform scale-110"
                x-transition:enter-end="opacity-100 transform scale-100" x-cloak>
                <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                    Stap 2 : Vestiging kiezen
                </h3>
                <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                <p class="mb-10 font-medium">
                    Bij welke vestiging werk je? Als je dit niet weet selecteer dan 'Weet ik niet', iemand binnen het
                    team zal je
                    dan
                    bij de correcte vestiging koppelen.
                </p>

                <div class="mb-4">
                    <div class="w-full">
                        <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                            Vestiging
                        </label>
                        <div x-data="{ isOptionSelected: false }" class="relative z-20 bg-transparent dark:bg-form-input">
                            <select wire:model="priority"
                                class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                :class="isOptionSelected && 'text-black dark:text-white'"
                                @change="isOptionSelected = true">
                                <option value="NIJ" class="text-body">Nijmegen (Hoofdkantoor)</option>
                                <option value="HAR" class="text-body">Harderwijk</option>
                                <option value="MAA" class="text-body">Maastricht</option>
                                <option value="ROE" class="text-body">Roermond</option>
                                <option value="none" class="text-body">Weet ik niet</option>



                            </select>

                        </div>

                    </div>
                </div>

                <div class="flex flex-wrap -mx-3 gap-y-4">

                    <div class="w-full px-3 2xsm:w-1/2">
                        <button @click="step++"
                            class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                            Vorige stap
                        </button>
                    </div>
                    <div class="w-full px-3 2xsm:w-1/2">
                        <button @click="step++"
                            class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                            Volgende stap
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>
