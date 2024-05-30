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
                class="fixed inset-y-0 right-0 w-full overflow-auto bg-white shadow-lg dark:bg-boxdark z-9999 md:w-1/2 lg:w-1/3 dark:bg-gray-800">
                <div class="relative p-6">
                    <button @click="open = false"
                        class="absolute text-gray-700 rounded-full top-4 right-4 dark:text-gray-300 hover:text-red-500">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-gray-100">Nieuwe taak aanmaken</h2>
                    <form>
                        <div class="mb-4">
                            <label for="website-admin"
                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Verantwoordelijke</label>
                            <div class="flex">
                                <span
                                    class="inline-flex items-center px-3 text-sm text-gray-900 bg-gray-200 border border-gray-300 border-e-0 rounded-s-md dark:bg-gray-600 dark:text-gray-400 dark:border-gray-600">
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm0 5a3 3 0 1 1 0 6 3 3 0 0 1 0-6Zm0 13a8.949 8.949 0 0 1-4.951-1.488A3.987 3.987 0 0 1 9 13h2a3.987 3.987 0 0 1 3.951 3.512A8.949 8.949 0 0 1 10 18Z" />
                                    </svg>
                                </span>
                                <input type="text" id="website-admin"
                                    class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 text-gray-900 focus:ring-blue-500 focus:border-blue-500 block flex-1 min-w-0 w-full text-sm p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:bg-form-input dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                    placeholder="Bonnie Green">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700 dark:text-gray-300"
                                for="description">Description</label>
                            <textarea id="description"
                                class="w-full px-4 py-2 text-gray-900 bg-gray-100 border rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring focus:border-blue-300"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-2 text-gray-700 dark:text-gray-300" for="category">Category</label>
                            <input type="text" id="category"
                                class="w-full px-4 py-2 text-gray-900 bg-gray-100 border rounded-lg dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring focus:border-blue-300">
                        </div>
                        <div class="flex justify-end">
                            <button type="button" @click="open = false"
                                class="px-4 py-2 mr-2 text-gray-700 bg-gray-300 rounded dark:bg-gray-600 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-500">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">Add Item</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
