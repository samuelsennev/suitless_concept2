<template>
    <div class="min-h-screen flex flex-col justify-center items-center pt-6 bg-gray-100">
        <div>
            <slot name="logo" />
        </div>

        <div class="w-full sm:max-w-sm mt-6">
            <div class="mx-4 px-6 py-4 bg-white shadow-md overflow-hidden rounded-2xl">
                <slot />
            </div>
        </div>
    </div>
</template>
