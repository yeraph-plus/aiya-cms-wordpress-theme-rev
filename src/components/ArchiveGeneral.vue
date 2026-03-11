// 在 src/components/PostGrid.vue 中创建新组件
<template>
    <div class="post-grid-container">
        <!-- 初始服务器渲染的内容，用于SEO -->
        <div
            class="posts-container"
            v-html="initialPosts"
            v-if="initialRender"></div>

        <!-- Vue控制的动态内容 -->
        <div
            class="posts-container"
            v-else>
            <article
                v-for="post in posts"
                :key="post.id"
                class="card bg-base-100 hover:shadow-md transition-shadow border border-base-300">
                <figure class="overflow-hidden h-48">
                    <img
                        :src="post.thumbnail"
                        :alt="post.title"
                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" />
                </figure>
                <div class="card-body p-4">
                    <!-- 其他文章内容结构 -->
                </div>
            </article>
        </div>

        <!-- 分页控件 -->
        <div class="pagination">
            <button
                @click="loadPage(currentPage - 1)"
                :disabled="currentPage === 1"
                >上一页</button
            >
            <span>{{ currentPage }} / {{ totalPages }}</span>
            <button
                @click="loadPage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                >下一页</button
            >
        </div>
    </div>
    <div id="vue-app">
        <post-grid
            :initial-posts-data="<?php echo json_encode($posts_data); ?>"
            :total-pages="<?php echo $total_pages; ?>" />
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";

const props = defineProps({
    initialPostsData: {
        type: Array,
        required: true,
    },
    totalPages: {
        type: Number,
        required: true,
    },
});

const initialRender = ref(true);
const posts = ref([]);
const currentPage = ref(1);

onMounted(() => {
    // 保存初始渲染的HTML
    initialPosts.value = document.querySelector(".posts-container").innerHTML;
    // 延迟加载Vue控制的内容
    setTimeout(() => {
        initialRender.value = false;
        posts.value = props.initialPostsData;
    }, 100);
});

const loadPage = async (page) => {
    if (page < 1 || page > props.totalPages) return;

    const response = await fetch(`/api/posts?page=${page}`);
    const data = await response.json();
    posts.value = data.posts;
    currentPage.value = page;

    // 更新URL但不刷新页面
    history.pushState({}, "", `?page=${page}`);
};
</script>
