<!-- Single Toc -->
<div x-data="singleTocList" class="toc">
    <template x-for="item in items" :key="item.id">
        <ul>
            <li :class="`toc-level-${item.level}`" @click="scrollTo(item.id)">
                <a x-text="item.text"></a>
                <template x-if="item.children.length > 0">
                    <div x-html="renderChildren(item.children)"></div>
                </template>
            </li>
        </ul>
    </template>
</div>