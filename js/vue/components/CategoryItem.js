Vue.component('category-item', {
    props: ['category'],
    template: `
       <div class="category-view">
      <b>ID:</b> <a :href="category.url">{{ category.id }}</a><br>
      <b>Название:</b> {{ category.name }}<br>
      <b>Теги:</b>
      <tag-list :tags="category.tags"></tag-list>
      <br>
    </div>
  `
});