<script setup>
    defineProps(['user']);
</script>

<template>
    <a v-if="user != null" :href="'/profile/' + user.id" class="mr-4 flex items-center">
        <img v-if="user.avatar != null" class="w-14 object-cover rounded-full aspect-square bg-white dark:bg-dark-primary select-none" :src="'/avatars/' + user.avatar" loading="lazy" alt="">
        <div v-else class="w-14 p-1 aspect-square bg-white dark:bg-dark-primary select-none">
            <img class="w-full" src="/static/default.svg" loading="lazy" alt="">
        </div>
    </a>
    <div v-else class="mr-4 flex items-center w-14 p-1 aspect-square bg-white dark:bg-dark-primary select-none">
        <img class="w-full" src="/static/deleted.svg" loading="lazy" alt="">
    </div>
</template>