<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(price);
};
</script>

<template>
    <Head :title="product.name" />

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <Link href="/">
                            <ApplicationLogo class="h-10 w-auto" />
                        </Link>
                        <div>
                            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Product Details</h1>
                            <p class="text-sm text-gray-600">View product information</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <Link
                            :href="route('dashboard')"
                            class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200"
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="route('products.edit', product.id)"
                            class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200"
                        >
                            Edit Product
                        </Link>
                        <Link
                            :href="route('products.index')"
                            class="rounded-md bg-[#FF2D20] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d]"
                        >
                            Back to Products
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-md">
                <div class="lg:flex">
                    <!-- Product Image -->
                    <div class="lg:w-1/2">
                        <div class="aspect-square w-full overflow-hidden bg-gray-100 lg:rounded-l-lg">
                            <img
                                v-if="product.image"
                                :src="`/storage/${product.image}`"
                                :alt="product.name"
                                class="h-full w-full object-cover"
                            />
                            <div v-else class="flex h-full items-center justify-center">
                                <svg class="h-32 w-32 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="lg:w-1/2 p-8">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="inline-block rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600">
                                    {{ product.category }}
                                </span>
                                <h2 class="mt-4 text-3xl font-bold text-gray-900">{{ product.name }}</h2>
                            </div>
                            <span v-if="product.is_active" class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                Active
                            </span>
                            <span v-else class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800">
                                Inactive
                            </span>
                        </div>

                        <div class="mt-6">
                            <span class="text-4xl font-bold text-[#FF2D20]">
                                {{ formatPrice(product.price) }}
                            </span>
                        </div>

                        <div class="mt-6">
                            <div class="flex items-center gap-2">
                                <span v-if="product.stock > 10" class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-800">
                                    In Stock ({{ product.stock }} available)
                                </span>
                                <span v-else-if="product.stock > 0" class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-800">
                                    Low Stock ({{ product.stock }} left)
                                </span>
                                <span v-else class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-800">
                                    Out of Stock
                                </span>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h3 class="text-lg font-semibold text-gray-900">Description</h3>
                            <p class="mt-2 text-gray-600">{{ product.description }}</p>
                        </div>

                        <div class="mt-8 flex gap-4 border-t border-gray-200 pt-6">
                            <Link :href="route('products.edit', product.id)" class="flex-1 rounded-md bg-[#FF2D20] px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d]">
                                Edit Product
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

