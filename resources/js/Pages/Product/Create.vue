<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const form = useForm({
    name: '',
    description: '',
    price: '',
    stock: '',
    category: 'General',
    image: null,
});

const imagePreview = ref(null);
const isDragging = ref(false);
const categories = ['Electronics', 'Clothing', 'Food', 'General', 'Home', 'Sports'];

const handleImageChange = (event) => {
    const file = event.target.files[0];
    processFile(file);
};

const handleDrop = (event) => {
    isDragging.value = false;
    const file = event.dataTransfer.files[0];
    processFile(file);
};

const processFile = (file) => {
    if (file && file.type.startsWith('image/')) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const handleDragOver = (event) => {
    event.preventDefault();
    isDragging.value = true;
};

const handleDragLeave = () => {
    isDragging.value = false;
};

const removeImage = () => {
    form.image = null;
    imagePreview.value = null;
};

const formatPrice = () => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(form.price || 0);
};

const submit = () => {
    form.post(route('products.store'), {
        onSuccess: () => {
            form.reset();
            imagePreview.value = null;
        },
    });
};
</script>

<template>
    <Head title="Create Product" />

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
                            <h1 class="text-3xl font-bold tracking-tight text-gray-900">Create Product</h1>
                            <p class="text-sm text-gray-600">Add a new product to your store</p>
                        </div>
                    </div>
                    <Link
                        :href="route('dashboard')"
                        class="rounded-md bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200"
                    >
                        Dashboard
                    </Link>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="space-y-8">
                <!-- Image Upload -->
                <div class="overflow-hidden rounded-lg bg-white shadow-md">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Product Image</h3>
                        <div class="mt-4">
                            <div
                                class="flex justify-center rounded-lg border-2 border-dashed border-gray-300 px-6 py-10"
                                :class="{ 'border-[#FF2D20]': imagePreview }"
                            >
                                <div v-if="imagePreview" class="text-center">
                                    <img
                                        :src="imagePreview"
                                        alt="Preview"
                                        class="mx-auto max-h-64 rounded-lg object-cover"
                                    />
                                    <button
                                        type="button"
                                        @click="removeImage"
                                        class="mt-4 text-sm font-medium text-red-600 hover:text-red-500"
                                    >
                                        Remove image
                                    </button>
                                </div>
                                <div v-else class="text-center">
                                    <svg
                                        class="mx-auto h-12 w-12 text-gray-400"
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
                                    <div class="mt-4 flex text-sm leading-6 text-gray-600">
                                        <label
                                            for="image"
                                            class="relative cursor-pointer rounded-md bg-white font-semibold text-[#FF2D20] focus-within:outline-none focus-within:ring-2 focus-within:ring-[#FF2D20] focus-within:ring-offset-2 hover:text-[#ff442d]"
                                        >
                                            <span>Upload a file</span>
                                            <input
                                                id="image"
                                                name="image"
                                                type="file"
                                                class="sr-only"
                                                accept="image/*"
                                                @change="handleImageChange"
                                            />
                                        </label>
                                        <p class="pl-1">{{ isDragging ? 'Drop the image here' : 'or drag and drop' }}</p>
                                    </div>
                                    <p class="text-xs leading-5 text-gray-600">PNG, JPG, GIF up to 2MB</p>
                                </div>
                            </div>
                        </div>
                        <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">
                            {{ form.errors.image }}
                        </p>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="overflow-hidden rounded-lg bg-white shadow-md">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Product Details</h3>
                        <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-6 sm:grid-cols-2">
                            <!-- Name -->
                            <div class="sm:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    Product Name
                                </label>
                                <div class="mt-1">
                                    <input
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.name }"
                                        placeholder="Enter product name"
                                    />
                                </div>
                                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.name }}
                                </p>
                            </div>

                            <!-- Category -->
                            <div>
                                <label for="category" class="block text-sm font-medium text-gray-700">
                                    Category
                                </label>
                                <div class="mt-1">
                                    <select
                                        id="category"
                                        v-model="form.category"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] sm:text-sm"
                                    >
                                        <option v-for="category in categories" :key="category" :value="category">
                                            {{ category }}
                                        </option>
                                    </select>
                                </div>
                                <p v-if="form.errors.category" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.category }}
                                </p>
                            </div>

                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">
                                    Price
                                </label>
                                <div class="relative mt-1 rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input
                                        id="price"
                                        v-model="form.price"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="block w-full rounded-md border-gray-300 pl-7 pr-3 shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.price }"
                                        placeholder="0.00"
                                    />
                                </div>
                                <p v-if="form.errors.price" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.price }}
                                </p>
                            </div>

                            <!-- Stock -->
                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700">
                                    Stock Quantity
                                </label>
                                <div class="mt-1">
                                    <input
                                        id="stock"
                                        v-model="form.stock"
                                        type="number"
                                        min="0"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.stock }"
                                        placeholder="0"
                                    />
                                </div>
                                <p v-if="form.errors.stock" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.stock }}
                                </p>
                            </div>

                            <!-- Description -->
                            <div class="sm:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700">
                                    Description
                                </label>
                                <div class="mt-1">
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        rows="4"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-[#FF2D20] focus:ring-[#FF2D20] sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.description }"
                                        placeholder="Enter product description"
                                    />
                                </div>
                                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">
                                    {{ form.errors.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-x-6">
                    <Link
                        :href="route('products.index')"
                        class="text-sm font-semibold leading-6 text-gray-900 hover:text-gray-700"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        class="rounded-md bg-[#FF2D20] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#ff442d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#FF2D20]"
                        :disabled="form.processing"
                    >
                        <span v-if="form.processing">Creating...</span>
                        <span v-else>Create Product</span>
                    </button>
                </div>
            </form>
        </main>
    </div>
</template>

