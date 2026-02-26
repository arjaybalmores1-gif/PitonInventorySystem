<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<div class = "flex">

    <div class = "w-64 bg-blue-500 h-screen">
        <div class = "flex">
            <img class = "w-20 h-20" src="logo.png" alt="logo">
            <h3 class = "flex items-center m-2 text-white">Inventory System</h3>
        </div>

        <hr class="border-t border-white my-4">

        <div class="flex flex-col">
            <nav>
                <ul class ="list-none">
                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center" ><!--<h3 class = "font-bold text-white">Dashboard</h3> -->
                 <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3"></i> 
                    <span class="font-bold">Dashboard</span>
                </a></li> 
                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center"><!-- <h3 class = "font-bold text-white">Products</h3> -->
                 <i data-lucide="package" class="w-5 h-5 mr-3"></i> 
                    <span class="font-bold">Products</span>
                </a></li>
                    <li> <a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center"><!--<h3 class = "font-bold text-white">Suplies</h3> -->
                  <i data-lucide="truck" class="w-5 h-5 mr-3"></i> 
                    <span class="font-bold">Supplies</span>
                </a></li>
                    <li><a href="#" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center" >
                <i data-lucide="users" class="w-5 h-5 mr-3"></i>
                    <span class="font-bold">Users</span>
                </a></li>

                <li><a href="" class = "w-50 h-10 mb-3 rounded hover:bg-blue-600 flex justify-center items-center">
            <i data-lucide = "settings" class = "w-5 h-5 mr-3"></i>
               <span class="font-bold">Users</span>
            </a></li>
            </ul>
            </nav>

        </div>
        
    </div>

    <main class="flex-1 flex flex-col overflow-hidden">

        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold">Dashboard</h1>
            <div class="user-profile">Admin</div>
        </header>

        <section class="flex-1 overflow-y-auto p-6">
            <!-- Dito mo na ilalagay yung mga Cards, Tables, at Charts -->
            <div class="bg-white p-6 rounded-lg shadow-md border border-gray-200">
                <p>Welcome to your Dashboard! Dito mo ilalagay ang summary ng inventory.</p>
            </div>
        </section>

    </main>

</div>
    
<script>
  lucide.createIcons();
</script>
</body>
</html>