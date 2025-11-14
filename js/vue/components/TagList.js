Vue.component('tag-list', {
    props: ['tags'],
    template: `
    <div class="tags">
      <span v-if="tags.length">
        <a v-for="(tag, index) in tags" :key="tag.id" :href="tag.url">
          {{ tag.name }}<span v-if="index < tags.length - 1">, </span>
        </a>
      </span>
      <em v-else>Нет тегов</em>
    </div>
  `
});