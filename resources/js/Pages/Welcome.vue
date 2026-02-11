<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    featuredProducts: {
        type: Array,
        default: () => [],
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
    <Head title="ShopZone - Your Premium E-Commerce Store" />

    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-2">
                        <Link href="/">
                            <ApplicationLogo class="h-10 w-auto" />
                        </Link>
                    </div>
                    <div class="flex items-center gap-4">
                        <Link :href="route('products.index')" class="text-sm font-medium text-gray-700 hover:text-[#FF2D20]">
                            Products
                        </Link>
                        <template v-if="$page.props.auth.user">
                        </template>
                        <template v-else>
                            <Link :href="route('login')" class="text-sm font-medium text-gray-700 hover:text-[#FF2D20]">
                                Log in
                            </Link>
                            <Link v-if="canRegister" :href="route('register')" class="rounded-md bg-[#FF2D20] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d]">
                                Register
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden bg-white">
            <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
                <div class="grid items-center gap-12 lg:grid-cols-2">
                    <div class="text-center lg:text-left">
                        <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">
                            Discover <span class="text-[#FF2D20]">Premium Products</span>
                        </h1>
                        <p class="mt-6 text-lg leading-8 text-gray-600">
                            Shop the latest trends with unbeatable prices. Quality products, fast shipping, and excellent customer service.
                        </p>
                        <div class="mt-10 flex items-center justify-center gap-x-6 lg:justify-start">
                            <Link :href="route('products.index')" class="rounded-md bg-[#FF2D20] px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]">
                                Shop Now
                            </Link>
                            <Link :href="route('products.create')" v-if="$page.props.auth.user" class="text-sm font-semibold leading-6 text-gray-900 hover:text-[#FF2D20]">
                                Sell a Product <span aria-hidden="true">→</span>
                            </Link>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="aspect-square overflow-hidden rounded-2xl bg-gradient-to-br from-[#FF2D20]/10 to-[#FF2D20]/5">
                            <div class="flex h-full items-center justify-center">
                                <svg class="h-48 w-48 text-[#FF2D20]/20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FF2D20]/10">
                            <svg class="h-8 w-8 text-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">Free Shipping</h3>
                        <p class="mt-2 text-sm text-gray-600">On all orders over $50</p>
                    </div>
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FF2D20]/10">
                            <svg class="h-8 w-8 text-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">Secure Payment</h3>
                        <p class="mt-2 text-sm text-gray-600">100% secure checkout</p>
                    </div>
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FF2D20]/10">
                            <svg class="h-8 w-8 text-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">Easy Returns</h3>
                        <p class="mt-2 text-sm text-gray-600">30-day return policy</p>
                    </div>
                    <div class="text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#FF2D20]/10">
                            <svg class="h-8 w-8 text-[#FF2D20]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-900">24/7 Support</h3>
                        <p class="mt-2 text-sm text-gray-600">Dedicated support team</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Products Section -->
        <section v-if="featuredProducts.length > 0" class="py-16 bg-gray-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900">Featured Products</h2>
                    <p class="mt-2 text-gray-600">Check out our latest arrivals</p>
                </div>
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="product in featuredProducts" :key="product.id" class="overflow-hidden rounded-lg bg-white shadow-md transition hover:shadow-lg">
                        <div class="aspect-square w-full overflow-hidden bg-gray-100">
                            <img v-if="product.image" :src="`/storage/${product.image}`" :alt="product.name" class="h-full w-full object-cover" />
                            <div v-else class="flex h-full items-center justify-center">
                                <svg class="h-16 w-16 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="p-4">
                            <span class="inline-block rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">{{ product.category }}</span>
                            <h3 class="mt-2 text-lg font-semibold text-gray-900">{{ product.name }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm text-gray-600">{{ product.description }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-xl font-bold text-[#FF2D20]">{{ formatPrice(product.price) }}</span>
                                <Link :href="route('products.index')" class="rounded-md bg-[#FF2D20] px-3 py-1.5 text-sm font-medium text-white hover:bg-[#ff442d]">
                                    View
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-12 text-center">
                    <Link :href="route('products.index')" class="rounded-md bg-gray-900 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-gray-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-900">
                        View All Products
                    </Link>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="bg-[#FF2D20]">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">Ready to Start Selling?</h2>
                    <p class="mt-4 text-lg text-white/80">Join thousands of sellers on ShopZone today!</p>
                    <div class="mt-8">
                        <Link v-if="$page.props.auth.user" :href="route('products.create')" class="rounded-md bg-white px-8 py-3.5 text-sm font-semibold text-[#FF2D20] shadow-sm hover:bg-gray-100">
                            Create Your First Product
                        </Link>
                        <template v-else>
                            <Link :href="route('register')" class="rounded-md bg-white px-8 py-3.5 text-sm font-semibold text-[#FF2D20] shadow-sm hover:bg-gray-100">
                                Get Started Free
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                    <div class="flex items-center gap-2">
                        <ApplicationLogo class="h-8 w-auto" />
                    </div>
                    <p class="text-sm text-gray-400">© 2024 ShopZone. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

