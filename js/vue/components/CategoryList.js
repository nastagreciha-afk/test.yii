Vue.component('category-list', {
    props: ['categories'],
    template: `
    <div>
      <category-item
        v-for="cat in categories"
        :key="cat.id"
        :category="cat">
      </category-item>
    </div>
  `
});