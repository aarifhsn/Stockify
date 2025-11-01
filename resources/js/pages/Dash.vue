<template>
    <div>
        <section class="flex min-h-screen flex-col bg-gray-50 md:flex-row">
            <!-- Sidebar Structure -->
            <nav
                id="sidebar"
                class="flex flex-shrink-0 justify-between overflow-x-auto bg-white p-4 shadow-lg md:w-64 md:flex-col md:overflow-y-auto md:shadow-xl"
            >
                <div
                    class="flex w-full space-x-3 md:flex-col md:space-y-3 md:space-x-0"
                >
                    <h1
                        class="mb-4 flex-shrink-0 text-xl font-bold text-indigo-600 md:w-full"
                    >
                        App Name
                    </h1>

                    <div
                        class="flex w-full space-x-3 md:flex-col md:space-y-2 md:space-x-0"
                    >
                        <a href="#" class="sidebar-link active">
                            <i
                                data-lucide="layout-dashboard"
                                class="mr-2 h-5 w-5"
                            ></i>
                            Dashboard
                        </a>
                        <a href="#" class="sidebar-link">
                            <i data-lucide="box" class="mr-2 h-5 w-5"></i>
                            Products
                        </a>
                        <a href="#" class="sidebar-link">
                            <i data-lucide="users" class="mr-2 h-5 w-5"></i>
                            Customers
                        </a>
                        <a href="#" class="sidebar-link">
                            <i data-lucide="file-text" class="mr-2 h-5 w-5"></i>
                            Invoices
                        </a>
                        <a
                            href="#"
                            class="sidebar-link mt-4 bg-green-500 font-semibold text-white shadow-md hover:bg-green-600"
                        >
                            <i data-lucide="plus" class="mr-2 h-5 w-5"></i> New
                            Invoice
                        </a>
                    </div>

                    <!-- User ID Display (Placeholder) -->
                    <div
                        id="user-info"
                        class="mt-8 hidden rounded-lg bg-gray-100 p-3 text-xs text-gray-700 md:block"
                    >
                        <p class="mb-1 font-semibold">Current User ID:</p>
                        <code
                            id="user-id-display"
                            class="text-xs break-all text-gray-500"
                        >
                            user-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
                        </code>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main id="app-content" class="w-full flex-grow p-4 md:p-8">
                <h2 class="mb-8 text-3xl font-extrabold text-gray-900">
                    Dashboard Overview
                </h2>

                <!-- Dashboard Cards (Fully Responsive Grid) -->
                <div
                    class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                >
                    <!-- Card 1: Total Products -->
                    <div
                        class="rounded-xl border-t-4 border-indigo-500 bg-white p-6 shadow-lg transition hover:shadow-xl"
                    >
                        <div class="flex items-center">
                            <div
                                class="mr-4 rounded-full bg-indigo-100 p-3 text-indigo-600"
                            >
                                <i data-lucide="box" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total Products
                                </p>
                                <p class="text-3xl font-bold text-gray-900">
                                    125
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Total Customers -->
                    <div
                        class="rounded-xl border-t-4 border-green-500 bg-white p-6 shadow-lg transition hover:shadow-xl"
                    >
                        <div class="flex items-center">
                            <div
                                class="mr-4 rounded-full bg-green-100 p-3 text-green-600"
                            >
                                <i data-lucide="users" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total Customers
                                </p>
                                <p class="text-3xl font-bold text-gray-900">
                                    42
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Low Stock Items -->
                    <div
                        class="rounded-xl border-t-4 border-red-500 bg-white p-6 shadow-lg transition hover:shadow-xl"
                    >
                        <div class="flex items-center">
                            <div
                                class="mr-4 rounded-full bg-red-100 p-3 text-red-600"
                            >
                                <i
                                    data-lucide="alert-triangle"
                                    class="h-6 w-6"
                                ></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Low Stock Items
                                </p>
                                <p class="text-3xl font-bold text-gray-900">
                                    5
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4: Total Invoices -->
                    <div
                        class="rounded-xl border-t-4 border-blue-500 bg-white p-6 shadow-lg transition hover:shadow-xl"
                    >
                        <div class="flex items-center">
                            <div
                                class="mr-4 rounded-full bg-blue-100 p-3 text-blue-600"
                            >
                                <i data-lucide="file-text" class="h-6 w-6"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total Invoices
                                </p>
                                <p class="text-3xl font-bold text-gray-900">
                                    321
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Section -->
                <div class="mt-12">
                    <h3 class="mb-4 text-2xl font-semibold text-gray-800">
                        Quick Actions
                    </h3>
                    <div class="flex flex-col gap-4 sm:flex-row">
                        <a
                            href="#"
                            class="flex items-center justify-center rounded-xl bg-green-600 px-6 py-3 font-bold text-white shadow-md transition hover:bg-green-700"
                        >
                            <i
                                data-lucide="plus-circle"
                                class="mr-2 h-5 w-5"
                            ></i>
                            Create New Invoice
                        </a>
                        <a
                            href="#"
                            class="flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 font-bold text-white shadow-md transition hover:bg-indigo-700"
                        >
                            <i data-lucide="box" class="mr-2 h-5 w-5"></i>
                            Manage Inventory
                        </a>
                    </div>
                </div>

                <!-- Placeholder for Charts/Recent Activity -->
                <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-gray-200 bg-white p-6 text-gray-400 shadow-lg lg:col-span-2"
                    >
                        Placeholder for Sales Trend Chart (Vue component)
                    </div>
                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-gray-200 bg-white p-6 text-gray-400 shadow-lg lg:col-span-1"
                    >
                        Placeholder for Recent Activity List (Vue component)
                    </div>
                </div>
            </main>
        </section>
    </div>
</template>
