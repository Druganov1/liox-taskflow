<div>
    <div x-data="{ 'modalOpen': $wire.entangle('modalOpen').live, 'step': 0, 'departmentSelected': false, 'locationSelected': false }">
        <div x-show="modalOpen" x-transition=""
            class="fixed top-0 left-0 flex items-center justify-center w-full h-full min-h-screen px-4 py-5 z-999999 bg-black/90">
            <div
                class="w-full max-w-142.5 rounded-lg bg-white px-8 py-12 text-center dark:bg-boxdark md:px-17.5 md:py-15">

                {{-- welcome --}}
                <div x-show="step == 0">
                    <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                        Welkom bij TaskFlow
                    </h3>
                    <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                    <p class="mb-10 font-medium">
                        Zo te zien ben je nieuw hier. Laten we beginnen met het instellen van je account, dit duurt niet
                        langer dan 2 minuten.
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

                {{-- form wrapper --}}
                <form wire:submit='finishOnboarding'>
                    {{-- step 1 --}}


                    <div x-show="step === 1" x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform scale-110"
                        x-transition:enter-end="opacity-100 transform scale-100" x-cloak>
                        <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                            Stap 1 : Afdeling kiezen
                        </h3>
                        <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                        <p class="mb-10 font-medium">
                            Bij welke afdeling werk je? Als je dit niet weet neem dan contact op met je leidinggevende,
                            diegene zal je hiermee assisteren.
                        </p>

                        <div class="mb-4">
                            <div class="w-full">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Afdeling
                                </label>
                                <div class="relative z-20 bg-transparent dark:bg-form-input">
                                    <select wire:model.live="department"
                                        class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                        :class="departmentSelected && 'text-black dark:text-white'"
                                        @change="departmentSelected = true">
                                        <option selected disabled value="init" class="text-body">Selecteer een
                                            afdeling</option>
                                        <option value="CRF" class="text-body">Customer Relationship Management &
                                            Finance
                                            (CRF)</option>
                                        <option value="KAM" class="text-body">Kwaliteit & Managementsystemen (KAM)
                                        </option>
                                        <option value="HRM" class="text-body">Human Resource Management (HRM)
                                        </option>
                                        <option value="ICT" class="text-body">Informatie & Communicatietechnologie
                                            (ICT)
                                        </option>
                                        <option value="MCD" class="text-body">Marketing Communicatie & Design (MCD)
                                        </option>
                                        <option value="TEN" class="text-body">Liox tenders (TEN)</option>
                                        <option value="PRO" class="text-body">Liox projecten (PRO)</option>




                                    </select>

                                </div>

                            </div>
                        </div>

                        <div class="flex flex-wrap -mx-3 gap-y-4">

                            <div class="w-full px-3 ">
                                <button type="button" @click="step++" :disabled="!departmentSelected"
                                    class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                                    :class="{ 'cursor-not-allowed opacity-50': !departmentSelected }">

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
                            Bij welke vestiging werk je? Als je dit niet weet neem dan contact op met je leidinggevende,
                            diegene zal je hiermee assisteren
                        </p>

                        <div class="mb-4">
                            <div class="w-full">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Vestiging
                                </label>
                                <div class="relative z-20 bg-transparent dark:bg-form-input">
                                    <select wire:model.live="location"
                                        class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white"
                                        :class="locationSelected && 'text-black dark:text-white'"
                                        @change="locationSelected = true">
                                        <option value="init" class="text-body" selected disabled>Selecteer vestiging
                                        </option>

                                        <option value="NIJ" class="text-body">Nijmegen (Hoofdkantoor)</option>
                                        <option value="HAR" class="text-body">Harderwijk</option>
                                        <option value="MAA" class="text-body">Maastricht</option>
                                        <option value="ROE" class="text-body">Roermond</option>



                                    </select>

                                </div>

                            </div>
                        </div>

                        <div class="flex flex-wrap -mx-3 gap-y-4">

                            <div class="w-full px-3 2xsm:w-1/2">
                                <button type="button" @click="step--"
                                    class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                                    Vorige stap
                                </button>
                            </div>
                            <div class="w-full px-3 2xsm:w-1/2">
                                <button type="button" @click="step++" :disabled="!locationSelected"
                                    class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90"
                                    :class="{ 'cursor-not-allowed opacity-50': !locationSelected }">

                                    Volgende stap
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- endstep 2 --}}


                    {{-- finalstep --}}

                    <div x-show="step === 3" x-transition:enter="transition ease-out duration-500"
                        x-transition:enter-start="opacity-0 transform scale-110"
                        x-transition:enter-end="opacity-100 transform scale-100" x-cloak>
                        <h3 class="pb-2 text-xl font-bold text-black dark:text-white sm:text-2xl">
                            Laatste stap : Gegevens controleren
                        </h3>
                        <span class="mx-auto mb-6 inline-block h-1 w-22.5 rounded bg-primary"></span>
                        <p class="mb-10 font-medium">
                            Controleer of de ingevulde gegevens correct zijn, mocht het niet kloppen kan je altijd
                            terug.
                        </p>

                        <div class="mb-4">
                            <div class="w-full">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Afdeling
                                </label>
                                <div class="relative z-20 bg-transparent dark:bg-form-input">
                                    <div
                                        class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white">
                                        {{ $departments[$department] ?? 'Selecteer een afdeling' }}
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="w-full">
                                <label class="block mb-3 text-sm font-medium text-black dark:text-white">
                                    Vestiging
                                </label>
                                <div class="relative z-20 bg-transparent dark:bg-form-input">
                                    <div
                                        class="relative z-20 w-full px-5 py-3 text-black transition bg-transparent border rounded outline-none appearance-none border-stroke focus:border-primary active:border-primary dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary dark:text-white">
                                        {{ $locations[$location] ?? 'Selecteer een vestiging' }}
                                    </div>
                                </div>

                            </div>
                        </div>
                        <p class="mb-10 text-xs font-sm">
                            Het bestuur kan deze gegevens aanpassen mochten deze verkeerd zijn.
                        </p>
                        <div class="flex flex-wrap -mx-3 gap-y-4">

                            <div class="w-full px-3 2xsm:w-1/2">
                                <button type="button" @click="step--"
                                    class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">
                                    Vorige stap
                                </button>
                            </div>
                            <div class="w-full px-3 2xsm:w-1/2">
                                <button type='submit'
                                    class="block w-full p-3 font-medium text-center text-white transition border rounded border-primary bg-primary hover:bg-opacity-90">

                                    Afronden
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- endfinalstep --}}

                </form>
                {{-- endform wrapper --}}

            </div>

        </div>
    </div>

</div>
