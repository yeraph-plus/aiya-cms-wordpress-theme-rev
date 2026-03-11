<script setup>
import { ref } from "vue";
import { useI18n } from "vue-i18n";
//Heroicons

defineProps({
    msg: String,
});

const count = ref(0);
</script>

<template>
    <h1>{{ msg }}</h1>

    <p>
        <a
            href="https://vitejs.dev/guide"
            target="_blank">
            Vite Documentation
        </a>
        <a
            href="https://vuejs.org/guide"
            target="_blank"
            >Vue 3 Documentation
        </a>
    </p>

    <button
        type="button"
        @click="count++">
        count is: {{ count }}
    </button>
    <p>
        Edit
        <code>components/HelloWorld.vue</code> to test hot module replacement.
    </p>
</template>
