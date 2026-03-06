<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<div class = "flex">

    <div class = "w-64 bg-blue-500 h-screen">
        <div class = "flex relative left-6">
            <img class = "w-20 h-20" src="logo.png" alt="logo">
            <h3 class = "flex items-center m-2 text-white font-bold relative left-4 text-2xl">PIMS</h3>
        </div>

        <hr class="border-t border-white my-4">

        <div class="flex flex-col">
            <nav>
                <ul class ="list-none">
                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center" ><!--<h3 class = "font-bold text-white">Dashboard</h3> -->
                 <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-white"></i> 
                    <span class ="text-white">Dashboard</span>
                </a></li> 

                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center"><!-- <h3 class = "font-bold text-white">Products</h3> -->
                 <i data-lucide="package" class="w-5 h-5 mr-3 text-white"></i> 
                    <span class ="text-white">Products</span>
                </a></li>
                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center"><!--<h3 class = "font-bold text-white">Suplies</h3> -->
                  <i data-lucide="truck" class="w-5 h-5 mr-3 text-white"></i> 
                    <span class ="text-white">Services</span>
                </a></li>

                <li><a href="" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center">
            <i data-lucide = "settings" class = "w-5 h-5 mr-3 text-white"></i>
               <span class ="text-white">Settings</span>
            </a></li>

                    <li><a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center relative top-[350px]" >
                <i data-lucide="users" class="w-5 h-5 mr-3 text-white"></i>
                    <span class ="text-white">Users</span>
                    </a></li>  
                </ul>
            </nav>
        </div>  
    </div>

    <main class="flex-1 flex flex-col overflow-hidden">

        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold">Dashboard</h1>
        </header>

        <section class="flex-1 overflow-y-auto p-6">
            <!-- Dito mo na ilalagay yung mga Cards, Tables, at Charts -->
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                <p class = "font-bold">Welcome to your Dashboard</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 p-6">
  
                    <div class = "p-4 bg-green-100 border-l-4 border-green-500 rounded shadow">
                        <h3 class="text-gray-600 text-sm font-bold">TOTAL SALES</h3>
                        <p class="text-2xl font-semibold text-green-700">₱0</p>
                    </div>

                    <div class="p-4 bg-red-100 border-l-4 border-red-500 rounded shadow">
                        <h3 class="text-gray-600 text-sm font-bold">LOW STOCK</h3>
                        <p class="text-2xl font-semibold text-red-700">0 Items</p>
                    </div>

                    <div class="p-4 bg-blue-100 border-l-4 border-blue-500 rounded shadow">
                        <h3 class="text-gray-600 text-sm font-bold">TOTAL PRODUCTS</h3>
                        <p class="text-2xl font-semibold text-blue-700">0</p>
                    </div>

                    <div class="p-4 bg-purple-100 border-l-4 border-purple-500 rounded shadow">
                        <h3 class="text-gray-600 text-sm font-bold">ACTIVE SERVICES</h3>
                        <p class="text-2xl font-semibold text-purple-700">0</p>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto bg-white rounded-lg shadow-md border border-gray-200 mt-6">
                <table class="w-full text-left border-collapse font-sans">
                    <thead class="divide-y divide-gray-200">
                    <tr class = "text-gray-600"> 
                        <th class="px-6 py-3 text-sm font-bold">PRODUC NAME</th>
                        <th class="px-6 py-3 text-sm font-bold">CATEGORY</th>
                        <th class="px-6 py-3 text-sm font-bold">TYPE</th>
                        <th class="px-6 py-3 text-sm font-bold">STOCK</th>
                        <th class="px-6 py-3 text-sm font-bold">PRICE</th> 
                    </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="px-6 py-3 text-sm">Cleaning Solutio</td>
                        <td class="px-6 py-3 text-sm">Cleaning</td>
                        <td class="px-6 py-3 text-sm">Product</td>
                        <td class="px-6 py-3 text-sm">10</td>
                        <td class="px-6 py-3 text-sm">100</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </section>


    </main>
</div>
    
<script>
  lucide.createIcons();
</script>
</body>
</html>