
@if($openImportModal)
<div onclick="if (event.target === this) closeModal()"
            class="addModal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-30">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg max-w-xl  w-full">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Import Data Siswa/Alumni</h2>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">Silahkan pilih file dengan format .xlsx untuk mengimpor data siswa atau alumni.</p>

                <form action="{{ route('pages.siswa.importSiswasData') }}" method="POST" enctype="multipart/form-data"
                    >
                    @csrf
                    <input type="file" name="file" placeholder="Masukkan data siswa dengan format .xlsx" required
                        class="block w-full p-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 dark:bg-gray-700 dark:border-gray-600 focus:outline-none">
                    <div class="flex items-center space-x-2 mt-4">
                                <button type="submit"
                        class="w-40 mr-2 focus:outline-none cursor-pointer text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                        Import Siswa
                    </button>
         
                    </div>
                <hr class="my-6 border-gray-300 dark:border-gray-600">
                </form>
                       <form action="{{ route('pages.siswa.importSiswasAlumniData') }}" method="POST" enctype="multipart/form-data"
                    >
                    @csrf
                    <input type="file" name="file" placeholder="Masukkan data siswa dengan format .xlsx" required
                        class="block w-full p-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 dark:bg-gray-700 dark:border-gray-600 focus:outline-none">
                    <div class="flex items-center space-x-2 mt-4">
          
                            <button type="submit"
                        class="w-40 mr-2 focus:outline-none cursor-pointer text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        Import Alumni
                    </button>
                    </div>
                
                </form>
                <div class="flex justify-end space-x-2 mt-4">
                    <button onclick="closeModal()"
                        class="px-4 py-2 text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-md dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-white">
                        Kembali
                    </button>
                   
                </div>
            </div>
        </div>
@endif