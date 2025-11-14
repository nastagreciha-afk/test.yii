Vue.component('tag-item', {
    props: ['tag'],
    template: `
    <div class="tag">
    <a :href="tag.url">{{ tag.name }}</a><span v-if="!isLast">, </span>
    </div>
  `
});