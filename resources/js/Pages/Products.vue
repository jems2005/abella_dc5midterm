<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
    products: {
        type: Object,
        required: true,
    },
});

const searchQuery = ref('');
const selectedCategory = ref('All');

const categories = ['All', 'Electronics', 'Clothing', 'Food', 'General'];

const filteredProducts = computed(() => {
    return props.products.data.filter(product => {
        const matchesSearch = product.name.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesCategory = selectedCategory.value === 'All' || product.category === selectedCategory.value;
        return matchesSearch && matchesCategory;
    });
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(price);
};
</script>

<template>
    <Head title="Products" />

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <Link href="/">
                            <ApplicationLogo class="h-10 w-auto" />
                        </Link>
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900">Products</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <Link
                            :href="route('dashboard')"
                            class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200"
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="route('products.create')"
                            class="rounded-md bg-[#FF2D20] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]"
                        >
                            Add Product
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-1 gap-4">
                    <!-- Search -->
                    <div class="relative flex-1 max-w-md">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search products..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-2 pl-10 text-sm focus:border-[#FF2D20] focus:outline-none focus:ring-1 focus:ring-[#FF2D20]"
                        />
                        <svg
                            class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"
                            />
                        </svg>
                    </div>

                    <!-- Category Filter -->
                    <select
                        v-model="selectedCategory"
                        class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-[#FF2D20] focus:outline-none focus:ring-1 focus:ring-[#FF2D20]"
                    >
                        <option v-for="category in categories" :key="category" :value="category">
                            {{ category }}
                        </option>
                    </select>
                </div>

                <p class="text-sm text-gray-600">
                    Showing {{ filteredProducts.length }} products
                </p>
            </div>

            <!-- Products Grid -->
            <div v-if="filteredProducts.length > 0" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="overflow-hidden rounded-lg bg-white shadow-md transition hover:shadow-lg"
                >
                    <!-- Product Image -->
                    <div class="aspect-square w-full overflow-hidden bg-gray-100">
                        <img
                            v-if="product.image"
                            :src="`/storage/${product.image}`"
                            :alt="product.name"
                            class="h-full w-full object-cover"
                        />
                        <div v-else class="flex h-full items-center justify-center">
                            <svg
                                class="h-16 w-16 text-gray-300"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"
                                />
                            </svg>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <div class="mb-2 flex items-start justify-between">
                            <div>
                                <span class="inline-block rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">
                                    {{ product.category }}
                                </span>
                                <h3 class="mt-2 text-lg font-semibold text-gray-900">
                                    {{ product.name }}
                                </h3>
                            </div>
                            <span
                                v-if="product.stock > 0"
                                class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800"
                            >
                                In Stock
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800"
                            >
                                Out of Stock
                            </span>
                        </div>

                        <p class="mt-2 line-clamp-2 text-sm text-gray-600">
                            {{ product.description }}
                        </p>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-xl font-bold text-[#FF2D20]">
                                {{ formatPrice(product.price) }}
                            </span>
                            <div class="flex gap-2">
                                <Link
                                    :href="route('products.edit', product.id)"
                                    class="rounded-md bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-200"
                                >
                                    Edit
                                </Link>
                                <Link
                                    :href="route('products.show', product.id)"
                                    class="rounded-md bg-[#FF2D20] px-3 py-1.5 text-sm font-medium text-white hover:bg-[#ff442d]"
                                >
                                    View
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="flex flex-col items-center justify-center py-12">
                <svg
                    class="h-24 w-24 text-gray-300"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"
                    />
                </svg>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No products found</h3>
                <p class="mt-2 text-sm text-gray-600">
                    {{ searchQuery || selectedCategory !== 'All' ? 'Try adjusting your filters' : 'Get started by creating your first product' }}
                </p>
                <Link
                    v-if="!searchQuery && selectedCategory === 'All'"
                    :href="route('products.create')"
                    class="mt-4 rounded-md bg-[#FF2D20] px-4 py-2 text-sm font-semibold text-white hover:bg-[#ff442d]"
                >
                    Create Product
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="products.links.length > 3" class="mt-8">
                <nav class="flex items-center justify-center gap-2">
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url"
                        class="rounded-md px-3 py-2 text-sm font-medium"
                        :class="{
                            'bg-[#FF2D20] text-white': link.active,
                            'bg-white text-gray-700 hover:bg-gray-50': !link.active && link.url,
                            'text-gray-400': !link.url,
                        }"
                    >
                        <span v-html="link.label"></span>
                    </Link>
                </nav>
            </div>
        </main>
    </div>
</template>

