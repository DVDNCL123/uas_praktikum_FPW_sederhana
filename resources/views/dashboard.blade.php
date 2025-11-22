<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-lg font-bold mb-4">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    
                    <p class="mb-4">Berikut adalah data diri Anda untuk keperluan UAS:</p>

                    <table class="min-w-full border border-gray-300">
                        <tbody class="bg-white">
                            <tr class="border-b">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 bg-gray-50 w-1/4">
                                    Nama Lengkap
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    David Nicolas Naingggolan
                                </td>
                            </tr>
                            
                            <tr class="border-b">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 bg-gray-50">
                                    NPM
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    2310631170132
                                </td>
                            </tr>

                            <tr class="border-b">
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 bg-gray-50">
                                    Kelas
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    5F
                                </td>
                            </tr>

                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 bg-gray-50">
                                    Mata Kuliah
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                    Framework Pemrograman Web
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>