<div id="post-grid-app">
    <!-- 初始服务器渲染的内容，用于SEO -->
    <div class="posts-container" v-html="initialPosts"></div>

    <!-- Vue控制的动态内容 -->
    <div class="posts-container" v-if="!initialRender">
        <article v-for="post in posts" :key="post.id" class="card bg-base-100 hover:shadow-md transition-shadow border border-base-300">
            <!-- 原有的文章卡片结构，但使用Vue数据绑定 -->
            <figure class="overflow-hidden h-48">
                <img :src="post.thumbnail" :alt="post.title" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300" />
            </figure>
            <!-- 其他文章内容结构 -->
        </article>
    </div>

    <!-- 分页控件 -->
    <div class="pagination">
        <button @click="loadPage(currentPage - 1)" :disabled="currentPage === 1">上一页</button>
        <span>{{ currentPage }} / {{ totalPages }}</span>
        <button @click="loadPage(currentPage + 1)" :disabled="currentPage === totalPages">下一页</button>
    </div>

    <!-- 排序控件 -->
    <div class="sort-controls">
        <select v-model="currentSort" @change="sortPosts">
            <option value="date">按日期排序</option>
            <option value="views">按浏览量排序</option>
            <option value="comments">按评论数排序</option>
        </select>
    </div>
</div>
<script>
    // 初始数据由PHP提供
    const initialPostsData = <?php echo json_encode($posts_data); ?>;

    new Vue({
        el: '#post-grid-app',
        data: {
            initialRender: true,
            initialPosts: '', // 初始HTML内容
            posts: [],
            currentPage: 1,
            totalPages: <?php echo $total_pages; ?>,
            currentSort: 'date'
        },
        created() {
            // 保存初始渲染的HTML
            this.initialPosts = document.querySelector('.posts-container').innerHTML;
            // 延迟加载Vue控制的内容
            this.$nextTick(() => {
                this.initialRender = false;
                this.posts = initialPostsData;
            });
        },
        methods: {
            async loadPage(page) {
                if (page < 1 || page > this.totalPages) return;

                const response = await fetch(`/api/posts?page=${page}&sort=${this.currentSort}`);
                const data = await response.json();
                this.posts = data.posts;
                this.currentPage = page;

                // 更新URL但不刷新页面
                history.pushState({}, '', `?page=${page}&sort=${this.currentSort}`);
            },
            async sortPosts() {
                this.currentPage = 1;
                await this.loadPage(1);
            }
        }
    });
</script>